# 🧪 Laporan Semakan Sari Kata Video (English ↔ Bahasa Melayu)

> **Dijana oleh:** `scripts/scan_subtitles.py` — laporan sahaja, **tiada pembetulan automatik dibuat**.
> **Tarikh semakan:** 2026-12-25 08:45
> **Skop:** Video aktif sahaja — 35 video Special + 107 video Video = **142 video**, **48,726 baris sari kata**
> **Mod:** Semak laporan → buka seeder yang dirujuk → betulkan secara manual.

---

## 🔎 Ringkasan

| Perkara | Nilai |
|---|---|
| ✅ Video berjaya discan | **142 / 142** |
| Video gagal discan | 0 |
| Jumlah baris sari kata | 48,726 |
| Video tanpa isu | 32 |
| Video dengan isu | 110 |
| Jumlah isu dikesan | **656** |
| 🔴 Tinggi | 0 |
| 🟠 Sederhana | 640 |
| 🔵 Rendah | 16 |
| 🔀 Video dgn kemungkinan anjakan berterusan | 7 |

### 🔀 Video dengan kemungkinan anjakan berterusan (semak segera!)

| Video | Tajuk | Baris (julat) | Bil. baris ditanda | Arah |
|---|---|---|---|---|
| `gMc0jRygktg` | Ease Comes After Hardship \| Mufti Menk - Perth \| 2026 | 155–259 | 52 | BM sepadan dgn baris SELEPASNYA |
| `gMc0jRygktg` | Ease Comes After Hardship \| Mufti Menk - Perth \| 2026 | 270–293 | 11 | BM sepadan dgn baris SELEPASNYA |
| `vVFL3k361A0` | Learn English Naturally with Me! \| Comprehensible Input | 507–528 | 6 | BM sepadan dgn baris SELEPASNYA |
| `u3883nez48w` | LEARN ENGLISH Practice Thinking in English While Shopping | 252–282 | 10 | BM sepadan dgn baris SELEPASNYA |
| `8qrO6Izwtes` | Real English Listening Practice Comprehensible Input | 76–91 | 4 | BM sepadan dgn baris SEBELUMNYA |
| `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 160–173 | 4 | BM sepadan dgn baris SELEPASNYA |
| `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 196–218 | 11 | BM sepadan dgn baris SELEPASNYA |
| `SRCmJfteNPw` | Learn English Naturally While Cooking \| Comprehensible Input | 277–301 | 10 | BM sepadan dgn baris SELEPASNYA |
| `vBKBcenlI-s` | Beginner English Listening Practice (Comprehensible input) | 125–150 | 7 | BM sepadan dgn baris SEBELUMNYA |

### Isu mengikut jenis

| Kod | Maksud | Tahap | Bilangan |
|---|---|---|---|
| `shift_suspect` | BM kelihatan lebih sepadan dengan baris jiran (kemungkinan anjakan baris) | Sederhana | 258 |
| `ratio_long` | BM jauh lebih panjang daripada EN (nisbah perkataan melampau) | Sederhana | 101 |
| `ratio_short` | BM jauh lebih pendek daripada EN (kemungkinan terjemahan tidak lengkap) | Sederhana | 132 |
| `question_missing` | EN ialah soalan (?) tetapi BM tiada tanda tanya | Sederhana | 79 |
| `number_mismatch` | Nombor eksplisit EN tiada dalam BM | Sederhana | 18 |
| `overlap` | Masa mula baris bertindih dengan baris sebelumnya | Sederhana | 1 |
| `order_gap` | Nilai 'order' tidak sepadan dengan urutan baris | Sederhana | 0 |
| `same_en_bm` | Teks BM sama dengan teks EN (mungkin belum diterjemah) | Sederhana | 36 |
| `mostly_same` | Sebahagian besar perkataan BM sama dengan EN | Sederhana | 6 |
| `bm_looks_english` | Teks BM kelihatan masih dalam Bahasa Inggeris | Sederhana | 9 |
| `en_looks_malay` | Teks EN mengandungi perkataan Bahasa Melayu | Sederhana | 0 |
| `glossary_missing` | Istilah penting EN tiada padanan BM (mungkin sinonim — semak) | Rendah | 16 |
| `timing_invalid` | Masa tamat <= masa mula / masa mula negatif | Tinggi | 0 |
| `empty_en` | Teks English kosong | Tinggi | 0 |
| `empty_bm` | Teks Bahasa Melayu kosong | Tinggi | 0 |

> 📌 Nota: Semakan ini menggunakan heuristik (isyarat padanan perkataan, nisbah panjang, glosari istilah, tanda baca). Setiap isu perlu disemak dengan mata sendiri — sesetengahnya mungkin terjemahan yang sah (sinonim/struktur ayat berbeza).

---

## ✅ Senarai Video Discan

| # | Scan | Kategori | Video ID | Tajuk | Baris | Isu |
|---|---|---|---|---|---|---|
| 1 | ✅ | Special | `L6QE6Vp7Oa4` | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | 817 | 9 |
| 2 | ✅ | Special | `Ivb_Nnop4xs` | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Light Upon Light - Tanzania 2026 | 472 | 2 |
| 3 | ✅ | Special | `xxzQDuyjWj4` | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk | 570 | 8 |
| 4 | ✅ | Special | `uZT3McCJHzQ` | The Ummah Can’t Heal Without This One Thing \| Mufti Menk | 390 | 5 |
| 5 | ✅ | Special | `6rXG_fPTbl8` | NEW \| Allah Knows What's in Your Heart, But… \| Mufti Menk - Aberdeen \| 2026 | 1099 | 6 |
| 6 | ✅ | Special | `PYbU9cRrtFc` | NEW \| Why Make Peace? Resolving your Disputes - Mufti Menk | 482 | 3 |
| 7 | ✅ | Special | `bxQEtrhjuXo` | Don't Lose Faith \| Mufti Menk - Dundee \| 2026 | 805 | 3 |
| 8 | ✅ | Special | `gMc0jRygktg` | Ease Comes After Hardship \| Mufti Menk - Perth \| 2026 | 318 | 125 |
| 9 | ✅ | Special | `fEif1GIWhFg` | Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026 | 826 | 6 |
| 10 | ✅ | Special | `wXZxTkGD_YQ` | Are the Men of Glasgow the Most Handsome? \| Mufti Menk - Cumbernauld \| 2026 | 967 | 16 |
| 11 | ✅ | Special | `UGCfxQCA93w` | Is Roberto Carlos Muslim? \| Mufti Menk - Deswbury \| 2026 | 512 | 3 |
| 12 | ✅ | Special | `0h77QfCMaBM` | You Pay For What You Say - Mufti Menk \| 2014 | 207 | 1 |
| 13 | ✅ | Special | `PcYeA9Oq72s` | What Will Save You on the Day of Judgment? Mufti Menk | 115 | — |
| 14 | ✅ | Special | `wFzUSfYoF2k` | Guaranteed Ease During Hardship - Faith, Prayer and Action - Mufti Menk | 120 | — |
| 15 | ✅ | Special | `wQChpA7E_5I` | NEW \| Laylatul Qadr in London \| Mufti Menk | 125 | — |
| 16 | ✅ | Special | `O1kR9d634kw` | NEW \| Are you ready for Marriage? Mufti Menk | 128 | — |
| 17 | ✅ | Special | `wMEbaeg69sE` | You're Not Racist...Right? \| Mufti Menk \| Ramadan 2025 | 138 | 2 |
| 18 | ✅ | Special | `Cnc5FPFtUgc` | The Call to Goodness \| Jumuah Khutbah in Kuala Lumpur at IIUM 🇲🇾 \| Mufti Menk | 172 | 2 |
| 19 | ✅ | Special | `Kvk-9ZjG8Ug` | Agree to Disagree \| Mufti Menk \| Birmingham 2026 | 158 | 1 |
| 20 | ✅ | Special | `k65lzGUI1M0` | NEW \| The disease of I'M BETTER THAN HIM - Mufti Menk in Cardiff | 238 | 1 |
| 21 | ✅ | Special | `zaPQFLFyCPU` | If your Heart is broken listen to this message! Mufti Menk | 165 | 1 |
| 22 | ✅ | Special | `fLeFdWfmxWg` | Curing the Heart \| Mufti Menk \| Ramadan 2025 | 182 | — |
| 23 | ✅ | Special | `q-eevdVUVWQ` | ASHURA: The Lesson Most Muslims Miss - Mufti Menk | 205 | — |
| 24 | ✅ | Special | `aDL839zsgew` | You Are Being Deceived \| Mufti Menk | 231 | — |
| 25 | ✅ | Special | `Gm4VfyGL5ic` | NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds | 248 | 1 |
| 26 | ✅ | Special | `NBPBSLr5j5E` | NEW \| Reflection & Self Improvement \| Mufti Menk \| Manchester 2025 | 255 | — |
| 27 | ✅ | Special | `vPJvf9-RklY` | NEW \| Don't yell at people! - Mufti Menk in Sheffield - Full Lecture | 302 | 3 |
| 28 | ✅ | Special | `Fsy2AQYlvS8` | How Hardship Comes With Ease! \| Mufti Menk \| London - Excel 02 | 310 | 2 |
| 29 | ✅ | Special | `G5R5a3e6SsM` | NEW\| Preparing for The Scales of Justice \| Mufti Menk \| Belfast | 319 | 2 |
| 30 | ✅ | Special | `jUbDqie4p3E` | When Gratitude Becomes Your Superpower \| Mufti Menk \| Hong Kong - 2025 | 322 | 1 |
| 31 | ✅ | Special | `FIg-P_8kL7A` | Mufti Menk - Connect with the Prophet pbuh - Seerah Program | 158 | — |
| 32 | ✅ | Special | `QRl7Qw5ecFQ` | NEW \| MAGIC! Protection & Cure - Mufti Menk | 174 | 2 |
| 33 | ✅ | Special | `0iHTqxttRQM` | Establish Your Connection \| Mufti Menk \| Ramadan 2025 | 192 | — |
| 34 | ✅ | Special | `Zqg_ft2CSk4` | Solve Your Problems by Going Back to Basics - Mufti Menk | 193 | 2 |
| 35 | ✅ | Special | `_Dlqh6vUmko` | NEW \| How 5 Days of Hajj Transforms You! \| Mufti Menk \| Zimbabwe - 2026 | 179 | 1 |
| 36 | ✅ | Beginner | `030RzwpiK8U` | How to Talk About Your Home in English | 421 | 9 |
| 37 | ✅ | Beginner | `mNzj1eABGB0` | Daily Life English You Can Actually Understand | 440 | 3 |
| 38 | ✅ | Beginner | `FegqTguAP4k` | Easy English in Beijing \| Real-Life Listening Practice | 499 | 14 |
| 39 | ✅ | Beginner | `qNsq7k8qJPQ` | I'm Not Fine... Let's Talk About Feelings in English | 324 | 7 |
| 40 | ✅ | Beginner | `mZ4W5zrMEzQ` | Follow Along While I Talk to You Like My Best Friend in Clear Natural English | 597 | 7 |
| 41 | ✅ | Beginner | `E0bdcoSj9Q8` | LEARN ENGLISH While Grocery Shopping \| Real-Life Vocabulary Practice | 480 | 1 |
| 42 | ✅ | Listening Practice | `Iu1xIUCKV9M` | What's Your Real ENGLISH Level? Take This A1–C2 Test | 225 | 7 |
| 43 | ✅ | Listening Practice | `szlo5QxdNZE` | LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend | 479 | 8 |
| 44 | ✅ | Listening Practice | `mworzi0jO_Y` | Listen and Speak With a Natural Street Conversation | 573 | 2 |
| 45 | ✅ | Listening Practice | `Z2CZ8mkECpU` | Slow English Podcast #2 \| Eating, Talking, and Learning Natural English | 524 | 6 |
| 46 | ✅ | Action Verbs | `1hBMy6NRd98` | LEARN 50 English Action Verbs Through Real Actions | 623 | 5 |
| 47 | ✅ | Listening Practice | `zx6lF1TL_xI` | Real English Listening Practice in Vietnam \| HCMC City Vlog | 304 | 1 |
| 48 | ✅ | Comprehensible Input | `Zwo8vnqkQeE` | LEARN ENGLISH While Walking Outside \| Comprehensible Input | 340 | 2 |
| 49 | ✅ | Comprehensible Input | `_ncGyUSRtWo` | Learn English Naturally With This Easy Vlog \| Comprehensible Input | 319 | — |
| 50 | ✅ | Comprehensible Input | `vVFL3k361A0` | Learn English Naturally with Me! \| Comprehensible Input | 752 | 61 |
| 51 | ✅ | Pronunciation Practice | `dcgI8GM-XFc` | Practice your English pronunciation with me! | 402 | — |
| 52 | ✅ | Comprehensible Input | `ryHUL_7aAew` | Improve Your English Listening With Real Life Comprehensible Input | 232 | 1 |
| 53 | ✅ | Comprehensible Input | `X3DKySerzZQ` | A Day Shopping in English \| Comprehensible Input Vlog | 457 | 3 |
| 54 | ✅ | Comprehensible Input | `rzFS6eqyepw` | LEARN ENGLISH the Easy Way (Comprehensible input) | 573 | 3 |
| 55 | ✅ | Comprehensible Input | `uUz_giBtLYA` | LEARN ENGLISH Comprehensible Input Vlog in Vietnam | 329 | — |
| 56 | ✅ | Vlog | `md8u7i__omo` | Learn English NATURALLY With My Daily Routine | 492 | 3 |
| 57 | ✅ | Vlog | `tvJEkq8IORg` | LEARN ENGLISH \| Think in English With This Easy Vlog | 474 | 2 |
| 58 | ✅ | Vlog | `EoOkWxc0-j0` | Learn English Naturally With This Easy Vlog | 520 | 5 |
| 59 | ✅ | Vlog | `9A5220m-u2c` | A Day in Indonesia \| Comprehensible Input Vlog #73 | 372 | 2 |
| 60 | ✅ | Listening | `Ia7BLZgz9ho` | Start Thinking in English With This Vlog \| Vlog #72 | 503 | 2 |
| 61 | ✅ | Listening | `H6qiRTJZSu0` | Learn English in Nature \| Think in English | 739 | 6 |
| 62 | ✅ | Listening | `dgQZx_ctsYc` | Learn 21 English Slang Words Native Speakers ACTUALLY Use | 235 | 3 |
| 63 | ✅ | Listening | `9ledjiOXnvo` | Learn English in Nature With My Mom | 412 | — |
| 64 | ✅ | Speaking | `-a0wUa0sF3w` | English Speaking Practice - Speak with me! (Shadowing Method) | 201 | — |
| 65 | ✅ | Vlog | `RRf3zJR872g` | City Streets English Practice \| Pronunciation & Vocabulary Vlog | 675 | 3 |
| 66 | ✅ | Podcast | `8wCOUqByLm0` | Slow English Podcast \| Natural English Listening Practice | 418 | 1 |
| 67 | ✅ | Vlog | `wtPMWMB1F20` | Learn English Naturally with this Comprehensible Input Vlog | 443 | 4 |
| 68 | ✅ | Listening Practice | `IbNNQF-BsJg` | ENGLISH Podcast for Thinking in English \| Listen and Practice | 204 | 1 |
| 69 | ✅ | Vlog | `DZP5ZL-JxSQ` | Speak English Naturally With Me \| Easy Comprehensible Input Vlog | 367 | 3 |
| 70 | ✅ | Podcast | `X5pi6OSwsEM` | Slow English Podcast \| Speak English With Us While Trying Indonesian Food | 352 | 1 |
| 71 | ✅ | Speaking Practice | `8BZG12uRcMc` | How to Start Thinking in English \| A1-B2 Beginner Practice | 274 | 3 |
| 72 | ✅ | Speaking | `svquts376lo` | How to ACTUALLY Start Speaking English and Sound like a Native | 429 | — |
| 73 | ✅ | Vlog | `xmsXFQxWcG8` | A Day in Indonesia \| Comprehensible Input Vlog | 464 | 1 |
| 74 | ✅ | Stories | `e0H-nCR3ypo` | Real-Life English Stories From Native Speakers \| A1–B2 Listening Practice | 243 | 3 |
| 75 | ✅ | Speaking | `YKdnI4KjsCY` | 25 Most Useful English Questions & Answers for Beginners | 161 | 10 |
| 76 | ✅ | Speaking | `MVw7tKj-keg` | Shadow Real English With Me \| Easy Speaking Practice about my Daily Life | 325 | 1 |
| 77 | ✅ | Speaking | `p8MgSH-0G8c` | Stop Saying This When You Introduce Yourself (A1-B2) | 311 | 25 |
| 78 | ✅ | Listening | `JcqSO5Ofnsc` | Start Thinking in English (practice) \| Easy Listening | 368 | 1 |
| 79 | ✅ | Daily Life | `u3883nez48w` | LEARN ENGLISH Practice Thinking in English While Shopping | 470 | 27 |
| 80 | ✅ | Listening | `olIjQhtDKLY` | Think in English for Beginners \| Easy Listening Practice | 253 | 7 |
| 81 | ✅ | Listening | `VtWeP6InJGk` | Think in English Faster \| Intermediate/Advanced | 395 | 4 |
| 82 | ✅ | Speaking | `cqSSuYojAfY` | Speak With Me and Shadow to Improve Your English | 507 | 5 |
| 83 | ✅ | Speaking | `u3K80xEDj68` | English Shadowing \| Copy Me and Improve Your Speaking | 463 | 1 |
| 84 | ✅ | Speaking | `LnWGGJH7Qf0` | Easy English Shadowing \| Copy Me, Speak More Clearly | 314 | — |
| 85 | ✅ | Speaking | `SK0bkQXyTj8` | Easy English Shadowing Copy Me and Speak Better | 546 | 2 |
| 86 | ✅ | Speaking | `oD1smJjawsA` | If You Understand This Conversation, Your English Is Great | 732 | 5 |
| 87 | ✅ | Listening | `8qrO6Izwtes` | Real English Listening Practice Comprehensible Input | 572 | 6 |
| 88 | ✅ | Listening | `9Ca1P0xuytw` | Slow English Podcast #3 \| My trip to Thailand | 443 | 3 |
| 89 | ✅ | Speaking | `FO-4eJwv1iE` | Learn Real English Naturally the Easy Way | 830 | 8 |
| 90 | ✅ | Listening | `HQTRtjyWyPY` | Slow English Podcast #2 \| Clear, slow, natural English (Shadowing) | 245 | 1 |
| 91 | ✅ | Speaking | `NW-n7gNBBEk` | Speak Along Real Life English Comprehensible Input | 430 | 2 |
| 92 | ✅ | Speaking | `R0BaGXVG29o` | Speak English With Me Real-Life Comprehensible Input | 435 | 2 |
| 93 | ✅ | Listening | `b9OVPcW1gfY` | Slow English Podcast #1 \| Listen and learn clear, slow, natural English | 158 | 2 |
| 94 | ✅ | Speaking | `pStPM6rMj10` | The Easiest Way to Learn Real English Naturally | 660 | 4 |
| 95 | ✅ | Speaking | `uHbYwDXIl04` | Speak English With Me This Christmas | 515 | 8 |
| 96 | ✅ | Speaking | `hsL5BTWD_wg` | Speak English With Me around the City | 564 | 9 |
| 97 | ✅ | Speaking | `N3UPBztxcUo` | Speak English With Me While I Pack | 306 | 2 |
| 98 | ✅ | Speaking | `CKfziSGU2-E` | Learn English Naturally Around The House With Comprehensible Input | 449 | 2 |
| 99 | ✅ | Speaking | `gLdgEYAxJ8A` | Learn English Naturally at the Grocery Store (Real-Life English) | 273 | 1 |
| 100 | ✅ | Listening | `Hsr6p18pyW8` | EASY English Listening Practice for Beginners | 551 | 15 |
| 101 | ✅ | Listening | `K7ek9sYHV8U` | Learn English Naturally with Real-Life Comprehensible Input | 413 | 3 |
| 102 | ✅ | Listening | `jpq3TiejmU8` | Learn Real Life English in Daily Life with Comprehensible Input | 289 | 26 |
| 103 | ✅ | Listening | `GnjL3s7p3Yw` | Learn Real English Naturally \| Comprehensible Input Method | 234 | 4 |
| 104 | ✅ | Listening | `SRCmJfteNPw` | Learn English Naturally While Cooking \| Comprehensible Input | 479 | 26 |
| 105 | ✅ | Listening | `vBKBcenlI-s` | Beginner English Listening Practice (Comprehensible input) | 289 | 16 |
| 106 | ✅ | Listening | `q29Gn4gQfxE` | Intermediate English Listening Practice (Comprehensible Input) | 169 | 2 |
| 107 | ✅ | Listening | `bDoE4JI0DBg` | Learn English the EASY way (comprehensible input) | 310 | 10 |
| 108 | ✅ | Listening | `e-u86nHJAb0` | Intermediate English \| Car Vocabulary You'll Actually Use | 234 | 1 |
| 109 | ✅ | Listening | `FzjKocVsAqU` | 50 Action Verbs You NEED to Know in English \| Beginner English | 124 | — |
| 110 | ✅ | Listening | `ofPPsEXbEKM` | Beginner English \| Daily Words You'll Use at Home | 290 | — |
| 111 | ✅ | Listening | `0y4-1WIvDrI` | Intermediate English \| Live a Week in Canada & Learn English | 263 | 2 |
| 112 | ✅ | Listening | `1Ajrg8rfUB0` | Learn English Naturally with This Vlog \| Canada, Nature & Cooking | 248 | 1 |
| 113 | ✅ | Listening | `Zgm7z5k77gA` | Everyday Chores & Camping Prep \| Learn Real English in Action | 226 | — |
| 114 | ✅ | Listening | `yViqQ7LpaRc` | Daily Life in Canada \| Learn English Naturally | 180 | 1 |
| 115 | ✅ | Listening | `sFifU1Kfru0` | Learn Real English With Me in Mexico | 204 | 1 |
| 116 | ✅ | Listening | `zcwbmpmvYVk` | Learn Airport English on the Way to Mexico | 174 | 1 |
| 117 | ✅ | Listening | `pYmTRooZcl8` | A Tour of My House & Chore Day \| Comprehensible Input English | 207 | — |
| 118 | ✅ | Listening | `fEkavdQRdK8` | LEARN 15 English Idioms (and Sound Fluent) | 279 | 1 |
| 119 | ✅ | Listening | `n2JP3mc1j2s` | Come With Me on Vacation & Learn English Naturally | 159 | — |
| 120 | ✅ | Listening | `1YPte6apdvw` | The BEST way to learn ENGLISH Naturally at the GYM | 335 | 1 |
| 121 | ✅ | Listening | `KaU7T1wOHdc` | Learn Real-life English \|\| Daily life, Cooking, Nature | 172 | — |
| 122 | ✅ | Listening | `u3Bh78fKu0Q` | Learn English naturally while Cooking (Comprehensible Input) | 272 | — |
| 123 | ✅ | Listening | `rQ7euQSWKGM` | Speak Like a Native NOW \| 25 Phrasal Verbs in Action | 205 | 1 |
| 124 | ✅ | Listening | `FUyZeN2FKik` | Learn English at the Beach \| Real Phrases & Vocabulary | 106 | 1 |
| 125 | ✅ | Listening | `z7PH_S4x-_k` | Learn the 3000 Most Common English Words (Vlog 16) | 129 | — |
| 126 | ✅ | Listening | `rcESd52sp9g` | Learn English While Shopping (Super Easy!) | 133 | — |
| 127 | ✅ | Listening | `YCT3FcRnmSA` | Learn English in Nature w/ comprehensible input | 204 | 2 |
| 128 | ✅ | Listening | `m2uOnNe8K3g` | Learn English at Home (Cooking, Daily life) w/ Comprehensible Input | 198 | 1 |
| 129 | ✅ | Listening | `rQreJ6uvy8k` | LEARN ENGLISH Exploring the Middle of the EARTH | 243 | 1 |
| 130 | ✅ | Listening | `TgptXAAmKX8` | You'll NEVER Forget These English Words After This Vlog | 248 | — |
| 131 | ✅ | Listening | `GxJXBRwm7Is` | LEARN ENGLISH Naturally while Exploring Ecuador | 151 | — |
| 132 | ✅ | Listening | `bcuJw0fgNxo` | LEARN ENGLISH naturally while exploring the city | 212 | 3 |
| 133 | ✅ | Listening | `FpntqqyI-R0` | Learn English (EASY) with My Morning Routine | 102 | 2 |
| 134 | ✅ | Listening | `adyiqxAdGpY` | LEARN ENGLISH at the mall with this Vlog | 148 | — |
| 135 | ✅ | Listening | `Dkg-9bQm7k8` | Learn English (EASY) naturally with this VLOG | 108 | 1 |
| 136 | ✅ | Listening | `VespH2F_Jyc` | LEARN ENGLISH naturally with this VLOG #5 | 147 | — |
| 137 | ✅ | Listening | `bo47JoSxl1s` | The ONLY way to become fluent in ENGLISH | 70 | — |
| 138 | ✅ | Listening | `mrQ8Aet8Ids` | LEARN ENGLISH naturally with this VLOG (road trip and daily life) | 278 | 1 |
| 139 | ✅ | Vocabulary | `RlMR2BfljM0` | 50 Action Verbs You ACTUALLY Use Every Day | 110 | 1 |
| 140 | ✅ | Listening | `I03-zigVvHs` | LEARN ENGLISH naturally while travelling | 102 | — |
| 141 | ✅ | Listening | `eX_M_zjze8I` | LEARN ENGLISH naturally with this Vlog | 123 | 1 |
| 142 | ✅ | Vocabulary | `NLEsrMms6mw` | Learn English at Home: Everyday Vocabulary & Phrases | 79 | 1 |

> ✅ = berjaya discan. Video dengan **Isu = —** bermakna tiada isu dikesan oleh semakan automatik.

---

## 📋 Laporan Terperinci Per Video (yang mempunyai isu)

### 1. `gMc0jRygktg` — Ease Comes After Hardship \| Mufti Menk - Perth \| 2026

- **Kategori:** Special · **Jumlah baris:** 318 · **Seeder:** `SpecialVideo53Seeder.php` · **Baris `video_progress_special.md`:** #8
- **Isu:** 125 — 🔴 0 · 🟠 123 · 🔵 2
- 🔀 **Kemungkinan anjakan berterusan:** baris **155–259** (52 baris ditanda; BM sepadan dgn baris SELEPASNYA); baris **270–293** (11 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 140 | 15:06 | back with handsome prophets, his character, his conduct, the way he spoke, the way he addressed She says, you know what? | dengan keuntungan yang lumayan; akhlak baginda, keperibadian baginda, tutur kata dan budi bicaranya sungguh memikat hati. Khadijah berkata: | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 147 | 16:06 | I was dealing with the case And that's why I tell you, Allah, he most of us, our fathers will just say, you know what? | saya sendiri pernah mengendalikan kes tersebut. Sebab itulah saya beritahu anda, demi Allah, kebanyakan bapa kita akan berkata: 'Tahukah kamu, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 155 | 16:42 | I'm thinking, oh, how are you going to talk to this person? | saya terfikir, bagaimana hendak berbincang dengannya? Dia ada benarnya dalam satu sudut, tetapi maksud saya temuilah orang itu dahulu, anda pasti terkejut betapa mulianya keperibadian mereka! | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 26 patah, EN 12 patah; nisbah 2.2×, median video 0.9×). |
| 155 | 16:42 | I'm thinking, oh, how are you going to talk to this person? | saya terfikir, bagaimana hendak berbincang dengannya? Dia ada benarnya dalam satu sudut, tetapi maksud saya temuilah orang itu dahulu, anda pasti terkejut betapa mulianya keperibadian mereka! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#156): padanan they, but, nombor [1]; tidak sepadan dengan EN baris ini: they, but. |
| 161 | 17:20 | who fears Allah, not talking of culture, culture is one thing You fear Allah, at least meet the person and then say no, at | sambutlah mereka dengan penghormatan dan kemuliaan. Boleh jadi mereka lebih mulia daripada anda di sisi Allah. Suatu pengajaran indah untuk dipelajari, betul atau | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#162): padanan they; tidak sepadan dengan EN baris ini: they, neg, people. |
| 162 | 17:29 | least meet them with honor, dignity They could be better than you in the eyes of Allah, beautiful lesson to learn, right or | salah? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 23 patah; nisbah 0.0×, median video 0.9×). |
| 163 | 17:35 | wrong | Saya duduk di sini melihat wajah-wajah anda. Perth! Ini kali pertama saya ke Perth ini; saya pernah ke satu lagi bandar bernama Perth di muka bumi. Tahukah anda di mana | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#164): padanan I, you, nombor [1]; tidak sepadan dengan EN baris ini: I, you. |
| 164 | 17:37 | I'm sitting here watching the faces, Perth, my first time in this Perth, I've been to another Perth on earth You know where | letaknya? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 23 patah; nisbah 0.0×, median video 0.9×). |
| 165 | 17:44 | it is? | Australia! Saya mengambil gambar tempat ini, tertulis Perth Central Mosque (Masjid Pusat Perth). Saya amat menyukai masjid ini demi Allah; ia sungguh indah, suasananya | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 165 | 17:44 | it is? | Australia! Saya mengambil gambar tempat ini, tertulis Perth Central Mosque (Masjid Pusat Perth). Saya amat menyukai masjid ini demi Allah; ia sungguh indah, suasananya | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#166): padanan istilah Masjid; tidak sepadan dengan EN baris ini: tanda tanya. |
| 167 | 17:53 | is amazing, the place is amazing, the sound is beautiful, the people are lovely And everything, and I see here, it says the | saya berkata: 'Demi Allah, lihatlah limpahan cahaya di atas sana!' Saya yakin ada projek cahaya yang hebat di sini, masya-Allah, penuh limpahan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#168): padanan istilah Mashallah; tidak sepadan dengan EN baris ini: people. |
| 168 | 18:00 | light project, I say, Allah, he look at the light at the top I'm sure there's a big light project here, Mashallah, so much | nur dan keberkatan! Dan saya kongsikan sesuatu: saya menghantar foto ini kepada sahabat saya di Perth Australia dan memberitahunya: 'Jangan sangka | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#169): padanan neg; tidak sepadan dengan EN baris ini: neg, istilah Mashallah. |
| 170 | 18:13 | it's the only Perth that you guys know on earth I found another Perth | 'Perth yang lebih baik demi Allah!' Pernahkah anda ke Perth yang satu lagi? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#171): padanan nombor [1]; tidak sepadan dengan EN baris ini: I, tanda tanya. |
| 171 | 18:18 | A better Perth, Allah, have you been to the other one? | Sekurang-kurangnya ziarahilah dahulu sebelum menolak! Bagaimana | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 172 | 18:21 | At least meet him before you say no, how | dengan pandangan itu? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 9 patah; nisbah 0.3×, median video 0.9×). |
| 173 | 18:25 | was that point? | Sekurang-kurangnya temuilah dahulu sebelum menolak, bukan? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 7 patah, EN 3 patah; nisbah 2.3×, median video 0.9×). |
| 174 | 18:26 | At least meet him before you say no, right? | Pergilah ke sana dan lihatlah sendiri, masya-Allah, mungkin anda tak mahu pulang lagi! Allahu Akbar. Tidaklah, setiap Perth ada kelebihan dan kekurangannya, adakah | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 174 | 18:26 | At least meet him before you say no, right? | Pergilah ke sana dan lihatlah sendiri, masya-Allah, mungkin anda tak mahu pulang lagi! Allahu Akbar. Tidaklah, setiap Perth ada kelebihan dan kekurangannya, adakah | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 24 patah, EN 9 patah; nisbah 2.7×, median video 0.9×). |
| 174 | 18:26 | At least meet him before you say no, right? | Pergilah ke sana dan lihatlah sendiri, masya-Allah, mungkin anda tak mahu pulang lagi! Allahu Akbar. Tidaklah, setiap Perth ada kelebihan dan kekurangannya, adakah | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#175): padanan istilah Mashallah; tidak sepadan dengan EN baris ini: want, tanda tanya. |
| 175 | 18:28 | Go there, go and see it, Mashallah, you might never come back Allah Akbar, no, no, every Perth has its plus and minus, do | anda bersetuju? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 24 patah; nisbah 0.1×, median video 0.9×). |
| 176 | 18:36 | you agree? | Biar saya beritahu kelebihan Perth di sana, yang menjadi kekurangan di Perth ini. Hanya satu perkara mencabar yang saya temui di sini, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 176 | 18:36 | you agree? | Biar saya beritahu kelebihan Perth di sana, yang menjadi kekurangan di Perth ini. Hanya satu perkara mencabar yang saya temui di sini, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#177): padanan I, nombor [1]; tidak sepadan dengan EN baris ini: I, you, tanda tanya. |
| 177 | 18:37 | So let me tell you the positive of that Perth, and it is a negative of this Perth, there's only one negative here that I found | tahukah anda apakah ia? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 26 patah; nisbah 0.2×, median video 0.9×). |
| 178 | 18:44 | You know what it is? | Waktu solat anda merentasi musim yang berbeza amat ketara perubahannya! Menjadikan satu cabaran besar untuk menyesuaikan | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 178 | 18:44 | You know what it is? | Waktu solat anda merentasi musim yang berbeza amat ketara perubahannya! Menjadikan satu cabaran besar untuk menyesuaikan | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 5 patah; nisbah 3.2×, median video 0.9×). |
| 179 | 18:46 | The timings of your prayers in the different seasons is very, very different Making it very challenging to be able to navigate | waktu solat di Perth ini. Tetapi Perth di Australia berada di hemisfera selatan di mana terbit dan terbenam matahari tidak mempunyai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#180): padanan but, neg; tidak sepadan dengan EN baris ini: you, but, neg. |
| 181 | 19:02 | such a big disparity like this Throughout the year, the difference is not as big as here and the weather is far better Now | di manakah anda mahu tinggal? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 5 patah, EN 24 patah; nisbah 0.2×, median video 0.9×). |
| 181 | 19:02 | such a big disparity like this Throughout the year, the difference is not as big as here and the weather is far better Now | di manakah anda mahu tinggal? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#182): padanan you, want; tidak sepadan dengan EN baris ini: you, neg, want, tanda tanya. |
| 184 | 19:12 | Still here, right? | Kerana inilah zon selesa anda, tepat sekali! Ini zon selesa anda. Masya-Allah, saya amat menyukai tempat ini, jujur saya katakan, saya sukakan | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 184 | 19:12 | Still here, right? | Kerana inilah zon selesa anda, tepat sekali! Ini zon selesa anda. Masya-Allah, saya amat menyukai tempat ini, jujur saya katakan, saya sukakan | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 23 patah, EN 3 patah; nisbah 7.7×, median video 0.9×). |
| 184 | 19:12 | Still here, right? | Kerana inilah zon selesa anda, tepat sekali! Ini zon selesa anda. Masya-Allah, saya amat menyukai tempat ini, jujur saya katakan, saya sukakan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#185): padanan I, you, because, istilah Mashallah; tidak sepadan dengan EN baris ini: I, you, because, tanda tanya. |
| 185 | 19:13 | Because it's your comfort zone, that's right It's your comfort zone, Mashallah, I love this place, I won't lie to you, I love | suasananya, jemaahnya dan alunan suaranya. Dan masya-Allah, kita agak pemalu, tetapi jika saya tinggal bersama anda | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#186): padanan we, but; tidak sepadan dengan EN baris ini: we, but, because, neg. |
| 187 | 19:25 | for a while, the shyness would go away, Mashallah | Jadi pokok persoalan yang saya bawakan ialah: Khadijah mengambil inisiatif lalu menyampaikan hasrat meminang, dan teka apa yang berlaku? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#188): padanan I; tidak sepadan dengan EN baris ini: I, istilah Mashallah, tanda tanya. |
| 189 | 19:35 | The proposal was accepted, who was it? | Dialah Muhammad bin Abdullah yang bakal menjadi Nabi utusan Allah! Allah memilih Khadijah radhiyallahu 'anha sebagai | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 189 | 19:35 | The proposal was accepted, who was it? | Dialah Muhammad bin Abdullah yang bakal menjadi Nabi utusan Allah! Allah memilih Khadijah radhiyallahu 'anha sebagai | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 7 patah; nisbah 2.3×, median video 0.9×). |
| 189 | 19:35 | The proposal was accepted, who was it? | Dialah Muhammad bin Abdullah yang bakal menjadi Nabi utusan Allah! Allah memilih Khadijah radhiyallahu 'anha sebagai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#190): padanan istilah Muhammad; tidak sepadan dengan EN baris ini: tanda tanya. |
| 190 | 19:37 | It was Muhammad ibn Abdullah to be the prophet of Allah, Allah chose Khadija Raviyallahu anna Allah chose her to be a massive | pendukung dan penenang terhebat buat suaminya. Allah memilih wanita kaya raya yang tidak perlu bimbang tentang harta. Anda tahu apabila saya bermusafir, orang bertanya: 'Syeikh, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#191): padanan I, neg, people; tidak sepadan dengan EN baris ini: I, neg, people, istilah Muhammad. |
| 191 | 19:47 | support to her husband, Allah chose her wealthy woman, didn't need to worry You know when I travel along people say, Sheikh, | apakah pekerjaan syeikh untuk menyara hidup?' | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 22 patah; nisbah 0.3×, median video 0.9×). |
| 193 | 19:59 | They must have asked me that question a thousand times What do you do for a living? | Dan biasanya saya sebut apa sahaja yang terlintas di fikiran, kerana apa perlunya mereka tahu? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#194): padanan because; tidak sepadan dengan EN baris ini: you, because. |
| 194 | 20:03 | And usually I just say something, anything comes to my mind because what do they need to know? | Betul tak? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 18 patah; nisbah 0.1×, median video 0.9×). |
| 195 | 20:09 | Right? | Hari itu saya sedang membasuh kereta, lalu ditanya: 'Apa pekerjaan anda untuk hidup?' | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#196): padanan I, you; tidak sepadan dengan EN baris ini: I, you. |
| 197 | 20:12 | I said, I wash cars Meaning, what more do you want to know? | Ayuhlah, saya sedang basuh kereta, itu sebahagian aktiviti hidup saya. Bukannya saya cari makan dengan mencuci kereta, tetapi tiada kena-mengena | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 197 | 20:12 | I said, I wash cars Meaning, what more do you want to know? | Ayuhlah, saya sedang basuh kereta, itu sebahagian aktiviti hidup saya. Bukannya saya cari makan dengan mencuci kereta, tetapi tiada kena-mengena | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#198): padanan neg; tidak sepadan dengan EN baris ini: you, but, neg, want, tanda tanya. |
| 198 | 20:15 | Come on, I was washing a car, it's part of my living, I'm living Not that I'm earning through that, it's good nothing to do | dengan urusan anda mahupun saya. Namun orang ramai memang sentiasa ingin tahu: 'Apa kerja anda?' | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#199): padanan you, but, people; tidak sepadan dengan EN baris ini: you, but, neg, want, people, tanda tanya. |
| 199 | 20:21 | with you and I, but people are normally keen, what do you do for a living? | 'Orang ini pandu kereta Porsche!' Saudaraku, itu kereta sewa sahaja, jangan risau! Jangan ukur nilai hidup anda berasaskan | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 199 | 20:21 | with you and I, but people are normally keen, what do you do for a living? | 'Orang ini pandu kereta Porsche!' Saudaraku, itu kereta sewa sahaja, jangan risau! Jangan ukur nilai hidup anda berasaskan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#200): padanan neg; tidak sepadan dengan EN baris ini: I, but, neg, tanda tanya. |
| 200 | 20:24 | This guy is driving a Porsche, brother it's a rented car, don't worry Don't base your thoughts on your life, on somebody else's | harta kepunyaan orang lain yang belum tentu milik hakiki mereka. Saya selalu berpesan tentang media sosial: anda membandingkan hidup anda dengan individu yang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#201): padanan they, people; tidak sepadan dengan EN baris ini: they, people. |
| 201 | 20:32 | belongings, they may not be I always speak about social media and I say you are comparing your life to another person who | sebenarnya tidak wujud, kerana segalanya disunting dan diletakkan penapis (filter)! Mereka sebenarnya jauh lebih murung daripada anda, namun anda berkata 'aku mahu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#202): padanan because, want; tidak sepadan dengan EN baris ini: they, but, because, want, people. |
| 202 | 20:40 | doesn't exist because there is all photoshopped and filtered They are more depressed than you are and you're saying I want | hidup seperti ini'. Kemudian apabila anda mengalami depresi anda hairan mengapa, padahal anda yang berdoa ingin hidup seperti orang itu! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#203): padanan people; tidak sepadan dengan EN baris ini: I, they, because, neg, people. |
| 203 | 20:47 | to be like this Then when you get depressed you're wondering why, but you said Allah I want to be like this person You don't | Anda tidak tahu bahawa insan itu sedang tertekan dan hidup berpura-pura di sebalik penapis kamera; rupa asal mereka pun tidak sama seperti yang dipaparkan! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#204): padanan they; tidak sepadan dengan EN baris ini: I, you, they, but, want, people. |
| 204 | 20:53 | even know that person is depressed and they are living a filtered life, they don't even look like what they claim to look | Demi Allah, tahukah anda fungsi pengecaman wajah pada telefon pintar? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#205): padanan you; tidak sepadan dengan EN baris ini: you, they, neg, people, tanda tanya. |
| 205 | 21:00 | like So, Allah, you know you have facial recognition on the phone? | Kadangkala telefon itu sendiri tidak dapat mengecam wajah mereka! Semoga Allah melindungi kita semua. Maksud saya, marilah kita bersyukur dan berbahagia dengan diri kita, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 205 | 21:00 | like So, Allah, you know you have facial recognition on the phone? | Kadangkala telefon itu sendiri tidak dapat mengecam wajah mereka! Semoga Allah melindungi kita semua. Maksud saya, marilah kita bersyukur dan berbahagia dengan diri kita, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#206): padanan I, we, they, neg; tidak sepadan dengan EN baris ini: I, you, we, they, neg, tanda tanya. |
| 206 | 21:05 | The phone doesn't even recognize them sometimes, they Allah protect all of us All I mean is let's be happy with who we are, | berbahagia dengan apa yang kita miliki dan nikmati; Allah telah melimpahkan rahmat kepada anda. Semuanya rezeki. Khadijah radhiyallahu 'anha telah membiayai perjuangan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#207): padanan you; tidak sepadan dengan EN baris ini: I, you, they, neg. |
| 207 | 21:12 | let's be happy with what we have and what we hold, Allah has blessed you It's a blessing, so Khadija, Allah who was financing | Nabi sallallahu 'alaihi wasallam pada suatu fasa. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 24 patah; nisbah 0.3×, median video 0.9×). |
| 208 | 21:19 | the Prophet peace be upon him at one stage | Menurut riwayat, beliau telah pun bernikah dengan baginda selama 15 tahun sebelum fasa Kenabian. Itu tempoh yang sangat panjang! Jika seseorang | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 21 patah, EN 9 patah; nisbah 2.3×, median video 0.9×). |
| 208 | 21:19 | the Prophet peace be upon him at one stage | Menurut riwayat, beliau telah pun bernikah dengan baginda selama 15 tahun sebelum fasa Kenabian. Itu tempoh yang sangat panjang! Jika seseorang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#209): padanan nombor [15]; tidak sepadan dengan EN baris ini: nombor [1]≠[15]. |
| 209 | 21:23 | She was already married to him according to the narrations for 15 years before Prophethood That's a lifetime man, if someone | bertanya berapa lama usia perkahwinan anda dan dijawab 15 tahun, itu membuktikan ikatan yang kukuh dan kestabilan rumah tangga yang utuh, masya-Allah. Ada | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#210): padanan you, istilah Mashallah; tidak sepadan dengan EN baris ini: you. |
| 211 | 21:37 | got children and these are the children And so on Mashallah it's a sign of great stability, this man comes and says, oh people | aku memberi peringatan tentang azab sesudah mati jika kalian tidak kembali kepada Allah dan meninggalkan amalan buruk!' Pada masa itu apakah | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#212): padanan I, you, neg; tidak sepadan dengan EN baris ini: I, you, neg, people, istilah Mashallah. |
| 211 | 21:37 | got children and these are the children And so on Mashallah it's a sign of great stability, this man comes and says, oh people | aku memberi peringatan tentang azab sesudah mati jika kalian tidak kembali kepada Allah dan meninggalkan amalan buruk!' Pada masa itu apakah | 🔵 Rendah | Istilah 'Mashallah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 212 | 21:43 | I want to warn you of a punishment after you die If you don't turn to Allah and leave your bad ways and habits, what were | yang sedang mereka lakukan? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 26 patah; nisbah 0.2×, median video 0.9×). |
| 212 | 21:43 | I want to warn you of a punishment after you die If you don't turn to Allah and leave your bad ways and habits, what were | yang sedang mereka lakukan? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#213): padanan they; tidak sepadan dengan EN baris ini: I, you, they, neg, want, tanda tanya. |
| 213 | 21:51 | they doing? | Mereka melakukan segala kejahatan dan kerosakan yang tercatat dalam kitab! Segala keburukan dilakukan, dinamakan zaman Jahiliah, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 215 | 22:00 | the period of ignorance and darkness They were doing all nonsense and Allah says, come out of this, come out of it Allah says, | mengutuskan Rasul dan berfirman: | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 24 patah; nisbah 0.2×, median video 0.9×). |
| 216 | 22:08 | sin to messenger and Allah says, | Allah berfirman: | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 6 patah; nisbah 0.3×, median video 0.9×). |
| 218 | 22:18 | indeed | Allah telah mengurniakan nikmat agung kepada orang beriman dengan mengutus seorang Rasul dari kalangan mereka.' Apakah bentuk nikmat itu? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#219): padanan they; tidak sepadan dengan EN baris ini: they, people, tanda tanya. |
| 219 | 22:20 | Allah favoured the believers by sending to them a messenger From among them, what was the favor? | Seorang pembimbing yang datang mengajar anda cara hidup dan memandu jalan keselamatan! Kadangkala saya melawat sesetengah komuniti dan saya dapati | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 219 | 22:20 | Allah favoured the believers by sending to them a messenger From among them, what was the favor? | Seorang pembimbing yang datang mengajar anda cara hidup dan memandu jalan keselamatan! Kadangkala saya melawat sesetengah komuniti dan saya dapati | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#220): padanan I, you; tidak sepadan dengan EN baris ini: I, you, they, tanda tanya. |
| 222 | 22:44 | no morals, no values And they don't hold themselves on a level that you and I would consider beautiful, amazing, helpful and | yang kita sanjungi. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 22 patah; nisbah 0.1×, median video 0.9×). |
| 223 | 22:56 | so on | Maka kita bersyukur kepada Allah atas nikmat ini. Namun lihatlah junjungan Rasulullah, tatkala Allah memerintahkan baginda berdakwah kepada kaumnya, mereka terus menuduh | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#224): padanan we, they, but; tidak sepadan dengan EN baris ini: we, they, but. |
| 224 | 22:58 | So we thank Allah, Allah favoured us, but look at the messenger, the minute Allah tells him, talk to your people, they said | baginda seorang pendusta! Selama 40 tahun baginda terkenal jujur dan amanah, tiba-tiba pada usia 40 tahun digelar pendusta, dituduh mengejar wang, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#225): padanan nombor [40]; tidak sepadan dengan EN baris ini: you, we, they, but, people. |
| 226 | 23:15 | after wealth and he's after women and he's after whatever And he's after, he was the most handsome, he was the most handsome | Tetapi siapakah yang mampu melihat kebenaran itu? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 23 patah; nisbah 0.3×, median video 0.9×). |
| 226 | 23:15 | after wealth and he's after women and he's after whatever And he's after, he was the most handsome, he was the most handsome | Tetapi siapakah yang mampu melihat kebenaran itu? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#227): padanan but; tidak sepadan dengan EN baris ini: but, tanda tanya. |
| 227 | 23:24 | But who could see that? | Tahukah anda seperti yang saya katakan di Glasgow tempoh hari, adakah anda mendengar ceramah tersebut? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 15 patah, EN 5 patah; nisbah 3.0×, median video 0.9×). |
| 227 | 23:24 | But who could see that? | Tahukah anda seperti yang saya katakan di Glasgow tempoh hari, adakah anda mendengar ceramah tersebut? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#228): padanan I, you; tidak sepadan dengan EN baris ini: I, you, but. |
| 229 | 23:29 | Some of you might have heard the talk, the topic of the talk is are the men of Glasgow, the most handsome, that's the topic | Jadi saya ke Glasgow dan melihat para lelakinya yang kacak, masya-Allah, rupa paras yang elok. Penuh keceriaan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#230): padanan I, istilah Mashallah; tidak sepadan dengan EN baris ini: I, you. |
| 230 | 23:35 | of the talk So I went into Glasgow and see all these handsome men, Mashallah, guys good looking, Mashallah, I am the love | Maka saya katakan lelaki Glasgow agak tampan, tetapi lelaki di Perth ini pun tidak kurang hebatnya, alhamdulillah! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#231): padanan neg; tidak sepadan dengan EN baris ini: but, neg, istilah Mashallah. |
| 231 | 23:42 | So I said you know what, the men of Glasgow are quite good looking, by the way Perth not too bad, Hamdulillah | Dan apakah sebenarnya erti ketampanan dan kecantikan? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 22 patah; nisbah 0.3×, median video 0.9×). |
| 232 | 23:50 | And what is handsomeness and beauty? | 'Kecantikan terletak pada pandangan mata yang memandang.' Rezeki seorang mungkin racun buat yang lain, ayuh katakanlah: 'Racun!' Dari manakah asal saudara? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 23 patah, EN 6 patah; nisbah 3.8×, median video 0.9×). |
| 233 | 23:54 | Beauty lies in the eyes of, they beholder One man's meat is another man's, come on say it Poison, where are you from brother? | 'Gambia!' Saya dari Zimbabwe, tidaklah terlalu jauh, sebab itulah kita faham peribahasa racun itu! Mereka di sini mungkin belum tahu, atau | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 233 | 23:54 | Beauty lies in the eyes of, they beholder One man's meat is another man's, come on say it Poison, where are you from brother? | 'Gambia!' Saya dari Zimbabwe, tidaklah terlalu jauh, sebab itulah kita faham peribahasa racun itu! Mereka di sini mungkin belum tahu, atau | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#234): padanan we, neg; tidak sepadan dengan EN baris ini: you, we, they, because, neg, tanda tanya. |
| 234 | 24:06 | Gambia, I come from Zimbabwe, not too far, that's why we know that it's poison These people don't know, or maybe they were | mereka terlalu pemalu dan tidak mahu meracuni kita! Namun apa pun, ia benar: apa yang elok pada pandangan anda, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#235): padanan you, but, want; tidak sepadan dengan EN baris ini: I, you, but, want, people. |
| 235 | 24:12 | too shy, they didn't want to poison us But nonetheless, it's true, what's good for you? | orang lain mungkin menggemari perkara yang berbeza. Jika anda singgah di kafe HD berdekatan sini baru-baru ini, adakah bila memesan menu, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 236 | 24:18 | Someone else might like something else, if you entered into HD lately, round the corner from here, when you order, do you | anda semua memesan hidangan yang serupa? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 22 patah; nisbah 0.3×, median video 0.9×). |
| 238 | 24:25 | No? | Seseorang memesan hidangan ini, seorang lagi memesan itu. Saya boleh bacakan menu itu kerana sebentar tadi saya membacanya, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 238 | 24:25 | No? | Seseorang memesan hidangan ini, seorang lagi memesan itu. Saya boleh bacakan menu itu kerana sebentar tadi saya membacanya, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#239): padanan I, because; tidak sepadan dengan EN baris ini: I, because, neg, tanda tanya. |
| 239 | 24:26 | One order is this, one order is that, the other one orders, I can read out the menu for you because a few moments ago I read | maklumlah sebagai penghafal al-Quran, ingatan kita masih tajam untuk mengingati beberapa menu dan harga-harganya sekali, masya-Allah! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#240): padanan we, istilah Quran; tidak sepadan dengan EN baris ini: I, you, we, because. |
| 241 | 24:36 | as well, Mashallah But nonetheless, everyone orders different because that's how Allah made you So Subhanallah, here up in | tatkala Nabi utusan Allah tampil memberi peringatan dan mengajak mereka menyembah Allah Yang Maha Esa, | 🔵 Rendah | Istilah 'Mashallah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 244 | 25:04 | give you a few examples Try not to dress this way or try not to do this or that, what do they say? | 'Jangan hakimi aku, Allah tahu isi hatiku!' Wahai saudaraku, janganlah cepat berkata begitu. Saya bukan menghukum anda, saya menasihati anda! Ada jurang perbezaan besar | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 244 | 25:04 | give you a few examples Try not to dress this way or try not to do this or that, what do they say? | 'Jangan hakimi aku, Allah tahu isi hatiku!' Wahai saudaraku, janganlah cepat berkata begitu. Saya bukan menghukum anda, saya menasihati anda! Ada jurang perbezaan besar | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#245): padanan I; tidak sepadan dengan EN baris ini: I, they, tanda tanya. |
| 245 | 25:13 | Don't judge me, Allah knows my heart O brother, don't say don't judge me, I'm not judging you, I'm advising you, big difference | antara menghakimi dengan menasihati. Menghakimi bermaksud saya datang ke masjid dan mengumumkan: 'Tuan-tuan, saudara Muhammad ini...' Saya teringat sebuah komuniti, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#246): padanan istilah Muhammad, istilah Masjid; tidak sepadan dengan EN baris ini: you, neg. |
| 246 | 25:21 | Between judging means I'll come to the mosque and make an announcement, guys, brother Muhammad, I remember there's a community | saya tidak mahu sebut lokasinya kerana ceramah ini akan didengar kelak. Ada sebuah komuniti di Afrika di mana | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#247): padanan because, neg, want; tidak sepadan dengan EN baris ini: because, neg, want, istilah Muhammad, istilah Masjid. |
| 249 | 25:42 | know the brother there, he drinks every weekend, brother, stand up and tell us How is it to drink alcohol when you go to the | dan pub? Apa perasaan kamu?' | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 25 patah; nisbah 0.2×, median video 0.9×). |
| 250 | 25:50 | club and pub, how do you feel? | Lelaki itu tergamam dan kelu seraya berkata: 'Ya Allah, apa yang sedang menimpa aku ini?!' | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 7 patah; nisbah 2.3×, median video 0.9×). |
| 251 | 25:51 | And the guy is just saying, oh no, man, shucks, what just happened? | Itulah yang dinamakan menghukum dan mengaibkan seseorang secara terang-terangan! Tetapi demi Allah perkara itu benar-benar berlaku dalam masyarakat dan kami terpaksa campur tangan | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 251 | 25:51 | And the guy is just saying, oh no, man, shucks, what just happened? | Itulah yang dinamakan menghukum dan mengaibkan seseorang secara terang-terangan! Tetapi demi Allah perkara itu benar-benar berlaku dalam masyarakat dan kami terpaksa campur tangan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#252): padanan we, but; tidak sepadan dengan EN baris ini: we, but, neg, tanda tanya. |
| 252 | 25:55 | That's now judging someone, that's called belittling someone But I swear it has happened in the community and we've got involved | pada masa dahulu. Imam itu ditegur: 'Ketahuilah, para jemaah tidak lagi mahu hadir ke masjid ini kerana | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#253): padanan because, neg, istilah Masjid; tidak sepadan dengan EN baris ini: I, we, but, because, neg, want. |
| 255 | 26:13 | guys are not married Tell us how you felt while you were walking, could you feel the heat of Jahannam, etc. | Bertenanglah, bersabarlah! Itu bukan cara dakwah; itu tindakan menghukum, mengaibkan dan menjauhkan orang daripada agama! | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#256): padanan people; tidak sepadan dengan EN baris ini: you, we, people. |
| 258 | 26:31 | know what, just think of one, I might be wrong, I might be worse than you in a few things But perhaps I can give you one good | kata nasihat buat kebaikan bersama.' Itu tidak salah sama sekali! Namun yang rugi adalah mereka yang terus membentak: 'Jangan hakimi aku!' Jangan begitu, muhasabahlah | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#259): padanan they, neg; tidak sepadan dengan EN baris ini: you, they, neg. |
| 259 | 26:37 | word of advice and then you give it to them There's nothing wrong, but the losers are those who say don't judge me No, think | diri sendiri dan jangan bertindak melulu. Kerana kaum kafir Quraisy dahulu bertindak sedemikian rupa apabila Rasulullah sallallahu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#260): padanan because; tidak sepadan dengan EN baris ini: I, you, they, but, because. |
| 262 | 26:58 | guy is a liar, he's a magician, he's after this and no It was a proper message, those who accepted it up to today, we hear | nama-nama mulia mereka seraya melafazkan: Radhiyallahu 'anhum! Begitu tinggi darjat mereka diangkat. Sahabat-sahabat rapat baginda sallallahu 'alaihi wasallam, siapakah | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#261): padanan they; tidak sepadan dengan EN baris ini: we, they, neg. |
| 263 | 27:05 | their names and we say, Rati Allahu anna That's how high they became, the friends of the Prophet Salallahu alaikum, who were | mereka? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 22 patah; nisbah 0.0×, median video 0.9×). |
| 265 | 27:13 | Can I tell you who they were? | Abu Bakar radhiyallahu 'anhu, Ali, Uthman; mereka inilah sahabat karib Nabi sallallahu 'alaihi wasallam sebelum fasa Kenabian lagi. Sebaik | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 265 | 27:13 | Can I tell you who they were? | Abu Bakar radhiyallahu 'anhu, Ali, Uthman; mereka inilah sahabat karib Nabi sallallahu 'alaihi wasallam sebelum fasa Kenabian lagi. Sebaik | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 7 patah; nisbah 2.7×, median video 0.9×). |
| 270 | 27:43 | That's who they were Allah gave them good news of paradise | Masya-Allah, tabarakallah! Selepas itu, apakah yang berlaku? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#271): padanan istilah Mashallah; tidak sepadan dengan EN baris ini: they, tanda tanya. |
| 271 | 27:49 | MashaAllah, TabarakAllah So, after that what happened? | Ujian yang perit melanda; mereka memerangi baginda dan memulaukan Bani Hasyim di Syi'ib Abi Talib. Mereka mengenakan sekatan ekonomi dan memboikot | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 271 | 27:49 | MashaAllah, TabarakAllah So, after that what happened? | Ujian yang perit melanda; mereka memerangi baginda dan memulaukan Bani Hasyim di Syi'ib Abi Talib. Mereka mengenakan sekatan ekonomi dan memboikot | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 21 patah, EN 7 patah; nisbah 3.0×, median video 0.9×). |
| 271 | 27:49 | MashaAllah, TabarakAllah So, after that what happened? | Ujian yang perit melanda; mereka memerangi baginda dan memulaukan Bani Hasyim di Syi'ib Abi Talib. Mereka mengenakan sekatan ekonomi dan memboikot | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#270): padanan they; tidak sepadan dengan EN baris ini: they, istilah Mashallah, tanda tanya. |
| 274 | 28:16 | on them, help them and support them Because it, the Qafar of Koresh used to harm them In their families, there might be people | yang meminggirkan, mengusir dan menyusahkan hidup mereka. Dan di sini anda sebagai Muslim sejak lahir, janganlah pula bersikap dingin dan acuh tak acuh | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#275): padanan you, neg; tidak sepadan dengan EN baris ini: you, because, neg, people. |
| 277 | 28:39 | towards those who are reverts in particular is a teaching of Islam One uncle comes to me and says, you know my daughter has | lamaran daripada seorang pemuda yang solat bersama saya lima waktu di masjid, tetapi dia seorang mualaf.' Saya bertanya: 'Mengapa pak cik kata TETAPI | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#278): padanan but, nombor [5]; tidak sepadan dengan EN baris ini: you, but, nombor [1]≠[5]. |
| 278 | 28:46 | a proposal from a guy who prays with me five times a day in the must -cheat But he's a revered I said, why do you say but | dia seorang mualaf?' | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 28 patah; nisbah 0.1×, median video 0.9×). |
| 280 | 28:53 | What's the butthole about? | Saya kata: 'Pak cik sendiri beritahu dia solat lima waktu berjemaah, terimalah lamarannya!' Dia berdalih: 'Dia mualaf, saya sukar terima | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 280 | 28:53 | What's the butthole about? | Saya kata: 'Pak cik sendiri beritahu dia solat lima waktu berjemaah, terimalah lamarannya!' Dia berdalih: 'Dia mualaf, saya sukar terima | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 21 patah, EN 4 patah; nisbah 5.2×, median video 0.9×). |
| 280 | 28:53 | What's the butthole about? | Saya kata: 'Pak cik sendiri beritahu dia solat lima waktu berjemaah, terimalah lamarannya!' Dia berdalih: 'Dia mualaf, saya sukar terima | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#281): padanan I, nombor [5]; tidak sepadan dengan EN baris ini: I, tanda tanya. |
| 283 | 29:09 | these asher, all of the sahab are reverts Do you know that? | 'Mereka semua melafazkan kalimah syahadah dan memeluk Islam. Mereka bukan dilahirkan Muslim sebelum itu!' | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 283 | 29:09 | these asher, all of the sahab are reverts Do you know that? | 'Mereka semua melafazkan kalimah syahadah dan memeluk Islam. Mereka bukan dilahirkan Muslim sebelum itu!' | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#284): padanan neg; tidak sepadan dengan EN baris ini: you, neg, tanda tanya. |
| 284 | 29:11 | They all uttered the Shahada, came into Islam They were not Muslims before | Pak cik itu terdiam kaku kerana kata-kata saya itu benar-benar menusuk sanubarinya sejurus kemudian. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#285): padanan I, because; tidak sepadan dengan EN baris ini: I, they, because, neg. |
| 287 | 29:30 | know what best thing ever, this guy is amazing | Syukur kepada Allah, beliau memberi peluang kerana Allah SWT, dan pemuda itu terbukti seorang saudara seagama yang amat berbudi pekerti. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 20 patah, EN 9 patah; nisbah 2.2×, median video 0.9×). |
| 288 | 29:34 | Thank you all, gave him a chance for the sake of Allah And he's amazing, he's a beautiful brother | Sekarang mari saya kembali kepada mukadimah saya tadi kerana masa kian mencemburui kita. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#289): padanan I, because; tidak sepadan dengan EN baris ini: I, you, we, because. |
| 290 | 29:46 | When the challenges came, there was a year where the biggest number of disasters happened Or should I say the saddest point | dalam lembaran sirah Nabi sallallahu 'alaihi wasallam; bukan kesedihan yang mempersoalkan takdir Allah, tetapi kesedihan fitrah insani. Apabila musibah melanda dan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#291): padanan but, neg; tidak sepadan dengan EN baris ini: I, but, neg. |
| 291 | 29:57 | in the life of the Prophet of As -Sallam, not a sadness of questioning Allah but a human sadness When something happens and | air mata mengalir, saya bukan menangis kerana mempertikaikan ketentuan Allah: 'Mengapa aku?' | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#292): padanan I, because; tidak sepadan dengan EN baris ini: I, but, because, tanda tanya. |
| 292 | 30:05 | I cry, I'm not crying because I don't like Allah or I want to question Allah, why me? | Tidak, saya menangis kerana saya seorang manusia biasa; saya merindui insan tersayang yang telah pergi atau sedih atas kehilangan yang menimpa. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 292 | 30:05 | I cry, I'm not crying because I don't like Allah or I want to question Allah, why me? | Tidak, saya menangis kerana saya seorang manusia biasa; saya merindui insan tersayang yang telah pergi atau sedih atas kehilangan yang menimpa. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#293): padanan people; tidak sepadan dengan EN baris ini: want, people, tanda tanya. |
| 293 | 30:10 | No I'm crying because I'm a human, I'm going to miss the person who passed away or perhaps something happened It's a loss, | Saya berduka, dan menangis itu fitrah insan. Selagi tangisan itu membawa jiwa anda semakin dekat kepada Allah, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#294): padanan you; tidak sepadan dengan EN baris ini: I, you, because, neg, people. |
| 297 | 30:37 | way What happened? | dengan cara yang amat buruk. Dan apakah yang berlaku selepas itu? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 3 patah; nisbah 3.7×, median video 0.9×). |

### 2. `vVFL3k361A0` — Learn English Naturally with Me! \| Comprehensible Input

- **Kategori:** Comprehensible Input · **Jumlah baris:** 752 · **Seeder:** `YoutubeVideoSeeder.php › blok #15`
- **Isu:** 61 — 🔴 0 · 🟠 61 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **507–528** (6 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 216 | 10:09 | These are both mittens and gloves. | Ini berfungsi sebagai sarung tangan tanpa jari (mittens) dan sarung tangan biasa (gloves). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 13 patah, EN 6 patah; nisbah 2.2×, median video 0.9×). |
| 330 | 15:38 | just very small. | cuma dalam saiz yang jauh lebih kecil. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 7 patah, EN 3 patah; nisbah 2.3×, median video 0.9×). |
| 472 | 22:01 | >> See the cross up there? | >> Oh ya, di sebelah sana. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 475 | 22:04 | Like with all the pointy stuff? | >> Ya, saya nampak. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 475 | 22:04 | Like with all the pointy stuff? | >> Ya, saya nampak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#476): padanan I; tidak sepadan dengan EN baris ini: I, tanda tanya. |
| 477 | 22:06 | >> That whole glass building is a church. | >> gereja kaca. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 7 patah; nisbah 0.3×, median video 0.9×). |
| 480 | 22:09 | But, yeah, this right in front of us is Seoul Olympic Park. | Baiklah kawan-kawan, seperti yang anda lihat, ada penghadang dinding yang menghalang kita daripada masuk terus ke Taman Olimpik. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#481): padanan you; tidak sepadan dengan EN baris ini: you, but. |
| 481 | 22:12 | Okay, guys, so as you can see, there is this wall blocking us from going through to the Olympic Park. | Struktur ini berada tepat di hadapan kita, tetapi saya rasa mereka akan memasang laluan air di tepi, jadi kawasan tepat | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#482): padanan I, they, but; tidak sepadan dengan EN baris ini: I, you, they, but. |
| 482 | 22:19 | So, this is right in front of us, this thing, but I guess they're going to be putting water on the side, so the area right | di belakang dinding ini sedang dalam pembinaan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 26 patah; nisbah 0.3×, median video 0.9×). |
| 485 | 22:29 | But, yeah, right now we're right here. | Saya rasa hanya kawasan ini yang terlibat dengan pembinaan, jadi kita tidak boleh lalu di situ tetapi kita akan pusing mengikut jalan lain. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 23 patah, EN 7 patah; nisbah 3.3×, median video 0.9×). |
| 486 | 22:31 | I think just this area is under construction, so we can't go there, but we'll go around it now. | >> Apa maksud papan tanda ini? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 5 patah, EN 19 patah; nisbah 0.3×, median video 0.9×). |
| 487 | 22:36 | >> What does this sign say? | Sekarang Leon mengeluarkan telefonnya dan menggunakan Google Translate untuk mengambil gambar papan tanda ini dan menterjemahkannya. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 487 | 22:36 | >> What does this sign say? | Sekarang Leon mengeluarkan telefonnya dan menggunakan Google Translate untuk mengambil gambar papan tanda ini dan menterjemahkannya. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 5 patah; nisbah 3.2×, median video 0.9×). |
| 488 | 22:37 | So, now Leon's taking out his phone and using Google Translate to take a picture of this sign and translate it. | Stesen ke arah sana. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 21 patah; nisbah 0.2×, median video 0.9×). |
| 490 | 22:44 | Oh, the station. | >> Ya, ia tertulis, 'Kami memohon maaf atas kesulitan. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 0.9×). |
| 495 | 22:56 | The entrance was really nice. | Malangnya kita tidak dapat lalu di pintu masuk utama tadi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#496): padanan we, neg; tidak sepadan dengan EN baris ini: we, neg. |
| 503 | 23:12 | >> Persimmons? | >> Ya betul. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 507 | 23:18 | >> Yeah, I think this is an art piece. | >> Oh, jadi mereka ada pelbagai jenis karya seni di serata tempat. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#508): padanan they; tidak sepadan dengan EN baris ini: I, they. |
| 508 | 23:19 | >> Oh, so they have like different type of art pieces everywhere. | Menarik sekali. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 11 patah; nisbah 0.2×, median video 0.9×). |
| 509 | 23:22 | Hmm, interesting. | Taman ini sangat luas dan saya sebenarnya belum pernah datang ke sini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#510): padanan I, neg; tidak sepadan dengan EN baris ini: I, neg. |
| 511 | 23:28 | But you can see there's a cafe inside this park and there's probably more than one if I'm being honest. | Arca ini merupakan replika buah pisang kaki. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 20 patah; nisbah 0.3×, median video 0.9×). |
| 513 | 23:37 | That's what this is called. | Anda boleh lihat terdapat sebiji buah pisang kaki di atas huruf S ini. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 13 patah, EN 5 patah; nisbah 2.6×, median video 0.9×). |
| 514 | 23:39 | And you can see there's a persimmon on top of this S. | Fakta menarik, saya sebenarnya belum pernah makan buah pisang kaki seumur hidup saya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#515): padanan I, neg; tidak sepadan dengan EN baris ini: I, you, neg. |
| 516 | 23:48 | I've never had one. | Jadi saya tidak tahu rasanya bagaimana, sama ada ia rangup, lembut, manis, atau masam. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 4 patah; nisbah 3.5×, median video 0.9×). |
| 517 | 23:49 | So I don't even know what it tastes like and I don't know if it's crunchy or if it's soft or if it's sweet, if it's sour. | Saya tidak pasti. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 27 patah; nisbah 0.1×, median video 0.9×). |
| 518 | 23:57 | I don't know. | Saya menganggap rasanya manis berdasarkan apa yang saya lihat dalam rancangan memasak. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 3 patah; nisbah 4.0×, median video 0.9×). |
| 520 | 24:01 | So this right here is the sculpture park. | Taman arca. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 8 patah; nisbah 0.2×, median video 0.9×). |
| 521 | 24:04 | The sculpture park. | Kita akan berjalan melintasi arca-arca ini dan terdapat banyak arca di sepanjang taman ini. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 15 patah, EN 3 patah; nisbah 5.0×, median video 0.9×). |
| 522 | 24:05 | So you can see we'll walk past these ones but there are sculptures all along this park here. | Yang ini saya kurang faham apa maksudnya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#523): padanan I; tidak sepadan dengan EN baris ini: I, you, we, but. |
| 524 | 24:12 | Oh, maybe it's like like a lock like it comes down and locks on. | >> Macam zip? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 14 patah; nisbah 0.1×, median video 0.9×). |
| 525 | 24:16 | >> A zipper? | >> Ya mungkin. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 526 | 24:17 | >> Yep. | >> Saya tak nampak macam zip pun, tapi terpulanglah pada pandangan awak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#527): padanan you, but, neg; tidak sepadan dengan EN baris ini: you, but, neg. |
| 528 | 24:19 | There's another sculpture there. | Dua orang tanpa mata dan kepala. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#529): padanan people, nombor [2]; tidak sepadan dengan EN baris ini: neg, people. |
| 529 | 24:21 | Two people with their eyes and head | hilang. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 7 patah; nisbah 0.1×, median video 0.9×). |
| 534 | 24:39 | >> They're like belly dancers. | Walaupun jika seseorang berdiri menjengket dengan hujung jari kaki. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 4 patah; nisbah 2.2×, median video 0.9×). |
| 537 | 24:46 | Me personally, like I'm not a huge fan of interpretive art or like uh how would What's the proper way to describe art that | >> Seni moden. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 24 patah; nisbah 0.1×, median video 0.9×). |
| 538 | 24:54 | isn't like a specific like thing? | >> Ya, seni moden. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 540 | 24:57 | >> Yeah, I guess like modern art. | Saya lebih menyukai seni klasik, seperti seni era Renaissance dengan lukisan manusia yang indah di mana | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 6 patah; nisbah 2.7×, median video 0.9×). |
| 541 | 24:58 | I'm not really a huge fan of modern art since like it's up to your interpretation of what you see. | anda tahu dengan jelas apa yang digambarkan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 20 patah; nisbah 0.3×, median video 0.9×). |
| 542 | 25:03 | I prefer uh like older art, like Renaissance art where it's like beautiful paintings of people and like different things where | Bagi saya karya seperti itu sangat indah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 21 patah; nisbah 0.3×, median video 0.9×). |
| 543 | 25:11 | you clearly know what it is. | Arca ini ada keindahannya yang tersendiri, cuma ia bukan kegemaran saya (not my cup of tea). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 6 patah; nisbah 2.7×, median video 0.9×). |
| 543 | 25:11 | you clearly know what it is. | Arca ini ada keindahannya yang tersendiri, cuma ia bukan kegemaran saya (not my cup of tea). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#544): padanan I; tidak sepadan dengan EN baris ini: I, you, neg. |
| 545 | 25:15 | This is beautiful in its own way, but it's just not my cup of tea. | Bukan minat saya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 15 patah; nisbah 0.2×, median video 0.9×). |
| 547 | 25:21 | It's not my thing. | Kita akan pergi melihat papan peta ini, tetapi saya perasan ada sarang burung di atas pokok. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 4 patah; nisbah 4.0×, median video 0.9×). |
| 549 | 25:26 | Okay, we're going to go check out this map, but I noticed there's a bird nest in the tree. | Ini adalah peta penuh Taman Olimpik. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 19 patah; nisbah 0.3×, median video 0.9×). |
| 550 | 25:31 | That's one thing about uh when all the leaves fall, you can see all the birds nests in the trees. | Di sinilah tempat kita bermula tadi. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 20 patah; nisbah 0.3×, median video 0.9×). |
| 555 | 25:48 | Unfortunately, we could not. | Saya percaya hanya kawasan pintu masuk itu sahaja yang ditutup dengan bendera dan penghadang. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 4 patah; nisbah 3.5×, median video 0.9×). |
| 563 | 26:14 | So, as you guys know, the Olympics were held here in Seoul in the Seoul Olympic Park in 1988, the Summer Olympics here, 1988. | Inilah salah satu arena yang digunakan semasa temasya Olimpik dahulu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#564): padanan nombor [1]; tidak sepadan dengan EN baris ini: you, nombor [1988]≠[1]. |
| 564 | 26:23 | And this is one of the arenas. | Saya tidak pasti acara sukan apa yang berlangsung di sini, tetapi ia berbentuk arena bulat, dan kita akan melihat banyak lagi arena lain sebentar lagi. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 25 patah, EN 7 patah; nisbah 3.6×, median video 0.9×). |
| 565 | 26:25 | This is one of the arenas that were used during the Olympics. | Sangat menarik. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 12 patah; nisbah 0.2×, median video 0.9×). |
| 572 | 26:49 | Here, you can see two more arenas. | KSPO Dome. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 7 patah; nisbah 0.3×, median video 0.9×). |
| 574 | 26:54 | The KSPO Dome. | Berjalan di sini sambil membayangkan betapa ramainya orang yang memenuhi kawasan ini pada tahun 1988 | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 15 patah, EN 3 patah; nisbah 5.0×, median video 0.9×). |
| 575 | 26:56 | And this arena is a little bit smaller. | sungguh mengujakan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 8 patah; nisbah 0.2×, median video 0.9×). |
| 578 | 27:06 | I think it would be a really nice place to come and see the Olympics, especially during the summer, the summer Olympics. | Dan bangunan ini dahulunya sebuah gimnasium. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 22 patah; nisbah 0.3×, median video 0.9×). |
| 587 | 27:41 | That's what this arena right here is mainly used for. | Sangat menarik sejarahnya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 10 patah; nisbah 0.3×, median video 0.9×). |
| 589 | 27:46 | That is quite interesting. | Sekarang kawan-kawan, saya akan paparkan gambar 10 sukan Olimpik musim panas terbesar satu demi satu di skrin. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 18 patah, EN 4 patah; nisbah 4.5×, median video 0.9×). |
| 592 | 27:56 | Obviously, just the summer ones. | Ini untuk melatih bahasa Inggeris anda bagi melihat sama ada anda tahu nama sukan-sukan ini dalam bahasa Inggeris. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 5 patah; nisbah 3.8×, median video 0.9×). |
| 593 | 27:57 | And I want you guys to guess the name of the sport. | Yang pertama. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 12 patah; nisbah 0.2×, median video 0.9×). |
| 594 | 28:01 | So, it's to practice your English to see if you know what these sports are called, okay? | Ini adalah olahraga (track and field). | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 594 | 28:01 | So, it's to practice your English to see if you know what these sports are called, okay? | Ini adalah olahraga (track and field). | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 17 patah; nisbah 0.4×, median video 0.9×). |
| 600 | 28:24 | So, that's what track and field is. | Saya tidak pasti di luar Amerika Utara, tetapi setiap sekolah menengah di Kanada dan Amerika Syarikat mempunyai pasukan olahraga. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 7 patah; nisbah 2.7×, median video 0.9×). |

### 3. `u3883nez48w` — LEARN ENGLISH Practice Thinking in English While Shopping

- **Kategori:** Daily Life · **Jumlah baris:** 470 · **Seeder:** `YoutubeVideoSeeder.php › blok #44`
- **Isu:** 27 — 🔴 0 · 🟠 27 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **252–282** (10 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 251 | 09:16 | >> Oh, \\"I'm not a plastic bag. | \\"Saya bukan beg plastik. Saya 100% boleh dikomposkan.\\" Ini boleh terurai secara biologi (biodegradable), jadi kalau dibiarkan, lama-kelamaan ia akan hancur | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 22 patah, EN 6 patah; nisbah 3.7×, median video 1.0×). |
| 252 | 09:18 | I'm 100% compostable.\\" This is biodegradable, so you can leave this and eventually it'll just, you know, degrade compared | berbanding plastik biasa yang langsung tidak terurai. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 7 patah, EN 19 patah; nisbah 0.4×, median video 1.0×). |
| 252 | 09:18 | I'm 100% compostable.\\" This is biodegradable, so you can leave this and eventually it'll just, you know, degrade compared | berbanding plastik biasa yang langsung tidak terurai. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#253): padanan neg; tidak sepadan dengan EN baris ini: I, you, neg. |
| 253 | 09:26 | to plastic which like never decomposes. | Jadi, kalau awak biarkan sahaja beg ini, ia akan terurai akhirnya, tetapi plastik biasa tidak akan terurai. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 17 patah, EN 6 patah; nisbah 2.8×, median video 1.0×). |
| 253 | 09:26 | to plastic which like never decomposes. | Jadi, kalau awak biarkan sahaja beg ini, ia akan terurai akhirnya, tetapi plastik biasa tidak akan terurai. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#254): padanan you, but; tidak sepadan dengan EN baris ini: you, but. |
| 254 | 09:28 | So, if you just leave this, it'll decompose eventually, but regular plastic wouldn't decompose. | Ia akan kekal sebagai plastik selama mungkin 1,000 tahun. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#255): padanan nombor [1000]; tidak sepadan dengan EN baris ini: you, but, neg. |
| 255 | 09:34 | It would stay as plastic for, I don't know, 1,000 years. | Wah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 12 patah; nisbah 0.1×, median video 1.0×). |
| 257 | 09:38 | >> However long plastic lasts. | Sebab itulah ia terasa sangat berbeza bila dipegang, saya macam hairan rasa beg ini lain macam. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 4 patah; nisbah 4.0×, median video 1.0×). |
| 258 | 09:39 | That's why it feels so different cuz I I was like this feels really different. | Ia tidak rasa seperti plastik. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 5 patah, EN 15 patah; nisbah 0.3×, median video 1.0×). |
| 258 | 09:39 | That's why it feels so different cuz I I was like this feels really different. | Ia tidak rasa seperti plastik. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#259): padanan neg; tidak sepadan dengan EN baris ini: I, neg. |
| 259 | 09:42 | It doesn't feel like plastic. | Ya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 5 patah; nisbah 0.2×, median video 1.0×). |
| 261 | 09:44 | >> And I guess that's why. | Saya rasa mereka lebih peka terhadap alam sekitar di Malaysia, sebab straw minuman pun mereka masih guna straw kertas | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 5 patah; nisbah 3.8×, median video 1.0×). |
| 262 | 09:45 | >> Well, I think they're more environmentally conscious in Malaysia cuz even the straws and stuff, they're still on the paper | di mana-mana sahaja awak pergi. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 20 patah; nisbah 0.3×, median video 1.0×). |
| 262 | 09:45 | >> Well, I think they're more environmentally conscious in Malaysia cuz even the straws and stuff, they're still on the paper | di mana-mana sahaja awak pergi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#263): padanan you; tidak sepadan dengan EN baris ini: I, you, they. |
| 264 | 09:53 | And now the fully compostable bags. | Ya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 6 patah; nisbah 0.2×, median video 1.0×). |
| 267 | 09:57 | I guess we'll just throw these away. | Saya tak pasti sama ada kita ada kegunaan lain untuknya, tapi ya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#268): padanan but, neg; tidak sepadan dengan EN baris ini: I, but, neg. |
| 270 | 10:04 | Let's just uh put this in the fridge, eh? | Ya, elok juga. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 270 | 10:04 | Let's just uh put this in the fridge, eh? | Ya, elok juga. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 9 patah; nisbah 0.3×, median video 1.0×). |
| 271 | 10:06 | >> Yeah, might as well. | Jadi, Leon baru saja koyakkan plastik bungkusan botol air ini, dan sekarang dia sedang masukkan semua botol air ke dalam peti sejuk. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 22 patah, EN 4 patah; nisbah 5.5×, median video 1.0×). |
| 272 | 10:07 | >> So, Leon just tore open this water bottle plastic here, and now he's putting them in the fridge, all the water bottles. | Jadi, kita dapat banyak bekalan air di sini. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 8 patah, EN 22 patah; nisbah 0.4×, median video 1.0×). |
| 272 | 10:07 | >> So, Leon just tore open this water bottle plastic here, and now he's putting them in the fridge, all the water bottles. | Jadi, kita dapat banyak bekalan air di sini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#273): padanan we; tidak sepadan dengan EN baris ini: we, they. |
| 274 | 10:16 | How long do you think this will last? | Maksud saya, saya biasanya minum sebotol sehari, jadi Okey, kita bahagikan separuh, dan bila air ini habis, awak kena | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 274 | 10:16 | How long do you think this will last? | Maksud saya, saya biasanya minum sebotol sehari, jadi Okey, kita bahagikan separuh, dan bila air ini habis, awak kena | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#275): padanan I, we; tidak sepadan dengan EN baris ini: I, we, tanda tanya. |
| 276 | 10:25 | to go and fill these up cuz we do have a area to fill up the water bottles up a couple floors. | Jadi, kita tidak semestinya perlu pergi beli lagi. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 8 patah, EN 22 patah; nisbah 0.4×, median video 1.0×). |
| 279 | 10:37 | >> Imagine if these waters tasted like Dasani. | Sebab kita belum cuba lagi jenama yang ini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#280): padanan we, neg; tidak sepadan dengan EN baris ini: we, because, neg. |
| 282 | 10:44 | But honestly, as long as water's cold, it's not that bad. | Jadi, sekarang saya akan hulurkan botol ini kepada Leon. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#283): padanan I; tidak sepadan dengan EN baris ini: I, but, neg. |
| 374 | 15:39 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |

### 4. `jpq3TiejmU8` — Learn Real Life English in Daily Life with Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 289 · **Seeder:** `YoutubeVideoSeeder.php › blok #67`
- **Isu:** 26 — 🔴 0 · 🟠 26 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **160–173** (4 baris ditanda; BM sepadan dgn baris SELEPASNYA); baris **196–218** (11 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 129 | 09:44 | cost $1349. If it was brand new, this might have | cuma berharga $13.49 dolar. Kalau beli yang baharu, | 🟠 Sederhana | Nombor EN [1349] tiada dalam nombor BM [13, 49]. |
| 160 | 12:05 | happened. It didn't like blow up or anything. It's just uh there's no more | cuma bateri kereta dah habis kuasa langsung. Jadi sekarang kita kena beli bateri baharu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#161): padanan we; tidak sepadan dengan EN baris ini: we, neg. |
| 165 | 12:25 | hopefully be on our way. Hopefully, that's the problem. Yeah, we're still | tengah tunggu adik aku dengan ayah aku sampai. Rasanya ayah aku yang bawa bateri baharu tu, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#166): padanan I; tidak sepadan dengan EN baris ini: I, we. |
| 166 | 12:28 | waiting for my brother and my dad. I think my dad is bringing the new | tapi ya, kita masih tunggu diorang berdua. Bahagian tepi jalan ni kawan-kawan, sepanjang laluan ni dan sebelah sana juga, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#167): padanan we, but; tidak sepadan dengan EN baris ini: I, we, but. |
| 171 | 12:50 | There's a ditch on each side of the highway. My dad just got here. So, those | Dan juga | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 16 patah; nisbah 0.1×, median video 0.9×). |
| 173 | 13:03 | >> you got can you get the one I sent you the | kita ada satu... terbalik. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 11 patah; nisbah 0.4×, median video 0.9×). |
| 173 | 13:03 | >> you got can you get the one I sent you the | kita ada satu... terbalik. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#174): padanan we; tidak sepadan dengan EN baris ini: I, you, we. |
| 174 | 13:05 | >> we have we have one >> backwards. | Bateri kereta ni terletak kat bawah kerusi kenderaan. Jadi kita kena buka dari situ. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 6 patah; nisbah 2.3×, median video 0.9×). |
| 185 | 13:46 | I'll unhook this side. | Ayah aku tengah siapkan pemasangan bateri baharu tu, dan aku dengan adik aku nak | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 4 patah; nisbah 3.5×, median video 0.9×). |
| 194 | 14:30 | This is the grill. And this is the bumper, | tayar, rim, roda, | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 9 patah; nisbah 0.3×, median video 0.9×). |
| 195 | 14:33 | tire, rim, wheel, | lampu brek, dan lampu isyarat membelok. Sekarang dia dah memandu pergi. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 3 patah; nisbah 3.7×, median video 0.9×). |
| 196 | 14:37 | brake lights, and signal lights. And now he's driving away. | Okey korang, kita baru je sampai rumah. Kita bermalam kat bandar dengan adik aku lepas tu kereta pula rosak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#197): padanan I, we; tidak sepadan dengan EN baris ini: I, we. |
| 197 | 14:43 | So guys, we just got home. We spent the night in the city with my brother and we | Tapi akhirnya selamat sampai rumah juga. Kan mak? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#198): padanan but; tidak sepadan dengan EN baris ini: I, we, but, tanda tanya. |
| 198 | 14:50 | broke down. But finally made it home. Isn't that right? | Ya betul. Kita selamat sampai rumah lepas skuad bantuan pit-stop datang selamatkan kita. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 198 | 14:50 | broke down. But finally made it home. Isn't that right? | Ya betul. Kita selamat sampai rumah lepas skuad bantuan pit-stop datang selamatkan kita. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#199): padanan we; tidak sepadan dengan EN baris ini: we, but, neg, tanda tanya. |
| 200 | 14:59 | >> Yes. So, yeah, now we're home. What are you guys doing over here? | Mak nak punggah barang-barang beli-belah dari kereta. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 201 | 15:04 | >> I'm going to take out the shopping from the car. | Okey. Semua barang yang kita beli nak bawa masuk ke dalam | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#202): padanan we; tidak sepadan dengan EN baris ini: I, we, want. |
| 208 | 15:34 | to the Honda store to the Honda store to buy these parts. So, let me show you | apa yang aku dapat. Benda pertama sekali ialah penapis udara (air filter). Ini penapis udara. Lepas | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#209): padanan nombor [1]; tidak sepadan dengan EN baris ini: you. |
| 210 | 15:44 | then I bought oil, spray on oil for the air filter. So you can see spray on air | udara. Yang ni tin aerosol. Ni sebotol minyak 1 liter sebab kita kat Kanada, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#211): padanan we; tidak sepadan dengan EN baris ini: I, you, we, because. |
| 211 | 15:50 | filter oil. So this is an aerosol can. So this is a liter cuz we're in Canada, | tapi kalau kat Amerika, sukatan ni dipanggil 'quart' sebab suku daripada segelen, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#212): padanan but, because; tidak sepadan dengan EN baris ini: we, but, because. |
| 212 | 15:56 | but if we were in the US, this would be called a quart because it's a quarter of | dan segelen hampir 4 liter. Quart tu unit ukuran bermaksud suku gelen. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#213): padanan nombor [4]; tidak sepadan dengan EN baris ini: we, but, because. |
| 213 | 16:00 | a gallon and a gallon is almost 4 L. >> Yeah. So quart is a measurement and it | Tapi kita kat Kanada, jadi kita guna ukuran liter. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#214): padanan we, but; tidak sepadan dengan EN baris ini: we, but. |
| 214 | 16:06 | just means quarter of a gallon. But we're in Canada, so we're using liters | Ini sebotol satu liter. Ini pula penapis minyak enjin (oil filter). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#215): padanan nombor [1]; tidak sepadan dengan EN baris ini: we, but. |
| 218 | 16:23 | change the air filter, you also have to oil the air filter. So, we got all this | barang ni. Total harga sekitar $130 dolar untuk semua barang ni. Nanti aku servis pasang kat motor, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#219): padanan I, nombor [130]; tidak sepadan dengan EN baris ini: I, you, we. |
| 220 | 16:34 | change the oil, change the air filter, and then I'll ride the dirt bike. And | Dan | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 15 patah; nisbah 0.1×, median video 0.9×). |
| 282 | 20:52 | vacuum is a key fob. Now I'm going to kick my shoes off. It cost $1349. | vakum dan ini alat kunci kereta. Sekarang aku nak tanggalkan kasut. Harga dia $13.49 dolar. | 🟠 Sederhana | Nombor EN [1349] tiada dalam nombor BM [13, 49]. |

### 5. `SRCmJfteNPw` — Learn English Naturally While Cooking \| Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 479 · **Seeder:** `YoutubeVideoSeeder.php › blok #69`
- **Isu:** 26 — 🔴 0 · 🟠 26 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **277–301** (10 baris ditanda; BM sepadan dgn baris SELEPASNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 55 | 04:01 | >> Can you pop it in the oven for me, please? | Tolong masukkan ayam ni dalam ketuhar untuk mak ya. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 97 | 06:54 | knife. >> What do you guys think? My mom, she | pisau je. Korang rasa macam mana? Mak aku, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#96): padanan I; tidak sepadan dengan EN baris ini: I, you, tanda tanya. |
| 138 | 09:23 | area that cook Ukrainian food and then they sell it. So, | kita ni yang masak makanan tradisi diorang dan jual kepada orang ramai. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#137): padanan we, people; tidak sepadan dengan EN baris ini: we, they, people. |
| 152 | 10:24 | day. So, you learn directly from people you admire. [music] You can take classes | amalkan setiap hari. Jadi korang belajar terus daripada mereka yang berpengalaman. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#151): padanan they; tidak sepadan dengan EN baris ini: you, they, people. |
| 208 | 14:19 | >> Uh cranberries. Um some a little bit of water. Um some | Buah kranberi, sedikit air, | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 11 patah; nisbah 0.4×, median video 0.9×). |
| 277 | 18:59 | >> It looks good. The cranberry stuff looks good. I don't like stuffing, but that | kita kena buat inti sumbat sekarang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#278): padanan we; tidak sepadan dengan EN baris ini: I, we, but, neg. |
| 281 | 19:12 | >> Bread. In In South Africa, we use our own. We make our own like with rice | tapi kat sini orang beli je inti roti segera yang siap dalam kotak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#282): padanan but, people; tidak sepadan dengan EN baris ini: we, but, people. |
| 282 | 19:17 | normally, >> but here people just buy stuffing. | Kat sini orang beli je. Aku tak suka sangat. Ini jenama roti sumbat yang kita beli sebab | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 17 patah, EN 7 patah; nisbah 2.4×, median video 0.9×). |
| 282 | 19:17 | normally, >> but here people just buy stuffing. | Kat sini orang beli je. Aku tak suka sangat. Ini jenama roti sumbat yang kita beli sebab | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#283): padanan we, because, neg; tidak sepadan dengan EN baris ini: we, but, because, neg. |
| 284 | 19:23 | my younger brother says he likes this one. | Kita buat yang ni lah. Kat kotak tulis untuk ayam belanda saiz 12 hingga 16 paun, guna empat kotak. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 8 patah; nisbah 2.4×, median video 0.9×). |
| 284 | 19:23 | my younger brother says he likes this one. | Kita buat yang ni lah. Kat kotak tulis untuk ayam belanda saiz 12 hingga 16 paun, guna empat kotak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#285): padanan nombor [4, 12, 16]; tidak sepadan dengan EN baris ini: I, nombor [1]≠[4, 12, 16]. |
| 285 | 19:26 | >> We'll make that. It says turkey size 12 to 16 lbs. Four boxes. | Biasanya mak buat sekotak je, tapi dia nak banyak, jadi mak buat dua kotak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#286): padanan but, want; tidak sepadan dengan EN baris ini: we, but, want, nombor [4, 12, 16]≠[2]. |
| 288 | 19:42 | and I will read them out loud for you. Now, reading them out loud just means | baca supaya orang lain kat sekeliling pun boleh dengar. 1/4 cawan kranberi kering dan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#289): padanan people, nombor [1, 4]; tidak sepadan dengan EN baris ini: I, you, they, people. |
| 289 | 19:46 | reading it so other people can also hear me. 1/4 cup dried cranberries and | kacang pecan atau walnut bakar. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 5 patah, EN 15 patah; nisbah 0.3×, median video 0.9×). |
| 294 | 20:04 | add-ins. Stuff you could add. So, you could add 1/4 cup of dried cranberries. | Cuma boleh tambah satu jenis bahan sampingan je untuk setiap kotak. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#295): padanan nombor [1]; tidak sepadan dengan EN baris ini: you, nombor [1, 4]≠[1]. |
| 296 | 20:12 | >> I think we'll do the nuts. I have uh walnuts. | Aku tak nampak pun arahan memasak kat bahagian depan ni. Mungkin ada kat tepi kotak kot. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#297): padanan neg; tidak sepadan dengan EN baris ini: I, we, neg. |
| 299 | 20:23 | need to boil one cup of water. So, you need to boil one cup of water and two | sudu besar marjerin atau mentega. 30 mililiter dalam periuk sederhana. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#300): padanan nombor [30]; tidak sepadan dengan EN baris ini: you, nombor [1, 2]≠[30]. |
| 301 | 20:34 | saucepan. >> We don't even have margarine in the | sebab kita cuma guna mentega asli je. Sekarang aku buka kotak ni. Jadi aku | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#302): padanan I, because; tidak sepadan dengan EN baris ini: I, because, neg. |
| 303 | 20:44 | just going to add it right now then. >> Yep. | Sekarang aku masukkan dua uncang serbuk roti ni ke dalam periuk sebab rasanya benda ni | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#302): padanan I, because; tidak sepadan dengan EN baris ini: I, because. |
| 306 | 20:54 | to absorb the water. So it's honestly it's kind of like croutons. It's just | Kotak kedua. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 14 patah; nisbah 0.1×, median video 0.9×). |
| 312 | 21:28 | >> Actually, h >> I need something to cover it with. | Sekarang kita biarkan rehat sekejap. Dah berlalu kira-kira setengah jam. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#313): padanan we; tidak sepadan dengan EN baris ini: I, we. |
| 318 | 22:03 | again, Ukrainian food. Lots of cream and garlic. So, if you want to put | 2/3 cawan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 14 patah; nisbah 0.2×, median video 0.9×). |
| 318 | 22:03 | again, Ukrainian food. Lots of cream and garlic. So, if you want to put | 2/3 cawan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#319): padanan nombor [2, 3]; tidak sepadan dengan EN baris ini: you, want. |
| 319 | 22:07 | >> 2/3. | Mak nak aku tutup bekas ni dengan apa-apa ke? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#320): padanan I, want; tidak sepadan dengan EN baris ini: I, want, tanda tanya. |
| 320 | 22:11 | Do you want me to cover this with something? | Tolong tutupkan ya. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 320 | 22:11 | Do you want me to cover this with something? | Tolong tutupkan ya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 9 patah; nisbah 0.3×, median video 0.9×). |

### 6. `p8MgSH-0G8c` — Stop Saying This When You Introduce Yourself (A1-B2)

- **Kategori:** Speaking · **Jumlah baris:** 311 · **Seeder:** `YoutubeVideoSeeder.php › blok #42`
- **Isu:** 25 — 🔴 0 · 🟠 25 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 39 | 02:23 | Where are you from? | Dari mana anda berasal? (Where are you from?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 46 | 02:45 | What do you do? | Apa kerja anda? (What do you do?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 52 | 02:59 | I'm learning English. | 'I'm learning English' (Saya sedang belajar bahasa Inggeris). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 63 | 03:27 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 70 | 03:41 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 75 | 03:53 | I'm a student, and I'm learning English. | I'm a student, and I'm learning English. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 76 | 03:56 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 85 | 04:13 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 90 | 04:22 | I'm a student, and it's nice to meet you. | I'm a student, and it's nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 95 | 04:32 | I teach English online through YouTube videos. | I teach English online through YouTube videos. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 96 | 04:36 | I love to travel the world. | I love to travel the world. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 97 | 04:38 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 103 | 04:49 | I like to play sports like hockey. | I like to play sports like hockey. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 104 | 04:52 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 152 | 07:04 | My name is. | My name is. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 155 | 07:24 | My name is Volkan. | My name is Volkan. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 156 | 07:27 | My name is Volkan. | My name is Volkan. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 157 | 07:29 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 158 | 07:32 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 159 | 07:33 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 160 | 07:35 | Nice to meet you. | Nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 164 | 07:42 | My name is Volkan. | My name is Volkan. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 165 | 07:45 | My name is Leon. | My name is Leon. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 173 | 08:06 | My name is Volkan. | My name is Volkan. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 177 | 08:13 | My name is Leon. | My name is Leon. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |

### 7. `wXZxTkGD_YQ` — Are the Men of Glasgow the Most Handsome? \| Mufti Menk - Cumbernauld \| 2026

- **Kategori:** Special · **Jumlah baris:** 967 · **Seeder:** `SpecialVideo55Seeder.php` · **Baris `video_progress_special.md`:** #10
- **Isu:** 16 — 🔴 0 · 🟠 11 · 🔵 5

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 17 | 01:06 | And I know in this masid I'm going to ask you who was it? | Dan saya tahu di dalam masjid ini, apabila saya bertanya kepada anda siapakah insan itu, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 57 | 04:12 | But Muhammad | Namun Rasulullah ﷺ, | 🔵 Rendah | Istilah 'Muhammad' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 225 | 13:24 | Imagine, think of some of the most religious people ever, would anyone go to them and say, "You know what? | Bayangkan, fikirkan tentang sesetengah agamawan yang paling warak, adakah orang berani datang lalu berkata: | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 496 | 29:19 | Imagine peeing halfway. | Bayangkan anda sedang kencing lalu tiba-tiba terpaksa menahannya. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 3 patah; nisbah 3.0×, median video 1.0×). |
| 571 | 33:18 | They will never forget it. | Manusia tidak akan sesekali melupakan kesilapan anda, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#570): padanan you, people; tidak sepadan dengan EN baris ini: you, they, people. |
| 636 | 36:12 | Alhamdulillah belongs to Allah. | Segala puji bagi Allah, syurga itu adalah milik mutlak Allah. | 🔵 Rendah | Istilah 'Alhamdulillah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 665 | 37:53 | You know that's a sign. | Anda tahu, itu adalah satu tanda. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#664): padanan nombor [1]; tidak sepadan dengan EN baris ini: you. |
| 687 | 38:57 | and he presented himself in front of the prophet Muhammad sallallahu alaihi wasallam and he says assalamuay roolah and he | Dia berdiri di hadapan makam Rasulullah ﷺ seraya mengucapkan: "Assalamu'alaika ya Rasulullah," lalu dia | 🔵 Rendah | Istilah 'Muhammad' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 707 | 40:05 | The time is 300 a.m. | Jam menunjukkan pukul 3:00 pagi. | 🟠 Sederhana | Nombor EN [300] tiada dalam nombor BM [0, 3]. |
| 736 | 41:18 | 700 p.m. | Jam 7:00 malam? | 🟠 Sederhana | Nombor EN [700] tiada dalam nombor BM [0, 7]. |
| 736 | 41:18 | 700 p.m. | Jam 7:00 malam? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#737): padanan nombor [0, 7]; tidak sepadan dengan EN baris ini: nombor [700]≠[0, 7], tanda tanya. |
| 738 | 41:22 | Allah abbar? | Allahu Akbar! | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 795 | 43:26 | Hey, you know what? | "Eh, kalau macam tu boleh saya tukar doktor lain?" Mana boleh tukar begitu sahaja! | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 4 patah; nisbah 3.5×, median video 1.0×). |
| 813 | 44:04 | Let's get on with the fourth one and the fifth one. | Mari kita mula melangkah menunaikan waktu keempat dan kelima. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#814): padanan we; tidak sepadan dengan EN baris ini: we, nombor [1, 4, 5]≠[4, 5]. |
| 827 | 45:04 | Dan Azumi, her name was Mariam, I think. | Namanya Dan Azumi, Mariam rasanya. | 🔵 Rendah | Istilah 'Maryam' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 967 | 51:35 | and alhamdulillah. | dan segala puji hanya bagi Allah Tuhan sekalian alam. | 🔵 Rendah | Istilah 'Alhamdulillah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 8. `vBKBcenlI-s` — Beginner English Listening Practice (Comprehensible input)

- **Kategori:** Listening · **Jumlah baris:** 289 · **Seeder:** `YoutubeVideoSeeder.php › blok #70`
- **Isu:** 16 — 🔴 0 · 🟠 16 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **125–150** (7 baris ditanda; BM sepadan dgn baris SEBELUMNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 84 | 06:29 | sound there. >> Okay. | Okey. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 125 | 09:28 | guys want to do this one? We'll do this. This is the biggest box. | Oh ya ke, biar aku buka kotak yang ini dulu. Korang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#124): padanan I; tidak sepadan dengan EN baris ini: I, we, want. |
| 126 | 09:36 | >> Okay. >> Okay. | nak kita buka yang ni ke? Jom kita buka. Ini kotak paling besar sekali. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#125): padanan we, want; tidak sepadan dengan EN baris ini: we, want, tanda tanya. |
| 127 | 09:37 | >> Let's put it down here. >> Before we open it, you guys have any | Okey. Baik. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 13 patah; nisbah 0.2×, median video 1.0×). |
| 128 | 09:40 | guesses? Do you have any guesses what this might be? Any guesses? I guess. | Jom kita letak kat bawah ni. Sebelum kita buka, korang ada tekaan apa-apa tak? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#127): padanan we; tidak sepadan dengan EN baris ini: I, you, we, neg, tanda tanya. |
| 131 | 09:52 | want to give it away. >> What's your guess? | Mak memang dah tahu apa benda dalam tu, jadi mak tak nak bocorkan rahsia. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 132 | 09:54 | >> It's a suitcase. >> My guess is it's a suitcase, too. And I | Apa tekaan mak? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 12 patah; nisbah 0.2×, median video 1.0×). |
| 134 | 10:03 | >> So, I'm going to cut it open. This package is not from Amazon. As you can | teka macam tu sebab aku yang beli beg ni. Dan mak teka sebab kamu yang beritahu mak tadi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#133): padanan because; tidak sepadan dengan EN baris ini: because, neg. |
| 137 | 10:16 | So this right here, guys, this is a suitcase. | Awas hati-hati. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 9 patah; nisbah 0.3×, median video 1.0×). |
| 142 | 10:43 | here. Let me open it. | Dan memandangkan kita tengah buka bungkusan besar, biar aku buka bungkusan kedua paling besar | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 14 patah, EN 5 patah; nisbah 2.8×, median video 1.0×). |
| 142 | 10:43 | here. Let me open it. | Dan memandangkan kita tengah buka bungkusan besar, biar aku buka bungkusan kedua paling besar | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#141): padanan we, nombor [2]; tidak sepadan dengan EN baris ini: we. |
| 147 | 11:17 | backpacks. Wow. So, | aku hubungi syarikat beg galas kegemaran aku iaitu Aer, dan diorang hantarkan dua buah beg | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 15 patah, EN 3 patah; nisbah 5.0×, median video 1.0×). |
| 147 | 11:17 | backpacks. Wow. So, | aku hubungi syarikat beg galas kegemaran aku iaitu Aer, dan diorang hantarkan dua buah beg | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#146): padanan I, nombor [2]; tidak sepadan dengan EN baris ini: I. |
| 150 | 11:26 | free. And the reason I chose Air and reached out to them was because this was | Video ini bukan tajaan syarikat Aer, tapi Aer memang hadiahkan beg galas ni secara | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#149): padanan but, neg; tidak sepadan dengan EN baris ini: I, they, but, because, neg. |
| 160 | 12:10 | L and one 124. >> That was fast, | liter dan satu lagi 24 liter. Cepatnya sampai, | 🟠 Sederhana | Nombor EN [124] tiada dalam nombor BM [24]. |
| 204 | 15:09 | runner. So, >> so I got this running vest because I | pelari tegar pun. Jadi... | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 10 patah; nisbah 0.4×, median video 1.0×). |

### 9. `Hsr6p18pyW8` — EASY English Listening Practice for Beginners

- **Kategori:** Listening · **Jumlah baris:** 551 · **Seeder:** `YoutubeVideoSeeder.php › blok #65`
- **Isu:** 15 — 🔴 0 · 🟠 15 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 19 | 00:46 | But yeah, you can see it just goes that way. | Korang boleh nampak aliran jalan memang menuju ke satu arah tu je. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#18): padanan nombor [1]; tidak sepadan dengan EN baris ini: you, but. |
| 70 | 03:04 | All of these boats here, all of these boats are all anchored. | gigitan kecil. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 12 patah; nisbah 0.2×, median video 0.9×). |
| 76 | 03:18 | So that's a ferry. | Ya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 4 patah; nisbah 0.2×, median video 0.9×). |
| 77 | 03:19 | >> It doesn't look like a traditional big ferry, but that's >> these these fairies are just small. | Itulah bot feri. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 16 patah; nisbah 0.2×, median video 0.9×). |
| 78 | 03:23 | And back there you have the yachts. | Rupa dia tak macam feri besar biasa, tapi feri kat sini saiz dia memang kecil-kecil. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 7 patah; nisbah 2.3×, median video 0.9×). |
| 78 | 03:23 | And back there you have the yachts. | Rupa dia tak macam feri besar biasa, tapi feri kat sini saiz dia memang kecil-kecil. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#77): padanan but, neg; tidak sepadan dengan EN baris ini: you, but, neg. |
| 79 | 03:26 | So that's a yacht. | Dan kat bahagian belakang sana ada kapal layar mewah. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 4 patah; nisbah 2.2×, median video 0.9×). |
| 82 | 03:35 | I think 100 is the max you can have here. | Rasanya 100 orang had maksimum yang dibenarkan kat sini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#81): padanan people; tidak sepadan dengan EN baris ini: I, you, people. |
| 109 | 04:29 | >> It's only one cuz he's so big. | Seekor je rupanya, badan dia besar sangat sampai nampak macam dua ekor. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#110): padanan nombor [2]; tidak sepadan dengan EN baris ini: nombor [1]≠[2]. |
| 114 | 04:35 | Two, but he's it's only one big >> big boy. | Dua ekor, rupanya cuma seekor je yang besar gila. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#113): padanan nombor [2]; tidak sepadan dengan EN baris ini: but, nombor [1, 2]≠[2]. |
| 139 | 05:38 | >> Recently or current? | Baru-baru ni ke atau tengah bercuti sekarang? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 0.9×). |
| 142 | 05:48 | >> No, it's really really good. | Memang elok sangat. Nanti bila kau balik rumah bawakan lagi untuk mak. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 0.9×). |
| 227 | 10:02 | >> $950. | Harga $9.50 dolar. | 🟠 Sederhana | Nombor EN [950] tiada dalam nombor BM [9, 50]. |
| 371 | 15:36 | They're harmless though. | Tapi jerung-jerung tu jinak je tak berbahaya. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 0.9×). |
| 496 | 21:03 | They were $150 each, >> but they're heavy. | Harga $1.50 sebiji, tapi berat juga. | 🟠 Sederhana | Nombor EN [150] tiada dalam nombor BM [1, 50]. |

### 10. `FegqTguAP4k` — Easy English in Beijing \| Real-Life Listening Practice

- **Kategori:** Beginner · **Jumlah baris:** 499 · **Seeder:** `YoutubeVideoSeeder.php › blok #4`
- **Isu:** 14 — 🔴 0 · 🟠 14 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 10 | 00:27 | You can say old >> It's just like a domino effect. | Boleh sebut orang tua >> Kesan dia macam domino. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#9): padanan people; tidak sepadan dengan EN baris ini: you, people. |
| 29 | 01:15 | the tour [music] and film the video for you guys because one, it was really hard to hear the person cuz the audio on the microphone | sesi lawatan tu [muzik] dan rakam video khas untuk korang sebab pertamanya, suara pemandu pelancong tu tak berapa dengar dari mikrofon, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#30): padanan neg; tidak sepadan dengan EN baris ini: you, neg, people. |
| 50 | 02:23 | I've never seen that. | Saya tak pernah tengok orang buat macam tu sebelum ni. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 4 patah; nisbah 2.5×, median video 1.0×). |
| 61 | 02:57 | Now, this is really uneven and you can easily roll your ankle, I imagine, because it's not like it's not perfect, you know? | Lantai ni berbonggol tak rata dan senang sangat terseliuh buku lali sebab susunan batunya tak rata. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 104 | 05:21 | I think it was like a whole field trip. | Rasanya macam satu rombongan lawatan sekolah. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#105): padanan nombor [1]; tidak sepadan dengan EN baris ini: I. |
| 139 | 06:45 | You could see everyone going up there. | Boleh nampak semua orang tengah berpusu-pusu naik ke atas. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#140): padanan people; tidak sepadan dengan EN baris ini: you, people. |
| 168 | 08:42 | What do you think? | Jom kita cuba pergi tengok dan jenguk bahagian dalam bilik takhta. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 168 | 08:42 | What do you think? | Jom kita cuba pergi tengok dan jenguk bahagian dalam bilik takhta. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 4 patah; nisbah 2.8×, median video 1.0×). |
| 255 | 12:14 | It's better to just say >> Well, you could say older. | Lebih elok sebut >> Boleh sebut 'older people' (orang yang lebih berumur). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#256): padanan people; tidak sepadan dengan EN baris ini: you, people. |
| 295 | 13:35 | >> One photo, two photo, 100 photos. | >> Mula-mula sorang nak gambar, lepas tu dua orang, sampai berpuluh orang beratur nak bergambar. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 15 patah, EN 6 patah; nisbah 2.5×, median video 1.0×). |
| 422 | 19:12 | So, now I'll go in here. | Jom kita masuk. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#423): padanan we; tidak sepadan dengan EN baris ini: I, we. |
| 434 | 19:56 | It's in a package and you can see the package is filled with air. | Bungkusannya kembung berisi angin. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 14 patah; nisbah 0.3×, median video 1.0×). |
| 441 | 20:20 | >> Nope. | >> Langsung tak ada. Rupa je macam coklat, tapi habuk rasa coklat pun tak ada. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#442): padanan but, neg; tidak sepadan dengan EN baris ini: but, neg. |
| 460 | 21:07 | >> I think that's how they do it in Japan cuz only Gary's meant to be like food you take to your school or to work and you | >> Rasanya orang Jepun memang makan sejuk macam tu sebab onigiri ni makanan bekal ke sekolah atau tempat kerja bila tak ada tempat nak panaskan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#461): padanan neg; tidak sepadan dengan EN baris ini: I, you, they, because, neg, want, people. |

### 11. `YKdnI4KjsCY` — 25 Most Useful English Questions & Answers for Beginners

- **Kategori:** Speaking · **Jumlah baris:** 161 · **Seeder:** `YoutubeVideoSeeder.php › blok #40`
- **Isu:** 10 — 🔴 0 · 🟠 10 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 15 | 01:08 | It's nice to meet you. | Selamat berkenalan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |
| 16 | 01:09 | Where are you from? | Awak berasal dari mana? (Where are you from?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 22 | 01:21 | What do you do? | Awak kerja apa? (What do you do?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 92 | 04:33 | Where are you from? | Awak berasal dari mana? (Where are you from?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 94 | 04:41 | What do you do? | Awak bekerja sebagai apa? (What do you do?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 118 | 06:32 | How's it going? | Macam mana keadaan hidup sekarang? (How's it going?) | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 125 | 07:02 | It's nice to meet you. | Selamat berkenalan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |
| 127 | 07:08 | It's nice to meet you. | It's nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 128 | 07:09 | It's nice to meet you. | It's nice to meet you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 149 | 08:42 | What do you do? | Awak bekerja sebagai apa? (What do you do?) | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |

### 12. `bDoE4JI0DBg` — Learn English the EASY way (comprehensible input)

- **Kategori:** Listening · **Jumlah baris:** 310 · **Seeder:** `YoutubeVideoSeeder.php › blok #72`
- **Isu:** 10 — 🔴 0 · 🟠 10 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 22 | 01:38 | that Leon can have some >> coffee? | supaya Leon boleh minum | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 40 | 03:14 | support when you're climbing in. But you can see our campsite is clean. There's | sebagai sokongan bila korang nak naik. Korang boleh nampak tapak perkhemahan kita bersih. Tak ada | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#41): padanan neg; tidak sepadan dengan EN baris ini: you, but, neg, want. |
| 69 | 05:32 | >> All good. Do you have uh Are you all ready, too? | Mak dah siap sedia. Telur mak pun dah siap rebus. Mak biarkan je dalam bekas tu. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 71 | 05:41 | >> The eggs are boiled. This is the one I accidentally cracked. You can see some | isi telur yang terkeluar masa mendidih tadi. Dan enam biji telur rebus ni diletakkan dalam mangkuk tin | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#72): padanan nombor [6]; tidak sepadan dengan EN baris ini: I, you, nombor [1]≠[6]. |
| 72 | 05:46 | of the egg boiled out. And these eggs, these six eggs are inside this metal | atau bekas logam ni. Nah mak. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 15 patah; nisbah 0.4×, median video 1.0×). |
| 77 | 06:10 | cuz it's cold. Do you have the temperature? | Bila kita hidupkan enjin trak nanti, kita akan nampak paparan suhunya. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 77 | 06:10 | cuz it's cold. Do you have the temperature? | Bila kita hidupkan enjin trak nanti, kita akan nampak paparan suhunya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#78): padanan we; tidak sepadan dengan EN baris ini: you, we, tanda tanya. |
| 80 | 06:22 | we can't use the internet or our data. We have everything ready to go. So, | mari kita teruskan perjalanan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 15 patah; nisbah 0.3×, median video 1.0×). |
| 258 | 21:41 | >> Yeah. Area closed. No access. Last time I was here, you were able to walk down | Kawasan ditutup. Dilarang masuk. Masa kali terakhir aku datang sini, kita boleh turun berjalan kaki sampai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#259): padanan we; tidak sepadan dengan EN baris ini: you, we, neg. |
| 301 | 25:48 | just some beautiful mountains. So this is called a coach bus. So this is the | gunung yang indah. Bas persiaran. Kulit | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 15 patah; nisbah 0.4×, median video 1.0×). |

### 13. `L6QE6Vp7Oa4` — Lessons from African Roads & Safari \| Mufti Menk - Cape Town

- **Kategori:** Special · **Jumlah baris:** 817 · **Seeder:** `SpecialVideoSeeder.php › blok #1` · **Baris `video_progress_special.md`:** #2
- **Isu:** 9 — 🔴 0 · 🟠 9 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 103 | 04:36 | And then suddenly you navigated with a smile and you came out of it and you're thinking, "Gosh, you know what? | Dan kemudian tiba-tiba anda berjaya melaluinya dengan senyuman dan melepasi laluan itu lalu berfikir, "Wah, alhamdulillah! | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 232 | 11:50 | Wa a'udhu billahi min hali ahlin nar. | Wa a'udhu billahi min hali ahlin nar. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 426 | 21:54 | we would do, man." So, don't be fooled. | Jadi janganlah tertipu. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 8 patah; nisbah 0.4×, median video 1.1×). |
| 432 | 22:11 | I gave a topic on Jumu'ah about respect and go and check it out. | Saya pernah menyampaikan khutbah Jumaat mengenai saling menghormati dan anda boleh mencarinya untuk ditonton. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#431): padanan you; tidak sepadan dengan EN baris ini: I, you. |
| 464 | 23:40 | So, you know what? | Ketahuilah, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 464 | 23:40 | So, you know what? | Ketahuilah, | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 4 patah; nisbah 0.2×, median video 1.1×). |
| 562 | 28:17 | To say, "They went through something. | Untuk kita sedar, "Mereka pernah melalui kepayahan itu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#561): padanan we; tidak sepadan dengan EN baris ini: we, they. |
| 590 | 29:55 | Imagine I'm going with 150,000 rands and I and I and I'm giving a person and say, "You know what? | Bayangkan saya membawa wang 150,000 Rand untuk diagihkan kepada seseorang lalu berkata, "Tahukah anda, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 617 | 31:36 | Astaghfirullah, la hawla wala quwwata illa billah. | Astaghfirullah, la hawla wala quwwata illa billah. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |

### 14. `030RzwpiK8U` — How to Talk About Your Home in English

- **Kategori:** Beginner · **Jumlah baris:** 421 · **Seeder:** `YoutubeVideoSeeder.php › blok #1`
- **Isu:** 9 — 🔴 0 · 🟠 9 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 161 | 10:33 | I make a shower, I take a shower, or I do a shower. | I make a shower, I take a shower, atau I do a shower. | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |
| 204 | 12:45 | You see kitchen scale, and this is just to weigh, you know, different products, so you know how much something weighs ingredient-wise. | Penimbang dapur ni digunakan untuk timbang pelbagai ramuan, supaya kita tahu sukatan berat bahan masakan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#205): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 266 | 16:34 | So, this is a dining table, and this is where you eat food. | Ini meja makan, tempat kita menjamu selera. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#265): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 292 | 17:58 | I sit on the table and eat dinner. | I sit on the table and eat dinner. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 293 | 18:01 | I sit at the table and eat dinner. | I sit at the table and eat dinner. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 294 | 18:03 | Or I sit inside the table and eat dinner. | Atau I sit inside the table and eat dinner. | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |
| 330 | 20:12 | situation or personality or character, you know? | faham tak? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 7 patah; nisbah 0.3×, median video 0.9×). |
| 336 | 20:31 | So in the living room you can sit back, relax, kick your feet up, and just relax, you know? | Di ruang tamu nilah tempat kita boleh sandar baring, rehatkan badan, lunjurkan kaki dan santai-santai. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 386 | 23:01 | I sit on the table. | I sit on the table. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |

### 15. `hsL5BTWD_wg` — Speak English With Me around the City

- **Kategori:** Speaking · **Jumlah baris:** 564 · **Seeder:** `YoutubeVideoSeeder.php › blok #61`
- **Isu:** 9 — 🔴 0 · 🟠 9 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 53 | 01:49 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 103 | 03:11 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 190 | 06:37 | Real speaking practice anytime, anywhere. | Latihan bercakap secara realiti pada bila-bila masa dan di mana jua. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 1.0×). |
| 206 | 07:23 | >> Actually, you know what? | Sebenarnya, betul cakap awak. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 267 | 09:32 | I'm going to grab a basket. | Aku nak ambil satu bakul. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#268): padanan want, nombor [1]; tidak sepadan dengan EN baris ini: I, want. |
| 277 | 09:52 | >> Let's get a thousand1 one. | Jom ambil yang harga 1,000 won. | 🟠 Sederhana | Nombor EN [1] tiada dalam nombor BM [1000]. |
| 327 | 11:40 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 352 | 12:43 | That's just when you get like either data or data and calling or data calling and text messages. | Bila kita langgan pelan data, ada panggilan dan ada mesej teks sekali. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#353): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 540 | 21:15 | I'm going to grab a basket. | Aku nak ambil satu bakul. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#541): padanan want, nombor [1]; tidak sepadan dengan EN baris ini: I, want. |

### 16. `xxzQDuyjWj4` — NEW \| Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 570 · **Seeder:** `SpecialVideo3Seeder.php` · **Baris `video_progress_special.md`:** #4
- **Isu:** 8 — 🔴 0 · 🟠 8 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 72 | 04:52 | Allah wants to see >> [clears throat] >> what are you going to do? | Allah ingin melihat apa yang bakal anda lakukan. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 215 | 13:46 | And I told these warring factions of the same family that you know what? | Dan saya berpesan kepada pihak yang bertelingkah dalam keluarga tersebut: | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 326 | 19:33 | Sometimes you look at someone, you really don't know should we greet them with salaam, should we not? | Kadang-kadang apabila anda melihat seseorang, anda benar-benar ragu-ragu sama ada patut memberi salam atau tidak. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 342 | 20:15 | We're almost there. | Sebahagian daripada kita sudah hampir mencecah usia itu. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 398 | 22:58 | That's why we gathered the people today, and we said, "You know what? | Sebab itulah kita menghimpunkan para jemaah pada hari ini dan berkata: | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 460 | 26:55 | Not too not too serious." And Allah loves this person because of their heart perhaps being in in the right place or a kind-hearted | Tidaklah terlalu bersungguh-sungguh." Namun Allah menyayangi hamba ini mungkin kerana hatinya masih ada kebaikan atau dia seorang yang pemurah dan berhati mulia, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#459): padanan but; tidak sepadan dengan EN baris ini: I, they, but, neg, people. |
| 520 | 29:42 | Yadullahi ma'al jama'ah. | "Yadullahi ma'al jama'ah" (Pertolongan dan rahmat Allah sentiasa bersama jemaah). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 3 patah; nisbah 3.3×, median video 1.0×). |
| 527 | 30:02 | By the will of Allah, this country is booming. | Dengan kehendak Allah, negara kita ini sedang berkembang pesat. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#526): padanan istilah Inshallah; tidak sepadan dengan EN baris ini: we. |

### 17. `szlo5QxdNZE` — LEARN ENGLISH Like You're Talking to Your Native Speaker Best Friend

- **Kategori:** Listening Practice · **Jumlah baris:** 479 · **Seeder:** `YoutubeVideoSeeder.php › blok #8`
- **Isu:** 8 — 🔴 0 · 🟠 8 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 13 | 00:45 | And 50 ml of milk. | Dan 250 mililiter susu. | 🟠 Sederhana | Nombor EN [50] tiada dalam nombor BM [250]. |
| 342 | 18:16 | Your body knows, okay, it's midnight. | Bila jam cecah pukul 12:00 tengah malam, jam biologi badan automatik tahu waktu untuk tidur. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 6 patah; nisbah 2.7×, median video 1.0×). |
| 395 | 20:31 | But it is good. | Rasa dia memang kena sangat dengan selera saya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#396): padanan I; tidak sepadan dengan EN baris ini: I, but. |
| 435 | 22:21 | Let me know. | Korang pun buat benda yang sama macam saya juga ke, atau saya seorang je yang buat perangai macam ni? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 19 patah, EN 3 patah; nisbah 6.3×, median video 1.0×). |
| 440 | 22:31 | Lowkey red flag. | Nampak macam petanda pelik (red flag) kalau layan Shorts ni. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 3 patah; nisbah 3.3×, median video 1.0×). |
| 444 | 22:45 | out together and having a normal conversation and you know, we're just chilling, then let me know in the comments and I'll | bersama sambil bersembang kosong, | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 22 patah; nisbah 0.2×, median video 1.0×). |
| 445 | 22:50 | make more videos like this where it's just like a chill casual conversation. | kongsikan kat ruangan komen dan saya akan buat lebih banyak video santai macam ni di mana kita berborak secara bersahaja. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#444): padanan I, we; tidak sepadan dengan EN baris ini: I, we. |
| 449 | 23:04 | As promised, guys, at the end of the video, there will be a shadowing segment for you. | Seperti yang dijanjikan kawan-kawan, kat penghujung video ini ada satu segmen latihan sebutan (shadowing) khas untuk korang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#450): padanan nombor [1]; tidak sepadan dengan EN baris ini: you. |

### 18. `FO-4eJwv1iE` — Learn Real English Naturally the Easy Way

- **Kategori:** Speaking · **Jumlah baris:** 830 · **Seeder:** `YoutubeVideoSeeder.php › blok #54`
- **Isu:** 8 — 🔴 0 · 🟠 8 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 380 | 11:20 | But let's try it. | Jom kita rasa. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#379): padanan we; tidak sepadan dengan EN baris ini: we, but. |
| 395 | 11:44 | You have to eat it quick though. | Tapi kena makan laju-laju waktu panas. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#396): padanan but; tidak sepadan dengan EN baris ini: you, but. |
| 464 | 13:40 | So, they're basically the same meat, though. | Tapi pada dasarnya ramuan daging yang sama. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#465): padanan but; tidak sepadan dengan EN baris ini: they, but. |
| 549 | 16:43 | >> Why don't we just go inside? | Jomlah kita masuk dalam. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 560 | 16:59 | >> Okay, let's go in, I guess. | Okey, jomlah kita masuk ke dalam. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#561): padanan we; tidak sepadan dengan EN baris ini: I, we. |
| 700 | 20:57 | Hopefully this helps. | Harap-harap roti ni dapat bantu bagi tenaga. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 780 | 23:37 | The big 26. | Tahun 2026. | 🟠 Sederhana | Nombor EN [26] tiada dalam nombor BM [2026]. |
| 780 | 23:37 | The big 26. | Tahun 2026. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#779): padanan nombor [2026]; tidak sepadan dengan EN baris ini: nombor [26]≠[2026]. |

### 19. `uHbYwDXIl04` — Speak English With Me This Christmas

- **Kategori:** Speaking · **Jumlah baris:** 515 · **Seeder:** `YoutubeVideoSeeder.php › blok #60`
- **Isu:** 8 — 🔴 0 · 🟠 8 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 190 | 08:16 | >> That's the third one. | Tu yang filem ketiga. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#191): padanan nombor [3]; tidak sepadan dengan EN baris ini: nombor [1, 3]≠[3]. |
| 196 | 08:23 | Oh yeah, dude. | Mestilah bro, kat sini diorang tayang wayang dalam bahasa Inggeris. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 3 patah; nisbah 3.3×, median video 1.0×). |
| 234 | 09:42 | >> Jingle bells, jingle bells, jingle all the way. | Jingle bells, jingle bells, jingle all the way. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 311 | 12:38 | Merry go around. | Karusel. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 325 | 13:19 | But let's try this chicken now. | Jom kita rasa ayam ni sekarang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#326): padanan we; tidak sepadan dengan EN baris ini: we, but. |
| 353 | 14:38 | I'm going to be honest. | Sejujurnya lah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |
| 382 | 16:00 | I like mine really tight around the ankle and then here moderately tight cuz it might crush my toe sometimes. | Aku suka bahagian buku lali ketat sangat, tapi kat depan ni sederhana je supaya tak penyekkan jari kaki. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#381): padanan neg; tidak sepadan dengan EN baris ini: I, but, neg. |
| 441 | 18:28 | They're so uncomfortable, though. | Tapi tak selesa langsung bila pakai. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#442): padanan neg; tidak sepadan dengan EN baris ini: they, but, neg. |

### 20. `qNsq7k8qJPQ` — I'm Not Fine... Let's Talk About Feelings in English

- **Kategori:** Beginner · **Jumlah baris:** 324 · **Seeder:** `YoutubeVideoSeeder.php › blok #3`
- **Isu:** 7 — 🔴 0 · 🟠 7 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 63 | 03:29 | But let's describe a little bit on the way there and talk about emotions. | Sambil jalan ke sana jom kita ceritakan serba sedikit suasana dan belajar sebut pasal emosi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#62): padanan we; tidak sepadan dengan EN baris ini: we, but. |
| 122 | 05:53 | No, I'm okay. | 'Tak apalah, saya okey je kat sini.' | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 185 | 08:18 | I'm pretty excited to go. | I'm pretty excited to go. (Saya boleh tahan teruja juga nak pergi). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 1.0×). |
| 208 | 09:00 | I'm extremely tired. | I'm extremely tired. (Saya teramat penat letih lesu). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 217 | 09:16 | How are you? | How are you? | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 220 | 09:20 | How are you? | How are you? | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 287 | 12:18 | That makes sense. | Patutlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |

### 21. `mZ4W5zrMEzQ` — Follow Along While I Talk to You Like My Best Friend in Clear Natural English

- **Kategori:** Beginner · **Jumlah baris:** 597 · **Seeder:** `YoutubeVideoSeeder.php › blok #5`
- **Isu:** 7 — 🔴 0 · 🟠 7 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 76 | 02:58 | >> I don't know. | >> Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.1×). |
| 77 | 02:59 | I prefer to go out earlier like around 10:00 to hang out, especially like in this country cuz it's just so hot, you know? | Aku lebih suka keluar awal sikit macam pukul 10:00 pagi kalau nak lepak, lebih-lebih lagi kat negara ni sebab cuaca panas terik gila kan. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 151 | 05:43 | >> Heaven and earth. | >> Syurga dan bumi. Ada ke tempat nama macam tu? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 3 patah; nisbah 3.0×, median video 1.1×). |
| 183 | 07:51 | uh the style was like busted. | tapi corak gaya dia nampak pelik dan tak kena dengan selera aku. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#182): padanan I, but; tidak sepadan dengan EN baris ini: I, but, neg. |
| 318 | 13:15 | So when I go out on the deck, I'm just like it's just nice and warm, you know? | Supaya bila kita lepak bersantai atas dek kapal, suasana terasa hangat dan mendamaikan. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 503 | 20:05 | So, that should tell you all you need to know. | Jadi daripada situ korang dah boleh tahu cita rasa aku macam mana kan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#502): padanan I; tidak sepadan dengan EN baris ini: I, you. |
| 520 | 20:42 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.1×). |

### 22. `Iu1xIUCKV9M` — What's Your Real ENGLISH Level? Take This A1–C2 Test

- **Kategori:** Listening Practice · **Jumlah baris:** 225 · **Seeder:** `YoutubeVideoSeeder.php › blok #7`
- **Isu:** 7 — 🔴 0 · 🟠 7 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 172 | 12:36 | controlled the screen. | oleh sesiapa sahaja yang menguasai corong penyiaran tersebut. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.1×). |
| 177 | 12:55 | That creates a strange situation. | Keadaan ini melahirkan satu bentuk ilusi kepuasan yang halus, di mana kita merasakan diri kita berilmu dan berpengetahuan sedangkan hakikatnya fikiran kita hanyalah sekadar dirangsang, | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 25 patah, EN 5 patah; nisbah 5.0×, median video 1.1×). |
| 180 | 13:11 | Over time, that can make public conversation more emotional, more reactive, and less patient. | Soalan pertama. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 14 patah; nisbah 0.1×, median video 1.1×). |
| 182 | 13:25 | The real danger is not that technology thinks for us. | Soalan kedua. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 10 patah; nisbah 0.2×, median video 1.1×). |
| 184 | 13:33 | And slow thinking is where judgment, humility, and real understanding usually begin. | Soalan ketiga. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 12 patah; nisbah 0.2×, median video 1.1×). |
| 186 | 13:41 | What does the speaker suggest about people's reactions to new technology? | Berikut adalah jawapan bagi ketiga-tiga soalan C2 tadi. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 188 | 13:49 | What is the main concern about algorithms and personalized feeds? | Bagaimanakah keputusan korang tadi? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 10 patah; nisbah 0.4×, median video 1.1×). |

### 23. `olIjQhtDKLY` — Think in English for Beginners \| Easy Listening Practice

- **Kategori:** Listening · **Jumlah baris:** 253 · **Seeder:** `YoutubeVideoSeeder.php › blok #45`
- **Isu:** 7 — 🔴 0 · 🟠 7 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 103 | 04:41 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 126 | 05:35 | Some common phrases are, \\"Could you, would you, can you, and may I? | Beberapa frasa lazim ialah, \\"Could you, would you, can you, dan may I? | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 209 | 10:16 | For example, \\"Could you help me, please? | Contohnya, \\"Could you help me, please? | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |
| 212 | 10:31 | \\"Excuse me.\\" The second word, \\"Would you.\\" Would you. | \\"Excuse me.\\" Perkataan kedua, \\"Would you.\\" Would you. | 🟠 Sederhana | Teks BM kelihatan masih dalam Bahasa Inggeris (banyak perkataan Inggeris). |
| 215 | 10:39 | \\"Would you help me, please? | \\"Would you help me, please? | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 222 | 11:16 | \\"Hi, sorry to bother you. | \\"Hi, sorry to bother you. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 223 | 11:17 | Could you help me find the entrance, please? | Could you help me find the entrance, please? | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |

### 24. `6rXG_fPTbl8` — NEW \| Allah Knows What's in Your Heart, But… \| Mufti Menk - Aberdeen \| 2026

- **Kategori:** Special · **Jumlah baris:** 1099 · **Seeder:** `SpecialVideo5Seeder.php` · **Baris `video_progress_special.md`:** #6
- **Isu:** 6 — 🔴 0 · 🟠 4 · 🔵 2

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 247 | 13:06 | If I didn't open my mouth, I would finish the whole talk regretting that why didn't you say open the windows? | Sekiranya saya tidak bersuara, saya pasti akan menamatkan seluruh ceramah ini dengan rasa kesal mengapa saya tidak meminta agar tingkap dibuka. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 270 | 14:06 | Aberdeen all the time. | Aberdeen. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 4 patah; nisbah 0.2×, median video 1.1×). |
| 500 | 27:19 | Is there a single person that Allah says is mustajabud dawah? | Adakah seseorang itu dikira oleh Allah sebagai mustajabud da'wah | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 870 | 44:19 | I felt good. | Maka saya berasa amat tenang dan lapang dada. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.1×). |
| 900 | 45:35 | This is a masjid it's packed. | Ini rumah Allah dan suasananya terlalu padat dengan jemaah. | 🔵 Rendah | Istilah 'Masjid' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 922 | 46:24 | I just mashallah I delivered what I had to and I went away. | Saya telah menyampaikan apa yang diamanahkan dan kemudian saya beredar dengan tenang. | 🔵 Rendah | Istilah 'Mashallah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 25. `fEif1GIWhFg` — Just One Piece of Advice \| Mufti Menk - Lanarkshire \| 2026

- **Kategori:** Special · **Jumlah baris:** 826 · **Seeder:** `SpecialVideo54Seeder.php` · **Baris `video_progress_special.md`:** #9
- **Isu:** 6 — 🔴 0 · 🟠 5 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 2 | 00:04 | Bismillahir Rahmanir Rahim, alhamdulillah, was-salatu was-salamu 'ala rasulillahi wa 'ala alihi wa sahbihi ajma'in. | Dengan nama Allah Yang Maha Pemurah lagi Maha Penyayang, segala puji bagi Allah, selawat dan salam ke atas Rasulullah, keluarga dan para sahabat baginda sekalian. | 🔵 Rendah | Istilah 'Alhamdulillah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 62 | 03:48 | How do you pronounce it? | Bagaimanakah sebutannya? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |
| 453 | 23:44 | He says, no, there's a I said there's a early morning prayer just before sunrise. | Dia berkata: "Tidak, ada satu solat..." Saya membalas: "Ada solat awal pagi sejurus sebelum matahari terbit iaitu Subuh." | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#454): padanan nombor [1]; tidak sepadan dengan EN baris ini: I. |
| 472 | 24:38 | You never know. | Anda tidak akan pernah tahu rahsia hati orang lain. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 3 patah; nisbah 3.0×, median video 1.0×). |
| 485 | 25:04 | Wallahi I'm impressed. | Demi Allah, saya amat kagum dengan anda semua. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 519 | 26:32 | the day or too short of the day. | atau terlalu pendek. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 8 patah; nisbah 0.4×, median video 1.0×). |

### 26. `Z2CZ8mkECpU` — Slow English Podcast #2 \| Eating, Talking, and Learning Natural English

- **Kategori:** Listening Practice · **Jumlah baris:** 524 · **Seeder:** `YoutubeVideoSeeder.php › blok #10`
- **Isu:** 6 — 🔴 0 · 🟠 6 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 170 | 08:44 | >> Who would have guessed? | >> Dah agak dah. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 197 | 09:50 | >> I don't know. | >> Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 276 | 13:16 | >> Yeah, I don't know. | >> Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 4 patah; nisbah 0.2×, median video 1.0×). |
| 354 | 17:10 | Like >> that you can go to. | Banyak gelanggang yang boleh kita pergi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#353): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 439 | 20:58 | And uh two, I don't know. | Keduanya, entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 6 patah; nisbah 0.3×, median video 1.0×). |
| 470 | 22:27 | >> No, mine rotates. | >> Mana ada, aku punya gambar bertukar-tukar secara automatik. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 3 patah; nisbah 3.0×, median video 1.0×). |

### 27. `H6qiRTJZSu0` — Learn English in Nature \| Think in English

- **Kategori:** Listening · **Jumlah baris:** 739 · **Seeder:** `YoutubeVideoSeeder.php › blok #26`
- **Isu:** 6 — 🔴 0 · 🟠 6 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 73 | 03:51 | They were mad at the zoo for, you know, killing this animal. | Diorang marah kat pihak zoo sebab bunuh haiwan yang tak bersalah tu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#72): padanan neg; tidak sepadan dengan EN baris ini: you, they, because, neg. |
| 139 | 06:32 | >> Have you ever seen that video of like a hippo skeleton? | >> Awak pernah tengok tak video pasal rangka tulang badak air? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#138): padanan neg; tidak sepadan dengan EN baris ini: you, neg. |
| 350 | 15:27 | >> I don't know. | >> Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 388 | 16:39 | Do you think they're happy? | Awak rasa diorang gembira tak? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#389): padanan neg; tidak sepadan dengan EN baris ini: you, they, neg. |
| 639 | 25:23 | That thing ain't surviving nothing. | Gaya lembik macam tu sah-sah takkan dapat bertahan hidup di hutan. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 1.0×). |
| 703 | 28:36 | And then, I would go join the UFC, beat everyone, get a couple hundred million dollars like Conor McGregor, beat everyone | Lepas tu saya pergi sertai kejohanan UFC, kalahkan semua peninju, kaut ratusan juta dolar macam Conor McGregor, belasah semua orang, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#704): padanan people; tidak sepadan dengan EN baris ini: people, nombor [100000000]≠[1000000]. |

### 28. `8qrO6Izwtes` — Real English Listening Practice Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 572 · **Seeder:** `YoutubeVideoSeeder.php › blok #52`
- **Isu:** 6 — 🔴 0 · 🟠 6 · 🔵 0
- 🔀 **Kemungkinan anjakan berterusan:** baris **76–91** (4 baris ditanda; BM sepadan dgn baris SEBELUMNYA)

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 76 | 02:31 | I'd recommend it. | >> tapi manis dan sangat sedap. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#75): padanan but; tidak sepadan dengan EN baris ini: I, but. |
| 81 | 02:41 | Okay. | >> Jadi, kita kena jalan terus sampai ke pintu 72 untuk pertukaran pantas. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#80): padanan we, nombor [72]; tidak sepadan dengan EN baris ini: we. |
| 82 | 02:41 | So, I just searched and it's called a moving walkway or auto walk. | Okey. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 13 patah; nisbah 0.1×, median video 0.9×). |
| 83 | 02:45 | That's the technical term for that platform that just moves as you walk. | Jadi, saya baru cari tadi dan namanya laluan pejalan kaki bergerak (moving walkway atau auto walk). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#82): padanan I; tidak sepadan dengan EN baris ini: I, you. |
| 88 | 02:53 | These doors are closed so that no one could go onto the railway and get hit by the train. | Kat sini dah cukup dekat. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 5 patah, EN 19 patah; nisbah 0.3×, median video 0.9×). |
| 91 | 03:03 | So, we're heading that direction towards Cinchon. | Dan kat atas ni awak boleh nampak arah panduan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#90): padanan you; tidak sepadan dengan EN baris ini: you, we. |

### 29. `uZT3McCJHzQ` — The Ummah Can’t Heal Without This One Thing \| Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 390 · **Seeder:** `SpecialVideo4Seeder.php` · **Baris `video_progress_special.md`:** #5
- **Isu:** 5 — 🔴 0 · 🟠 4 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 92 | 06:27 | were looking for the people who were drunk and there was an accident there just some time before. | dan mereka mencari pemandu mabuk susulan kemalangan yang berlaku di kawasan itu tidak lama sebelumnya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#91): padanan they, neg; tidak sepadan dengan EN baris ini: they, neg, people. |
| 254 | 14:48 | And guess what? | Dan cuba teka apa yang berlaku selepas itu? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 263 | 15:08 | It would have been good if someone came to me and told me, you know what? | Alangkah baiknya jika ada seseorang datang kepada saya dengan sopan dan berkata, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 375 | 22:41 | have left a job at your place simply because of how you spoke to them even though the packet is quite thick mashallah fat | sanggup berhenti kerja daripada syarikat anda hanya kerana cara pertuturan anda yang kasar terhadap mereka, walaupun bayaran gaji yang diterima sangat lumayan dan tebal. | 🔵 Rendah | Istilah 'Mashallah' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 390 | 23:54 | Sallallahu alaihi wasallam Muhammad | Selawat dan salam ke atas junjungan besar Nabi Muhammad SAW. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 4 patah; nisbah 2.5×, median video 1.0×). |

### 30. `1hBMy6NRd98` — LEARN 50 English Action Verbs Through Real Actions

- **Kategori:** Action Verbs · **Jumlah baris:** 623 · **Seeder:** `YoutubeVideoSeeder.php › blok #11`
- **Isu:** 5 — 🔴 0 · 🟠 5 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 305 | 13:40 | >> Actually, you're not even going that fast. | >> Pusingan kau perlahan sangatlah, biar aku tolong pusingkan lagi laju. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#306): padanan I; tidak sepadan dengan EN baris ini: I, neg. |
| 332 | 14:34 | >> [snorts] >> I feel so dizzy right now, too. | >> Aku pun rasa pening juga ni padahal aku duduk situ tak sampai 2 saat pun. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#333): padanan neg, nombor [2]; tidak sepadan dengan EN baris ini: neg. |
| 364 | 16:25 | >> You smelt it, you dealt it? | >> 'You smelt it, you dealt it'? | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |
| 366 | 16:29 | It just means if someone's like, \\\\"Oh, who farted?\\\\" If someone says that, then they are probably the ones that farted. | Maksudnya kalau seseorang tiba-tiba tanya, 'Eh, siapa kentut ni?' Selalunya orang yang mula-mula tegur itulah sebenarnya yang terkentut. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#365): padanan people; tidak sepadan dengan EN baris ini: they, people, tanda tanya. |
| 535 | 25:01 | I unpacked my suitcase. | Saya dah siap punggah semua barang dari beg baju saya. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 4 patah; nisbah 2.5×, median video 1.0×). |

### 31. `EoOkWxc0-j0` — Learn English Naturally With This Easy Vlog

- **Kategori:** Vlog · **Jumlah baris:** 520 · **Seeder:** `YoutubeVideoSeeder.php › blok #23`
- **Isu:** 5 — 🔴 0 · 🟠 5 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 247 | 12:44 | >> [laughter] >> What the hell? | >> [ketawa] >> Kelakar betul. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 304 | 14:46 | It's only 40 It's $2. | Harganya cuma dua dolar. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#305): padanan nombor [2]; tidak sepadan dengan EN baris ini: nombor [2, 40]≠[2]. |
| 329 | 15:22 | And we're looking at souvenirs? | Dan sekarang kami sedang melihat cenderamata. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 350 | 16:00 | I really like them, but I don't know if I can bring them. | Saya memang suka topi tu, cuma tak pasti sama ada muat nak bawa balik. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#351): padanan want; tidak sepadan dengan EN baris ini: I, they, but, want. |
| 365 | 16:35 | >> No, surprise me. | >> Tak tahu, bawa mak ke mana-mana yang sedap. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 3 patah; nisbah 3.0×, median video 1.0×). |

### 32. `cqSSuYojAfY` — Speak With Me and Shadow to Improve Your English

- **Kategori:** Speaking · **Jumlah baris:** 507 · **Seeder:** `YoutubeVideoSeeder.php › blok #47`
- **Isu:** 5 — 🔴 0 · 🟠 4 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 82 | 02:57 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 128 | 04:50 | Recently, they've even introduced an angel tutor, and I especially love her. | Baru-baru ini, mereka juga memperkenalkan tutor 'angel', dan saya sangat sukakannya. | 🔵 Rendah | Istilah 'Malaikat' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |
| 156 | 06:07 | I appreciate the help. | Saya sangat hargai bantuan anda. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#155): padanan you; tidak sepadan dengan EN baris ini: I, you. |
| 274 | 11:51 | I think you got the fire right. | Saya rasa mereka bakar dengan api yang betul. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#275): padanan they; tidak sepadan dengan EN baris ini: I, you, they. |
| 404 | 16:24 | Uh I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 4 patah; nisbah 0.2×, median video 1.0×). |

### 33. `oD1smJjawsA` — If You Understand This Conversation, Your English Is Great

- **Kategori:** Speaking · **Jumlah baris:** 732 · **Seeder:** `YoutubeVideoSeeder.php › blok #51`
- **Isu:** 5 — 🔴 0 · 🟠 5 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 50 | 01:58 | not going to say anything else, cuz I'm going to Shoot and find out, you know? | tak nak bocorkan dulu, korang dengar dan nilai sendiri nanti. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 179 | 06:44 | >> bad about myself. | >> rasa bersalah pada diri sendiri kalau leka. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 7 patah, EN 3 patah; nisbah 2.3×, median video 0.9×). |
| 186 | 06:59 | >> like you could still sleep on those, though. | >> tapi atas kerusi macam ni pun orang boleh tidur lagi sebenarnya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#185): padanan but, people; tidak sepadan dengan EN baris ini: you, but, people. |
| 212 | 08:36 | Yeah, so for my major, right? | Ya, jadi untuk jurusan pengajian saya... | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 325 | 12:45 | Let me just Let me just have a quick look see. | Biar saya tengok sekejap. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 4 patah, EN 11 patah; nisbah 0.4×, median video 0.9×). |

### 34. `wtPMWMB1F20` — Learn English Naturally with this Comprehensible Input Vlog

- **Kategori:** Vlog · **Jumlah baris:** 443 · **Seeder:** `YoutubeVideoSeeder.php › blok #32`
- **Isu:** 4 — 🔴 0 · 🟠 3 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 98 | 04:43 | I also like that Akiflow brings everything together with its universal inbox. | Saya juga suka Akiflow menggabungkan segalanya dalam satu peti masuk universal. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#99): padanan nombor [1]; tidak sepadan dengan EN baris ini: I. |
| 107 | 05:23 | >> So, you can see this area is very crowded, very crowded. | >> Jadi korang boleh nampak kawasan ni sangat padat, sesak dengan orang ramai. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#108): padanan people; tidak sepadan dengan EN baris ini: you, people. |
| 137 | 06:46 | >> Was the Dutch. | >> Belanda. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 220 | 09:43 | If I'm in Canada, I like to get Mary Brown's. | Kalau saya kat Kanada, saya suka makan Mary Brown's. | 🔵 Rendah | Istilah 'Maryam' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 35. `VtWeP6InJGk` — Think in English Faster \| Intermediate/Advanced

- **Kategori:** Listening · **Jumlah baris:** 395 · **Seeder:** `YoutubeVideoSeeder.php › blok #46`
- **Isu:** 4 — 🔴 0 · 🟠 4 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 63 | 02:30 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 119 | 04:30 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 270 | 10:03 | is what they look like. | inilah rupanya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |
| 285 | 10:46 | Cross the road, go across the road, or go through the road? | Cross the road, go across the road, atau go through the road? | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |

### 36. `pStPM6rMj10` — The Easiest Way to Learn Real English Naturally

- **Kategori:** Speaking · **Jumlah baris:** 660 · **Seeder:** `YoutubeVideoSeeder.php › blok #59`
- **Isu:** 4 — 🔴 0 · 🟠 4 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 177 | 05:39 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 381 | 12:44 | So, you guys know the drill. | Jadi, korang dah tahu rutin kita kan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#382): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 440 | 14:18 | >> Usually you get like a half and half one. | Biasanya korang boleh pilih gabungan dua perisa berbeza (separuh-separuh). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#441): padanan nombor [2]; tidak sepadan dengan EN baris ini: you, nombor [1]≠[2]. |
| 490 | 15:47 | >> I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |

### 37. `GnjL3s7p3Yw` — Learn Real English Naturally \| Comprehensible Input Method

- **Kategori:** Listening · **Jumlah baris:** 234 · **Seeder:** `YoutubeVideoSeeder.php › blok #68`
- **Isu:** 4 — 🔴 0 · 🟠 4 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 10 | 00:39 | in the winter you have to be careful or you might | pada musim sejuk korang kena berhati-hati, kalau tak korang mungkin | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#9): padanan neg; tidak sepadan dengan EN baris ini: you, neg. |
| 39 | 03:01 | straight Oh, we have to sing O Canada. O Canada | Lagu O Canada. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 10 patah; nisbah 0.3×, median video 1.0×). |
| 172 | 12:29 | locals say. We'll have to come back when there's | Kita kena datang balik bila orang tak ramai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#173): padanan people; tidak sepadan dengan EN baris ini: we, neg, people. |
| 173 | 12:32 | less less people. It's just | sangat nanti. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |

### 38. `PYbU9cRrtFc` — NEW \| Why Make Peace? Resolving your Disputes - Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 482 · **Seeder:** `SpecialVideo51Seeder.php` · **Baris `video_progress_special.md`:** #1
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 85 | 05:28 | to to be divorced from them. | tatkala anda telah bercerai dengannya. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#86): padanan you; tidak sepadan dengan EN baris ini: you, they. |
| 108 | 06:44 | So then they start saying, no, do you know what? | Lalu mulalah timbul tuduhan: 'Awak tahu tak, sebenarnya | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 392 | 21:18 | That guy says, you know what? | Lalu orang perantara itu memberitahu: 'Tahu tak, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 39. `bxQEtrhjuXo` — Don't Lose Faith \| Mufti Menk - Dundee \| 2026

- **Kategori:** Special · **Jumlah baris:** 805 · **Seeder:** `SpecialVideo52Seeder.php` · **Baris `video_progress_special.md`:** #7
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 238 | 13:29 | You know what, this Ramadan we're going to go to Makkah because you know, hey, it's a summer and you know what? | Tahukah kamu, Ramadan kali ini kita akan ke Makkah kerana waktu ini musim panas, dan putaran | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 416 | 24:45 | I tell you what, if someone said, "You know what? | Saya beritahu kalian, jika seseorang berkata: Tahukah kamu, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 528 | 31:01 | You depart it becomes aar | Kamu telah meninggal dunia, ia akan menjadi amal jariah yang berterusan pahalanya. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 1.0×). |

### 40. `UGCfxQCA93w` — Is Roberto Carlos Muslim? \| Mufti Menk - Deswbury \| 2026

- **Kategori:** Special · **Jumlah baris:** 512 · **Seeder:** `SpecialVideo56Seeder.php` · **Baris `video_progress_special.md`:** #11
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 19 | 00:39 | Was it true? | Betulkah? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 0.9×). |
| 201 | 12:11 | They say that guy is like this. | Mereka kata orang itu begini dan begitu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#202): padanan people; tidak sepadan dengan EN baris ini: they, people. |
| 490 | 28:50 | As-salamu alaykum. | Assalamu'alaikum. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 0.9×). |

### 41. `vPJvf9-RklY` — NEW \| Don't yell at people! - Mufti Menk in Sheffield - Full Lecture

- **Kategori:** Special · **Jumlah baris:** 302 · **Seeder:** `SpecialVideo95Seeder.php` · **Baris `video_progress_special.md`:** #36
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 44 | 06:07 | know, someone you've met, someone who has a connection with you, someone who feels they need to visit you. That's who will come. So when you have a | pintu? Tidak, seseorang yang kamu kenal, seseorang yang mempunyai hubungan dengan kamu, seseorang yang merasakan dia perlu mengunjungi kamu. Itulah yang akan datang. Jadi apabila kamu mempunyai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#43): padanan neg; tidak sepadan dengan EN baris ini: they, neg, tanda tanya. |
| 250 | 36:05 | you try applying here there I'm sure you'll get this one that you know what after 3 weeks he'll get a job when he gets a job what happened you are his friend then you can say brother when you | mencuba memohon di sini dan di sana, saya yakin kamu akan mendapat yang ini, kamu tahu apa selepas 3 minggu dia akan mendapat pekerjaan, apabila dia mendapat pekerjaan apa yang berlaku? Kamu adalah kawannya, kemudian kamu boleh berkata wahai saudara apabila kamu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#249): padanan nombor [3]; tidak sepadan dengan EN baris ini: nombor [1, 3]≠[3], tanda tanya. |
| 299 | 42:01 | Even the uncle outside by the glass there wearing glasses sitting at the back there with the white in the corner there. We see him. I can see you guys. I see the guys at the top there. The guys here on this side here as well. | Bahkan bapa saudara di luar di tepi kaca itu yang memakai cermin mata, duduk di belakang sana dengan pakaian putih di sudut itu. Kami melihatnya. Saya boleh melihat kamu semua. Saya melihat orang-orang di tingkat atas sana. Orang-orang di sebelah sini juga. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#298): padanan people; tidak sepadan dengan EN baris ini: I, we, people. |

### 42. `mNzj1eABGB0` — Daily Life English You Can Actually Understand

- **Kategori:** Beginner · **Jumlah baris:** 440 · **Seeder:** `YoutubeVideoSeeder.php › blok #2`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 282 | 15:22 | It's probably boring for you guys. | Mesti korang rasa bosan tengok saya mengemas. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#281): padanan I; tidak sepadan dengan EN baris ini: I, you. |
| 362 | 19:17 | >> It's kimbap cuz it's >> What are they in the comments fighting over that? | >> Ni kimbap sebab ia... >> Nanti mesti ada orang bertekak kat ruangan komen pasal benda ni! | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 427 | 21:59 | Are you a homebody? | Adakah korang pun seorang yang suka lepak rumah (homebody)? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 4 patah; nisbah 2.2×, median video 0.9×). |

### 43. `X3DKySerzZQ` — A Day Shopping in English \| Comprehensible Input Vlog

- **Kategori:** Comprehensible Input · **Jumlah baris:** 457 · **Seeder:** `YoutubeVideoSeeder.php › blok #18`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 125 | 05:22 | I'm being honest. | Sejujurnya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 133 | 05:36 | If they are discounted, I'm interested in buying a scarf. | Kalau ada diskaun, saya berminat nak beli selendang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#132): padanan want; tidak sepadan dengan EN baris ini: they, want. |
| 414 | 16:22 | >> What about the buildings were cold? | >> Bangunan di sini pun sejuk sangat. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 44. `rzFS6eqyepw` — LEARN ENGLISH the Easy Way (Comprehensible input)

- **Kategori:** Comprehensible Input · **Jumlah baris:** 573 · **Seeder:** `YoutubeVideoSeeder.php › blok #19`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 101 | 06:30 | Real speaking practice anytime, anywhere. | Latihan pertuturan sebenar pada bila-bila masa dan di mana jua. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 5 patah; nisbah 2.2×, median video 0.9×). |
| 244 | 13:20 | What is the name of it? | Apakah namanya? | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 6 patah; nisbah 0.3×, median video 0.9×). |
| 327 | 16:40 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 0.9×). |

### 45. `md8u7i__omo` — Learn English NATURALLY With My Daily Routine

- **Kategori:** Vlog · **Jumlah baris:** 492 · **Seeder:** `YoutubeVideoSeeder.php › blok #21`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 143 | 08:14 | \\"How do you do that?\\" >> I think you I think you just get used to it. | \\"Macam mana mereka tahan?\\" >> Rasanya orang kat sini dah terbiasa dengan cuaca macam tu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#142): padanan people; tidak sepadan dengan EN baris ini: I, you, they, people, tanda tanya. |
| 223 | 13:20 | The thing with powder is you have to put it just a little bit in or else you will get some white streaks on your clothing. | Masalah sabun serbuk ni, kita kena letak sikit je kalau tak nanti ada kesan tompok putih berbelang pada baju. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#222): padanan we; tidak sepadan dengan EN baris ini: you, we, neg. |
| 433 | 23:52 | So, we're like, \\"Okay, we'll just go for this one.\\" But, I think now we'll order lunch, have lunch, and also order groceries. | Jadi kami terus setuju ambil rumah ini. Tapi sekarang kami nak pesan makan tengah hari, makan, dan pesan barang dapur. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#432): padanan want; tidak sepadan dengan EN baris ini: I, want. |

### 46. `dgQZx_ctsYc` — Learn 21 English Slang Words Native Speakers ACTUALLY Use

- **Kategori:** Listening · **Jumlah baris:** 235 · **Seeder:** `YoutubeVideoSeeder.php › blok #27`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 11 | 00:52 | Let him cook. | Biar dia tunjuk bakat dia (Let him cook). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.1×). |
| 160 | 09:16 | Let him cook. | Biar dia tunjuk bakat / Bagi dia ruang (Let him cook). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 3 patah; nisbah 3.3×, median video 1.1×). |
| 164 | 09:29 | Let him cook. | Biar dia buat hal dia (Let him cook). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.1×). |

### 47. `RRf3zJR872g` — City Streets English Practice \| Pronunciation & Vocabulary Vlog

- **Kategori:** Vlog · **Jumlah baris:** 675 · **Seeder:** `YoutubeVideoSeeder.php › blok #30`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 222 | 08:15 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 522 | 18:42 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 652 | 24:12 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |

### 48. `DZP5ZL-JxSQ` — Speak English Naturally With Me \| Easy Comprehensible Input Vlog

- **Kategori:** Vlog · **Jumlah baris:** 367 · **Seeder:** `YoutubeVideoSeeder.php › blok #34`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 122 | 06:22 | >> I don't know. | >> Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 126 | 06:26 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 220 | 11:23 | We came here at night yesterday and the day before and this place was really crowded. | Kami datang sini waktu malam semalam dan kelmarin, tempat ni memang tersangat padat dengan orang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#221): padanan people; tidak sepadan dengan EN baris ini: we, people. |

### 49. `8BZG12uRcMc` — How to Start Thinking in English \| A1-B2 Beginner Practice

- **Kategori:** Speaking Practice · **Jumlah baris:** 274 · **Seeder:** `YoutubeVideoSeeder.php › blok #36`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 31 | 02:28 | I'm okay either way. | Bagi saya, ada anak atau tidak, dua-dua saya okay. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 4 patah; nisbah 2.5×, median video 1.0×). |
| 45 | 03:15 | Women regret it later.\\" I kept brushing it off hoping it would fade. | Nanti wanita akan menyesal bila dah terlambat.' Saya cuba buat tak endah dengan harapan ibu akan berhenti sendiri. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#44): padanan neg; tidak sepadan dengan EN baris ini: I, neg. |
| 64 | 04:45 | My mom hasn't been eating well, and mentioned she wants to move out. | Ibu saya hilang selera makan, dan menyatakan hasrat untuk berpindah keluar. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#65): padanan I; tidak sepadan dengan EN baris ini: I, neg, want. |

### 50. `e0H-nCR3ypo` — Real-Life English Stories From Native Speakers \| A1–B2 Listening Practice

- **Kategori:** Stories · **Jumlah baris:** 243 · **Seeder:** `YoutubeVideoSeeder.php › blok #39`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 105 | 08:30 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 0.9×). |
| 126 | 10:01 | I hope this guy isn't like clueless and doesn't like say any really personal stories that they would obviously not want other | Saya harap lelaki ini tak lurus bendul sangat sampai terlepas cakap kisah-kisah peribadi yang orang lain tentu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#127): padanan people; tidak sepadan dengan EN baris ini: I, they, want, people. |
| 188 | 15:04 | wedding so she could tear it apart and take the lace off it and do with the dress as she wanted for her wedding and it broke | majlis saya supaya sepupu itu boleh rombak semula, tanggalkan renda dan buat gaun ikut seleranya untuk majlisnya nanti, dan itu meremukkan hati | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#187): padanan I; tidak sepadan dengan EN baris ini: I, want. |

### 51. `9Ca1P0xuytw` — Slow English Podcast #3 \| My trip to Thailand

- **Kategori:** Listening · **Jumlah baris:** 443 · **Seeder:** `YoutubeVideoSeeder.php › blok #53`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 43 | 03:21 | Once we checked into our hotel, we went to the 711. | Sebaik sahaja kami daftar masuk hotel, kami terus pergi ke 7-Eleven. | 🟠 Sederhana | Nombor EN [711] tiada dalam nombor BM [7]. |
| 199 | 13:00 | So it was very hard to walk across the bridge cuz the path was very narrow, right? | Jadi sangat sukar nak jalan seberang jambatan sebab laluan pejalan kaki agak sempit. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 355 | 23:01 | And then you know the the middle part of it was chocolate chip, a chocolate chip cookie. | Dan bahagian tengahnya kuki cip coklat. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 6 patah, EN 17 patah; nisbah 0.4×, median video 0.9×). |

### 52. `K7ek9sYHV8U` — Learn English Naturally with Real-Life Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 413 · **Seeder:** `YoutubeVideoSeeder.php › blok #66`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 30 | 01:01 | I'll take the 12 for that one. | Saya ambil yang saiz 12 auns untuk yang tu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#29): padanan nombor [12]; tidak sepadan dengan EN baris ini: I, nombor [1, 12]≠[12]. |
| 121 | 05:04 | Real speaking practice anytime, anywhere. | Latihan bertutur yang sebenar pada bila-bila masa dan di mana-mana saja. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 13 patah, EN 5 patah; nisbah 2.6×, median video 1.0×). |
| 319 | 14:40 | So, this is the bridge or this is the bridge. | Ini jambatan. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 10 patah; nisbah 0.2×, median video 1.0×). |

### 53. `bcuJw0fgNxo` — LEARN ENGLISH naturally while exploring the city

- **Kategori:** Listening · **Jumlah baris:** 212 · **Seeder:** `YoutubeVideoSeeder.php › blok #97`
- **Isu:** 3 — 🔴 0 · 🟠 3 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 7 | 00:28 | sleep early because I'm arriving Kito at 300 a.m. which is very early. So, I want | tidur awal kerana saya akan tiba di Quito pada jam 3:00 pagi iaitu sangat awal. Jadi saya nak | 🟠 Sederhana | Nombor EN [300] tiada dalam nombor BM [0, 3]. |
| 23 | 01:47 | out. Yesterday, it was raining in Quanka. Today in Kito, it's sunny. I got | luar. Semalam hujan turun di Cuenca, tapi hari ini di Quito cuacanya panas berseri. Saya sampai | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#22): padanan but; tidak sepadan dengan EN baris ini: I, but. |
| 79 | 06:03 | going to the mall and you can see in the park and stuff. So, let's go. This is | pergi ke pusat beli-belah, melawat taman dan sebagainya. Jom kita pergi! Ini | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#78): padanan we; tidak sepadan dengan EN baris ini: you, we. |

### 54. `Ivb_Nnop4xs` — NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Light Upon Light - Tanzania 2026

- **Kategori:** Special · **Jumlah baris:** 472 · **Seeder:** `SpecialVideo2Seeder.php` · **Baris `video_progress_special.md`:** #3
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 12 | 01:11 | children. If it is a charity with someone whom | anak-anak anda. Jika dengan orang yang tiada | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#13): padanan you, neg; tidak sepadan dengan EN baris ini: you, neg, people. |
| 91 | 07:22 | security. Learn to respect each other, Muslim or non-Muslim. Learn to honor | keselamatan diri anda sendiri. Belajarlah saling menghormati, sama ada sesama Muslim atau bukan Muslim. Belajarlah memuliakan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#92): padanan you, neg; tidak sepadan dengan EN baris ini: you, neg. |

### 55. `wMEbaeg69sE` — You're Not Racist...Right? \| Mufti Menk \| Ramadan 2025

- **Kategori:** Special · **Jumlah baris:** 138 · **Seeder:** `SpecialVideo82Seeder.php` · **Baris `video_progress_special.md`:** #53
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 25 | 03:30 | of the primary signs of Allah, let's listen to the verse. | satu tanda utama Allah, mari kita dengar ayat itu. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#24): padanan we, nombor [1]; tidak sepadan dengan EN baris ini: we. |
| 65 | 09:36 | poor, it's connected to both. On one hand, it's wealth. You are giving for the sake of Allah. I'm fulfilling the right of Allah. But the poor man also | orang miskin, ia berkaitan dengan kedua-duanya. Di satu pihak, ia adalah harta. Anda memberi kerana Allah. Saya memenuhi hak Allah. Tetapi orang miskin juga | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#66): padanan because, people; tidak sepadan dengan EN baris ini: I, you, because, people, nombor [1]≠[1, 2]. |

### 56. `Cnc5FPFtUgc` — The Call to Goodness \| Jumuah Khutbah in Kuala Lumpur at IIUM 🇲🇾 \| Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 172 · **Seeder:** `SpecialVideo83Seeder.php` · **Baris `video_progress_special.md`:** #19
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 108 | 13:02 | That is Allah. So don't worry about this world. It's temporary. If you're going through a challenge, inshallah, tomorrow will be a better day. That's the way | Itulah Allah. Jadi jangan risau tentang dunia ini. Ia sementara. Jika anda sedang melalui satu cabaran, insya Allah, esok akan menjadi hari yang lebih baik. Begitulah cara | 🟠 Sederhana | Masa mula (782.0s) bertindih dengan baris sebelumnya (tamat 782.2s). |
| 169 | 20:40 | of the um | ummah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 0.9×). |

### 57. `Fsy2AQYlvS8` — How Hardship Comes With Ease! \| Mufti Menk \| London - Excel 02

- **Kategori:** Special · **Jumlah baris:** 310 · **Seeder:** `SpecialVideo96Seeder.php` · **Baris `video_progress_special.md`:** #23
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 41 | 06:05 | They might even try to block it and stop it. And they might do something out of jealousy that will result in your downfall. So be careful. As much as the | Mereka mungkin cuba menyekat dan menghentikannya. Dan mereka mungkin melakukan sesuatu kerana cemburu yang akan menyebabkan kejatuhanmu. Jadi berhati-hatilah. Sebanyak mana pun | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#42): padanan because; tidak sepadan dengan EN baris ini: you, because. |
| 122 | 17:43 | And the point of shan making someone forget is a very interesting point. I've spoken about it quite a lot recently to | Dan perkara tentang syaitan membuatkan seseorang lupa adalah perkara yang sangat menarik. Saya telah banyak membincangkannya baru-baru ini | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#121): padanan istilah Syaitan; tidak sepadan dengan EN baris ini: I. |

### 58. `G5R5a3e6SsM` — NEW\| Preparing for The Scales of Justice \| Mufti Menk \| Belfast

- **Kategori:** Special · **Jumlah baris:** 319 · **Seeder:** `SpecialVideo97Seeder.php` · **Baris `video_progress_special.md`:** #26
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 172 | 25:00 | It's sitting on a balance and guess what? You are hoping that there is a small deed that can actually come and tip it. We make it 5149. Wow, we done. | Ia duduk seimbang dan teka apa? Kamu berharap ada amalan kecil yang boleh datang dan mencondongkannya. Kita jadikannya 51/49. Wah, kita berjaya. | 🟠 Sederhana | Nombor EN [5149] tiada dalam nombor BM [49, 51]. |
| 210 | 30:57 | hopelessness. The world is filled with so much of hate and so much of negativity. We need the positivity. And | saya. Dunia ini dipenuhi begitu banyak kebencian dan begitu banyak perkara negatif. Kita memerlukan positif. Dan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#209): padanan I; tidak sepadan dengan EN baris ini: I, we. |

### 59. `QRl7Qw5ecFQ` — NEW \| MAGIC! Protection & Cure - Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 174 · **Seeder:** `SpecialVideo106Seeder.php` · **Baris `video_progress_special.md`:** #45
- **Isu:** 2 — 🔴 0 · 🟠 1 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 29 | 04:23 | You find innocent children suffering. | Kamu dapati kanak-kanak tidak berdosa menderita. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#28): padanan neg; tidak sepadan dengan EN baris ini: you, neg. |
| 142 | 19:52 | Allah. In fact, the same verses speaking about magic in the Quran Bakar say that in fact they are harming | Allah. Malah, ayat-ayat yang sama tentang sihir dalam Surah Al-Baqarah menyatakan bahawa sebenarnya mereka mencederakan diri mereka sendiri. | 🔵 Rendah | Istilah 'Quran' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 60. `Zqg_ft2CSk4` — Solve Your Problems by Going Back to Basics - Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 193 · **Seeder:** `SpecialVideo108Seeder.php` · **Baris `video_progress_special.md`:** #14
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 19 | 02:38 | are getting rewarded for killing others on a game or a PlayStation. Maybe those games need to be banned or maybe those | mendapat ganjaran kerana membunuh orang lain dalam permainan atau PlayStation. Mungkin permainan itu perlu diharamkan, atau mungkin mereka | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#18): padanan they, people; tidak sepadan dengan EN baris ini: they, because, people. |
| 30 | 04:08 | And that is the correct answer. I want paradise. You want paradise. We are trained and taught that you know what? | Dan itulah jawapan yang betul. Saya mahu syurga. Anda mahu syurga. Kita dilatih dan diajar, tahukah anda, | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 61. `mworzi0jO_Y` — Listen and Speak With a Natural Street Conversation

- **Kategori:** Listening Practice · **Jumlah baris:** 573 · **Seeder:** `YoutubeVideoSeeder.php › blok #9`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 428 | 15:44 | >> Well, I was going to take I won't take anymore. | >> Mak nak minum sikit je lagi, lepas tu bagi dekat awak balik. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#427): padanan you, want; tidak sepadan dengan EN baris ini: I, you, neg, want. |
| 461 | 17:09 | You can't just like dust it off, you know? | Bukan boleh tepuk-tepuk kibas macam tu je. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 62. `Zwo8vnqkQeE` — LEARN ENGLISH While Walking Outside \| Comprehensible Input

- **Kategori:** Comprehensible Input · **Jumlah baris:** 340 · **Seeder:** `YoutubeVideoSeeder.php › blok #13`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 102 | 05:18 | I always, I usually, I sometimes, I never. | I always, I usually, I sometimes, I never. | 🟠 Sederhana | Teks BM sama dengan teks EN (mungkin belum diterjemah). |
| 141 | 07:20 | >> I'd say their movements are erratic. | >> Saya akan kata pergerakan mereka tidak menentu (erratic). | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#142): padanan neg; tidak sepadan dengan EN baris ini: I, neg. |

### 63. `tvJEkq8IORg` — LEARN ENGLISH \| Think in English With This Easy Vlog

- **Kategori:** Vlog · **Jumlah baris:** 474 · **Seeder:** `YoutubeVideoSeeder.php › blok #22`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 286 | 10:24 | >> Facts, I'm hungry. | >> Betul sangat tu, perut saya pun dah lapar. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |
| 464 | 17:52 | I guess let's go around the temple. | Mari kita berjalan mengelilingi kuil ini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#463): padanan we; tidak sepadan dengan EN baris ini: I, we. |

### 64. `9A5220m-u2c` — A Day in Indonesia \| Comprehensible Input Vlog #73

- **Kategori:** Vlog · **Jumlah baris:** 372 · **Seeder:** `YoutubeVideoSeeder.php › blok #24`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 239 | 10:24 | And then they didn't really change at all. | Lepas tu power mata aku takde ubah apa-apa sangat. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#238): padanan I; tidak sepadan dengan EN baris ini: I, they, neg. |
| 340 | 15:53 | >> Got to be rough being blind here, though, cuz once we get to the end, where are you going to go? | >> Tapi mesti susah jadi orang buta kat sini, sebab bila sampai hujung jalan, nak pergi mana pula? | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#339): padanan people; tidak sepadan dengan EN baris ini: you, we, but, because, want, people. |

### 65. `Ia7BLZgz9ho` — Start Thinking in English With This Vlog \| Vlog #72

- **Kategori:** Listening · **Jumlah baris:** 503 · **Seeder:** `YoutubeVideoSeeder.php › blok #25`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 311 | 12:05 | And now, let's show you guys the view. | Dan sekarang, jom kita tunjukkan pemandangan luar kepada korang. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#312): padanan we; tidak sepadan dengan EN baris ini: you, we. |
| 460 | 17:47 | Isn't that weird? | Pelik juga kan ada bahasa Sepanyol kat sini? | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 8 patah, EN 3 patah; nisbah 2.7×, median video 1.0×). |

### 66. `SK0bkQXyTj8` — Easy English Shadowing Copy Me and Speak Better

- **Kategori:** Speaking · **Jumlah baris:** 546 · **Seeder:** `YoutubeVideoSeeder.php › blok #50`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 118 | 07:12 | How would you describe this? | Macam mana korang akan gambarkan keadaan | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |
| 465 | 22:54 | >> Maybe if you mess with them, they'll mess with you, but if you just leave them alone, then they'll leave you alone. | >> Mungkin kalau kita usik dorang baru dorang balas, tapi kalau kita tak kacau, dorang pun takkan kacau kita. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#464): padanan we; tidak sepadan dengan EN baris ini: you, we, they, neg. |

### 67. `NW-n7gNBBEk` — Speak Along Real Life English Comprehensible Input

- **Kategori:** Speaking · **Jumlah baris:** 430 · **Seeder:** `YoutubeVideoSeeder.php › blok #56`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 29 | 01:14 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |
| 295 | 10:06 | That's how you say cheese in uh >> Oh, is it >> like when you know how people say cheese for the camera? | Macam tulah cara orang Korea sebut cheese masa bergambar. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 68. `R0BaGXVG29o` — Speak English With Me Real-Life Comprehensible Input

- **Kategori:** Speaking · **Jumlah baris:** 435 · **Seeder:** `YoutubeVideoSeeder.php › blok #57`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 133 | 06:32 | So, really grateful for that. | Jadi kami sangat-sangat berterima kasih atas layanan mereka. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#132): padanan we, they; tidak sepadan dengan EN baris ini: we, they. |
| 290 | 10:49 | I don't know. | Entahlah. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 1 patah, EN 3 patah; nisbah 0.3×, median video 1.0×). |

### 69. `b9OVPcW1gfY` — Slow English Podcast #1 \| Listen and learn clear, slow, natural English

- **Kategori:** Listening · **Jumlah baris:** 158 · **Seeder:** `YoutubeVideoSeeder.php › blok #58`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 8 | 00:37 | And we arrived in Bangkok at 400 p.m. | Dan kami tiba di Bangkok pada jam 4:00 petang. | 🟠 Sederhana | Nombor EN [400] tiada dalam nombor BM [0, 4]. |
| 123 | 10:02 | and we arrived in Bangkok at 400 p.m. | dan kami tiba di Bangkok pada jam 4:00 petang. | 🟠 Sederhana | Nombor EN [400] tiada dalam nombor BM [0, 4]. |

### 70. `N3UPBztxcUo` — Speak English With Me While I Pack

- **Kategori:** Speaking · **Jumlah baris:** 306 · **Seeder:** `YoutubeVideoSeeder.php › blok #62`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 147 | 08:23 | So, I'm eyeballing it. | Jadi aku agak-agak je sukatan dia guna mata kasar (eyeball it). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 4 patah; nisbah 3.0×, median video 1.0×). |
| 299 | 16:22 | so much and it was just like dangling. | sampai terkoyak isi. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 3 patah, EN 8 patah; nisbah 0.4×, median video 1.0×). |

### 71. `CKfziSGU2-E` — Learn English Naturally Around The House With Comprehensible Input

- **Kategori:** Speaking · **Jumlah baris:** 449 · **Seeder:** `YoutubeVideoSeeder.php › blok #63`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 94 | 04:05 | I'm letting the bike idle. | Aku biarkan motor ni melahu tanpa jalan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#95): padanan neg; tidak sepadan dengan EN baris ini: I, neg. |
| 263 | 12:45 | Now, let's go inside the house and teach you guys some more words. | Sekarang jom kita masuk dalam rumah dan ajar korang beberapa perkataan lagi. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#262): padanan we; tidak sepadan dengan EN baris ini: you, we. |

### 72. `q29Gn4gQfxE` — Intermediate English Listening Practice (Comprehensible Input)

- **Kategori:** Listening · **Jumlah baris:** 169 · **Seeder:** `YoutubeVideoSeeder.php › blok #71`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 85 | 06:04 | Oh, man. What do you know about that? Me eating a cinnamon bun, then fudge, then | Wah sedapnya. Tengoklah apa aku buat ni. Mula-mula makan roti kayu manis, lepas tu manisan fuj, lepas tu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#86): padanan I; tidak sepadan dengan EN baris ini: I, you. |
| 90 | 06:23 | [Music] No, it's perfect. | Tak payah tambah apa-apa, rasa dia dah cukup sempurna. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 4 patah; nisbah 2.5×, median video 1.0×). |

### 73. `0y4-1WIvDrI` — Intermediate English \| Live a Week in Canada & Learn English

- **Kategori:** Listening · **Jumlah baris:** 263 · **Seeder:** `YoutubeVideoSeeder.php › blok #76`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 139 | 11:30 | Cats usually don't respond when you call their name, unlike dogs. That's why | Kucing biasanya tak menyahut bila kita panggil namanya, tak macam anjing. Sebab itulah | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#140): padanan we; tidak sepadan dengan EN baris ini: you, we, they, because. |
| 205 | 16:55 | And look at that. $753 for all this, | Tengoklah tu. Cuma $7.53 untuk semua hidangan ini, | 🟠 Sederhana | Nombor EN [753] tiada dalam nombor BM [7, 53]. |

### 74. `YCT3FcRnmSA` — Learn English in Nature w/ comprehensible input

- **Kategori:** Listening · **Jumlah baris:** 204 · **Seeder:** `YoutubeVideoSeeder.php › blok #92`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 81 | 07:38 | Future I'm walking down. | Bentuk masa hadapan (future). Sekarang saya sedang berjalan turun, | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 4 patah; nisbah 2.2×, median video 0.9×). |
| 164 | 14:42 | where would it be? Uh, probably somewhere in Asia. I like Asia a lot. I | kat mana kau nak tinggal? Mungkin suatu tempat di Asia. Aku memang suka Asia, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#163): padanan you; tidak sepadan dengan EN baris ini: I, you, want, tanda tanya. |

### 75. `FpntqqyI-R0` — Learn English (EASY) with My Morning Routine

- **Kategori:** Listening · **Jumlah baris:** 102 · **Seeder:** `YoutubeVideoSeeder.php › blok #98`
- **Isu:** 2 — 🔴 0 · 🟠 2 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 5 | 00:25 | washroom. Toilet. Toilet seat, toilet cover. | bilik air saya. Mangkuk tandas (toilet). Tempat duduk tandas (toilet seat), penutup mangkuk tandas (toilet cover). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 16 patah, EN 6 patah; nisbah 2.7×, median video 0.9×). |
| 63 | 05:52 | contacts. Okay, guys, let's show you some stuff | kanta lekap. Baiklah kawan-kawan, mari saya tunjukkan beberapa barang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#64): padanan I; tidak sepadan dengan EN baris ini: I, you. |

### 76. `0h77QfCMaBM` — You Pay For What You Say - Mufti Menk \| 2014

- **Kategori:** Special · **Jumlah baris:** 207 · **Seeder:** `SpecialVideo57Seeder.php` · **Baris `video_progress_special.md`:** #12
- **Isu:** 1 — 🔴 0 · 🟠 0 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 189 | 26:30 | And then one card it's called hadith will be one card will fall out of one of the files 99 files from east to west. | Kemudian satu kad, ia dipanggil kad syahadah, satu kad akan terjatuh daripada salah satu daripada 99 fail dari timur ke barat itu. | 🔵 Rendah | Istilah 'Hadis' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 77. `Kvk-9ZjG8Ug` — Agree to Disagree \| Mufti Menk \| Birmingham 2026

- **Kategori:** Special · **Jumlah baris:** 158 · **Seeder:** `SpecialVideo84Seeder.php` · **Baris `video_progress_special.md`:** #21
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 14 | 02:07 | is known as They both come after a huge pillar of | dikenali sebagai Aidiladha. Kedua-duanya datang selepas satu rukun Islam yang besar. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#13): padanan nombor [1, 2], istilah Raya/Eid; tidak sepadan dengan EN baris ini: they. |

### 78. `k65lzGUI1M0` — NEW \| The disease of I'M BETTER THAN HIM - Mufti Menk in Cardiff

- **Kategori:** Special · **Jumlah baris:** 238 · **Seeder:** `SpecialVideo85Seeder.php` · **Baris `video_progress_special.md`:** #34
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 88 | 12:23 | So, every one of you has been conned conned in what way? Because why would I need your 50 if I knew how to make 5,000 | Jadi, setiap seorang daripada anda telah ditipu, ditipu dengan cara apa? Kerana mengapa saya perlu wang 50 anda jika saya tahu bagaimana membuat 5,000 | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#87): padanan nombor [50, 5000]; tidak sepadan dengan EN baris ini: nombor [1, 50, 5000]≠[50, 5000], tanda tanya. |

### 79. `zaPQFLFyCPU` — If your Heart is broken listen to this message! Mufti Menk

- **Kategori:** Special · **Jumlah baris:** 165 · **Seeder:** `SpecialVideo89Seeder.php` · **Baris `video_progress_special.md`:** #55
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 80 | 11:31 | Another way of mending your heart. Help those who are in trouble and in need and Allah will help you. | Satu lagi cara memulihkan hati anda: tolonglah mereka yang dalam kesusahan dan kesusahan, dan Allah akan menolong anda. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#81): padanan they, nombor [1]; tidak sepadan dengan EN baris ini: they. |

### 80. `Gm4VfyGL5ic` — NEW \| They Deceived You \| The Age of AI \| Mufti Menk \| Leeds

- **Kategori:** Special · **Jumlah baris:** 248 · **Seeder:** `SpecialVideo93Seeder.php` · **Baris `video_progress_special.md`:** #25
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 131 | 17:28 | camels up to 10 generations. We do not know our own lineage up to 10 generations. Any one of you can stand up | unta mereka sehingga 10 keturunan. Kita tidak mengetahui salasilah kita sendiri sehingga 10 keturunan. Sesiapa antara kamu boleh berdiri | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#130): padanan they; tidak sepadan dengan EN baris ini: they, nombor [1, 10]≠[10]. |

### 81. `jUbDqie4p3E` — When Gratitude Becomes Your Superpower \| Mufti Menk \| Hong Kong - 2025

- **Kategori:** Special · **Jumlah baris:** 322 · **Seeder:** `SpecialVideo98Seeder.php` · **Baris `video_progress_special.md`:** #30
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 253 | 34:04 | to that one? One of the best explanation was obviously that is in a way that Allah knows. It's physical in a way | orang itu? Salah satu penjelasan terbaik jelaslah bahawa ia dalam cara yang Allah mengetahui. Ia bersifat fizikal dalam cara yang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#252): padanan people, nombor [1]; tidak sepadan dengan EN baris ini: people, nombor [2]≠[1], tanda tanya. |

### 82. `_Dlqh6vUmko` — NEW \| How 5 Days of Hajj Transforms You! \| Mufti Menk \| Zimbabwe - 2026

- **Kategori:** Special · **Jumlah baris:** 179 · **Seeder:** `SpecialVideo109Seeder.php` · **Baris `video_progress_special.md`:** #17
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 166 | 22:45 | It might take you an hour, 2 hours, 3 hours. Why? There are millions of others who also want Jenna. One thing I tell | Ia mungkin mengambil masa sejam, dua jam, tiga jam. Mengapa? Ada jutaan orang lain yang juga mahukan syurga. Satu perkara yang saya beritahu | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#165): padanan people; tidak sepadan dengan EN baris ini: you, want, people, tanda tanya. |

### 83. `E0bdcoSj9Q8` — LEARN ENGLISH While Grocery Shopping \| Real-Life Vocabulary Practice

- **Kategori:** Beginner · **Jumlah baris:** 480 · **Seeder:** `YoutubeVideoSeeder.php › blok #6`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 142 | 06:10 | Oh, hell no. | Memang tak lah aku nak beli harga mahal macam ni. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 10 patah, EN 3 patah; nisbah 3.3×, median video 1.1×). |

### 84. `zx6lF1TL_xI` — Real English Listening Practice in Vietnam \| HCMC City Vlog

- **Kategori:** Listening Practice · **Jumlah baris:** 304 · **Seeder:** `YoutubeVideoSeeder.php › blok #12`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 146 | 08:05 | So, yeah, they just scanned the QR code here. | Diorang baru je imbas kod QR tiket kami dekat sini. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#147): padanan we; tidak sepadan dengan EN baris ini: we, they. |

### 85. `ryHUL_7aAew` — Improve Your English Listening With Real Life Comprehensible Input

- **Kategori:** Comprehensible Input · **Jumlah baris:** 232 · **Seeder:** `YoutubeVideoSeeder.php › blok #17`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 87 | 04:07 | The road or the street. | Jalan raya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |

### 86. `8wCOUqByLm0` — Slow English Podcast \| Natural English Listening Practice

- **Kategori:** Podcast · **Jumlah baris:** 418 · **Seeder:** `YoutubeVideoSeeder.php › blok #31`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 369 | 21:14 | If you're serious about becoming fluent in English, I've built a full speaking and pronunciation course that shows you exactly | Kalau korang serius nak fasih bertutur bahasa Inggeris, saya dah bina kursus bertutur dan sebutan lengkap yang tunjukkan kepada korang secara tepat | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#368): padanan want; tidak sepadan dengan EN baris ini: you, want. |

### 87. `IbNNQF-BsJg` — ENGLISH Podcast for Thinking in English \| Listen and Practice

- **Kategori:** Listening Practice · **Jumlah baris:** 204 · **Seeder:** `YoutubeVideoSeeder.php › blok #33`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 88 | 06:39 | I have already spent near 2K on him in the last few months. | Saya dah habiskan dekat 2,000 paun untuk dia sejak beberapa bulan kebelakangan ni. | 🟠 Sederhana | Nombor EN [2] tiada dalam nombor BM [2000]. |

### 88. `X5pi6OSwsEM` — Slow English Podcast \| Speak English With Us While Trying Indonesian Food

- **Kategori:** Podcast · **Jumlah baris:** 352 · **Seeder:** `YoutubeVideoSeeder.php › blok #35`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 248 | 12:13 | Take a look at that. | Tengoklah tu. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 5 patah; nisbah 0.4×, median video 1.0×). |

### 89. `xmsXFQxWcG8` — A Day in Indonesia \| Comprehensible Input Vlog

- **Kategori:** Vlog · **Jumlah baris:** 464 · **Seeder:** `YoutubeVideoSeeder.php › blok #38`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 282 | 12:57 | This pillar feels very stable. | 'This pillar feels very stable' (Tiang ini terasa sangat kukuh dan stabil). | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 12 patah, EN 5 patah; nisbah 2.4×, median video 0.9×). |

### 90. `MVw7tKj-keg` — Shadow Real English With Me \| Easy Speaking Practice about my Daily Life

- **Kategori:** Speaking · **Jumlah baris:** 325 · **Seeder:** `YoutubeVideoSeeder.php › blok #41`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 270 | 11:18 | It's more more sweet than spicy, so it's like a sweet and sour sauce, and I think you dip the meat in there. | Rasa dia lebih kepada manis daripada pedas, macam sos masam manis dan rasanya kita kena cicah daging ke dalam sos ni. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#269): padanan we; tidak sepadan dengan EN baris ini: I, you, we. |

### 91. `JcqSO5Ofnsc` — Start Thinking in English (practice) \| Easy Listening

- **Kategori:** Listening · **Jumlah baris:** 368 · **Seeder:** `YoutubeVideoSeeder.php › blok #43`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 180 | 08:17 | Singular, there is a fountain. | Tunggal (singular), \\"there is a fountain\\". | 🟠 Sederhana | Sebahagian besar perkataan BM sama dengan EN (mungkin belum diterjemah). |

### 92. `u3K80xEDj68` — English Shadowing \| Copy Me and Improve Your Speaking

- **Kategori:** Speaking · **Jumlah baris:** 463 · **Seeder:** `YoutubeVideoSeeder.php › blok #48`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 416 | 16:10 | And at the end, they give you rice at the bottom, so let's go have that. | Dan di bahagian akhir nanti, dorang akan goreng nasi kat bahagian bawah kuali, jadi jom kita makan. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#415): padanan we; tidak sepadan dengan EN baris ini: you, we, they. |

### 93. `HQTRtjyWyPY` — Slow English Podcast #2 \| Clear, slow, natural English (Shadowing)

- **Kategori:** Listening · **Jumlah baris:** 245 · **Seeder:** `YoutubeVideoSeeder.php › blok #55`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 191 | 12:56 | So, he is misogynistic. | Jadi dia memang jenis lelaki yang anti-wanita dan patriarki melampau. | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 4 patah; nisbah 2.8×, median video 1.0×). |

### 94. `gLdgEYAxJ8A` — Learn English Naturally at the Grocery Store (Real-Life English)

- **Kategori:** Speaking · **Jumlah baris:** 273 · **Seeder:** `YoutubeVideoSeeder.php › blok #64`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 196 | 07:52 | See how yellow they are? | Tengoklah betapa kuningnya pisang ni. | 🟠 Sederhana | EN ialah soalan (?) tetapi BM tiada tanda tanya. |

### 95. `e-u86nHJAb0` — Intermediate English \| Car Vocabulary You'll Actually Use

- **Kategori:** Listening · **Jumlah baris:** 234 · **Seeder:** `YoutubeVideoSeeder.php › blok #73`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 160 | 12:38 | not pop any tires. So let's go. I'll put you guys down right there. | tayar kereta tak pancit terkena batu. Jom kita gerak. Aku letak kamera kat bawah situ. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#161): padanan we; tidak sepadan dengan EN baris ini: I, you, we. |

### 96. `1Ajrg8rfUB0` — Learn English Naturally with This Vlog \| Canada, Nature & Cooking

- **Kategori:** Listening · **Jumlah baris:** 248 · **Seeder:** `YoutubeVideoSeeder.php › blok #77`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 198 | 16:11 | like a family tradition, you could say, to make this exact meal for breakfast | tradisi keluarga kami, boleh dikatakan begitu, masak hidangan yang sama untuk sarapan | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#199): padanan we; tidak sepadan dengan EN baris ini: you, we. |

### 97. `yViqQ7LpaRc` — Daily Life in Canada \| Learn English Naturally

- **Kategori:** Listening · **Jumlah baris:** 180 · **Seeder:** `YoutubeVideoSeeder.php › blok #79`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 175 | 15:28 | the shop where my dad is working on his camper van. | van karavannya. | 🟠 Sederhana | BM jauh lebih pendek daripada EN (BM 2 patah, EN 11 patah; nisbah 0.2×, median video 0.9×). |

### 98. `sFifU1Kfru0` — Learn Real English With Me in Mexico

- **Kategori:** Listening · **Jumlah baris:** 204 · **Seeder:** `YoutubeVideoSeeder.php › blok #80`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 139 | 10:52 | >> so we decided to eat at a buffet since it looked really good. I don't usually | >> Kami buat keputusan makan di bufet sebab hidangannya nampak sangat menyelerakan. Saya jarang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#140): padanan because; tidak sepadan dengan EN baris ini: I, we, because, neg. |

### 99. `zcwbmpmvYVk` — Learn Airport English on the Way to Mexico

- **Kategori:** Listening · **Jumlah baris:** 174 · **Seeder:** `YoutubeVideoSeeder.php › blok #81`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 89 | 07:32 | of three items that you bring along with you while traveling. So, these two bags, | barang yang anda bawa bersama semasa melancong. Jadi, dua beg ini, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#90): padanan nombor [2]; tidak sepadan dengan EN baris ini: nombor [2, 3]≠[2]. |

### 100. `fEkavdQRdK8` — LEARN 15 English Idioms (and Sound Fluent)

- **Kategori:** Listening · **Jumlah baris:** 279 · **Seeder:** `YoutubeVideoSeeder.php › blok #83`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 269 | 19:51 | I'm going to hit the hit. So, rise and shine. Waking up on the wrong side of | nak masuk tidur. Jadi, 'rise and shine'. Bangun dengan emosi tak menentu ('waking up on the wrong side of | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#268): padanan neg, want; tidak sepadan dengan EN baris ini: I, neg, want. |

### 101. `1YPte6apdvw` — The BEST way to learn ENGLISH Naturally at the GYM

- **Kategori:** Listening · **Jumlah baris:** 335 · **Seeder:** `YoutubeVideoSeeder.php › blok #85`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 275 | 22:55 | drink any pre-workout. Do you have extra pre-workout? Can I get some? Yeah, I got | minum suplemen 'pre-workout'. Awak ada lebihan 'pre-workout' tak? Boleh saya minta sikit? Boleh, tiada masalah, | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#274): padanan neg; tidak sepadan dengan EN baris ini: you, neg, tanda tanya. |

### 102. `rQ7euQSWKGM` — Speak Like a Native NOW \| 25 Phrasal Verbs in Action

- **Kategori:** Listening · **Jumlah baris:** 205 · **Seeder:** `YoutubeVideoSeeder.php › blok #88`
- **Isu:** 1 — 🔴 0 · 🟠 0 · 🔵 1

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 194 | 19:35 | Hey, do you know David? Yeah. He didn't show up to my birthday party when I was | Eh, kau kenal David? Kenal. Dia tak datang langsung (didn't show up) masa majlis hari lahir aku masa umur aku | 🔵 Rendah | Istilah 'Daud' ada dalam EN tetapi tiada padanan BM (mungkin sinonim — semak). |

### 103. `FUyZeN2FKik` — Learn English at the Beach \| Real Phrases & Vocabulary

- **Kategori:** Listening · **Jumlah baris:** 106 · **Seeder:** `YoutubeVideoSeeder.php › blok #89`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 65 | 05:51 | these are beach umbrellas. So they're umbrellas for the beach to keep the sun | ini payung pantai (beach umbrellas). Payung khas untuk pantai bagi melindungi anda daripada terik | 🟠 Sederhana | BM kelihatan sepadan dengan baris SELEPASNYA (#66): padanan you; tidak sepadan dengan EN baris ini: you, they. |

### 104. `m2uOnNe8K3g` — Learn English at Home (Cooking, Daily life) w/ Comprehensible Input

- **Kategori:** Listening · **Jumlah baris:** 198 · **Seeder:** `YoutubeVideoSeeder.php › blok #93`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 20 | 01:34 | off. Thoughts on that? Oil in here. We're about to fry | bahagian tu. Apa pandangan kau? Minyak ada dalam kuali ni. Kita nak goreng | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#19): padanan you; tidak sepadan dengan EN baris ini: you, we, want, tanda tanya. |

### 105. `rQreJ6uvy8k` — LEARN ENGLISH Exploring the Middle of the EARTH

- **Kategori:** Listening · **Jumlah baris:** 243 · **Seeder:** `YoutubeVideoSeeder.php › blok #94`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 19 | 01:17 | the world. The bus only cost4, which is really cheap. Usually a | dunia. Tambang bas cuma $0.40, sangat murah. Biasanya | 🟠 Sederhana | Nombor EN [4] tiada dalam nombor BM [0, 40]. |

### 106. `Dkg-9bQm7k8` — Learn English (EASY) naturally with this VLOG

- **Kategori:** Listening · **Jumlah baris:** 108 · **Seeder:** `YoutubeVideoSeeder.php › blok #100`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 88 | 07:19 | wet. So everyone here is just it's just standing outside. They're building and | anda. Semua orang di sini berdiri di luar menjual hasil tanaman | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#87): padanan you; tidak sepadan dengan EN baris ini: you, they, people. |

### 107. `mrQ8Aet8Ids` — LEARN ENGLISH naturally with this VLOG (road trip and daily life)

- **Kategori:** Listening · **Jumlah baris:** 278 · **Seeder:** `YoutubeVideoSeeder.php › blok #103`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 249 | 22:40 | more phrasal verbs, more | lebih banyak kata kerja frasa (phrasal verbs), lebih banyak | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 9 patah, EN 4 patah; nisbah 2.2×, median video 0.9×). |

### 108. `RlMR2BfljM0` — 50 Action Verbs You ACTUALLY Use Every Day

- **Kategori:** Vocabulary · **Jumlah baris:** 110 · **Seeder:** `YoutubeVideoSeeder.php › blok #104`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 4 | 00:15 | anything, walking. This is | atau di mana-mana sahaja. Ini berjalan (walking). Yang ini pula | 🟠 Sederhana | BM jauh lebih panjang daripada EN (BM 11 patah, EN 4 patah; nisbah 2.8×, median video 1.0×). |

### 109. `eX_M_zjze8I` — LEARN ENGLISH naturally with this Vlog

- **Kategori:** Listening · **Jumlah baris:** 123 · **Seeder:** `YoutubeVideoSeeder.php › blok #106`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 117 | 12:18 | did. So they fit good. My teeth will move now because of the retainer. Okay. | buat. Sekarang ia muat elok dan gigi saya akan bergerak mengikut acuan retainer ini. Baiklah. | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#116): padanan I; tidak sepadan dengan EN baris ini: I, they, because. |

### 110. `NLEsrMms6mw` — Learn English at Home: Everyday Vocabulary & Phrases

- **Kategori:** Vocabulary · **Jumlah baris:** 79 · **Seeder:** `YoutubeVideoSeeder.php › blok #107`
- **Isu:** 1 — 🔴 0 · 🟠 1 · 🔵 0

| Baris | Masa | English | Bahasa Melayu | Tahap | Isu |
|---|---|---|---|---|---|
| 34 | 03:37 | clothes so we saw the washroom now let's go to the kitchen the kitchen so I'm | pakaian anda. Kita dah tengok bilik air, sekarang jom ke dapur (kitchen). Saya sedang | 🟠 Sederhana | BM kelihatan sepadan dengan baris SEBELUMNYA (#33): padanan you; tidak sepadan dengan EN baris ini: I, you, we. |

---

## 🛠️ Cara Jalankan Semula

```bash
python scripts/scan_subtitles.py                    # scan semua video aktif → tulis video_test.md
python scripts/scan_subtitles.py --scope special     # hanya video /special
python scripts/scan_subtitles.py --scope regular     # hanya video /video
python scripts/scan_subtitles.py --include-inactive  # termasuk video yang disembunyikan
python scripts/scan_subtitles.py --video PYbU9cRrtFc # scan satu video sahaja
```

> Tool ini **tidak mengubah** seeder/sari kata. Selepas semakan manual, betulkan terus dalam fail seeder yang dirujuk (atau minta pembetulan dibuat), kemudian jalankan semula tool ini untuk mengesahkan.

