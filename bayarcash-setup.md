# Panduan Sambungan Bayarcash — API Production (dan Sandbox)

Dokumen ini menerangkan cara menyambungkan **Vocabulary (Bijak English)** kepada **API Bayarcash yang sebenar (production)** melalui halaman **Admin → Payment Gateway**.

Rujukan rasmi:
- API Reference v3: https://api-reference.bayarcash.com/
- Dokumentasi lama (v2/v3): https://api.webimpian.support/bayarcash
- Console production: https://console.bayar.cash
- Console sandbox: https://console.bayarcash-sandbox.com

---

## 1. Ringkasan aliran pembayaran

```
Pelanggan ( /promo atau /pricing )
   │  POST /api/subscription/payment/create
   ▼
Backend (PaymentController → BayarcashService)
   │  POST https://api.console.bayar.cash/v3/payment-intents  (Bearer PAT + checksum)
   ▼
Pelanggan dibawa ke halaman Bayarcash (url) → pilih bank → bayar
   │
   ├── Bayarcash POST /api/subscription/bayarcash/callback      (server → server)
   └── Bayarcash redirect GET /subscription?transaction_id=...&order_number=...&checksum=...
            │  Frontend POST /api/subscription/payment/verify-return
            ▼
Backend sahkan checksum + GET /v3/transactions/{transaction_id} → aktifkan langganan
```

Gateway aktif dibaca daripada jadual `payment_gateways` (boleh ditukar antara **ToyyibPay**, **Bayarcash**, **Stripe** melalui admin — satu sahaja aktif pada satu masa).

---

## 2. Kredential yang diperlukan (production)

Ambil 3 kredential ini daripada **https://console.bayar.cash** (production) — **bukan** daripada console sandbox, kerana token production dan sandbox berasingan dan tidak boleh bertukar guna.

| # | Kredential | Di mana untuk dapatkan | Ditulis sebagai |
|---|---|---|---|
| 1 | **Personal Access Token (PAT)** | Console → Account settings / API token → Create token | `BAYARCASH_API_TOKEN` |
| 2 | **API Secret Key** | Console → Profile (API Secret Key) | `BAYARCASH_API_SECRET` |
| 3 | **Portal Key** | Console → Portal → pilih portal anda → `portal_key` (32 aksara hex) | `BAYARCASH_PORTAL_KEY` |

Tambahan:
- **Channel pembayaran** — FPX (`1`) diaktifkan secara lalai. Channel lain (DuitNow `5`, DuitNow QR `6`, Kad `12`, TnG `16`, Boost `17`, GrabPay `18`, ShopeePay `21`) perlu diminta aktifkan dengan pihak Bayarcash terlebih dahulu. Gunakan channel yang benar-benar aktif pada portal anda sahaja.
- **URL awam HTTPS** — callback dan return URL produksi. Pastikan `APP_URL` dalam `.env` pelayan = `https://bijakenglish.imat.my` (backend menggunakan `url('/api/subscription/bayarcash/callback')`, jadi ia mengikut `APP_URL`).

---

## 3. Langkah sambungan ke API production

### Langkah 1 — Log masuk ke console production
Buka https://console.bayar.cash dan log masuk dengan akaun merchant sebenar.

### Langkah 2 — Salin Personal Access Token (PAT)
1. Pergi ke tetapan akaun → bahagian API token.
2. Cipta token baharu (atau guna yang sedia ada).
3. Salin token (bermula dengan `eyJ...`). Token ini dihantar sebagai `Authorization: Bearer <token>`.

### Langkah 3 — Salin API Secret Key
Pergi ke halaman Profile → salin **API Secret Key**. Kunci ini digunakan untuk:
- menjana `checksum` (HMAC-SHA256) pada setiap permintaan `payment-intents`;
- mengesahkan `checksum` callback dan return URL (wajib betul — jika salah, transaksi ditolak).

### Langkah 4 — Salin Portal Key
Pergi ke menu Portal → buka portal yang digunakan untuk mengutip bayaran → salin `portal_key` (contoh format: `8071f96930373cfdec73c0fda23dcc75`).

### Langkah 5 — Tetapkan kredential dalam `.env` pelayan (disyorkan)
Kredential **tidak perlu** dimasukkan melalui halaman admin — cukup letak dalam `.env` pelayan (fail `.env` yang sama digunakan untuk `DB_*`, `STRIPE_*`, `TOYYIBPAY_*`).

1. Edit `.env` di pelayan (folder `docker-compose` production, `/root/vocabulary/.env`), tambah:
   ```dotenv
   BAYARCASH_API_TOKEN=eyJ...
   BAYARCASH_API_SECRET=...
   BAYARCASH_PORTAL_KEY=...
   BAYARCASH_SANDBOX=false
   BAYARCASH_PAYMENT_CHANNELS=1
   ```
   (Semua channel yang disokong: `1`=FPX, `5`=DuitNow Online Banking/Wallets, `6`=DuitNow QR, `12`=Kad, `16`=Touch 'n Go, `17`=Boost, `18`=GrabPay, `21`=ShopeePay — pisahkan dengan koma, cth `BAYARCASH_PAYMENT_CHANNELS=1,5`.)
2. Muat semula konfigurasi Laravel (wajib selepas ubah `.env` kerana production menggunakan config cache):
   ```bash
   cd /root/vocabulary
   docker exec vocabulary-laravel-prod php artisan config:cache
   docker compose restart laravel-app laravel-worker
   ```
3. Buka **Admin → Payment Gateway** (`/admin/payment-gateways`). Kad **Bayarcash** akan menunjukkan lencana hijau **"Kredential lengkap (dari .env)"**. Hidupkan **suis ON** di penjuru kad Bayarcash — suis ToyyibPay akan **automatik OFF** (kedua-duanya untuk pelan Promo 1 Tahun yang sama).

Lencana sumber kredential pada kad:
| Lencana | Maksud |
|---|---|
| **Kredential lengkap (dari .env)** | Kredential dibaca daripada `.env` pelayan (tiada apa perlu diisi di admin) |
| **Kredential lengkap (melalui Admin)** | Kredential diisi melalui borang Admin → Payment Gateway |
| **Belum dikonfigurasi** | Kunci `.env` belum ditetapkan (atau `config:cache` belum dijalankan) |

> Pilihan lain (tidak disyorkan jika Tuan mahu segalanya di `.env`): klik **"Kemas kini kredential melalui admin (pilihan)"** pada kad dan isi borang. Nilai yang disimpan melalui Admin (disulitkan `encrypted:array` dalam lajur `payment_gateways.config` menggunakan `APP_KEY`) akan **mengatasi** nilai `.env`.

### Langkah 6 — Uji sambungan
Klik **Uji Sambungan** pada kad Bayarcash.
- Backend memanggil `GET {base}/portals?portal_key=...` dengan token production (dibaca dari `.env`).
- Kejayaan: **"Sambungan berjaya! Portal: <nama> · N channel aktif."**
- Jika gagal: rujuk bahagian [Penyelesaian masalah](#7-penyelesaian-masalah).

### Langkah 7 — Hidupkan Bayarcash (suis ON)
Hidupkan **suis ON** pada kad Bayarcash. Suis ToyyibPay akan dimatikan automatik kerana kedua-duanya untuk pelan **Promo 1 Tahun** yang sama. Suis **Stripe** (pelan Monthly Premium) berdiri sendiri — boleh ON serentak.
Selepas itu, halaman `/promo` dan `/pricing` akan memaparkan **"Pembayaran Bayarcash (FPX)"** (atau channel yang dipilih) dan butang beli akan menggunakan Bayarcash.
Jika gateway dihidupkan tetapi kredential belum dibaca, sistem tetap menukar suis tetapi memaparkan amaran dengan senarai pemboleh ubah `.env` yang belum lengkap.

### Langkah 8 — (Tiada tetapan tambahan di console diperlukan)
`callback_url` (`/api/subscription/bayarcash/callback`) dan `return_url` (`/subscription`) dihantar dalam setiap permintaan `payment-intents`, jadi Bayarcash akan memanggil URL tersebut seperti yang diberi. Pastikan sahaja domain boleh dicapai dari internet melalui HTTPS.

---

## 4. Sandbox vs Production

| Perkara | Sandbox | Production |
|---|---|---|
| Console | `console.bayarcash-sandbox.com` | `console.bayar.cash` |
| API v3 base URL | `https://api.console.bayarcash-sandbox.com/v3` | `https://api.console.bayar.cash/v3` |
| Kredential (PAT / Secret / Portal Key) | Berasingan (tidak sah di production) | Berasingan (tidak sah di sandbox) |
| Mod di admin | Switch **Mod Sandbox: ON** | Switch **Mod Sandbox: OFF** |
| Wang sebenar | Tidak | Ya |

Senarai semak menukar sandbox → production:
1. Ambil 3 kredential **production** dari console.bayar.cash.
2. Tampal di kad Bayarcash → **Mod Sandbox OFF** → Simpan.
3. **Uji Sambungan** → mesti "Sambungan berjaya!".
4. Pastikan channel yang dipilih aktif di portal production.
5. Pastikan `APP_URL` pelayan = domain production.
6. Aktifkan Bayarcash.
7. Uji 1 pembayaran sebenar (RM1 atau harga promo) → semak:
   - Transaksi bertanda **paid** di Admin → Transaksi,
   - langganan pelanggan aktif (`subscription_source` = `Bayarcash` / `Lifetime`),
   - transaksi muncul di **console.bayar.cash → Transactions**.

---

## 5. Tetapan penting

| Perkara | Nilai |
|---|---|
| Kod channel FPX | `1` |
| Kod channel DuitNow Online Banking/Wallets | `5` |
| Kod channel DuitNow QR | `6` |
| Kod channel Kad | `12` |
| Status transaksi Bayarcash | `0` New · `1` Pending · `2` Failed · `3` Success · `4` Cancelled |
| Jumlah minimum | RM1.00 (`amount` dihantar dengan 2 tempat perpuluhan, cth `"50.00"`) |
| `order_number` | Dijana oleh sistem: `BC` + `yymmddHis` + 4 aksara rawak (maks 30 aksara) |
| Endpoint callback | `POST /api/subscription/bayarcash/callback` (server-to-server) |
| Endpoint return | `GET /subscription?transaction_id=...&order_number=...&checksum=...` |
| Webhook ToyyibPay (jika tukar balik) | `POST /api/subscription/toyyibpay/webhook` |
| Tukar balik ke ToyyibPay | Kad ToyyibPay → hidupkan **suis ON** (Bayarcash auto OFF; kredential kekal) |
| Gateway Promo 1 Tahun saling eksklusif | ToyyibPay ↔ Bayarcash — hanya satu boleh ON pada satu masa |
| Stripe (Monthly Premium) | Suis berasingan — boleh ON serentak dengan gateway promo |

Status promo/kuota boleh disemak melalui `GET /api/subscription/payment-info` (digunakan oleh `/promo` & `/pricing`).

---

## 6. Penyelesaian masalah

| Gejala | Punca / Tindakan |
|---|---|
| Uji Sambungan: "Personal Access Token tidak sah atau telah tamat tempoh." | PAT salah atau daripada environment lain (sandbox vs production). Cipta token semula di console yang betul. |
| Uji Sambungan: "Portal Key tidak dijumpai dalam akaun Bayarcash ini." | Portal Key tidak sepadan dengan akaun token. Salin semula dari menu Portal. |
| Uji Sambungan: "channel berikut belum diaktifkan pada portal: ..." | Channel belum diaktifkan. Buang tanda channel tersebut atau minta Bayarcash aktifkan. |
| Suis ON tetapi lencana masih "Belum dikonfigurasi" | Kredential belum dibaca. Tetapkan `BAYARCASH_API_TOKEN`, `BAYARCASH_API_SECRET`, `BAYARCASH_PORTAL_KEY` dalam `.env` pelayan lalu jalankan `php artisan config:cache` + restart container (atau isi borang admin). Amaran toast akan menyenaraikan pemboleh ubah yang belum lengkap. |
| Kredential sudah ada dalam `.env` tetapi kad masih "Belum dikonfigurasi" | Production menggunakan config cache — jalankan `docker exec vocabulary-laravel-prod php artisan config:cache` kemudian `docker compose restart laravel-app` (`laravel-worker` juga jika mahu). Semak juga ejaan nama pemboleh ubah. |
| Ralat semasa cipta pembayaran: "Gateway Bayarcash belum dikonfigurasi sepenuhnya." | Medan config masih kosong. Simpan semula kredential. |
| Callback ditolak (`400 INVALID`) | Checksum tidak sepadan. Pastikan **API Secret Key** yang sama digunakan semasa membuat payment intent dan semasa mengesahkan callback. Jangan tukar secret di tengah aliran. |
| Pembayaran berjaya di Bayarcash tetapi langganan tidak aktif | Semak log Laravel (`storage/logs/laravel.log`) untuk `Bayarcash`. Pastikan `APP_URL` betul (callback URL betul), dan `checksum` lulus. Pengguna juga boleh kembali ke `/subscription` — verify-return akan mengesahkan terus melalui API `GET /v3/transactions/{id}`. |
| Bayarcash hantar callback berulang kali | Callback tidak menerima HTTP 200. Pastikan endpoint `/api/subscription/bayarcash/callback` mencapai backend (bukan 403/CSRF — ia route API awam). |
| Transaction tidak dijumpai semasa verify-return | `order_number`/`transaction_id` tidak sepadan dengan rekod `transactions` milik pengguna. Semak trafik atau parameter URL. |

---

## 7. Keselamatan

- Jangan letak PAT, API Secret, atau Portal Key dalam kod frontend atau dalam repo (`.env` di-ignore oleh git).
- Kredential yang dimasukkan melalui admin disulitkan dalam DB dengan `APP_KEY` pelayan; jangan tukar `APP_KEY` tanpa menyimpan semula kredential gateway.
- Bayarcash menghantar sehingga 5 kali cubaan callback setiap 300 saat bagi callback yang gagal; endpoint tidak bergantung kepada callback semata-mata kerana return URL turut mengesahkan terus dengan API.
- Setiap pembayaran (callback dan return) disahkan dua lapis: (1) checksum HMAC-SHA256, (2) semakan `GET /v3/transactions/{transaction_id}` (status mesti `3` / Success dan `order_number` mesti sama).
- Pembayaran setiap pengguna direkod dengan `order_number` unik; transaksi lama tidak dipadam bila menukar gateway.

---

## 8. Rujukan API (ringkas)

| Tujuan | Permintaan |
|---|---|
| Cipta payment intent | `POST {base}/payment-intents` dengan `portal_key`, `payment_channel`, `order_number`, `amount`, `payer_name`, `payer_email`, `return_url`, `callback_url`, `checksum` |
| Checksum permintaan | `hash_hmac('sha256', implode('|', [payment_channel, order_number, amount, payer_name, payer_email] disusun kunci), secret)` |
| Semak transaksi | `GET {base}/transactions/{transaction_id}` (Bearer PAT) |
| Checksum callback | `hash_hmac('sha256', implode('|', [record_type, transaction_id, exchange_reference_number, exchange_transaction_id, order_number, currency, amount, payer_name, payer_email, payer_bank_name, status, status_description, datetime] disusun kunci), secret)` |
| Checksum return URL | `hash_hmac('sha256', implode('|', [transaction_id, exchange_reference_number, exchange_transaction_id, order_number, currency, amount, payer_bank_name, status, status_description] disusun kunci), secret)` |

{base} = `https://api.console.bayar.cash/v3` (production) atau `https://api.console.bayarcash-sandbox.com/v3` (sandbox).
