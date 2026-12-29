# AI-Assisted QA & Visual Audit — Vocabulary

> **Fasa 8 Abu Hanifah** · 2026-12-29 10:51:57  
> Audit adalah **READ-ONLY**: tool ini hanya menangkap skrin, menilai secara visual, dan menulis laporan ini berserta bukti dalam `.qa_audit/`. **Tiada kod projek diubah dan tiada pepijat dibaiki secara automatik** — sila semak setiap dapatan dahulu sebelum membaiki.

## Ringkasan Eksekutif

- **Status keseluruhan:** OK — tiada masalah visual ketara dikesan
- **Halaman diuji:** 68 (OK: 68 · Perlu semakan: 0 · Disyaki rosak: 0 · Tidak dinilai: 0)
- **Peranan diuji:** Pelawat (tanpa log masuk) (guest): 17 halaman — OK 17, amaran 0, disyaki rosak 0 · User Biasa (akaun percuma) (free): 17 halaman — OK 17, amaran 0, disyaki rosak 0 · User Berbayar (selepas ToyyibPay sandbox) (paid): 17 halaman — OK 17, amaran 0, disyaki rosak 0 · Admin (panel admin) (admin): 17 halaman — OK 17, amaran 0, disyaki rosak 0
- **Jumlah dapatan AI:** 0 (blocking: 0 · major: 0 · minor: 0)
- **Halaman dengan isyarat teknikal (konsol/rangkaian/HTTP/imej):** 2

| Perkara | Nilai |
| :--- | :--- |
| Tarikh audit | 2026-12-29 10:51:57 |
| Projek | `C:\Users\mypc\Desktop\Vocabulary` |
| URL asas | `http://localhost` |
| URL production (semakan manual) | [https://bijakenglish.imat.my](https://bijakenglish.imat.my) |
| Fail Docker Compose | `C:\Users\mypc\Desktop\Vocabulary\.qa_audit\docker-compose.qa.yml` |
| Nama projek Docker | `abuqa_vocabulary` |
| Model AI visual | deepseek-flash |
| Tempoh audit | 905.3 saat |
| Pembersihan Docker | Dibersihkan (container, volume, rangkaian, imej baharu & build cache) |

> **Semakan production (manual):** pautan production di bawah adalah untuk Tuan semak sendiri. Tool ini **tidak** melawat production — tiada trafik atau data analitik production terjejas. Halaman dinamik ber-UUID (cth `video/<uuid>`, `quiz/<lang>/<uuid>`, `special/<uuid>`) menggunakan ID DB QA, jadi ID itu mungkin tiada di production — semak halaman senarai sepadan (`/video`, `/special`) atau halaman statik.

## Senarai Halaman

| # | Peranan | Halaman | URL | URL Production | HTTP | Verdict AI | Isu | Isyarat teknikal | Bukti skrin |
| :- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Pelawat (tanpa log masuk) | Nak tahu kenapa ramai orang susah bercakap dalam English? | `http://localhost/` | [buka](https://bijakenglish.imat.my/) | 200 | **OK** | 0 | 0 | [guest_01_home.png](.qa_audit/screenshots/guest_01_home.png) |
| 2 | Pelawat (tanpa log masuk) | Pilih Plan Anda | `http://localhost/pricing` | [buka](https://bijakenglish.imat.my/pricing) | 200 | **OK** | 0 | 0 | [guest_02_pricing.png](.qa_audit/screenshots/guest_02_pricing.png) |
| 3 | Pelawat (tanpa log masuk) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/login` | [buka](https://bijakenglish.imat.my/login) | 200 | **OK** | 0 | 0 | [guest_03_login.png](.qa_audit/screenshots/guest_03_login.png) |
| 4 | Pelawat (tanpa log masuk) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/register` | [buka](https://bijakenglish.imat.my/register) | 200 | **OK** | 0 | 0 | [guest_04_register.png](.qa_audit/screenshots/guest_04_register.png) |
| 5 | Pelawat (tanpa log masuk) | Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo | `http://localhost/promo` | [buka](https://bijakenglish.imat.my/promo) | 200 | **OK** | 0 | 0 | [guest_05_promo.png](.qa_audit/screenshots/guest_05_promo.png) |
| 6 | Pelawat (tanpa log masuk) | Vocabulary Video | `http://localhost/video` | [buka](https://bijakenglish.imat.my/video) | 200 | **OK** | 0 | 0 | [guest_06_video.png](.qa_audit/screenshots/guest_06_video.png) |
| 7 | Pelawat (tanpa log masuk) | Video Khas | `http://localhost/special` | [buka](https://bijakenglish.imat.my/special) | 200 | **OK** | 0 | 0 | [guest_07_special.png](.qa_audit/screenshots/guest_07_special.png) |
| 8 | Pelawat (tanpa log masuk) | “Selamat pagi! Apa khabar?” | `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81` | [buka](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81) | 200 | **OK** | 0 | 0 | [guest_08_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png](.qa_audit/screenshots/guest_08_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png) |
| 9 | Pelawat (tanpa log masuk) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/login?redirect=/subscription` | [buka](https://bijakenglish.imat.my/login) | 200 | **OK** | 0 | 0 | [guest_09_login.png](.qa_audit/screenshots/guest_09_login.png) |
| 10 | Pelawat (tanpa log masuk) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/profile` | [buka](https://bijakenglish.imat.my/profile) | 200 | **OK** | 0 | 0 | [guest_10_profile.png](.qa_audit/screenshots/guest_10_profile.png) |
| 11 | Pelawat (tanpa log masuk) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/forgot-password` | [buka](https://bijakenglish.imat.my/forgot-password) | 200 | **OK** | 0 | 0 | [guest_11_forgot-password.png](.qa_audit/screenshots/guest_11_forgot-password.png) |
| 12 | Pelawat (tanpa log masuk) | How to Talk About Your Home in English | `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7` | [buka](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7) | 200 | **OK** | 0 | 0 | [guest_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png](.qa_audit/screenshots/guest_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png) |
| 13 | Pelawat (tanpa log masuk) | Daily Life English You Can Actually Understand | `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d) | 200 | **OK** | 0 | 0 | [guest_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png](.qa_audit/screenshots/guest_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png) |
| 14 | Pelawat (tanpa log masuk) | I'm Not Fine... Let's Talk About Feelings in English | `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f) | 200 | **OK** | 0 | 0 | [guest_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png](.qa_audit/screenshots/guest_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png) |
| 15 | Pelawat (tanpa log masuk) | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134) | 200 | **OK** | 0 | 0 | [guest_15_special-01a2bf51-0202-7129-8066-0203393c3134.png](.qa_audit/screenshots/guest_15_special-01a2bf51-0202-7129-8066-0203393c3134.png) |
| 16 | Pelawat (tanpa log masuk) | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Li | `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763) | 200 | **OK** | 0 | 0 | [guest_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png](.qa_audit/screenshots/guest_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png) |
| 17 | Pelawat (tanpa log masuk) | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Muft | `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3` | [buka](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3) | 200 | **OK** | 0 | 0 | [guest_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png](.qa_audit/screenshots/guest_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png) |
| 1 | User Biasa (akaun percuma) | Nak tahu kenapa ramai orang susah bercakap dalam English? | `http://localhost/` | [buka](https://bijakenglish.imat.my/) | 200 | **OK** | 0 | 0 | [free_01_home.png](.qa_audit/screenshots/free_01_home.png) |
| 2 | User Biasa (akaun percuma) | Pilih Plan Anda | `http://localhost/pricing` | [buka](https://bijakenglish.imat.my/pricing) | 200 | **OK** | 0 | 0 | [free_02_pricing.png](.qa_audit/screenshots/free_02_pricing.png) |
| 3 | User Biasa (akaun percuma) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/login` | [buka](https://bijakenglish.imat.my/login) | 200 | **OK** | 0 | 1 | [free_03_login.png](.qa_audit/screenshots/free_03_login.png) |
| 4 | User Biasa (akaun percuma) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/register` | [buka](https://bijakenglish.imat.my/register) | 200 | **OK** | 0 | 0 | [free_04_register.png](.qa_audit/screenshots/free_04_register.png) |
| 5 | User Biasa (akaun percuma) | Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo | `http://localhost/promo` | [buka](https://bijakenglish.imat.my/promo) | 200 | **OK** | 0 | 0 | [free_05_promo.png](.qa_audit/screenshots/free_05_promo.png) |
| 6 | User Biasa (akaun percuma) | Vocabulary Video | `http://localhost/video` | [buka](https://bijakenglish.imat.my/video) | 200 | **OK** | 0 | 0 | [free_06_video.png](.qa_audit/screenshots/free_06_video.png) |
| 7 | User Biasa (akaun percuma) | Video Khas | `http://localhost/special` | [buka](https://bijakenglish.imat.my/special) | 200 | **OK** | 0 | 0 | [free_07_special.png](.qa_audit/screenshots/free_07_special.png) |
| 8 | User Biasa (akaun percuma) | Urus Langganan | `http://localhost/subscription` | [buka](https://bijakenglish.imat.my/subscription) | 200 | **OK** | 0 | 0 | [free_08_subscription.png](.qa_audit/screenshots/free_08_subscription.png) |
| 9 | User Biasa (akaun percuma) | Profil & Tetapan | `http://localhost/profile` | [buka](https://bijakenglish.imat.my/profile) | 200 | **OK** | 0 | 0 | [free_09_profile.png](.qa_audit/screenshots/free_09_profile.png) |
| 10 | User Biasa (akaun percuma) | “Jumpa lagi.” | `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81` | [buka](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81) | 200 | **OK** | 0 | 0 | [free_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png](.qa_audit/screenshots/free_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png) |
| 11 | User Biasa (akaun percuma) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/forgot-password` | [buka](https://bijakenglish.imat.my/forgot-password) | 200 | **OK** | 0 | 0 | [free_11_forgot-password.png](.qa_audit/screenshots/free_11_forgot-password.png) |
| 12 | User Biasa (akaun percuma) | How to Talk About Your Home in English | `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7` | [buka](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7) | 200 | **OK** | 0 | 0 | [free_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png](.qa_audit/screenshots/free_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png) |
| 13 | User Biasa (akaun percuma) | Daily Life English You Can Actually Understand | `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d) | 200 | **OK** | 0 | 0 | [free_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png](.qa_audit/screenshots/free_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png) |
| 14 | User Biasa (akaun percuma) | I'm Not Fine... Let's Talk About Feelings in English | `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f) | 200 | **OK** | 0 | 0 | [free_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png](.qa_audit/screenshots/free_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png) |
| 15 | User Biasa (akaun percuma) | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134) | 200 | **OK** | 0 | 0 | [free_15_special-01a2bf51-0202-7129-8066-0203393c3134.png](.qa_audit/screenshots/free_15_special-01a2bf51-0202-7129-8066-0203393c3134.png) |
| 16 | User Biasa (akaun percuma) | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Li | `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763) | 200 | **OK** | 0 | 0 | [free_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png](.qa_audit/screenshots/free_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png) |
| 17 | User Biasa (akaun percuma) | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Muft | `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3` | [buka](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3) | 200 | **OK** | 0 | 0 | [free_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png](.qa_audit/screenshots/free_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png) |
| 1 | User Berbayar (selepas ToyyibPay sandbox) | Nak tahu kenapa ramai orang susah bercakap dalam English? | `http://localhost/` | [buka](https://bijakenglish.imat.my/) | 200 | **OK** | 0 | 0 | [paid_01_home.png](.qa_audit/screenshots/paid_01_home.png) |
| 2 | User Berbayar (selepas ToyyibPay sandbox) | Pilih Plan Anda | `http://localhost/pricing` | [buka](https://bijakenglish.imat.my/pricing) | 200 | **OK** | 0 | 0 | [paid_02_pricing.png](.qa_audit/screenshots/paid_02_pricing.png) |
| 3 | User Berbayar (selepas ToyyibPay sandbox) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/login` | [buka](https://bijakenglish.imat.my/login) | 200 | **OK** | 0 | 0 | [paid_03_login.png](.qa_audit/screenshots/paid_03_login.png) |
| 4 | User Berbayar (selepas ToyyibPay sandbox) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/register` | [buka](https://bijakenglish.imat.my/register) | 200 | **OK** | 0 | 0 | [paid_04_register.png](.qa_audit/screenshots/paid_04_register.png) |
| 5 | User Berbayar (selepas ToyyibPay sandbox) | Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo | `http://localhost/promo` | [buka](https://bijakenglish.imat.my/promo) | 200 | **OK** | 0 | 0 | [paid_05_promo.png](.qa_audit/screenshots/paid_05_promo.png) |
| 6 | User Berbayar (selepas ToyyibPay sandbox) | Vocabulary Video | `http://localhost/video` | [buka](https://bijakenglish.imat.my/video) | 200 | **OK** | 0 | 0 | [paid_06_video.png](.qa_audit/screenshots/paid_06_video.png) |
| 7 | User Berbayar (selepas ToyyibPay sandbox) | Video Khas | `http://localhost/special` | [buka](https://bijakenglish.imat.my/special) | 200 | **OK** | 0 | 0 | [paid_07_special.png](.qa_audit/screenshots/paid_07_special.png) |
| 8 | User Berbayar (selepas ToyyibPay sandbox) | Urus Langganan | `http://localhost/subscription` | [buka](https://bijakenglish.imat.my/subscription) | 200 | **OK** | 0 | 0 | [paid_08_subscription.png](.qa_audit/screenshots/paid_08_subscription.png) |
| 9 | User Berbayar (selepas ToyyibPay sandbox) | Profil & Tetapan | `http://localhost/profile` | [buka](https://bijakenglish.imat.my/profile) | 200 | **OK** | 0 | 0 | [paid_09_profile.png](.qa_audit/screenshots/paid_09_profile.png) |
| 10 | User Berbayar (selepas ToyyibPay sandbox) | “Jumpa lagi.” | `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81` | [buka](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81) | 200 | **OK** | 0 | 0 | [paid_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png](.qa_audit/screenshots/paid_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png) |
| 11 | User Berbayar (selepas ToyyibPay sandbox) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/forgot-password` | [buka](https://bijakenglish.imat.my/forgot-password) | 200 | **OK** | 0 | 0 | [paid_11_forgot-password.png](.qa_audit/screenshots/paid_11_forgot-password.png) |
| 12 | User Berbayar (selepas ToyyibPay sandbox) | How to Talk About Your Home in English | `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7` | [buka](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7) | 200 | **OK** | 0 | 0 | [paid_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png](.qa_audit/screenshots/paid_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png) |
| 13 | User Berbayar (selepas ToyyibPay sandbox) | Daily Life English You Can Actually Understand | `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d) | 200 | **OK** | 0 | 0 | [paid_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png](.qa_audit/screenshots/paid_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png) |
| 14 | User Berbayar (selepas ToyyibPay sandbox) | I'm Not Fine... Let's Talk About Feelings in English | `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f` | [buka](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f) | 200 | **OK** | 0 | 1 | [paid_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png](.qa_audit/screenshots/paid_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png) |
| 15 | User Berbayar (selepas ToyyibPay sandbox) | Lessons from African Roads & Safari \| Mufti Menk - Cape Town | `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134) | 200 | **OK** | 0 | 0 | [paid_15_special-01a2bf51-0202-7129-8066-0203393c3134.png](.qa_audit/screenshots/paid_15_special-01a2bf51-0202-7129-8066-0203393c3134.png) |
| 16 | User Berbayar (selepas ToyyibPay sandbox) | NEW \| Lessons from the Prophetic Household \| Mufti Menk \| Li | `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763` | [buka](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763) | 200 | **OK** | 0 | 0 | [paid_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png](.qa_audit/screenshots/paid_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png) |
| 17 | User Berbayar (selepas ToyyibPay sandbox) | NEW \| Special Talk on the Favours of Allah - Zimbabwe - Muft | `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3` | [buka](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3) | 200 | **OK** | 0 | 0 | [paid_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png](.qa_audit/screenshots/paid_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png) |
| 1 | Admin (panel admin) | Dashboard Admin | `http://localhost/admin/dashboard` | [buka](https://bijakenglish.imat.my/admin/dashboard) | 200 | **OK** | 0 | 0 | [admin_01_admin-dashboard.png](.qa_audit/screenshots/admin_01_admin-dashboard.png) |
| 2 | Admin (panel admin) | Pilih Plan Anda | `http://localhost/pricing` | [buka](https://bijakenglish.imat.my/pricing) | 200 | **OK** | 0 | 0 | [admin_02_pricing.png](.qa_audit/screenshots/admin_02_pricing.png) |
| 3 | Admin (panel admin) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/login` | [buka](https://bijakenglish.imat.my/login) | 200 | **OK** | 0 | 0 | [admin_03_login.png](.qa_audit/screenshots/admin_03_login.png) |
| 4 | Admin (panel admin) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/register` | [buka](https://bijakenglish.imat.my/register) | 200 | **OK** | 0 | 0 | [admin_04_register.png](.qa_audit/screenshots/admin_04_register.png) |
| 5 | Admin (panel admin) | Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo | `http://localhost/promo` | [buka](https://bijakenglish.imat.my/promo) | 200 | **OK** | 0 | 0 | [admin_05_promo.png](.qa_audit/screenshots/admin_05_promo.png) |
| 6 | Admin (panel admin) | Pusat Analitik | `http://localhost/admin/analytics` | [buka](https://bijakenglish.imat.my/admin/analytics) | 200 | **OK** | 0 | 0 | [admin_06_admin-analytics.png](.qa_audit/screenshots/admin_06_admin-analytics.png) |
| 7 | Admin (panel admin) | Bahasa | `http://localhost/admin/languages` | [buka](https://bijakenglish.imat.my/admin/languages) | 200 | **OK** | 0 | 0 | [admin_07_admin-languages.png](.qa_audit/screenshots/admin_07_admin-languages.png) |
| 8 | Admin (panel admin) | Level — 🇬🇧 English | `http://localhost/admin/levels?language_id=01a2bf51-01f5-711e-ba92-1909b488dc90` | [buka](https://bijakenglish.imat.my/admin/levels) | 200 | **OK** | 0 | 0 | [admin_08_admin-levels.png](.qa_audit/screenshots/admin_08_admin-levels.png) |
| 9 | Admin (panel admin) | Ayat — Level 1 | `http://localhost/admin/sentences?language_id=01a2bf51-01f5-711e-ba92-1909b488dc90&level_id=17e57a33-f2bf-469b-a1c0-7b6387206c81` | [buka](https://bijakenglish.imat.my/admin/sentences) | 200 | **OK** | 0 | 0 | [admin_09_admin-sentences.png](.qa_audit/screenshots/admin_09_admin-sentences.png) |
| 10 | Admin (panel admin) | Pengurusan Video | `http://localhost/admin/videos` | [buka](https://bijakenglish.imat.my/admin/videos) | 200 | **OK** | 0 | 0 | [admin_10_admin-videos.png](.qa_audit/screenshots/admin_10_admin-videos.png) |
| 11 | Admin (panel admin) | Pengurusan Video Khas (Special) | `http://localhost/admin/special` | [buka](https://bijakenglish.imat.my/admin/special) | 200 | **OK** | 0 | 0 | [admin_11_admin-special.png](.qa_audit/screenshots/admin_11_admin-special.png) |
| 12 | Admin (panel admin) | Plan Harga | `http://localhost/admin/plans` | [buka](https://bijakenglish.imat.my/admin/plans) | 200 | **OK** | 0 | 0 | [admin_12_admin-plans.png](.qa_audit/screenshots/admin_12_admin-plans.png) |
| 13 | Admin (panel admin) | Kupon | `http://localhost/admin/coupons` | [buka](https://bijakenglish.imat.my/admin/coupons) | 200 | **OK** | 0 | 0 | [admin_13_admin-coupons.png](.qa_audit/screenshots/admin_13_admin-coupons.png) |
| 14 | Admin (panel admin) | Pengguna | `http://localhost/admin/users` | [buka](https://bijakenglish.imat.my/admin/users) | 200 | **OK** | 0 | 0 | [admin_14_admin-users.png](.qa_audit/screenshots/admin_14_admin-users.png) |
| 15 | Admin (panel admin) | Hantar Emel Pengguna (Broadcast) | `http://localhost/admin/emails` | [buka](https://bijakenglish.imat.my/admin/emails) | 200 | **OK** | 0 | 0 | [admin_15_admin-emails.png](.qa_audit/screenshots/admin_15_admin-emails.png) |
| 16 | Admin (panel admin) | Transaksi | `http://localhost/admin/transactions` | [buka](https://bijakenglish.imat.my/admin/transactions) | 200 | **OK** | 0 | 0 | [admin_16_admin-transactions.png](.qa_audit/screenshots/admin_16_admin-transactions.png) |
| 17 | Admin (panel admin) | Vocabulary — Hafal Ayat, Bukan Perkataan | `http://localhost/forgot-password` | [buka](https://bijakenglish.imat.my/forgot-password) | 200 | **OK** | 0 | 0 | [admin_17_forgot-password.png](.qa_audit/screenshots/admin_17_forgot-password.png) |

**Catatan peranan ujian:**

- ToyyibPay sandbox: langganan aktif (billcode utbo6aui, laluan ui)

## Dapatan Perincian

### 1. [Pelawat (tanpa log masuk)] Nak tahu kenapa ramai orang susah bercakap dalam English? — OK

- **URL:** `http://localhost/`
- **Semak di production (manual):** [https://bijakenglish.imat.my/](https://bijakenglish.imat.my/)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman memaparkan modal pengenalan dengan kandungan lengkap dan boleh dibaca. Tiada ralat, teks terpotong, pertindihan elemen atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_01_home.png`](.qa_audit/screenshots/guest_01_home.png)
- **Petikan teks halaman:** RAHSIA BERCAKAP ENGLISH Nak tahu kenapa ramai orang susah bercakap dalam English? Semuanya sebab kurang vocarb! Tu je! 🤔 Tengok gambar ni 👇 Sebab tu BIJAK ENGLISH ada section quiz hafal ayat dan section video (video dan special). 📝 Quiz Hafal Ayat Untuk tambah vocarb ayat dalam k

### 2. [Pelawat (tanpa log masuk)] Pilih Plan Anda — OK

- **URL:** `http://localhost/pricing`
- **Semak di production (manual):** [https://bijakenglish.imat.my/pricing](https://bijakenglish.imat.my/pricing)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman harga dipaparkan dengan baik. Tiada ralat, teks terpotong, pertindihan elemen atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_02_pricing.png`](.qa_audit/screenshots/guest_02_pricing.png)
- **Petikan teks halaman:** Vocabulary Log Masuk Langganan Mudah Pilih Plan Anda Naik taraf ke premium atau langgan bulanan Stripe bila-bila masa. PROMO TERHAD Promo 1 Tahun RM1 / 12 bulan 🔥 Tinggal 100/100 kuota sahaja! Akses selama 12 bulan Semua bahasa & semua level Akses penuh tanpa had Pembayaran Toyyi

### 3. [Pelawat (tanpa log masuk)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/login`
- **Semak di production (manual):** [https://bijakenglish.imat.my/login](https://bijakenglish.imat.my/login)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman log masuk dipaparkan dengan normal: kad borang berpusat, ikon, tajuk, medan Email dan Kata Laluan, butang Log Masuk, pilihan Google, serta pautan Daftar semuanya kelihatan lengkap dan tidak bertindih. Tiada ralat, teks terpotong atau kontras tidak boleh baca yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_03_login.png`](.qa_audit/screenshots/guest_03_login.png)
- **Petikan teks halaman:** Log Masuk Sambung belajar dengan Vocabulary Email Kata Laluan Lupa? Log Masuk ATAU Log Masuk dengan Google Belum ada akaun? Daftar

### 4. [Pelawat (tanpa log masuk)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/register`
- **Semak di production (manual):** [https://bijakenglish.imat.my/register](https://bijakenglish.imat.my/register)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman pendaftaran dipaparkan dengan normal: kad borang di tengah, medan Nama, Email dan Kata Laluan lengkap, widget Cloudflare Turnstile menunjukkan status berjaya, butang "Daftar Percuma" dan pautan "Log Masuk" kelihatan jelas. Tiada kerosakan visual yang ketara.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_04_register.png`](.qa_audit/screenshots/guest_04_register.png)
- **Petikan teks halaman:** Daftar Akaun Mula hafal 20 ayat setiap hari Nama Email Kata Laluan Daftar Percuma Sudah ada akaun? Log Masuk

### 5. [Pelawat (tanpa log masuk)] Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo — OK

- **URL:** `http://localhost/promo`
- **Semak di production (manual):** [https://bijakenglish.imat.my/promo](https://bijakenglish.imat.my/promo)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman promo kelihatan lengkap dan boleh dibaca. Tiada ralat, halaman kosong, teks bertindih, atau elemen utama yang terpotong/tertutup. Susun atur bahagian hero, perbandingan, demo, pakej harga dan FAQ tersusun dengan baik.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_05_promo.png`](.qa_audit/screenshots/guest_05_promo.png)
- **Petikan teks halaman:** Vocabulary Log Masuk 100% Online Ingatan Kekal Spaced Repetition Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membosankan Belajar cara ingat ayat lengkap secara automatik menggunakan sistem algoritma saintifik — supaya anda ingat sampai bila-bila! Seronok Gila! 🚀 Anda t

### 6. [Pelawat (tanpa log masuk)] Vocabulary Video — OK

- **URL:** `http://localhost/video`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video](https://bijakenglish.imat.my/video)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman /video dimuatkan dengan normal: header, tajuk utama, dan grid kad video 3 lajur dipaparkan tanpa ralat, tiada teks bertindih atau terpotong, dan tiada elemen menutupi butang tindakan. Sebahagian besar kad di bahagian bawah menggunakan ruang thumbnail kosong berwarna kelabu, tetapi ini kelihatan seperti keadaan pemuatan/lazy-load yang disengajakan dan bukan kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_06_video.png`](.qa_audit/screenshots/guest_06_video.png)
- **Petikan teks halaman:** Vocabulary Video Rumah Video Special Langganan Profil Dwi-Sari Kata Ciri Eksklusif Kuasai Percakapan Sebenar dengan Dual Subtitles Tonton video YouTube pilihan khas kami yang dilengkapi dengan dwi-sari kata (Bahasa Inggeris + terjemahan Bahasa Melayu) serentak. Klik pada transkri

### 7. [Pelawat (tanpa log masuk)] Video Khas — OK

- **URL:** `http://localhost/special`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special](https://bijakenglish.imat.my/special)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal: header, hero dan grid kad video 3 lajur dipaparkan dengan kemas tanpa ralat, teks terpotong atau pertindihan yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_07_special.png`](.qa_audit/screenshots/guest_07_special.png)
- **Petikan teks halaman:** Video Khas Siri Ceramah Agama Dwi-Bahasa Rumah Video Special Langganan Profil Edisi Khas Siri Khas Agama Special! Belajar Agama Sambil Belajar Bahasa English dengan Dual Subtitles Tonton ceramah agama pilihan bertaraf antarabangsa yang dilengkapi dengan dwi-sari kata (Bahasa Ingg

### 8. [Pelawat (tanpa log masuk)] “Selamat pagi! Apa khabar?” — OK

- **URL:** `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81`
- **Semak di production (manual):** [https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kuiz dipaparkan dengan baik. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Susun atur kad soalan, medan jawapan dan butang tindakan jelas serta boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_08_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png`](.qa_audit/screenshots/guest_08_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png)
- **Petikan teks halaman:** Keluar 1 / 20 Listening Mode Terjemahkan ke English: “Selamat pagi! Apa khabar?” Tip: Jika awak susah mengingat, menulis di kertas adalah kaedah terbaik untuk menghafal. Bagi Jawapan Semak Jawapan Tip: Taip jawapan penuh. Jangan risau tentang huruf besar/kecil atau tanda baca.

### 9. [Pelawat (tanpa log masuk)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/login?redirect=/subscription`
- **Semak di production (manual):** [https://bijakenglish.imat.my/login](https://bijakenglish.imat.my/login)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman log masuk dipaparkan dengan lengkap dan boleh digunakan. Tiada kerosakan visual yang jelas; kad log masuk, medan input, widget Cloudflare, butang Log Masuk dan butang Google semuanya kelihatan tersusun tanpa pertindihan atau teks terpotong.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_09_login.png`](.qa_audit/screenshots/guest_09_login.png)
- **Petikan teks halaman:** Log Masuk Sambung belajar dengan Vocabulary Email Kata Laluan Lupa? Log Masuk ATAU Log Masuk dengan Google Belum ada akaun? Daftar

### 10. [Pelawat (tanpa log masuk)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/profile`
- **Semak di production (manual):** [https://bijakenglish.imat.my/profile](https://bijakenglish.imat.my/profile)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman memaparkan kad log masuk tetamu yang kemas dan boleh difahami. Tiada kerosakan visual yang jelas seperti teks bertindih, terpotong, kontras tidak boleh dibaca atau ralat.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_10_profile.png`](.qa_audit/screenshots/guest_10_profile.png)
- **Petikan teks halaman:** ? Mod Tetamu Log masuk untuk menyimpan progress. Log MasukDaftar Akaun

### 11. [Pelawat (tanpa log masuk)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/forgot-password`
- **Semak di production (manual):** [https://bijakenglish.imat.my/forgot-password](https://bijakenglish.imat.my/forgot-password)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman lupa kata laluan dipaparkan dengan kad berpusat, medan e-mel, widget Cloudflare Turnstile dan butang utama yang jelas. Tiada kerosakan visual yang ketara.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_11_forgot-password.png`](.qa_audit/screenshots/guest_11_forgot-password.png)
- **Petikan teks halaman:** Lupa Kata Laluan Masukkan e-mel untuk menerima pautan set semula kata laluan. Email Hantar Pautan Kembali ke Log Masuk

### 12. [Pelawat (tanpa log masuk)] How to Talk About Your Home in English — OK

- **URL:** `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Pemain video memaparkan bingkai hitam dengan tajuk dan kawalan YouTube, manakala panel transkrip interaktif serta kad ayat semasa dipaparkan dengan susun atur yang kemas. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png`](.qa_audit/screenshots/guest_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png)
- **Petikan teks halaman:** How to Talk About Your Home in English Beginner Tanda Selesai Seterusnya Welcome back, guys, to another video. Selamat kembali kawan-kawan ke video seterusnya. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 26 Welcome back, guys, to anot

### 13. [Pelawat (tanpa log masuk)] Daily Life English You Can Actually Understand — OK

- **URL:** `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal dan boleh digunakan. Tiada ralat, halaman kosong, teks bertindih, atau elemen utama yang tersembunyi kelihatan dalam tangkapan skrin ini.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png`](.qa_audit/screenshots/guest_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png)
- **Petikan teks halaman:** Daily Life English You Can Actually Understand Beginner Tanda Selesai Seterusnya Welcome back to another day in the life comprehensible Selamat kembali ke satu lagi vlog harian yang santai dan mudah difahami. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut T

### 14. [Pelawat (tanpa log masuk)] I'm Not Fine... Let's Talk About Feelings in English — OK

- **URL:** `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik: pemain video, panel transkrip interaktif dan kad ayat semasa dipaparkan dengan susun atur yang kemas. Tiada ralat, teks bertindih, atau elemen terpotong yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png`](.qa_audit/screenshots/guest_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png)
- **Petikan teks halaman:** I'm Not Fine... Let's Talk About Feelings in English Beginner Tanda Selesai Seterusnya Welcome back to a new video, guys. Selamat kembali kawan-kawan ke video baharu. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 20 Welcome back to a ne

### 15. [Pelawat (tanpa log masuk)] Lessons from African Roads & Safari | Mufti Menk - Cape Town — OK

- **URL:** `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Video tertanam, panel transkrip interaktif dan kad ayat semasa dipaparkan dengan susun atur yang kemas tanpa kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_15_special-01a2bf51-0202-7129-8066-0203393c3134.png`](.qa_audit/screenshots/guest_15_special-01a2bf51-0202-7129-8066-0203393c3134.png)
- **Petikan teks halaman:** Lessons from African Roads & Safari | Mufti Menk - Cape Town Special Tanda Selesai Seterusnya Bismillahir Dengan nama Allah Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 34 Bismillahir 0:00 Dengan nama Allah Rahmanir Rahim. 0:05 Yang Ma

### 16. [Pelawat (tanpa log masuk)] NEW | Lessons from the Prophetic Household | Mufti Menk | Li — OK

- **URL:** `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Tiada ralat, teks bertindih, atau elemen UI yang rosak kelihatan. Susun atur dua lajur (video di kiri, transkrip interaktif di kanan) tersusun dan boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png`](.qa_audit/screenshots/guest_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png)
- **Petikan teks halaman:** NEW | Lessons from the Prophetic Household | Mufti Menk | Light Upon Light - Tanzania 2026 Special Tanda Selesai Seterusnya Sari kata dwi-bahasa akan muncul secara automatik mengikut audio perbualan... Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkri

### 17. [Pelawat (tanpa log masuk)] NEW | Special Talk on the Favours of Allah - Zimbabwe - Muft — OK

- **URL:** `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik: video YouTube, panel transkrip interaktif dan kad ayat dipaparkan dengan susun atur yang kemas. Tiada ralat, teks bertindih, atau elemen terpotong yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/guest_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png`](.qa_audit/screenshots/guest_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png)
- **Petikan teks halaman:** NEW | Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk Special Tanda Selesai Seterusnya Assalamualaikum warahmatullahi wabarakatuh. Assalamualaikum warahmatullahi wabarakatuh. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 28

### 1. [User Biasa (akaun percuma)] Nak tahu kenapa ramai orang susah bercakap dalam English? — OK

- **URL:** `http://localhost/`
- **Semak di production (manual):** [https://bijakenglish.imat.my/](https://bijakenglish.imat.my/)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman memaparkan modal pengenalan dengan kandungan yang jelas dan tersusun. Tiada kerosakan visual yang ketara seperti teks bertindih, terpotong, imej rosak, atau butang utama terhalang.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_01_home.png`](.qa_audit/screenshots/free_01_home.png)
- **Petikan teks halaman:** RAHSIA BERCAKAP ENGLISH Nak tahu kenapa ramai orang susah bercakap dalam English? Semuanya sebab kurang vocarb! Tu je! 🤔 Tengok gambar ni 👇 Sebab tu BIJAK ENGLISH ada section quiz hafal ayat dan section video (video dan special). 📝 Quiz Hafal Ayat Untuk tambah vocarb ayat dalam k

### 2. [User Biasa (akaun percuma)] Pilih Plan Anda — OK

- **URL:** `http://localhost/pricing`
- **Semak di production (manual):** [https://bijakenglish.imat.my/pricing](https://bijakenglish.imat.my/pricing)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman harga dipaparkan dengan baik. Tiada ralat, teks terpotong, pertindihan elemen atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_02_pricing.png`](.qa_audit/screenshots/free_02_pricing.png)
- **Petikan teks halaman:** Vocabulary Dashboard Langganan Mudah Pilih Plan Anda Naik taraf ke premium atau langgan bulanan Stripe bila-bila masa. PROMO TERHAD Promo 1 Tahun RM1 / 12 bulan 🔥 Tinggal 100/100 kuota sahaja! Akses selama 12 bulan Semua bahasa & semua level Akses penuh tanpa had Pembayaran Toyyi

### 3. [User Biasa (akaun percuma)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/login`
- **Semak di production (manual):** [https://bijakenglish.imat.my/login](https://bijakenglish.imat.my/login)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman log masuk dipaparkan dengan kemas: kad borang di tengah, medan Email dan Kata Laluan, butang Log Masuk, pilihan Google, serta pautan Daftar semuanya kelihatan lengkap dan tidak bertindih. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal (fakta, bukan semestinya pepijat):**
  - Permintaan rangkaian gagal (1): GET https://challenges.cloudflare.com/cdn-cgi/challenge-platform/h/g/turnstile/f/av0/rch/qaff3/1x00000000000000000000AA/auto/fbE/new/normal?lang=auto (net::ERR_ABORTED)
- **Bukti skrin:** [`.qa_audit/screenshots/free_03_login.png`](.qa_audit/screenshots/free_03_login.png)
- **Petikan teks halaman:** Log Masuk Sambung belajar dengan Vocabulary Email Kata Laluan Lupa? Log Masuk ATAU Log Masuk dengan Google Belum ada akaun? Daftar

### 4. [User Biasa (akaun percuma)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/register`
- **Semak di production (manual):** [https://bijakenglish.imat.my/register](https://bijakenglish.imat.my/register)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman pendaftaran dipaparkan dengan lengkap: kad borang di tengah, medan Nama, Email dan Kata Laluan, widget Cloudflare Turnstile berstatus berjaya, butang "Daftar Percuma" dan pautan "Log Masuk" semuanya kelihatan. Tiada ralat, teks bertindih, atau elemen terpotong yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_04_register.png`](.qa_audit/screenshots/free_04_register.png)
- **Petikan teks halaman:** Daftar Akaun Mula hafal 20 ayat setiap hari Nama Email Kata Laluan Daftar Percuma Sudah ada akaun? Log Masuk

### 5. [User Biasa (akaun percuma)] Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo — OK

- **URL:** `http://localhost/promo`
- **Semak di production (manual):** [https://bijakenglish.imat.my/promo](https://bijakenglish.imat.my/promo)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman promo kelihatan lengkap dan boleh digunakan. Tiada ralat, halaman kosong, teks bertindih, atau butang utama yang tertutup dapat dilihat. Susun atur bahagian hero, perbandingan, demo, pakej harga dan FAQ tersusun dengan baik.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_05_promo.png`](.qa_audit/screenshots/free_05_promo.png)
- **Petikan teks halaman:** Vocabulary Dashboard 100% Online Ingatan Kekal Spaced Repetition Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membosankan Belajar cara ingat ayat lengkap secara automatik menggunakan sistem algoritma saintifik — supaya anda ingat sampai bila-bila! Seronok Gila! 🚀 Anda t

### 6. [User Biasa (akaun percuma)] Vocabulary Video — OK

- **URL:** `http://localhost/video`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video](https://bijakenglish.imat.my/video)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman /video dimuatkan dengan normal: header, tajuk utama, dan grid kad video 3 lajur kelihatan tersusun tanpa pertindihan, teks terpotong, atau imej rosak. Tiada ralat 500/404, halaman kosong, atau elemen yang menghalang tindakan utama.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_06_video.png`](.qa_audit/screenshots/free_06_video.png)
- **Petikan teks halaman:** Vocabulary Video Rumah Video Special Langganan Profil Dwi-Sari Kata Ciri Eksklusif Kuasai Percakapan Sebenar dengan Dual Subtitles Tonton video YouTube pilihan khas kami yang dilengkapi dengan dwi-sari kata (Bahasa Inggeris + terjemahan Bahasa Melayu) serentak. Klik pada transkri

### 7. [User Biasa (akaun percuma)] Video Khas — OK

- **URL:** `http://localhost/special`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special](https://bijakenglish.imat.my/special)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Video Khas dipaparkan dengan normal. Tiada ralat, halaman kosong, teks bertindih, atau elemen yang terpotong kelihatan. Grid kad video tersusun kemas dan butang tindakan jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_07_special.png`](.qa_audit/screenshots/free_07_special.png)
- **Petikan teks halaman:** Video Khas Siri Ceramah Agama Dwi-Bahasa Rumah Video Special Langganan Profil Edisi Khas Siri Khas Agama Special! Belajar Agama Sambil Belajar Bahasa English dengan Dual Subtitles Tonton ceramah agama pilihan bertaraf antarabangsa yang dilengkapi dengan dwi-sari kata (Bahasa Ingg

### 8. [User Biasa (akaun percuma)] Urus Langganan — OK

- **URL:** `http://localhost/subscription`
- **Semak di production (manual):** [https://bijakenglish.imat.my/subscription](https://bijakenglish.imat.my/subscription)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Urus Langganan dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Susun atur kad dan navigasi kelihatan kemas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_08_subscription.png`](.qa_audit/screenshots/free_08_subscription.png)
- **Petikan teks halaman:** Vocabulary Rumah Video Special Langganan Profil Log Keluar Urus Langganan Plan Semasa Promo 1 Tahun RM1.00 / bulan Aktif Tamat/Pembaharuan pada: 29 Disember 2027 Auto-Billing Bila OFF, langganan tamat pada tarikh pembaharuan. Bila ON, caj automatik setiap bulan. Zon Bahaya Membat

### 9. [User Biasa (akaun percuma)] Profil & Tetapan — OK

- **URL:** `http://localhost/profile`
- **Semak di production (manual):** [https://bijakenglish.imat.my/profile](https://bijakenglish.imat.my/profile)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Profil & Tetapan dipaparkan dengan lengkap dan tersusun. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_09_profile.png`](.qa_audit/screenshots/free_09_profile.png)
- **Petikan teks halaman:** Vocabulary Rumah Video Special Langganan Profil Log Keluar Profil & Tetapan Tema Paparan Pilih tema cerah atau gelap Cerah Default Gelap Malam Maklumat Peribadi Nama Email Simpan Tukar Kata Laluan Kata Laluan Semasa Kata Laluan Baru Sahkan Kata Laluan Baru Tukar Kata Laluan Bahas

### 10. [User Biasa (akaun percuma)] “Jumpa lagi.” — OK

- **URL:** `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81`
- **Semak di production (manual):** [https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kuiz dipaparkan dengan normal: kad soalan, medan jawapan dan dua butang tindakan kelihatan lengkap serta tidak bertindih. Tiada ralat, teks terpotong atau elemen pecah yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png`](.qa_audit/screenshots/free_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png)
- **Petikan teks halaman:** Keluar 1 / 20 Listening Mode Terjemahkan ke English: “Jumpa lagi.” Tip: Jika awak susah mengingat, menulis di kertas adalah kaedah terbaik untuk menghafal. Bagi Jawapan Semak Jawapan Tip: Taip jawapan penuh. Jangan risau tentang huruf besar/kecil atau tanda baca.

### 11. [User Biasa (akaun percuma)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/forgot-password`
- **Semak di production (manual):** [https://bijakenglish.imat.my/forgot-password](https://bijakenglish.imat.my/forgot-password)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman lupa kata laluan dipaparkan dengan betul: kad borang di tengah, medan e-mel, widget Cloudflare Turnstile dalam keadaan berjaya, butang "Hantar Pautan" dan pautan kembali ke log masuk semuanya kelihatan dan tidak bertindih. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_11_forgot-password.png`](.qa_audit/screenshots/free_11_forgot-password.png)
- **Petikan teks halaman:** Lupa Kata Laluan Masukkan e-mel untuk menerima pautan set semula kata laluan. Email Hantar Pautan Kembali ke Log Masuk

### 12. [User Biasa (akaun percuma)] How to Talk About Your Home in English — OK

- **URL:** `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman video kelihatan berfungsi dengan baik. Tiada ralat, teks terpotong, pertindihan elemen atau imej rosak yang jelas kelihatan. Susun atur dua lajur (pemain video dan transkrip interaktif) tersusun dan boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png`](.qa_audit/screenshots/free_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png)
- **Petikan teks halaman:** How to Talk About Your Home in English Beginner Tanda Selesai Seterusnya Welcome back, guys, to another video. Selamat kembali kawan-kawan ke video seterusnya. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 26 Welcome back, guys, to anot

### 13. [User Biasa (akaun percuma)] Daily Life English You Can Actually Understand — OK

- **URL:** `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Tiada ralat, teks terpotong, pertindihan elemen atau imej rosak yang jelas kelihatan. Susun atur video, transkrip dan butang tindakan utama kelihatan kemas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png`](.qa_audit/screenshots/free_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png)
- **Petikan teks halaman:** Daily Life English You Can Actually Understand Beginner Tanda Selesai Seterusnya Welcome back to another day in the life comprehensible Selamat kembali ke satu lagi vlog harian yang santai dan mudah difahami. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut T

### 14. [User Biasa (akaun percuma)] I'm Not Fine... Let's Talk About Feelings in English — OK

- **URL:** `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal: pemain video, panel transkrip interaktif dan kad ayat dipaparkan dengan susun atur yang kemas. Tiada ralat, teks bertindih, atau elemen terpotong yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png`](.qa_audit/screenshots/free_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png)
- **Petikan teks halaman:** I'm Not Fine... Let's Talk About Feelings in English Beginner Tanda Selesai Seterusnya Welcome back to a new video, guys. Selamat kembali kawan-kawan ke video baharu. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 20 Welcome back to a ne

### 15. [User Biasa (akaun percuma)] Lessons from African Roads & Safari | Mufti Menk - Cape Town — OK

- **URL:** `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal: video YouTube, panel transkrip interaktif dan kad ayat dipaparkan dengan susun atur dua lajur yang kemas. Tiada ralat, teks bertindih, atau elemen terpotong yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_15_special-01a2bf51-0202-7129-8066-0203393c3134.png`](.qa_audit/screenshots/free_15_special-01a2bf51-0202-7129-8066-0203393c3134.png)
- **Petikan teks halaman:** Lessons from African Roads & Safari | Mufti Menk - Cape Town Special Tanda Selesai Seterusnya Bismillahir Dengan nama Allah Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 34 Bismillahir 0:00 Dengan nama Allah Rahmanir Rahim. 0:05 Yang Ma

### 16. [User Biasa (akaun percuma)] NEW | Lessons from the Prophetic Household | Mufti Menk | Li — OK

- **URL:** `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal dan boleh digunakan. Tiada ralat, kandungan kosong, teks bertindih, atau elemen utama yang tersekat kelihatan dalam tangkapan skrin ini.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png`](.qa_audit/screenshots/free_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png)
- **Petikan teks halaman:** NEW | Lessons from the Prophetic Household | Mufti Menk | Light Upon Light - Tanzania 2026 Special Tanda Selesai Seterusnya Sari kata dwi-bahasa akan muncul secara automatik mengikut audio perbualan... Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkri

### 17. [User Biasa (akaun percuma)] NEW | Special Talk on the Favours of Allah - Zimbabwe - Muft — OK

- **URL:** `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Tiada ralat, teks bertindih, imej rosak atau elemen utama yang terhalang dapat dilihat. Susun atur video, transkrip dan kad ayat adalah kemas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/free_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png`](.qa_audit/screenshots/free_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png)
- **Petikan teks halaman:** NEW | Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk Special Tanda Selesai Seterusnya Assalamualaikum warahmatullahi wabarakatuh. Assalamualaikum warahmatullahi wabarakatuh. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 28

### 1. [User Berbayar (selepas ToyyibPay sandbox)] Nak tahu kenapa ramai orang susah bercakap dalam English? — OK

- **URL:** `http://localhost/`
- **Semak di production (manual):** [https://bijakenglish.imat.my/](https://bijakenglish.imat.my/)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal: modal dipaparkan dengan jelas di atas latar gelap, teks boleh dibaca, tiada pertindihan atau elemen terpotong yang jelas. Butang utama dan butang tutup kelihatan berfungsi dari segi visual.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_01_home.png`](.qa_audit/screenshots/paid_01_home.png)
- **Petikan teks halaman:** RAHSIA BERCAKAP ENGLISH Nak tahu kenapa ramai orang susah bercakap dalam English? Semuanya sebab kurang vocarb! Tu je! 🤔 Tengok gambar ni 👇 Sebab tu BIJAK ENGLISH ada section quiz hafal ayat dan section video (video dan special). 📝 Quiz Hafal Ayat Untuk tambah vocarb ayat dalam k

### 2. [User Berbayar (selepas ToyyibPay sandbox)] Pilih Plan Anda — OK

- **URL:** `http://localhost/pricing`
- **Semak di production (manual):** [https://bijakenglish.imat.my/pricing](https://bijakenglish.imat.my/pricing)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman harga dipaparkan dengan baik: tajuk, dua kad pelan dan butang tindakan utama kelihatan lengkap serta tidak bertindih. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_02_pricing.png`](.qa_audit/screenshots/paid_02_pricing.png)
- **Petikan teks halaman:** Vocabulary Dashboard Langganan Mudah Pilih Plan Anda Naik taraf ke premium atau langgan bulanan Stripe bila-bila masa. PROMO TERHAD Promo 1 Tahun RM1 / 12 bulan 🔥 Tinggal 100/100 kuota sahaja! Akses selama 12 bulan Semua bahasa & semua level Akses penuh tanpa had Pembayaran Toyyi

### 3. [User Berbayar (selepas ToyyibPay sandbox)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/login`
- **Semak di production (manual):** [https://bijakenglish.imat.my/login](https://bijakenglish.imat.my/login)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman log masuk dipaparkan dengan lengkap dan boleh digunakan. Tiada ralat, teks bertindih, atau elemen terpotong yang kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_03_login.png`](.qa_audit/screenshots/paid_03_login.png)
- **Petikan teks halaman:** Log Masuk Sambung belajar dengan Vocabulary Email Kata Laluan Lupa? Log Masuk ATAU Log Masuk dengan Google Belum ada akaun? Daftar

### 4. [User Berbayar (selepas ToyyibPay sandbox)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/register`
- **Semak di production (manual):** [https://bijakenglish.imat.my/register](https://bijakenglish.imat.my/register)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman pendaftaran dipaparkan dengan baik: kad borang di tengah, medan Nama, Email dan Kata Laluan lengkap, widget Cloudflare Turnstile menunjukkan status berjaya, butang "Daftar Percuma" jelas kelihatan dan pautan "Log Masuk" berada di bahagian bawah kad. Tiada kerosakan visual yang ketara.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_04_register.png`](.qa_audit/screenshots/paid_04_register.png)
- **Petikan teks halaman:** Daftar Akaun Mula hafal 20 ayat setiap hari Nama Email Kata Laluan Daftar Percuma Sudah ada akaun? Log Masuk

### 5. [User Berbayar (selepas ToyyibPay sandbox)] Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo — OK

- **URL:** `http://localhost/promo`
- **Semak di production (manual):** [https://bijakenglish.imat.my/promo](https://bijakenglish.imat.my/promo)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman promo dipaparkan dengan lengkap dan boleh dibaca. Tiada ralat, halaman kosong, teks bertindih, atau butang utama yang tertutup kelihatan. Susun atur bahagian hero, perbandingan, demo, pakej harga dan FAQ kelihatan tersusun.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_05_promo.png`](.qa_audit/screenshots/paid_05_promo.png)
- **Petikan teks halaman:** Vocabulary Dashboard 100% Online Ingatan Kekal Spaced Repetition Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membosankan Belajar cara ingat ayat lengkap secara automatik menggunakan sistem algoritma saintifik — supaya anda ingat sampai bila-bila! Seronok Gila! 🚀 Anda t

### 6. [User Berbayar (selepas ToyyibPay sandbox)] Vocabulary Video — OK

- **URL:** `http://localhost/video`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video](https://bijakenglish.imat.my/video)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman /video dipaparkan dengan normal: header, tajuk utama, dan grid kad video tiga lajur kelihatan tersusun tanpa teks bertindih, imej rosak, atau ralat yang kelihatan. Tiada kerosakan visual yang jelas dikesan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_06_video.png`](.qa_audit/screenshots/paid_06_video.png)
- **Petikan teks halaman:** Vocabulary Video Rumah Video Special Langganan Profil Dwi-Sari Kata Ciri Eksklusif Kuasai Percakapan Sebenar dengan Dual Subtitles Tonton video YouTube pilihan khas kami yang dilengkapi dengan dwi-sari kata (Bahasa Inggeris + terjemahan Bahasa Melayu) serentak. Klik pada transkri

### 7. [User Berbayar (selepas ToyyibPay sandbox)] Video Khas — OK

- **URL:** `http://localhost/special`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special](https://bijakenglish.imat.my/special)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal dan boleh digunakan. Tiada ralat, teks terpotong, pertindihan elemen atau imej rosak yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_07_special.png`](.qa_audit/screenshots/paid_07_special.png)
- **Petikan teks halaman:** Video Khas Siri Ceramah Agama Dwi-Bahasa Rumah Video Special Langganan Profil Edisi Khas Siri Khas Agama Special! Belajar Agama Sambil Belajar Bahasa English dengan Dual Subtitles Tonton ceramah agama pilihan bertaraf antarabangsa yang dilengkapi dengan dwi-sari kata (Bahasa Ingg

### 8. [User Berbayar (selepas ToyyibPay sandbox)] Urus Langganan — OK

- **URL:** `http://localhost/subscription`
- **Semak di production (manual):** [https://bijakenglish.imat.my/subscription](https://bijakenglish.imat.my/subscription)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Urus Langganan dipaparkan dengan kemas: navigasi, kad pelan, suis Auto-Billing dan zon bahaya kelihatan lengkap tanpa teks bertindih, terpotong atau ralat. Butang tindakan kelihatan pudar/nyahaktif, namun itu konsisten dengan status langganan yang telah dibatalkan dan bukan kerosakan visual.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_08_subscription.png`](.qa_audit/screenshots/paid_08_subscription.png)
- **Petikan teks halaman:** Vocabulary Rumah Video Special Langganan Profil Log Keluar Urus Langganan Plan Semasa Promo 1 Tahun RM1.00 / bulan Aktif Tamat/Pembaharuan pada: 29 Disember 2027 Auto-Billing Bila OFF, langganan tamat pada tarikh pembaharuan. Bila ON, caj automatik setiap bulan. Zon Bahaya Membat

### 9. [User Berbayar (selepas ToyyibPay sandbox)] Profil & Tetapan — OK

- **URL:** `http://localhost/profile`
- **Semak di production (manual):** [https://bijakenglish.imat.my/profile](https://bijakenglish.imat.my/profile)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Profil & Tetapan dipaparkan dengan lengkap dan tersusun. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_09_profile.png`](.qa_audit/screenshots/paid_09_profile.png)
- **Petikan teks halaman:** Vocabulary Rumah Video Special Langganan Profil Log Keluar Profil & Tetapan Tema Paparan Pilih tema cerah atau gelap Cerah Default Gelap Malam Maklumat Peribadi Nama Email Simpan Tukar Kata Laluan Kata Laluan Semasa Kata Laluan Baru Sahkan Kata Laluan Baru Tukar Kata Laluan Bahas

### 10. [User Berbayar (selepas ToyyibPay sandbox)] “Jumpa lagi.” — OK

- **URL:** `http://localhost/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81`
- **Semak di production (manual):** [https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81](https://bijakenglish.imat.my/quiz/en/17e57a33-f2bf-469b-a1c0-7b6387206c81)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kuiz dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png`](.qa_audit/screenshots/paid_10_quiz-en-17e57a33-f2bf-469b-a1c0-7b6387206c81.png)
- **Petikan teks halaman:** Keluar 1 / 20 Listening Mode Terjemahkan ke English: “Jumpa lagi.” Tip: Jika awak susah mengingat, menulis di kertas adalah kaedah terbaik untuk menghafal. Bagi Jawapan Semak Jawapan Tip: Taip jawapan penuh. Jangan risau tentang huruf besar/kecil atau tanda baca.

### 11. [User Berbayar (selepas ToyyibPay sandbox)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/forgot-password`
- **Semak di production (manual):** [https://bijakenglish.imat.my/forgot-password](https://bijakenglish.imat.my/forgot-password)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman lupa kata laluan dipaparkan dengan kad berpusat, medan e-mel, widget Cloudflare Turnstile dan butang "Hantar Pautan" yang jelas. Tiada kerosakan visual yang ketara.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_11_forgot-password.png`](.qa_audit/screenshots/paid_11_forgot-password.png)
- **Petikan teks halaman:** Lupa Kata Laluan Masukkan e-mel untuk menerima pautan set semula kata laluan. Email Hantar Pautan Kembali ke Log Masuk

### 12. [User Berbayar (selepas ToyyibPay sandbox)] How to Talk About Your Home in English — OK

- **URL:** `http://localhost/video/01a2bf51-cd73-7364-8899-be74528ee2f7`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7](https://bijakenglish.imat.my/video/01a2bf51-cd73-7364-8899-be74528ee2f7)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal. Pemain video sedang memuatkan dengan pemutar berputar dan teks 'Memuatkan video...', manakala transkrip interaktif dipaparkan dengan kemas di sebelah kanan. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png`](.qa_audit/screenshots/paid_12_video-01a2bf51-cd73-7364-8899-be74528ee2f7.png)
- **Petikan teks halaman:** How to Talk About Your Home in English Beginner Tanda Selesai Seterusnya Memuatkan video... Sila tunggu sebentar Sari kata dwi-bahasa akan muncul secara automatik mengikut audio perbualan... Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata

### 13. [User Berbayar (selepas ToyyibPay sandbox)] Daily Life English You Can Actually Understand — OK

- **URL:** `http://localhost/video/01a2bf51-d069-7355-b668-bd6374de062d`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d](https://bijakenglish.imat.my/video/01a2bf51-d069-7355-b668-bd6374de062d)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Pemain video, transkrip interaktif dan butang tindakan utama dipaparkan tanpa pertindihan, teks terpotong atau ralat yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png`](.qa_audit/screenshots/paid_13_video-01a2bf51-d069-7355-b668-bd6374de062d.png)
- **Petikan teks halaman:** Daily Life English You Can Actually Understand Beginner Tanda Selesai Seterusnya Welcome back to another day in the life comprehensible Selamat kembali ke satu lagi vlog harian yang santai dan mudah difahami. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut T

### 14. [User Berbayar (selepas ToyyibPay sandbox)] I'm Not Fine... Let's Talk About Feelings in English — OK

- **URL:** `http://localhost/video/01a2bf51-d334-700d-a258-191c15b59c6f`
- **Semak di production (manual):** [https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f](https://bijakenglish.imat.my/video/01a2bf51-d334-700d-a258-191c15b59c6f)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan normal dan boleh digunakan. Tiada ralat, teks bertindih, atau elemen utama yang rosak kelihatan. Satu permintaan rangkaian gagal (doubleclick) tidak menjejaskan paparan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal (fakta, bukan semestinya pepijat):**
  - Permintaan rangkaian gagal (1): GET https://googleads.g.doubleclick.net/pagead/id (net::ERR_ABORTED)
- **Bukti skrin:** [`.qa_audit/screenshots/paid_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png`](.qa_audit/screenshots/paid_14_video-01a2bf51-d334-700d-a258-191c15b59c6f.png)
- **Petikan teks halaman:** I'm Not Fine... Let's Talk About Feelings in English Beginner Tanda Selesai Seterusnya Welcome back to a new video, guys. Selamat kembali kawan-kawan ke video baharu. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 20 Welcome back to a ne

### 15. [User Berbayar (selepas ToyyibPay sandbox)] Lessons from African Roads & Safari | Mufti Menk - Cape Town — OK

- **URL:** `http://localhost/special/01a2bf51-0202-7129-8066-0203393c3134`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134](https://bijakenglish.imat.my/special/01a2bf51-0202-7129-8066-0203393c3134)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Video tertanam, panel transkrip interaktif dan kad ayat semasa dipaparkan dengan susun atur yang kemas tanpa teks bertindih, terpotong atau elemen rosak yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_15_special-01a2bf51-0202-7129-8066-0203393c3134.png`](.qa_audit/screenshots/paid_15_special-01a2bf51-0202-7129-8066-0203393c3134.png)
- **Petikan teks halaman:** Lessons from African Roads & Safari | Mufti Menk - Cape Town Special Tanda Selesai Seterusnya Bismillahir Dengan nama Allah Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 34 Bismillahir 0:00 Dengan nama Allah Rahmanir Rahim. 0:05 Yang Ma

### 16. [User Berbayar (selepas ToyyibPay sandbox)] NEW | Lessons from the Prophetic Household | Mufti Menk | Li — OK

- **URL:** `http://localhost/special/01a2bf51-0264-71ba-88cf-99b753cb0763`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763](https://bijakenglish.imat.my/special/01a2bf51-0264-71ba-88cf-99b753cb0763)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik. Tiada ralat, teks bertindih, imej rosak atau elemen UI yang jelas pecah. Susun atur dua lajur (video dan transkrip interaktif) tersusun dan boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png`](.qa_audit/screenshots/paid_16_special-01a2bf51-0264-71ba-88cf-99b753cb0763.png)
- **Petikan teks halaman:** NEW | Lessons from the Prophetic Household | Mufti Menk | Light Upon Light - Tanzania 2026 Special Tanda Selesai Seterusnya Sari kata dwi-bahasa akan muncul secara automatik mengikut audio perbualan... Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkri

### 17. [User Berbayar (selepas ToyyibPay sandbox)] NEW | Special Talk on the Favours of Allah - Zimbabwe - Muft — OK

- **URL:** `http://localhost/special/01a2bf51-029a-72e7-adee-f22d603081d3`
- **Semak di production (manual):** [https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3](https://bijakenglish.imat.my/special/01a2bf51-029a-72e7-adee-f22d603081d3)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman kelihatan berfungsi dengan baik: video tertanam, panel transkrip interaktif dan kad ayat dipaparkan tanpa teks bertindih, terpotong atau elemen pecah yang jelas. Tiada ralat 500/404 atau halaman kosong.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/paid_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png`](.qa_audit/screenshots/paid_17_special-01a2bf51-029a-72e7-adee-f22d603081d3.png)
- **Petikan teks halaman:** NEW | Special Talk on the Favours of Allah - Zimbabwe - Mufti Menk Special Tanda Selesai Seterusnya Assalamualaikum warahmatullahi wabarakatuh. Assalamualaikum warahmatullahi wabarakatuh. Transkrip Interaktif Klik pada baris untuk melompat ke babak tersebut Transkrip Kosa Kata 28

### 1. [Admin (panel admin)] Dashboard Admin — OK

- **URL:** `http://localhost/admin/dashboard`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/dashboard](https://bijakenglish.imat.my/admin/dashboard)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Dashboard Admin dipaparkan dengan baik. Tiada ralat, teks bertindih, imej rosak atau elemen utama yang terhalang kelihatan. Susun atur kad dan sidebar kelihatan teratur.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_01_admin-dashboard.png`](.qa_audit/screenshots/admin_01_admin-dashboard.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Dashboard Admin Pemantauan Pelawat Aktif Masa Nyata Live now Masa Nyata 1 Total visitors 14 Pelawat aktif di laman: Admin V

### 2. [Admin (panel admin)] Pilih Plan Anda — OK

- **URL:** `http://localhost/pricing`
- **Semak di production (manual):** [https://bijakenglish.imat.my/pricing](https://bijakenglish.imat.my/pricing)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman harga dipaparkan dengan baik. Tiada ralat, teks bertindih, atau butang utama yang terhalang kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_02_pricing.png`](.qa_audit/screenshots/admin_02_pricing.png)
- **Petikan teks halaman:** Vocabulary Dashboard Langganan Mudah Pilih Plan Anda Naik taraf ke premium atau langgan bulanan Stripe bila-bila masa. PROMO TERHAD Promo 1 Tahun RM1 / 12 bulan 🔥 Tinggal 100/100 kuota sahaja! Akses selama 12 bulan Semua bahasa & semua level Akses penuh tanpa had Pembayaran Toyyi

### 3. [Admin (panel admin)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/login`
- **Semak di production (manual):** [https://bijakenglish.imat.my/login](https://bijakenglish.imat.my/login)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman log masuk dipaparkan dengan kemas: kad borang di tengah, ikon, tajuk, medan Email dan Kata Laluan, butang Log Masuk, pilihan Google, serta pautan Daftar semuanya kelihatan lengkap tanpa pertindihan, teks terpotong atau ralat.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_03_login.png`](.qa_audit/screenshots/admin_03_login.png)
- **Petikan teks halaman:** Log Masuk Sambung belajar dengan Vocabulary Email Kata Laluan Lupa? Log Masuk ATAU Log Masuk dengan Google Belum ada akaun? Daftar

### 4. [Admin (panel admin)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/register`
- **Semak di production (manual):** [https://bijakenglish.imat.my/register](https://bijakenglish.imat.my/register)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman pendaftaran dipaparkan dengan normal: kad borang di tengah, medan Nama, Email dan Kata Laluan lengkap, widget Cloudflare berjaya dimuatkan, butang "Daftar Percuma" dan pautan "Log Masuk" kelihatan jelas. Tiada kerosakan visual yang ketara.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_04_register.png`](.qa_audit/screenshots/admin_04_register.png)
- **Petikan teks halaman:** Daftar Akaun Mula hafal 20 ayat setiap hari Nama Email Kata Laluan Daftar Percuma Sudah ada akaun? Log Masuk

### 5. [Admin (panel admin)] Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membo — OK

- **URL:** `http://localhost/promo`
- **Semak di production (manual):** [https://bijakenglish.imat.my/promo](https://bijakenglish.imat.my/promo)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman promo kelihatan lengkap dan boleh digunakan. Tiada ralat, teks bertindih, imej rosak atau butang utama yang terhalang dapat dilihat.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_05_promo.png`](.qa_audit/screenshots/admin_05_promo.png)
- **Petikan teks halaman:** Vocabulary Dashboard 100% Online Ingatan Kekal Spaced Repetition Kuasai Bahasa English Tanpa Perlu Menghafal Kamus Yang Membosankan Belajar cara ingat ayat lengkap secara automatik menggunakan sistem algoritma saintifik — supaya anda ingat sampai bila-bila! Seronok Gila! 🚀 Anda t

### 6. [Admin (panel admin)] Pusat Analitik — OK

- **URL:** `http://localhost/admin/analytics`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/analytics](https://bijakenglish.imat.my/admin/analytics)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Pusat Analitik dipaparkan dengan normal: sidebar, tajuk, kad metrik dan bahagian Panduan Istilah tersusun tanpa teks bertindih, terpotong atau elemen rosak yang jelas kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_06_admin-analytics.png`](.qa_audit/screenshots/admin_06_admin-analytics.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Pusat Analitik Pantau penggunaan ciri, pertumbuhan pengguna dan atribusi pendaftaran Segar Semula DAU Daily Active Users — 

### 7. [Admin (panel admin)] Bahasa — OK

- **URL:** `http://localhost/admin/languages`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/languages](https://bijakenglish.imat.my/admin/languages)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Bahasa dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_07_admin-languages.png`](.qa_audit/screenshots/admin_07_admin-languages.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Bahasa Tambah Bahasa Bendera Kod Nama Status Tindakan 🇬🇧 en English Aktif 🇩🇪 de German Aktif

### 8. [Admin (panel admin)] Level — 🇬🇧 English — OK

- **URL:** `http://localhost/admin/levels?language_id=01a2bf51-01f5-711e-ba92-1909b488dc90`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/levels](https://bijakenglish.imat.my/admin/levels)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Level untuk English dipaparkan dengan normal. Tiada ralat, teks bertindih, atau elemen yang terpotong kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_08_admin-levels.png`](.qa_audit/screenshots/admin_08_admin-levels.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Level — 🇬🇧 English PILIH BAHASA: 🇬🇧 English 🇩🇪 German Senarai Level Tambah Level No Nama Level Tindakan 1 Level 1 Ayat 2 Le

### 9. [Admin (panel admin)] Ayat — Level 1 — OK

- **URL:** `http://localhost/admin/sentences?language_id=01a2bf51-01f5-711e-ba92-1909b488dc90&level_id=17e57a33-f2bf-469b-a1c0-7b6387206c81`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/sentences](https://bijakenglish.imat.my/admin/sentences)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Ayat — Level 1 dipaparkan dengan normal. Tiada ralat, teks bertindih, atau elemen utama yang tersembunyi. Borang input, butang tindakan dan jadual ayat kelihatan tersusun serta boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_09_admin-sentences.png`](.qa_audit/screenshots/admin_09_admin-sentences.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Ayat — Level 1 20 ayat BAHASA: 🇬🇧 English 🇩🇪 German LEVEL: Level 1 - Level 1 Level 2 - Level 2 Level 3 - Level 3 Level 4 - 

### 10. [Admin (panel admin)] Pengurusan Video — OK

- **URL:** `http://localhost/admin/videos`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/videos](https://bijakenglish.imat.my/admin/videos)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Pengurusan Video kelihatan berfungsi dengan baik. Tiada ralat, halaman kosong, teks bertindih, atau elemen utama yang rosak kelihatan. Susun atur jadual playlist, sidebar dan butang tindakan kelihatan kemas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_10_admin-videos.png`](.qa_audit/screenshots/admin_10_admin-videos.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Pengurusan Video Urus playlist video YouTube, sari kata dan tetapan akses. Tambah Video Senarai Playlist Video VIDEO BAHASA

### 11. [Admin (panel admin)] Pengurusan Video Khas (Special) — OK

- **URL:** `http://localhost/admin/special`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/special](https://bijakenglish.imat.my/admin/special)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Pengurusan Video Khas (Special) dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Senarai jadual dan tindakan utama boleh dibaca serta digunakan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_11_admin-special.png`](.qa_audit/screenshots/admin_11_admin-special.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Pengurusan Video Khas (Special) Urus playlist video ceramah bilingual, sari kata dwibahasa, dan timing tepat. Tambah Video 

### 12. [Admin (panel admin)] Plan Harga — OK

- **URL:** `http://localhost/admin/plans`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/plans](https://bijakenglish.imat.my/admin/plans)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Plan Harga dipaparkan dengan normal. Dua kad pelan (Promo 1 Tahun dan Monthly Premium) kelihatan lengkap dengan harga, status Dipaparkan, suis Papar dan butang Edit. Tiada teks bertindih, terpotong, imej rosak atau ralat yang kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_12_admin-plans.png`](.qa_audit/screenshots/admin_12_admin-plans.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Plan Harga 2 plan Promo 1 Tahun lifetime Dipaparkan Papar RM1.00 / 12 bulan Had Pengguna: 100 orang Tempoh Aktif: 12 bulan 

### 13. [Admin (panel admin)] Kupon — OK

- **URL:** `http://localhost/admin/coupons`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/coupons](https://bijakenglish.imat.my/admin/coupons)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Kupon dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Keadaan kosong senarai kupon adalah sengaja dan bukan kerosakan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_13_admin-coupons.png`](.qa_audit/screenshots/admin_13_admin-coupons.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Kupon Senarai Kupon Tiada kupon ditemui. Sila jana kupon baharu di bawah. Jana Kupon Pantas Kod Kupon Tempoh (hari) Had Gun

### 14. [Admin (panel admin)] Pengguna — OK

- **URL:** `http://localhost/admin/users`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/users](https://bijakenglish.imat.my/admin/users)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Pengguna dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Jadual pengguna, penapis carian, penomboran dan tindakan baris kelihatan lengkap serta boleh dibaca.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_14_admin-users.png`](.qa_audit/screenshots/admin_14_admin-users.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Pengguna Pengurusan dan senarai lengkap ahli platform. 6 pengguna 20 setiap halaman 50 setiap halaman 100 setiap halaman Ca

### 15. [Admin (panel admin)] Hantar Emel Pengguna (Broadcast) — OK

- **URL:** `http://localhost/admin/emails`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/emails](https://bijakenglish.imat.my/admin/emails)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman admin Hantar Emel Pengguna dipaparkan dengan lengkap dan boleh difahami. Tiada ralat, teks bertindih, elemen terpotong atau butang utama yang tersembunyi kelihatan. Bahagian sejarah penghantaran di bawah hanya sebahagian kelihatan kerana halaman boleh ditatal, bukan kerosakan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_15_admin-emails.png`](.qa_audit/screenshots/admin_15_admin-emails.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Hantar Emel Pengguna (Broadcast) Hantar hebahan atau pengumuman rasmi kepada semua pengguna, pengguna berbayar sahaja, atau

### 16. [Admin (panel admin)] Transaksi — OK

- **URL:** `http://localhost/admin/transactions`
- **Semak di production (manual):** [https://bijakenglish.imat.my/admin/transactions](https://bijakenglish.imat.my/admin/transactions)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman Transaksi dipaparkan dengan normal. Tiada ralat, teks bertindih, elemen terpotong atau masalah kontras yang kelihatan.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_16_admin-transactions.png`](.qa_audit/screenshots/admin_16_admin-transactions.png)
- **Petikan teks halaman:** Vocabulary Admin Dashboard Pusat Analitik Bahasa Level Ayat Video YouTube Video Khas Plan Harga Kupon Pengguna Hantar Emel Transaksi Ke App Utama Log Keluar Transaksi 4 rekod Invoice Pengguna Jumlah Status Tarikh 01a2bfb7-599 QA Fasa 8 RM1.00 Dibayar 29/12/2026 01a2bfb2-c09 QA Fa

### 17. [Admin (panel admin)] Vocabulary — Hafal Ayat, Bukan Perkataan — OK

- **URL:** `http://localhost/forgot-password`
- **Semak di production (manual):** [https://bijakenglish.imat.my/forgot-password](https://bijakenglish.imat.my/forgot-password)
- **HTTP:** 200 · **Tajuk:** Vocabulary — Hafal Ayat, Bukan Perkataan
- **Ringkasan AI:** Halaman lupa kata laluan dipaparkan dengan betul: kad borang di tengah, medan e-mel, widget Cloudflare Turnstile berstatus berjaya, butang "Hantar Pautan" dan pautan kembali ke log masuk semuanya kelihatan dan tidak bertindih. Tiada kerosakan visual yang jelas.
- **Dapatan AI:** Tiada dapatan.
- **Isyarat teknikal:** Tiada
- **Bukti skrin:** [`.qa_audit/screenshots/admin_17_forgot-password.png`](.qa_audit/screenshots/admin_17_forgot-password.png)
- **Petikan teks halaman:** Lupa Kata Laluan Masukkan e-mel untuk menerima pautan set semula kata laluan. Email Hantar Pautan Kembali ke Log Masuk

## Status Docker & Pembersihan

- **Persekitaran:** Docker (production-like) menggunakan `C:\Users\mypc\Desktop\Vocabulary\.qa_audit\docker-compose.qa.yml` dengan nama projek `abuqa_vocabulary`. Tiada fallback kepada pelayan dev tempatan.
- **Status pembersihan:** Dibersihkan (container, volume, rangkaian, imej baharu & build cache)
- **Log ringkas `docker compose up` (hujung):**

```text
546a2c5abe2bb9a0464c8e66 done
#12 exporting config sha256:9a833069005020e905b3d5022b77f88ad6e8c11f0d6e2f7f74e951bf88169de0 done
#12 exporting attestation manifest sha256:3025cfd703fdc334610767fd1121cbf846b409edd151523f0514725126fe6893 0.0s done
#12 exporting manifest list sha256:d7bb5cf05e6a7055d16e85ad17a264247b42c846c15c44bc9ad273c2e8af1406
#12 exporting manifest list sha256:d7bb5cf05e6a7055d16e85ad17a264247b42c846c15c44bc9ad273c2e8af1406 0.0s done
#12 naming to docker.io/library/abuqa_vocabulary-frontend-app:latest done
#12 unpacking to docker.io/library/abuqa_vocabulary-frontend-app:latest 0.0s done
#12 DONE 0.2s

#13 resolving provenance for metadata file
#13 DONE 0.1s

 Image abuqa_vocabulary-frontend-app Building 
 Image abuqa_vocabulary-frontend-app Built 
 Container abuqa_vocabulary-frontend-app-1 Running 
 Container abuqa_vocabulary-nginx-1 Running 
 Container abuqa_vocabulary-postgres-1 Running 
 Container abuqa_vocabulary-redis-1 Running 
 Container abuqa_vocabulary-laravel-app-1 Running 
 Container abuqa_vocabulary-postgres-1 Waiting 
 Container abuqa_vocabulary-redis-1 Waiting 
 Container abuqa_vocabulary-postgres-1 Healthy 
 Container abuqa_vocabulary-redis-1 Healthy
```

- **Arahan pembersihan dijalankan:**
  - `docker compose -f C:\Users\mypc\Desktop\Vocabulary\.qa_audit\docker-compose.qa.yml -p abuqa_vocabulary down -v --rmi local --remove-orphans` — OK
  - `docker image prune -f` — OK
  - `docker builder prune -f` — OK

**Penggunaan cakera Docker SEBELUM audit:**

```text
TYPE            TOTAL     ACTIVE    SIZE      RECLAIMABLE
Images          9         5         4.443GB   307MB (6%)
Containers      5         5         221.2kB   0B (0%)
Local Volumes   5         2         226MB     80.96MB (35%)
Build Cache     38        0         5.808GB   2.074GB
```

**Penggunaan cakera Docker SELEPAS pembersihan:**

```text
TYPE            TOTAL     ACTIVE    SIZE      RECLAIMABLE
Images          8         0         1.33GB    1.207GB (90%)
Containers      0         0         0B        0B
Local Volumes   5         0         226.1MB   226.1MB (100%)
Build Cache     30        0         620.7MB   0B
```

## Metodologi & Had Semakan

1. **Persekitaran Docker (production-like):** projek dijalankan melalui `docker compose up -d --build` seperti yang ditetapkan dalam fail compose projek. Jika Docker gagal, audit tidak diteruskan (tidak guna `npm run dev` / `php artisan serve` sebagai ganti).
2. **Playwright (read-only):** Chrome headless, viewport 1440×900, tangkapan skrin penuh (full-page) selepas scroll untuk memuatkan elemen lazy. Tool hanya **melayari pautan** — tidak mengisi/menghantar borang, tidak menekan butang yang mengubah data, dan tidak log masuk dengan akaun sebenar (kecuali peranan ujian khas di bawah).
3. **Peranan diuji (--roles):** setiap peranan di-crawl dalam konteks pelayar berasingan (storage_state Playwright) — **Pelawat (tanpa log masuk)** (`guest`), **User Biasa (akaun percuma)** (`free`), **User Berbayar (selepas ToyyibPay sandbox)** (`paid`), **Admin (panel admin)** (`admin`). Untuk peranan `free`/`paid`, tool mendaftar **satu akaun ujian baharu** melalui borang pendaftaran aplikasi, kemudian (jika `paid`) menaik taraf akaun itu melalui aliran pembayaran **sandbox** aplikasi (cth. ToyyibPay `dev.toyyibpay.com`). Akaun ujian ini ialah satu-satunya data yang diubah dalam audit ini.
4. **AI visual check:** setiap tangkapan skrin dinilai oleh model vision DeepSeek (`deepseek-flash`) seperti pengguna manusia. Prompt menetapkan supaya AI **tidak** menganggap reka bentuk sengaja, empty state, atau ciri yang tiada sebagai pepijat — hanya kerosakan yang benar-benar kelihatan (halaman ralat, halaman kosong, teks bertindih/terpotong, imej rosak, kontras tidak boleh dibaca, susun atur pecah).
5. **Bukan ujian fungsi mendalam:** aliran seperti muat naik fail, semakan e-mel, atau kuiz interaktif tidak diuji secara terperinci. Senarai halaman terhad kepada pautan yang ditemui (lihat `--max-pages`).
6. **Had AI:** penilaian visual AI boleh tersilap anggap. Setiap dapatan di bawah adalah **disyaki**, bukan pengesahan muktamad — Tuan perlu semak bukti skrin dahulu.

## Langkah Seterusnya (Untuk Tuan Semak)

1. Buka folder `.qa_audit/screenshots/` dalam projek dan semak setiap bukti skrin.
   - Jika preview Markdown masih menunjukkan laporan lama (nama fail gambar tidak dijumpai), tutup & buka semula preview atau jalankan `Developer: Reload Window`.
2. Tandakan dapatan AI yang benar-benar pepijat; abaikan cadangan kosmetik jika ia reka bentuk sengaja.
3. Baiki secara manual (atau minta AI lain) — tool ini sengaja **tidak** membaiki apa-apa.
4. Selepas pembaikan, jalankan semula: *"Abu Hanifah jalankan fasa 8"* untuk audit baharu.
