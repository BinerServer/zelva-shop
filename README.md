# Zelva Shop — Toko Online (PHP Native + Desain Stitch)

Satu folder, dua bagian: **desain toko dari Google Stitch** (tidak diubah
sama sekali) + **backend PHP native** (checkout, QRIS/VA Midtrans, transfer
manual, ongkir + resi + tracking api.co.id).

## Struktur

```
public/index.php      # front controller: halaman Stitch + semua endpoint API
public/.htaccess      # Apache: arahkan semua request ke index.php, blokir .env
views/stitch/         # export Google Stitch (TokoSegar) — JANGAN DIUBAH
  tokosegar_homepage_storefront/code.html   # Beranda (GET /)
  tokosegar_katalog_produk_pangan_segar/code.html
  ... 33 layar, masing-masing code.html + screen.png
  tokosegar_fresh_commerce/DESIGN.md       # token tema
  warm_sunlit_market/DESIGN.md
config.php            # baca .env, semua setting di satu tempat
lib/db.php            # PDO MySQL / SQLite, prepared statement
lib/logic.php         # total order, mesin status, verifikasi webhook
lib/midtrans.php      # Core API charge QRIS + VA (cURL)
lib/apico.php         # klien api.co.id: rates / order / track + HMAC
schema.sql            # MySQL: orders, payments, shipments, tracking_events
schema-sqlite.sql     # sama, untuk tes lokal tanpa MySQL
scripts/expire-orders.php  # CLI: expired-kan order pending_payment yang telat bayar
uploads/proofs/       # bukti transfer (JPG/PNG, nama acak, tidak disajikan web)
tests/run.php         # tes CLI tanpa network/database: php tests/run.php
tests/smoke.py        # tes end-to-end via php -S + SQLite: bash tests/smoke.sh
ganti-nomor-wa.sh     # ganti nomor WA placeholder di semua layar
```

## Desain: jangan diubah

`views/stitch/` adalah export proyek Stitch **TokoSegar Indonesian
E-Commerce Platform** (8 Desember 2026), 33 layar. Isinya diverifikasi
byte-for-byte dengan sha256 sebelum dipindah ke folder ini (33/33 code.html
identik, 72/72 file export identik) — dan tidak ada satu karakter pun yang
diubah sesudahnya. Halaman disajikan lewat `readfile()` di
`public/index.php`, tanpa injeksi markup, CSS, atau script.

Catatan: link antar-layar di dalam HTML Stitch masih memakai nama prototipe
Stitch (mis. `href="TokoSegar - Keranjang Belanja & Status Kosong"`), bukan
URL — itu bawaan export Stitch, bukan bug di sini. Navigasi antar-layar
yang berfungsi adalah lewat route `/halaman/<slug>` di bawah. Galeri lama
`index.html` di root sudah dihapus dan diganti route dev-only `/galeri`.

## Halaman (route)

| Route | Layar |
|---|---|
| `GET /` | Beranda (Homepage Storefront) |
| `GET /halaman/beranda` | Beranda |
| `GET /halaman/katalog` | Katalog Produk |
| `GET /halaman/detail-produk` | Detail Produk |
| `GET /halaman/keranjang` | Keranjang Belanja |
| `GET /halaman/checkout` | Checkout & Pengiriman |
| `GET /halaman/pembayaran` | Pembayaran — Virtual Account |
| `GET /halaman/riwayat` | Riwayat Pesanan |
| `GET /halaman/login` | Masuk ke Akun (Login) |
| `GET /halaman/register` | Pendaftaran Akun Baru |
| `GET /halaman/profil` | Profil Pelanggan |
| `GET /halaman/pencarian-mobile-1` / `-2` | Hasil Pencarian (Mobile) v1/v2 |
| `GET /halaman/pencarian-desktop-1` / `-2` | Hasil Pencarian (Desktop) v1/v2 |
| `GET /halaman/marketplace` | Marketplace Storefront |
| `GET /halaman/admin` | Admin Dashboard Lengkap |
| `GET /halaman/admin-dashboard-1` / `-2` | Admin Dashboard v1/v2 |
| `GET /halaman/manajemen-produk` | Manajemen Produk & Inventaris |
| `GET /halaman/tambah-produk` | Tambah Produk Baru |
| `GET /halaman/edit-produk-1` / `-2` | Edit Produk v1/v2 |
| `GET /halaman/konfirmasi-hapus-1` / `-2` | Konfirmasi Hapus Produk v1/v2 |
| `GET /halaman/manajemen-kategori` | Manajemen Kategori |
| `GET /halaman/manajemen-pesanan` | Manajemen Pesanan & Detail Order |
| `GET /halaman/manajemen-pelanggan` | Manajemen Pelanggan |
| `GET /halaman/manajemen-pembayaran` | Manajemen Pembayaran |
| `GET /halaman/laporan-penjualan` | Laporan Penjualan |
| `GET /halaman/pengaturan-website` | Pengaturan Website & Toko |
| `GET /halaman/prototype-1` / `-2` | Prototype (tanpa judul) 1/2 |
| `GET /galeri` | Daftar 33 layar + thumbnail — **dev only, bukan halaman toko** |
| `GET /health` | Cek hidup (JSON `{"status":"ok"}`) |

## Endpoint API

| Endpoint | Gunanya |
|---|---|
| `POST /api/orders` | Buat order. Total dihitung di server: subtotal + ongkir − diskon. Status `pending_payment`. |
| `POST /api/orders/<id>/pay-qris` | Minta QRIS dinamis ke Midtrans. Balasan: `qr_url`, `transaction_id`, `expires_at`. |
| `POST /api/orders/<id>/pay-va` | Minta Virtual Account ke Midtrans. Body `{bank}`: bca, bri, bni, mandiri, permata, cimb. |
| `POST /api/orders/<id>/pay-manual` | Transfer manual ke rekening toko. Body `{bank}`: bca, bri, mandiri. Balasan: rekening + `transfer_amount` (gross + kode unik 3 digit). |
| `POST /api/orders/<id>/proof` | Upload bukti transfer (multipart field `proof`, JPG/PNG maks 5MB). Order menjadi `waiting_verification`. |
| `POST /api/admin/orders/<id>/verify-payment` | Body `{decision: "accept"\|"reject"}`. Accept: order `paid`; reject: kembali `pending_payment`. |
| `POST /webhook/midtrans` | HTTP Notification Midtrans. Verifikasi SHA512, cocokkan nominal, idempotent. |
| `POST /api/shipping/rates` | Cek ongkir via api.co.id (cache per rute+berat). |
| `POST /api/shipping/orders` | Buat order kirim dari `quote_id` → resi. Order menjadi `shipped`. |
| `GET /api/orders/<id>/tracking` | Timeline dari database. |
| `POST /webhook/api-co-id` | 7 event pengiriman (HMAC). |
| `POST /api/admin/orders/<id>/resi` | Resi manual (fallback). |

Alur status order: `pending_payment → paid → processed → shipped → delivered`.
Jalur verifikasi manual: `pending_payment → waiting_verification → paid`
(accept) atau `→ pending_payment` (reject, bukti boleh diupload ulang).

## Metode pembayaran

Customer hanya membayar **harga barang + ongkir**. Fee gateway dan PPN atas
fee ditanggung penjual — dipotong otomatis dari saldo Midtrans. **Dilarang
surcharge untuk pembayaran QRIS** (aturan Bank Indonesia).

| Metode | Fee (ditanggung penjual) | Cocok untuk |
|---|---|---|
| QRIS dinamis (Midtrans) | 0,7%; **0% untuk nominal ≤ Rp100.000** (BI Okt 2026) | Order kecil |
| Virtual Account (Midtrans) | Rp4.000/transaksi **+ PPN 11%** (Rp4.440) | Order besar |
| Transfer manual (BCA/BRI/Mandiri) | Rp0 | Fallback |

Transfer manual: customer transfer sebesar `gross_amount + kode unik 3
digit` (100–999), lalu upload bukti. Admin memeriksa bukti + mutasi, lalu
`verify-payment` accept/reject. Order `pending_payment` yang lebih tua dari
`PAYMENT_EXPIRY_HOURS` (bawaan 24 jam) diubah jadi `expired` oleh
`scripts/expire-orders.php` lewat cron; order `waiting_verification`
tidak ikut expired.

## Nomor WhatsApp (placeholder — ganti dulu sebelum publikasi)

Tombol WA melayang ada di 23 dari 33 layar dan masih mengarah ke nomor
contoh `wa.me/6281234567890`. Ganti dengan nomor contact person asli:

```bash
./ganti-nomor-wa.sh 628xxxxxxxxxx
```

Nomor `6281289219920` di layar Detail Pesanan adalah nomor pelanggan dummy
(Ibu Ratna Kusuma), **bukan** nomor contact person — jangan dipakai.

## Deploy ke cPanel (IDCloudHost, shared hosting)

Web root = isi folder `public/` → upload ke `public_html/`. File/folder di
root project (`config.php`, `lib/`, `schema.sql`, `scripts/`, `views/`,
`uploads/`, `tests/`) simpan **di luar** `public_html` (atau satu tingkat di
atasnya) — jangan taruh `.env` di dalam `public_html`.

1. Upload `public/*` ke `public_html/`, sisanya ke folder di atasnya
   (mis. `/home/username/zelva-shop/`), sesuaikan `require_once` bila
   strukturnya beda.
2. Buat database MySQL di cPanel, import `schema.sql` lewat phpMyAdmin.
3. Salin `.env.example` → `.env` (di root project, **di luar**
   `public_html`), isi: `DB_DSN`, `MIDTRANS_SERVER_KEY`,
   `API_CO_ID_KEY`, base URL api.co.id, kode kecamatan asal, dan rekening
   toko (`MANUAL_BANK_BCA/BRI/MANDIRI_ACCOUNT` + `_NAME`).
4. Daftarkan webhook di dashboard penyedia ke
   `https://domain-toko.id/webhook/midtrans` dan
   `https://domain-toko.id/webhook/api-co-id`.
5. Cron cPanel untuk expiry order (sekali per jam, sesuaikan path):
   `0 * * * * /usr/bin/php /home/username/zelva-shop/scripts/expire-orders.php >> /home/username/expire.log 2>&1`
6. PHP 8.2+ dan MySQL. Tanpa Composer, tanpa framework, tanpa VPS.

## Jalankan lokal

```bash
cp .env.example .env
php -S localhost:8000 -t public
curl localhost:8000/health
curl localhost:8000/ | head -c 200        # Beranda (Stitch, apa adanya)
php tests/run.php     # tes logika, tanpa network
bash tests/smoke.sh   # end-to-end via php -S + SQLite, tanpa network
```

## Keamanan

- Semua query pakai **PDO prepared statement**.
- Endpoint admin (`/api/admin/...`) **belum ada auth** — pasang auth (mis.
  token admin di header) sebelum dipakai di produksi, atau batasi lewat
  IP/`.htaccess` di cPanel.
- Webhook selalu diverifikasi dulu (SHA512 Midtrans, HMAC api.co.id).
- `MIDTRANS_SERVER_KEY` dan `API_CO_ID_KEY` hanya di `.env`, **jangan**
  di-commit. `.env` sudah ada di `.gitignore`.

## Yang belum bisa dites tanpa kunci

Panggilan live Midtrans (charge QRIS/VA sungguhan, webhook dari dashboard),
api.co.id, dan migrasi ke MySQL sungguhan. Hal-hal yang ditandai "cek ulang
di dashboard" (base URL sandbox/live, nama header/secret HMAC, parameter
rates) tidak ditebak — jadi placeholder berlabel di `.env.example`.
