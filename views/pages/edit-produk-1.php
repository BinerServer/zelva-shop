<?php
// Zelva Shop — Edit Produk v1 (/halaman/edit-produk-1)
// Layar export Google Stitch "TokoSegar" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><img alt="TokoSegar Brand Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/ALJJyrD-s89TJT1qci-yra10FL99FXBr0Yv7Xwc3HJ5RrBzT7hlPJE1zuqUuUnivMxSvcGz5LFNEuy1iRo5_kfFLsRNo944_iD1pBiYhdSisMUKzF_l9o6P4XX_Ij9kb2LDMkC-X11O9q6WvYygw16kBjMJ3KQgMtUQUq8-cICNdiFT4kNsEthAbPKTKZZhAGnNcpxP9ewvyxRhASUq5Cw3jHelOSFnAWxK4J_4pACw7vTMaCA"><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">TokoSegar</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Hub Segar Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div class="pl-64"><header class="fixed top-0 left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin"><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">TokoSegar Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Pusat Pengelolaan Mitra</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full"><span class="w-2 h-2 rounded-full bg-primary"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Content Canvas Area -->
<div class="w-full max-w-[1360px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg pb-32">
<!-- Top Breadcrumb & Metadata Action Header -->
<section class="flex flex-col gap-space-md">
<!-- Navigational Hierarchy Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-body-sm font-body-sm text-outline">
<a class="hover:text-primary transition-colors" href="/halaman/admin">TokoSegar Admin</a>
<span class="material-symbols-outlined text-body-sm leading-none">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/manajemen-produk">Produk &amp; Inventaris</a>
<span class="material-symbols-outlined text-body-sm leading-none">chevron_right</span>
<span class="text-on-surface font-semibold">Edit Produk</span>
</nav>
<!-- Main Header Bar -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<a class="p-space-xs rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center justify-center shrink-0 mt-0.5" href="/halaman/manajemen-produk">
<span class="material-symbols-outlined">arrow_back</span>
</a>
<div class="flex flex-col gap-1">
<div class="flex flex-wrap items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Edit Produk: Headphone Wireless ANC</h1>
<span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container-low text-primary text-label-sm font-label-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                Aktif di Katalog
              </span>
</div>
<p class="font-body-md text-body-md text-secondary">
              Kelola detail spesifikasi, varian warna/tipe, media foto, harga promo, dan stok inventaris gudang.
            </p>
</div>
</div>
<!-- Header Quick Action Bar -->
<div class="flex items-center flex-wrap gap-space-sm self-start lg:self-center">
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container text-primary font-label-lg text-label-lg transition-colors" href="/halaman/detail-produk" target="_blank">
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
<span>Lihat di Toko</span>
</a>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">history</span>
<span>Riwayat Versi (4)</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
<span>Duplikat Produk</span>
</button>
</div>
</div>
<!-- Sync Status & Audit Meta Banner -->
<div class="flex items-center justify-between px-space-md py-space-sm rounded-xl bg-surface-container-low text-body-sm font-body-sm text-secondary">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
<span>Terakhir diubah: <strong class="text-on-surface">12 Nov 2026, 14.32 WIB</strong> oleh <span class="text-primary font-semibold">Admin Utama</span> (Super Admin)</span>
</div>
<div class="hidden md:flex items-center gap-space-sm text-label-sm font-label-sm text-outline">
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
<div class="flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-low">
<div class="p-1.5 rounded-lg bg-primary text-on-primary shrink-0">
<span class="material-symbols-outlined text-body-lg">edit_note</span>
</div>
<div class="flex flex-col gap-0.5">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-primary">Mode Edit Aktif</span>
<span class="px-space-xs py-0.5 rounded text-label-sm font-label-sm bg-primary text-on-primary">2 Bidang Diubah</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Elemen dengan penanda label <span class="font-semibold text-primary">Diubah</span> menyimpan perubahan lokal yang belum difinalisasi ke basis data utama TokoSegar.
            </p>
</div>
</div>
<!-- Section 1: Informasi Dasar Produk -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-primary"></span>
<h2 class="font-headline-md text-headline-md text-on-surface">Informasi Dasar Produk</h2>
</div>
<span class="font-label-sm text-label-sm text-secondary bg-surface-container-low px-space-sm py-1 rounded-full">Katalog Utama</span>
</div>
<div class="flex flex-col gap-space-md">
<!-- Product Title Field with Modification indicator -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<label class="font-label-lg text-label-lg text-on-surface" for="product-name">Nama Produk Resmi</label>
<span class="text-error font-bold">*</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-container text-on-primary">Diubah</span>
</div>
<span class="font-label-sm text-label-sm text-outline">32 / 100 Karakter</span>
</div>
<input class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none transition-colors" id="product-name" type="text" value="Headphone Wireless ANC Pro Sound">
<p class="font-body-sm text-body-sm text-outline">Gunakan nama yang jelas mencakup merek, tipe perangkat, dan fitur unggulan utama.</p>
</div>
<!-- Categories and Etalase Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="category-select">Kategori Utama</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest" id="category-select">
<option selected="">Elektronik &amp; Audio</option>
<option>Komputer &amp; Laptop</option>
<option>Aksesoris Handphone</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-outline pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="subcategory-select">Sub-Kategori</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest" id="subcategory-select">
<option selected="">Headphone &amp; Earphone</option>
<option>Speaker Portable</option>
<option>Microphone &amp; Audio Interface</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-outline pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="showcase-select">Etalase Toko</label>
<div class="relative">
<select class="w-full appearance-none px-space-md py-space-sm pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest" id="showcase-select">
<option selected="">Gadget &amp; Audio Pilihan</option>
<option>Spesial Diskon Musiman</option>
<option>Barang Masuk Terbaru</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-outline pointer-events-none">expand_more</span>
</div>
</div>
</div>
<!-- Rich-Text Editor Simulation for Description -->
<div class="flex flex-col gap-space-xs mt-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface">Deskripsi Lengkap Produk</label>
<span class="font-label-sm text-label-sm text-outline">Dukungan format Markdown / Rich-Text</span>
</div>
<!-- Editor Container -->
<div class="rounded-xl overflow-hidden bg-surface-container-lowest">
<!-- Toolbar -->
<div class="flex flex-wrap items-center gap-1 p-2 bg-surface-container-low">
<button class="p-1.5 rounded hover:bg-surface-container text-on-surface font-bold text-body-sm leading-none" title="Bold" type="button">B</button>
<button class="p-1.5 rounded hover:bg-surface-container text-on-surface italic text-body-sm leading-none" title="Italic" type="button">I</button>
<button class="p-1.5 rounded hover:bg-surface-container text-on-surface underline text-body-sm leading-none" title="Underline" type="button">U</button>
<div class="w-px h-4 bg-outline-variant mx-1"></div>
<button class="p-1 rounded hover:bg-surface-container text-on-surface leading-none" title="Bullet List" type="button">
<span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
</button>
<button class="p-1 rounded hover:bg-surface-container text-on-surface leading-none" title="Numbered List" type="button">
<span class="material-symbols-outlined text-[18px]">format_list_numbered</span>
</button>
<div class="w-px h-4 bg-outline-variant mx-1"></div>
<button class="p-1 rounded hover:bg-surface-container text-on-surface leading-none" title="Insert Link" type="button">
<span class="material-symbols-outlined text-[18px]">link</span>
</button>
<button class="p-1 rounded hover:bg-surface-container text-on-surface leading-none" title="Add Quote" type="button">
<span class="material-symbols-outlined text-[18px]">format_quote</span>
</button>
<div class="ml-auto flex items-center gap-space-xs pr-1">
<span class="material-symbols-outlined text-[16px] text-primary">auto_awesome</span>
<button class="font-label-sm text-label-sm text-primary hover:underline" type="button">Sempurnakan Copy AI</button>
</div>
</div>
<!-- Textarea Body -->
<textarea class="w-full p-space-md bg-surface-container-lowest font-body-md text-body-md text-on-surface leading-relaxed focus:outline-none resize-y" rows="6">Nikmati pengalaman audio imersif tanpa gangguan dengan Active Noise Cancelling (ANC) hingga -38dB. Ditenagai 40mm Titanium Dynamic Driver untuk bass bertenaga dan vokal jernih kristal.

• Baterai tahan hingga 45 jam pemutaran non-stop (Fast Charging via USB-C)
• Bantalan earpad busa memori berpori yang empuk dan nyaman seharian
• Bluetooth 5.3 ultra-low latency &amp; Multi-point connection
• Garansi resmi TokoSegar Elektronik 12 bulan ganti baru.</textarea>
</div>
</div>
</div>
</section>
<!-- Section 2: Harga & Skema Penjualan -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-primary"></span>
<h2 class="font-headline-md text-headline-md text-on-surface">Harga &amp; Skema Penjualan</h2>
</div>
<span class="font-label-sm text-label-sm text-primary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">verified</span>
              Program Bebas Ongkir Aktif
            </span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Harga Jual (Modified) -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-surface-container-low">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="sale-price">Harga Jual Promo</label>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-container text-on-primary">Diubah</span>
</div>
<div class="relative">
<span class="absolute left-3 top-2.5 font-label-md text-label-md text-secondary">Rp</span>
<input class="w-full pl-9 pr-space-md py-space-sm rounded-lg bg-surface-container-lowest font-headline-sm text-headline-sm text-primary font-bold focus:outline-none" id="sale-price" type="text" value="899.000">
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm text-outline mt-0.5">
<span>Sebelumnya:</span>
<span class="line-through">Rp 949.000</span>
</div>
</div>
<!-- Harga Normal / Coret -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-surface-container-low">
<label class="font-label-lg text-label-lg text-on-surface" for="base-price">Harga Coret (Normal)</label>
<div class="relative">
<span class="absolute left-3 top-2.5 font-label-md text-label-md text-secondary">Rp</span>
<input class="w-full pl-9 pr-space-md py-space-sm rounded-lg bg-surface-container-lowest font-headline-sm text-headline-sm text-on-surface focus:outline-none" id="base-price" type="text" value="1.299.000">
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm text-outline mt-0.5">
<span>Potongan Efektif:</span>
<span class="text-tertiary font-semibold">Diskon 31%</span>
</div>
</div>
<!-- Minimal Pemesanan -->
<div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-surface-container-low">
<label class="font-label-lg text-label-lg text-on-surface" for="min-order">Minimal Pemesanan</label>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-lowest font-headline-sm text-headline-sm text-on-surface focus:outline-none" id="min-order" min="1" type="number" value="1">
<span class="absolute right-3 top-3 font-body-sm text-body-sm text-secondary">Unit</span>
</div>
<span class="text-body-sm font-body-sm text-outline mt-0.5">Berlaku untuk semua tipe akun</span>
</div>
</div>
<!-- Merchant Profitability Calculator Snippet -->
<div class="flex flex-col md:flex-row md:items-center justify-between p-space-md rounded-xl bg-surface-container-low gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="p-2 rounded-lg bg-surface-container text-primary">
<span class="material-symbols-outlined">account_balance_wallet</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Estimasi Pendapatan Bersih Mitra</span>
<span class="font-body-sm text-body-sm text-secondary">Diproses ke Saldo Toko otomatis setelah barang diterima pelanggan</span>
</div>
</div>
<div class="flex flex-col md:items-end">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 836.070 <span class="font-body-sm text-body-sm font-normal text-secondary">/ unit</span></span>
<span class="font-body-sm text-body-sm text-outline">Komisi Platform 7% (Rp 62.930)</span>
</div>
</div>
</section>
<!-- Section 3: Manajemen Stok & Logistik -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-primary"></span>
<h2 class="font-headline-md text-headline-md text-on-surface">Manajemen Stok &amp; Logistik</h2>
</div>
<span class="font-label-sm text-label-sm text-secondary">Gudang Utama: Hub Jakarta Barat</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="parent-sku">SKU Induk</label>
<input class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none" id="parent-sku" type="text" value="SKU-HPH-ANC-01">
<span class="font-body-sm text-body-sm text-outline">Pengenal unik inventaris ERP</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="stock-count">Total Stok Fisik</label>
<span class="px-space-xs py-0.5 rounded text-[11px] font-semibold bg-surface-container text-primary">Stok Aman</span>
</div>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none" id="stock-count" type="number" value="84">
<span class="absolute right-3 top-2.5 font-body-sm text-body-sm text-secondary">Unit</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Tersedia untuk transaksi online</span>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="stock-threshold">Batas Stok Tipis</label>
<div class="relative">
<input class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none" id="stock-threshold" type="number" value="15">
<span class="absolute right-3 top-2.5 font-body-sm text-body-sm text-secondary">Unit</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Kirim notifikasi bila menyentuh batas</span>
</div>
</div>
<!-- Weight and Dimensions Grid -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface">Dimensi Paket Pengiriman &amp; Berat</span>
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<span class="font-body-sm text-body-sm text-secondary">Berat Produk</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">280</span>
<span class="font-body-sm text-body-sm text-outline">Gram</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<span class="font-body-sm text-body-sm text-secondary">Panjang (P)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">19.0</span>
<span class="font-body-sm text-body-sm text-outline">cm</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<span class="font-body-sm text-body-sm text-secondary">Lebar (L)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">16.0</span>
<span class="font-body-sm text-body-sm text-outline">cm</span>
</div>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<span class="font-body-sm text-body-sm text-secondary">Tinggi (T)</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">8.0</span>
<span class="font-body-sm text-body-sm text-outline">cm</span>
</div>
</div>
</div>
</div>
<!-- Insurance and Protection Toggle -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-low">
<div class="flex items-start gap-space-sm">
<div class="p-2 rounded-lg bg-surface-container text-primary">
<span class="material-symbols-outlined">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Wajib Asuransi &amp; Kemasan Bubble Khusus Elektronik</span>
<span class="font-body-sm text-body-sm text-secondary">Kurir logistik TokoSegar akan memprioritaskan penanganan anti-benturan.</span>
</div>
</div>
<!-- Interactive Switch -->
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-surface-variant after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
</section>
<!-- Section 4: Varian Produk (Tabel Varian) -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-lg shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-6 rounded-full bg-primary"></span>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Varian Produk</h2>
<p class="font-body-sm text-body-sm text-secondary">Dimensi Aktif: <strong class="text-on-surface">Warna (3 Varian)</strong></p>
</div>
</div>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container text-primary font-label-lg text-label-lg hover:bg-surface-container-high transition-colors self-start sm:self-auto" type="button">
<span class="material-symbols-outlined text-[18px]">add</span>
<span>Tambah Varian Baru</span>
</button>
</div>
<!-- Variant Table -->
<div class="overflow-x-auto rounded-xl">
<table class="w-full text-left font-body-md text-body-md border-collapse">
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-space-sm px-space-md rounded-l-lg">Varian &amp; Visual</th>
<th class="py-space-sm px-space-md">SKU Varian</th>
<th class="py-space-sm px-space-md">Harga Satuan</th>
<th class="py-space-sm px-space-md">Stok</th>
<th class="py-space-sm px-space-md">Status</th>
<th class="py-space-sm px-space-md text-right rounded-r-lg">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high/40 text-on-surface">
<!-- Variant 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-[#1C1F22]"></span>
</div>
<div class="flex flex-col">
<span class="font-semibold text-on-surface">Matte Black</span>
<span class="text-body-sm font-body-sm text-outline">Standar Audio</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-secondary">
                    SKU-HPH-ANC-BLK
                  </td>
<td class="py-space-md px-space-md font-semibold text-on-surface">
                    Rp 899.000
                  </td>
<td class="py-space-md px-space-md">
<span class="font-semibold text-on-surface">42</span> <span class="text-body-sm text-outline">unit</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container text-primary">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-secondary hover:text-primary hover:bg-surface-container-low transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-secondary hover:text-error hover:bg-surface-container-low transition-colors" title="Nonaktifkan" type="button">
<span class="material-symbols-outlined text-[18px]">toggle_on</span>
</button>
</div>
</td>
</tr>
<!-- Variant 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-[#94A3B8]"></span>
</div>
<div class="flex flex-col">
<span class="font-semibold text-on-surface">Silver Gray</span>
<span class="text-body-sm font-body-sm text-outline">Finishing Logam</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-secondary">
                    SKU-HPH-ANC-SLV
                  </td>
<td class="py-space-md px-space-md font-semibold text-on-surface">
                    Rp 899.000
                  </td>
<td class="py-space-md px-space-md">
<span class="font-semibold text-on-surface">28</span> <span class="text-body-sm text-outline">unit</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container text-primary">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-secondary hover:text-primary hover:bg-surface-container-low transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-secondary hover:text-error hover:bg-surface-container-low transition-colors" title="Nonaktifkan" type="button">
<span class="material-symbols-outlined text-[18px]">toggle_on</span>
</button>
</div>
</td>
</tr>
<!-- Variant 3 (Modified & Low Stock) -->
<tr class="bg-surface-container-low/40 hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0">
<span class="w-4 h-4 rounded-full bg-primary"></span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-semibold text-on-surface">Forest Emerald</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold bg-tertiary-fixed text-on-tertiary-fixed uppercase">Edisi Khusus</span>
</div>
<span class="text-body-sm font-body-sm text-outline">Signature Collection</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md font-mono text-body-sm text-secondary">
                    SKU-HPH-ANC-EMR
                  </td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-1">
<span class="font-semibold text-primary">Rp 949.000</span>
<span class="px-1 rounded text-[9px] font-bold bg-primary text-on-primary">Diubah</span>
</div>
<span class="line-through text-outline text-body-sm">Rp 999.000</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5">
<span class="font-semibold text-tertiary">14</span>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold bg-error-container text-on-error-container">Menipis</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container text-primary">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                      Aktif
                    </span>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-1 rounded text-secondary hover:text-primary hover:bg-surface-container transition-colors" title="Edit Varian" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1 rounded text-secondary hover:text-error hover:bg-surface-container transition-colors" title="Nonaktifkan" type="button">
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
<section class="bg-error-container/20 rounded-xl p-space-lg flex flex-col gap-space-lg">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined">warning</span>
<h2 class="font-headline-md text-headline-md font-bold">Zona Bahaya &amp; Pengarsipan</h2>
</div>
<div class="flex flex-col gap-space-md">
<!-- Action 1: Archive -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md rounded-xl bg-surface-container-lowest gap-space-md shadow-sm">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface">Arsipkan Produk Ini</span>
<p class="font-body-sm text-body-sm text-secondary">
                  Sembunyikan produk ini dari pencarian dan etalase toko tanpa menghapus data riwayat transaksi penjualan.
                </p>
</div>
<button class="px-space-md py-space-sm rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-lg text-label-lg shrink-0 transition-colors" type="button">
                Arsipkan Produk
              </button>
</div>
<!-- Action 2: Permanent Delete -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md rounded-xl bg-surface-container-lowest gap-space-md shadow-sm">
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-error">Hapus Produk Permanen</span>
<p class="font-body-sm text-body-sm text-secondary">
                  Hapus produk ini secara permanen dari basis data TokoSegar. Tindakan ini tidak dapat dibatalkan.
                </p>
</div>
<button class="px-space-md py-space-sm rounded-lg bg-error-container text-on-error-container hover:bg-error hover:text-on-error font-label-lg text-label-lg shrink-0 transition-colors" type="button">
                Hapus Produk
              </button>
</div>
</div>
</section>
</div>
<!-- ================= RIGHT RAIL COLUMN (4 COLS) ================= -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Card 1: Foto & Media Produk -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Foto &amp; Media Produk</h3>
<span class="px-space-xs py-0.5 rounded text-label-sm font-label-sm bg-surface-container text-primary">3 / 8 Terisi</span>
</div>
<!-- Dropzone Container -->
<div class="p-space-md rounded-xl bg-surface-container-low text-center flex flex-col items-center justify-center gap-space-xs hover:bg-surface-container transition-colors cursor-pointer">
<div class="p-2 rounded-full bg-surface-container-lowest text-primary shadow-sm">
<span class="material-symbols-outlined text-[24px]">cloud_upload</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Tarik &amp; lepas foto di sini</span>
<span class="font-body-sm text-body-sm text-outline">atau <strong class="text-primary underline">pilih dari folder</strong></span>
</div>
</div>
<!-- Thumbnail Gallery Grid -->
<div class="grid grid-cols-2 gap-space-sm">
<!-- Slot 1: Primary Image -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-surface-container-low shadow-sm">
<img alt="Headphone Wireless ANC Tampilan Utama" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFIdUuQPhMEvqinGGXoSWwPNowXrmxDNoQQlVUxsGgXtcg1Odu5pFuFBqRToWbqHUKChCMUs8wybIujF0sHu9kzHANyQQnKP9QANS-iqCDJ3B_K7oUlIXKxqEEVUlwIq7iNjjfEHBS74eOyiuofmmvZBmZQuPLycEd014i8AYsASlkqhCEHwOnLgu-i4xjdi5wGVHSy8pQwMNOtjeJCMbRIAMtwy5U987U0PuiUe99">
<div class="absolute top-2 left-2 px-space-xs py-0.5 rounded bg-primary text-on-primary text-[10px] font-bold uppercase tracking-wider shadow">
                Foto Utama
              </div>
<div class="absolute inset-0 bg-inverse-surface/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-primary transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 2: Earcup Detail -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-surface-container-low shadow-sm">
<img alt="Detail earcup berbusa memori dan mikrofon ANC" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAClSOm-EE77eEmwL3i4iO_fk-L4vA_2Y0fvL6egTyMBnZkWL042l9pLFWbC0Nd2_em25s9c7-USuDiK02G814YJ0_JyTxcuMPRX17VFbmpAi3pPhCXuTgnDfYgigRXTo1k4M19CNS0Etuyt-o-4Cxmv1Fk1RnmxeKa_KP-JjNx54tNM358KsWFnvA6IY47002fJ7k8JxTfqz_BhZmz9bDr90x81KyWu1EI75K_e_MU">
<div class="absolute inset-0 bg-inverse-surface/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-primary transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 3: Hardcase & Accessories -->
<div class="relative group aspect-square rounded-xl overflow-hidden bg-surface-container-low shadow-sm">
<img alt="Hardcase pelindung dan kelengkapan kabel audio USB-C" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEppXtUnsXRsn8kWPDwiHRk3Z1N3iJEzPGUnppI5woLcdMgooHQ_utiZip4PhzC34_jmNMm1Y3PqmZnIzAEs4KMnHFklqmdYYQ2sXJrQGWk2jbKuR5OzAHPtJf5KDylYhePSD1-8qguIeJhYfOEacpPCEYkVMo3_rfiPuRzsazmxWIJBrBDK34Kfd_utXmszIn3BHKf0iumrrxqFwpZYpoyDk9A45sVOIKmTGaMOnc">
<div class="absolute inset-0 bg-inverse-surface/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-primary transition-colors" title="Pratinjau Foto" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
<button class="p-1.5 rounded-full bg-surface-container-lowest text-on-surface hover:text-error transition-colors" title="Hapus" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
</div>
<!-- Slot 4: Empty Slot -->
<button class="aspect-square rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors flex flex-col items-center justify-center gap-1 text-secondary hover:text-primary" type="button">
<span class="material-symbols-outlined text-[28px]">add_photo_alternate</span>
<span class="font-label-sm text-label-sm">Slot 4 / 8</span>
</button>
</div>
<!-- Upload Specs Hint -->
<div class="flex items-start gap-space-xs p-space-sm rounded-lg bg-surface-container-low text-body-sm font-body-sm text-secondary">
<span class="material-symbols-outlined text-[18px] text-primary shrink-0">info</span>
<span>Rasio disarankan 1:1, format WebP/JPG/PNG maks 2MB. Foto utama tampil di pencarian dan etalase rekomendasi.</span>
</div>
</section>
<!-- Card 2: Pengaturan Publikasi & Status -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Visibilitas &amp; Distribusi</h3>
<!-- Visibility Radio Group -->
<div class="flex flex-col gap-space-sm">
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container cursor-pointer">
<input checked="" class="mt-1 text-primary accent-primary" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Aktif &amp; Tampil di Toko</span>
<span class="font-body-sm text-body-sm text-secondary">Produk dapat dicari dan dibeli langsung oleh pelanggan.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input class="mt-1 text-primary accent-primary" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Nonaktif / Disembunyikan</span>
<span class="font-body-sm text-body-sm text-secondary">Hanya admin dan mitra toko yang dapat mengakses via tautan pratinjau.</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input class="mt-1 text-primary accent-primary" name="visibility-status" type="radio">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Terjadwal Khusus Promo</span>
<span class="font-body-sm text-body-sm text-secondary">Publikasikan serentak mengikuti jadwal peluncuran event.</span>
</div>
</label>
</div>
<div class="h-px bg-surface-container-high"></div>
<!-- Promotional Badges & Features -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Lencana &amp; Sorotan Toko</span>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="rounded accent-primary w-4 h-4 text-primary" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Pilihan Editor / Rekomendasi Toko</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="rounded accent-primary w-4 h-4 text-primary" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Gratis Ongkir Ekstra Jabodetabek</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input class="rounded accent-primary w-4 h-4 text-primary" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Ikutkan Flash Sale Weekend</span>
</label>
</div>
<div class="h-px bg-surface-container-high"></div>
<!-- Distribution Channels -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Kanal Penjualan Toko</span>
<label class="flex items-center justify-between cursor-pointer p-space-xs rounded hover:bg-surface-container-low">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">language</span>
<span class="font-body-md text-body-md text-on-surface">Website TokoSegar.com</span>
</div>
<input checked="" class="rounded accent-primary w-4 h-4 text-primary" type="checkbox">
</label>
<label class="flex items-center justify-between cursor-pointer p-space-xs rounded hover:bg-surface-container-low">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">smartphone</span>
<span class="font-body-md text-body-md text-on-surface">Aplikasi Android &amp; iOS</span>
</div>
<input checked="" class="rounded accent-primary w-4 h-4 text-primary" type="checkbox">
</label>
</div>
</section>
<!-- Card 3: Ringkasan Kinerja Produk (Analytics Snippet) -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Kinerja Penjualan</h3>
<span class="font-label-sm text-label-sm text-outline">30 Hari Terakhir</span>
</div>
<div class="grid grid-cols-3 gap-space-xs text-center">
<!-- Total Sales -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-secondary">Total Terjual</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">312</span>
<span class="text-[10px] text-primary font-semibold">+18% MoM</span>
</div>
<!-- Product Rating -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-secondary">Rating Ulasan</span>
<div class="flex items-center justify-center gap-0.5 text-tertiary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">4.9</span>
</div>
<span class="text-[10px] text-secondary">148 ulasan</span>
</div>
<!-- Return Rate -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-0.5">
<span class="font-body-sm text-body-sm text-secondary">Tingkat Retur</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">0.3%</span>
<span class="text-[10px] text-primary font-semibold">Sangat Baik</span>
</div>
</div>
<!-- Trend Bar Chart (Inline SVG) -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-2">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-secondary font-medium">Tren Checkout Harian</span>
<span class="text-primary font-semibold">Rata-rata 11 unit/hari</span>
</div>
<div class="h-14 w-full flex items-end justify-between gap-1 pt-2">
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[40%]" title="Hari 1: 5 unit"></div>
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[65%]" title="Hari 2: 9 unit"></div>
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[50%]" title="Hari 3: 7 unit"></div>
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[80%]" title="Hari 4: 12 unit"></div>
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[95%]" title="Hari 5: 16 unit"></div>
<div class="w-full bg-surface-container hover:bg-primary transition-colors rounded-t h-[75%]" title="Hari 6: 11 unit"></div>
<div class="w-full bg-primary rounded-t h-[100%]" title="Hari 7 (Hari ini): 18 unit"></div>
</div>
</div>
</section>
</div>
</div>
</div>
<!-- Sticky Bottom Action Bar -->
<aside class="fixed bottom-0 left-64 right-0 bg-surface-container-lowest/95 backdrop-blur-md shadow-[0_-4px_20px_rgba(0,0,0,0.06)] z-30 px-margin py-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim animate-ping"></div>
<div class="flex items-baseline gap-space-xs">
<span class="font-body-sm text-body-sm text-secondary">Terakhir disimpan otomatis pukul <strong class="text-on-surface">14:32 WIB</strong></span>
<span class="text-body-sm text-outline">•</span>
<span class="font-label-sm text-label-sm text-primary font-bold">2 Perubahan lokal belum diterapkan</span>
</div>
</div>
<!-- Actions Area -->
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<a class="px-space-md py-space-sm rounded-lg bg-transparent hover:bg-surface-container-low text-secondary font-label-lg text-label-lg transition-colors inline-flex items-center" href="/halaman/manajemen-produk">Batalkan Perubahan</a>
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg transition-colors" href="/" target="_blank">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Pratinjau Toko</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary hover:bg-[#004f40] text-on-primary font-label-lg text-label-lg shadow-md transition-all" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-[18px]">check_circle</span><span>Simpan Perubahan</span></a>
</div>
</aside>
</div></main></div>

</body></html>