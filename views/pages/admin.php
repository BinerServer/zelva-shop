<?php
// Zelva Shop — Admin Dashboard Lengkap (/halaman/admin)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="theme-override-gold-amber">
  body, main, header, .bg-surface {
    background-color: #FFF8E1 !important;
    color: #7A3E00 !important;
  }
  aside, .bg-\[\#0D2B23\] {
    background-color: #7A3E00 !important;
    color: #FFF8E1 !important;
  }
  aside nav a[aria-current="page"], aside nav a.bg-primary-container {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
    font-weight: 700 !important;
  }
  aside .text-primary-fixed {
    color: #FFDEAA !important;
  }
  aside .text-outline-variant {
    color: #FFDCC3 !important;
  }
  aside .bg-surface-container-high\/10 {
    background-color: rgba(255, 255, 255, 0.12) !important;
  }
  .text-primary, .text-surface-tint {
    color: #904D00 !important;
  }
  .bg-primary {
    background-color: #904D00 !important;
    color: #FFFFFF !important;
  }
  .bg-primary-container {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  .bg-primary-container\/15, .bg-primary-container\/20, .bg-primary\/10, .bg-primary-fixed\/40 {
    background-color: #FFF3D6 !important;
    color: #E67E00 !important;
  }
  /* Growth badges & positive stats */
  .bg-primary\/10.text-primary, .bg-primary\/10 span, div.text-primary.bg-primary\/10 {
    background-color: #FFF3D6 !important;
    color: #E67E00 !important;
  }
  /* Quick action buttons & main CTA buttons */
  a[href="/halaman/tambah-produk"], button.bg-primary, .inline-flex.bg-primary {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
    font-weight: 700 !important;
  }
  /* Chart lines, svg stroke, fills & progress indicators */
  svg line[stroke="#e2eae4"] {
    stroke: #FFE3D1 !important;
  }
  svg path[stroke="#00614f"], path[filter*="shadowGlow"] {
    stroke: #FF8F00 !important;
  }
  svg stop[stop-color="#00614f"] {
    stop-color: #FFB81C !important;
  }
  svg circle[stroke="#00614f"] {
    stroke: #FF8F00 !important;
  }
  svg circle[fill="#00614f"] {
    fill: #FF8F00 !important;
  }
  svg text[fill="#7bd7bd"] {
    fill: #FFB81C !important;
  }
  svg feDropShadow {
    flood-color: #FF8F00 !important;
  }
  .from-primary {
    --tw-gradient-from: #FF8F00 !important;
    --tw-gradient-to: rgb(255 143 0 / 0) !important;
    --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
  }
  .to-primary-fixed {
    --tw-gradient-to: #FFB81C !important;
  }
  .bg-primary.h-full.rounded-full {
    background-color: #FF8F00 !important;
  }
  .w-1\.5.h-1\.5.rounded-full.bg-primary, .w-2.h-2.rounded-full.bg-primary, .w-3.h-3.rounded-full.bg-primary {
    background-color: #FF8F00 !important;
  }
  .text-primary-fixed {
    color: #7A3E00 !important;
  }
/* Explicit no-green overrides */ .text-primary { color: #904D00 !important; } .bg-primary { background-color: #904D00 !important; } .text-primary-fixed { color: #7A3E00 !important; } .bg-secondary-container { background-color: #FFE082 !important; color: #7A3E00 !important; } .bg-secondary-container span { color: #7A3E00 !important; } .status-siap-dikirim { background-color: #FFE082 !important; color: #7A3E00 !important; } .status-selesai { background-color: #FFE082 !important; color: #7A3E00 !important; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-dashboard" href="/halaman/admin" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Dashboard</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full gap-space-xl p-margin max-w-[1400px] mx-auto">
<!-- Top Action & Overview Header -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold px-space-xs py-0.5 bg-primary-container/15 rounded" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">Live Data Feed</span>
<span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse" style="background-color: rgb(230, 126, 0) !important;"></span>
<span class="font-body-sm text-body-sm text-outline">Pembaruan 2 menit lalu</span>
</div>
<h1 class="font-headline-md text-headline-md text-on-surface" style="font-family: &quot;Baloo 2&quot;, sans-serif; color: rgb(122, 62, 0); font-weight: 800;">Ringkasan Bisnis &amp; Dashboard Penjualan</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pantau performa harian transaksi baru, pergerakan armada kurir, dan inventaris gudang regional.</p>
</div>
<div class="flex flex-wrap items-center gap-space-sm w-full lg:w-auto">
<!-- Date Filter Dropdown Trigger -->
<div class="relative inline-flex items-center bg-surface-container-low px-space-md py-2.5 rounded-lg text-on-surface cursor-pointer select-none">
<span class="material-symbols-outlined text-outline text-body-lg mr-space-xs">calendar_today</span>
<span class="font-label-md text-label-md">Hari Ini, 24 Mei 2024</span>
<span class="material-symbols-outlined text-outline text-body-md ml-space-xs">expand_more</span>
</div>
<!-- Quick Action Buttons -->
<button class="inline-flex items-center justify-center gap-space-xs bg-surface-container-high/40 hover:bg-surface-container-high text-primary px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-colors shadow-sm">
<span class="material-symbols-outlined text-body-lg">download</span>
<span>Unduh Laporan Excel</span>
</button>
<a class="inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-lg py-2.5 rounded-lg font-label-lg text-label-lg transition-colors shadow-md" href="/halaman/tambah-produk" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border-radius: 0.75rem;"><span class="material-symbols-outlined text-body-lg">add_circle</span><span>+ Tambah Produk Baru</span></a>
</div>
</div>
<!-- KPI Metric Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md"><!-- Card 1: Omzet Hari Ini -->
<div class="flex flex-col justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">Omzet Hari Ini</span>
<span class="font-headline-md text-headline-md text-on-surface tracking-tight">Rp28.450.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-container/15 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-sm">payments</span>
</div>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm">
<div class="flex items-center gap-1 text-primary bg-primary/10 px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>+18.4%</span>
</div>
<span class="font-body-sm text-body-sm text-outline">vs kemarin (Rp24,0jt)</span>
</div>
<div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-primary to-primary-fixed"></div>
</div>
<!-- Card 2: Pesanan Baru -->
<div class="flex flex-col justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pesanan Baru</span>
<span class="font-headline-md text-headline-md text-on-surface tracking-tight">342 Pesanan</span>
</div>
<div class="w-10 h-10 rounded-lg bg-tertiary-fixed/30 flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-headline-sm">local_mall</span>
</div>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm">
<div class="flex items-center gap-1 text-primary bg-primary/10 px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">
<span class="material-symbols-outlined text-sm">arrow_upward</span>
<span>+12.5%</span>
</div>
<div class="flex items-center gap-1 text-tertiary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-sm">priority_high</span>
<span>28 perlu diproses</span>
</div>
</div>
<div class="absolute bottom-0 left-0 right-0 h-1 bg-tertiary-fixed-dim"></div>
</div>
<!-- Card 3: Pelanggan Baru -->
<div class="flex flex-col justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pelanggan Baru</span>
<span class="font-headline-md text-headline-md text-on-surface tracking-tight">86 Pelanggan</span>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed/50 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-headline-sm">person_add</span>
</div>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm">
<div class="flex items-center gap-1 text-primary bg-primary/10 px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>+24.1%</span>
</div>
<span class="font-body-sm text-body-sm text-outline">vs kemarin (69 user)</span>
</div>
<div class="absolute bottom-0 left-0 right-0 h-1 bg-secondary-fixed-dim"></div>
</div>
<!-- Card 4: Pengunjung -->
<div class="flex flex-col justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
<div class="flex items-start justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pengunjung</span>
<span class="font-headline-md text-headline-md text-on-surface tracking-tight">4.820 Pengunjung</span>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-sm">visibility</span>
</div>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm">
<div class="flex items-center gap-1 text-primary bg-primary/10 px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">
<span class="material-symbols-outlined text-sm">arrow_upward</span>
<span>+8.7%</span>
</div>
<span class="font-body-sm text-body-sm text-outline">vs kemarin (4.434)</span>
</div>
<div class="absolute bottom-0 left-0 right-0 h-1 bg-primary"></div>
</div></div>
<!-- Main Analytics Row: Line Chart + Category Share -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Sales Trend Chart (65% on Desktop) -->
<div class="lg:col-span-8 flex flex-col p-space-lg bg-surface-container-lowest rounded-xl shadow-sm gap-space-md">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Penjualan &amp; Pendapatan Mingguan</h2>
<span class="font-label-sm text-label-sm text-on-secondary-container bg-secondary-container px-2 py-0.5 rounded-full">IDR</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Performa omzet 7 hari terakhir menunjukkan puncak pada akhir pekan</span>
</div>
<!-- Metric Toggle Pill -->
<div class="flex items-center bg-surface-container-low p-1 rounded-lg"><button class="px-space-sm py-1 rounded bg-surface-container-lowest text-primary font-label-sm text-label-sm shadow-xs font-bold">7 Hari</button>
<button class="px-space-sm py-1 rounded text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors font-medium">30 Hari</button>
<button class="px-space-sm py-1 rounded text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors font-medium">12 Bulan</button></div>
</div>
<!-- High Peak Stat Banner -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low/70 rounded-lg">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary">insights</span>
<span class="font-body-sm text-body-sm text-on-surface">Puncak tertinggi tercatat pada <strong>Minggu (Rp45.000.000)</strong> didorong lonjakan pesanan groceries sarapan keluarga.</span>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold hidden sm:inline">Rata-rata: Rp31,2 Jt/hari</span>
</div>
<!-- Interactive SVG Chart -->
<div class="relative w-full h-64 pt-space-sm">
<svg class="w-full h-full overflow-visible" fill="none" preserveAspectRatio="none" viewBox="0 0 700 240">
<defs>
<linearGradient id="emeraldGradient" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#00614f" stop-opacity="0.32"></stop>
<stop offset="100%" stop-color="#00614f" stop-opacity="0.0"></stop>
</linearGradient>
<filter height="120%" id="shadowGlow" width="120%" x="-10%" y="-10%">
<feDropShadow dx="0" dy="4" flood-color="#00614f" flood-opacity="0.25" stdDeviation="6"></feDropShadow>
</filter>
</defs>
<!-- Horizontal Grid Lines -->
<line stroke="#e2eae4" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="20" y2="20"></line>
<line stroke="#e2eae4" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="80" y2="80"></line>
<line stroke="#e2eae4" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="140" y2="140"></line>
<line stroke="#e2eae4" stroke-width="1" x1="0" x2="700" y1="200" y2="200"></line>
<!-- Area Under Curve -->
<path d="M 20 180 Q 110 160 130 140 T 240 130 T 350 110 T 460 70 T 570 90 T 680 25 L 680 200 L 20 200 Z" fill="url(#emeraldGradient)"></path>
<!-- Main Smooth Line -->
<path d="M 20 180 Q 110 160 130 140 T 240 130 T 350 110 T 460 70 T 570 90 T 680 25" fill="none" filter="url(#shadowGlow)" stroke="#00614f" stroke-linecap="round" stroke-width="3.5"></path>
<!-- Data Points with Tooltips Visual -->
<circle cx="20" cy="180" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<circle cx="130" cy="140" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<circle cx="240" cy="130" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<circle cx="350" cy="110" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<circle cx="460" cy="70" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<circle cx="570" cy="90" fill="#ffffff" r="4" stroke="#00614f" stroke-width="2.5"></circle>
<!-- Peak Highlight Data Point -->
<circle cx="680" cy="25" fill="#00614f" r="7"></circle>
<circle cx="680" cy="25" fill="#ffffff" r="3"></circle>
<!-- Static Floating Tooltip at Peak -->
<g transform="translate(565, 0)">
<rect fill="#151d19" height="34" opacity="0.95" rx="6" width="130" x="0" y="0"></rect>
<text fill="#ffffff" font-family="Plus Jakarta Sans" font-size="10" font-weight="700" text-anchor="middle" x="65" y="16">Minggu: Rp45.000.000</text>
<text fill="#7bd7bd" font-family="Plus Jakarta Sans" font-size="9" text-anchor="middle" x="65" y="27">+32% dari rata-rata</text>
</g>
</svg>
<!-- X-Axis Labels -->
<div class="flex justify-between items-center px-2 pt-2 text-outline font-label-sm text-label-sm">
<span>Senin</span>
<span>Selasa</span>
<span>Rabu</span>
<span>Kamis</span>
<span>Jumat</span>
<span>Sabtu</span>
<span class="text-primary font-bold">Minggu (Peak)</span>
</div>
</div>
</div>
<!-- Category Donut Breakdown & Alerts (35% on Desktop) -->
<!-- Produk Terlaris Section -->
<div class="flex flex-col p-space-lg bg-surface-container-lowest rounded-xl shadow-sm gap-space-md">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Produk Terlaris</h2>
<span class="bg-primary/10 text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">Top Performa</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Daftar produk baru dengan volume pemesanan tertinggi minggu ini</span>
</div>
<a class="font-label-md text-label-md text-primary font-bold inline-flex items-center gap-1 hover:underline" href="/halaman/manajemen-produk">
<span>Lihat Semua Produk</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Item 1: Headphone ANC -->
<div class="flex flex-col p-space-md bg-surface-container-low/40 hover:bg-surface-container-low/70 rounded-xl transition-colors gap-space-sm relative border border-surface-container-high/30">
<span class="absolute top-2 left-2 w-6 h-6 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold flex items-center justify-center shadow-xs">#1</span>
<div class="flex items-center gap-space-sm pt-2">
<img alt="Headphone Wireless ANC" class="w-16 h-16 rounded-lg object-cover ml-auto" src="/assets/products/headphone-hitam.png">
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline uppercase font-semibold">Fashion</span>
<h4 class="font-label-md text-label-md text-on-surface font-bold truncate">Headphone Wireless ANC</h4>
<span class="font-body-sm text-body-sm text-primary font-bold mt-0.5">420 pcs terjual</span>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-surface-container-high/30 text-body-sm mt-auto">
<span class="font-body-sm text-body-sm text-outline">Total Omzet</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Rp16.170.000</span>
</div>
</div>
<!-- Item 2: Jam Tangan Analog Klasik -->
<div class="flex flex-col p-space-md bg-surface-container-low/40 hover:bg-surface-container-low/70 rounded-xl transition-colors gap-space-sm relative border border-surface-container-high/30">
<span class="absolute top-2 left-2 w-6 h-6 rounded-full bg-secondary text-on-secondary font-label-sm text-label-sm font-bold flex items-center justify-center shadow-xs">#2</span>
<div class="flex items-center gap-space-sm pt-2">
<img alt="Jam Tangan Analog Klasik" class="w-16 h-16 rounded-lg object-cover ml-auto" src="/assets/products/sepatu-koral.png">
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline uppercase font-semibold">produk Import</span>
<h4 class="font-label-md text-label-md text-on-surface font-bold truncate">Jam Tangan Analog Klasik</h4>
<span class="font-body-sm text-body-sm text-primary font-bold mt-0.5">185 pack terjual</span>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-surface-container-high/30 text-body-sm mt-auto">
<span class="font-body-sm text-body-sm text-outline">Total Omzet</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Rp21.275.000</span>
</div>
</div>
<!-- Item 3: Sepatu Lari Velocity Pro -->
<div class="flex flex-col p-space-md bg-surface-container-low/40 hover:bg-surface-container-low/70 rounded-xl transition-colors gap-space-sm relative border border-surface-container-high/30">
<span class="absolute top-2 left-2 w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold flex items-center justify-center shadow-xs">#3</span>
<div class="flex items-center gap-space-sm pt-2">
<img alt="Sepatu Lari Velocity Pro" class="w-16 h-16 rounded-lg object-cover ml-auto" src="/assets/products/sepatu-hitam-hijau.png">
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline uppercase font-semibold">Sepatu &amp; Olahraga</span>
<h4 class="font-label-md text-label-md text-on-surface font-bold truncate">Sepatu Lari Velocity Pro</h4>
<span class="font-body-sm text-body-sm text-primary font-bold mt-0.5">142 pack terjual</span>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-surface-container-high/30 text-body-sm mt-auto">
<span class="font-body-sm text-body-sm text-outline">Total Omzet</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Rp19.880.000</span>
</div>
</div>
<!-- Item 4: Sepatu Lari Stealth Nitro -->
<div class="flex flex-col p-space-md bg-surface-container-low/40 hover:bg-surface-container-low/70 rounded-xl transition-colors gap-space-sm relative border border-surface-container-high/30">
<span class="absolute top-2 left-2 w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold flex items-center justify-center shadow-xs">#4</span>
<div class="flex items-center gap-space-sm pt-2">
<img alt="Sepatu Lari Aura Solar Marathon" class="w-16 h-16 rounded-lg object-cover ml-auto" src="/assets/products/stealth-nitro.png">
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline uppercase font-semibold">Rumah Tangga</span>
<h4 class="font-label-md text-label-md text-on-surface font-bold truncate">produk Lembang original</h4>
<span class="font-body-sm text-body-sm text-primary font-bold mt-0.5">310 pack terjual</span>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-surface-container-high/30 text-body-sm mt-auto">
<span class="font-body-sm text-body-sm text-outline">Total Omzet</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Rp7.440.000</span>
</div>
</div>
</div>
</div>
</div>
<!-- Recent Orders Table Section -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-space-lg gap-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Pesanan Terbaru</h2>
<span class="bg-primary/10 text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">Realtime</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Kelola transaksi yang perlu dipacking, verifikasi transfer, dan siap pick-up kurir</span>
</div>
<!-- Table Filter Chips -->
<div class="flex flex-wrap items-center gap-space-xs">
<button class="bg-surface-container-high/40 text-primary font-label-sm text-label-sm px-space-sm py-1.5 rounded-full font-bold">Semua (342)</button>
<button class="bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm px-space-sm py-1.5 rounded-full">Perlu Dipacking (28)</button>
<button class="bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm px-space-sm py-1.5 rounded-full">Siap Dikirim (19)</button>
<button class="bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm px-space-sm py-1.5 rounded-full">Selesai (295)</button>
</div>
</div>
<!-- Data Table Container -->
<div class="overflow-x-auto w-full">
<table class="w-full text-left font-body-md text-body-md text-on-surface">
<thead class="bg-surface-container-low/60 font-label-md text-label-md text-on-surface-variant">
<tr>
<th class="py-space-sm px-space-md font-semibold">ID Pesanan</th>
<th class="py-space-sm px-space-md font-semibold">Pelanggan</th>
<th class="py-space-sm px-space-md font-semibold">Produk Pesanan</th>
<th class="py-space-sm px-space-md font-semibold">Total Belanja</th>
<th class="py-space-sm px-space-md font-semibold">Metode Bayar</th>
<th class="py-space-sm px-space-md font-semibold">Status Pengiriman</th>
<th class="py-space-sm px-space-md font-semibold text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high/20">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">#TS-94821</span>
<span class="font-body-sm text-body-sm text-outline">10:42 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-bold text-xs">RK</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Ibu Ratna Kusuma</span>
<span class="font-body-sm text-body-sm text-outline">Kebayoran Baru, Jaksel</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface">3 Item Baru</span>
<span class="font-body-sm text-body-sm text-outline truncate max-w-xs">Headphone ANC 1 pcs, Jam Tangan Klasik, Sepatu Velocity Pro Premium</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp248.500</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 bg-surface-container px-2 py-1 rounded text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-sm text-primary">qr_code_2</span>
<span>QRIS GoPay</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-primary/10 text-primary font-bold" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;">
<span class="w-1.5 h-1.5 rounded-full bg-primary" style="background-color: rgb(122, 62, 0) !important;"></span>
<span>Siap Dikirim</span>
</span>
</td>
<td class="py-space-md px-space-md text-right">
<button class="bg-surface-container-high/40 hover:bg-surface-container-high text-primary font-label-sm text-label-sm px-space-sm py-1.5 rounded-lg transition-colors">
                Detail
              </button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/30 transition-colors bg-surface-container-low/10">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">#TS-94820</span>
<span class="font-body-sm text-body-sm text-outline">10:35 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-secondary-container text-secondary flex items-center justify-center font-bold text-xs">HW</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Hendra Wijaya</span>
<span class="font-body-sm text-body-sm text-outline">Kelapa Gading, Jakut</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface">5 Item Baru</span>
<span class="font-body-sm text-body-sm text-outline truncate max-w-xs">Jam Tangan Analog Klasik, Headphone Wireless ANC, Power Bank 10000mAh</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp412.000</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 bg-surface-container px-2 py-1 rounded text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-sm text-outline">account_balance</span>
<span>Transfer BCA</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-tertiary-fixed/40 text-tertiary font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
<span>Perlu Dipacking</span>
</span>
</td>
<td class="py-space-md px-space-md text-right">
<button class="bg-primary hover:bg-primary-container text-on-primary font-label-sm text-label-sm px-space-sm py-1.5 rounded-lg transition-colors shadow-xs">
                Proses
              </button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">#TS-94819</span>
<span class="font-body-sm text-body-sm text-outline">10:18 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed/30 text-tertiary flex items-center justify-center font-bold text-xs">SA</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Siska Amelia</span>
<span class="font-body-sm text-body-sm text-outline">Tebet Barat, Jaksel</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface">2 Item Baru</span>
<span class="font-body-sm text-body-sm text-outline truncate max-w-xs">Kaos Polos Katun Premium, Power Bank 10000mAh (10 pcs)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp94.900</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 bg-surface-container px-2 py-1 rounded text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-sm text-tertiary">account_balance_wallet</span>
<span>ShopeePay</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-secondary-fixed/50 text-secondary font-bold">
<span class="material-symbols-outlined text-xs">electric_moped</span>
<span>Dalam Pengantaran</span>
</span>
</td>
<td class="py-space-md px-space-md text-right">
<button class="bg-surface-container-high/40 hover:bg-surface-container-high text-primary font-label-sm text-label-sm px-space-sm py-1.5 rounded-lg transition-colors">
                Lacak Kurir
              </button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">#TS-94818</span>
<span class="font-body-sm text-body-sm text-outline">09:55 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-fixed/40 text-primary flex items-center justify-center font-bold text-xs">BS</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Budi Santoso</span>
<span class="font-body-sm text-body-sm text-outline">Bintaro Sektor 7, Tangsel</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface">4 Item Baru</span>
<span class="font-body-sm text-body-sm text-outline truncate max-w-xs">Tas Ransel Kulit Premium, Kacamata Hitam Polarized, Parfum Eau de Toilette</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp160.500</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 bg-surface-container px-2 py-1 rounded text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-sm text-outline">credit_card</span>
<span>Mandiri VA</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-primary/10 text-primary font-bold" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-xs" style="color: rgb(122, 62, 0) !important;">check_circle</span>
<span>Selesai Diterima</span>
</span>
</td>
<td class="py-space-md px-space-md text-right">
<button class="bg-surface-container-high/40 hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm px-space-sm py-1.5 rounded-lg transition-colors">
                Detail
              </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination Footer -->
<div class="flex flex-col sm:flex-row items-center justify-between p-space-md bg-surface-container-low/40">
<span class="font-body-sm text-body-sm text-outline">Menampilkan 4 dari 342 transaksi hari ini</span>
<div class="flex items-center gap-space-xs mt-space-sm sm:mt-0">
<button class="px-space-sm py-1 bg-surface-container-lowest rounded text-outline hover:text-on-surface text-label-sm font-label-sm disabled:opacity-50" disabled="">Sebelumnya</button>
<span class="px-space-sm py-1 bg-primary text-on-primary rounded text-label-sm font-label-sm font-bold">1</span>
<button class="px-space-sm py-1 bg-surface-container-lowest hover:bg-surface-container rounded text-on-surface text-label-sm font-label-sm">2</button>
<button class="px-space-sm py-1 bg-surface-container-lowest hover:bg-surface-container rounded text-on-surface text-label-sm font-label-sm">3</button>
<button class="px-space-sm py-1 bg-surface-container-lowest hover:bg-surface-container rounded text-primary text-label-sm font-label-sm font-semibold">Berikutnya</button>
</div>
</div>
</div>
<!-- Quick Stock & Price Monitor Section (Bento Grid) -->
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Panel Manajemen Inventaris Cepat</h2>
<span class="font-body-sm text-body-sm text-outline">Penyesuaian stok real-time dan harga harian produk baru</span>
</div>
<a class="font-label-md text-label-md text-primary font-bold inline-flex items-center gap-1 hover:underline" href="/halaman/manajemen-produk">
<span>Buka Katalog Lengkap (1.248 SKU)</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Item 1 -->
<div class="flex flex-col p-space-md bg-surface-container-lowest rounded-xl shadow-sm gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-16 h-16 rounded-lg object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<div class="flex flex-col flex-1 min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">SKU-HPH-01</span>
<h4 class="font-label-lg text-label-lg text-on-surface truncate">Headphone Wireless ANC</h4>
<span class="font-headline-sm text-headline-sm text-primary">Rp38.500 <span class="font-body-sm text-body-sm text-outline font-normal">/ kg</span></span>
</div>
</div>
<div class="flex flex-col gap-1 pt-space-xs">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant font-label-sm text-label-sm">Ketersediaan Hub:</span>
<span class="font-label-sm text-label-sm font-bold text-primary">48 pcs tersisa</span>
</div>
<div class="w-full bg-surface-container-low h-2 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 65%;"></div>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs mt-auto">
<span class="font-label-sm text-label-sm text-outline">Update harga: 06:00 WIB</span>
<button class="bg-surface-container-high/30 hover:bg-surface-container-high text-primary font-label-sm text-label-sm px-space-sm py-1 rounded transition-colors font-semibold">
            Edit Cepat
          </button>
</div>
</div>
<!-- Item 2 -->
<div class="flex flex-col p-space-md bg-surface-container-lowest rounded-xl shadow-sm gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-16 h-16 rounded-lg object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<div class="flex flex-col flex-1 min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">SKU-SPT-04</span>
<h4 class="font-label-lg text-label-lg text-on-surface truncate">Sepatu Lari Stealth Nitro</h4>
<span class="font-headline-sm text-headline-sm text-primary">Rp24.000 <span class="font-body-sm text-body-sm text-outline font-normal">/ pcs</span></span>
</div>
</div>
<div class="flex flex-col gap-1 pt-space-xs">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant font-label-sm text-label-sm">Ketersediaan Hub:</span>
<span class="font-label-sm text-label-sm font-bold text-tertiary">9 pcs (Hampir Habis)</span>
</div>
<div class="w-full bg-surface-container-low h-2 rounded-full overflow-hidden">
<div class="bg-tertiary h-full rounded-full" style="width: 18%;"></div>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs mt-auto">
<span class="font-label-sm text-label-sm text-error font-semibold">Perlu PO Sore Ini</span>
<button class="bg-primary hover:bg-primary-container text-on-primary font-label-sm text-label-sm px-space-sm py-1 rounded transition-colors font-semibold">
            Restock
          </button>
</div>
</div>
<!-- Item 3 -->
<div class="flex flex-col p-space-md bg-surface-container-lowest rounded-xl shadow-sm gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-16 h-16 rounded-lg object-cover" data-alt="Sepatu Lari Velocity Pro" src="/assets/products/velocity-pro.png">
<div class="flex flex-col flex-1 min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider" style="background-color: rgb(255, 227, 209) !important; color: rgb(230, 126, 0) !important;">SKU-JAM-12</span>
<h4 class="font-label-lg text-label-lg text-on-surface truncate">Jam Tangan Analog Klasik Baru</h4>
<span class="font-headline-sm text-headline-sm text-primary">Rp115.000 <span class="font-body-sm text-body-sm text-outline font-normal">/ 350g</span></span>
</div>
</div>
<div class="flex flex-col gap-1 pt-space-xs">
<div class="flex justify-between text-body-sm">
<span class="text-on-surface-variant font-label-sm text-label-sm">Ketersediaan Hub:</span>
<span class="font-label-sm text-label-sm font-bold text-primary">32 pack tersisa</span>
</div>
<div class="w-full bg-surface-container-low h-2 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 52%;"></div>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs mt-auto">
<span class="font-label-sm text-label-sm text-outline">Stok: Tersedia</span>
<button class="bg-surface-container-high/30 hover:bg-surface-container-high text-primary font-label-sm text-label-sm px-space-sm py-1 rounded transition-colors font-semibold">
            Edit Cepat
          </button>
</div>
</div>
</div>
</div>
<!-- Operational Hub Status Footer Strip -->
<div class="flex flex-col sm:flex-row items-center justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm gap-space-sm text-on-surface-variant">
<div class="flex items-center gap-space-sm">
<span class="w-3 h-3 rounded-full bg-primary animate-ping" style="background-color: rgb(230, 126, 0) !important;"></span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Hub Jakarta Selatan Siap Melayani Pengiriman Sameday &amp; Instant</span>
</div>
<div class="flex items-center gap-space-lg text-body-sm font-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-sm">schedule</span>
<span>Jam Operasional: <strong>06:00 - 21:00 WIB</strong></span>
</div>
<div class="hidden md:flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-sm">two_wheeler</span>
<span>Armada Aktif: <strong>14 Kurir Siaga</strong></span>
</div>
</div>
</div>
</div></main></div>









<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] hover:bg-[#1EBE5D] hover:scale-[1.08] shadow-lg flex items-center justify-center transition-all duration-200"><svg class="w-7 h-7 md:w-8 md:h-8 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.281.5-.141.172-.297.375-.422.5-.141.141-.281.297-.125.578.156.281.703 1.156 1.5 1.875 1.031.922 1.906 1.203 2.188 1.344.281.141.438.125.609-.063.172-.188.719-.844.906-1.125.188-.281.375-.234.641-.141.266.094 1.672.781 1.953.922.281.141.469.219.531.344.063.125.063.719-.188 1.422z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>