#!/usr/bin/env python3
"""
Ambil metadata video YouTube (tajuk, saluran, tempoh) untuk semakan keselarasan
kandungan video <-> sari kata dalam `scripts/scan_subtitles.py`.

Metadata disimpan dalam `scripts/video_meta_cache.json` supaya `scan_subtitles.py`
boleh berjalan **tanpa internet**. Skrip ini hanya perlu dijalankan semula bila
ada video baharu atau untuk menyegarkan cache.

  Metadata yang diambil:
    - oEmbed YouTube (https://www.youtube.com/oembed) -> title, author_name, author_url
    - Senarai video saluran (yt-dlp --flat-playlist) -> duration_s bagi setiap video

  Ia juga mengambil metadata bagi ID mirror yang dirujuk oleh `$mirrorMap` dalam
  `Admin\\VideoController` supaya peta mirror boleh disemak terhadap video asal
  (tempoh & tajuk mesti sepadan — kesilapan lepas: `w8G2piyhNlY` memetakan ke
  `7izUfgg4zX0` yang merupakan khutbah lain).

Penggunaan:
    python scripts/fetch_video_meta.py            # ambil yang belum ada dalam cache
    python scripts/fetch_video_meta.py --refresh  # ambil semula semua
"""

import argparse
import json
import os
import re
import subprocess
import sys
import time

REPO_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

CACHE_FILE = os.path.join(REPO_ROOT, "scripts", "video_meta_cache.json")
VIDEO_CONTROLLER = os.path.join(
    REPO_ROOT, "backend", "app", "Http", "Controllers", "Admin", "VideoController.php"
)

HEADERS = {
    "User-Agent": (
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 "
        "(KHTML, like Gecko) Chrome/131.0 Safari/537.36"
    ),
    "Accept-Language": "en-US,en;q=0.9",
}


def load_cache():
    if os.path.exists(CACHE_FILE):
        try:
            data = json.load(open(CACHE_FILE, encoding="utf-8"))
            if isinstance(data, dict):
                data.setdefault("videos", {})
                data.setdefault("channels", {})
                return data
        except Exception:  # noqa: BLE001
            pass
    return {"videos": {}, "channels": {}}


def save_cache(cache):
    cache["fetched_at"] = time.strftime("%Y-%m-%d")
    with open(CACHE_FILE, "w", encoding="utf-8", newline="\n") as f:
        json.dump(cache, f, ensure_ascii=False, indent=1)
        f.write("\n")


def load_mirror_map():
    try:
        t = open(VIDEO_CONTROLLER, encoding="utf-8").read()
    except OSError:
        return {}
    m = re.search(r"\$mirrorMap\s*=\s*\[(.*?)\];", t, re.S)
    if not m:
        return {}
    return dict(re.findall(r"'([A-Za-z0-9_\-]+)'\s*=>\s*'([A-Za-z0-9_\-]+)'", m.group(1)))


def oembed(video_id):
    import requests

    for attempt in range(3):
        try:
            r = requests.get(
                "https://www.youtube.com/oembed",
                params={"url": f"https://www.youtube.com/watch?v={video_id}", "format": "json"},
                headers=HEADERS,
                timeout=15,
            )
            if r.status_code == 200:
                j = r.json()
                return {
                    "title": j.get("title", ""),
                    "channel": j.get("author_name", ""),
                    "channel_url": j.get("author_url", ""),
                    "error": "",
                }
            if r.status_code in (429, 500, 502, 503):
                time.sleep(2 * (attempt + 1))
                continue
            return {"error": f"HTTP {r.status_code}"}
        except Exception:  # noqa: BLE001
            time.sleep(1 + attempt)
    return {"error": "gagal dihubungi"}


def watch_page_meta(video_id):
    """Fallback: baca halaman tonton untuk duration & title (jika oEmbed gagal)."""
    import requests

    try:
        r = requests.get(
            f"https://www.youtube.com/watch?v={video_id}&hl=en&gl=US",
            headers=HEADERS, timeout=20,
        )
        if r.status_code != 200:
            return {}
        txt = r.text
        out = {}
        dm = re.search(r'"lengthSeconds":"(\d+)"', txt)
        if dm:
            out["duration_s"] = int(dm.group(1))
        tm = re.search(r'"title":"((?:[^"\\]|\\.){3,300})","lengthSeconds"', txt)
        if tm:
            try:
                out["title"] = json.loads('"' + tm.group(1) + '"')
            except Exception:  # noqa: BLE001
                pass
        return out
    except Exception:  # noqa: BLE001
        return {}


def fetch_channel_durations(channel_url, timeout=600):
    """Pulangkan {video_id: duration_s} bagi semua video awam saluran (flat playlist)."""
    url = channel_url.rstrip("/") + "/videos"
    try:
        r = subprocess.run(
            [sys.executable, "-m", "yt_dlp", "--flat-playlist", "--print", "%(id)s|%(duration)s", url],
            capture_output=True, text=True, encoding="utf-8", errors="replace", timeout=timeout,
        )
    except Exception:  # noqa: BLE001
        return {}
    out = {}
    for ln in (r.stdout or "").splitlines():
        if "|" not in ln:
            continue
        vid, dl = ln.split("|", 1)
        vid = vid.strip()
        dl = dl.strip()
        if vid and dl.replace(".", "", 1).isdigit():
            out[vid] = int(float(dl))
    return out


def main():
    ap = argparse.ArgumentParser(description="Ambil metadata YouTube -> scripts/video_meta_cache.json")
    ap.add_argument("--refresh", action="store_true", help="Ambil semula semua metadata (abaikan cache)")
    ap.add_argument("--no-channels", action="store_true", help="Jangan ambil senarai saluran (tiada tempoh)")
    args = ap.parse_args()

    import scan_subtitles as S  # import lambat supaya --help cepat

    cache = load_cache()
    vids = cache["videos"]
    video_rows, _ = S.load_videos()
    active = [v["youtube_video_id"] for v in video_rows if v["is_active"]]
    mirror = load_mirror_map()
    mirror_ids = [mirror[v] for v in active if v in mirror]

    targets = [(vid, "video") for vid in active] + [(vid, "mirror") for vid in mirror_ids]
    todo = [(vid, kind) for vid, kind in targets if args.refresh or vid not in vids or vids[vid].get("error")]
    print(f"video aktif: {len(active)} | mirror: {len(set(mirror_ids))} | perlu diambil: {len(todo)}", flush=True)

    for i, (vid, kind) in enumerate(todo, 1):
        info = oembed(vid)
        info["kind"] = kind
        vids.setdefault(vid, {}).update(info)
        if info.get("error"):
            fb = watch_page_meta(vid)
            if fb:
                vids[vid].update(fb)
                if fb.get("title"):
                    vids[vid]["error"] = ""
        if i % 20 == 0:
            print(f"  oEmbed {i}/{len(todo)}", flush=True)
        time.sleep(0.15)
    save_cache(cache)

    if args.no_channels:
        print("Selesai (tanpa senarai saluran).")
        return 0

    # ---- tempoh dari senarai saluran ----
    channels = cache["channels"]
    need_channels = []
    for vid, kind in targets:
        ch_url = (vids.get(vid) or {}).get("channel_url") or ""
        if ch_url and not (ch_url in channels and not args.refresh):
            if ch_url not in need_channels:
                need_channels.append(ch_url)
        elif ch_url and args.refresh:
            if ch_url not in need_channels:
                need_channels.append(ch_url)

    print(f"saluran perlu discan: {len(need_channels)}", flush=True)
    for i, ch_url in enumerate(need_channels, 1):
        dmap = fetch_channel_durations(ch_url)
        channels[ch_url] = {"count": len(dmap), "fetched_at": time.strftime("%Y-%m-%d"), "durations": dmap}
        print(f"  [{i}/{len(need_channels)}] {ch_url} -> {len(dmap)} video", flush=True)
        save_cache(cache)

    # ---- isi duration_s ----
    filled = 0
    for vid, info in vids.items():
        if info.get("duration_s"):
            continue
        if args.refresh:
            info.pop("duration_s", None)
        ch_url = info.get("channel_url") or ""
        d = (channels.get(ch_url) or {}).get("durations", {}).get(vid)
        if d:
            info["duration_s"] = d
            filled += 1

    # ---- kecilkan cache: simpan tempoh hanya bagi ID yang dirujuk ----
    wanted = set(active) | set(mirror_ids)
    for ch_url, ch in channels.items():
        ch["durations"] = {k: v for k, v in ch.get("durations", {}).items() if k in wanted}
    save_cache(cache)
    print(f"duration_s diisi: {filled} | jumlah rekod: {len(vids)} | cache: {CACHE_FILE}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
