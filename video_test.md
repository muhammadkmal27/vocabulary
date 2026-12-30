# 🧪 Laporan Semakan Sari Kata Video (English ↔ Bahasa Melayu)

> **Dijana oleh:** `scripts/scan_subtitles.py` — laporan sahaja, **tiada pembetulan automatik dibuat**.
> **Tarikh semakan:** 2026-12-30 09:49
> **Skop:** Video aktif sahaja — 40 video Special + 107 video Video = **147 video**, **51,546 baris sari kata**
> **Mod:** Semak laporan → buka seeder yang dirujuk → betulkan secara manual.
> **Semakan AI:** lapisan semakan makna (AI) telah dijalankan pada 2026-12-30. Heuristik yang tersasar (terjemahan natural) telah dibatalkan; **ayat belum diterjemah**, **ayat yang maknanya lari jauh**, **sempadan baris tergeser** dan **terjemahan tidak lengkap** ditanda 🔴 Tinggi.
> **Keselarasan kandungan video ↔ sari kata:** metadata YouTube (cache `scripts/video_meta_cache.json`, diambil 2026-12-30) — 147/147 video mempunyai tempoh video. Semakan: tempoh sari kata vs tempoh video, tempoh & tajuk mirror (`$mirrorMap`), kata kunci tajuk dalam sari kata, dan sari kata sama persis antara video.

---

## 🔎 Ringkasan

| Perkara | Nilai |
|---|---|
| ✅ Video berjaya discan | **147 / 147** |
| Video gagal discan | 0 |
| Jumlah baris sari kata | 51,546 |
| Video tanpa isu | 145 |
| Video dengan isu | 2 |
| Jumlah isu dikekalkan | **2** |
| 🔴 Tinggi | 0 |
| 🟠 Sederhana | 2 |
| 🔵 Rendah | 0 |
| 🤖 Baris disemak oleh AI (dinilai semula) | 643 |
| 🔴 Tinggi — ayat belum diterjemah (AI) | 0 |
| 🔴 Tinggi — makna lari jauh (AI) | 0 |
| 🔴 Tinggi — sempadan baris tergeser / terpotong (AI) | 0 |
| 🔴 Tinggi — terjemahan tidak lengkap (AI) | 0 |
| 🟠 Isu heuristik teks digantikan/dibersihkan oleh semakan AI | 432 |
| 🔀 Video dgn kemungkinan anjakan berterusan | 0 |
| 🎯 Video disemak keselarasan kandungan (ada tempoh video) | 147 / 147 |
| 🎯 Video ditanda isu keselarasan kandungan (🔴/🟠) | **2** |

### 🎯 Keselarasan kandungan video ↔ sari kata

> Semakan silang menggunakan metadata YouTube (tajuk, saluran, tempoh) dalam `scripts/video_meta_cache.json`. Tujuannya mengesan sari kata yang **milik video lain** (kesilapan mirror / salinan salah) — kesilapan lepas: `w8G2piyhNlY` dipetakan ke mirror `7izUfgg4zX0` (khutbah lain) menyebabkan semua sari kata salah.

| Video | Tajuk | Tempoh video | Sari kata tamat | Liputan | Mirror | Tempoh mirror | Isu |
|---|---|---|---|---|---|---|---|
| `fEif1GIWhFg` | Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026 | 41:52 | 41:46 | 100% | 8NvN8o_z5Jk | tiada data | content_mirror_unverified |
| `xxzQDuyjWj4` | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk | 31:51 | 31:52 | 100% | H2Ya4EyMiDA | tiada data | content_mirror_unverified |

**Butiran isu keselarasan kandungan:**

- `fEif1GIWhFg` — Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026
  - 🟠 Sederhana: Entri $mirrorMap '8NvN8o_z5Jk' wujud tetapi metadata mirror tiada dalam cache (`scripts/fetch_video_meta.py`) — sumber sari kata tidak dapat disahkan.
- `xxzQDuyjWj4` — NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk
  - 🟠 Sederhana: Entri $mirrorMap 'H2Ya4EyMiDA' wujud tetapi metadata mirror tiada dalam cache (`scripts/fetch_video_meta.py`) — sumber sari kata tidak dapat disahkan.

**Isyarat lemah (bukan isu — semak manual jika berkaitan):**

- `content_title_keywords_absent` — `w8G2piyhNlY` — B+ \| Jumu'ah Talk \| Mufti Menk: Tiada/hampir tiada kata kunci tajuk dijumpai dalam sari kata EN (tajuk: jumu'ah; padanan: tiada) — isyarat lemah, semak manual sama ada sari kata sepadan dgn video.
- `content_title_keywords_absent` — `Gm4VfyGL5ic` — NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds: Tiada/hampir tiada kata kunci tajuk dijumpai dalam sari kata EN (tajuk: deceived, leeds; padanan: tiada) — isyarat lemah, semak manual sama ada sari kata sepadan dgn video.
- `content_mirror_title_unrelated` — `Gm4VfyGL5ic` — NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds: Tajuk mirror '3ova8-S26TQ' tidak berkongsi kata kunci dgn video asal (asal: «NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds»; mirror: «DON'T LET AI DESTROY YOUR FAITH! \| Protect Your Imaan in the Age of AI») — isyarat lemah, sahkan mirror ialah video yang sama.
- `content_title_keywords_absent` — `VespH2F_Jyc` — LEARN ENGLISH naturally with this VLOG #5: Tiada/hampir tiada kata kunci tajuk dijumpai dalam sari kata EN (tajuk: comprehensible, english, input, learn, naturally, vlog; padanan: tiada) — isyarat lemah, semak manual sama ada sari kata sepadan dgn video.
- `content_title_keywords_absent` — `I03-zigVvHs` — LEARN ENGLISH naturally while travelling: Tiada/hampir tiada kata kunci tajuk dijumpai dalam sari kata EN (tajuk: comprehensible, english, input, learn, naturally, travelling, while; padanan: learn) — isyarat lemah, semak manual sama ada sari kata sepadan dgn video.

### Isu mengikut jenis

| Kod | Maksud | Tahap | Bilangan |
|---|---|---|---|
| `ai_meaning_drift` | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada EN | Tinggi | 0 |
| `ai_untranslated` | Disemak AI: ayat belum diterjemah (teks BM masih dalam Bahasa Inggeris) | Tinggi | 0 |
| `ai_boundary_split` | Disemak AI: sempadan baris BM tidak sepadan dgn EN (terjemahan terpotong / bercampur baris jiran) | Tinggi | 0 |
| `ai_partial_translation` | Disemak AI: terjemahan BM tidak lengkap (sebahagian ayat EN ditinggalkan) | Tinggi | 0 |
| `shift_suspect` | BM kelihatan lebih sepadan dengan baris jiran (kemungkinan anjakan baris) | Sederhana | 0 |
| `boundary_split` | BM jauh lebih pendek drpd jangkaan & baris jiran BM jauh lebih panjang (sempadan baris mungkin tergeser) | Sederhana | 0 |
| `ratio_long` | BM jauh lebih panjang daripada EN (nisbah perkataan melampau) | Sederhana | 0 |
| `ratio_short` | BM jauh lebih pendek daripada EN (kemungkinan terjemahan tidak lengkap) | Sederhana | 0 |
| `partial_translation` | Teks BM bercampur Inggeris (mungkin separa diterjemah) | Sederhana | 0 |
| `duplicate_bm` | Teks BM sama dengan baris sebelumnya sedangkan EN berbeza | Sederhana | 0 |
| `short_untranslated` | Baris pendek: teks BM sama dengan EN (mungkin belum diterjemah) | Sederhana | 0 |
| `semantic_drift_run` | Liputan leksikal silang-bahasa rendah untuk ≥3 baris berturut-turut (kemungkinan BM hanyut drpd EN) | Sederhana | 0 |
| `question_missing` | EN ialah soalan (?) tetapi BM tiada tanda tanya | Sederhana | 0 |
| `number_mismatch` | Nombor eksplisit EN tiada dalam BM | Sederhana | 0 |
| `overlap` | Masa mula baris bertindih dengan baris sebelumnya | Sederhana | 0 |
| `order_gap` | Nilai 'order' tidak sepadan dengan urutan baris | Sederhana | 0 |
| `same_en_bm` | Teks BM sama dengan teks EN (mungkin belum diterjemah) | Sederhana | 0 |
| `mostly_same` | Sebahagian besar perkataan BM sama dengan EN | Sederhana | 0 |
| `bm_looks_english` | Teks BM kelihatan masih dalam Bahasa Inggeris | Sederhana | 0 |
| `en_looks_malay` | Teks EN mengandungi perkataan Bahasa Melayu | Sederhana | 0 |
| `glossary_missing` | Istilah penting EN tiada padanan BM (mungkin sinonim — semak) | Rendah | 0 |
| `timing_invalid` | Masa tamat <= masa mula / masa mula negatif | Tinggi | 0 |
| `empty_en` | Teks English kosong | Tinggi | 0 |
| `empty_bm` | Teks Bahasa Melayu kosong | Tinggi | 0 |
| `content_duration_mismatch` | Sari kata berakhir melebihi tempoh video — kemungkinan sari kata milik video lain / mirror salah | Tinggi | 0 |
| `content_mirror_duration_mismatch` | Tempoh mirror ($mirrorMap) berbeza jauh daripada video asal — kemungkinan mirror salah | Tinggi | 0 |
| `content_duplicate` | Banyak baris EN sama persis dengan video lain — kemungkinan sari kata tersalin | Tinggi | 0 |
| `content_duration_short` | Sari kata hanya meliputi sebahagian tempoh video (<80%) — mungkin tidak lengkap | Sederhana | 0 |
| `content_mirror_unverified` | Entri $mirrorMap wujud tetapi metadata mirror tiada — sumber sari kata tidak dapat disahkan | Sederhana | 2 |
| `content_title_keywords_absent` | Tiada kata kunci tajuk dijumpai dalam sari kata EN (isyarat lemah — semak manual) | Rendah | 0 |
| `content_mirror_title_unrelated` | Tajuk mirror tidak berkongsi kata kunci dgn video asal (isyarat lemah — semak manual) | Rendah | 0 |
| `content_meta_missing` | Metadata video tiada dalam cache — semakan keselarasan kandungan dilangkau | Rendah | 0 |

> 📌 Nota: Isu 🔴 Tinggi (`ai_untranslated` / `ai_meaning_drift` / `ai_boundary_split` / `ai_partial_translation`) ialah keputusan **semakan AI** (teks BM masih Inggeris, maknanya lari jauh, sempadan baris tergeser/terpotong, atau terjemahan tidak lengkap). Isu 🟠/🔵 ialah sisa heuristik yang belum dibatalkan AI — terjemahan natural yang sah (sinonim/struktur ayat berbeza) tidak dianggap isu.

---

## ✅ Senarai Video Discan

| # | Scan | Kategori | Video ID | Tajuk | Baris | Isu |
|---|---|---|---|---|---|---|
| 1 | ✅ | Special | `L6QE6Vp7Oa4` | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | 817 | — |
| 2 | ✅ | Special | `Ivb_Nnop4xs` | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Light Upon Light - Tanzania 2026 | 472 | — |
| 3 | ✅ | Special | `xxzQDuyjWj4` | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk | 570 | 1 |
| 4 | ✅ | Special | `uZT3McCJHzQ` | The Ummah Can’t Heal Without This One Thing \| Mufti Menk | 390 | — |
| 5 | ✅ | Special | `6rXG_fPTbl8` | NEW \| Allah Knows What's in Your Heart, But… \| Mufti Menk - Aberdeen \| 2026 | 1099 | — |
| 6 | ✅ | Special | `PYbU9cRrtFc` | NEW \| Why Make Peace? Resolving your Disputes - Mufti Menk | 482 | — |
| 7 | ✅ | Special | `bxQEtrhjuXo` | Don't Lose Faith \| Mufti Menk - Dundee \| 2026 | 805 | — |
| 8 | ✅ | Special | `gMc0jRygktg` | Ease Comes After Hardship \| Mufti Menk - Perth \| 2026 | 318 | — |
| 9 | ✅ | Special | `fEif1GIWhFg` | Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026 | 826 | 1 |
| 10 | ✅ | Special | `wXZxTkGD_YQ` | Are the Men of Glasgow the Most Handsome? \| Mufti Menk - Cumbernauld \| 2026 | 967 | — |
| 11 | ✅ | Special | `UGCfxQCA93w` | Is Roberto Carlos Muslim? \| Mufti Menk - Deswbury \| 2026 | 512 | — |
| 12 | ✅ | Special | `0h77QfCMaBM` | You Pay For What You Say - Mufti Menk \| 2014 | 207 | — |
| 13 | ✅ | Special | `PcYeA9Oq72s` | What Will Save You on the Day of Judgment? Mufti Menk | 115 | — |
| 14 | ✅ | Special | `wFzUSfYoF2k` | Guaranteed Ease During Hardship - Faith, Prayer and Action - Mufti Menk | 120 | — |
| 15 | ✅ | Special | `wQChpA7E_5I` | NEW \| Laylatul Qadr in London \| Mufti Menk | 125 | — |
| 16 | ✅ | Special | `O1kR9d634kw` | NEW \| Are you ready for Marriage? Mufti Menk | 128 | — |
| 17 | ✅ | Special | `wMEbaeg69sE` | You're Not Racist...Right? \| Mufti Menk \| Ramadan 2025 | 138 | — |
| 18 | ✅ | Special | `Cnc5FPFtUgc` | The Call to Goodness \| Jumuah Khutbah in Kuala Lumpur at IIUM 🇲🇾 \| Mufti Menk | 172 | — |
| 19 | ✅ | Special | `Kvk-9ZjG8Ug` | Agree to Disagree \| Mufti Menk \| Birmingham 2026 | 158 | — |
| 20 | ✅ | Special | `k65lzGUI1M0` | NEW \| The disease of I'M BETTER THAN HIM - Mufti Menk in Cardiff | 238 | — |
| 21 | ✅ | Special | `zaPQFLFyCPU` | If your Heart is broken listen to this message! Mufti Menk | 165 | — |
| 22 | ✅ | Special | `fLeFdWfmxWg` | Curing the Heart \| Mufti Menk \| Ramadan 2025 | 182 | — |
| 23 | ✅ | Special | `q-eevdVUVWQ` | ASHURA: The Lesson Most Muslims Miss - Mufti Menk | 205 | — |
| 24 | ✅ | Special | `aDL839zsgew` | You Are Being Deceived \| Mufti Menk | 231 | — |
| 25 | ✅ | Special | `Gm4VfyGL5ic` | NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds | 248 | — |
| 26 | ✅ | Special | `NBPBSLr5j5E` | NEW \| Reflection & Self Improvement \| Mufti Menk \| Manchester 2025 | 255 | — |
| 27 | ✅ | Special | `vPJvf9-RklY` | NEW \| Don't yell at people! - Mufti Menk in Sheffield - Full Lecture | 302 | — |
| 28 | ✅ | Special | `Fsy2AQYlvS8` | How Hardship Comes With Ease! \| Mufti Menk \| London - Excel 02 | 310 | — |
| 29 | ✅ | Special | `G5R5a3e6SsM` | NEW\| Preparing for The Scales of Justice \| Mufti Menk \| Belfast | 319 | — |
| 30 | ✅ | Special | `jUbDqie4p3E` | When Gratitude Becomes Your Superpower \| Mufti Menk \| Hong Kong - 2025 | 322 | — |
| 31 | ✅ | Special | `FIg-P_8kL7A` | Mufti Menk - Connect with the Prophet pbuh - Seerah Program | 158 | — |
| 32 | ✅ | Special | `QRl7Qw5ecFQ` | NEW \| MAGIC! Protection & Cure - Mufti Menk | 174 | — |
| 33 | ✅ | Special | `0iHTqxttRQM` | Establish Your Connection \| Mufti Menk \| Ramadan 2025 | 192 | — |
| 34 | ✅ | Special | `Zqg_ft2CSk4` | Solve Your Problems by Going Back to Basics - Mufti Menk | 193 | — |
| 35 | ✅ | Special | `_Dlqh6vUmko` | NEW \| How 5 Days of Hajj Transforms You! \| Mufti Menk \| Zimbabwe - 2026 | 179 | — |
| 36 | ✅ | Special | `xTMOY9TNXOc` | NEW \| Dhul Hijjah - Prepare For The Best 10 Days \| Mufti Menk | 519 | — |
| 37 | ✅ | Special | `xpdTXkUa6sA` | The FRAGMENTED Ummah \| Mufti Menk \| London 2026 | 317 | — |
| 38 | ✅ | Special | `r_4UK9cj4eA` | NEW \| How to ask Allah \| Mufti Menk \| London Excel - Light Upon Light | 624 | — |
| 39 | ✅ | Special | `w8G2piyhNlY` | B+ \| Jumu'ah Talk \| Mufti Menk | 309 | — |
| 40 | ✅ | Special | `i8Vpn_L9X0Q` | Stop Complaining, Start Living \| Mufti Menk \| Hong Kong 2025 | 1051 | — |
| 41 | ✅ | Beginner | `030RzwpiK8U` | How to Talk About Your Home in English | 421 | — |
| 42 | ✅ | Beginner | `mNzj1eABGB0` | Daily Life English You Can Actually Understand | 440 | — |
| 43 | ✅ | Beginner | `FegqTguAP4k` | Easy English in Beijing \| Real-Life Listening Practice | 499 | — |
| 44 | ✅ | Beginner | `qNsq7k8qJPQ` | I'm Not Fine... Let's Talk About Feelings in English | 324 | — |
| 45 | ✅ | Beginner | `mZ4W5zrMEzQ` | Follow Along While I Talk to You Like My Best Friend in Clear Natural English | 597 | — |
| 46 | ✅ | Beginner | `E0bdcoSj9Q8` | LEARN ENGLISH While Grocery Shopping \| Real-Life Vocabulary Practice | 480 | — |
| 47 | ✅ | Listening Practice | `Iu1xIUCKV9M` | What's Your Real ENGLISH Level? Take This A1–C2 Test | 225 | — |
| 48 | ✅ | Listening Practice | `szlo5QxdNZE` | LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend | 479 | — |
| 49 | ✅ | Listening Practice | `mworzi0jO_Y` | Listen and Speak With a Natural Street Conversation | 573 | — |
| 50 | ✅ | Listening Practice | `Z2CZ8mkECpU` | Slow English Podcast #2 \| Eating, Talking, and Learning Natural English | 524 | — |
| 51 | ✅ | Action Verbs | `1hBMy6NRd98` | LEARN 50 English Action Verbs Through Real Actions | 623 | — |
| 52 | ✅ | Listening Practice | `zx6lF1TL_xI` | Real English Listening Practice in Vietnam \| HCMC City Vlog | 304 | — |
| 53 | ✅ | Comprehensible Input | `Zwo8vnqkQeE` | LEARN ENGLISH While Walking Outside \| Comprehensible Input | 340 | — |
| 54 | ✅ | Comprehensible Input | `_ncGyUSRtWo` | Learn English Naturally With This Easy Vlog \| Comprehensible Input | 319 | — |
| 55 | ✅ | Comprehensible Input | `vVFL3k361A0` | Learn English Naturally with Me! \| Comprehensible Input | 752 | — |
| 56 | ✅ | Pronunciation Practice | `dcgI8GM-XFc` | Practice your English pronunciation with me! | 402 | — |
| 57 | ✅ | Comprehensible Input | `ryHUL_7aAew` | Improve Your English Listening With Real Life Comprehensible Input | 232 | — |
| 58 | ✅ | Comprehensible Input | `X3DKySerzZQ` | A Day Shopping in English \| Comprehensible Input Vlog | 457 | — |
| 59 | ✅ | Comprehensible Input | `rzFS6eqyepw` | LEARN ENGLISH the Easy Way (Comprehensible input) | 573 | — |
| 60 | ✅ | Comprehensible Input | `uUz_giBtLYA` | LEARN ENGLISH Comprehensible Input Vlog in Vietnam | 329 | — |
| 61 | ✅ | Vlog | `md8u7i__omo` | Learn English NATURALLY With My Daily Routine | 492 | — |
| 62 | ✅ | Vlog | `tvJEkq8IORg` | LEARN ENGLISH \| Think in English With This Easy Vlog | 474 | — |
| 63 | ✅ | Vlog | `EoOkWxc0-j0` | Learn English Naturally With This Easy Vlog | 520 | — |
| 64 | ✅ | Vlog | `9A5220m-u2c` | A Day in Indonesia \| Comprehensible Input Vlog #73 | 372 | — |
| 65 | ✅ | Listening | `Ia7BLZgz9ho` | Start Thinking in English With This Vlog \| Vlog #72 | 503 | — |
| 66 | ✅ | Listening | `H6qiRTJZSu0` | Learn English in Nature \| Think in English | 739 | — |
| 67 | ✅ | Listening | `dgQZx_ctsYc` | Learn 21 English Slang Words Native Speakers ACTUALLY Use | 235 | — |
| 68 | ✅ | Listening | `9ledjiOXnvo` | Learn English in Nature With My Mom | 412 | — |
| 69 | ✅ | Speaking | `-a0wUa0sF3w` | English Speaking Practice - Speak with me! (Shadowing Method) | 201 | — |
| 70 | ✅ | Vlog | `RRf3zJR872g` | City Streets English Practice \| Pronunciation & Vocabulary Vlog | 675 | — |
| 71 | ✅ | Podcast | `8wCOUqByLm0` | Slow English Podcast \| Natural English Listening Practice | 418 | — |
| 72 | ✅ | Vlog | `wtPMWMB1F20` | Learn English Naturally with this Comprehensible Input Vlog | 443 | — |
| 73 | ✅ | Listening Practice | `IbNNQF-BsJg` | ENGLISH Podcast for Thinking in English \| Listen and Practice | 204 | — |
| 74 | ✅ | Vlog | `DZP5ZL-JxSQ` | Speak English Naturally With Me \| Easy Comprehensible Input Vlog | 367 | — |
| 75 | ✅ | Podcast | `X5pi6OSwsEM` | Slow English Podcast \| Speak English With Us While Trying Indonesian Food | 352 | — |
| 76 | ✅ | Speaking Practice | `8BZG12uRcMc` | How to Start Thinking in English \| A1-B2 Beginner Practice | 274 | — |
| 77 | ✅ | Speaking | `svquts376lo` | How to ACTUALLY Start Speaking English and Sound like a Native | 429 | — |
| 78 | ✅ | Vlog | `xmsXFQxWcG8` | A Day in Indonesia \| Comprehensible Input Vlog | 464 | — |
| 79 | ✅ | Stories | `e0H-nCR3ypo` | Real-Life English Stories From Native Speakers \| A1–B2 Listening Practice | 243 | — |
| 80 | ✅ | Speaking | `YKdnI4KjsCY` | 25 Most Useful English Questions & Answers for Beginners | 161 | — |
| 81 | ✅ | Speaking | `MVw7tKj-keg` | Shadow Real English With Me \| Easy Speaking Practice about my Daily Life | 325 | — |
| 82 | ✅ | Speaking | `p8MgSH-0G8c` | Stop Saying This When You Introduce Yourself (A1-B2) | 311 | — |
| 83 | ✅ | Listening | `JcqSO5Ofnsc` | Start Thinking in English (practice) \| Easy Listening | 368 | — |
| 84 | ✅ | Daily Life | `u3883nez48w` | LEARN ENGLISH Practice Thinking in English While Shopping | 470 | — |
| 85 | ✅ | Listening | `olIjQhtDKLY` | Think in English for Beginners \| Easy Listening Practice | 253 | — |
| 86 | ✅ | Listening | `VtWeP6InJGk` | Think in English Faster \| Intermediate/Advanced | 395 | — |
| 87 | ✅ | Speaking | `cqSSuYojAfY` | Speak With Me and Shadow to Improve Your English | 507 | — |
| 88 | ✅ | Speaking | `u3K80xEDj68` | English Shadowing \| Copy Me and Improve Your Speaking | 463 | — |
| 89 | ✅ | Speaking | `LnWGGJH7Qf0` | Easy English Shadowing \| Copy Me, Speak More Clearly | 314 | — |
| 90 | ✅ | Speaking | `SK0bkQXyTj8` | Easy English Shadowing Copy Me and Speak Better | 546 | — |
| 91 | ✅ | Speaking | `oD1smJjawsA` | If You Understand This Conversation, Your English Is Great | 732 | — |
| 92 | ✅ | Listening | `8qrO6Izwtes` | Real English Listening Practice Comprehensible Input | 572 | — |
| 93 | ✅ | Listening | `9Ca1P0xuytw` | Slow English Podcast #3 \| My trip to Thailand | 443 | — |
| 94 | ✅ | Speaking | `FO-4eJwv1iE` | Learn Real English Naturally the Easy Way | 830 | — |
| 95 | ✅ | Listening | `HQTRtjyWyPY` | Slow English Podcast #2 \| Clear, slow, natural English (Shadowing) | 245 | — |
| 96 | ✅ | Speaking | `NW-n7gNBBEk` | Speak Along Real Life English Comprehensible Input | 430 | — |
| 97 | ✅ | Speaking | `R0BaGXVG29o` | Speak English With Me Real-Life Comprehensible Input | 435 | — |
| 98 | ✅ | Listening | `b9OVPcW1gfY` | Slow English Podcast #1 \| Listen and learn clear, slow, natural English | 158 | — |
| 99 | ✅ | Speaking | `pStPM6rMj10` | The Easiest Way to Learn Real English Naturally | 660 | — |
| 100 | ✅ | Speaking | `uHbYwDXIl04` | Speak English With Me This Christmas | 515 | — |
| 101 | ✅ | Speaking | `hsL5BTWD_wg` | Speak English With Me around the City | 564 | — |
| 102 | ✅ | Speaking | `N3UPBztxcUo` | Speak English With Me While I Pack | 306 | — |
| 103 | ✅ | Speaking | `CKfziSGU2-E` | Learn English Naturally Around The House With Comprehensible Input | 449 | — |
| 104 | ✅ | Speaking | `gLdgEYAxJ8A` | Learn English Naturally at the Grocery Store (Real-Life English) | 273 | — |
| 105 | ✅ | Listening | `Hsr6p18pyW8` | EASY English Listening Practice for Beginners | 551 | — |
| 106 | ✅ | Listening | `K7ek9sYHV8U` | Learn English Naturally with Real-Life Comprehensible Input | 413 | — |
| 107 | ✅ | Listening | `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 289 | — |
| 108 | ✅ | Listening | `GnjL3s7p3Yw` | Learn Real English Naturally \| Comprehensible Input Method | 234 | — |
| 109 | ✅ | Listening | `SRCmJfteNPw` | Learn English Naturally While Cooking \| Comprehensible Input | 479 | — |
| 110 | ✅ | Listening | `vBKBcenlI-s` | Beginner English Listening Practice (Comprehensible input) | 289 | — |
| 111 | ✅ | Listening | `q29Gn4gQfxE` | Intermediate English Listening Practice (Comprehensible Input) | 169 | — |
| 112 | ✅ | Listening | `bDoE4JI0DBg` | Learn English the EASY way (comprehensible input) | 310 | — |
| 113 | ✅ | Listening | `e-u86nHJAb0` | Intermediate English \| Car Vocabulary You'll Actually Use | 234 | — |
| 114 | ✅ | Listening | `FzjKocVsAqU` | 50 Action Verbs You NEED to Know in English \| Beginner English | 124 | — |
| 115 | ✅ | Listening | `ofPPsEXbEKM` | Beginner English \| Daily Words You'll Use at Home | 290 | — |
| 116 | ✅ | Listening | `0y4-1WIvDrI` | Intermediate English \| Live a Week in Canada & Learn English | 263 | — |
| 117 | ✅ | Listening | `1Ajrg8rfUB0` | Learn English Naturally with This Vlog \| Canada, Nature & Cooking | 248 | — |
| 118 | ✅ | Listening | `Zgm7z5k77gA` | Everyday Chores & Camping Prep \| Learn Real English in Action | 226 | — |
| 119 | ✅ | Listening | `yViqQ7LpaRc` | Daily Life in Canada \| Learn English Naturally | 180 | — |
| 120 | ✅ | Listening | `sFifU1Kfru0` | Learn Real English With Me in Mexico | 204 | — |
| 121 | ✅ | Listening | `zcwbmpmvYVk` | Learn Airport English on the Way to Mexico | 174 | — |
| 122 | ✅ | Listening | `pYmTRooZcl8` | A Tour of My House & Chore Day \| Comprehensible Input English | 207 | — |
| 123 | ✅ | Listening | `fEkavdQRdK8` | LEARN 15 English Idioms (and Sound Fluent) | 279 | — |
| 124 | ✅ | Listening | `n2JP3mc1j2s` | Come With Me on Vacation & Learn English Naturally | 159 | — |
| 125 | ✅ | Listening | `1YPte6apdvw` | The BEST way to learn ENGLISH Naturally at the GYM | 335 | — |
| 126 | ✅ | Listening | `KaU7T1wOHdc` | Learn Real-life English \|\| Daily life, Cooking, Nature | 172 | — |
| 127 | ✅ | Listening | `u3Bh78fKu0Q` | Learn English naturally while Cooking (Comprehensible Input) | 272 | — |
| 128 | ✅ | Listening | `rQ7euQSWKGM` | Speak Like a Native NOW \| 25 Phrasal Verbs in Action | 205 | — |
| 129 | ✅ | Listening | `FUyZeN2FKik` | Learn English at the Beach \| Real Phrases & Vocabulary | 106 | — |
| 130 | ✅ | Listening | `z7PH_S4x-_k` | Learn the 3000 Most Common English Words (Vlog 16) | 129 | — |
| 131 | ✅ | Listening | `rcESd52sp9g` | Learn English While Shopping (Super Easy!) | 133 | — |
| 132 | ✅ | Listening | `YCT3FcRnmSA` | Learn English in Nature w/ comprehensible input | 204 | — |
| 133 | ✅ | Listening | `m2uOnNe8K3g` | Learn English at Home (Cooking, Daily life) w/ Comprehensible Input | 198 | — |
| 134 | ✅ | Listening | `rQreJ6uvy8k` | LEARN ENGLISH Exploring the Middle of the EARTH | 243 | — |
| 135 | ✅ | Listening | `TgptXAAmKX8` | You'll NEVER Forget These English Words After This Vlog | 248 | — |
| 136 | ✅ | Listening | `GxJXBRwm7Is` | LEARN ENGLISH Naturally while Exploring Ecuador | 151 | — |
| 137 | ✅ | Listening | `bcuJw0fgNxo` | LEARN ENGLISH naturally while exploring the city | 212 | — |
| 138 | ✅ | Listening | `FpntqqyI-R0` | Learn English (EASY) with My Morning Routine | 102 | — |
| 139 | ✅ | Listening | `adyiqxAdGpY` | LEARN ENGLISH at the mall with this Vlog | 148 | — |
| 140 | ✅ | Listening | `Dkg-9bQm7k8` | Learn English (EASY) naturally with this VLOG | 108 | — |
| 141 | ✅ | Listening | `VespH2F_Jyc` | LEARN ENGLISH naturally with this VLOG #5 | 147 | — |
| 142 | ✅ | Listening | `bo47JoSxl1s` | The ONLY way to become fluent in ENGLISH | 70 | — |
| 143 | ✅ | Listening | `mrQ8Aet8Ids` | LEARN ENGLISH naturally with this VLOG (road trip and daily life) | 278 | — |
| 144 | ✅ | Vocabulary | `RlMR2BfljM0` | 50 Action Verbs You ACTUALLY Use Every Day | 110 | — |
| 145 | ✅ | Listening | `I03-zigVvHs` | LEARN ENGLISH naturally while travelling | 102 | — |
| 146 | ✅ | Listening | `eX_M_zjze8I` | LEARN ENGLISH naturally with this Vlog | 123 | — |
| 147 | ✅ | Vocabulary | `NLEsrMms6mw` | Learn English at Home: Everyday Vocabulary & Phrases | 79 | — |

> ✅ = berjaya discan. Video dengan **Isu = —** bermakna tiada isu dikesan oleh semakan automatik.

---

## 📋 Laporan Terperinci Per Video (yang mempunyai isu)

### 1. `xxzQDuyjWj4` — NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 570 · **Seeder:** `SpecialVideo3Seeder.php` · **Baris `video_progress_special.md`:** #4
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0 · 🤖 8 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| — | — | — | — | 🟠 Sederhana | Entri $mirrorMap 'H2Ya4EyMiDA' wujud tetapi metadata mirror tiada dalam cache (`scripts/fetch_video_meta.py`) — sumber sari kata tidak dapat disahkan. |

### 2. `fEif1GIWhFg` — Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026

- **Kategori:** Special · **Jumlah baris:** 826 · **Seeder:** `SpecialVideo54Seeder.php` · **Baris `video_progress_special.md`:** #9
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0 · 🤖 8 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| — | — | — | — | 🟠 Sederhana | Entri $mirrorMap '8NvN8o_z5Jk' wujud tetapi metadata mirror tiada dalam cache (`scripts/fetch_video_meta.py`) — sumber sari kata tidak dapat disahkan. |

---

## 🛠️ Cara Jalankan Semula

```bash
python scripts/scan_subtitles.py                    # scan semua video aktif → tulis video_test.md
python scripts/scan_subtitles.py --scope special     # hanya video /special
python scripts/scan_subtitles.py --scope regular     # hanya video /video
python scripts/scan_subtitles.py --include-inactive  # termasuk video yang disembunyikan
python scripts/scan_subtitles.py --video PYbU9cRrtFc # scan satu video sahaja
```

> Lapisan semakan AI: keputusan semakan makna disimpan dalam `scripts/ai_review_subtitles.json` (`ok` / `drift` / `untranslated` / `split` / `partial` per baris). AI mengatasi heuristik teks untuk baris yang disemak. `split` = sempadan baris BM tergeser/terpotong; `partial` = terjemahan BM tidak lengkap.

> Tool ini **tidak mengubah** seeder/sari kata. Selepas semakan manual, betulkan terus dalam fail seeder yang dirujuk (atau minta pembetulan dibuat), kemudian jalankan semula tool ini untuk mengesahkan.

