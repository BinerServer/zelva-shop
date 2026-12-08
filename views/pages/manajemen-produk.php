<?php
// Zelva Shop — Manajemen Produk & Inventaris (/halaman/manajemen-produk)
// Layar export Google Stitch "TokoSegar" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="brand-color-overrides">body, .bg-surface, main { background-color: #FFF8E1 !important; }
.bg-surface-container, .bg-surface-container-low, .bg-surface-container-high, .bg-surface-container-highest { background-color: #FFF1D6 !important; }
.bg-surface-container-low\/40, .bg-surface-container-low\/50 { background-color: #FFF5E6 !important; }
aside, .bg-\[\#0D2B23\] { background-color: #7A3E00 !important; color: #FFFFFF !important; }
.text-primary, .text-emerald-600, .text-green-600, .group-hover\:text-primary:hover, .text-primary-fixed { color: #E67E00 !important; }
.bg-primary, .bg-primary-container, button.bg-primary, .peer-checked\:bg-primary-container, input:checked + div { background-color: #FFB81C !important; color: #7A3E00 !important; }
.peer:checked ~ div, .peer-checked\:bg-primary-container { background-color: #FFB81C !important; }
.bg-primary-fixed\/40, .bg-primary\/10, .bg-primary\/5, .bg-tertiary-container\/10, .bg-secondary-container { background-color: #FFE6A3 !important; color: #7A3E00 !important; }
.text-on-secondary-fixed, .text-tertiary, .text-on-secondary-container { color: #7A3E00 !important; }
input[type="checkbox"], .accent-primary-container { accent-color: #FFB81C !important; }
[style*="#0e7c66"], .focus\:shadow-\[0_0_0_2px_\#0e7c66\], .focus\:shadow-\[0_0_0_1\.5px_\#0e7c66\] { outline-color: #FFB81C !important; box-shadow: 0 0 0 2px #FFB81C !important; }
.bg-primary.h-full { background-color: #FFB81C !important; }
.bg-primary-container\/10 { background-color: #FFE6A3 !important; color: #7A3E00 !important; }
.text-primary-fixed-dim, .text-tertiary-fixed-dim { color: #A05A00 !important; }
tr.bg-surface-container-low\/40 { background-color: #FFF5E6 !important; }
.border-surface-container-high { border-color: #FFE0A3 !important; }</style></head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225) !important;"><aside id="admin-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 hidden lg:flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-produk" href="/halaman/manajemen-produk" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Hub Segar Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" aria-hidden="true"></div><div class="pl-0 lg:pl-64"><header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="admin-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="lg:hidden shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Pusat Pengelolaan Mitra</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface" style="background-color: rgb(255, 248, 225) !important;"><div class="flex flex-col w-full p-space-md lg:p-margin space-y-space-lg">
<!-- Header & Page Meta Strip -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex flex-col space-y-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold bg-primary-container/10 px-space-sm py-0.5 rounded-full">Katalog &amp; Inventaris</span>
<span class="text-outline text-body-sm">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pembaruan Stok Real-time</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Daftar Produk &amp; Inventaris</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Kelola katalog komoditas pangan segar, harga harian, kuota stok gudang, dan status ketersediaan di seluruh mitra hub.
      </p>
</div>
<!-- Main Global Actions -->
<div class="flex items-center gap-space-sm flex-wrap self-start lg:self-center">
<button class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>Ekspor Data (Excel/CSV)</span>
</button>
<a href="/halaman/tambah-produk" data-path="admin-tambah-produk" class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary transition-all" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;"><span class="material-symbols-outlined text-[20px]">add</span><span>Tambah Produk Baru</span></a>
</div>
</div>
<!-- KPI Metric Summary Strip -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-sm text-body-sm text-outline">Total Katalog SKU</span>
<div class="flex items-baseline gap-space-xs mt-1">
<span class="font-headline-md text-headline-md text-on-surface font-extrabold tracking-tight">1.248</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">SKU</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-body-lg">inventory_2</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-sm text-body-sm text-outline">Produk Aktif Siap Jual</span>
<div class="flex items-baseline gap-space-xs mt-1">
<span class="font-headline-md text-headline-md text-primary font-extrabold tracking-tight">1.180</span>
<span class="font-label-sm text-label-sm text-primary font-semibold bg-primary/10 px-1.5 py-0.5 rounded">94.5%</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-body-lg">check_circle</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-sm text-body-sm text-outline">Stok Kritis / Menipis</span>
<div class="flex items-baseline gap-space-xs mt-1">
<span class="font-headline-md text-headline-md text-error font-extrabold tracking-tight">24</span>
<span class="font-label-sm text-label-sm text-error bg-error-container/60 px-1.5 py-0.5 rounded font-bold">Perlu Restock</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-error-container/40 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-body-lg">emergency</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-body-sm text-body-sm text-outline">Produk Nonaktif</span>
<div class="flex items-baseline gap-space-xs mt-1">
<span class="font-headline-md text-headline-md text-on-surface-variant font-extrabold tracking-tight">44</span>
<span class="font-label-sm text-label-sm text-outline bg-surface-container px-1.5 py-0.5 rounded">Arsip</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-body-lg">visibility_off</span>
</div>
</div>
</div>
<!-- Filter, Search & Bulk Actions Toolbar -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-md">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<!-- Search Input -->
<div class="relative flex-1 max-w-xl">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-body-lg">search</span>
<input class="w-full bg-surface-container-low pl-10 pr-4 py-2.5 rounded-lg text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#0e7c66] transition-all" placeholder="Cari nama produk, SKU, varian, atau pemasok..." type="text">
</div>
<!-- Quick Filter Pills / Dropdowns -->
<div class="flex items-center gap-space-xs flex-wrap">
<!-- Category Filter -->
<div class="relative">
<select class="appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md py-2.5 pl-3.5 pr-8 rounded-lg cursor-pointer focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_1.5px_#0e7c66]">
<option>Semua Kategori</option>
<option>Sayuran Organik</option>
<option>Buah Segar</option>
<option>Daging &amp; Unggas</option>
<option>Seafood Segar</option>
<option>Bumbu Dapur &amp; Beras</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[18px]">keyboard_arrow_down</span>
</div>
<!-- Stock Status Filter -->
<div class="relative">
<select class="appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md py-2.5 pl-3.5 pr-8 rounded-lg cursor-pointer focus:outline-none">
<option>Semua Stok</option>
<option>Tersedia (&gt;50kg)</option>
<option>Menipis (&lt;10kg)</option>
<option>Habis (0 unit)</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[18px]">keyboard_arrow_down</span>
</div>
<!-- Visibility Filter -->
<div class="relative">
<select class="appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md py-2.5 pl-3.5 pr-8 rounded-lg cursor-pointer focus:outline-none">
<option>Semua Status</option>
<option>Aktif (Live)</option>
<option>Nonaktif (Draft)</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[18px]">keyboard_arrow_down</span>
</div>
<button class="p-2.5 bg-surface-container-low hover:bg-surface-container text-on-surface-variant rounded-lg transition-colors" title="Reset Filter">
<span class="material-symbols-outlined text-[18px]">restart_alt</span>
</button>
</div>
</div>
<!-- Active Selection & Bulk Action Bar (Visible / Highlighted State) -->
<div class="bg-primary/5 rounded-lg px-space-md py-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<span class="w-6 h-6 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm flex items-center justify-center font-bold">3</span>
<span class="font-label-lg text-label-lg text-primary font-bold">Produk dipilih untuk tindakan serentak</span>
<span class="hidden md:inline font-body-sm text-body-sm text-outline">| Kategori Buah Segar &amp; Sayuran</span>
</div>
<div class="flex items-center gap-space-xs flex-wrap">
<button class="inline-flex items-center gap-1 bg-surface-container-lowest hover:bg-surface text-on-surface font-label-md text-label-md px-3 py-1.5 rounded-lg shadow-sm transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">toggle_on</span>
<span>Ubah Status Cepat</span>
</button>
<button class="inline-flex items-center gap-1 bg-surface-container-lowest hover:bg-surface text-on-surface font-label-md text-label-md px-3 py-1.5 rounded-lg shadow-sm transition-colors">
<span class="material-symbols-outlined text-[16px] text-tertiary">edit_note</span>
<span>Perbarui Stok Masal</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="inline-flex items-center gap-1 bg-error-container/40 hover:bg-error-container text-error font-label-md text-label-md px-3 py-1.5 rounded-lg transition-colors"><span class="material-symbols-outlined text-[16px]">delete</span><span>Hapus Terpilih</span></a>
</div>
</div>
</div>
<!-- Primary High-Density Product Data Table Container -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto w-full">
<table class="w-full text-left border-collapse">
<!-- Table Sticky-like Header -->
<thead class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md border-b-0">
<tr>
<th class="p-space-md w-10 text-center">
<input checked="" class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</th>
<th class="py-space-md px-space-xs w-16">Foto</th>
<th class="p-space-md">Nama Produk &amp; Spesifikasi</th>
<th class="p-space-md">SKU</th>
<th class="p-space-md">Kategori</th>
<th class="p-space-md">Harga Retail</th>
<th class="p-space-md">Ketersediaan Stok</th>
<th class="p-space-md text-center">Status</th>
<th class="p-space-md text-right">Aksi</th>
</tr>
</thead>
<!-- Table Body Rows -->
<tbody class="divide-y-0 text-body-md text-on-surface font-body-md">
<!-- Row 1: Alpukat (Checked) -->
<tr class="bg-surface-container-low/40 hover:bg-surface-container transition-colors group">
<td class="p-space-md text-center">
<input checked="" class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Close up shot of fresh organic ripe Probolinggo butter avocados sliced open showing creamy yellow flesh and large seed, soft studio lighting, pristine clean grocery commerce photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWWt-NB6HNEG-mmcdPkEfZzt0JOngP8ACk4nx3SxaCoEIaBA0mw73yCPaLdNscmt4D-U6cbWPvq4SD_lOsFph_RZksotxquBuTS7ojjta6fCkJNcdfshDIHcKUb8gLjoQO50ly67epqCHi33UASzkXdeOfaE6uYDm12_NL0aMovCIRNwaExx6oym7Pin_3ZOsyn1h9-VbDDuCvx1hBMLod4Hc5k9LURX92t3S-0QmJ">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Alpukat Mentega Super Probolinggo</span>
<span class="font-body-sm text-body-sm text-outline">Organik, Grade A Super • Matang Pohon 90%</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-AVO-01</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-tertiary-container/10 text-tertiary font-bold">
                Buah Segar
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 38.500</span>
<span class="font-body-sm text-body-sm text-outline">per kg</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-on-surface">48 kg</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold bg-primary-fixed/40 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    Stok Aman
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 78%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-primary font-bold mt-0.5">Aktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
<!-- Row 2: Brokoli (Checked, Critical Stock Warning) -->
<tr class="bg-surface-container-low/40 hover:bg-surface-container transition-colors group">
<td class="p-space-md text-center">
<input checked="" class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Vibrant green organic hydroponic broccoli florets with morning water droplets on clean minimalist white surface, natural daylight, fresh crisp texture grocery commercial standard" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNp-fV1i9cD92us1leUPBhziEvIbBR88hhkzwt2ON2sCUe_oUPutlyhbiBgicpC1BuKT7aEEUlLA2M7IiHl5T-tuUpcpYsvOOFLGQz8uRxQaYjAIzYOMEBLVBep2PUC83KbcsC2dw0WP7NchRwKmpESaTZJTZYhdNj9xVejCZE4M_HiBR3XpCDsb6tNIQs6dRBdQf9LPPFFc_8GJHglcD4gTBJs2NjwbbA8XQSTxNq">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Brokoli Hidroponik Lembang</span>
<span class="font-body-sm text-body-sm text-outline">Tanpa Pestisida • Segar Panen Subuh</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-BRO-04</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-primary/10 text-primary font-bold">
                Sayuran Organik
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 24.000</span>
<span class="font-body-sm text-body-sm text-outline">per 500g</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-error">4 kg</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-error font-bold bg-error-container/60 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                    Kritis: &lt; 10 kg
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 15%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-primary font-bold mt-0.5">Aktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
<!-- Row 3: Salmon (Checked) -->
<tr class="bg-surface-container-low/40 hover:bg-surface-container transition-colors group">
<td class="p-space-md text-center">
<input checked="" class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Raw premium Norwegian salmon fillet Sashimi grade showing distinct white marbling lines on crushed culinary ice bed, top-down clean studio light food photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWg2jbIjHIZrDM54zgfgCGOhqwndn7pcMwIhbMNJC4ifNpkqGxP0AILcgayifg89imLCZvIpN0woJ5I9_fxv0ZuZ1YymC0n7UFFvkt81MMDO_cfb-0ntSwCxd9lSAGPXA-b29ICJPWoDFTg0wz5L2VMLXTUbabvdNmwofQO_MhR4Y1z7Brom49TJ6qZZpAS3xv-CeDO7nAwRSNbR9Tr1HsBiyQwPQIDF7-jKm-5jN-">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Salmon Fillet Sashimi Grade</span>
<span class="font-body-sm text-body-sm text-outline">Norwegia Fresh Air-flown • Vacuum Pack</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-SAL-12</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-secondary-container text-on-secondary-fixed font-bold">
                Seafood Segar
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 115.000</span>
<span class="font-body-sm text-body-sm text-outline">per 350g</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-on-surface">32 pack</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold bg-primary-fixed/40 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    Stok Aman
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 60%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-primary font-bold mt-0.5">Aktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
<!-- Row 4: Wagyu Beef (Low Stock Alert) -->
<tr class="hover:bg-surface-container transition-colors group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Exquisite Japanese Miyazaki Wagyu Beef A5 slice with intricate snowflake marbling presented on dark slate tray, luxury meat butcher commercial shot" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZy_9UJqn4pRZJCk0LnpiKA_cpW9x8y3_QQ2o3Qo-Ul44eiGhKDs7HFtH3H9jH_oOdAzsxuEynDYS3vLNzb43HKjR8F2WAvuNkft8hALFo6mHp3OYosKY0u-dAWr64RKxrWst0BBglWFYMm2qI6MR81wPh-waTm-5dtQf9PqTk3lc6P2xJklm0eKwyw7ZeN_B9r21D879tfPGf-QEaDnfMtF5XGxkWSUACOyu2cWMu">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Daging Wagyu Slice A5</span>
<span class="font-body-sm text-body-sm text-outline">Imported Miyazaki Halal Certified</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-WGY-08</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-tertiary-container/10 text-tertiary-fixed-dim font-bold">
                Daging &amp; Unggas
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 185.000</span>
<span class="font-body-sm text-body-sm text-outline">per 250g</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-tertiary">7 pack</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-tertiary-container font-semibold bg-tertiary-fixed/40 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                    Sisa Sedikit
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-tertiary-container h-full rounded-full" style="width: 25%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-primary font-bold mt-0.5">Aktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
<!-- Row 5: Bayam Hijau (Out of Stock / Target for Deletion) -->
<tr class="hover:bg-surface-container transition-colors group bg-error/5">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Bundle of crisp organic spinach tied with biodegradable natural twine on light surface, deep emerald green leaves, authentic Indonesian local produce photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUDQueg5l85RYUlo7g5H8GK5vP8KROIqsMdP6zLKPG_jYPlQ-Y-9gSMjaBK2EIqy7HiFmn5KWPENwm8xFeyncyezwdlKmCVInF2421NgJzog22IUz4zxn8QusHEROrGhBa5I8Glh_0I3PfJ844Amr7W_kTmW5qK6wcTTGFum5BIig5ARSEcUo4dh6bhMQSqJFXerMV8GK8qzuU2evgyencmNqbn-Ou-tcUw56-mYW_">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Bayam Hijau Organik Bogor</span>
<span class="font-body-sm text-body-sm text-outline">Petani Mitra Cisarua • Bebas Kimia</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-BAY-02</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-primary/10 text-primary font-bold">
                Sayuran Organik
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Rp 8.500</span>
<span class="font-body-sm text-body-sm text-outline">per ikat</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-error">0 ikat</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-error font-bold bg-error-container/60 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                    Stok Habis
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 0%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-outline mt-0.5">Nonaktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
<!-- Row 6: Beras Pandan Wangi (Safe Large Stock) -->
<tr class="hover:bg-surface-container transition-colors group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded accent-primary-container cursor-pointer" type="checkbox">
</td>
<td class="py-space-md px-space-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Premium organic aromatic Cianjur Pandan Wangi rice grains in a modern burlap sack packaging, warm ambient lighting, top grade rice quality close up" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZyew4UhMv0ORIi54HyhkgVkxVXicIkFcdhzeVlRjsoRYjcHxOFfU6rgD_qZTp8ckiV4GdVg5ODycrte-ujKOgM0FH9yP4N0fzVjKNXAUEycWDENSIwg7k2bkGGXMvKCSqHlJe3VCGI_11nfKu9rTW8VAb9MNvQWxXmxGR0OBzc4am5zdyTvu71LjHv3N9IhF3Ag5HMhDDa0koCga-XppJSLQlUXI80badDYmtzwjt">
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold group-hover:text-primary transition-colors">Beras Pandan Wangi Cianjur 5kg</span>
<span class="font-body-sm text-body-sm text-outline">Kemasan Zak Higienis • Pulen &amp; Harum</span>
</div>
</td>
<td class="p-space-md">
<span class="font-mono text-label-md bg-surface-container px-2 py-1 rounded text-on-surface-variant font-medium">SKU-BER-01</span>
</td>
<td class="p-space-md">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-container text-on-surface font-bold">
                Bumbu &amp; Beras
              </span>
</td>
<td class="p-space-md">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 98.000</span>
<span class="font-body-sm text-body-sm text-outline">per zak 5kg</span>
</div>
</td>
<td class="p-space-md">
<div class="flex flex-col space-y-1">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-on-surface">120 zak</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold bg-primary-fixed/40 px-2 py-0.5 rounded-full">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    Stok Aman
                  </span>
</div>
<div class="w-28 bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 90%"></div>
</div>
</div>
</td>
<td class="p-space-md text-center">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<span class="block font-label-sm text-label-sm text-primary font-bold mt-0.5">Aktif</span>
</td>
<td class="p-space-md text-right">
<div class="flex items-center justify-end gap-1">
<a href="/halaman/edit-produk" data-path="admin-edit-produk" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex items-center justify-center" title="Ubah Produk"><span class="material-symbols-outlined text-[18px]">edit</span></a>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Duplikasi SKU">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/40 rounded-lg transition-colors inline-flex items-center justify-center" title="Hapus Produk"><span class="material-symbols-outlined text-[18px]">delete</span></a>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination & Page Size Control Footer -->
<div class="px-space-md py-space-sm bg-surface-container-low/50 flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<span class="font-body-sm text-body-sm text-outline">
          Menampilkan <span class="font-bold text-on-surface">1 - 6</span> dari <span class="font-bold text-on-surface">1.248</span> produk
        </span>
<div class="flex items-center gap-space-xs">
<span class="font-body-sm text-body-sm text-outline">Tampilkan:</span>
<select class="bg-surface-container-lowest border-0 rounded font-label-sm text-label-sm text-on-surface px-2 py-1 cursor-pointer focus:outline-none">
<option>10 per halaman</option>
<option>25 per halaman</option>
<option>50 per halaman</option>
</select>
</div>
</div>
<!-- Pagination Buttons -->
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-outline hover:text-on-surface font-label-md text-label-md flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
<span>Sebelumnya</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-bold flex items-center justify-center shadow-sm">
          1
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors">
          2
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors">
          3
        </button>
<span class="px-1 text-outline font-label-md text-label-md">...</span>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors">
          125
        </button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center gap-1 transition-colors">
<span>Berikutnya</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Delete Confirmation Modal Component (Clear Overlay Presentation) -->
<div class="relative rounded-2xl bg-surface-container-low p-space-lg shadow-xl overflow-hidden mt-space-md">
<div class="absolute -right-12 -bottom-12 w-64 h-64 bg-error-container/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg relative z-10">
<div class="flex items-start gap-space-md max-w-2xl">
<div class="w-12 h-12 rounded-xl bg-error-container text-error flex items-center justify-center flex-shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[28px]">warning</span>
</div>
<div class="flex flex-col space-y-space-xs">
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Modal Konfirmasi: Hapus Produk Ini?</h2>
<span class="font-label-sm text-label-sm uppercase bg-error/10 text-error px-2 py-0.5 rounded font-bold">Tindakan Permanen</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Apakah Anda yakin ingin menghapus produk <strong class="text-on-surface font-bold">"Bayam Hijau Organik Bogor (SKU-BAY-02)"</strong>? 
            Tindakan ini akan mencabut produk dari etalase storefront konsumen dan membatalkan pesanan berjalan yang belum diproses.
          </p>
</div>
</div>
<!-- Item Preview Card & Confirmation Actions -->
<div class="w-full lg:w-auto flex flex-col sm:flex-row items-stretch sm:items-center gap-space-md">
<div class="bg-surface-container-lowest p-space-sm rounded-xl flex items-center gap-space-sm shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Micro thumbnail of tied fresh spinach bundle for deletion preview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA63zWZx5tUsvQbAaZ1R7o2Z4wPJ38o6KSRrD-tNV4WuA0ftYWHi_ABGvIKNqVkoio-URBPp2BmmWLI1OyUUxvbWK3seavx1NIhL2Xz0_SgbyC8LiNkVvbaRDwR8DN7YV9BFjjXrYYmc6bSPZw46kO-pmmheZlAxootban1dzWAhHsqZoCGGMb8A6O1yjSEJrqT0AudXBIG-1jQga4J9aQXK1s29h2fiWhCnoB1kmlf">
</div>
<div class="flex flex-col pr-space-md">
<span class="font-label-md text-label-md text-on-surface font-bold">SKU-BAY-02</span>
<span class="font-body-sm text-body-sm text-error font-semibold">Stok Habis (0 ikat)</span>
</div>
</div>
<div class="flex items-center gap-space-sm">
<button class="flex-1 sm:flex-none px-space-md py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-colors">
            Batal
          </button>
<a href="/halaman/konfirmasi-hapus" data-path="admin-konfirmasi-hapus" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-error text-on-error font-label-lg text-label-lg shadow-md hover:bg-error/90 transition-all font-bold"><span class="material-symbols-outlined text-[18px]">delete_forever</span><span>Ya, Hapus Produk</span></a>
</div>
</div>
</div>
</div>
</div></main></div>









<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.002 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.256.59 4.458 1.71 6.4L3.2 28.8l6.554-1.718A12.74 12.74 0 0 0 16.002 28.8c7.06 0 12.8-5.74 12.8-12.8s-5.74-12.8-12.8-12.8zm0 23.36a10.52 10.52 0 0 1-5.37-1.47l-.386-.23-3.89 1.02 1.04-3.79-.25-.398A10.52 10.52 0 0 1 5.442 16c0-5.82 4.74-10.56 10.56-10.56 5.82 0 10.56 4.74 10.56 10.56 0 5.82-4.74 10.56-10.56 10.56zm5.79-7.91c-.317-.16-1.876-.926-2.167-1.032-.29-.106-.502-.16-.713.16-.21.317-.818 1.032-1.003 1.243-.185.21-.37.238-.687.08-.317-.16-1.338-.493-2.548-1.572-.942-.84-1.578-1.878-1.763-2.195-.185-.317-.02-.488.138-.646.143-.142.317-.37.475-.555.16-.185.212-.317.317-.528.106-.212.053-.397-.026-.555-.08-.16-.713-1.72-.977-2.354-.257-.618-.52-.534-.713-.544h-.608c-.212 0-.555.08-.845.397-.29.317-1.11 1.084-1.11 2.644s1.136 3.067 1.295 3.278c.158.212 2.236 3.414 5.417 4.787.756.327 1.347.522 1.807.668.76.242 1.452.208 1.998.126.61-.09 1.876-.767 2.14-1.508.264-.74.264-1.375.185-1.508-.08-.132-.29-.212-.608-.37z"></path></svg></a><script>
(function(){var btn=document.getElementById('admin-menu-btn');var aside=document.getElementById('admin-sidebar');var back=document.getElementById('admin-sidebar-backdrop');if(!btn||!aside||!back){return;}function setOpen(open){aside.classList.toggle('hidden',!open);aside.classList.toggle('flex',open);back.classList.toggle('hidden',!open);btn.setAttribute('aria-expanded',open?'true':'false');}btn.addEventListener('click',function(){setOpen(aside.classList.contains('hidden'));});back.addEventListener('click',function(){setOpen(false);});aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setOpen(false);});});})();
</script></body></html>