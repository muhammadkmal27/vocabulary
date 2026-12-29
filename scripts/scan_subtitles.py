#!/usr/bin/env python3
"""
Scanner semakan sari kata video (English <-> Bahasa Melayu).

Membaca fail seeder Video (SpecialVideo*.php, SpecialVideoSeeder.php,
YoutubeVideoSeeder.php) dan menyemak setiap baris sari kata untuk mengesan
kesalahan/ketidakselarasan terjemahan, tanpa mengubah sebarang data.

Laporan dijana dalam `video_test.md` (di root repo) dengan tanda ✅ bagi
setiap video yang berjaya discan.

Lapisan semakan AI:
    Jika `scripts/ai_review_subtitles.json` wujud (keputusan semakan makna oleh AI),
    keputusan AI mengatasi heuristik teks untuk baris yang disemak:
      - "untranslated" (ayat belum diterjemah)        -> 🔴 Tinggi
      - "drift"        (makna lari jauh)              -> 🔴 Tinggi
      - "split"        (sempadan baris tergeser)      -> 🔴 Tinggi
      - "partial"      (terjemahan tidak lengkap)     -> 🔴 Tinggi
      - "ok"           (terjemahan natural & sepadan) -> heuristik dibatalkan
    Tanpa fail itu, skrip tetap berfungsi menggunakan heuristik sahaja.

Semakan keselarasan kandungan video <-> sari kata:
    Menggunakan metadata YouTube yang dicache dalam `scripts/video_meta_cache.json`
    (jana dengan `python scripts/fetch_video_meta.py`). Ia mengesan sari kata yang
    milik video LAIN (kesilapan mirror / salinan) melalui:
      - liputan tempoh  : masa tamat sari kata vs tempoh video
      - peta mirror     : tempoh & tajuk mirror ($mirrorMap) vs video asal
      - kata kunci tajuk: kata kunci tajuk video tiada dalam sari kata EN (isyarat lemah)
      - kandungan serupa: dua video berkongsi banyak baris EN yang sama persis

Penggunaan:
    python scripts/scan_subtitles.py
    python scripts/scan_subtitles.py --scope special
    python scripts/scan_subtitles.py --scope regular
    python scripts/scan_subtitles.py --include-inactive
    python scripts/scan_subtitles.py --video PYbU9cRrtFc
    python scripts/scan_subtitles.py --report /path/lain.md

Mod: LAPORAN SAHAJA. Tiada pembetulan automatik dibuat.
"""

import argparse
import glob
import json
import os
import re
import statistics
import sys
from collections import Counter
from datetime import datetime

REPO_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SEED_DIR = os.path.join(REPO_ROOT, "backend", "database", "seeders")
PROGRESS_FILE = os.path.join(REPO_ROOT, "video_progress_special.md")
DEFAULT_REPORT = os.path.join(REPO_ROOT, "video_test.md")
AI_REVIEW_FILE = os.path.join(REPO_ROOT, "scripts", "ai_review_subtitles.json")
META_CACHE_FILE = os.path.join(REPO_ROOT, "scripts", "video_meta_cache.json")
VIDEO_CONTROLLER_FILE = os.path.join(
    REPO_ROOT, "backend", "app", "Http", "Controllers", "Admin", "VideoController.php"
)

# ---- parameter semakan keselarasan kandungan video <-> sari kata ----
CONTENT_COV_MIN = 0.80          # liputan tempoh minimum (sari kata tamat / tempoh video)
CONTENT_COV_MIN_HIGH = 0.60     # di bawah ini -> 🔴 Tinggi
CONTENT_COV_MAX = 1.10          # sari kata tidak boleh melebihi 110% tempoh video
CONTENT_COV_SLACK_S = 25        # toleransi saat (video pendek)
CONTENT_MIRROR_DUR_TOL = 0.12   # beza tempoh mirror vs video > 12% -> curiga
CONTENT_MIRROR_DUR_SLACK_S = 20
CONTENT_DUP_MIN_FRAC = 0.25     # syer baris sama persis untuk dianggap salinan
CONTENT_DUP_MIN_LINES = 15

# ---------------------------------------------------------------------------
# 1. PARSER SEEDER (PHP single-quoted array)
# ---------------------------------------------------------------------------

FIELD_RE = {
    "start_time": re.compile(r"'start_time'\s*=>\s*'?([\-0-9.]+)'?"),
    "end_time": re.compile(r"'end_time'\s*=>\s*'?([\-0-9.]+)'?"),
    "target_text": re.compile(r"'target_text'\s*=>\s*'((?:[^'\\]|\\.)*)'"),
    "source_text": re.compile(r"'source_text'\s*=>\s*'((?:[^'\\]|\\.)*)'"),
    "order": re.compile(r"'order'\s*=>\s*'?(\d+)'?"),
}


def php_unescape(s: str) -> str:
    """Nyah-escape string PHP single-quoted (\\' dan \\\\)."""
    return re.sub(r"\\(['\\])", r"\1", s)


def parse_subtitle_rows(text: str):
    rows = []
    for line in text.splitlines():
        if "'start_time'" not in line or "'target_text'" not in line or "'source_text'" not in line:
            continue
        vals = {}
        ok = True
        for k, rx in FIELD_RE.items():
            m = rx.search(line)
            if not m:
                ok = False
                break
            vals[k] = m.group(1)
        if not ok:
            continue
        rows.append({
            "start_time": float(vals["start_time"]),
            "end_time": float(vals["end_time"]),
            "target_text": php_unescape(vals["target_text"]),
            "source_text": php_unescape(vals["source_text"]),
            "order": int(vals["order"]),
        })
    return rows


def parse_video_block(block: str, category_default: str):
    id_m = re.search(r"'youtube_video_id'\s*=>\s*'([A-Za-z0-9_\-]+)'", block)
    if not id_m:
        return None
    body = block[id_m.end():]
    tail_m = re.search(r"VideoSubtitle::where\(|->subtitles\(\)->delete\(", body)
    head = body[: tail_m.start()] if tail_m else body[:4000]
    title_m = re.search(r"'title'\s*=>\s*(?:'((?:[^'\\]|\\.)*)'|\"((?:[^\"\\]|\\.)*)\")", head)
    if title_m:
        raw_title = title_m.group(1) if title_m.group(1) is not None else re.sub(r"\\([\"\\])", r"\1", title_m.group(2))
        title = php_unescape(raw_title)
    else:
        title = "(tanpa tajuk)"
    cat_m = re.search(r"'category'\s*=>\s*'((?:[^'\\]|\\.)*)'", head)
    act_m = re.search(r"'is_active'\s*=>\s*(true|false)", head)
    order_m = re.search(r"'order'\s*=>\s*'?(\d+)'?", head)
    rows = parse_subtitle_rows(block)
    return {
        "source_file": None,
        "youtube_video_id": id_m.group(1),
        "title": title,
        "category": php_unescape(cat_m.group(1)) if cat_m else category_default,
        "is_active": (act_m.group(1) == "true") if act_m else True,
        "order": int(order_m.group(1)) if order_m else 0,
        "subtitles": rows,
    }


def load_videos():
    videos = []
    failures = []

    # ---- SpecialVideoNNSeeder.php (satu video per fail) ----
    for f in sorted(glob.glob(os.path.join(SEED_DIR, "SpecialVideo*Seeder.php"))):
        name = os.path.basename(f)
        if name == "SpecialVideoSeeder.php":
            continue
        try:
            t = open(f, encoding="utf-8").read()
            v = parse_video_block(t, "Special")
            if v and v["subtitles"]:
                v["source_file"] = name
                v["kind"] = "special"
                videos.append(v)
            else:
                failures.append((name, "tiada baris sari kata / struktur tidak dikenali"))
        except Exception as e:  # noqa: BLE001
            failures.append((name, f"ralat: {e}"))

    # ---- Seeder gabungan (beberapa video dalam satu fail) ----
    for name, kind in [("YoutubeVideoSeeder.php", "regular"), ("SpecialVideoSeeder.php", "special")]:
        f = os.path.join(SEED_DIR, name)
        if not os.path.exists(f):
            continue
        try:
            t = open(f, encoding="utf-8").read()
            parts = t.split("YoutubeVideo::updateOrCreate(")
            for idx, block in enumerate(parts[1:], 1):
                v = parse_video_block(block, "Special" if kind == "special" else "Regular")
                if not v:
                    continue
                v["source_file"] = f"{name} (blok #{idx})"
                v["kind"] = kind
                videos.append(v)
        except Exception as e:  # noqa: BLE001
            failures.append((name, f"ralat: {e}"))

    return videos, failures


def load_special_progress_rows():
    """Peta youtube_video_id -> nombor baris dalam video_progress_special.md."""
    rows = {}
    if not os.path.exists(PROGRESS_FILE):
        return rows
    try:
        for line in open(PROGRESS_FILE, encoding="utf-8"):
            m = re.match(r"^\|\s*(\d+)\s*\|\s*([^|]+?)\s*\|\s*([A-Za-z0-9_\-]+)\s*\|", line)
            if not m:
                continue
            if "SIAP" not in m.group(2) and "BELUM" not in m.group(2):
                continue
            rows[m.group(3)] = int(m.group(1))
    except Exception:  # noqa: BLE001
        pass
    return rows


def load_ai_review():
    """Muat keputusan semakan AI (scripts/ai_review_subtitles.json) jika ada.

    Struktur fail:
        {"reviewed_at": ..., "verdicts": {"<video_id>": {"<baris>": "ok|drift|untranslated"}}}
    """
    if not os.path.exists(AI_REVIEW_FILE):
        return None
    try:
        data = json.load(open(AI_REVIEW_FILE, encoding="utf-8"))
    except Exception:  # noqa: BLE001
        return None
    raw = data.get("verdicts") or {}
    verdicts = {}
    for vid, lines in raw.items():
        if not isinstance(lines, dict):
            continue
        parsed = {}
        for k, v in lines.items():
            try:
                ln = int(k)
            except (TypeError, ValueError):
                continue
            if isinstance(v, str) and v in ("ok", "drift", "untranslated", "split", "partial"):
                parsed[ln] = v
        if parsed:
            verdicts[vid] = parsed
    meta = {k: v for k, v in data.items() if k != "verdicts"}
    return {"meta": meta, "verdicts": verdicts}


# ---------------------------------------------------------------------------
# 1B. METADATA VIDEO (untuk semakan keselarasan kandungan video <-> sari kata)
# ---------------------------------------------------------------------------


def load_video_meta():
    """Muat cache metadata YouTube `scripts/video_meta_cache.json`.

    Pulangkan dict {video_id: {title, channel, duration_s, ...}} atau None jika
    fail cache tiada (semakan keselarasan kandungan akan dilangkau).
    """
    if not os.path.exists(META_CACHE_FILE):
        return None
    try:
        data = json.load(open(META_CACHE_FILE, encoding="utf-8"))
    except Exception:  # noqa: BLE001
        return None
    vids = data.get("videos") if isinstance(data, dict) else None
    return vids if isinstance(vids, dict) else None


def load_meta_cache_date():
    try:
        data = json.load(open(META_CACHE_FILE, encoding="utf-8"))
        return data.get("fetched_at", "")
    except Exception:  # noqa: BLE001
        return ""


def load_mirror_map():
    """Baca `$mirrorMap` daripada Admin\\VideoController.php -> {video_id: mirror_id}."""
    try:
        t = open(VIDEO_CONTROLLER_FILE, encoding="utf-8").read()
    except OSError:
        return {}
    m = re.search(r"\$mirrorMap\s*=\s*\[(.*?)\];", t, re.S)
    if not m:
        return {}
    return dict(re.findall(r"'([A-Za-z0-9_\-]+)'\s*=>\s*'([A-Za-z0-9_\-]+)'", m.group(1)))


TITLE_NOISE = {
    "new", "mufti", "menk", "official", "full", "lecture", "live", "talk", "talks",
    "jumuah", "khutbah", "ramadan", "part", "episode", "series", "with", "from",
    "this", "that", "your", "you", "they", "them", "their", "there", "what", "when",
    "where", "why", "how", "have", "has", "had", "was", "were", "are", "not", "but",
    "all", "can", "will", "just", "one", "two", "more", "most", "about", "into",
    "sh", "dr", "the", "today", "tonight", "full", "video", "videos", "watch",
    "2023", "2024", "2025", "2026", "2014",
}


def title_keywords(title: str):
    """Kata kunci kandungan tajuk (buang perkataan umum/tahun/nama saluran)."""
    toks = re.findall(r"[a-zA-Z][a-zA-Z']+", (title or "").lower())
    out = []
    for t in toks:
        t2 = t.strip("'")
        if len(t2) >= 4 and t2 not in TITLE_NOISE and t2 not in EN_STOP:
            out.append(t2)
    return sorted(set(out))


def _keyword_in_tokens(kw: str, tok_set) -> bool:
    if kw in tok_set:
        return True
    stem = kw[:5]
    return any(w.startswith(stem) for w in tok_set)


def title_overlap(title_a: str, title_b: str):
    """Jaccard kata kunci antara dua tajuk (None jika salah satu tiada kata kunci)."""
    a, b = set(title_keywords(title_a)), set(title_keywords(title_b))
    if not a or not b:
        return None
    return len(a & b) / len(a | b)


def detect_duplicate_content(videos):
    """Kesan video yang berkongsi banyak baris EN sama persis (sari kata tersalin).

    Pulangkan {video_id: [(video_lain, syer_baris_sama)]}.
    """
    from collections import defaultdict

    owners = defaultdict(list)
    uniq_counts = {}
    for v in videos:
        lines = set()
        for s in v["subtitles"]:
            x = norm_text(s.get("target_text") or "")
            if len(x) >= 25:
                lines.add(x)
        uniq_counts[v["youtube_video_id"]] = len(lines)
        for x in lines:
            owners[x].append(v["youtube_video_id"])

    pair = defaultdict(int)
    for x, ids in owners.items():
        if len(ids) > 1:
            for i in range(len(ids)):
                for j in range(i + 1, len(ids)):
                    pair[tuple(sorted((ids[i], ids[j])))] += 1

    out = defaultdict(list)
    for (a, b), c in pair.items():
        base = min(uniq_counts[a], uniq_counts[b])
        if base >= CONTENT_DUP_MIN_LINES and (c / base) >= CONTENT_DUP_MIN_FRAC:
            out[a].append((b, c / base))
            out[b].append((a, c / base))
    return out


# ---------------------------------------------------------------------------
# 2. HEURISTIK SEMAKAN
# ---------------------------------------------------------------------------

MALAY_STOP = {
    "yang", "dan", "di", "ke", "dari", "untuk", "dengan", "tidak", "tak",
    "kerana", "adalah", "saya", "awak", "kita", "kami", "mereka", "ini",
    "itu", "boleh", "akan", "dah", "belum", "sudah", "mahu", "nak", "sebab",
    "sahaja", "punya", "kena", "bagi", "dalam", "atas", "pada", "juga",
    "lebih", "semua", "jika", "kalau", "atau", "tetapi", "tapi", "hanya",
    "ialah", "sebagai", "oleh", "telah", "masih", "bila", "apabila",
    "sampai", "sehingga", "sangat", "amat", "harus", "mesti", "sesuatu",
}

EN_STOP = {
    "the", "and", "to", "of", "is", "are", "was", "were", "be", "been",
    "you", "your", "that", "this", "it", "in", "we", "they", "he", "she",
    "for", "with", "have", "has", "had", "will", "would", "can", "could",
    "not", "but", "or", "as", "at", "by", "from", "on", "what", "who",
    "when", "where", "why", "how", "do", "does", "did", "if", "so", "my",
    "his", "her", "our", "their", "there", "here", "than", "then", "into",
}

WORD_RE = re.compile(r"[A-Za-zÀ-ÿ0-9']+")
# Segmen petikan Inggeris / kurungan (cth. "(...)", '...', "...") — diabaikan bila menilai bahasa BM
STRIP_ENGLISH_RE = re.compile(r"\([^)]*\)|\[[^\]]*\]|'[^']{1,90}'|\"[^\"]{1,140}\"")


def norm_text(s: str) -> str:
    s = (s or "").lower()
    s = re.sub(r"[’‘`]", "'", s)
    s = re.sub(r"[^a-z0-9à-ÿ' ]+", " ", s)
    return re.sub(r"\s+", " ", s).strip()


def words(s: str):
    return WORD_RE.findall((s or "").lower())


def jaccard(a, b):
    sa, sb = set(a), set(b)
    if not sa or not sb:
        return 0.0
    return len(sa & sb) / len(sa | sb)


# ---- kamus silang-bahasa ringan (PMI) untuk kesan hanyutan makna ----

LEX_MIN_COUNT = 3     # kekerapan minimum pasangan perkataan BM-EN
LEX_TOP_K = 5         # bilangan calon terjemahan teratas setiap perkataan BM
LEX_MIN_SCORED = 4    # bilangan minimum perkataan BM yang ada padanan dalam kamus
LEX_LOW_COVERAGE = 0.2
LEX_DRIFT_RUN_MIN = 3  # bilangan baris berturut-turut untuk dianggap "hanyutan"


def _lex_tokens(text):
    """Perkataan kandungan (buang stopword BM/EN dan perkataan <= 2 huruf)."""
    stop = EN_STOP | MALAY_STOP
    return [w for w in words(text) if len(w) > 2 and w not in stop]


def build_cross_lexicon(videos):
    """Bina kamus silang-bahasa ringan (PMI) daripada pasangan baris EN/BM korpus.

    Setiap perkataan kandungan BM dipetakan kepada beberapa calon terjemahan EN
    yang paling kerap muncul bersama dalam baris yang sama (dinilai dengan PMI).
    Kamus ini dipakai untuk mengukur "liputan leksikal" BM_i terhadap EN_i.
    """
    import math

    co_e, co_b, pair = Counter(), Counter(), Counter()
    total = 0
    for v in videos:
        for s in v["subtitles"]:
            e = set(_lex_tokens(s.get("target_text") or ""))
            b = set(_lex_tokens(s.get("source_text") or ""))
            if not e or not b:
                continue
            total += 1
            for x in e:
                co_e[x] += 1
            for y in b:
                co_b[y] += 1
            for x in e:
                for y in b:
                    pair[(y, x)] += 1
    if not total:
        return {}
    lex = {}
    for (y, x), c in pair.items():
        if c < LEX_MIN_COUNT:
            continue
        pmi = math.log((c / total) / ((co_b[y] / total) * (co_e[x] / total)))
        lex.setdefault(y, []).append((pmi * math.log1p(c), x))
    for y in list(lex):
        lex[y].sort(reverse=True)
        lex[y] = [x for _, x in lex[y][:LEX_TOP_K]]
    return lex


def lexical_coverage(bm, en, lexicon):
    """Nisbah perkataan kandungan BM yang calon terjemahan EN-nya ada dalam EN baris ini."""
    toks = _lex_tokens(bm)
    if not toks:
        return None
    en_words = set(words(en))
    scored = matched = 0
    for w in toks:
        cand = lexicon.get(w)
        if not cand:
            continue
        scored += 1
        if any(c in en_words for c in cand):
            matched += 1
    if scored < LEX_MIN_SCORED:
        return None
    return matched / scored


# ---- nombor: digit eksplisit (untuk semakan nombor) + nombor perkataan (untuk isyarat anjakan)

DIGIT_RE = re.compile(r"\d{1,3}(?:,\d{3})+|\d+")
APOS_RE = re.compile(r"['’]")

EN_ORDINALS = {
    "first", "second", "third", "fourth", "fifth", "sixth", "seventh", "eighth",
    "ninth", "tenth", "eleventh", "twelfth", "thirteenth", "fourteenth",
    "fifteenth", "sixteenth", "seventeenth", "eighteenth", "nineteenth",
    "twentieth", "thirtieth", "fortieth", "fiftieth", "sixtieth", "seventieth",
    "eightieth", "ninetieth", "hundredth", "thousandth", "millionth",
}
EN_NUM_WORDS = {
    "zero": 0, "one": 1, "two": 2, "three": 3, "four": 4, "five": 5, "six": 6,
    "seven": 7, "eight": 8, "nine": 9, "ten": 10, "eleven": 11, "twelve": 12,
    "thirteen": 13, "fourteen": 14, "fifteen": 15, "sixteen": 16,
    "seventeen": 17, "eighteen": 18, "nineteen": 19, "twenty": 20,
    "thirty": 30, "forty": 40, "fifty": 50, "sixty": 60, "seventy": 70,
    "eighty": 80, "ninety": 90, "hundred": 100, "thousand": 1000,
    "million": 1000000, "dozen": 12,
    "first": 1, "second": 2, "third": 3, "fourth": 4, "fifth": 5, "sixth": 6,
    "seventh": 7, "eighth": 8, "ninth": 9, "tenth": 10, "eleventh": 11,
    "twelfth": 12, "thirteenth": 13, "fourteenth": 14, "fifteenth": 15,
    "sixteenth": 16, "seventeenth": 17, "eighteenth": 18, "nineteenth": 19,
    "twentieth": 20, "thirtieth": 30, "fortieth": 40, "fiftieth": 50,
    "sixtieth": 60, "seventieth": 70, "eightieth": 80, "ninetieth": 90,
    "hundredth": 100, "thousandth": 1000, "millionth": 1000000,
}
BM_NUM_WORDS = {
    "kosong": 0, "sifar": 0, "satu": 1, "dua": 2, "tiga": 3, "empat": 4,
    "lima": 5, "enam": 6, "tujuh": 7, "lapan": 8, "sembilan": 9,
    "sepuluh": 10, "sebelas": 11, "belas": 10, "puluh": 10, "ratus": 100,
    "ribu": 1000, "juta": 1000000,
    "pertama": 1, "kedua": 2, "ketiga": 3, "keempat": 4, "kelima": 5,
    "keenam": 6, "ketujuh": 7, "kelapan": 8, "kesembilan": 9,
    "kesepuluh": 10, "kesebelas": 11, "keseratus": 100, "keseribu": 1000,
}


def digit_numbers(text: str):
    """Digit nombor eksplisit dalam teks (cth. 200, 1,400)."""
    vals = set()
    for m in DIGIT_RE.finditer(text or ""):
        try:
            v = int(m.group(0).replace(",", ""))
            if len(str(v)) <= 12:
                vals.add(v)
        except ValueError:
            pass
    return vals


def extract_numbers(text: str, lang: str):
    """Nombor daripada digit + perkataan nombor + ordinal (BM/EN)."""
    t = APOS_RE.sub("", (text or "").lower())
    vals = set()
    vals |= digit_numbers(t)
    table = EN_NUM_WORDS if lang == "en" else BM_NUM_WORDS
    toks = re.findall(r"[a-z]+", t)
    i, n = 0, len(toks)
    while i < n:
        if toks[i] in table:
            j = i
            total = 0
            current = 0
            while j < n and toks[j] in table:
                w = toks[j]
                v = table[w]
                if lang == "en":
                    if w in EN_ORDINALS:
                        current += v
                        j += 1
                        break
                    if v == 100:
                        current = (current or 1) * 100
                    elif v >= 1000:
                        total += (current or 1) * v
                        current = 0
                    elif current and current % 10 == 0 and v < 10:
                        current += v
                    elif current == 0:
                        current = v
                    elif current % 100 == 0 and v < 100:
                        current += v
                    else:
                        current += v
                else:
                    if w == "puluh":
                        current = (current or 1) * 10
                    elif w == "belas":
                        current = (current or 1) + 10 if current else 10
                    elif w == "ratus":
                        current = (current or 1) * 100
                    elif w == "ribu":
                        total += (current or 1) * 1000
                        current = 0
                    elif w == "juta":
                        total += (current or 1) * 1000000
                        current = 0
                    else:
                        current += v
                j += 1
            vals.add(total + current)
            i = j
        else:
            i += 1
    return vals


# ---- glosari istilah penting (label, regex EN, regex BM, kekuatan)

GLOSSARY = [
    ("Allah", r"\ballah\b", r"allah", "medium"),
    ("Muhammad", r"\b(muhammad|mohammed)\b", r"\b(muhammad|mohammed)\b", "strong"),
    ("Prophet/Nabi", r"\b(prophet|messenger|rasul)\b", r"\b(nabi|rasul|baginda)\b", "medium"),
    ("Quran", r"\b(qur'?an|quran)\b", r"(al-?qur'?an|qur'?an|quran)", "strong"),
    ("Alhamdulillah", r"\balhamdulillah?\b", r"alhamdulillah?", "strong"),
    ("Subhanallah", r"\bsubhan\s*allah\b|\bsubhanallah\b", r"subhan\s*allah|subhanallah", "strong"),
    ("Inshallah", r"\b(in ?sha ?allah|inshallah|inshaallah)\b", r"insya|in sha|kehendak allah|izin allah", "strong"),
    ("Mashallah", r"\b(mashallah|masha ?allah)\b", r"masya|masha\s*[- ]?allah|mashallah", "strong"),
    ("Astaghfirullah", r"\bastaghfirullah\b", r"istighfar|astaghfirullah", "strong"),
    ("Syaitan", r"\b(satan|shaytan|shaitan)\b", r"syaitan|syaiton|iblis", "strong"),
    ("Syurga", r"\b(paradise|jannah|jannat|heaven)\b", r"syurga|jannah|firdaus|langit", "medium"),
    ("Neraka", r"\b(hell|jahannam|jahannum)\b", r"neraka|jahannam", "medium"),
    ("Solat", r"\b(prayer|prayers|salah|salat|pray|praying)\b", r"solat|sembahyang|beribadah|ibadat", "medium"),
    ("Puasa", r"\b(fasting|fasted|sawm)\b", r"puasa|berpuasa", "medium"),
    ("Zakat", r"\bzakat\b", r"zakat", "strong"),
    ("Haji", r"\bhajj\b", r"haji", "strong"),
    ("Umrah", r"\bumrah\b", r"umrah", "strong"),
    ("Hadis", r"\bhadith\b", r"hadis|hadith", "strong"),
    ("Malaikat", r"\b(angel|angels)\b", r"malaikat", "strong"),
    ("Ramadan", r"\bramadan\b", r"ramadan", "strong"),
    ("Raya/Eid", r"\beid\b", r"raya|aidil|eid", "strong"),
    ("Masjid", r"\b(masjid|mosque)\b", r"masjid", "strong"),
    ("Wuduk", r"\b(wudu|ablution)\b", r"wuduk|wudhu", "medium"),
    ("Taubat", r"\b(repent|repentance|tawbah|tawba)\b", r"taubat|bertaubat", "medium"),
    ("Dunia", r"\b(dunya|world)\b", r"dunia", "medium"),
    ("Akhirat", r"\b(hereafter|akhirah|afterlife)\b", r"akhirat", "medium"),
    ("Iman", r"\b(iman|faith)\b", r"iman|keimanan|kepercayaan", "medium"),
    ("Takwa", r"\btaqwa\b", r"takwa|taqwa", "medium"),
    ("Sabar", r"\b(patience|patient)\b", r"sabar|kesabaran", "medium"),
    ("Syukur", r"\b(gratitude|grateful|thankful)\b", r"syukur|kesyukuran|bersyukur", "medium"),
    ("Ibu bapa", r"\bparents\b", r"ibu ?bapa|ibu|bapa|mak|ayah", "medium"),
    ("Isteri", r"\bwife\b", r"isteri", "medium"),
    ("Suami", r"\bhusband\b", r"suami", "medium"),
    ("Anak", r"\b(children|child|kids?|son|daughter)\b", r"anak|budak|kanak", "medium"),
    ("Wang", r"\bmoney\b", r"duit|wang|harta", "medium"),
    ("Kematian", r"\b(death|died|dead|die|passed away)\b", r"mati|kematian|meninggal|mampus", "medium"),
    ("Hidup", r"\blife\b", r"hidup|kehidupan|nyawa", "medium"),
    ("Ampun", r"\bforgive(ness)?\b", r"ampun|maaf", "medium"),
    ("Ibrahim", r"\b(ibrahim|abraham)\b", r"ibrahim", "strong"),
    ("Musa", r"\b(musa|moses)\b", r"musa", "strong"),
    ("Isa", r"\b(isa|jesus)\b", r"isa", "strong"),
    ("Adam", r"\badam\b", r"adam", "strong"),
    ("Nuh", r"\b(nuh|noah)\b", r"nuh", "strong"),
    ("Yusuf", r"\b(yusuf|joseph)\b", r"yusuf", "strong"),
    ("Yunus", r"\b(yunus|jonah)\b", r"yunus", "strong"),
    ("Sulaiman", r"\b(sulaiman|solomon)\b", r"sulaiman", "strong"),
    ("Daud", r"\b(dawud|daud|david)\b", r"daud", "strong"),
    ("Maryam", r"\b(mariam|maryam|mary)\b", r"maryam", "strong"),
    ("Sunnah", r"\bsunnah\b", r"sunnah", "medium"),
    ("Sedekah", r"\b(sadaqah|charity)\b", r"sedekah|sadaqah|zakat|derma", "medium"),
]
GLOSSARY = [(label, re.compile(er, re.I), re.compile(br, re.I), strength)
            for label, er, br, strength in GLOSSARY]
STRONG_LABELS = {g[0] for g in GLOSSARY if g[3] == "strong"}

# Kata ganti / penanda wacana -> isyarat anjakan baris
CUES = [
    ("I", re.compile(r"\b(I|I'm|I've|I'll|I'd|me|my|mine|myself)\b"),
     re.compile(r"\b(saya|aku|daku|hamba)\b|-ku\b|\bku\b")),
    ("you", re.compile(r"\b(you|your|yours|you're|you'll|you've|yourself)\b", re.I),
     re.compile(r"\b(anda|awak|kamu|kau|engkau|kalian)\b|-mu\b|\bmu\b")),
    ("we", re.compile(r"\b(we|we're|we've|we'll|us|our|ours)\b", re.I),
     re.compile(r"\b(kita|kami)\b")),
    ("they", re.compile(r"\b(they|they're|they've|them|their|theirs)\b", re.I),
     re.compile(r"\b(mereka)\b")),
    ("but", re.compile(r"\bbut\b", re.I),
     re.compile(r"\b(tetapi|tapi|namun|melainkan)\b", re.I)),
    ("because", re.compile(r"\b(because|coz)\b", re.I),
     re.compile(r"\b(kerana|sebab|lantaran|sebabkan)\b", re.I)),
    ("neg", re.compile(
        r"\b(not|no|never|none|nothing|nobody|nowhere|neither|nor|without|cannot|"
        r"can't|won't|don't|doesn't|didn't|isn't|aren't|wasn't|weren't|hasn't|"
        r"haven't|hadn't|shouldn't|wouldn't|couldn't|ain't)\b", re.I),
     re.compile(r"\b(tidak|tak|bukan|belum|jangan|tiada|tanpa|takkan)\b", re.I)),
    ("want", re.compile(r"\b(want|wants|wanted|wanna)\b", re.I),
     re.compile(r"\b(mahu|nak|ingin)\b", re.I)),
    ("people", re.compile(r"\b(people|person|persons)\b", re.I),
     re.compile(r"\b(orang|manusia|umat)\b", re.I)),
]
CUE_NAMES = [c[0] for c in CUES]

SEV_ORDER = {"high": 0, "medium": 1, "low": 2}
SEV_LABEL = {"high": "🔴 Tinggi", "medium": "🟠 Sederhana", "low": "🔵 Rendah"}

# Senarai kod isu untuk jadual penerangan dalam laporan
CHECK_INFO = [
    ("ai_meaning_drift", "Disemak AI: makna BM lari jauh / terjemahan tergeser daripada EN", "Tinggi"),
    ("ai_untranslated", "Disemak AI: ayat belum diterjemah (teks BM masih dalam Bahasa Inggeris)", "Tinggi"),
    ("ai_boundary_split", "Disemak AI: sempadan baris BM tidak sepadan dgn EN (terjemahan terpotong / bercampur baris jiran)", "Tinggi"),
    ("ai_partial_translation", "Disemak AI: terjemahan BM tidak lengkap (sebahagian ayat EN ditinggalkan)", "Tinggi"),
    ("shift_suspect", "BM kelihatan lebih sepadan dengan baris jiran (kemungkinan anjakan baris)", "Sederhana"),
    ("boundary_split", "BM jauh lebih pendek drpd jangkaan & baris jiran BM jauh lebih panjang (sempadan baris mungkin tergeser)", "Sederhana"),
    ("ratio_long", "BM jauh lebih panjang daripada EN (nisbah perkataan melampau)", "Sederhana"),
    ("ratio_short", "BM jauh lebih pendek daripada EN (kemungkinan terjemahan tidak lengkap)", "Sederhana"),
    ("partial_translation", "Teks BM bercampur Inggeris (mungkin separa diterjemah)", "Sederhana"),
    ("duplicate_bm", "Teks BM sama dengan baris sebelumnya sedangkan EN berbeza", "Sederhana"),
    ("short_untranslated", "Baris pendek: teks BM sama dengan EN (mungkin belum diterjemah)", "Sederhana"),
    ("semantic_drift_run", "Liputan leksikal silang-bahasa rendah untuk ≥3 baris berturut-turut (kemungkinan BM hanyut drpd EN)", "Sederhana"),
    ("question_missing", "EN ialah soalan (?) tetapi BM tiada tanda tanya", "Sederhana"),
    ("number_mismatch", "Nombor eksplisit EN tiada dalam BM", "Sederhana"),
    ("overlap", "Masa mula baris bertindih dengan baris sebelumnya", "Sederhana"),
    ("order_gap", "Nilai 'order' tidak sepadan dengan urutan baris", "Sederhana"),
    ("same_en_bm", "Teks BM sama dengan teks EN (mungkin belum diterjemah)", "Sederhana"),
    ("mostly_same", "Sebahagian besar perkataan BM sama dengan EN", "Sederhana"),
    ("bm_looks_english", "Teks BM kelihatan masih dalam Bahasa Inggeris", "Sederhana"),
    ("en_looks_malay", "Teks EN mengandungi perkataan Bahasa Melayu", "Sederhana"),
    ("glossary_missing", "Istilah penting EN tiada padanan BM (mungkin sinonim — semak)", "Rendah"),
    ("timing_invalid", "Masa tamat <= masa mula / masa mula negatif", "Tinggi"),
    ("empty_en", "Teks English kosong", "Tinggi"),
    ("empty_bm", "Teks Bahasa Melayu kosong", "Tinggi"),
    # --- semakan keselarasan kandungan video <-> sari kata (metadata YouTube) ---
    ("content_duration_mismatch", "Sari kata berakhir melebihi tempoh video — kemungkinan sari kata milik video lain / mirror salah", "Tinggi"),
    ("content_mirror_duration_mismatch", "Tempoh mirror ($mirrorMap) berbeza jauh daripada video asal — kemungkinan mirror salah", "Tinggi"),
    ("content_duplicate", "Banyak baris EN sama persis dengan video lain — kemungkinan sari kata tersalin", "Tinggi"),
    ("content_duration_short", "Sari kata hanya meliputi sebahagian tempoh video (<80%) — mungkin tidak lengkap", "Sederhana"),
    ("content_mirror_unverified", "Entri $mirrorMap wujud tetapi metadata mirror tiada — sumber sari kata tidak dapat disahkan", "Sederhana"),
    ("content_title_keywords_absent", "Tiada kata kunci tajuk dijumpai dalam sari kata EN (isyarat lemah — semak manual)", "Rendah"),
    ("content_mirror_title_unrelated", "Tajuk mirror tidak berkongsi kata kunci dgn video asal (isyarat lemah — semak manual)", "Rendah"),
    ("content_meta_missing", "Metadata video tiada dalam cache — semakan keselarasan kandungan dilangkau", "Rendah"),
]


def analyze_video(video, ai_verdicts=None, lexicon=None, meta=None, mirror_id="", mirror_meta=None,
                  duplicate_with=None):
    subs = video["subtitles"]
    n = len(subs)
    issues = []
    seen = set()

    def add(i, code, sev, msg):
        s = subs[i]
        key = (s["order"], code)
        if key in seen:
            return
        seen.add(key)
        issues.append({
            "i": i,
            "line": s["order"],
            "start": s["start_time"],
            "end": s["end_time"],
            "en": s["target_text"],
            "bm": s["source_text"],
            "code": code,
            "sev": sev,
            "msg": msg,
            "video_level": False,
        })

    signals: list = []

    def add_signal(code, msg):
        """Isyarat lemah peringkat video (tidak dikira sebagai isu)."""
        if not any(s[0] == code for s in signals):
            signals.append((code, msg))

    def add_video(code, sev, msg):
        """Isu peringkat video (bukan baris tertentu)."""
        key = (0, code)
        if key in seen:
            return
        seen.add(key)
        issues.append({
            "i": -1,
            "line": 0,
            "start": 0.0,
            "end": 0.0,
            "en": "",
            "bm": "",
            "code": code,
            "sev": sev,
            "msg": msg,
            "video_level": True,
        })

    en_txt, bm_txt = [], []
    en_w, bm_w = [], []
    en_nums, bm_nums = [], []
    en_dig, bm_dig = [], []
    en_q, bm_q = [], []
    glo_en, glo_bm = [], []
    for s in subs:
        en = s["target_text"] or ""
        bm = s["source_text"] or ""
        en_txt.append(en)
        bm_txt.append(bm)
        en_w.append(words(en))
        bm_w.append(words(bm))
        en_nums.append(extract_numbers(en, "en"))
        bm_nums.append(extract_numbers(bm, "ms"))
        en_dig.append(digit_numbers(en))
        bm_dig.append(digit_numbers(bm))
        en_q.append(en.rstrip().endswith("?"))
        bm_q.append("?" in bm)
        glo_en.append({lab for lab, er, br, st in GLOSSARY if er.search(en)})
        glo_bm.append({lab for lab, er, br, st in GLOSSARY if br.search(bm)})

    ratios = [len(bm_w[i]) / len(en_w[i]) for i in range(n)
              if len(en_w[i]) >= 4 and len(bm_w[i]) >= 1]
    med_ratio = statistics.median(ratios) if ratios else 1.4

    shift_evidence = []

    for i, s in enumerate(subs):
        en, bm = en_txt[i], bm_txt[i]
        ew_n, bw_n = len(en_w[i]), len(bm_w[i])

        # --- struktur ---
        if not en.strip():
            add(i, "empty_en", "high", "Teks English kosong.")
        if not bm.strip():
            add(i, "empty_bm", "high", "Teks Bahasa Melayu kosong.")
        if s["end_time"] <= s["start_time"]:
            add(i, "timing_invalid", "high",
                f"Masa tamat ({s['end_time']}) <= masa mula ({s['start_time']}).")
        if s["start_time"] < 0:
            add(i, "timing_invalid", "high", "Masa mula negatif.")
        if s["order"] != i + 1:
            add(i, "order_gap", "medium",
                f"Nilai 'order' = {s['order']}, sepatutnya {i + 1}.")
        if i > 0 and s["start_time"] < subs[i - 1]["end_time"] - 0.02:
            add(i, "overlap", "medium",
                f"Masa mula ({s['start_time']}s) bertindih dengan baris sebelumnya (tamat {subs[i - 1]['end_time']}s).")

        if not en.strip() or not bm.strip():
            continue

        # --- bahasa / tidak diterjemah ---
        ne, nb = norm_text(en), norm_text(bm)
        en_common = sum(1 for w in en_w[i] if w in EN_STOP)
        if ew_n >= 3 and ne == nb and (en_common >= 2 or ew_n >= 7):
            add(i, "same_en_bm", "medium", "Teks BM sama dengan teks EN (mungkin belum diterjemah).")
        elif ew_n >= 5 and bw_n >= 4 and jaccard(en_w[i], bm_w[i]) >= 0.62 and en_common >= 2:
            add(i, "mostly_same", "medium",
                "Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah).")
        if ew_n >= 4:
            en_hits = sum(1 for w in bm_w[i] if w in EN_STOP)
            if en_hits >= 4 and en_hits / max(1, bw_n) >= 0.45:
                add(i, "bm_looks_english", "medium",
                    "Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris).")
        if ew_n >= 3:
            ml_hits = sum(1 for w in en_w[i] if w in MALAY_STOP)
            if ml_hits >= 2 and ml_hits / max(1, ew_n) >= 0.3:
                add(i, "en_looks_malay", "medium",
                    "Teks EN mengandungi perkataan Bahasa Melayu (mungkin tersalah letak).")

        # --- tanda tanya ---
        if en_q[i] and not bm_q[i]:
            add(i, "question_missing", "medium",
                "EN ialah soalan (?) tetapi BM tiada tanda tanya.")

        # --- nombor (digit eksplisit sahaja) ---
        if en_dig[i] and bm_dig[i] and not (en_dig[i] & bm_dig[i]):
            add(i, "number_mismatch", "medium",
                f"Nombor EN {sorted(en_dig[i])} tiada dalam nombor BM {sorted(bm_dig[i])}.")

        # --- istilah penting hilang (hanya istilah kuat) ---
        missing_strong = (glo_en[i] - glo_bm[i]) & STRONG_LABELS
        for lab in sorted(missing_strong):
            around = set()
            if i > 0:
                around |= glo_bm[i - 1]
            if i + 1 < n:
                around |= glo_bm[i + 1]
            if lab not in around:
                add(i, "glossary_missing", "low",
                    f"Istilah '{lab}' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak).")

        # --- nisbah panjang BM/EN ---
        if ew_n >= 3 and bw_n >= 1:
            r = bw_n / ew_n
            ratio = r / med_ratio if med_ratio else r
            if r >= 3.0 or ratio >= 2.4:
                add(i, "ratio_long", "medium",
                    f"BM jauh lebih panjang daripada EN (BM {bw_n} patah, EN {ew_n} patah; "
                    f"nisbah {r:.1f}×, median video {med_ratio:.1f}×).")
            elif r <= 0.25 or ratio <= 0.4:
                add(i, "ratio_short", "medium",
                    f"BM jauh lebih pendek daripada EN (BM {bw_n} patah, EN {ew_n} patah; "
                    f"nisbah {r:.1f}×, median video {med_ratio:.1f}×).")

        # --- terjemahan bercampur Inggeris (selepas buang petikan/kurungan Inggeris) ---
        plain_w = words(STRIP_ENGLISH_RE.sub(" ", bm))
        if len(plain_w) >= 3:
            en_hits = sum(1 for w in plain_w if w in EN_STOP)
            ml_hits = sum(1 for w in plain_w if w in MALAY_STOP)
            if ml_hits >= 1 and en_hits >= 2 and en_hits / max(1, len(plain_w)) >= 0.25:
                add(i, "partial_translation", "medium",
                    f"Teks BM bercampur Inggeris ({en_hits} perkataan Inggeris drpd {len(plain_w)} patah) — "
                    f"mungkin separa diterjemah / ayat EN tertinggal.")

        # --- baris pendek belum diterjemah (2–4 patah, BM = EN) ---
        if 2 <= ew_n <= 4 and ne == nb and any(w in EN_STOP for w in en_w[i]):
            add(i, "short_untranslated", "medium",
                "Baris pendek: teks BM sama dengan EN (mungkin belum diterjemah).")

        # --- BM sama dengan baris sebelumnya sedangkan EN berbeza ---
        if i > 0 and bw_n >= 3 and nb and nb == norm_text(bm_txt[i - 1]) and ne != norm_text(en_txt[i - 1]):
            add(i, "duplicate_bm", "medium",
                f"Teks BM sama dengan baris #{subs[i - 1]['order']} sedangkan EN berbeza (mungkin terjemahan tersalin).")

    # --- sempadan baris: BM sangat pendek & jiran BM sangat panjang (split / merge) ---
    rel_ratio = [None] * n
    for i in range(n):
        if len(en_w[i]) >= 4 and len(bm_w[i]) >= 1:
            r = len(bm_w[i]) / len(en_w[i])
            rel_ratio[i] = r / med_ratio if med_ratio else r

    split_pairs = []
    for i in range(n):
        if rel_ratio[i] is None or rel_ratio[i] > 0.55:
            continue
        for j in (i - 1, i + 1):
            if 0 <= j < n and rel_ratio[j] is not None and rel_ratio[j] >= 1.35:
                pair = (min(i, j), max(i, j))
                if pair not in split_pairs:
                    split_pairs.append(pair)
    for i, j in split_pairs:
        add(i, "boundary_split", "medium",
            f"BM baris ini jauh lebih pendek drpd jangkaan (nisbah {rel_ratio[i]:.2f}× median) manakala "
            f"baris jiran #{subs[j]['order']} jauh lebih panjang (nisbah {rel_ratio[j]:.2f}× median) — "
            f"sempadan terjemahan mungkin tergeser/terpotong.")
        add(j, "boundary_split", "medium",
            f"BM baris ini jauh lebih panjang drpd jangkaan (nisbah {rel_ratio[j]:.2f}× median) manakala "
            f"baris jiran #{subs[i]['order']} jauh lebih pendek (nisbah {rel_ratio[i]:.2f}× median) — "
            f"sempadan terjemahan mungkin tergeser/bercampur dengan baris jiran.")

    # --- hanyutan makna berterusan: liputan leksikal silang-bahasa rendah ---
    if lexicon:
        cov = [lexical_coverage(bm_txt[i], en_txt[i], lexicon) for i in range(n)]
        low = [(c is not None and c <= LEX_LOW_COVERAGE) for c in cov]
        i = 0
        while i < n:
            if low[i]:
                j = i
                while j + 1 < n and low[j + 1]:
                    j += 1
                if j - i + 1 >= LEX_DRIFT_RUN_MIN:
                    for k in range(i, j + 1):
                        add(k, "semantic_drift_run", "medium",
                            f"Liputan leksikal silang-bahasa rendah ({cov[k]:.2f}) untuk {j - i + 1} baris "
                            f"berturut-turut (#{subs[i]['order']}–#{subs[j]['order']}) — kemungkinan makna BM "
                            f"hanyut / tidak sepadan dgn EN.")
                i = j + 1
            else:
                i += 1

    # --- pengesanan anjakan: skor padanan BM_i dengan EN_i / EN_jiran ---
    en_cues, bm_cues = [], []
    for i in range(n):
        en_cues.append({name for name, er, br in CUES if er.search(en_txt[i])})
        bm_cues.append({name for name, er, br in CUES if br.search(bm_txt[i])})

    def agreement(i, j):
        """Skor padanan antara BM_i dan EN_j."""
        es, bs = en_cues[j], bm_cues[i]
        score = 0.0
        matched, mismatch = [], []
        for name in CUE_NAMES:
            e, b = name in es, name in bs
            if e and b:
                score += 1
                matched.append(name)
            elif (not e) and (not b):
                score += 0.25
            else:
                score -= 1
                mismatch.append(name)
        if en_nums[j] or bm_nums[i]:
            if en_nums[j] and bm_nums[i] and en_nums[j] == bm_nums[i]:
                score += 2
                matched.append("nombor " + str(sorted(en_nums[j])))
            elif en_nums[j] and bm_nums[i]:
                score -= 2
                mismatch.append(f"nombor {sorted(en_nums[j])}≠{sorted(bm_nums[i])}")
        ge = glo_en[j] & STRONG_LABELS
        gb = glo_bm[i] & STRONG_LABELS
        for lab in ge & gb:
            score += 2
            matched.append("istilah " + lab)
        for lab in ge - gb:
            score -= 2
            mismatch.append("istilah " + lab)
        for lab in gb - ge:
            score -= 0.5
        if en_q[j] == bm_q[i]:
            score += 1 if en_q[j] else 0.25
        else:
            score -= 1
            mismatch.append("tanda tanya")
        return score, matched, mismatch

    for i in range(n):
        if not en_txt[i].strip() or not bm_txt[i].strip():
            continue
        own, own_matches, own_mismatch = agreement(i, i)
        if not own_mismatch:
            continue
        best = None
        for j in (i - 1, i + 1):
            if 0 <= j < n:
                scj, mj, xj = agreement(i, j)
                if best is None or scj > best[0]:
                    best = (scj, j, mj, xj)
        if best and best[0] - own >= 2.5:
            scj, j, mj, xj = best
            new_matches = [m for m in mj if m not in own_matches]
            if new_matches:
                dir_label = "baris SELEPASNYA" if j > i else "baris SEBELUMNYA"
                add(i, "shift_suspect", "medium",
                    f"BM kelihatan sepadan dengan {dir_label} (#{subs[j]['order']}): "
                    f"padanan {', '.join(new_matches)}; tidak sepadan dengan EN baris ini: "
                    f"{', '.join(own_mismatch)}.")
                shift_evidence.append((i, +1 if j > i else -1))

    # --- kelompok anjakan berterusan ---
    runs = []
    by_dir = {}
    for i, d in shift_evidence:
        by_dir.setdefault(d, []).append(i)
    for d, idxs in by_dir.items():
        group = [idxs[0]]
        for x in idxs[1:]:
            if x - group[-1] <= 8:
                group.append(x)
            else:
                if len(group) >= 4:
                    runs.append((d, subs[group[0]]["order"], subs[group[-1]]["order"], len(group)))
                group = [x]
        if len(group) >= 4:
            runs.append((d, subs[group[0]]["order"], subs[group[-1]]["order"], len(group)))

    # --- semakan keselarasan kandungan video <-> sari kata ---
    content = {
        "end_time": round(max((s["end_time"] for s in subs), default=0.0), 1),
        "duration_s": None,
        "coverage": None,
        "mirror_id": mirror_id or "",
        "mirror_duration_s": None,
        "mirror_title_overlap": None,
        "duplicate_with": duplicate_with or [],
        "meta_title": "",
        "checked": False,
    }
    if meta and meta.get("duration_s"):
        dur = int(meta["duration_s"])
        end = max((s["end_time"] for s in subs), default=0.0)
        cov = end / dur if dur else None
        content.update({"duration_s": dur, "coverage": round(cov, 3) if cov else None, "checked": True})
        content["meta_title"] = meta.get("title") or video.get("title") or ""

        if cov is not None and end > dur * CONTENT_COV_MAX and (end - dur) > CONTENT_COV_SLACK_S:
            add_video(
                "content_duration_mismatch", "high",
                f"Sari kata tamat pada {fmt_time(end)} ({end:.0f}s) tetapi tempoh video hanya "
                f"{fmt_time(dur)} ({dur}s) — lebihan {end - dur:.0f}s. Kemungkinan sari kata ini milik "
                f"video LAIN (mirror salah / salinan salah).",
            )
        elif cov is not None and cov < CONTENT_COV_MIN and (dur - end) > CONTENT_COV_SLACK_S:
            sev = "high" if cov < CONTENT_COV_MIN_HIGH else "medium"
            add_video(
                "content_duration_short", sev,
                f"Sari kata hanya meliputi {cov * 100:.0f}% tempoh video (tamat {fmt_time(end)} drpd "
                f"{fmt_time(dur)}) — {dur - end:.0f}s terakhir tiada sari kata. Kemungkinan tidak lengkap.",
            )

        # --- kata kunci tajuk dalam teks sari kata EN (isyarat lemah) ---
        title_src = meta.get("title") or video.get("title") or ""
        kws = title_keywords(title_src)
        if kws:
            toks = set()
            for s in subs:
                toks.update(w.lower() for w in words(s.get("target_text") or ""))
            hits = [k for k in kws if _keyword_in_tokens(k, toks)]
            content["title_keywords"] = kws
            content["title_hits"] = hits
            if len(hits) / len(kws) <= 0.2:
                add_signal(
                    "content_title_keywords_absent",
                    f"Tiada/hampir tiada kata kunci tajuk dijumpai dalam sari kata EN "
                    f"(tajuk: {', '.join(kws[:8])}; padanan: {', '.join(hits) or 'tiada'}) — "
                    f"isyarat lemah, semak manual sama ada sari kata sepadan dgn video.",
                )

    # --- peta mirror ($mirrorMap): tempoh & tajuk mirror vs video asal ---
    if mirror_id:
        mm = mirror_meta or {}
        mdur = mm.get("duration_s")
        content["mirror_duration_s"] = mdur
        if not mm or not mdur:
            add_video(
                "content_mirror_unverified", "medium",
                f"Entri $mirrorMap '{mirror_id}' wujud tetapi metadata mirror tiada dalam cache "
                f"(`scripts/fetch_video_meta.py`) — sumber sari kata tidak dapat disahkan.",
            )
        elif meta and meta.get("duration_s"):
            src_dur = int(meta["duration_s"])
            diff = abs(mdur - src_dur)
            tol = max(CONTENT_MIRROR_DUR_SLACK_S, src_dur * CONTENT_MIRROR_DUR_TOL)
            if diff > tol:
                add_video(
                    "content_mirror_duration_mismatch", "high",
                    f"Tempoh mirror '{mirror_id}' ({fmt_time(mdur)}) berbeza {diff}s drpd video asal "
                    f"({fmt_time(src_dur)}) — kemungkinan mirror salah (video lain).",
                )
        # tajuk mirror vs tajuk video asal (isyarat lemah)
        if mm.get("title") and meta and meta.get("title"):
            j = title_overlap(meta["title"], mm["title"])
            content["mirror_title_overlap"] = j
            if j is not None and j < 0.2:
                add_signal(
                    "content_mirror_title_unrelated",
                    f"Tajuk mirror '{mirror_id}' tidak berkongsi kata kunci dgn video asal "
                    f"(asal: «{meta['title'][:70]}»; mirror: «{mm['title'][:70]}») — isyarat lemah, "
                    f"sahkan mirror ialah video yang sama.",
                )

    # --- kandungan sama persis dengan video lain ---
    if duplicate_with:
        for other_id, frac in duplicate_with:
            add_video(
                "content_duplicate", "high",
                f"{frac * 100:.0f}% baris EN sama persis dgn video lain `{other_id}` — "
                f"kemungkinan sari kata tersalin / mirror digunakan untuk dua video.",
            )

    if not content["checked"] and not mirror_id:
        add_signal(
            "content_meta_missing",
            "Metadata video tiada (tiada tempoh) — semakan keselarasan kandungan dilangkau. "
            "Jalankan `python scripts/fetch_video_meta.py`.",
        )
    content["signals"] = signals

    # --- lapisan semakan AI (jika ada): gantikan heuristik teks dengan keputusan AI ---
    cleared = 0
    reviewed_count = 0
    structural_codes = {
        "empty_en", "empty_bm", "timing_invalid", "overlap", "order_gap",
        "content_duration_mismatch", "content_mirror_duration_mismatch", "content_duplicate",
        "content_duration_short", "content_mirror_unverified", "content_title_keywords_absent",
        "content_mirror_title_unrelated", "content_meta_missing",
    }
    if ai_verdicts:
        reviewed = {ln for ln in ai_verdicts if 1 <= ln <= n}
        reviewed_count = len(reviewed)
        before = len(issues)
        issues = [x for x in issues if x["line"] not in reviewed or x["code"] in structural_codes]
        cleared = before - len(issues)
        for ln, v in sorted(ai_verdicts.items()):
            if v not in ("drift", "untranslated", "split", "partial"):
                continue
            if not (1 <= ln <= n):
                continue
            i = ln - 1
            if v == "drift":
                add(i, "ai_meaning_drift", "high",
                    "Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini.")
            elif v == "untranslated":
                add(i, "ai_untranslated", "high",
                    "Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris.")
            elif v == "split":
                add(i, "ai_boundary_split", "high",
                    "Disemak AI: sempadan baris BM tidak sepadan dgn EN — terjemahan terpotong / "
                    "bercampur dengan baris jiran.")
            else:  # partial
                add(i, "ai_partial_translation", "high",
                    "Disemak AI: terjemahan BM tidak lengkap — sebahagian ayat EN ditinggalkan.")

    return issues, med_ratio, runs, {"cleared": cleared, "reviewed": reviewed_count, "content": content}


# ---------------------------------------------------------------------------
# 3. PENJANA LAPORAN MARKDOWN
# ---------------------------------------------------------------------------


def fmt_time(seconds: float) -> str:
    seconds = max(0.0, float(seconds))
    s = int(seconds)
    h, rem = divmod(s, 3600)
    m, sec = divmod(rem, 60)
    if h > 0:
        return f"{h}:{m:02d}:{sec:02d}"
    return f"{m:02d}:{sec:02d}"


def md_escape(text: str) -> str:
    return (text or "").replace("\\", "\\\\").replace("|", "\\|").replace("\n", " ").strip()


def compress_ranges(nums) -> str:
    """Ringkaskan senarai nombor baris menjadi julat: [1,2,3,5] -> '1–3, 5'."""
    nums = sorted(set(int(x) for x in nums))
    if not nums:
        return ""
    parts = []
    start = prev = nums[0]
    for x in nums[1:]:
        if x == prev + 1:
            prev = x
        else:
            parts.append(str(start) if start == prev else f"{start}–{prev}")
            start = prev = x
    parts.append(str(start) if start == prev else f"{start}–{prev}")
    return ", ".join(parts)


def build_report(videos, failures, results, args, ai_meta=None, meta_date=""):
    now = datetime.now().strftime("%Y-%m-%d %H:%M")
    scanned_ok = [v for v in videos if v["scan_ok"]]
    total_lines = sum(len(v["subtitles"]) for v in scanned_ok)
    total_issues = sum(len(results[v["youtube_video_id"]]["issues"]) for v in scanned_ok)
    sev_count = Counter()
    for v in scanned_ok:
        for x in results[v["youtube_video_id"]]["issues"]:
            sev_count[x["sev"]] += 1
    code_count = Counter()
    for v in scanned_ok:
        for x in results[v["youtube_video_id"]]["issues"]:
            code_count[x["code"]] += 1
    with_issues = [v for v in scanned_ok if results[v["youtube_video_id"]]["issues"]]
    clean = [v for v in scanned_ok if not results[v["youtube_video_id"]]["issues"]]
    special_n = sum(1 for v in scanned_ok if v["kind"] == "special")
    regular_n = sum(1 for v in scanned_ok if v["kind"] == "regular")
    cleared_total = sum(results[v["youtube_video_id"]].get("cleared", 0) for v in scanned_ok)
    reviewed_total = sum(results[v["youtube_video_id"]].get("reviewed", 0) for v in scanned_ok)
    ai_drift_total = code_count.get("ai_meaning_drift", 0)
    ai_untrans_total = code_count.get("ai_untranslated", 0)
    ai_split_total = code_count.get("ai_boundary_split", 0)
    ai_partial_total = code_count.get("ai_partial_translation", 0)

    special_runs = []
    for v in scanned_ok:
        r = results[v["youtube_video_id"]]["runs"]
        if r:
            special_runs.append((v, r))

    # Semakan keselarasan kandungan video <-> sari kata
    content_checked = [v for v in scanned_ok if (results[v["youtube_video_id"]].get("content") or {}).get("checked")]
    content_rows = []
    for v in scanned_ok:
        c = results[v["youtube_video_id"]].get("content") or {}
        if not c:
            continue
        cf = [x for x in results[v["youtube_video_id"]]["issues"] if x["code"].startswith("content_")]
        content_rows.append((v, c, cf))
    content_flagged = [t for t in content_rows if any(x["sev"] in ("high", "medium") for x in t[2])]
    content_flagged.sort(key=lambda t: (-sum(1 for x in t[2] if x["sev"] == "high"), t[0]["title"].lower()))

    # Ringkasan isu 🔴 Tinggi per video (susunan: paling banyak isu tinggi dahulu)
    high_by_video = []
    for v in scanned_ok:
        hi = [x for x in results[v["youtube_video_id"]]["issues"] if x["sev"] == "high"]
        if hi:
            high_by_video.append((v, hi))
    high_by_video.sort(key=lambda t: (-len(t[1]), 0 if t[0]["kind"] == "special" else 1, t[0]["order"]))

    lines = []
    add = lines.append

    add("# 🧪 Laporan Semakan Sari Kata Video (English ↔ Bahasa Melayu)")
    add("")
    add("> **Dijana oleh:** `scripts/scan_subtitles.py` — laporan sahaja, **tiada pembetulan automatik dibuat**.")
    add(f"> **Tarikh semakan:** {now}")
    add(f"> **Skop:** {('Semua video' if args.include_inactive else 'Video aktif sahaja')} — "
        f"{special_n} video Special + {regular_n} video Video = **{len(scanned_ok)} video**, "
        f"**{total_lines:,} baris sari kata**")
    add("> **Mod:** Semak laporan → buka seeder yang dirujuk → betulkan secara manual.")
    if ai_meta:
        add(f"> **Semakan AI:** lapisan semakan makna (AI) telah dijalankan pada "
            f"{ai_meta.get('reviewed_at', '-')}. "
            f"Heuristik yang tersasar (terjemahan natural) telah dibatalkan; "
            f"**ayat belum diterjemah**, **ayat yang maknanya lari jauh**, "
            f"**sempadan baris tergeser** dan **terjemahan tidak lengkap** ditanda 🔴 Tinggi.")
    if meta_date:
        add(f"> **Keselarasan kandungan video ↔ sari kata:** metadata YouTube (cache `scripts/video_meta_cache.json`, "
            f"diambil {meta_date}) — {len(content_checked)}/{len(scanned_ok)} video mempunyai tempoh video. "
            f"Semakan: tempoh sari kata vs tempoh video, tempoh & tajuk mirror (`$mirrorMap`), "
            f"kata kunci tajuk dalam sari kata, dan sari kata sama persis antara video.")
    add("")
    add("---")
    add("")
    add("## 🔎 Ringkasan")
    add("")
    add("| Perkara | Nilai |")
    add("|---|---|")
    add(f"| ✅ Video berjaya discan | **{len(scanned_ok)} / {len(scanned_ok) + len(failures)}** |")
    add(f"| Video gagal discan | {len(failures)} |")
    add(f"| Jumlah baris sari kata | {total_lines:,} |")
    add(f"| Video tanpa isu | {len(clean)} |")
    add(f"| Video dengan isu | {len(with_issues)} |")
    add(f"| Jumlah isu dikekalkan | **{total_issues}** |")
    add(f"| 🔴 Tinggi | {sev_count.get('high', 0)} |")
    add(f"| 🟠 Sederhana | {sev_count.get('medium', 0)} |")
    add(f"| 🔵 Rendah | {sev_count.get('low', 0)} |")
    if ai_meta:
        add(f"| 🤖 Baris disemak oleh AI (dinilai semula) | {reviewed_total} |")
        add(f"| 🔴 Tinggi — ayat belum diterjemah (AI) | {ai_untrans_total} |")
        add(f"| 🔴 Tinggi — makna lari jauh (AI) | {ai_drift_total} |")
        add(f"| 🔴 Tinggi — sempadan baris tergeser / terpotong (AI) | {ai_split_total} |")
        add(f"| 🔴 Tinggi — terjemahan tidak lengkap (AI) | {ai_partial_total} |")
        add(f"| 🟠 Isu heuristik teks digantikan/dibersihkan oleh semakan AI | {cleared_total} |")
    add(f"| 🔀 Video dgn kemungkinan anjakan berterusan | {len(special_runs)} |")
    add(f"| 🎯 Video disemak keselarasan kandungan (ada tempoh video) | {len(content_checked)} / {len(scanned_ok)} |")
    add(f"| 🎯 Video ditanda isu keselarasan kandungan (🔴/🟠) | **{len(content_flagged)}** |")
    add("")

    if high_by_video:
        add("### 🔴 Isu Tinggi — perlu tindakan")
        add("")
        add("| Video | Kategori | Tajuk | Baris terjejas | 🔴 Belum diterjemah | 🔴 Makna lari jauh | 🔴 Sempadan tergeser | 🔴 Tidak lengkap | 🔴 Kandungan video |")
        add("|---|---|---|---|---|---|---|---|---|")
        for v, hi in high_by_video:
            vid = v["youtube_video_id"]
            n_un = sum(1 for x in hi if x["code"] == "ai_untranslated")
            n_dr = sum(1 for x in hi if x["code"] == "ai_meaning_drift")
            n_sp = sum(1 for x in hi if x["code"] == "ai_boundary_split")
            n_pa = sum(1 for x in hi if x["code"] == "ai_partial_translation")
            n_cn = sum(1 for x in hi if x["code"].startswith("content_"))
            ranges = compress_ranges([x["line"] for x in hi if x["line"] > 0]) or "—"
            add(f"| `{vid}` | {md_escape(v['category'])} | {md_escape(v['title'])} | {ranges} | {n_un} | {n_dr} | {n_sp} | {n_pa} | {n_cn} |")
        add("")

    if content_rows:
        add("### 🎯 Keselarasan kandungan video ↔ sari kata")
        add("")
        add("> Semakan silang menggunakan metadata YouTube (tajuk, saluran, tempoh) dalam "
            "`scripts/video_meta_cache.json`. Tujuannya mengesan sari kata yang **milik video lain** "
            "(kesilapan mirror / salinan salah) — kesilapan lepas: `w8G2piyhNlY` dipetakan ke mirror "
            "`7izUfgg4zX0` (khutbah lain) menyebabkan semua sari kata salah.")
        add("")
        add("| Video | Tajuk | Tempoh video | Sari kata tamat | Liputan | Mirror | Tempoh mirror | Isu |")
        add("|---|---|---|---|---|---|---|---|")
        for v, c, cf in content_flagged:
            vid = v["youtube_video_id"]
            dur = c.get("duration_s")
            cov = c.get("coverage")
            dur_txt = fmt_time(dur) if dur else "—"
            end_txt = fmt_time(c.get("end_time") or 0)
            cov_txt = f"{cov * 100:.0f}%" if cov is not None else "—"
            mir = c.get("mirror_id") or "—"
            mdur = c.get("mirror_duration_s")
            mir_txt = fmt_time(mdur) if mdur else ("tiada data" if mir != "—" else "—")
            codes = ", ".join(sorted({x["code"] for x in cf}))
            add(f"| `{vid}` | {md_escape(v['title'])} | {dur_txt} | {end_txt} | {cov_txt} | "
                f"{md_escape(mir)} | {mir_txt} | {md_escape(codes)} |")
        add("")
        if content_flagged:
            add("**Butiran isu keselarasan kandungan:**")
            add("")
            for v, c, cf in content_flagged:
                vid = v["youtube_video_id"]
                add(f"- `{vid}` — {md_escape(v['title'])}")
                for x in cf:
                    sev_txt = SEV_LABEL[x["sev"]]
                    add(f"  - {sev_txt}: {md_escape(x['msg'])}")
            add("")
        semi = [v for v in scanned_ok
                if (results[v["youtube_video_id"]].get("content") or {}).get("signals")]
        if semi:
            add("**Isyarat lemah (bukan isu — semak manual jika berkaitan):**")
            add("")
            for v in semi:
                vid = v["youtube_video_id"]
                for code, msg in results[vid]["content"]["signals"]:
                    add(f"- `{code}` — `{vid}` — {md_escape(v['title'])}: {md_escape(msg)}")
            add("")

    if failures:
        add("### ❌ Fail gagal diproses")
        add("")
        add("| Fail | Sebab |")
        add("|---|---|")
        for name, reason in failures:
            add(f"| `{md_escape(name)}` | {md_escape(reason)} |")
        add("")

    if special_runs:
        add("### 🔀 Video dengan kemungkinan anjakan berterusan (semak segera!)")
        add("")
        add("| Video | Tajuk | Baris (julat) | Bil. baris ditanda | Arah |")
        add("|---|---|---|---|---|")
        for v, runs in special_runs:
            vid = v["youtube_video_id"]
            for d, lo, hi, cnt in runs:
                arah = "BM sepadan dgn baris SELEPASNYA" if d > 0 else "BM sepadan dgn baris SEBELUMNYA"
                add(f"| `{vid}` | {md_escape(v['title'])} | {lo}–{hi} | {cnt} | {arah} |")
        add("")

    add("### Isu mengikut jenis")
    add("")
    add("| Kod | Maksud | Tahap | Bilangan |")
    add("|---|---|---|---|")
    for code, desc, level in CHECK_INFO:
        cnt = code_count.get(code, 0)
        add(f"| `{code}` | {desc} | {level} | {cnt} |")
    other_codes = [c for c in code_count if c not in {x[0] for x in CHECK_INFO}]
    for code in other_codes:
        add(f"| `{code}` | (lain-lain) | — | {code_count[code]} |")
    add("")
    add("> 📌 Nota: Isu 🔴 Tinggi (`ai_untranslated` / `ai_meaning_drift` / `ai_boundary_split` / "
        "`ai_partial_translation`) ialah keputusan **semakan AI** (teks BM masih Inggeris, maknanya lari jauh, "
        "sempadan baris tergeser/terpotong, atau terjemahan tidak lengkap). Isu 🟠/🔵 ialah sisa heuristik "
        "yang belum dibatalkan AI — terjemahan natural yang sah (sinonim/struktur ayat berbeza) tidak dianggap isu.")
    add("")
    add("---")
    add("")
    add("## ✅ Senarai Video Discan")
    add("")
    add("| # | Scan | Kategori | Video ID | Tajuk | Baris | Isu |")
    add("|---|---|---|---|---|---|---|")
    ordered = sorted(scanned_ok, key=lambda v: (0 if v["kind"] == "special" else 1, v["order"], v["title"].lower()))
    for idx, v in enumerate(ordered, 1):
        vid = v["youtube_video_id"]
        res = results[vid]
        n_issue = len(res["issues"])
        mark = "✅" if v["scan_ok"] else "❌"
        isu_txt = str(n_issue) if n_issue else "—"
        add(f"| {idx} | {mark} | {md_escape(v['category'])} | `{vid}` | {md_escape(v['title'])} | {len(v['subtitles'])} | {isu_txt} |")
    add("")
    add(f"> ✅ = berjaya discan. Video dengan **Isu = —** bermakna tiada isu dikesan oleh semakan automatik.")
    add("")
    add("---")
    add("")
    add("## 📋 Laporan Terperinci Per Video (yang mempunyai isu)")
    add("")
    if not with_issues:
        add("Tiada isu dikesan pada semua video yang discan. 🎉")
        add("")
    detailed = sorted(
        with_issues,
        key=lambda v: (-len(results[v["youtube_video_id"]]["issues"]),
                       0 if v["kind"] == "special" else 1, v["order"]),
    )
    for pos, v in enumerate(detailed, 1):
        vid = v["youtube_video_id"]
        res = results[vid]
        issues = sorted(res["issues"], key=lambda x: (SEV_ORDER[x["sev"]], x["line"], x["code"]))
        sc = Counter(x["sev"] for x in issues)
        add(f"### {pos}. `{vid}` — {md_escape(v['title'])}")
        add("")
        seed_ref = v["source_file"].replace(" (blok #", " › blok #").replace(")", "")
        add(f"- **Kategori:** {md_escape(v['category'])} · **Jumlah baris:** {len(v['subtitles'])} · "
            f"**Seeder:** `{seed_ref}`" +
            (f" · **Baris `video_progress_special.md`:** #{v['progress_row']}" if v.get("progress_row") else ""))
        add(f"- **Isu:** {len(issues)} — 🔴 {sc.get('high', 0)} · 🟠 {sc.get('medium', 0)} · 🔵 {sc.get('low', 0)}"
            + (f" · 🤖 {res.get('reviewed', 0)} baris disemak AI" if res.get("reviewed") else ""))
        if res["runs"]:
            run_txt = []
            for d, lo, hi, cnt in res["runs"]:
                arah = "BM sepadan dgn baris SELEPASNYA" if d > 0 else "BM sepadan dgn baris SEBELUMNYA"
                run_txt.append(f"baris **{lo}–{hi}** ({cnt} baris ditanda; {arah})")
            add("- 🔀 **Kemungkinan anjakan berterusan:** " + "; ".join(run_txt))
        add("")
        add("| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |")
        add("|---|---|---|---|---|---|")
        for x in issues:
            sev_txt = SEV_LABEL[x["sev"]]
            if x.get("video_level"):
                add(f"| — | — | — | — | {sev_txt} | {md_escape(x['msg'])} |")
            else:
                add(f"| {x['line']} | {fmt_time(x['start'])} | {md_escape(x['en'])} | {md_escape(x['bm'])} | "
                    f"{sev_txt} | {md_escape(x['msg'])} |")
        add("")

    add("---")
    add("")
    add("## 🛠️ Cara Jalankan Semula")
    add("")
    add("```bash")
    add("python scripts/scan_subtitles.py                    # scan semua video aktif → tulis video_test.md")
    add("python scripts/scan_subtitles.py --scope special     # hanya video /special")
    add("python scripts/scan_subtitles.py --scope regular     # hanya video /video")
    add("python scripts/scan_subtitles.py --include-inactive  # termasuk video yang disembunyikan")
    add("python scripts/scan_subtitles.py --video PYbU9cRrtFc # scan satu video sahaja")
    add("```")
    add("")
    add("> Lapisan semakan AI: keputusan semakan makna disimpan dalam `scripts/ai_review_subtitles.json` "
        "(`ok` / `drift` / `untranslated` / `split` / `partial` per baris). AI mengatasi heuristik teks untuk "
        "baris yang disemak. `split` = sempadan baris BM tergeser/terpotong; `partial` = terjemahan BM tidak lengkap.")
    add("")
    add("> Tool ini **tidak mengubah** seeder/sari kata. Selepas semakan manual, betulkan terus dalam fail seeder "
        "yang dirujuk (atau minta pembetulan dibuat), kemudian jalankan semula tool ini untuk mengesahkan.")
    add("")
    return "\n".join(lines) + "\n"


# ---------------------------------------------------------------------------
# 4. MAIN
# ---------------------------------------------------------------------------


def main():
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    except Exception:  # noqa: BLE001
        pass

    ap = argparse.ArgumentParser(description="Scan subtitle video English<->BM dan jana laporan video_test.md (laporan sahaja).")
    ap.add_argument("--scope", choices=["all", "special", "regular"], default="all",
                    help="Skop video: all (default), special, regular")
    ap.add_argument("--include-inactive", action="store_true",
                    help="Termasuk video yang tidak aktif (is_active=false)")
    ap.add_argument("--video", default="",
                    help="Hanya scan video ID ini (boleh guna koma untuk beberapa ID)")
    ap.add_argument("--report", default=DEFAULT_REPORT,
                    help=f"Laluan fail laporan (default: {DEFAULT_REPORT})")
    args = ap.parse_args()

    videos, failures = load_videos()
    progress_rows = load_special_progress_rows()
    for v in videos:
        v["progress_row"] = progress_rows.get(v["youtube_video_id"])

    selected = []
    wanted = {x.strip() for x in args.video.split(",") if x.strip()}
    for v in videos:
        if args.scope == "special" and v["kind"] != "special":
            continue
        if args.scope == "regular" and v["kind"] != "regular":
            continue
        if not wanted and not args.include_inactive and not v["is_active"]:
            continue
        if wanted and v["youtube_video_id"] not in wanted:
            continue
        selected.append(v)

    if not selected:
        print("Tiada video untuk discan (semak skop / --include-inactive / --video).")
        return 1

    ai_review = load_ai_review()
    ai_verdicts = (ai_review or {}).get("verdicts", {})

    # Kamus silang-bahasa ringan (PMI) untuk kesan hanyutan makna — dibina daripada video aktif
    lexicon = build_cross_lexicon([v for v in videos if v["is_active"]])

    # Metadata YouTube (cache) + peta mirror + kesan sari kata tersalin
    video_meta = load_video_meta()
    meta_date = load_meta_cache_date()
    mirror_map = load_mirror_map()
    dup_map = detect_duplicate_content([v for v in videos if v["is_active"]])
    print(f"Semakan keselarasan kandungan: metadata={'ada' if video_meta else 'TIADA'} ({meta_date or '-'}) | "
          f"peta mirror={len(mirror_map)} | pasangan sari kata sama={sum(len(x) for x in dup_map.values()) // 2}")

    results = {}
    for v in selected:
        vid = v["youtube_video_id"]
        mis = mirror_map.get(vid, "")
        issues, med_ratio, runs, ai_stats = analyze_video(
            v, ai_verdicts.get(vid), lexicon,
            meta=(video_meta or {}).get(vid),
            mirror_id=mis,
            mirror_meta=((video_meta or {}).get(mis) if mis else None),
            duplicate_with=dup_map.get(vid),
        )
        results[vid] = {
            "issues": issues,
            "med_ratio": med_ratio,
            "runs": runs,
            "cleared": ai_stats.get("cleared", 0),
            "reviewed": ai_stats.get("reviewed", 0),
            "content": ai_stats.get("content", {}),
        }
        v["scan_ok"] = True

    report = build_report(
        selected, failures, results, args,
        ai_meta=(ai_review or {}).get("meta"),
        meta_date=meta_date,
    )
    report_path = args.report if os.path.isabs(args.report) else os.path.join(REPO_ROOT, args.report)
    with open(report_path, "w", encoding="utf-8", newline="\n") as fh:
        fh.write(report)

    total_issues = sum(len(r["issues"]) for r in results.values())
    clean = sum(1 for r in results.values() if not r["issues"])
    runs_videos = sum(1 for r in results.values() if r["runs"])
    high = sum(1 for r in results.values() for x in r["issues"] if x["sev"] == "high")
    cleared = sum(r.get("cleared", 0) for r in results.values())
    print(f"Selesai: {len(selected)} video discan | {sum(len(v['subtitles']) for v in selected)} baris | "
          f"{total_issues} isu (🔴 {high}) | {clean} video bersih | {runs_videos} video dgn kemungkinan anjakan | "
          f"AI dibatalkan {cleared} baris")
    print(f"Laporan: {report_path}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
