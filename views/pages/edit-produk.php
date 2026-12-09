<?php
// Zelva Shop — Edit Produk (/halaman/edit-produk)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Rubik:wght@500;600;700&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}}
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error":"#ba1a1a","on-tertiary-fixed":"#2e1500","surface-container":"#ffeadd","on-tertiary-container":"#7c4300","primary-fixed-dim":"#ffba2c","surface-dim":"#ffd1b1","inverse-on-surface":"#ffede3","on-secondary":"#ffffff","on-surface-variant":"#514533","primary-fixed":"#ffdeaa","surface-container-low":"#fff1e9","on-primary":"#ffffff","surface-bright":"#fff8f5","secondary-fixed":"#ffdcc3","on-error-container":"#93000a","secondary-fixed-dim":"#ffb77d","tertiary-container":"#ffb575","on-primary-fixed":"#271900","on-background":"#2f1400","tertiary-fixed":"#ffdcc2","surface-container-highest":"#ffdcc4","on-primary-fixed-variant":"#5f4100","inverse-primary":"#ffba2c","on-primary-container":"#6c4b00","surface-container-lowest":"#ffffff","secondary-container":"#fd901e","inverse-surface":"#4e2600","on-surface":"#2f1400","tertiary":"#8f4e00","primary":"#7d5700","on-tertiary":"#ffffff","outline":"#837560","background":"#fff8f5","primary-container":"#ffb81c","secondary":"#904d00","on-tertiary-fixed-variant":"#6d3a00","on-secondary-fixed-variant":"#6e3900","tertiary-fixed-dim":"#ffb77a","surface-container-high":"#ffe3d1","error-container":"#ffdad6","surface-tint":"#7d5700","on-error":"#ffffff","surface-variant":"#ffdcc4","on-secondary-fixed":"#2f1500","surface":"#fff8f5","on-secondary-container":"#633300","outline-variant":"#d5c4ac"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"space-lg":"1.5rem","space-xl":"2rem","margin":"1rem","space-xs":"0.25rem","gutter":"1rem","gutter-desktop":"1.5rem","space-md":"1rem","space-sm":"0.5rem","margin-desktop":"2.5rem"},fontFamily:{"body-lg":["Plus Jakarta Sans"],"headline-sm":["Rubik","Plus Jakarta Sans"],"headline-xl-mobile":["Rubik","Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Rubik","Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-md":["Rubik","Plus Jakarta Sans"],"price-lg":["Rubik","Plus Jakarta Sans"],"headline-lg":["Rubik","Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"price-md":["Rubik","Plus Jakarta Sans"],"headline-xl":["Rubik","Plus Jakarta Sans"]},fontSize:{"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"label-md":["14px",{lineHeight:"20px",fontWeight:"600"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"600"}],"label-sm":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"700"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"price-lg":["24px",{lineHeight:"28px",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"600"}],"body-sm":["14px",{lineHeight:"20px",fontWeight:"400"}],"body-md":["16px",{lineHeight:"24px",fontWeight:"400"}],"price-md":["18px",{lineHeight:"24px",fontWeight:"700"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}]}}}};</script><style id="zv-mobile-fix">
/* Mobile tidy-up (<=640px): header, headlines, floating buttons. Design unchanged. */
@media (max-width:640px){
  header button[aria-label="Notifikasi"],header button[aria-label="Favorit"],header button[aria-label="Pemberitahuan Pesanan"]{display:none!important;}
  header div:has(>img[alt="Profile"]),header a:has(>img[alt="Profile"]){display:none!important;}
  header .zv-header-row{gap:.5rem!important;}
  header #zv-menu-btn{padding:.375rem!important;}
  header .zv-header-row svg.h-8{height:1.5rem!important;width:1.5rem!important;}
  header .zv-header-row span.font-headline-sm{font-size:.9375rem!important;}
  header .zv-header-row input[type="text"]{display:none!important;}
  h1.text-headline-xl{font-size:clamp(22px,6.8vw,28px)!important;line-height:1.2!important;}
  h1.text-headline-lg{font-size:clamp(22px,6.5vw,26px)!important;line-height:1.25!important;}
  h1.text-headline-md{font-size:22px!important;line-height:1.3!important;}
  h2.text-headline-lg,h2.font-headline-lg{font-size:22px!important;line-height:1.3!important;}
  .zv-cart-actions{flex-wrap:wrap!important;}
  .zv-cart-actions>div:last-child{margin-left:auto!important;}
  body{padding-bottom:5.5rem!important;}
}
@media (max-width:1023px){body.zv-has-cart-pill{padding-bottom:10rem!important;}}
</style>
</head><body class="bg-[#FFF8F5] font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-produk" href="/halaman/manajemen-produk" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Edit Produk</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-[#FFF8F5]"><div class="flex flex-col w-full">
<!-- Content Canvas Area -->
<div class="w-full max-w-[1360px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg pb-32">
<!-- Top Breadcrumb & Metadata Action Header -->
<section class="flex flex-col gap-space-md">
<!-- Navigational Hierarchy Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-body-sm font-body-sm text-[#837560]">
<a class="hover:text-[#7D5700] transition-colors" href="/halaman/admin">Zelva Shop Admin</a>
<span class="material-symbols-outlined text-body-sm leading-none">chevron_right</span>
<a class="hover:text-[#7D5700] transition-colors" href="/halaman/manajemen-produk">Produk &amp; Inventaris</a>
<span class="material-symbols-outlined text-body-sm leading-none">chevron_right</span>
<span class="text-on-surface font-semibold">Edit Produk</span>
</nav>
<!-- Main Header Bar -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<a class="p-space-xs rounded-xl bg-[#FFEADD] hover:bg-[#FFE3D1] text-on-surface transition-all flex items-center justify-center shrink-0 mt-0.5 border border-[#D5C4AC]/40" href="/halaman/manajemen-produk">
<span class="material-symbols-outlined text-[#7A3E00]">arrow_back</span>
</a>
<div class="flex flex-col gap-1">
<div class="flex flex-wrap items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">Edit Produk: Headphone Wireless ANC</h1>
<span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-[#FFF3D6] border border-[#FFDEAA] text-[#B45309] text-label-sm font-label-sm font-semibold">
<span class="w-2 h-2 rounded-full bg-[#E67E00] animate-pulse"></span>
                Aktif di Katalog
              </span>
</div>
<p class="font-body-md text-body-md text-[#904D00]">
              Kelola detail spesifikasi, varian warna/tipe, media foto, harga promo, dan stok inventaris gudang.
            </p>
</div>
</div>
<!-- Header Quick Action Bar -->
<div class="flex items-center flex-wrap gap-space-sm self-start lg:self-center">
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] hover:bg-[#FFF1E9] text-[#7D5700] font-label-lg text-label-lg transition-colors shadow-sm" href="/halaman/detail-produk" target="_blank">
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
<span>Lihat di Toko</span>
</a>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] hover:bg-[#FFF1E9] text-on-surface font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px] text-[#837560]">history</span>
<span>Riwayat Versi (4)</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] hover:bg-[#FFF1E9] text-on-surface font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px] text-[#837560]">content_copy</span>
<span>Duplikat Produk</span>
</button>
</div>
</div>
<!-- Sync Status & Audit Meta Banner -->
<div class="flex items-center justify-between px-space-md py-space-sm rounded-xl bg-[#FFF1E9] border border-[#FFEADD] text-body-sm font-body-sm text-[#904D00]">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-[#837560]">schedule</span>
<span>Terakhir diubah: <strong class="text-on-surface">12 Nov 2026, 14.32 WIB</strong> oleh <span class="text-[#7D5700] font-semibold">Admin Utama</span> (Super Admin)</span>
</div>
<div class="hidden md:flex items-center gap-space-sm text-label-sm font-label-sm text-[#837560]">
<span>ID Produk: #TS-ELC-89240</span>
<span>•</span>
<span>Barcode EAN-13: 899120489128</span>
</div>
</div>
</section>
<!-- Two-Column Form Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- ================= LEFT / PRIMARY COLUMN (8 COLS) ================= -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Active Modification Notice -->
<div class="flex items-start gap-space-md p-space-md rounded-xl bg-[#FFF1E9] border border-[#FFDEAA]">
<div class="p-1.5 rounded-lg bg-[#FFB81C] text-[#7A3E00] shrink-0 shadow-sm">
<span class="material-symbols-outlined text-body-lg">edit_note</span>
</div>
<div class="flex flex-col gap-0.5">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-[#7D5700] font-bold">Mode Edit Aktif</span>
<span class="px-space-xs py-0.5 rounded text-label-sm font-label-sm bg-[#FFF3D6] text-[#92400E] border border-[#FFDEAA] font-bold">2 Bidang Diubah</span>
</div>
<p class="font-body-sm text-body-sm text-[#514533]">
              Elemen dengan penanda label <span class="font-semibold text-[#7D5700]">Diubah</span> menyimpan perubahan lokal yang belum difinalisasi ke basis data utama Zelva Shop.
            </p>
</div>
</div>
<!-- Section 1: Informasi Dasar Produk -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-[#FFB81C]"></span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Informasi Dasar Produk</h2>
</div>
<span class="font-label-sm text-label-sm text-[#904D00] bg-[#FFF1E9] border border-[#FFEADD] px-space-sm py-1 rounded-full font-medium">Katalog Utama</span>
</div>
<div class="flex flex-col gap-space-md">
<!-- Product Title Field with Modification indicator -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="product-name">Nama Produk Resmi</label>
<span class="text-error font-bold">*</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#FFB81C] text-[#7A3E00]">Diubah</span>
</div>
<span class="font-label-sm text-label-sm text-[#837560]">32 / 100 Karakter</span>
</div>
<input class="w-full px-space-md py-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:bg-[#FFFFFF] focus:border-[#FFB81C] focus:outline-none transition-colors" id="product-name" type="text" value="Headphone Wireless ANC Pro Sound">
<p class="font-body-sm text-body-sm text-[#837560]">Gunakan nama yang jelas mencakup merek, tipe perangkat, dan fitur unggulan utama.</p>
</div>
<!-- Categories and Etalase Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="category-select">Kategori Utama</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:bg-[#FFFFFF] focus:border-[#FFB81C]" id="category-select">
<option selected="">Elektronik &amp; Audio</option>
<option>Komputer &amp; Laptop</option>
<option>Aksesoris Handphone</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-[#837560] pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="subcategory-select">Sub-Kategori</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:bg-[#FFFFFF] focus:border-[#FFB81C]" id="subcategory-select">
<option selected="">Headphone &amp; Earphone</option>
<option>Speaker Portable</option>
<option>Microphone &amp; Audio Interface</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-[#837560] pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="showcase-select">Etalase Toko</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:bg-[#FFFFFF] focus:border-[#FFB81C]" id="showcase-select">
<option selected="">Gadget &amp; Audio Pilihan</option>
<option>Spesial Diskon Musiman</option>
<option>Barang Masuk Terbaru</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-[#837560] pointer-events-none">expand_more</span>
</div>
</div>
</div>
<!-- Rich-Text Editor Simulation for Description -->
<div class="flex flex-col gap-space-xs mt-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface font-semibold">Deskripsi Lengkap Produk</label>
<span class="font-label-sm text-label-sm text-[#837560]">Dukungan format Markdown / Rich-Text</span>
</div>
<!-- Editor Container -->
<div class="rounded-xl overflow-hidden bg-[#FFFFFF] border border-[#FFEADD]">
<!-- Toolbar -->
<div class="flex flex-wrap items-center gap-1 p-2 bg-[#FFF1E9] border-b border-[#FFEADD]">
<button class="p-1.5 rounded hover:bg-[#FFEADD] text-on-surface font-bold text-body-sm leading-none" title="Bold" type="button">B</button>
<button class="p-1.5 rounded hover:bg-[#FFEADD] text-on-surface italic text-body-sm leading-none" title="Italic" type="button">I</button>
<button class="p-1.5 rounded hover:bg-[#FFEADD] text-on-surface underline text-body-sm leading-none" title="Underline" type="button">U</button>
<div class="w-px h-4 bg-[#D5C4AC] mx-1"></div>
<button class="p-1 rounded hover:bg-[#FFEADD] text-on-surface leading-none" title="Bullet List" type="button">
<span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
</button>
<button class="p-1 rounded hover:bg-[#FFEADD] text-on-surface leading-none" title="Numbered List" type="button">
<span class="material-symbols-outlined text-[18px]">format_list_numbered</span>
</button>
<div class="w-px h-4 bg-[#D5C4AC] mx-1"></div>
<button class="p-1 rounded hover:bg-[#FFEADD] text-on-surface leading-none" title="Insert Link" type="button">
<span class="material-symbols-outlined text-[18px]">link</span>
</button>
<button class="p-1 rounded hover:bg-[#FFEADD] text-on-surface leading-none" title="Add Quote" type="button">
<span class="material-symbols-outlined text-[18px]">format_quote</span>
</button>
<div class="ml-auto flex items-center gap-space-xs pr-1">
<span class="material-symbols-outlined text-[16px] text-[#E67E00]">auto_awesome</span>
<button class="font-label-sm text-label-sm text-[#7D5700] font-semibold hover:underline" type="button">Sempurnakan Copy AI</button>
</div>
</div>
<!-- Textarea Body -->
<textarea class="w-full p-space-md bg-[#FFFFFF] font-body-md text-body-md text-on-surface leading-relaxed focus:outline-none resize-y" rows="6">Nikmati pengalaman audio imersif tanpa gangguan dengan Active Noise Cancelling (ANC) hingga -38dB. Ditenagai 40mm Titanium Dynamic Driver untuk bass bertenaga dan vokal jernih kristal.

• Baterai tahan hingga 45 jam pemutaran non-stop (Fast Charging via USB-C)
• Bantalan earpad busa memori berpori yang empuk dan nyaman seharian
• Bluetooth 5.3 ultra-low latency &amp; Multi-point connection
• Garansi resmi Zelva Shop Elektronik 12 bulan ganti baru.</textarea>
</div>
</div>
</div>
</section>
<!-- Section 2: Harga & Skema Penjualan -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-[#FFB81C]"></span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Harga &amp; Skema Penjualan</h2>
</div>
<span class="font-label-sm text-label-sm text-[#7D5700] bg-[#FFF3D6] border border-[#FFDEAA] px-space-sm py-1 rounded-full font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-[#E67E00]">verified</span>
              Program Bebas Ongkir Aktif
            </span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Harga Jual (Modified) -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="sale-price">Harga Jual Promo</label>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#FFB81C] text-[#7A3E00]">Diubah</span>
</div>
<div class="relative">
<span class="absolute left-3 top-2.5 font-label-md text-label-md text-[#904D00]">Rp</span>
<input class="w-full pl-9 pr-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] font-headline-sm text-headline-sm text-[#7D5700] font-bold focus:outline-none focus:border-[#FFB81C]" id="sale-price" type="text" value="899.000">
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm text-[#837560] mt-0.5">
<span>Sebelumnya:</span>
<span class="line-through">Rp 949.000</span>
</div>
</div>
<!-- Harga Normal / Coret -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="base-price">Harga Coret (Normal)</label>
<div class="relative">
<span class="absolute left-3 top-2.5 font-label-md text-label-md text-[#904D00]">Rp</span>
<input class="w-full pl-9 pr-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] font-headline-sm text-headline-sm text-on-surface focus:outline-none focus:border-[#FFB81C]" id="base-price" type="text" value="1.299.000">
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm text-[#837560] mt-0.5">
<span>Potongan Efektif:</span>
<span class="text-[#E67E00] font-bold">Diskon 31%</span>
</div>
</div>
<!-- Minimal Pemesanan -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="min-order">Minimal Pemesanan</label>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFEADD] font-headline-sm text-headline-sm text-on-surface focus:outline-none focus:border-[#FFB81C]" id="min-order" min="1" type="number" value="1">
<span class="absolute right-3 top-3 font-body-sm text-body-sm text-[#904D00]">Unit</span>
</div>
<span class="text-body-sm font-body-sm text-[#837560] mt-0.5">Berlaku untuk semua tipe akun</span>
</div>
</div>
<!-- Merchant Profitability Calculator Snippet -->
<div class="flex flex-col md:flex-row md:items-center justify-between p-space-md rounded-xl bg-[#FFF1E9] border border-[#FFEADD] gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="p-2 rounded-lg bg-[#FFEADD] text-[#7D5700]">
<span class="material-symbols-outlined">account_balance_wallet</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Estimasi Pendapatan Bersih Mitra</span>
<span class="font-body-sm text-body-sm text-[#904D00]">Diproses ke Saldo Toko otomatis setelah barang diterima pelanggan</span>
</div>
</div>
<div class="flex flex-col md:items-end">
<span class="font-headline-sm text-headline-sm text-[#7D5700] font-bold">Rp 836.070 <span class="font-body-sm text-body-sm font-normal text-[#904D00]">/ unit</span></span>
<span class="font-body-sm text-body-sm text-[#837560]">Komisi Platform 7% (Rp 62.930)</span>
</div>
</div>
</section>
<!-- Section 3: Manajemen Stok & Logistik -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-[#FFB81C]"></span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Manajemen Stok &amp; Logistik</h2>
</div>
<span class="font-label-sm text-label-sm text-[#904D00] bg-[#FFF1E9] px-space-sm py-1 rounded-full border border-[#FFEADD]">Gudang Utama: Hub Jakarta Barat</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="parent-sku">SKU Induk</label>
<input class="w-full px-space-md py-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:border-[#FFB81C]" id="parent-sku" type="text" value="SKU-HPH-ANC-01">
<span class="font-body-sm text-body-sm text-[#837560]">Pengenal unik inventaris ERP</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="stock-count">Total Stok Fisik</label>
<span class="px-space-xs py-0.5 rounded text-[11px] font-semibold bg-[#FFF3D6] text-[#B45309] border border-[#FFDEAA]">Stok Aman</span>
</div>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:border-[#FFB81C]" id="stock-count" type="number" value="84">
<span class="absolute right-3 top-2.5 font-body-sm text-body-sm text-[#904D00]">Unit</span>
</div>
<span class="font-body-sm text-body-sm text-[#837560]">Tersedia untuk transaksi online</span>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="stock-threshold">Batas Stok Tipis</label>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-on-surface font-body-md text-body-md focus:outline-none focus:border-[#FFB81C]" id="stock-threshold" type="number" value="15">
<span class="absolute right-3 top-2.5 font-body-sm text-body-sm text-[#904D00]">Unit</span>
</div>
<span class="font-body-sm text-body-sm text-[#837560]">Kirim notifikasi bila menyentuh batas</span>
</div>
</div>
<!-- Weight and Dimensions Grid -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Dimensi Paket Pengiriman &amp; Berat</span>
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<span class="font-body-sm text-body-sm text-[#904D00]">Berat Produk</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">280</span>
<span class="font-body-sm text-body-sm text-[#837560]">Gram</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<span class="font-body-sm text-body-sm text-[#904D00]">Panjang (P)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">19.0</span>
<span class="font-body-sm text-body-sm text-[#837560]">cm</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<span class="font-body-sm text-body-sm text-[#904D00]">Lebar (L)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">16.0</span>
<span class="font-body-sm text-body-sm text-[#837560]">cm</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD]">
<span class="font-body-sm text-body-sm text-[#904D00]">Tinggi (T)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">8.0</span>
<span class="font-body-sm text-body-sm text-[#837560]">cm</span>
</div>
</div>
</div>
</div>
<!-- Insurance and Protection Toggle -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-[#FFF1E9] border border-[#FFEADD]">
<div class="flex items-start gap-space-sm">
<div class="p-2 rounded-lg bg-[#FFEADD] text-[#7D5700]">
<span class="material-symbols-outlined">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Wajib Asuransi &amp; Kemasan Bubble Khusus Elektronik</span>
<span class="font-body-sm text-body-sm text-[#904D00]">Kurir logistik Zelva Shop akan memprioritaskan penanganan anti-benturan.</span>
</div>
</div>
<!-- Interactive Switch -->
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-[#D5C4AC] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-[#D5C4AC] after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#FFB81C]"></div>
</label>
</div>
</section>
<!-- Section 4: Varian Produk (Tabel Varian) -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-[#FFB81C]"></span>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Varian Produk</h2>
<p class="font-body-sm text-body-sm text-[#904D00]">Dimensi Aktif: <strong class="text-on-surface">Warna (3 Varian)</strong></p>
</div>
</div>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-lg text-label-lg font-bold hover:bg-[#ffba2c] transition-colors self-start sm:self-auto shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">add</span>
<span>Tambah Varian Baru</span>
</button>
</div>
<!-- Variant Table -->
<div class="overflow-x-auto rounded-xl border border-[#FFEADD]">
<table class="w-full text-left font-body-md text-body-md border-collapse">
<thead class="bg-[#FFF1E9] text-[#514533] font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-space-sm px-space-md">Varian &amp; Visual</th>
<th class="py-space-sm px-space-md">SKU Varian</th>
<th class="py-space-sm px-space-md">Harga Satuan</th>
<th class="py-space-sm px-space-md">Stok</th>
<th class="py-space-sm px-space-md">Status</th>
<th class="py-space-sm px-space-md text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-[#FFEADD] text-on-surface">
<!-- Variant 1 -->
<tr class="hover:bg-[#FFF1E9]/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-[#FFDCC4] flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-[#1C1F22]"></span>
</div>
<div class="flex flex-col">
<span class="font-semibold text-on-surface">Matte Black</span>
<span class="text-body-sm font-body-sm text-[#837560]">Standar Audio</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-[#904D00]">
                    SKU-HPH-ANC-BLK
                  </td>
<td class="py-space-md px-space-md font-semibold text-on-surface">
                    Rp 899.000
                  </td>
<td class="py-space-md px-space-md">
<span class="font-semibold text-on-surface">42</span> <span class="text-body-sm text-[#837560]">unit</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-[#FFF3D6] text-[#B45309] border border-[#FFDEAA] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-[#E67E00]"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-[#904D00] hover:text-[#7D5700] hover:bg-[#FFEADD] transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-[#904D00] hover:text-error hover:bg-[#FFEADD] transition-colors" title="Nonaktifkan" type="button">
<span class="material-symbols-outlined text-[18px]">toggle_on</span>
</button>
</div>
</td>
</tr>
<!-- Variant 2 -->
<tr class="hover:bg-[#FFF1E9]/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-[#FFDCC4] flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-[#94A3B8]"></span>
</div>
<div class="flex flex-col">
<span class="font-semibold text-on-surface">Silver Gray</span>
<span class="text-body-sm font-body-sm text-[#837560]">Finishing Logam</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-[#904D00]">
                    SKU-HPH-ANC-SLV
                  </td>
<td class="py-space-md px-space-md font-semibold text-on-surface">
                    Rp 899.000
                  </td>
<td class="py-space-md px-space-md">
<span class="font-semibold text-on-surface">28</span> <span class="text-body-sm text-[#837560]">unit</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-[#FFF3D6] text-[#B45309] border border-[#FFDEAA] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-[#E67E00]"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-[#904D00] hover:text-[#7D5700] hover:bg-[#FFEADD] transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-[#904D00] hover:text-error hover:bg-[#FFEADD] transition-colors" title="Nonaktifkan" type="button">
<span class="material-symbols-outlined text-[18px]">toggle_on</span>
</button>
</div>
</td>
</tr>
<!-- Variant 3 (Modified & Low Stock) -->
<tr class="bg-[#FFF1E9]/40 hover:bg-[#FFF1E9] transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-[#FFDCC4] flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-[#7D5700]"></span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-semibold text-on-surface">Warm Amber Gold</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold bg-[#FFDCC2] text-[#2E1500] uppercase">Edisi Khusus</span>
</div>
<span class="text-body-sm font-body-sm text-[#837560]">Signature Collection</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-[#904D00]">
                    SKU-HPH-ANC-EMR
                  </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-1">
<span class="font-semibold text-[#7D5700]">Rp 949.000</span>
<span class="px-1 rounded text-[9px] font-bold bg-[#FFB81C] text-[#7A3E00]">Diubah</span>
</div>
<span class="line-through text-[#837560] text-body-sm">Rp 999.000</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5">
<span class="font-semibold text-[#8F4E00]">14</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold bg-error-container text-on-error-container">Menipis</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-[#FFF3D6] text-[#B45309] border border-[#FFDEAA] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-[#E67E00]"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-[#904D00] hover:text-[#7D5700] hover:bg-[#FFEADD] transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-[#904D00] hover:text-error hover:bg-[#FFEADD] transition-colors" title="Nonaktifkan" type="button">
<span class="material-symbols-outlined text-[18px]">toggle_on</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- Section 5: DANGER ZONE (Zona Bahaya & Pengarsipan) -->
<section class="bg-error-container/20 rounded-xl p-space-lg flex flex-col gap-space-lg border border-error/20">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined">warning</span>
<h2 class="font-headline-md text-headline-md font-bold">Zona Bahaya &amp; Pengarsipan</h2>
</div>
<div class="flex flex-col gap-space-md">
<!-- Action 1: Archive -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md rounded-xl bg-[#FFFFFF] border border-[#FFEADD] gap-space-md shadow-sm">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Arsipkan Produk Ini</span>
<p class="font-body-sm text-body-sm text-[#904D00]">
                  Sembunyikan produk ini dari pencarian dan etalase toko tanpa menghapus data riwayat transaksi penjualan.
                </p>
</div>
<button class="px-space-md py-space-sm rounded-lg bg-[#FFEADD] hover:bg-[#FFDCC4] text-on-surface font-label-lg text-label-lg shrink-0 transition-colors font-semibold" type="button">
                Arsipkan Produk
              </button>
</div>
<!-- Action 2: Permanent Delete -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md rounded-xl bg-[#FFFFFF] border border-[#FFEADD] gap-space-md shadow-sm">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-error font-semibold">Hapus Produk Permanen</span>
<p class="font-body-sm text-body-sm text-[#904D00]">
                  Hapus produk ini secara permanen dari basis data Zelva Shop. Tindakan ini tidak dapat dibatalkan.
                </p>
</div>
<button class="px-space-md py-space-sm rounded-lg bg-error-container text-on-error-container hover:bg-error hover:text-on-error font-label-lg text-label-lg shrink-0 transition-colors font-semibold" type="button">
                Hapus Produk
              </button>
</div>
</div>
</section>
</div>
<!-- ================= RIGHT RAIL COLUMN (4 COLS) ================= -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Card 1: Foto & Media Produk -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Foto &amp; Media Produk</h3>
<span class="px-space-xs py-0.5 rounded text-label-sm font-label-sm bg-[#FFF3D6] text-[#B45309] border border-[#FFDEAA] font-bold">3 / 8 Terisi</span>
</div>
<!-- Dropzone Container -->
<div class="p-space-md rounded-xl bg-[#FFF1E9] border border-dashed border-[#FFB81C] text-center flex flex-col items-center justify-center gap-space-xs hover:bg-[#FFEADD]/50 transition-colors cursor-pointer">
<div class="p-2 rounded-full bg-[#FFFFFF] text-[#7D5700] shadow-sm">
<span class="material-symbols-outlined text-[24px]">cloud_upload</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Tarik &amp; lepas foto di sini</span>
<span class="font-body-sm text-body-sm text-[#837560]">atau <strong class="text-[#7D5700] underline">pilih dari folder</strong></span>
</div>
</div>
<!-- Thumbnail Gallery Grid -->
<div class="grid grid-cols-2 gap-space-sm">
<!-- Slot 1: Primary Image -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-[#FFF1E9] border border-[#FFEADD] shadow-sm">
<img alt="Headphone Wireless ANC Tampilan Utama" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFIdUuQPhMEvqinGGXoSWwPNowXrmxDNoQQlVUxsGgXtcg1Odu5pFuFBqRToWbqHUKChCMUs8wybIujF0sHu9kzHANyQQnKP9QANS-iqCDJ3B_K7oUlIXKxqEEVUlwIq7iNjjfEHBS74eOyiuofmmvZBmZQuPLycEd014i8AYsASlkqhCEHwOnLgu-i4xjdi5wGVHSy8pQwMNOtjeJCMbRIAMtwy5U987U0PuiUe99">
<div class="absolute top-2 left-2 px-space-xs py-0.5 rounded bg-[#FFB81C] text-[#7A3E00] text-[10px] font-bold uppercase tracking-wider shadow">
                Foto Utama
              </div>
<div class="absolute inset-0 bg-[#4E2600]/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-[#7D5700] transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 2: Earcup Detail -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-[#FFF1E9] border border-[#FFEADD] shadow-sm">
<img alt="Detail earcup berbusa memori dan mikrofon ANC" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAClSOm-EE77eEmwL3i4iO_fk-L4vA_2Y0fvL6egTyMBnZkWL042l9pLFWbC0Nd2_em25s9c7-USuDiK02G814YJ0_JyTxcuMPRX17VFbmpAi3pPhCXuTgnDfYgigRXTo1k4M19CNS0Etuyt-o-4Cxmv1Fk1RnmxeKa_KP-JjNx54tNM358KsWFnvA6IY47002fJ7k8JxTfqz_BhZmz9bDr90x81KyWu1EI75K_e_MU">
<div class="absolute inset-0 bg-[#4E2600]/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-[#7D5700] transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 3: Hardcase & Accessories -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-[#FFF1E9] border border-[#FFEADD] shadow-sm">
<img alt="Hardcase pelindung dan kelengkapan kabel audio USB-C" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEppXtUnsXRsn8kWPDwiHRk3Z1N3iJEzPGUnppI5woLcdMgooHQ_utiZip4PhzC34_jmNMm1Y3PqmZnIzAEs4KMnHFklqmdYYQ2sXJrQGWk2jbKuR5OzAHPtJf5KDylYhePSD1-8qguIeJhYfOEacpPCEYkVMo3_rfiPuRzsazmxWIJBrBDK34Kfd_utXmszIn3BHKf0iumrrxqFwpZYpoyDk9A45sVOIKmTGaMOnc">
<div class="absolute inset-0 bg-[#4E2600]/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-[#7D5700] transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-[#FFFFFF] text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 4: Empty Slot -->
<button class="aspect-square rounded-xl bg-[#FFF1E9] border border-dashed border-[#D5C4AC] hover:bg-[#FFEADD] hover:border-[#FFB81C] transition-colors flex flex-col items-center justify-center gap-1 text-[#904D00] hover:text-[#7D5700]" type="button">
<span class="material-symbols-outlined text-[28px]">add_photo_alternate</span>
<span class="font-label-sm text-label-sm font-semibold">Slot 4 / 8</span>
</button>
</div>
<!-- Upload Specs Hint -->
<div class="flex items-start gap-space-xs p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] text-body-sm font-body-sm text-[#904D00]">
<span class="material-symbols-outlined text-[18px] text-[#E67E00] shrink-0">info</span>
<span>Rasio disarankan 1:1, format WebP/JPG/PNG maks 2MB. Foto utama tampil di pencarian dan etalase rekomendasi.</span>
</div>
</section>
<!-- Card 2: Pengaturan Publikasi & Status -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Visibilitas &amp; Distribusi</h3>
<!-- Visibility Radio Group -->
<div class="flex flex-col gap-space-sm">
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-[#FFF3D6] border border-[#FFDEAA] cursor-pointer">
<input checked="" class="mt-1 text-[#E67E00] accent-[#E67E00] focus:ring-[#FFB81C]" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Aktif &amp; Tampil di Toko</span>
<span class="font-body-sm text-body-sm text-[#904D00]">Produk dapat dicari dan dibeli langsung oleh pelanggan.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] hover:bg-[#FFEADD] cursor-pointer transition-colors">
<input class="mt-1 text-[#E67E00] accent-[#E67E00] focus:ring-[#FFB81C]" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Nonaktif / Disembunyikan</span>
<span class="font-body-sm text-body-sm text-[#904D00]">Hanya admin dan mitra toko yang dapat mengakses via tautan pratinjau.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-[#FFF1E9] border border-[#FFEADD] hover:bg-[#FFEADD] cursor-pointer transition-colors">
<input class="mt-1 text-[#E67E00] accent-[#E67E00] focus:ring-[#FFB81C]" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Terjadwal Khusus Promo</span>
<span class="font-body-sm text-body-sm text-[#904D00]">Publikasikan serentak mengikuti jadwal peluncuran event.</span>
</div>
</label>
</div>
<div class="h-px bg-[#FFEADD]"></div>
<!-- Promotional Badges & Features -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-[#837560] font-bold">Lencana &amp; Sorotan Toko</span>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="rounded accent-[#FFB81C] w-4 h-4 text-[#FFB81C] focus:ring-[#FFB81C]" type="checkbox">
<span class="font-body-md text-body-md text-on-surface font-medium">Pilihan Editor / Rekomendasi Toko</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="rounded accent-[#FFB81C] w-4 h-4 text-[#FFB81C] focus:ring-[#FFB81C]" type="checkbox">
<span class="font-body-md text-body-md text-on-surface font-medium">Gratis Ongkir Ekstra Jabodetabek</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input class="rounded accent-[#FFB81C] w-4 h-4 text-[#FFB81C] focus:ring-[#FFB81C]" type="checkbox">
<span class="font-body-md text-body-md text-on-surface font-medium">Ikutkan Promo Weekend</span>
</label>
</div>
<div class="h-px bg-[#FFEADD]"></div>
<!-- Distribution Channels -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-[#837560] font-bold">Kanal Penjualan Toko</span>
<label class="flex items-center justify-between cursor-pointer p-space-xs rounded hover:bg-[#FFF1E9]">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-[#904D00]">language</span>
<span class="font-body-md text-body-md text-on-surface font-medium">Website ZelvaShop.id</span>
</div>
<input checked="" class="rounded accent-[#FFB81C] w-4 h-4 text-[#FFB81C] focus:ring-[#FFB81C]" type="checkbox">
</label>
<label class="flex items-center justify-between cursor-pointer p-space-xs rounded hover:bg-[#FFF1E9]">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-[#904D00]">smartphone</span>
<span class="font-body-md text-body-md text-on-surface font-medium">Aplikasi Android &amp; iOS</span>
</div>
<input checked="" class="rounded accent-[#FFB81C] w-4 h-4 text-[#FFB81C] focus:ring-[#FFB81C]" type="checkbox">
</label>
</div>
</section>
<!-- Card 3: Ringkasan Kinerja Produk (Analytics Snippet) -->
<section class="bg-[#FFFFFF] border border-[#FFEADD] rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Kinerja Penjualan</h3>
<span class="font-label-sm text-label-sm text-[#837560]">30 Hari Terakhir</span>
</div>
<div class="grid grid-cols-3 gap-space-xs text-center">
<!-- Total Sales -->
<div class="p-space-sm rounded-xl bg-[#FFF1E9] border border-[#FFEADD] flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-[#904D00]">Total Terjual</span>
<span class="font-headline-sm text-headline-sm text-[#7D5700] font-bold">312</span>
<span class="text-[10px] text-[#E67E00] font-bold">+18% MoM</span>
</div>
<!-- Product Rating -->
<div class="p-space-sm rounded-xl bg-[#FFF1E9] border border-[#FFEADD] flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-[#904D00]">Rating Ulasan</span>
<div class="flex items-center justify-center gap-0.5 text-[#FFB81C]">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">4.9</span>
</div>
<span class="text-[10px] text-[#837560]">148 ulasan</span>
</div>
<!-- Return Rate -->
<div class="p-space-sm rounded-xl bg-[#FFF1E9] border border-[#FFEADD] flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-[#904D00]">Tingkat Retur</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">0.3%</span>
<span class="text-[10px] text-[#7D5700] font-bold">Sangat Baik</span>
</div>
</div>
<!-- Trend Bar Chart (Inline SVG) -->
<div class="p-space-sm rounded-xl bg-[#FFF1E9] border border-[#FFEADD] flex flex-col gap-2">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-[#904D00] font-medium">Tren Checkout Harian</span>
<span class="text-[#7D5700] font-semibold">Rata-rata 11 unit/hari</span>
</div>
<div class="h-14 w-full flex items-end justify-between gap-1 pt-2">
<div class="w-full bg-[#FFEADD] hover:bg-[#FFB81C] transition-colors rounded-t h-[40%]" title="Hari 1: 5 unit"></div>
<div class="w-full bg-[#FFEADD] hover:bg-[#FFB81C] transition-colors rounded-t h-[65%]" title="Hari 2: 9 unit"></div>
<div class="w-full bg-[#FFEADD] hover:bg-[#FFB81C] transition-colors rounded-t h-[50%]" title="Hari 3: 7 unit"></div>
<div class="w-full bg-[#FFEADD] hover:bg-[#FFB81C] transition-colors rounded-t h-[80%]" title="Hari 4: 12 unit"></div>
<div class="w-full bg-[#FFEADD] hover:bg-[#FFB81C] transition-colors rounded-t h-[95%]" title="Hari 5: 16 unit"></div>
<div class="w-full bg-[#FFB81C] hover:bg-[#E67E00] transition-colors rounded-t h-[75%]" title="Hari 6: 11 unit"></div>
<div class="w-full bg-[#E67E00] rounded-t h-[100%]" title="Hari 7 (Hari ini): 18 unit"></div>
</div>
</div>
</section>
</div>
</div>
</div>
<!-- Sticky Bottom Action Bar -->
<aside class="fixed bottom-0 left-64 right-0 bg-[#FFFFFF]/95 backdrop-blur-md border-t border-[#FFEADD] shadow-[0_-4px_20px_rgba(122,62,0,0.08)] z-30 px-margin py-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-2.5 h-2.5 rounded-full bg-[#FFB81C] animate-ping"></div>
<div class="flex items-baseline gap-space-xs">
<span class="font-body-sm text-body-sm text-[#904D00]">Terakhir disimpan otomatis pukul <strong class="text-on-surface">14:32 WIB</strong></span>
<span class="text-body-sm text-[#D5C4AC]">•</span>
<span class="font-label-sm text-label-sm text-[#7D5700] font-bold">2 Perubahan lokal belum diterapkan</span>
</div>
</div>
<!-- Actions Area -->
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<a class="px-space-md py-space-sm rounded-lg bg-transparent hover:bg-[#FFF1E9] text-[#904D00] font-label-lg text-label-lg transition-colors inline-flex items-center font-medium" href="/halaman/manajemen-produk">Batalkan Perubahan</a>
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-[#FFFFFF] border border-[#FFDEAA] hover:bg-[#FFF1E9] text-[#7A3E00] font-label-lg text-label-lg transition-colors shadow-sm font-semibold" href="/" target="_blank">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Pratinjau Toko</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-[#FFB81C] hover:bg-[#ffba2c] text-[#7A3E00] font-label-lg text-label-lg font-bold shadow-md transition-all" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-[18px]">check_circle</span><span>Simpan Perubahan</span></a>
</div>
</aside>
</div></main></div>


<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>