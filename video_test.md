# 🧪 Laporan Semakan Sari Kata Video (English ↔ Bahasa Melayu)

> **Dijana oleh:** `scripts/scan_subtitles.py` — laporan sahaja, **tiada pembetulan automatik dibuat**.
> **Tarikh semakan:** 2026-12-25 11:05
> **Skop:** Video aktif sahaja — 35 video Special + 107 video Video = **142 video**, **48,726 baris sari kata**
> **Mod:** Semak laporan → buka seeder yang dirujuk → betulkan secara manual.
> **Semakan AI:** lapisan semakan makna (AI) telah dijalankan pada 2026-12-25. Heuristik yang tersasar (terjemahan natural) telah dibatalkan; **ayat belum diterjemah** dan **ayat yang maknanya lari jauh** ditanda 🔴 Tinggi.

---

## 🔎 Ringkasan

| Perkara | Nilai |
|---|---|
| ✅ Video berjaya discan | **142 / 142** |
| Video gagal discan | 0 |
| Jumlah baris sari kata | 48,726 |
| Video tanpa isu | 123 |
| Video dengan isu | 19 |
| Jumlah isu dikekalkan | **306** |
| 🔴 Tinggi | 305 |
| 🟠 Sederhana | 1 |
| 🔵 Rendah | 0 |
| 🤖 Baris disemak oleh AI (dinilai semula) | 632 |
| 🔴 Tinggi — ayat belum diterjemah (AI) | 73 |
| 🔴 Tinggi — makna lari jauh (AI) | 232 |
| 🟠 Isu heuristik teks digantikan/dibersihkan oleh semakan AI | 476 |
| 🔀 Video dgn kemungkinan anjakan berterusan | 5 |

### 🔴 Isu Tinggi — perlu tindakan

| Video | Kategori | Tajuk | Baris terjejas | 🔴 Belum diterjemah | 🔴 Makna lari jauh |
|---|---|---|---|---|---|
| `jpq3TiejmU8` | Listening | Learn Real Life English in Daily Life with Comprehensible Input | 160–220 | 0 | 61 |
| `p8MgSH-0G8c` | Speaking | Stop Saying This When You Introduce Yourself (A1-B2) | 34, 40, 47, 58, 63, 66–70, 73–76, 82–85, 88–90, 93–97, 100–104, 148–149, 152, 155–160, 162–165, 173, 177, 184 | 47 | 0 |
| `SRCmJfteNPw` | Listening | Learn English Naturally While Cooking \| Comprehensible Input | 277–320 | 0 | 44 |
| `u3883nez48w` | Daily Life | LEARN ENGLISH Practice Thinking in English While Shopping | 251–282 | 0 | 32 |
| `vBKBcenlI-s` | Listening | Beginner English Listening Practice (Comprehensible input) | 125–150 | 0 | 26 |
| `Iu1xIUCKV9M` | Listening Practice | What's Your Real ENGLISH Level? Take This A1–C2 Test | 177–197 | 0 | 21 |
| `8qrO6Izwtes` | Listening | Real English Listening Practice Comprehensible Input | 76–95 | 0 | 20 |
| `bDoE4JI0DBg` | Listening | Learn English the EASY way (comprehensible input) | 68–80 | 0 | 13 |
| `Hsr6p18pyW8` | Listening | EASY English Listening Practice for Beginners | 70–79 | 0 | 10 |
| `qNsq7k8qJPQ` | Beginner | I'm Not Fine... Let's Talk About Feelings in English | 141, 217, 220, 258, 264, 267, 273, 277, 280 | 9 | 0 |
| `030RzwpiK8U` | Beginner | How to Talk About Your Home in English | 161, 292–294, 365, 373, 386 | 7 | 0 |
| `olIjQhtDKLY` | Listening | Think in English for Beginners \| Easy Listening Practice | 213–215, 222–223 | 5 | 0 |
| `FegqTguAP4k` | Beginner | Easy English in Beijing \| Real-Life Listening Practice | 166–169 | 0 | 4 |
| `YKdnI4KjsCY` | Speaking | 25 Most Useful English Questions & Answers for Beginners | 127–128 | 2 | 0 |
| `szlo5QxdNZE` | Listening Practice | LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend | 435 | 0 | 1 |
| `Zwo8vnqkQeE` | Comprehensible Input | LEARN ENGLISH While Walking Outside \| Comprehensible Input | 102 | 1 | 0 |
| `VtWeP6InJGk` | Listening | Think in English Faster \| Intermediate/Advanced | 285 | 1 | 0 |
| `zcwbmpmvYVk` | Listening | Learn Airport English on the Way to Mexico | 50 | 1 | 0 |

### 🔀 Video dengan kemungkinan anjakan berterusan (semak segera!)

| Video | Tajuk | Baris (julat) | Bil. baris ditanda | Arah |
|---|---|---|---|---|
| `u3883nez48w` | LEARN ENGLISH Practice Thinking in English While Shopping | 252–282 | 10 | BM sepadan dgn baris SELEPASNYA |
| `8qrO6Izwtes` | Real English Listening Practice Comprehensible Input | 76–91 | 4 | BM sepadan dgn baris SEBELUMNYA |
| `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 160–173 | 4 | BM sepadan dgn baris SELEPASNYA |
| `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 196–218 | 11 | BM sepadan dgn baris SELEPASNYA |
| `SRCmJfteNPw` | Learn English Naturally While Cooking \| Comprehensible Input | 277–301 | 10 | BM sepadan dgn baris SELEPASNYA |
| `vBKBcenlI-s` | Beginner English Listening Practice (Comprehensible input) | 125–150 | 7 | BM sepadan dgn baris SEBELUMNYA |

### Isu mengikut jenis

| Kod | Maksud | Tahap | Bilangan |
|---|---|---|---|
| `ai_meaning_drift` | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada EN | Tinggi | 232 |
| `ai_untranslated` | Disemak AI: ayat belum diterjemah (teks BM masih dalam Bahasa Inggeris) | Tinggi | 73 |
| `shift_suspect` | BM kelihatan lebih sepadan dengan baris jiran (kemungkinan anjakan baris) | Sederhana | 0 |
| `ratio_long` | BM jauh lebih panjang daripada EN (nisbah perkataan melampau) | Sederhana | 0 |
| `ratio_short` | BM jauh lebih pendek daripada EN (kemungkinan terjemahan tidak lengkap) | Sederhana | 0 |
| `question_missing` | EN ialah soalan (?) tetapi BM tiada tanda tanya | Sederhana | 0 |
| `number_mismatch` | Nombor eksplisit EN tiada dalam BM | Sederhana | 0 |
| `overlap` | Masa mula baris bertindih dengan baris sebelumnya | Sederhana | 1 |
| `order_gap` | Nilai 'order' tidak sepadan dengan urutan baris | Sederhana | 0 |
| `same_en_bm` | Teks BM sama dengan teks EN (mungkin belum diterjemah) | Sederhana | 0 |
| `mostly_same` | Sebahagian besar perkataan BM sama dengan EN | Sederhana | 0 |
| `bm_looks_english` | Teks BM kelihatan masih dalam Bahasa Inggeris | Sederhana | 0 |
| `en_looks_malay` | Teks EN mengandungi perkataan Bahasa Melayu | Sederhana | 0 |
| `glossary_missing` | Istilah penting EN tiada padanan BM (mungkin sinonim — semak) | Rendah | 0 |
| `timing_invalid` | Masa tamat <= masa mula / masa mula negatif | Tinggi | 0 |
| `empty_en` | Teks English kosong | Tinggi | 0 |
| `empty_bm` | Teks Bahasa Melayu kosong | Tinggi | 0 |

> 📌 Nota: Isu 🔴 Tinggi (`ai_untranslated` / `ai_meaning_drift`) ialah keputusan **semakan AI** (teks BM masih Inggeris, atau maknanya lari jauh/tergeser daripada EN). Isu 🟠/🔵 ialah sisa heuristik yang belum dibatalkan AI — terjemahan natural yang sah (sinonim/struktur ayat berbeza) tidak dianggap isu.

---

## ✅ Senarai Video Discan

| # | Scan | Kategori | Video ID | Tajuk | Baris | Isu |
|---|---|---|---|---|---|---|
| 1 | ✅ | Special | `L6QE6Vp7Oa4` | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | 817 | — |
| 2 | ✅ | Special | `Ivb_Nnop4xs` | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Light Upon Light - Tanzania 2026 | 472 | — |
| 3 | ✅ | Special | `xxzQDuyjWj4` | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk | 570 | — |
| 4 | ✅ | Special | `uZT3McCJHzQ` | The Ummah Can’t Heal Without This One Thing \| Mufti Menk | 390 | — |
| 5 | ✅ | Special | `6rXG_fPTbl8` | NEW \| Allah Knows What's in Your Heart, But… \| Mufti Menk - Aberdeen \| 2026 | 1099 | — |
| 6 | ✅ | Special | `PYbU9cRrtFc` | NEW \| Why Make Peace? Resolving your Disputes - Mufti Menk | 482 | — |
| 7 | ✅ | Special | `bxQEtrhjuXo` | Don't Lose Faith \| Mufti Menk - Dundee \| 2026 | 805 | — |
| 8 | ✅ | Special | `gMc0jRygktg` | Ease Comes After Hardship \| Mufti Menk - Perth \| 2026 | 318 | — |
| 9 | ✅ | Special | `fEif1GIWhFg` | Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026 | 826 | — |
| 10 | ✅ | Special | `wXZxTkGD_YQ` | Are the Men of Glasgow the Most Handsome? \| Mufti Menk - Cumbernauld \| 2026 | 967 | — |
| 11 | ✅ | Special | `UGCfxQCA93w` | Is Roberto Carlos Muslim? \| Mufti Menk - Deswbury \| 2026 | 512 | — |
| 12 | ✅ | Special | `0h77QfCMaBM` | You Pay For What You Say - Mufti Menk \| 2014 | 207 | — |
| 13 | ✅ | Special | `PcYeA9Oq72s` | What Will Save You on the Day of Judgment? Mufti Menk | 115 | — |
| 14 | ✅ | Special | `wFzUSfYoF2k` | Guaranteed Ease During Hardship - Faith, Prayer and Action - Mufti Menk | 120 | — |
| 15 | ✅ | Special | `wQChpA7E_5I` | NEW \| Laylatul Qadr in London \| Mufti Menk | 125 | — |
| 16 | ✅ | Special | `O1kR9d634kw` | NEW \| Are you ready for Marriage? Mufti Menk | 128 | — |
| 17 | ✅ | Special | `wMEbaeg69sE` | You're Not Racist...Right? \| Mufti Menk \| Ramadan 2025 | 138 | — |
| 18 | ✅ | Special | `Cnc5FPFtUgc` | The Call to Goodness \| Jumuah Khutbah in Kuala Lumpur at IIUM 🇲🇾 \| Mufti Menk | 172 | 1 |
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
| 36 | ✅ | Beginner | `030RzwpiK8U` | How to Talk About Your Home in English | 421 | 7 |
| 37 | ✅ | Beginner | `mNzj1eABGB0` | Daily Life English You Can Actually Understand | 440 | — |
| 38 | ✅ | Beginner | `FegqTguAP4k` | Easy English in Beijing \| Real-Life Listening Practice | 499 | 4 |
| 39 | ✅ | Beginner | `qNsq7k8qJPQ` | I'm Not Fine... Let's Talk About Feelings in English | 324 | 9 |
| 40 | ✅ | Beginner | `mZ4W5zrMEzQ` | Follow Along While I Talk to You Like My Best Friend in Clear Natural English | 597 | — |
| 41 | ✅ | Beginner | `E0bdcoSj9Q8` | LEARN ENGLISH While Grocery Shopping \| Real-Life Vocabulary Practice | 480 | — |
| 42 | ✅ | Listening Practice | `Iu1xIUCKV9M` | What's Your Real ENGLISH Level? Take This A1–C2 Test | 225 | 21 |
| 43 | ✅ | Listening Practice | `szlo5QxdNZE` | LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend | 479 | 1 |
| 44 | ✅ | Listening Practice | `mworzi0jO_Y` | Listen and Speak With a Natural Street Conversation | 573 | — |
| 45 | ✅ | Listening Practice | `Z2CZ8mkECpU` | Slow English Podcast #2 \| Eating, Talking, and Learning Natural English | 524 | — |
| 46 | ✅ | Action Verbs | `1hBMy6NRd98` | LEARN 50 English Action Verbs Through Real Actions | 623 | — |
| 47 | ✅ | Listening Practice | `zx6lF1TL_xI` | Real English Listening Practice in Vietnam \| HCMC City Vlog | 304 | — |
| 48 | ✅ | Comprehensible Input | `Zwo8vnqkQeE` | LEARN ENGLISH While Walking Outside \| Comprehensible Input | 340 | 1 |
| 49 | ✅ | Comprehensible Input | `_ncGyUSRtWo` | Learn English Naturally With This Easy Vlog \| Comprehensible Input | 319 | — |
| 50 | ✅ | Comprehensible Input | `vVFL3k361A0` | Learn English Naturally with Me! \| Comprehensible Input | 752 | — |
| 51 | ✅ | Pronunciation Practice | `dcgI8GM-XFc` | Practice your English pronunciation with me! | 402 | — |
| 52 | ✅ | Comprehensible Input | `ryHUL_7aAew` | Improve Your English Listening With Real Life Comprehensible Input | 232 | — |
| 53 | ✅ | Comprehensible Input | `X3DKySerzZQ` | A Day Shopping in English \| Comprehensible Input Vlog | 457 | — |
| 54 | ✅ | Comprehensible Input | `rzFS6eqyepw` | LEARN ENGLISH the Easy Way (Comprehensible input) | 573 | — |
| 55 | ✅ | Comprehensible Input | `uUz_giBtLYA` | LEARN ENGLISH Comprehensible Input Vlog in Vietnam | 329 | — |
| 56 | ✅ | Vlog | `md8u7i__omo` | Learn English NATURALLY With My Daily Routine | 492 | — |
| 57 | ✅ | Vlog | `tvJEkq8IORg` | LEARN ENGLISH \| Think in English With This Easy Vlog | 474 | — |
| 58 | ✅ | Vlog | `EoOkWxc0-j0` | Learn English Naturally With This Easy Vlog | 520 | — |
| 59 | ✅ | Vlog | `9A5220m-u2c` | A Day in Indonesia \| Comprehensible Input Vlog #73 | 372 | — |
| 60 | ✅ | Listening | `Ia7BLZgz9ho` | Start Thinking in English With This Vlog \| Vlog #72 | 503 | — |
| 61 | ✅ | Listening | `H6qiRTJZSu0` | Learn English in Nature \| Think in English | 739 | — |
| 62 | ✅ | Listening | `dgQZx_ctsYc` | Learn 21 English Slang Words Native Speakers ACTUALLY Use | 235 | — |
| 63 | ✅ | Listening | `9ledjiOXnvo` | Learn English in Nature With My Mom | 412 | — |
| 64 | ✅ | Speaking | `-a0wUa0sF3w` | English Speaking Practice - Speak with me! (Shadowing Method) | 201 | — |
| 65 | ✅ | Vlog | `RRf3zJR872g` | City Streets English Practice \| Pronunciation & Vocabulary Vlog | 675 | — |
| 66 | ✅ | Podcast | `8wCOUqByLm0` | Slow English Podcast \| Natural English Listening Practice | 418 | — |
| 67 | ✅ | Vlog | `wtPMWMB1F20` | Learn English Naturally with this Comprehensible Input Vlog | 443 | — |
| 68 | ✅ | Listening Practice | `IbNNQF-BsJg` | ENGLISH Podcast for Thinking in English \| Listen and Practice | 204 | — |
| 69 | ✅ | Vlog | `DZP5ZL-JxSQ` | Speak English Naturally With Me \| Easy Comprehensible Input Vlog | 367 | — |
| 70 | ✅ | Podcast | `X5pi6OSwsEM` | Slow English Podcast \| Speak English With Us While Trying Indonesian Food | 352 | — |
| 71 | ✅ | Speaking Practice | `8BZG12uRcMc` | How to Start Thinking in English \| A1-B2 Beginner Practice | 274 | — |
| 72 | ✅ | Speaking | `svquts376lo` | How to ACTUALLY Start Speaking English and Sound like a Native | 429 | — |
| 73 | ✅ | Vlog | `xmsXFQxWcG8` | A Day in Indonesia \| Comprehensible Input Vlog | 464 | — |
| 74 | ✅ | Stories | `e0H-nCR3ypo` | Real-Life English Stories From Native Speakers \| A1–B2 Listening Practice | 243 | — |
| 75 | ✅ | Speaking | `YKdnI4KjsCY` | 25 Most Useful English Questions & Answers for Beginners | 161 | 2 |
| 76 | ✅ | Speaking | `MVw7tKj-keg` | Shadow Real English With Me \| Easy Speaking Practice about my Daily Life | 325 | — |
| 77 | ✅ | Speaking | `p8MgSH-0G8c` | Stop Saying This When You Introduce Yourself (A1-B2) | 311 | 47 |
| 78 | ✅ | Listening | `JcqSO5Ofnsc` | Start Thinking in English (practice) \| Easy Listening | 368 | — |
| 79 | ✅ | Daily Life | `u3883nez48w` | LEARN ENGLISH Practice Thinking in English While Shopping | 470 | 32 |
| 80 | ✅ | Listening | `olIjQhtDKLY` | Think in English for Beginners \| Easy Listening Practice | 253 | 5 |
| 81 | ✅ | Listening | `VtWeP6InJGk` | Think in English Faster \| Intermediate/Advanced | 395 | 1 |
| 82 | ✅ | Speaking | `cqSSuYojAfY` | Speak With Me and Shadow to Improve Your English | 507 | — |
| 83 | ✅ | Speaking | `u3K80xEDj68` | English Shadowing \| Copy Me and Improve Your Speaking | 463 | — |
| 84 | ✅ | Speaking | `LnWGGJH7Qf0` | Easy English Shadowing \| Copy Me, Speak More Clearly | 314 | — |
| 85 | ✅ | Speaking | `SK0bkQXyTj8` | Easy English Shadowing Copy Me and Speak Better | 546 | — |
| 86 | ✅ | Speaking | `oD1smJjawsA` | If You Understand This Conversation, Your English Is Great | 732 | — |
| 87 | ✅ | Listening | `8qrO6Izwtes` | Real English Listening Practice Comprehensible Input | 572 | 20 |
| 88 | ✅ | Listening | `9Ca1P0xuytw` | Slow English Podcast #3 \| My trip to Thailand | 443 | — |
| 89 | ✅ | Speaking | `FO-4eJwv1iE` | Learn Real English Naturally the Easy Way | 830 | — |
| 90 | ✅ | Listening | `HQTRtjyWyPY` | Slow English Podcast #2 \| Clear, slow, natural English (Shadowing) | 245 | — |
| 91 | ✅ | Speaking | `NW-n7gNBBEk` | Speak Along Real Life English Comprehensible Input | 430 | — |
| 92 | ✅ | Speaking | `R0BaGXVG29o` | Speak English With Me Real-Life Comprehensible Input | 435 | — |
| 93 | ✅ | Listening | `b9OVPcW1gfY` | Slow English Podcast #1 \| Listen and learn clear, slow, natural English | 158 | — |
| 94 | ✅ | Speaking | `pStPM6rMj10` | The Easiest Way to Learn Real English Naturally | 660 | — |
| 95 | ✅ | Speaking | `uHbYwDXIl04` | Speak English With Me This Christmas | 515 | — |
| 96 | ✅ | Speaking | `hsL5BTWD_wg` | Speak English With Me around the City | 564 | — |
| 97 | ✅ | Speaking | `N3UPBztxcUo` | Speak English With Me While I Pack | 306 | — |
| 98 | ✅ | Speaking | `CKfziSGU2-E` | Learn English Naturally Around The House With Comprehensible Input | 449 | — |
| 99 | ✅ | Speaking | `gLdgEYAxJ8A` | Learn English Naturally at the Grocery Store (Real-Life English) | 273 | — |
| 100 | ✅ | Listening | `Hsr6p18pyW8` | EASY English Listening Practice for Beginners | 551 | 10 |
| 101 | ✅ | Listening | `K7ek9sYHV8U` | Learn English Naturally with Real-Life Comprehensible Input | 413 | — |
| 102 | ✅ | Listening | `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 289 | 61 |
| 103 | ✅ | Listening | `GnjL3s7p3Yw` | Learn Real English Naturally \| Comprehensible Input Method | 234 | — |
| 104 | ✅ | Listening | `SRCmJfteNPw` | Learn English Naturally While Cooking \| Comprehensible Input | 479 | 44 |
| 105 | ✅ | Listening | `vBKBcenlI-s` | Beginner English Listening Practice (Comprehensible input) | 289 | 26 |
| 106 | ✅ | Listening | `q29Gn4gQfxE` | Intermediate English Listening Practice (Comprehensible Input) | 169 | — |
| 107 | ✅ | Listening | `bDoE4JI0DBg` | Learn English the EASY way (comprehensible input) | 310 | 13 |
| 108 | ✅ | Listening | `e-u86nHJAb0` | Intermediate English \| Car Vocabulary You'll Actually Use | 234 | — |
| 109 | ✅ | Listening | `FzjKocVsAqU` | 50 Action Verbs You NEED to Know in English \| Beginner English | 124 | — |
| 110 | ✅ | Listening | `ofPPsEXbEKM` | Beginner English \| Daily Words You'll Use at Home | 290 | — |
| 111 | ✅ | Listening | `0y4-1WIvDrI` | Intermediate English \| Live a Week in Canada & Learn English | 263 | — |
| 112 | ✅ | Listening | `1Ajrg8rfUB0` | Learn English Naturally with This Vlog \| Canada, Nature & Cooking | 248 | — |
| 113 | ✅ | Listening | `Zgm7z5k77gA` | Everyday Chores & Camping Prep \| Learn Real English in Action | 226 | — |
| 114 | ✅ | Listening | `yViqQ7LpaRc` | Daily Life in Canada \| Learn English Naturally | 180 | — |
| 115 | ✅ | Listening | `sFifU1Kfru0` | Learn Real English With Me in Mexico | 204 | — |
| 116 | ✅ | Listening | `zcwbmpmvYVk` | Learn Airport English on the Way to Mexico | 174 | 1 |
| 117 | ✅ | Listening | `pYmTRooZcl8` | A Tour of My House & Chore Day \| Comprehensible Input English | 207 | — |
| 118 | ✅ | Listening | `fEkavdQRdK8` | LEARN 15 English Idioms (and Sound Fluent) | 279 | — |
| 119 | ✅ | Listening | `n2JP3mc1j2s` | Come With Me on Vacation & Learn English Naturally | 159 | — |
| 120 | ✅ | Listening | `1YPte6apdvw` | The BEST way to learn ENGLISH Naturally at the GYM | 335 | — |
| 121 | ✅ | Listening | `KaU7T1wOHdc` | Learn Real-life English \|\| Daily life, Cooking, Nature | 172 | — |
| 122 | ✅ | Listening | `u3Bh78fKu0Q` | Learn English naturally while Cooking (Comprehensible Input) | 272 | — |
| 123 | ✅ | Listening | `rQ7euQSWKGM` | Speak Like a Native NOW \| 25 Phrasal Verbs in Action | 205 | — |
| 124 | ✅ | Listening | `FUyZeN2FKik` | Learn English at the Beach \| Real Phrases & Vocabulary | 106 | — |
| 125 | ✅ | Listening | `z7PH_S4x-_k` | Learn the 3000 Most Common English Words (Vlog 16) | 129 | — |
| 126 | ✅ | Listening | `rcESd52sp9g` | Learn English While Shopping (Super Easy!) | 133 | — |
| 127 | ✅ | Listening | `YCT3FcRnmSA` | Learn English in Nature w/ comprehensible input | 204 | — |
| 128 | ✅ | Listening | `m2uOnNe8K3g` | Learn English at Home (Cooking, Daily life) w/ Comprehensible Input | 198 | — |
| 129 | ✅ | Listening | `rQreJ6uvy8k` | LEARN ENGLISH Exploring the Middle of the EARTH | 243 | — |
| 130 | ✅ | Listening | `TgptXAAmKX8` | You'll NEVER Forget These English Words After This Vlog | 248 | — |
| 131 | ✅ | Listening | `GxJXBRwm7Is` | LEARN ENGLISH Naturally while Exploring Ecuador | 151 | — |
| 132 | ✅ | Listening | `bcuJw0fgNxo` | LEARN ENGLISH naturally while exploring the city | 212 | — |
| 133 | ✅ | Listening | `FpntqqyI-R0` | Learn English (EASY) with My Morning Routine | 102 | — |
| 134 | ✅ | Listening | `adyiqxAdGpY` | LEARN ENGLISH at the mall with this Vlog | 148 | — |
| 135 | ✅ | Listening | `Dkg-9bQm7k8` | Learn English (EASY) naturally with this VLOG | 108 | — |
| 136 | ✅ | Listening | `VespH2F_Jyc` | LEARN ENGLISH naturally with this VLOG #5 | 147 | — |
| 137 | ✅ | Listening | `bo47JoSxl1s` | The ONLY way to become fluent in ENGLISH | 70 | — |
| 138 | ✅ | Listening | `mrQ8Aet8Ids` | LEARN ENGLISH naturally with this VLOG (road trip and daily life) | 278 | — |
| 139 | ✅ | Vocabulary | `RlMR2BfljM0` | 50 Action Verbs You ACTUALLY Use Every Day | 110 | — |
| 140 | ✅ | Listening | `I03-zigVvHs` | LEARN ENGLISH naturally while travelling | 102 | — |
| 141 | ✅ | Listening | `eX_M_zjze8I` | LEARN ENGLISH naturally with this Vlog | 123 | — |
| 142 | ✅ | Vocabulary | `NLEsrMms6mw` | Learn English at Home: Everyday Vocabulary & Phrases | 79 | — |

> ✅ = berjaya discan. Video dengan **Isu = —** bermakna tiada isu dikesan oleh semakan automatik.

---

## 📋 Laporan Terperinci Per Video (yang mempunyai isu)

### 1. `jpq3TiejmU8` — Learn Real Life English in Daily Life with Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 289 · **Seeder:** `YoutubeVideoSeeder.php › blok #67`
- **Isu:** 61 — 🔴 61 · 🟠 0 · 🔵 0 · 🤖 63 baris disemak AI
- 🔀 **Kemungkinan anjakan berterusan:** baris **160–173** (4 baris ditanda; BM sepadan dgn baris SELEPASNYA); baris **196–218** (11 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 160 | 12:05 | happened. It didn't like blow up or anything. It's just uh there's no more | cuma bateri kereta dah habis kuasa langsung. Jadi sekarang kita kena beli bateri baharu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 161 | 12:09 | power left in the battery. So, we now we need to buy a new battery. We're just | Kita tunggu kat tepi jalan raya ni dulu. Adik aku tengah dalam perjalanan hantarkan bateri baharu | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 162 | 12:13 | waiting on the side here on the side of the road. My brother is going to bring a | untuk kita. Dia pergi beli bateri kat Canadian Tire dan mungkin sampai | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 163 | 12:18 | battery for us. So, he went to go buy a battery from Canadian Tire and he'll be | dalam setengah jam lagi, lepas tu kita pasang bateri baharu ni dan | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 164 | 12:21 | here maybe in half an hour and then we'll put the new battery in and | harapnya kereta boleh hidup balik jalan macam biasa. Harap-harap memang bateri lah puncanya. Ya, kita masih | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 165 | 12:25 | hopefully be on our way. Hopefully, that's the problem. Yeah, we're still | tengah tunggu adik aku dengan ayah aku sampai. Rasanya ayah aku yang bawa bateri baharu tu, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 166 | 12:28 | waiting for my brother and my dad. I think my dad is bringing the new | tapi ya, kita masih tunggu diorang berdua. Bahagian tepi jalan ni kawan-kawan, sepanjang laluan ni dan sebelah sana juga, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 167 | 12:32 | battery, but uh yeah, we're still waiting for them. And this part of the | dan kat seberang jalan sana, bahagian ni dipanggil parit jalan (ditch). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 168 | 12:37 | road, guys, all along there and on this side, too. And on the other side of the | Ini parit tepi jalan. Ditch ni sentiasa ada kat tepi jalan raya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 169 | 12:41 | road, this is called the ditch. This is the ditch. The ditch is on the side of | Kat kedua-dua belah jalan raya ada parit ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 170 | 12:46 | the road. Always on the side of the road. And there's one on each side. | Ayah aku baru je sampai. Haa tu kabel jumper bateri. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 171 | 12:50 | There's a ditch on each side of the highway. My dad just got here. So, those | Dan juga | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 172 | 12:56 | are the jumper cables. And also | kamu dapat tak gambar yang ayah hantar tadi? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 173 | 13:03 | >> you got can you get the one I sent you the | kita ada satu... terbalik. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 174 | 13:05 | >> we have we have one >> backwards. | Bateri kereta ni terletak kat bawah kerusi kenderaan. Jadi kita kena buka dari situ. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 175 | 13:08 | >> The battery is underneath the seat in the vehicle. So we have to access the | Besar macam nilah saiz bateri kereta Audi mak dulu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 176 | 13:12 | battery from there. >> This is how big the battery was in my | Mak oi, besarnya saiz bateri ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 177 | 13:14 | Audi. >> This is Dude, that battery is huge. | Ya, ini bateri baharu dan ini set alatan pertukangan aku. Ini sepana (wrenches). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 178 | 13:17 | Yeah. So this is a new battery and this is my uh tool kit. These are wrenches. | Yang ni mata soket. Dan ni pula perengkuh ratchet untuk soket. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 179 | 13:22 | These right here these are sockets. This is a ratchet | Keluarkan bateri lama ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 180 | 13:27 | for the sockets. >> Get this thing out. | Oh ada cecair keluar. Tu asid bateri. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 181 | 13:34 | >> Oh, that's liquid. >> That's acid. | Goncang sikit biar diorang nampak cecair tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 182 | 13:36 | >> So, shake it a little bit so they can see it. | Bateri jenis ni ialah bateri asid plumbum (lead acid battery). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 183 | 13:38 | >> So, this type of battery is a lead acid battery. | Ada cecair asid dalam bateri ni. Cabut klip bateri tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 184 | 13:41 | >> So, there's liquid in this battery. So, unhook that battery. | Biar aku cabut bahagian sebelah sini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 185 | 13:46 | I'll unhook this side. | Ayah aku tengah siapkan pemasangan bateri baharu tu, dan aku dengan adik aku nak | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 186 | 13:52 | and my dad are just finishing installing that new battery and me and are going to | uji bateri lama ni kat sini. Gantikan balik. Kita baru je uji bateri lama ni | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 187 | 13:56 | test the old battery right here. Replace it. So, we just tested the old battery | guna alat penguji bateri ni. Kita cuma kapitkan dua penyepit ni pada kepala | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 188 | 14:02 | with the with this battery tester. We just attached these two clamps to the | bateri untuk uji. Mak dan ayah aku naik lori pikap, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 189 | 14:06 | battery and we tested that. So, uh my mom and dad are taking the pickup truck | dan aku dengan Oz naik kereta dia. Jadi kita ada tiga biji kereta berbeza kat sini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 190 | 14:11 | and me and OS were taking his vehicle. So, we're in three different vehicles | Elok aku pakai tali pinggang keledar dulu. Aku dengan Oz tengah memandu balik ke rumah | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 191 | 14:16 | here. Maybe I should strap in. So yeah, me and us are now going home in | naik kereta dia. Manalah tahu kot-kot terserempak dengan Leon tersadai kat tepi jalan atau masuk parit ke. Hai | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 192 | 14:20 | his vehicle. Maybe we'll see Leon on the side of the road or in the ditch. Hey | kawan, sihat ke? Hai brader. Ini lampu hadapan kereta. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 193 | 14:24 | buddy, how you doing? Hey buddy. These are the headlights. | Ini gril depan. Dan ini bampar, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 194 | 14:30 | This is the grill. And this is the bumper, | tayar, rim, roda, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 195 | 14:33 | tire, rim, wheel, | lampu brek, dan lampu isyarat membelok. Sekarang dia dah memandu pergi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 196 | 14:37 | brake lights, and signal lights. And now he's driving away. | Okey korang, kita baru je sampai rumah. Kita bermalam kat bandar dengan adik aku lepas tu kereta pula rosak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 197 | 14:43 | So guys, we just got home. We spent the night in the city with my brother and we | Tapi akhirnya selamat sampai rumah juga. Kan mak? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 198 | 14:50 | broke down. But finally made it home. Isn't that right? | Ya betul. Kita selamat sampai rumah lepas skuad bantuan pit-stop datang selamatkan kita. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 199 | 14:54 | >> Yes, that's right. We made it home after the pit crew came and saved us. | Ya betul. Sekarang kita dah sampai rumah. Korang tengah buat apa kat sini? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 200 | 14:59 | >> Yes. So, yeah, now we're home. What are you guys doing over here? | Mak nak punggah barang-barang beli-belah dari kereta. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 201 | 15:04 | >> I'm going to take out the shopping from the car. | Okey. Semua barang yang kita beli nak bawa masuk ke dalam | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 202 | 15:07 | >> Okay. >> All the stuff we purchased and take to | rumah. Dan mak rasa kita kena beli alternator baharu untuk kereta mak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 203 | 15:09 | the house. And I think we're going to need an alternator for my car. So, | Okey, sekarang kita ada kat dalam bengkel. Ini tangga. Dan inilah motor lasak scrambler (dirt bike). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 204 | 15:13 | >> okay. So, yeah, we're in the shop right now. This is a ladder. And this guys is | Aku tahu ramai antara korang yang suruh aku tunggang motor ni, nanti aku buat, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 205 | 15:18 | the dirt bike. I know a lot of you have been asking me to ride this, and I will, | cuma sebelum ni aku kena beli beberapa barang dulu sebelum boleh tunggang. Hari ni aku dah beli barang-barang tu | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 206 | 15:24 | but I needed to buy a few things before I could ride it. I bought the things I | kat bandar tadi, meh aku tunjuk kat korang. Tadi aku singgah | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 207 | 15:28 | needed today from the city, and let me show you. So, I had I had to go to the | kedai Honda untuk beli alat ganti ni. Meh aku tunjuk | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 208 | 15:34 | to the Honda store to the Honda store to buy these parts. So, let me show you | apa yang aku dapat. Benda pertama sekali ialah penapis udara (air filter). Ini penapis udara. Lepas | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 209 | 15:39 | what I got. The first thing I got is an air filter. This is an air filter. And | tu aku beli minyak semburan khas untuk penapis udara. Nampak ni, minyak semburan penapis | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 210 | 15:44 | then I bought oil, spray on oil for the air filter. So you can see spray on air | udara. Yang ni tin aerosol. Ni sebotol minyak 1 liter sebab kita kat Kanada, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 211 | 15:50 | filter oil. So this is an aerosol can. So this is a liter cuz we're in Canada, | tapi kalau kat Amerika, sukatan ni dipanggil 'quart' sebab suku daripada segelen, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 212 | 15:56 | but if we were in the US, this would be called a quart because it's a quarter of | dan segelen hampir 4 liter. Quart tu unit ukuran bermaksud suku gelen. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 213 | 16:00 | a gallon and a gallon is almost 4 L. >> Yeah. So quart is a measurement and it | Tapi kita kat Kanada, jadi kita guna ukuran liter. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 214 | 16:06 | just means quarter of a gallon. But we're in Canada, so we're using liters | Ini sebotol satu liter. Ini pula penapis minyak enjin (oil filter). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 215 | 16:10 | here. So this is one liter. This is an oil filter. | Barang ni diganti sekali. Setiap kali korang tukar minyak hitam motor, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 216 | 16:13 | >> So, this goes together. So, every time you uh change the oil on your bike, you | korang kena tukar sekali penapis minyak hitam tu. Dan pada motor scrambler ni, setiap kali | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 217 | 16:19 | also need to change the oil filter. And every time on these dirt bikes, you | korang tukar penapis udara, korang kena sembur minyak pada penapis udara tu sekali. Kita dah beli semua | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 218 | 16:23 | change the air filter, you also have to oil the air filter. So, we got all this | barang ni. Total harga sekitar $130 dolar untuk semua barang ni. Nanti aku servis pasang kat motor, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 219 | 16:28 | stuff. It cost about like $130 for all this. I'll change the stuff on the bike, | tukar minyak hitam, tukar penapis udara, lepas tu barulah aku tunggang motor scrambler ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 220 | 16:34 | change the oil, change the air filter, and then I'll ride the dirt bike. And | Dan | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 2. `p8MgSH-0G8c` — Stop Saying This When You Introduce Yourself (A1-B2)

- **Kategori:** Speaking · **Jumlah baris:** 311 · **Seeder:** `YoutubeVideoSeeder.php › blok #42`
- **Isu:** 47 — 🔴 47 · 🟠 0 · 🔵 0 · 🤖 50 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 34 | 02:13 | I'm Leon. | I'm Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 40 | 02:26 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 47 | 02:48 | I'm a student. | I'm a student. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 58 | 03:12 | I'm learning English. | I'm learning English. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 63 | 03:27 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 66 | 03:35 | Hi, I'm Volkan. | Hi, I'm Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 67 | 03:37 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 68 | 03:38 | I'm a teacher. | I'm a teacher. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 69 | 03:40 | I like snowboarding. | I like snowboarding. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 70 | 03:41 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 73 | 03:49 | Hi, I'm Leon. | Hi, I'm Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 74 | 03:52 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 75 | 03:53 | I'm a student, and I'm learning English. | I'm a student, and I'm learning English. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 76 | 03:56 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 82 | 04:09 | Hi, I'm Volkan. | Hi, I'm Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 83 | 04:11 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 84 | 04:12 | I'm a teacher. | I'm a teacher. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 85 | 04:13 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 88 | 04:18 | Hi, I'm Leon. | Hi, I'm Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 89 | 04:21 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 90 | 04:22 | I'm a student, and it's nice to meet you. | I'm a student, and it's nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 93 | 04:29 | Hi, I'm Volkan. | Hi, I'm Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 94 | 04:31 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 95 | 04:32 | I teach English online through YouTube videos. | I teach English online through YouTube videos. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 96 | 04:36 | I love to travel the world. | I love to travel the world. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 97 | 04:38 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 100 | 04:44 | Hey, I'm Leon. | Hey, I'm Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 101 | 04:46 | I live in Canada. | I live in Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 102 | 04:48 | I'm a student. | I'm a student. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 103 | 04:49 | I like to play sports like hockey. | I like to play sports like hockey. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 104 | 04:52 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 148 | 06:55 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 149 | 06:56 | I'm Volkan. | I'm Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 152 | 07:04 | My name is. | My name is. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 155 | 07:24 | My name is Volkan. | My name is Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 156 | 07:27 | My name is Volkan. | My name is Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 157 | 07:29 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 158 | 07:32 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 159 | 07:33 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 160 | 07:35 | Nice to meet you. | Nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 162 | 07:38 | I'm Volkan. | I'm Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 163 | 07:40 | I'm Leon. | I'm Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 164 | 07:42 | My name is Volkan. | My name is Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 165 | 07:45 | My name is Leon. | My name is Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 173 | 08:06 | My name is Volkan. | My name is Volkan. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 177 | 08:13 | My name is Leon. | My name is Leon. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 184 | 08:32 | I'm from Canada. | I'm from Canada. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 3. `SRCmJfteNPw` — Learn English Naturally While Cooking \| Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 479 · **Seeder:** `YoutubeVideoSeeder.php › blok #69`
- **Isu:** 44 — 🔴 44 · 🟠 0 · 🔵 0 · 🤖 49 baris disemak AI
- 🔀 **Kemungkinan anjakan berterusan:** baris **277–301** (10 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 277 | 18:59 | >> It looks good. The cranberry stuff looks good. I don't like stuffing, but that | kita kena buat inti sumbat sekarang. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 278 | 19:02 | reminds me. We need to make the stuffing. | Terima kasih ingatkan mak. Rasanya kena didihkan air untuk buat benda tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 279 | 19:06 | >> Thanks for reminding me. >> I think I have to boil water for that. | Sebenarnya apa benda inti sumbat (stuffing) ni? Roti semata-mata ke? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 280 | 19:10 | >> What What is stuffing anyways? Just like bread. | Roti. Kat Afrika Selatan, kita buat inti sumbat sendiri guna beras selalunya, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 281 | 19:12 | >> Bread. In In South Africa, we use our own. We make our own like with rice | tapi kat sini orang beli je inti roti segera yang siap dalam kotak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 282 | 19:17 | normally, >> but here people just buy stuffing. | Kat sini orang beli je. Aku tak suka sangat. Ini jenama roti sumbat yang kita beli sebab | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 283 | 19:20 | >> Here, they just buy it. I don't like it. >> This is the stuffing we bought because | adik lelaki aku kata dia suka jenama yang ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 284 | 19:23 | my younger brother says he likes this one. | Kita buat yang ni lah. Kat kotak tulis untuk ayam belanda saiz 12 hingga 16 paun, guna empat kotak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 285 | 19:26 | >> We'll make that. It says turkey size 12 to 16 lbs. Four boxes. | Biasanya mak buat sekotak je, tapi dia nak banyak, jadi mak buat dua kotak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 286 | 19:32 | >> Normally I only do one, but he wants a lot, so I'll do two boxes. | Okey. Ini arahan memasak dia. Yang kat bahagian ni arahan cara buat, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 287 | 19:36 | >> Okay. It says the instructions. These right here are the instructions, | dan aku akan bacakan kuat-kuat untuk korang. Baca kuat-kuat maksudnya | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 288 | 19:42 | and I will read them out loud for you. Now, reading them out loud just means | baca supaya orang lain kat sekeliling pun boleh dengar. 1/4 cawan kranberi kering dan | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 289 | 19:46 | reading it so other people can also hear me. 1/4 cup dried cranberries and | kacang pecan atau walnut bakar. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 290 | 19:51 | toasted pecans or walnuts. >> Oh, I have | Eh mak ada simpan... | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 291 | 19:54 | >> Oh, no. These aren't the instructions. These are the add-ons. add in. | Oh silap, ini bukan arahan memasak. Ini senarai bahan sampingan tambahan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 292 | 19:57 | >> Okay, let's let's do the add. >> Let me find Let me find it. So, you can | Okey, jom kita masukkan bahan tambahan tu. Biar aku cari arahan dia. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 293 | 20:00 | This is the stuff you can add. It wasn't the instructions. My mistake. It was the | Ini senarai bahan yang boleh ditambah. Bukan arahan cara buat tadi, silap aku. Boleh tambah 1/4 cawan kranberi kering. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 294 | 20:04 | add-ins. Stuff you could add. So, you could add 1/4 cup of dried cranberries. | Cuma boleh tambah satu jenis bahan sampingan je untuk setiap kotak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 295 | 20:08 | You could only add one of these add-ins per box. | Rasanya kita guna kekacang kot. Mak ada simpan kacang walnut. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 296 | 20:12 | >> I think we'll do the nuts. I have uh walnuts. | Aku tak nampak pun arahan memasak kat bahagian depan ni. Mungkin ada kat tepi kotak kot. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 297 | 20:16 | >> I don't see the instructions on here. >> Might be on the side. | Haa ya betul, arahan dia ada kat bahagian tepi kotak. Dalam periuk sos, korang | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 298 | 20:19 | >> Oh, yeah. So, the instructions were on the side of the box. In a saucepan, you | kena didihkan secawan air. Jadi didihkan secawan air dan dua | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 299 | 20:23 | need to boil one cup of water. So, you need to boil one cup of water and two | sudu besar marjerin atau mentega. 30 mililiter dalam periuk sederhana. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 300 | 20:29 | tablespoons. And then 30 milliliters non-hydrogenated margarine in medium | Kita langsung tak ada simpan marjerin dalam rumah | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 301 | 20:34 | saucepan. >> We don't even have margarine in the | sebab kita cuma guna mentega asli je. Sekarang aku buka kotak ni. Jadi aku | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 302 | 20:37 | house because we only use real butter. >> So, now I'm opening the box. So, I'm | terus campurkan ke dalam air mendidih sekarang ya mak? Ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 303 | 20:44 | just going to add it right now then. >> Yep. | Sekarang aku masukkan dua uncang serbuk roti ni ke dalam periuk sebab rasanya benda ni | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 304 | 20:46 | And now I'm going to add the the two pouches to this cuz I guess you don't | tak payah masak beria pun. Tak perlu masak lama, cuma perlu serap air panas je. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 305 | 20:51 | actually have to cook or anything. You don't have to cook this. You just have | Sebenarnya tekstur dia macam roti kering croutons je, roti kering dipotong dadu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 306 | 20:54 | to absorb the water. So it's honestly it's kind of like croutons. It's just | Kotak kedua. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 307 | 20:58 | dried bread. | Lepas tu arahan kata gaul kacau rata. Agak susah sikit nak kacau sebab bekas ni penuh, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 308 | 21:03 | Second box. | takut tumpah keluar. Tapi bau dia wangi gila. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 309 | 21:15 | And then it said to stir. A little bit hard to stir here because I | Ada bau herba sej (sage) dan rempah-ratus. Hulurkan penutup periuk kejap. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 310 | 21:19 | don't want it to fall out. But smells good. | Sebenarnya... mak perlukan sesuatu untuk tutup periuk ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 311 | 21:23 | >> Got like sage and like some spices. >> Pass me something to cover. | Nanti kita bakar dalam ketuhar. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 312 | 21:28 | >> Actually, h >> I need something to cover it with. | Sekarang kita biarkan rehat sekejap. Dah berlalu kira-kira setengah jam. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 313 | 21:30 | >> We're going to bake it in the oven. | Sejak kita masukkan ubi kentang dalam ketuhar tadi. Sekarang aku nak | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 314 | 21:39 | Now we'll let that rest. Okay. So, it's been about half an hour. Yes, | kacau krep ni... eh bukan krep, nak kacau ladu perogies ni, bukan krep. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 315 | 21:45 | >> since we put the potatoes in the oven. And now I'm just | Dah siap kacau. Mak nak aku buat apa kat sini? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 316 | 21:50 | going to stir these creps. Or no, I'm going to stir these perogis, not creps. | Kalau boleh tolong tuangkan 2/3 cawan krim pekat. Sekali lagi, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 317 | 21:57 | That's done. What do you want here? >> If you can put 2/3 cup of cream. Once | masakan Ukraine memang kaya dengan krim pekat dan bawang putih. Tolong tuangkan | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 318 | 22:03 | again, Ukrainian food. Lots of cream and garlic. So, if you want to put | 2/3 cawan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 319 | 22:07 | >> 2/3. | Mak nak aku tutup bekas ni dengan apa-apa ke? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 320 | 22:11 | Do you want me to cover this with something? | Tolong tutupkan ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 4. `u3883nez48w` — LEARN ENGLISH Practice Thinking in English While Shopping

- **Kategori:** Daily Life · **Jumlah baris:** 470 · **Seeder:** `YoutubeVideoSeeder.php › blok #44`
- **Isu:** 32 — 🔴 32 · 🟠 0 · 🔵 0 · 🤖 33 baris disemak AI
- 🔀 **Kemungkinan anjakan berterusan:** baris **252–282** (10 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 251 | 09:16 | >> Oh, \\"I'm not a plastic bag. | \\"Saya bukan beg plastik. Saya 100% boleh dikomposkan.\\" Ini boleh terurai secara biologi (biodegradable), jadi kalau dibiarkan, lama-kelamaan ia akan hancur | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 252 | 09:18 | I'm 100% compostable.\\" This is biodegradable, so you can leave this and eventually it'll just, you know, degrade compared | berbanding plastik biasa yang langsung tidak terurai. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 253 | 09:26 | to plastic which like never decomposes. | Jadi, kalau awak biarkan sahaja beg ini, ia akan terurai akhirnya, tetapi plastik biasa tidak akan terurai. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 254 | 09:28 | So, if you just leave this, it'll decompose eventually, but regular plastic wouldn't decompose. | Ia akan kekal sebagai plastik selama mungkin 1,000 tahun. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 255 | 09:34 | It would stay as plastic for, I don't know, 1,000 years. | Wah. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 256 | 09:38 | >> Wow. | Selama mana plastik boleh bertahan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 257 | 09:38 | >> However long plastic lasts. | Sebab itulah ia terasa sangat berbeza bila dipegang, saya macam hairan rasa beg ini lain macam. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 258 | 09:39 | That's why it feels so different cuz I I was like this feels really different. | Ia tidak rasa seperti plastik. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 259 | 09:42 | It doesn't feel like plastic. | Ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 260 | 09:44 | >> Yeah. | Dan saya rasa itulah sebabnya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 261 | 09:44 | >> And I guess that's why. | Saya rasa mereka lebih peka terhadap alam sekitar di Malaysia, sebab straw minuman pun mereka masih guna straw kertas | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 262 | 09:45 | >> Well, I think they're more environmentally conscious in Malaysia cuz even the straws and stuff, they're still on the paper | di mana-mana sahaja awak pergi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 263 | 09:52 | straws everywhere you go. | Dan sekarang beg yang boleh dikomposkan sepenuhnya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 264 | 09:53 | And now the fully compostable bags. | Ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 265 | 09:56 | >> Yeah. | Itu sangat bagus. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 266 | 09:56 | That's cool. | Saya rasa kita buang sahaja beg-beg ini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 267 | 09:57 | I guess we'll just throw these away. | Saya tak pasti sama ada kita ada kegunaan lain untuknya, tapi ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 268 | 09:58 | I don't really know if we have any use for them, but uh yeah. | Selain itu, kita cuma ada banyak botol air. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 269 | 10:02 | Besides that, we just have a bunch of water. | Jom kita masukkan semua ini ke dalam peti sejuk, ya? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 270 | 10:04 | Let's just uh put this in the fridge, eh? | Ya, elok juga. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 271 | 10:06 | >> Yeah, might as well. | Jadi, Leon baru saja koyakkan plastik bungkusan botol air ini, dan sekarang dia sedang masukkan semua botol air ke dalam peti sejuk. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 272 | 10:07 | >> So, Leon just tore open this water bottle plastic here, and now he's putting them in the fridge, all the water bottles. | Jadi, kita dapat banyak bekalan air di sini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 273 | 10:14 | So, we got a lot of water here. | Agak-agak berapa lama bekalan ini boleh bertahan? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 274 | 10:16 | How long do you think this will last? | Maksud saya, saya biasanya minum sebotol sehari, jadi Okey, kita bahagikan separuh, dan bila air ini habis, awak kena | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 275 | 10:19 | >> Uh I mean, I usually drink one a day, so >> Okay, we'll divide it in half, and then if these are up, you're going to have | pergi isi semula botol-botol ini sebab ada tempat isi air di tingkat atas. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 276 | 10:25 | to go and fill these up cuz we do have a area to fill up the water bottles up a couple floors. | Jadi, kita tidak semestinya perlu pergi beli lagi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 277 | 10:32 | So, we don't necessarily need to go buy more. | Kita cuma boleh naik ke atas dan isi semula botol-botol ini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 278 | 10:34 | We can just go upstairs and refill these. | Bayangkan kalau rasa air ini macam Dasani. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 279 | 10:37 | >> Imagine if these waters tasted like Dasani. | Sebab kita belum cuba lagi jenama yang ini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 280 | 10:41 | Cuz we haven't tried this one yet. | Ya, itu memang tak seronok. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 281 | 10:43 | >> Yeah, that would suck. | Tapi sejujurnya, asalkan air sejuk, rasanya tidaklah teruk sangat. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 282 | 10:44 | But honestly, as long as water's cold, it's not that bad. | Jadi, sekarang saya akan hulurkan botol ini kepada Leon. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 5. `vBKBcenlI-s` — Beginner English Listening Practice (Comprehensible input)

- **Kategori:** Listening · **Jumlah baris:** 289 · **Seeder:** `YoutubeVideoSeeder.php › blok #70`
- **Isu:** 26 — 🔴 26 · 🟠 0 · 🔵 0 · 🤖 29 baris disemak AI
- 🔀 **Kemungkinan anjakan berterusan:** baris **125–150** (7 baris ditanda; BM sepadan dgn baris SEBELUMNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 125 | 09:28 | guys want to do this one? We'll do this. This is the biggest box. | Oh ya ke, biar aku buka kotak yang ini dulu. Korang | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 126 | 09:36 | >> Okay. >> Okay. | nak kita buka yang ni ke? Jom kita buka. Ini kotak paling besar sekali. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 127 | 09:37 | >> Let's put it down here. >> Before we open it, you guys have any | Okey. Baik. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 128 | 09:40 | guesses? Do you have any guesses what this might be? Any guesses? I guess. | Jom kita letak kat bawah ni. Sebelum kita buka, korang ada tekaan apa-apa tak? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 129 | 09:46 | What do you guess? What do you What do you think is in here? Do you have any | Korang boleh teka apa isi dalam kotak ni? Boleh teka? Biar aku teka. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 130 | 09:49 | guesses? >> Well, I have a good idea, so I don't | Mak nak teka apa? Mak rasa apa yang ada kat dalam kotak ni? Ada tekaan tak? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 131 | 09:52 | want to give it away. >> What's your guess? | Mak memang dah tahu apa benda dalam tu, jadi mak tak nak bocorkan rahsia. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 132 | 09:54 | >> It's a suitcase. >> My guess is it's a suitcase, too. And I | Apa tekaan mak? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 133 | 09:57 | guessed that because I bought it, >> and I guessed it cuz you told me so. | Itu beg pakaian bagasi (suitcase). Aku pun teka beg bagasi juga. Dan aku | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 134 | 10:03 | >> So, I'm going to cut it open. This package is not from Amazon. As you can | teka macam tu sebab aku yang beli beg ni. Dan mak teka sebab kamu yang beritahu mak tadi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 135 | 10:07 | see, it doesn't have the same packaging as the other boxes. | Sekarang biar aku potong buka kotak ni. Bungkusan yang ni bukan dari Amazon. Macam korang | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 136 | 10:13 | Watch out. | boleh nampak, rupa pembungkusan dia tak sama macam kotak-kotak parcel yang lain. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 137 | 10:16 | So this right here, guys, this is a suitcase. | Awas hati-hati. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 138 | 10:22 | This is a suitcase. And a suitcase is used for traveling. So you put your | Jadi yang ini kawan-kawan, inilah sebuah beg pakaian bagasi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 139 | 10:28 | clothes and different items inside your suitcase when you travel. | Ini beg bagasi. Beg bagasi digunakan semasa melancong. Jadi korang masukkan | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 140 | 10:32 | >> And it has a lock um on this side. >> Yeah. So there's a lock on this side. | pakaian dan pelbagai barang peribadi ke dalam beg bagasi bila korang pergi melancong. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 141 | 10:38 | And since we're opening big packages, I'll open the second biggest package | Dan beg ni ada kunci mangga keselamatan kat bahagian sebelah tepi ni. Ya, ada kunci kat sebelah tepi ni. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 142 | 10:43 | here. Let me open it. | Dan memandangkan kita tengah buka bungkusan besar, biar aku buka bungkusan kedua paling besar | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 143 | 10:48 | Oh. >> Oh, what is that? Looks like a backpack. | kat sini pula. Biar aku potong buka. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 144 | 10:53 | >> I think we got a surprise gift here. | Wah. Eh, apa benda tu? Nampak macam beg galas (backpack). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 145 | 11:03 | >> This is a free backpack. I asked I asked for | Rasanya kita dapat hadiah kejutan yang istimewa kat sini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 146 | 11:07 | >> I reached out to uh my favorite backpack company Air and uh they sent me two free | Ini beg galas percuma. Hari tu aku ada minta... aku ada hubungi | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 147 | 11:17 | backpacks. Wow. So, | aku hubungi syarikat beg galas kegemaran aku iaitu Aer, dan diorang hantarkan dua buah beg | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 148 | 11:20 | >> wow, that's a really nice gift. Let's take it out. | galas percuma kepada aku. Wah hebatnya. Jadi, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 149 | 11:22 | >> So, this video isn't sponsored by Air, but Air did send me this backpack for | wah, memang satu hadiah yang sangat menarik. Jom kita keluarkan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 150 | 11:26 | free. And the reason I chose Air and reached out to them was because this was | Video ini bukan tajaan syarikat Aer, tapi Aer memang hadiahkan beg galas ni secara | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 6. `Iu1xIUCKV9M` — What's Your Real ENGLISH Level? Take This A1–C2 Test

- **Kategori:** Listening Practice · **Jumlah baris:** 225 · **Seeder:** `YoutubeVideoSeeder.php › blok #7`
- **Isu:** 21 — 🔴 21 · 🟠 0 · 🔵 0 · 🤖 22 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 177 | 12:55 | That creates a strange situation. | Keadaan ini melahirkan satu bentuk ilusi kepuasan yang halus, di mana kita merasakan diri kita berilmu dan berpengetahuan sedangkan hakikatnya fikiran kita hanyalah sekadar dirangsang, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 178 | 12:58 | People feel more informed because they see more content, but they may actually be seeing a narrower version of reality. | dan kita keliru antara aliran berita yang pantas dengan kefahaman yang mendalam. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 179 | 13:04 | Not because someone is always lying to them, but because the system learns what keeps them watching. | Akibatnya bukanlah kita kekurangan maklumat, sebaliknya keupayaan kita untuk berfikir secara sabar dan kritis semakin terhakis secara perlahan-lahan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 180 | 13:11 | Over time, that can make public conversation more emotional, more reactive, and less patient. | Soalan pertama. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 181 | 13:17 | Complicated problems start to look simple, opponents start to look evil, and uncertainty starts to look like weakness. | Apakah dua tindak balas ekstrem yang sering berlaku apabila teknologi baharu muncul? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 182 | 13:25 | The real danger is not that technology thinks for us. | Soalan kedua. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 183 | 13:29 | The real danger is that it trains us to stop thinking slowly. | Menurut petikan tadi, apakah isu hakiki berkenaan suapan kandungan moden? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 184 | 13:33 | And slow thinking is where judgment, humility, and real understanding usually begin. | Soalan ketiga. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 185 | 13:40 | First question. | Apakah akibat utama daripada situasi tersebut mengikut hujah yang dikemukakan? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 186 | 13:41 | What does the speaker suggest about people's reactions to new technology? | Berikut adalah jawapan bagi ketiga-tiga soalan C2 tadi. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 187 | 13:48 | Question two. | Sekarang adalah masa yang paling penting untuk korang menilai markah korang secara menyeluruh. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 188 | 13:49 | What is the main concern about algorithms and personalized feeds? | Bagaimanakah keputusan korang tadi? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 189 | 13:55 | Question three. | Apakah tahap penguasaan Bahasa Inggeris korang yang sebenar? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 190 | 13:56 | What does the speaker mean by technology trains us to stop thinking slowly? | Adakah korang berada di tahap A1, A2, B1, B2, C1, atau C2? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 191 | 14:03 | Here are the answers to those three questions. | Sila tinggalkan keputusan korang di ruangan komen di bawah. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 192 | 14:06 | If you got two or more correct, then your English comprehension is very good. | Sekarang saya akan terangkan maksud di sebalik setiap tahap yang korang peroleh. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 193 | 14:11 | That means you could understand fast, complex, and abstract English with layered ideas, implied meaning, and native style | Untuk lulus sesuatu tahap, korang mestilah mendapat sekurang-kurangnya dua daripada tiga soalan betul pada tahap tersebut. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 194 | 14:18 | phrasing. | Sebagai contoh, jika korang lulus tahap A1, A2, dan B1, tapi gagal pada tahap B2, C1, dan C2, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 195 | 14:19 | Again, guys, all the levels are only an estimate. | maka tahap kemahiran mendengar korang yang rasmi adalah pada tahap B1. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 196 | 14:22 | It's not exact, but it gives you a good idea where your English level is currently at. | Korang tidak berada di tahap B2 kerana korang tidak melepasi tahap B2. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 197 | 14:28 | Now, guys, time for your results. | Sekarang, apakah maksud setiap tahap tersebut? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 7. `8qrO6Izwtes` — Real English Listening Practice Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 572 · **Seeder:** `YoutubeVideoSeeder.php › blok #52`
- **Isu:** 20 — 🔴 20 · 🟠 0 · 🔵 0 · 🤖 20 baris disemak AI
- 🔀 **Kemungkinan anjakan berterusan:** baris **76–91** (4 baris ditanda; BM sepadan dgn baris SEBELUMNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 76 | 02:31 | I'd recommend it. | >> tapi manis dan sangat sedap. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 77 | 02:32 | >> Okay, you see this says 72. | Saya memang cadangkan cuba. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 78 | 02:34 | Says 72 fast transfer. | >> Okey, awak nampak ni tertulis 72. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 79 | 02:35 | And that's just a number on the floor. | Tertulis 72 pertukaran pantas (fast transfer). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 80 | 02:37 | >> So, we have to walk all the way down to door 72 for fast transfer. | Dan itu cuma nombor pada lantai. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 81 | 02:41 | Okay. | >> Jadi, kita kena jalan terus sampai ke pintu 72 untuk pertukaran pantas. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 82 | 02:41 | So, I just searched and it's called a moving walkway or auto walk. | Okey. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 83 | 02:45 | That's the technical term for that platform that just moves as you walk. | Jadi, saya baru cari tadi dan namanya laluan pejalan kaki bergerak (moving walkway atau auto walk). | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 84 | 02:48 | Kind of like an escalator, but a flat one. | Itulah istilah teknikal untuk platform yang bergerak bila kita jalan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 85 | 02:50 | 72 is that one. | Macam eskalator, tapi jenis rata. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 86 | 02:51 | So, we'll just stay here. | 72 yang sebelah sana tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 87 | 02:52 | This is close enough. | Jadi, kita tunggu kat sini je. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 88 | 02:53 | These doors are closed so that no one could go onto the railway and get hit by the train. | Kat sini dah cukup dekat. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 89 | 02:57 | And these open up automatically when the metro arrives. | Pintu-pintu ni ditutup supaya tak ada orang boleh masuk ke landasan dan dilanggar tren. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 90 | 03:00 | So, and up here you can see the directions. | Dan pintu ni terbuka secara automatik bila metro sampai. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 91 | 03:03 | So, we're heading that direction towards Cinchon. | Dan kat atas ni awak boleh nampak arah panduan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 92 | 03:05 | And yeah, these are the stations, the different stations. | Jadi, kita menuju ke arah sana ke Sinchon. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 93 | 03:08 | I just got out of the subway. | Dan ya, ini stesen-stesennya, pelbagai stesen berbeza. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 94 | 03:09 | Now, we have to transfer. | Saya baru je keluar dari subway. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 95 | 03:10 | So, we have to go to line five, a purple line. | Sekarang, kita kena tukar tren. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 8. `bDoE4JI0DBg` — Learn English the EASY way (comprehensible input)

- **Kategori:** Listening · **Jumlah baris:** 310 · **Seeder:** `YoutubeVideoSeeder.php › blok #72`
- **Isu:** 13 — 🔴 13 · 🟠 0 · 🔵 0 · 🤖 17 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 68 | 05:30 | >> All good. >> Yep. All good to go. | Semua dah elok. Mak pun dah siap sedia sekali ke? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 69 | 05:32 | >> All good. Do you have uh Are you all ready, too? | Mak dah siap sedia. Telur mak pun dah siap rebus. Mak biarkan je dalam bekas tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 70 | 05:36 | >> I'm all ready. My eggs are now boiled. I'll leave them in there. | Telur dah siap rebus. Ini telur yang aku tak sengaja terretakkan tadi. Korang boleh nampak ada sedikit | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 71 | 05:41 | >> The eggs are boiled. This is the one I accidentally cracked. You can see some | isi telur yang terkeluar masa mendidih tadi. Dan enam biji telur rebus ni diletakkan dalam mangkuk tin | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 72 | 05:46 | of the egg boiled out. And these eggs, these six eggs are inside this metal | atau bekas logam ni. Nah mak. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 73 | 05:52 | tin. or this metal container. There you go. | Terima kasih. Sekarang kita dah boleh memulakan perjalanan. Boleh gerak sekarang. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 74 | 05:56 | >> Thank you. So, we can hit the road. >> You can hit the road. | Boleh. Korang boleh rasa suasana kat luar ni memang sejuk beku. Korang | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 75 | 06:00 | >> Yep. >> And you can see it's cold out here. And | boleh nampak wap panas keluar daripada periuk tu. Malah nafas aku pun berasap | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 76 | 06:03 | you can see the steam coming out from the pot. And also my breath | sebab cuaca sangat sejuk. Leon tahu tak berapa suhu sekarang? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 77 | 06:10 | cuz it's cold. Do you have the temperature? | Bila kita hidupkan enjin trak nanti, kita akan nampak paparan suhunya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 78 | 06:13 | >> Uh if we start up the truck, we'll be able to see the temperature. | Ya, sebab kat sini kita langsung tiada liputan rangkaian. Tiada rangkaian selular langsung, jadi | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 79 | 06:17 | >> Yeah, cuz uh we have no connection here. And there's no cellular connection, so | kita tak boleh guna internet atau data mudah alih kita. Semua barang kita dah sedia untuk bertolak. Jadi, | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 80 | 06:22 | we can't use the internet or our data. We have everything ready to go. So, | mari kita teruskan perjalanan. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 9. `Hsr6p18pyW8` — EASY English Listening Practice for Beginners

- **Kategori:** Listening · **Jumlah baris:** 551 · **Seeder:** `YoutubeVideoSeeder.php › blok #65`
- **Isu:** 10 — 🔴 10 · 🟠 0 · 🔵 0 · 🤖 19 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 70 | 03:04 | All of these boats here, all of these boats are all anchored. | gigitan kecil. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 71 | 03:08 | All these boats are anchored in the water here. | Semua bot kat sini, semua bot ni berlabuh sauh. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 72 | 03:11 | >> There's the That's a ferry. | Semua bot ni berlabuh campak sauh dalam air kat sini. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 73 | 03:13 | So you see the seats inside there. | Haa tu feri. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 74 | 03:15 | So they go from island to island between islands. | Korang boleh nampak kerusi-kerusi penumpang kat dalam tu. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 75 | 03:18 | >> Yeah. | Feri ni bawa penumpang dari satu pulau ke pulau lain. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 76 | 03:18 | So that's a ferry. | Ya. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 77 | 03:19 | >> It doesn't look like a traditional big ferry, but that's >> these these fairies are just small. | Itulah bot feri. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 78 | 03:23 | And back there you have the yachts. | Rupa dia tak macam feri besar biasa, tapi feri kat sini saiz dia memang kecil-kecil. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 79 | 03:26 | So that's a yacht. | Dan kat bahagian belakang sana ada kapal layar mewah. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 10. `qNsq7k8qJPQ` — I'm Not Fine... Let's Talk About Feelings in English

- **Kategori:** Beginner · **Jumlah baris:** 324 · **Seeder:** `YoutubeVideoSeeder.php › blok #3`
- **Isu:** 9 — 🔴 9 · 🟠 0 · 🔵 0 · 🤖 14 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 141 | 06:22 | Relaxed worried. | Relaxed, worried. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 217 | 09:16 | How are you? | How are you? | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 220 | 09:20 | How are you? | How are you? | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 258 | 11:02 | I am feel happy. | I am feel happy. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 264 | 11:15 | I have nervous. | I have nervous. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 267 | 11:24 | I'm very stress. | I'm very stress. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 273 | 11:37 | I am exciting. | I am exciting. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 277 | 11:48 | He feel sad. | He feel sad. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 280 | 11:54 | He feels sad. | He feels sad. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 11. `030RzwpiK8U` — How to Talk About Your Home in English

- **Kategori:** Beginner · **Jumlah baris:** 421 · **Seeder:** `YoutubeVideoSeeder.php › blok #1`
- **Isu:** 7 — 🔴 7 · 🟠 0 · 🔵 0 · 🤖 11 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 161 | 10:33 | I make a shower, I take a shower, or I do a shower. | I make a shower, I take a shower, atau I do a shower. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 292 | 17:58 | I sit on the table and eat dinner. | I sit on the table and eat dinner. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 293 | 18:01 | I sit at the table and eat dinner. | I sit at the table and eat dinner. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 294 | 18:03 | Or I sit inside the table and eat dinner. | Atau I sit inside the table and eat dinner. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 365 | 22:14 | I make a shower. | I make a shower. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 373 | 22:27 | I'm taking a shower. | I'm taking a shower. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 386 | 23:01 | I sit on the table. | I sit on the table. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 12. `olIjQhtDKLY` — Think in English for Beginners \| Easy Listening Practice

- **Kategori:** Listening · **Jumlah baris:** 253 · **Seeder:** `YoutubeVideoSeeder.php › blok #45`
- **Isu:** 5 — 🔴 5 · 🟠 0 · 🔵 0 · 🤖 9 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 213 | 10:37 | Would you. | Would you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 214 | 10:38 | Would you. | Would you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 215 | 10:39 | \\"Would you help me, please? | \\"Would you help me, please? | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 222 | 11:16 | \\"Hi, sorry to bother you. | \\"Hi, sorry to bother you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 223 | 11:17 | Could you help me find the entrance, please? | Could you help me find the entrance, please? | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 13. `FegqTguAP4k` — Easy English in Beijing \| Real-Life Listening Practice

- **Kategori:** Beginner · **Jumlah baris:** 499 · **Seeder:** `YoutubeVideoSeeder.php › blok #4`
- **Isu:** 4 — 🔴 4 · 🟠 0 · 🔵 0 · 🤖 16 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 166 | 08:40 | Damn, | Ia sememangnya sangat indah. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 167 | 08:41 | it's beautiful. | Dan korang boleh nampak orang ramai sedang berjalan masuk. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 168 | 08:42 | What do you think? | Jom kita cuba pergi tengok dan jenguk bahagian dalam bilik takhta. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |
| 169 | 08:43 | >> I think it's really nice but I really want to see inside. | Tapi ada terlalu ramai orang, jadi kita kena tunggu giliran sikit. | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 14. `YKdnI4KjsCY` — 25 Most Useful English Questions & Answers for Beginners

- **Kategori:** Speaking · **Jumlah baris:** 161 · **Seeder:** `YoutubeVideoSeeder.php › blok #40`
- **Isu:** 2 — 🔴 2 · 🟠 0 · 🔵 0 · 🤖 10 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 127 | 07:08 | It's nice to meet you. | It's nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |
| 128 | 07:09 | It's nice to meet you. | It's nice to meet you. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 15. `Cnc5FPFtUgc` — The Call to Goodness \| Jumuah Khutbah in Kuala Lumpur at IIUM 🇲🇾 \| Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 172 · **Seeder:** `SpecialVideo83Seeder.php` · **Baris `video_progress_special.md`:** #19
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0 · 🤖 2 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 108 | 13:02 | That is Allah. So don't worry about this world. It's temporary. If you're going through a challenge, inshallah, tomorrow will be a better day. That's the way | Itulah Allah. Jadi jangan risau tentang dunia ini. Ia sementara. Jika anda sedang melalui satu cabaran, insya Allah, esok akan menjadi hari yang lebih baik. Begitulah cara | 🟠 Sederhana | Masa mula (782.0s) bertindih dengan baris sebelumnya (tamat 782.2s). |

### 16. `szlo5QxdNZE` — LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend

- **Kategori:** Listening Practice · **Jumlah baris:** 479 · **Seeder:** `YoutubeVideoSeeder.php › blok #8`
- **Isu:** 1 — 🔴 1 · 🟠 0 · 🔵 0 · 🤖 8 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 435 | 22:21 | Let me know. | Korang pun buat benda yang sama macam saya juga ke, atau saya seorang je yang buat perangai macam ni? | 🔴 Tinggi | Disemak AI: makna BM lari jauh / terjemahan tergeser daripada ayat EN ini. |

### 17. `Zwo8vnqkQeE` — LEARN ENGLISH While Walking Outside \| Comprehensible Input

- **Kategori:** Comprehensible Input · **Jumlah baris:** 340 · **Seeder:** `YoutubeVideoSeeder.php › blok #13`
- **Isu:** 1 — 🔴 1 · 🟠 0 · 🔵 0 · 🤖 2 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 102 | 05:18 | I always, I usually, I sometimes, I never. | I always, I usually, I sometimes, I never. | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 18. `VtWeP6InJGk` — Think in English Faster \| Intermediate/Advanced

- **Kategori:** Listening · **Jumlah baris:** 395 · **Seeder:** `YoutubeVideoSeeder.php › blok #46`
- **Isu:** 1 — 🔴 1 · 🟠 0 · 🔵 0 · 🤖 4 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 285 | 10:46 | Cross the road, go across the road, or go through the road? | Cross the road, go across the road, atau go through the road? | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

### 19. `zcwbmpmvYVk` — Learn Airport English on the Way to Mexico

- **Kategori:** Listening · **Jumlah baris:** 174 · **Seeder:** `YoutubeVideoSeeder.php › blok #81`
- **Isu:** 1 — 🔴 1 · 🟠 0 · 🔵 0 · 🤖 2 baris disemak AI

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 50 | 04:13 | >> Extra hasn't surprised | >> Extra hasn't surprised | 🔴 Tinggi | Disemak AI: ayat belum diterjemah — teks BM masih dalam Bahasa Inggeris. |

---

## 🛠️ Cara Jalankan Semula

```bash
python scripts/scan_subtitles.py                    # scan semua video aktif → tulis video_test.md
python scripts/scan_subtitles.py --scope special     # hanya video /special
python scripts/scan_subtitles.py --scope regular     # hanya video /video
python scripts/scan_subtitles.py --include-inactive  # termasuk video yang disembunyikan
python scripts/scan_subtitles.py --video PYbU9cRrtFc # scan satu video sahaja
```

> Lapisan semakan AI: keputusan semakan makna disimpan dalam `scripts/ai_review_subtitles.json` (`ok` / `drift` / `untranslated` per baris). AI mengatasi heuristik teks untuk baris yang disemak.

> Tool ini **tidak mengubah** seeder/sari kata. Selepas semakan manual, betulkan terus dalam fail seeder yang dirujuk (atau minta pembetulan dibuat), kemudian jalankan semula tool ini untuk mengesahkan.

