<?php
// Zelva Shop — Manajemen Pelanggan (/halaman/manajemen-pelanggan)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html class="light" lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;0,800;1,400&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}}
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"on-primary":"#ffffff","primary-container":"#0e7c66","surface-bright":"#f3fcf5","on-surface-variant":"#3e4945","secondary-container":"#d5e3df","surface-container-high":"#e2eae4","outline":"#6e7a75","error-container":"#ffdad6","on-tertiary-fixed":"#2a1800","primary-fixed-dim":"#7bd7bd","secondary":"#54615e","on-primary-fixed-variant":"#005141","on-secondary-fixed":"#121e1c","error":"#ba1a1a","on-primary-container":"#bcffe9","inverse-surface":"#2a322e","surface":"#f3fcf5","background":"#f3fcf5","on-surface":"#151d19","on-secondary":"#ffffff","surface-container-highest":"#dce5de","outline-variant":"#bdc9c4","surface-container-low":"#edf6ef","inverse-primary":"#7bd7bd","surface-tint":"#006b57","on-error":"#ffffff","on-secondary-fixed-variant":"#3d4947","on-background":"#151d19","secondary-fixed-dim":"#bcc9c6","surface-variant":"#dce5de","surface-container":"#e7f0e9","inverse-on-surface":"#eaf3ec","on-error-container":"#93000a","on-tertiary-fixed-variant":"#643f00","on-secondary-container":"#586562","primary-fixed":"#97f4d9","on-primary-fixed":"#002019","tertiary-container":"#996200","surface-dim":"#d3dcd6","surface-container-lowest":"#ffffff","tertiary-fixed-dim":"#ffb959","tertiary-fixed":"#ffddb6","primary":"#00614f","tertiary":"#784c00","on-tertiary-container":"#ffefdf","on-tertiary":"#ffffff","secondary-fixed":"#d8e5e2"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"space-xs":"0.25rem","gutter-mobile":"0.75rem","space-md":"1rem","space-xl":"2rem","margin":"2rem","gutter":"1.25rem","space-lg":"1.5rem","margin-mobile":"1rem","space-sm":"0.5rem"},"fontFamily":{"headline-lg-mobile":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"]},"fontSize":{"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"700"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.03em","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.02em","fontWeight":"700"}],"body-lg":["16px",{"lineHeight":"24px","fontWeight":"400"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"body-md":["14px",{"lineHeight":"20px","fontWeight":"400"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"headline-sm":["18px",{"lineHeight":"24px","fontWeight":"600"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","letterSpacing":"-0.01em","fontWeight":"800"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"800"}],"headline-md":["22px",{"lineHeight":"28px","fontWeight":"700"}]}}}};</script><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-family: &quot;Plus Jakarta Sans&quot;, sans-serif;"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Manajemen Pelanggan</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface px-space-xl py-space-lg" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full gap-space-lg">
<!-- Top Navigation & Action Strip -->
<div class="flex flex-col xl:flex-row xl:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm uppercase tracking-wider"><a class="hover:text-primary transition-colors cursor-pointer" href="/halaman/admin">Zelva Shop Admin</a><span class="material-symbols-outlined text-[14px]">chevron_right</span><span>Pelanggan</span><span class="material-symbols-outlined text-[14px]">chevron_right</span><span class="text-primary font-bold">Manajemen Pelanggan</span></div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight" style="font-family: &quot;Baloo 2&quot;, cursive, sans-serif; color: rgb(122, 62, 0);">Manajemen &amp; Analisis Pelanggan</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">Kelola data konsumen setia, segmentasi loyalitas, riwayat transaksi, dan keamanan akun Zelva Shop secara terpadu.</p>
</div>
<!-- Quick Action Bar -->
<div class="flex items-center gap-space-sm min-w-0 overflow-x-auto max-w-full">
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface-container-low transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>Unduh Data (.CSV)</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-secondary-container text-on-secondary-container font-label-lg text-label-lg hover:bg-secondary-fixed-dim transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">campaign</span>
<span>Broadcast Promosi</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary-container transition-all" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(230, 157, 0);">
<span class="material-symbols-outlined text-[18px]">person_add</span>
<span>+ Pelanggan Baru</span>
</button>
</div>
</div>
<!-- Key Metrics Strip -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Stat 1 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Total Pelanggan Terdaftar</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">groups</span>
</div>
</div>
<div class="mt-space-sm">
<div class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">14.820</div>
<div class="flex items-center gap-1.5 mt-1">
<span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">trending_up</span> +12.4%
          </span>
<span class="font-body-sm text-body-sm text-outline">dibanding bulan lalu</span>
</div>
</div>
</div>
<!-- Stat 2 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Pelanggan Baru (Mei)</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">person_add_alt</span>
</div>
</div>
<div class="mt-space-sm">
<div class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">1.245</div>
<div class="flex items-center gap-1.5 mt-1">
<span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
            +380 minggu ini
          </span>
<span class="font-body-sm text-body-sm text-outline">target 1.500</span>
</div>
</div>
</div>
<!-- Stat 3 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Pelanggan Aktif (30 Hari)</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
</div>
</div>
<div class="mt-space-sm">
<div class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">9.480</div>
<div class="flex items-center gap-1.5 mt-1">
<span class="font-label-sm text-label-sm font-semibold text-primary">64.0% Retensi</span>
<span class="font-body-sm text-body-sm text-outline">• Frekuensi beli tinggi</span>
</div>
</div>
</div>
<!-- Stat 4 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Rata-rata Belanja (AOV)</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">shopping_bag</span>
</div>
</div>
<div class="mt-space-sm">
<div class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Rp 185.500</div>
<div class="flex items-center gap-1.5 mt-1">
<span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
            Gold &amp; Silver Tier Dominan
          </span>
</div>
</div>
</div>
</div>
<!-- Master-Detail 2-Column Split -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: Customer Table (~58% -> lg:col-span-7) -->
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 229, 189);">
<!-- Search and Quick Pills -->
<div class="flex flex-col md:flex-row gap-space-sm justify-between items-stretch md:items-center">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-outline">search</span>
<input class="w-full pl-9 pr-3 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest shadow-[0_1px_4px_rgba(0,0,0,0.03)]" placeholder="Cari nama, email, No. HP, atau ID..." type="text">
</div>
<div class="flex items-center gap-space-xs shrink-0">
<div class="relative inline-block text-left">
<button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">filter_list</span>
<span>Semua Tier</span>
<span class="material-symbols-outlined text-[14px]">expand_more</span>
</button>
</div>
<div class="relative inline-block text-left">
<button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">sort</span>
<span>Belanja Terbanyak</span>
<span class="material-symbols-outlined text-[14px]">expand_more</span>
</button>
</div>
</div>
</div>
<!-- Filter Status Quick Tabs -->
<div class="flex items-center gap-1.5 overflow-x-auto pb-1">
<button class="px-3 py-1 rounded-full bg-primary text-on-primary font-label-sm text-label-sm shadow-sm whitespace-nowrap">Semua (14.820)</button>
<button class="px-3 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high whitespace-nowrap">Aktif (13.910)</button>
<button class="px-3 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high whitespace-nowrap">VIP / Gold (890)</button>
<button class="px-3 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high whitespace-nowrap">Diblokir (142)</button>
</div>
<!-- Customer Data Table -->
<div class="overflow-x-auto -mx-space-md">
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-3 pl-4 pr-2 w-8" scope="col">
<input class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</th>
<th class="py-3 px-3" scope="col">Pelanggan</th>
<th class="py-3 px-3" scope="col">Kontak</th>
<th class="py-3 px-3 text-right" scope="col">Total Belanja</th>
<th class="py-3 px-3 text-center" scope="col">Pesanan</th>
<th class="py-3 px-3" scope="col">Status</th>
<th class="py-3 pr-4 pl-2 text-center" scope="col">Aksi</th>
</tr>
</thead>
<tbody class="divide-y-0">
<!-- Row 1: SELECTED ACTIVE ITEM -->
<tr class="bg-surface-container-low/70 hover:bg-surface-container transition-colors cursor-pointer relative">
<td class="py-3.5 pl-4 pr-2">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-primary rounded-r"></div>
<input checked="" class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-label-lg font-bold shrink-0">
                      RK
                    </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Ibu Ratna Kusuma</span>
<span class="inline-flex px-1.5 py-0.2 rounded bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-[10px] font-bold">GOLD</span>
</div>
<span class="font-label-sm text-label-sm text-outline">#CUS-88219</span>
</div>
</div>
</td>
<td class="py-3.5 px-3">
<div class="flex flex-col">
<span class="text-on-surface truncate">ratna.kusuma@gmail.com</span>
<span class="text-outline text-[11px]">+62 812-8921-9920</span>
</div>
</td>
<td class="py-3.5 px-3 text-right font-semibold text-primary whitespace-nowrap">
                  Rp 14.850.000
                </td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">28</span>
</td>
<td class="py-3.5 px-3">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold whitespace-nowrap">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Aktif
                  </span>
</td>
<td class="py-3.5 pr-4 pl-2 text-center">
<button class="p-1 rounded text-primary hover:bg-primary-fixed transition-colors" title="Buka Detail">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
<td class="py-3.5 pl-4 pr-2">
<input class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-secondary-container text-secondary flex items-center justify-center font-label-lg font-bold shrink-0">
                      HW
                    </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Hendra Wijaya</span>
<span class="inline-flex px-1.5 py-0.2 rounded bg-surface-container-high text-secondary font-label-sm text-[10px] font-bold">SILVER</span>
</div>
<span class="font-label-sm text-label-sm text-outline">#CUS-88102</span>
</div>
</div>
</td>
<td class="py-3.5 px-3">
<div class="flex flex-col">
<span class="text-on-surface truncate">hendra.w@yahoo.com</span>
<span class="text-outline text-[11px]">+62 811-9234-8811</span>
</div>
</td>
<td class="py-3.5 px-3 text-right font-semibold text-on-surface whitespace-nowrap">
                  Rp 8.420.000
                </td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">16</span>
</td>
<td class="py-3.5 px-3">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold whitespace-nowrap">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Aktif
                  </span>
</td>
<td class="py-3.5 pr-4 pl-2 text-center">
<button class="p-1 rounded text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
<td class="py-3.5 pl-4 pr-2">
<input class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-surface-container text-on-surface flex items-center justify-center font-label-lg font-bold shrink-0">
                      SA
                    </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Siska Amelia</span>
<span class="inline-flex px-1.5 py-0.2 rounded bg-surface-container text-outline font-label-sm text-[10px] font-bold">REGULAR</span>
</div>
<span class="font-label-sm text-label-sm text-outline">#CUS-87941</span>
</div>
</div>
</td>
<td class="py-3.5 px-3">
<div class="flex flex-col">
<span class="text-on-surface truncate">siska.amelia@outlook.com</span>
<span class="text-outline text-[11px]">+62 856-7788-1290</span>
</div>
</td>
<td class="py-3.5 px-3 text-right font-semibold text-on-surface whitespace-nowrap">
                  Rp 3.150.000
                </td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">9</span>
</td>
<td class="py-3.5 px-3">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold whitespace-nowrap">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Aktif
                  </span>
</td>
<td class="py-3.5 pr-4 pl-2 text-center">
<button class="p-1 rounded text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
<td class="py-3.5 pl-4 pr-2">
<input class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-secondary-container text-secondary flex items-center justify-center font-label-lg font-bold shrink-0">
                      DL
                    </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Diana Lestari</span>
<span class="inline-flex px-1.5 py-0.2 rounded bg-surface-container-high text-secondary font-label-sm text-[10px] font-bold">SILVER</span>
</div>
<span class="font-label-sm text-label-sm text-outline">#CUS-87610</span>
</div>
</div>
</td>
<td class="py-3.5 px-3">
<div class="flex flex-col">
<span class="text-on-surface truncate">diana.lestari@gmail.com</span>
<span class="text-outline text-[11px]">+62 813-4455-6677</span>
</div>
</td>
<td class="py-3.5 px-3 text-right font-semibold text-on-surface whitespace-nowrap">
                  Rp 6.780.000
                </td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">14</span>
</td>
<td class="py-3.5 px-3">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold whitespace-nowrap">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Aktif
                  </span>
</td>
<td class="py-3.5 pr-4 pl-2 text-center">
<button class="p-1 rounded text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 5: SUSPENDED -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer bg-error-container/20">
<td class="py-3.5 pl-4 pr-2">
<input class="w-4 h-4 rounded accent-primary cursor-pointer" type="checkbox">
</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-label-lg font-bold shrink-0">
                      JS
                    </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Joko Susanto</span>
<span class="inline-flex px-1.5 py-0.2 rounded bg-error-container text-on-error-container font-label-sm text-[10px] font-bold">SUSPENDED</span>
</div>
<span class="font-label-sm text-label-sm text-error">Aktivitas Mencurigakan</span>
</div>
</div>
</td>
<td class="py-3.5 px-3">
<div class="flex flex-col">
<span class="text-on-surface truncate">joko.susanto99@mail.com</span>
<span class="text-outline text-[11px]">+62 819-0012-3344</span>
</div>
</td>
<td class="py-3.5 px-3 text-right font-semibold text-on-surface whitespace-nowrap">
                  Rp 450.000
                </td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">2</span>
</td>
<td class="py-3.5 px-3">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold whitespace-nowrap">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span> Diblokir
                  </span>
</td>
<td class="py-3.5 pr-4 pl-2 text-center">
<button class="p-1 rounded text-outline hover:text-error transition-colors">
<span class="material-symbols-outlined text-[18px]">lock_reset</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm pt-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span>Menampilkan <b class="text-on-surface">1 - 5</b> dari 14.820 pelanggan</span>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-outline hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">3</button>
<span class="px-1 text-outline">...</span>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">297</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
<!-- RIGHT COLUMN: Customer Detail View (~42% -> lg:col-span-5) -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<!-- Detail Card Header -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 229, 189);">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold" style="font-family: &quot;Baloo 2&quot;, cursive, sans-serif; color: rgb(122, 62, 0);">Detail Pelanggan</span>
<span class="font-label-sm text-label-sm text-outline">#CUS-88219</span>
</div>
<div class="flex items-center gap-1">
<button class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container-low text-primary font-label-sm text-label-sm hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">print</span>
<span>Cetak Profil</span>
</button>
<button class="p-1 rounded text-outline hover:text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">open_in_full</span>
</button>
</div>
</div>
<!-- Section 1: Customer Profile Overview -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-16 h-16 rounded-full bg-primary-fixed text-primary flex items-center justify-center text-2xl font-bold shrink-0 shadow-sm">
              RK
            </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Ibu Ratna Kusuma</h3>
<span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-bold shrink-0">GOLD MEMBER</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">ratna.kusuma@gmail.com</span>
<div class="flex items-center gap-1.5 text-primary font-label-sm text-label-sm mt-0.5">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>+62 812-8921-9920 (WhatsApp Terverifikasi)</span>
</div>
</div>
</div>
<!-- Quick Metric Grid -->
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<div class="bg-surface-container-lowest p-space-sm rounded-lg flex flex-col">
<span class="font-label-sm text-label-sm text-outline">Total Transaksi</span>
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 14.850.000</span>
<span class="font-body-sm text-[11px] text-outline">28 pesanan selesai (0 retur)</span>
</div>
<div class="bg-surface-container-lowest p-space-sm rounded-lg flex flex-col">
<span class="font-label-sm text-label-sm text-outline">Rata-rata Order (AOV)</span>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Rp 530.350</span>
<span class="font-body-sm text-[11px] text-outline">Loyalitas 16 Bulan</span>
</div>
<div class="col-span-2 bg-surface-container-lowest p-space-sm rounded-lg flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px] text-primary">category</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline">Preferensi Kategori</span>
<span class="font-body-sm text-body-sm font-semibold text-on-surface">Fashion, Elektronik &amp; Rumah Tangga</span>
</div>
</div>
<span class="inline-flex px-2 py-1 rounded bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-bold">Top 5% Pembeli</span>
</div>
</div>
<!-- Merchant Admin Note -->
<div class="flex items-start gap-2 p-2.5 rounded-lg bg-surface-container-high/60 text-on-surface">
<span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5">sticky_note_2</span>
<div class="flex flex-col text-[12px] leading-tight">
<span class="font-semibold text-primary">Catatan Merchant:</span>
<span class="text-on-surface-variant mt-0.5">Pelanggan prioritas Hub Jaksel, rutin memesan paket produk. Selalu berikan packaging ekstra rapi.</span>
</div>
</div>
</div>
<!-- Section 2: Address List -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Daftar Alamat Pengiriman (2)</span>
</div>
<button class="text-primary font-label-sm text-label-sm font-semibold hover:underline" type="button">+ Tambah Alamat</button>
</div>
<!-- Address Card 1 (Utama) -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="inline-flex px-2 py-0.5 rounded bg-primary text-on-primary font-label-sm text-[10px] font-bold">ALAMAT UTAMA (RUMAH)</span>
<span class="font-label-sm text-label-sm text-outline">Penerima: Ibu Ratna Kusuma</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface leading-snug">
              Jl. Wijaya Timur Raya No. 42B, RT 04/RW 02, Kel. Melawai, Kec. Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12160
            </p>
<div class="flex items-center gap-1 text-[11px] text-outline">
<span class="material-symbols-outlined text-[14px] text-primary">info</span>
<span>Catatan Kurir: Pagar hitam 42B, titip ke satpam jika kosong.</span>
</div>
</div>
<!-- Address Card 2 (Kantor) -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-space-xs opacity-85">
<div class="flex items-center justify-between">
<span class="inline-flex px-2 py-0.5 rounded bg-surface-container-high text-on-surface font-label-sm text-[10px] font-bold">KANTOR</span>
<span class="font-label-sm text-label-sm text-outline">Penerima: Ibu Ratna (Office)</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface leading-snug">
              Gedung Menara Palma Lt. 14, Jl. HR Rasuna Said Blok X-2 Kav. 6, Kuningan Barat, Jakarta Selatan 12950
            </p>
</div>
</div>
<!-- Section 3: Recent Order History -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">receipt_long</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Riwayat Pesanan Terakhir</span>
</div>
<a class="text-primary font-label-sm text-label-sm font-semibold hover:underline flex items-center" href="/halaman/manajemen-pelanggan">
              Lihat Semua (28) <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
<div class="flex flex-col gap-space-xs">
<!-- Order 1 -->
<div class="p- space-xs p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between hover:bg-surface-container-high transition-colors">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94821</span>
<span class="text-outline text-[11px]">• 24 Mei 2024, 10:40 WIB</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">3 Item Baru (Headphone ANC, Sepatu Stealth Nitro)</span>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 248.500</span>
<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-[10px] font-bold">
                  Dipacking
                </span>
</div>
</div>
<!-- Order 2 -->
<div class="p- space-xs p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between hover:bg-surface-container-high transition-colors">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94110</span>
<span class="text-outline text-[11px]">• 18 Mei 2024, 08:15 WIB</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">5 Item (Jam Tangan Klasik, Tas Ransel Kulit)</span>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 612.000</span>
<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-[10px] font-bold">
                  Selesai
                </span>
</div>
</div>
<!-- Order 3 -->
<div class="p- space-xs p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between hover:bg-surface-container-high transition-colors">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-93802</span>
<span class="text-outline text-[11px]">• 02 Mei 2024, 07:05 WIB</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">2 Item (Kaos Polos Katun Premium, Power Bank 10000mAh)</span>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 175.000</span>
<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-[10px] font-bold">
                  Selesai
                </span>
</div>
</div>
</div>
</div>
<!-- Section 4: Danger Zone / Account Control -->
<div class="p-space-md rounded-xl bg-error-container/20 flex flex-col gap-space-sm mt-space-xs">
<div class="flex items-center gap-2 text-error">
<span class="material-symbols-outlined text-[20px]">security</span>
<span class="font-label-md text-label-md font-bold">Keamanan &amp; Kontrol Akun</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">Tindakan ini akan membatasi atau menonaktifkan kemampuan checkout dan login akun pelanggan pada aplikasi Zelva Shop.</p>
<div class="flex items-center gap-space-sm pt-space-xs">
<button class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-error text-on-error font-label-sm text-label-sm font-semibold hover:bg-on-error-container transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">block</span>
<span>Blokir Akun</span>
</button>
<button class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">lock_reset</span>
<span>Reset Sandi</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div></main></div>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;" class="w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] hover:bg-[#1EBE5D] hover:scale-[1.08] shadow-lg flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.002 2.667C8.638 2.667 2.667 8.638 2.667 16c0 2.352.615 4.648 1.783 6.673L2.667 29.333l6.817-1.788A13.28 13.28 0 0 0 16.002 29.333C23.364 29.333 29.333 23.362 29.333 16c0-7.362-5.969-13.333-13.331-13.333zm0 24.444a11.06 11.06 0 0 1-5.643-1.545l-.405-.24-4.197 1.101 1.121-4.091-.264-.42a11.06 11.06 0 0 1-1.695-5.916c0-6.122 4.982-11.104 11.105-11.104 6.122 0 11.104 4.982 11.104 11.104 0 6.122-4.982 11.111-11.126 11.111zm6.091-8.318c-.334-.167-1.975-.974-2.281-1.085-.306-.112-.528-.167-.751.167-.223.334-.862 1.085-1.057 1.308-.195.223-.39.25-.724.083-.334-.167-1.41-.52-2.685-1.657-.992-.885-1.662-1.978-1.857-2.312-.195-.334-.021-.515.146-.681.15-.15.334-.39.501-.584.167-.195.223-.334.334-.557.112-.223.056-.417-.028-.584-.083-.167-.751-1.809-1.029-2.477-.271-.651-.546-.563-.751-.573-.195-.01-.417-.012-.64-.012s-.584.083-.89.417c-.306.334-1.168 1.141-1.168 2.783s1.196 3.229 1.363 3.452c.167.223 2.353 3.593 5.701 5.039.796.344 1.418.549 1.902.703.8.254 1.528.218 2.104.132.642-.096 1.975-.807 2.253-1.587.278-.78.278-1.448.195-1.587-.083-.139-.306-.223-.64-.39z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>