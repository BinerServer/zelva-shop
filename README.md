# Zelva Shop — Desain Toko Online (Export Stitch)

Export code proyek **TokoSegar** dari Google Stitch, diunduh **8 Desember 2026**.
Proyek Stitch-nya tidak diubah — ini salinan hasil export apa adanya, ditambah
galeri `index.html` di bawah ini supaya semua layar bisa dibuka dari satu tempat.

## Isi repo

| Isi | Jumlah |
|---|---|
| Layar HTML (`*/code.html` + `screen.png`) | 33 layar |
| Folder aset gambar produk | 8 folder |
| Token tema (`DESIGN.md`) | 2 file (`tokosegar_fresh_commerce`, `warm_sunlit_market`) |
| Galeri semua layar | `index.html` (buka file ini dulu) |

### Alur Pembeli — 7 layar utama
Beranda → Katalog Produk → Detail Produk → Keranjang Belanja → Checkout &
Pengiriman → Pembayaran (Virtual Account) → Riwayat Pesanan.

### Admin — 15 layar
Dashboard (Lengkap + v1/v2), Manajemen Produk, Tambah Produk, Edit Produk (v1/v2),
Manajemen Kategori, Detail Pesanan, Manajemen Pelanggan, Manajemen Pembayaran,
Laporan Penjualan, Pengaturan Website, Konfirmasi Hapus Produk (v1/v2).

### Lainnya
Hasil Pencarian (mobile + desktop, masing-masing v1/v2), Marketplace Storefront
(duplikat Beranda), Login, Registrasi, Profil Pelanggan, Riwayat Pesanan v2,
dan 2 prototype tanpa judul.

## Cara melihat

Buka `index.html` di browser — semua layar ada di sana lengkap dengan thumbnail.
Atau buka langsung satu layar, misal `tokosegar_homepage_storefront/code.html`.

Catatan: ini **desain statis** dari Stitch. Tombol keranjang/checkout/bayar tidak
benar-benar memproses apa-apa. Logika toko yang sebenarnya ada di starter
backend PHP native (`zelva-shop-backend-php`, repo terpisah) — QRIS + VA Midtrans,
transfer manual, dan ongkir api.co.id.

## ⚠️ Sebelum dipakai / di-push ke publik

**1. Ganti nomor WhatsApp placeholder.**
Tombol WA melayang di **23 layar** masih mengarah ke `wa.me/6281234567890`
(nomor contoh dari perintah Stitch). Ganti dengan nomor contact person asli:

```bash
./ganti-nomor-wa.sh 628xxxxxxxxxx
```

Script itu mengganti nomor di semua `code.html` sekaligus. 10 layar belum punya
tombol WA (kebanyakan duplikat/varian lama + 2 prototype) — kalau mau, tambahkan
lewat Stitch lalu export ulang, atau salin tombolnya dari layar lain.

Jangan pakai nomor `6281289219920` — itu nomor pelanggan dummy ("Ibu Ratna Kusuma")
di layar Detail Pesanan admin, bukan nomor contact person.

**2. Cek duplikat.** Ada layar kembar yang perlu diputuskan mana yang dipakai:
`Marketplace Storefront` vs `Homepage Storefront`, dan `Admin Dashboard` (v1/v2)
vs `Admin Dashboard Lengkap`.

## Asal

- Stitch: https://stitch.google.com/projects/14558011331411363361
- Tema: Zelva Sunny — kuning emas `#FFB81C`, oranye `#FF8F00`, coklat tua `#7A3E00`, krem `#FFF8E1`
- Brand: Zelva Shop
