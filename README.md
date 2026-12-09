# Zelva Shop — Toko Online (PHP Native + Desain Stitch)

Satu folder, dua bagian: **desain toko dari Google Stitch** (tidak diubah
sama sekali) + **backend PHP native** (checkout, QRIS/VA Midtrans, transfer
manual, ongkir + resi + tracking api.co.id).

## Struktur

```
public/index.php      # front controller: halaman toko + semua endpoint API
public/.htaccess      # Apache: arahkan semua request ke index.php, blokir .env
public/assets/thumbs/ # thumbnail 22 layar (dari screen.png export Stitch)
views/pages/          # 22 layar toko sebagai halaman PHP (lihat "Desain" di bawah)
  beranda.php, detail-produk.php, keranjang.php, ...
views/components/      # komponen bersama: sidebar.php (satu sidebar untuk semua layar)
views/stitch/         # arsip export Google Stitch (TokoSegar) — gambar produk
  <8 folder gambar produk>/screen.png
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

## Desain: jangan diubah (kecuali navigasi)

`views/pages/*.php` adalah layar export proyek Stitch **TokoSegar
Indonesian E-Commerce Platform** (8 Desember 2026), diubah dari `code.html`
menjadi halaman PHP. Yang berubah **hanya atribut `href`** (navigasi, lihat
bagian di bawah) — HTML, CSS, teks, dan gambar tidak diubah. Bukti: output
tiap halaman yang disajikan server, dibandingkan dengan `code.html` aslinya
dengan mengabaikan atribut `href`, identik 33/33 (0 perbedaan) saat pertama
diubah ke PHP. Setelah itu 10 varian/duplikat dihapus sehingga tersisa
**22 layar kanonis** (lihat "Layar yang dihapus" di bawah). Tiap halaman
menyimpan head + konfigurasi Tailwind-nya sendiri seperti hasil export;
tidak ada layout bersama yang diekstrak — kecuali sidebar, yang sejak 9 Des 2026
menjadi satu komponen bersama di `views/components/sidebar.php` (lihat di bawah). File `code.html` yang lama sudah
dihapus (tidak ada duplikat); thumbnail pindah ke
`public/assets/thumbs/<folder-asli>.png` (23 file), dan sisa export (gambar
produk + `DESIGN.md`) masih di `views/stitch/` sebagai arsip.

## Navigasi: semua layar terhubung

Semua link prototipe Stitch di dalam layar sudah diganti ke route asli:

- `href="{{DATA:SCREEN:SCREEN_n}}"` (288 link) → `/halaman/<slug>`,
  dipecahkan dari teks link + atribut `data-path` Stitch sendiri. Contoh:
  SCREEN_2 → Pengaturan, 4 → Laporan, 6 → Pembayaran (admin),
  8 → Pelanggan, 10 → Pesanan, 12 → Kategori, 21 → Tambah Produk,
  23 → Manajemen Produk, 25 → Dashboard Admin, 36 → Pembayaran (VA),
  38 → Checkout, 40 → Keranjang, 50 → Detail Produk, 52 → Katalog,
  54 → Beranda.
- `href="TokoSegar - ..."` (6 link) → route yang sama (Keranjang, Login,
  Hasil Pencarian Desktop).
- `href="#"` (225 link) → 172 diganti berdasarkan `data-path` dan teks
  link yang tidak ambigu (navigasi kategori → Katalog, sidebar admin →
  layar adminnya, "Daftar Sekarang" → Register, "Masuk di sini" → Login,
  logo → Beranda, ikon keranjang → Keranjang, dsb.); 53 sengaja dibiarkan
  (lihat di bawah).

Total yang diganti saat pertama dihubungkan: **465 link**. Setelah
perapian (hapus varian, lihat di bawah), ditambah 28 link: tombol "Cari" di
Beranda + 6 chip pencarian di Hasil Pencarian Desktop diarahkan ke layar
kanonis, dan 28 link edit/hapus di Manajemen Produk (12 edit + 16 hapus)
yang tadinya dibiarkan karena ada 2 varian, kini mengarah ke layar
Edit Produk / Konfirmasi Hapus yang sudah tinggal satu. Alur pembeli sudah bisa diklik penuh:
Beranda → Katalog → Detail Produk → Keranjang → Checkout → Pembayaran →
Riwayat Pesanan. Sidebar admin juga terhubung penuh (Dashboard, Produk,
Kategori, Pesanan, Pelanggan, Pembayaran, Laporan, Pengaturan, Tambah
Produk).

Dua pengecualian kecil di CSS: tema Stitch memakai selektor
`a[href*="SCREEN_21"]` (tombol "+ Tambah Produk Baru" di Admin) dan
`a[href*="SCREEN_36"]` (tombol "Buat Pesanan & Bayar" di Checkout) untuk
pewarnaan kuning. Selektor itu ikut diubah ke href barunya supaya warnanya
tetap sama — ini perubahan href juga, bukan perubahan desain.

### Yang sengaja dibiarkan (26 link)

- **1 link prototipe:** "WhatsApp Care" di layar Pembayaran
  (`SCREEN_34`) — 2 link lain di layar yang sama ("Cek Status Pembayaran",
  "Lihat Riwayat Pesanan Saya") mengarah ke Riwayat Pesanan, tapi "WhatsApp
  Care" bukan layar Riwayat; tidak ada layar customer care, jadi
  placeholder-nya dibiarkan apa adanya. Catatan: SCREEN_34 sendiri
  dipetakan ke Riwayat Pesanan berdasarkan 2 dari 3 teks linknya.
- **11 link "Mitra TokoSegar / Mitra Zelva Shop"** — tidak ada layar mitra.
- **3 link "Kebijakan Privasi" + 3 link "Syarat & Ketentuan"** — belum ada
  layar kebijakan/ketentuan.
- **2 link "Bantuan & Layanan"** — tidak ada layar bantuan.
- **1 link "Lupa kata sandi?"** — tidak ada layar reset kata sandi.
- **5 link lain:** "Restock Pemasok Sekarang" (tidak ada layar pemasok),
  "Riwayat Perubahan", "Wishlist", "Voucher Saya", "Ulasan & Rating"
  (tidak ada layar untuk itu).

Tidak disentuh: tombol WA melayang (`wa.me/6281234567890`, masih placeholder
— lihat bagian Nomor WhatsApp), link `tel:`, URL font/CDN/gambar, dan
anchor dalam halaman (`#tab-ulasan`, `#profil-saya`, dsb.).

## Layar yang dihapus (varian/duplikat — 8 Des 2026 malam)

Dari 33 layar export, 10 dihapus supaya hanya layar yang dipakai yang
tersisa (23 layar). Yang disimpan selalu varian **Zelva Sunny**
(kuning `#FFB81C` / oranye) dan yang paling lengkap; varian `_1` adalah
tema hijau lama (emerald) sebelum recolor.

| Dihapus | Alasan |
|---|---|
| Marketplace Storefront | Duplikat Beranda (hero berbeda, flash sale di depan); Beranda yang dipakai sebagai `/` |
| Admin Dashboard v1 | Bukan dashboard — isinya Daftar Produk & Inventaris + modal hapus |
| Admin Dashboard v2 | Varian dashboard yang lebih pendek (tanpa "Produk Terlaris", ada "Komposisi Kategori"); Admin Dashboard Lengkap lebih lengkap |
| Edit Produk v1 | Sama isinya dengan v2, hanya tema hijau lama; v2 (Zelva) yang disimpan |
| Konfirmasi Hapus Produk v1 | Teks sama dengan v2, tema hijau lama; v2 juga punya tombol WA |
| Hasil Pencarian (Mobile) v1 | Varian lama, tema hijau; v2 (Zelva) yang disimpan |
| Hasil Pencarian (Desktop) v1 | Produk sama dengan v2, tema hijau lama; v2 (Zelva) yang disimpan |
| Riwayat Pesanan v2 | Bukan riwayat sama sekali — 536/541 kata sama dengan Beranda (salinan storefront yang salah label) |
| Prototype 1 & 2 (tanpa judul) | Bukan layar — salinan Admin Dashboard Lengkap, tanpa judul |

Link ke layar yang dihapus sudah diarahkan ulang ke layar kanonisnya
(`marketplace` → Beranda, `admin-dashboard-1/2` → Admin, `edit-produk-1/2`
→ Edit Produk, `konfirmasi-hapus-1/2` → Konfirmasi Hapus,
`pencarian-*-1/2` → `pencarian-*`, `riwayat-2` → Riwayat,
`prototype-1/2` → Admin). Route layar yang dihapus kini 404.

## Halaman (route)

| Route | Layar |
|---|---|
| `GET /` | Beranda (Homepage Storefront) |
| `GET /halaman/beranda` | Beranda |
| `GET /halaman/detail-produk` | Detail Produk |
| `GET /halaman/keranjang` | Keranjang Belanja |
| `GET /halaman/checkout` | Checkout & Pengiriman |
| `GET /halaman/pembayaran` | Pembayaran — Virtual Account |
| `GET /halaman/riwayat` | Riwayat Pesanan |
| `GET /halaman/login` | Masuk ke Akun (Login) |
| `GET /halaman/register` | Pendaftaran Akun Baru |
| `GET /halaman/profil` | Profil Pelanggan |
| `GET /halaman/pencarian-mobile` | Hasil Pencarian (Mobile) |
| `GET /halaman/pencarian-desktop` | Hasil Pencarian (Desktop) |
| `GET /halaman/admin` | Admin Dashboard Lengkap |
| `GET /halaman/manajemen-produk` | Manajemen Produk & Inventaris |
| `GET /halaman/tambah-produk` | Tambah Produk Baru |
| `GET /halaman/edit-produk` | Edit Produk |
| `GET /halaman/konfirmasi-hapus` | Konfirmasi Hapus Produk |
| `GET /halaman/manajemen-kategori` | Manajemen Kategori |
| `GET /halaman/manajemen-pesanan` | Manajemen Pesanan & Detail Order |
| `GET /halaman/manajemen-pelanggan` | Manajemen Pelanggan |
| `GET /halaman/manajemen-pembayaran` | Manajemen Pembayaran |
| `GET /halaman/laporan-penjualan` | Laporan Penjualan |
| `GET /halaman/pengaturan-website` | Pengaturan Website & Toko |
| `GET /galeri` | Daftar 22 layar + thumbnail — **dev only, bukan halaman toko** |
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

Tombol WA melayang ada di 22 dari 22 layar (semua layar) dan masih mengarah ke nomor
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

## Lihat desain di GitHub Pages (statis, tanpa PHP)

Folder `docs/` adalah salinan statis dari 22 layar untuk GitHub Pages
(PHP tidak jalan di Pages). Dibangun dari `views/pages/*.php` dengan
header PHP dibuang dan link `/halaman/<slug>` diubah jadi `<slug>.html`;
HTML, CSS, teks, dan gambar tidak diubah. `docs/index.html` = Beranda,
`docs/galeri.html` = daftar semua layar. Repo harus publik agar Pages
jalan (akun gratis). Aplikasi PHP-nya (`public/`, `lib/`, `config.php`)
tetap utuh dan tidak terpengaruh.

## Polish UI 8 Des 2026 (desain tidak berubah)

- Logo brand di header (12 layar) gambar remote-nya mati (HTTP 403),
  diganti tanda matahari SVG inline warna Zelva di tempat & ukuran yang
  sama (`h-8`). 4 foto produk di Pencarian (mobile) juga mati (403),
  diganti foto produk lokal di `public/assets/products/` (dan
  `docs/assets/products/` untuk Pages).
- Form cari di Beranda tadinya mengarah ke nama prototype Stitch,
  sekarang ke `/halaman/pencarian-desktop`.
- Sidebar admin (11 layar) tadinya fixed 256px di semua lebar layar
  sehingga konten ketutup di HP; sekarang sidebar sembunyi di bawah
  `lg`, konten full-width (`lg:pl-64`, header `lg:left-64`). Tampilan
  desktop tidak berubah.
- `docs/` selalu dibuat ulang dari `views/pages/*.php` (header PHP
  dibuang, `/halaman/<slug>` → `<slug>.html` di semua tempat termasuk
  `action` form dan string JS, `href="<slug>"` → `<slug>.html`,
  `href="/"` → `index.html`, `/assets/` → `assets/`).

## Admin: hamburger HP + navbar Laporan disamakan (8 Des 2026 malam)

- Tombol hamburger (`menu`, Material Symbols) di kiri atas header semua
  11 layar admin, warna emas `#FFB81C` + coklat `#7A3E00`, hanya muncul
  di bawah `lg` (`lg:hidden`). Ketuk: sidebar terbuka + backdrop gelap;
  ketuk backdrop / tombol lagi / link di sidebar: sidebar tertutup.
  Di desktop (`lg+`) sidebar tetap selalu terlihat, tidak berubah.
- Navbar Laporan Penjualan tadinya beda sendiri: sidebar krem muda
  (`bg-surface-container-lowest`) + logo teks "TokoSegar" + ikon `eco`,
  header tanpa breadcrumb (kotak cari besar di kiri), footer sidebar
  mengulang logo. Sekarang sama persis dengan navbar admin kanonis
  (Dashboard Lengkap): sidebar coklat tua + logo matahari SVG +
  "Zelva Shop", menu sama + "Laporan" aktif (emas `#FFB81C`), header
  breadcrumb "Zelva Shop Admin / Laporan Penjualan", footer
  "Hub Segar Jakarta". Isi utama Laporan (grafik, statistik, tabel)
  tidak diubah. Sidebar Manajemen Produk juga disamakan ke kanonis
  yang sama (logonya masih tertulis "TokoSegar", sekarang "Zelva Shop").
- Sidebar + header 8 layar admin lainnya juga disamakan ke kanonis yang
  sama (8 Des 2026 malam): Tambah Produk, Edit Produk, Konfirmasi Hapus,
  Manajemen Kategori, Manajemen Pesanan, Manajemen Pelanggan, Manajemen
  Pembayaran, Pengaturan Website. Menu aktif pindah ke entri halaman itu
  (emas `#FFB81C` + `aria-current="page"`): Produk aktif di Tambah/Edit/
  Konfirmasi Hapus, Kategori/Pesanan/Pelanggan/Pembayaran/Pengaturan aktif
  di layarnya masing-masing. Baris kedua breadcrumb jadi nama halaman itu
  ("Zelva Shop Admin / Manajemen Pelanggan", dst.). Header lama yang tanpa
  breadcrumb (Pelanggan, Pembayaran, Pengaturan) dan yang masih bertuliskan
  "TokoSegar" (Edit Produk, Konfirmasi Hapus) ikut terganti utuh; tidak ada
  tombol aksi khusus halaman di header lama yang perlu dipertahankan. Isi
  utama (`<main>`) kedelapan halaman tidak diubah (dicek hash,
  byte-identik), dan `docs/` dibuat ulang dari `views/pages/*.php` dengan
  transformasi yang sama — regenerasi penuh membuktikan hanya 8 file itu
  yang berubah. Sekarang ke-11 layar admin memakai navbar kanonis yang sama,
  dan baris kedua breadcrumb di Dashboard, Laporan, dan Manajemen Produk juga
  disamakan ke nama halamannya ("Dashboard", "Laporan Penjualan",
  "Manajemen Produk") supaya polanya sama di semua halaman.

## Sidebar bersama + Katalog digabung ke Beranda (9 Des 2026)

- Pill "Dikirim ke: Jakarta Selatan" di header dihapus dari semua layar
  (termasuk bar lokasi pengiriman di Pencarian mobile). Header lain
  (hamburger, logo, Cari, keranjang, lonceng) tidak berubah.
- Sidebar tidak lagi diduplikasi per halaman: satu komponen bersama di
  `views/components/sidebar.php` (aside + backdrop + script toggle), dipakai
  semua 22 layar lewat `include`. Menu aktif diatur lewat `$zv_active`,
  varian lewat `$zv_variant` (`buyer`: Beranda, Katalog, Keranjang,
  Checkout, Riwayat Pesanan, Profil, Login/Daftar + 6 kategori + Admin;
  `admin`: Dashboard, Produk, Kategori, Pesanan, Pelanggan, Pembayaran,
  Laporan, Pengaturan). Sidebar hasil render komponen byte-identik dengan
  sidebar lama tiap halaman (dicek, hanya href Katalog yang berubah).
  `docs/` berisi hasil render komponen yang sama (PHP include tidak jalan
  di Pages, jadi sidebar di-inline saat `docs/` dibuat ulang).
- Layar Katalog dihapus: `views/pages/katalog.php`, `docs/katalog.html`,
  dan thumbnail-nya dihapus; route `/halaman/katalog` kini 404. Semua
  produk Katalog (16 kartu: 12 kartu grid + 4 baris rekomendasi) pindah ke
  Beranda sebagai seksi "Semua Produk" (`#produk`). Semua link yang dulu
  ke Katalog (menu sidebar, chip kategori, CTA "Belanja Sekarang" /
  "Lihat Katalog Lengkap", breadcrumb) kini mengarah ke `/#produk`
  (di `docs/`: `index.html#produk`). Angka "458 produk" di Katalog hanya
  klaim teks — kartu produk yang benar-benar dirender hanya 16, dan
  ke-16-nya sudah ada di Beranda.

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
