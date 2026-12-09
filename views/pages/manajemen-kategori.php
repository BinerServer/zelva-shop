<?php
// Zelva Shop — Manajemen Kategori (/halaman/manajemen-kategori)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&amp;display=swap" rel="stylesheet"><style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}}
h1, h2, h3, .font-headline-lg, .font-headline-md, .font-headline-sm { font-family: 'Baloo 2', cursive, sans-serif !important; color: #7A3E00 !important; }</style><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="theme-custom-overrides">aside { background-color: #7A3E00 !important; color: #FFFFFF !important; } nav a[data-path="admin-kategori"] { background-color: #FFB81C !important; color: #7A3E00 !important; } #btnOpenAddModal, #btnSubmitForm { background: #FFB81C !important; color: #7A3E00 !important; font-weight: bold !important; } .badge-sync { background: #FFF8E1 !important; color: #7A3E00 !important; border: 1px solid #FFB81C !important; } .badge-root { background: #FFF8E1 !important; color: #7A3E00 !important; } .badge-featured { background: #FFE082 !important; color: #7A3E00 !important; } input[type="radio"], input[type="checkbox"] { accent-color: #FFB81C !important; } .text-primary { color: #7A3E00 !important; } .bg-primary { background-color: #7A3E00 !important; } .bg-primary-container { background-color: #FFB81C !important; } .text-on-primary-fixed { color: #7A3E00 !important; } .bg-primary-fixed\/60 { background-color: #FFF8E1 !important; border: 1px solid #FFB81C; } .bg-primary-fixed\/50 { background-color: #FFF8E1 !important; color: #7A3E00 !important; } .bg-primary-fixed { background-color: #FFE082 !important; color: #7A3E00 !important; } .bg-primary-fixed\/20 { background-color: #FFEADD !important; } aside .text-primary-fixed { color: #FFDEAA !important; } aside .bg-primary-fixed { background-color: #FFBA2C !important; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-kategori" href="/halaman/manajemen-kategori" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Manajemen Kategori</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full">
<div class="px-margin py-space-lg flex flex-col gap-space-lg max-w-[1600px] mx-auto w-full">
<!-- Header & Breadcrumbs & Action Toolbar -->
<div class="flex flex-col gap-space-md">
<!-- Nav Breadcrumbs -->
<nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a href="/halaman/admin" class="hover:text-primary transition-colors cursor-pointer">Zelva Shop Admin</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<a href="/halaman/manajemen-produk" class="hover:text-primary transition-colors cursor-pointer">Produk &amp; Inventaris</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="text-primary font-bold">Manajemen Kategori</span>
</nav>
<!-- Main Title & Action Row -->
<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Manajemen Kategori &amp; Taksonomi</h1>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-fixed/60 text-on-primary-fixed font-label-sm text-label-sm" style="background: rgb(255, 248, 225) !important; color: rgb(122, 62, 0) !important; border: 1px solid rgb(255, 184, 28) !important;">
<span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse" style="background-color: rgb(122, 62, 0) !important;"></span>
              Sinkron Real-time
            </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Atur hierarki kategori toko, urutan tampilan etalase pembeli, dan visibilitas katalog produk di Gudang Zelva Jakarta.
          </p>
</div>
<!-- Action Buttons -->
<div class="flex items-center flex-wrap gap-space-sm">
<button class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface-container-low transition-all" id="btnSaveOrder" style="background-color: rgb(255, 255, 255); color: rgb(122, 62, 0); border: 1px solid rgb(255, 222, 170); font-weight: 600;">
<span class="material-symbols-outlined text-body-lg">reorder</span>
<span>Simpan Urutan</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:brightness-110 active:scale-[0.98] transition-all" id="btnOpenAddModal" style="border-radius: 0.5rem; background: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important; font-weight: bold !important;">
<span class="material-symbols-outlined text-body-lg">add_circle</span>
<span>+ Tambah Kategori</span>
</button>
</div>
</div>
</div>
<!-- Stats Summary Strip -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
<!-- Stat 1 -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Kategori</span>
<span class="font-headline-md text-headline-md text-on-surface mt-1">18 <span class="font-body-sm text-body-sm text-on-surface-variant font-normal">Kategori</span></span>
<span class="font-label-sm text-label-sm text-primary flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px]">trending_up</span> +3 bulan ini
          </span>
</div>
<div class="w-11 h-11 rounded-lg bg-primary-fixed/40 text-primary flex items-center justify-center">
<span class="material-symbols-outlined">folder</span>
</div>
</div>
<!-- Stat 2 -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Sub-Kategori</span>
<span class="font-headline-md text-headline-md text-on-surface mt-1">42 <span class="font-body-sm text-body-sm text-on-surface-variant font-normal">Level</span></span>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px]">account_tree</span> 2.3 rata-rata/induk
          </span>
</div>
<div class="w-11 h-11 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center">
<span class="material-symbols-outlined">subdirectory_arrow_right</span>
</div>
</div>
<!-- Stat 3 -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Aktif di Etalase</span>
<span class="font-headline-md text-headline-md text-primary mt-1">16 <span class="font-body-sm text-body-sm text-on-surface-variant font-normal">Kategori</span></span>
<span class="font-label-sm text-label-sm text-primary flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px]">visibility</span> 88.9% terbit
          </span>
</div>
<div class="w-11 h-11 rounded-lg bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined">storefront</span>
</div>
</div>
<!-- Stat 4 -->
<div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori Tersembunyi</span>
<span class="font-headline-md text-headline-md text-tertiary-container mt-1">2 <span class="font-body-sm text-body-sm text-on-surface-variant font-normal">Kategori</span></span>
<span class="font-label-sm text-label-sm text-tertiary flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px]">lock_clock</span> Draft kampanye
          </span>
</div>
<div class="w-11 h-11 rounded-lg bg-tertiary-fixed text-tertiary flex items-center justify-center">
<span class="material-symbols-outlined">visibility_off</span>
</div>
</div>
</div>
<!-- Search, Filter & Quick Tools Bar -->
<div class="bg-surface-container-lowest p-space-sm rounded-xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="relative w-full sm:w-96">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-body-lg">search</span>
<input class="w-full pl-10 pr-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container outline-none transition-all placeholder:text-outline" id="searchInput" placeholder="Cari kategori atau sub-kategori..." type="text">
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" id="toggleAllBtn">
<span class="material-symbols-outlined text-[18px]">unfold_more</span>
<span>Buka Semua</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
<span>Semua Status</span>
</button>
</div>
</div>
<!-- Two-Panel Main Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT PANEL: Category Tree List (~60% / 7 cols) -->
<section class="lg:col-span-7 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<!-- Tree Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-space-sm">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary">account_tree</span>
                Hierarki Kategori Produk
              </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Tarik &amp; lepas ikon pegangan untuk mengatur ulang urutan etalase pembeli
              </p>
</div>
<div class="flex items-center gap-1.5 text-outline text-label-sm font-label-sm">
<span class="inline-block w-2.5 h-2.5 rounded-full bg-primary"></span>
<span>18 Terdaftar</span>
</div>
</div>
<!-- Tree Items Container -->
<div class="flex flex-col gap-2.5" id="categoryTree">
<!-- Category 1: Elektronik & Gadget (Selected / Editing Active) -->
<div class="category-group flex flex-col rounded-xl bg-surface-container-low transition-all shadow-sm">
<!-- Parent Row -->
<div class="category-item flex items-center justify-between p-3 rounded-xl bg-primary-fixed/20 hover:bg-primary-fixed/30 cursor-pointer transition-colors" data-id="cat-elektronik">
<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
<span class="material-symbols-outlined text-outline cursor-grab hover:text-primary active:cursor-grabbing text-body-md select-none">drag_indicator</span>
<button aria-label="Buka/Tutup Subkategori" class="chevron-btn text-on-surface-variant hover:text-primary p-0.5 rounded transition-transform" data-target="sub-elektronik">
<span class="material-symbols-outlined text-body-lg transition-transform duration-200">expand_more</span>
</button>
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Minimalist modern smartphone and wireless audio headphones on a sage green background with soft studio rim lighting, clean Zelva Shop e-commerce product thumbnail style" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDoUyFIBgJBgHg7ctofmWaxkJH_m-CJEo0hFbnzvU7ELTxCo2Q0PJwzCajOoiPJpgA_u7Z0i9wPSvICaKl3n1qUxUhcA0Bjm6VdfNQERL7jhj-kUpqIh3fkMMxzQDFD4oiX2puD_Kcf_FCL57mEjg8rGRH9VuKhI9M7WMpJWxmFbVyamMVCE0rH4x_z3NcpeVTjeHeurxt285FLmkkm6Yce2I--k7-3AfOxEAxLB8gW">
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-on-surface truncate">Elektronik</span>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold">148 Produk</span>
<span class="hidden sm:inline-flex items-center text-label-sm font-label-sm text-primary gap-0.5" style="padding: 2px 8px; border-radius: 9999px; font-weight: 600; background: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-[13px] fill-current">star</span> Unggulan
                      </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">zelvashop.id/kategori/elektronik-gadget</span>
</div>
</div>
<!-- Row Actions -->
<div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
<span class="w-2 h-2 rounded-full bg-primary" title="Aktif di etalase"></span>
<button class="p-1.5 text-primary hover:bg-surface-container rounded-lg transition-colors" title="Visibilitas: Terlihat">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
<button class="edit-btn p-1.5 text-primary font-bold bg-surface-container-lowest hover:bg-primary hover:text-on-primary rounded-lg transition-colors" data-name="Elektronik" title="Sedang Diedit">
<span class="material-symbols-outlined text-[20px]">edit</span>
</button>
<button class="p-1.5 text-outline hover:text-error hover:bg-error-container/40 rounded-lg transition-colors" title="Hapus Kategori">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</div>
</div>
<!-- Indented Sub-categories -->
<div class="sub-tree flex flex-col gap-1.5 pl-8 sm:pl-12 pr-3 py-2.5" id="sub-elektronik">
<!-- Sub 1 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Audio &amp; Headphone</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">54 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
<!-- Sub 2 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Aksesoris</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">38 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
<!-- Sub 3 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Smart Wearable</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">56 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
</div>
</div>
<!-- Category 2: Fashion & Gaya Hidup (Expanded) -->
<div class="category-group flex flex-col rounded-xl bg-surface-container-low transition-all">
<div class="category-item flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors cursor-pointer" data-id="cat-fashion">
<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
<span class="material-symbols-outlined text-outline cursor-grab hover:text-primary active:cursor-grabbing text-body-md select-none">drag_indicator</span>
<button class="chevron-btn text-on-surface-variant hover:text-primary p-0.5 rounded transition-transform" data-target="sub-fashion">
<span class="material-symbols-outlined text-body-lg">expand_more</span>
</button>
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Stylish folded cotton linen clothing and leather tote bag neatly arranged on natural off-white surface with warm sunlight Zelva Shop brand style" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJx8s0fnsi6YvDOX8yFcLXErrn0Khc7M49B3Nwya8jfhXCIgc35qV0Lt5M_Psy4cg3YPhVXePaOgTIXxe0dcl76cXzJIu410lDeKA8OaO2vRZ_lTcQ-7umvWo6joD69bXpNucoQGKAsqgYx3wHFfRyUy3k_HmsL-p2KqSgRu1lTEThULROyXfsUHoa-LplgROZaAKnHtIArPZjQC950483S95yH2s2qP9mujVP6TtW">
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-on-surface truncate">Fashion</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm">312 Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">zelvashop.id/kategori/fashion-gaya-hidup</span>
</div>
</div>
<div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
<span class="w-2 h-2 rounded-full bg-primary" title="Aktif di etalase"></span>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">visibility</span></button>
<button class="edit-btn p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" data-name="Fashion"><span class="material-symbols-outlined text-[20px]">edit</span></button>
<button class="p-1.5 text-outline hover:text-error hover:bg-error-container/40 rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<!-- Sub categories for Fashion -->
<div class="sub-tree flex flex-col gap-1.5 pl-8 sm:pl-12 pr-3 py-2.5" id="sub-fashion">
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Sepatu</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">124 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Kecantikan &amp; Perawatan</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">78 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Tas &amp; Ransel</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">96 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Jam Tangan</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">92 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
<button class="p-1 text-outline hover:text-error transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</div>
</div>
</div>
</div>
<!-- Category 3: Rumah Tangga (Collapsed) -->
<div class="category-group flex flex-col rounded-xl bg-surface-container-low transition-all">
<div class="category-item flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors cursor-pointer" data-id="cat-produk">
<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
<span class="material-symbols-outlined text-outline cursor-grab hover:text-primary active:cursor-grabbing text-body-md select-none">drag_indicator</span>
<button class="chevron-btn text-on-surface-variant hover:text-primary p-0.5 rounded transition-transform" data-target="sub-produk">
<span class="material-symbols-outlined text-body-lg -rotate-90">expand_more</span>
</button>
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/headphone-hitam.png">
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-on-surface truncate">Rumah Tangga</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm">486 Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">zelvashop.id/kategori/produk-produk-baru</span>
</div>
</div>
<div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
<span class="w-2 h-2 rounded-full bg-primary" title="Aktif di etalase"></span>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">visibility</span></button>
<button class="edit-btn p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" data-name="Rumah Tangga"><span class="material-symbols-outlined text-[20px]">edit</span></button>
<button class="p-1.5 text-outline hover:text-error hover:bg-error-container/40 rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<!-- Collapsed sub container (hidden by default) -->
<div class="sub-tree hidden flex flex-col gap-1.5 pl-8 sm:pl-12 pr-3 py-2.5" id="sub-produk">
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Rumah Tangga</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">210 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
</div>
</div>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Umbi &amp; produk</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">176 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
</div>
</div>
</div>
</div>
<!-- Category 4: produk & Unggas (Collapsed) -->
<div class="category-group flex flex-col rounded-xl bg-surface-container-low transition-all">
<div class="category-item flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors cursor-pointer" data-id="cat-produk">
<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
<span class="material-symbols-outlined text-outline cursor-grab hover:text-primary active:cursor-grabbing text-body-md select-none">drag_indicator</span>
<button class="chevron-btn text-on-surface-variant hover:text-primary p-0.5 rounded transition-transform" data-target="sub-produk">
<span class="material-symbols-outlined text-body-lg -rotate-90">expand_more</span>
</button>
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-teal.png">
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-on-surface truncate">Sepatu &amp; Olahraga</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm">180 Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">zelvashop.id/kategori/produk-unggas</span>
</div>
</div>
<div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
<span class="w-2 h-2 rounded-full bg-primary" title="Aktif di etalase"></span>
<button class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">visibility</span></button>
<button class="edit-btn p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" data-name="Sepatu &amp; Olahraga"><span class="material-symbols-outlined text-[20px]">edit</span></button>
<button class="p-1.5 text-outline hover:text-error hover:bg-error-container/40 rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<!-- Collapsed sub container -->
<div class="sub-tree hidden flex flex-col gap-1.5 pl-8 sm:pl-12 pr-3 py-2.5" id="sub-produk">
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-colors shadow-2xs">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-outline-variant text-[16px] cursor-grab">drag_indicator</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface truncate">Sepatu &amp; Olahraga</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">95 Produk</span>
</div>
<div class="flex items-center gap-1">
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
</div>
</div>
</div>
</div>
<!-- Category 5: Koleksi Musiman / Promo (Hidden Status) -->
<div class="category-group flex flex-col rounded-xl bg-surface-container-high/40 transition-all opacity-85">
<div class="category-item flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors cursor-pointer" data-id="cat-musiman">
<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
<span class="material-symbols-outlined text-outline cursor-grab hover:text-primary active:cursor-grabbing text-body-md select-none">drag_indicator</span>
<span class="w-6 flex items-center justify-center text-outline-variant">
<span class="material-symbols-outlined text-body-sm">remove</span>
</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center text-outline-variant shadow-xs flex-shrink-0">
<span class="material-symbols-outlined text-body-lg">flash_on</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-on-surface truncate">Koleksi Musiman / Promo</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">0 Produk</span>
<span class="px-2 py-0.5 rounded-full bg-tertiary-fixed/60 text-on-tertiary-fixed-variant font-label-sm text-label-sm">Tersembunyi</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">zelvashop.id/kategori/koleksi-musiman</span>
</div>
</div>
<div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
<span class="w-2 h-2 rounded-full bg-outline-variant" title="Status Draft"></span>
<button class="p-1.5 text-outline hover:text-primary hover:bg-surface-container rounded-lg transition-colors" title="Visibilitas: Tersembunyi"><span class="material-symbols-outlined text-[20px]">visibility_off</span></button>
<button class="edit-btn p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container rounded-lg transition-colors" data-name="Koleksi Musiman / Promo"><span class="material-symbols-outlined text-[20px]">edit</span></button>
<button class="p-1.5 text-outline hover:text-error hover:bg-error-container/40 rounded-lg transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
</div>
</div>
<!-- Bottom Tree Tip -->
<div class="flex items-center gap-2 px-space-sm py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]">info</span>
<span>Kategori teratas akan ditampilkan pertama kali di navigasi utama etalase aplikasi &amp; web pembeli Zelva Shop.</span>
</div>
</div>
</section>
<!-- RIGHT PANEL: Add/Edit Category Form (~40% / 5 cols sticky) -->
<aside class="lg:col-span-5 sticky top-20" style="background: rgb(122, 62, 0) !important; color: rgb(255, 255, 255) !important;">
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<!-- Form Header & Mode Switcher -->
<div class="flex flex-col gap-space-sm pb-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">edit_square</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface tracking-tight" id="formTitle">
                  Edit Kategori: <span class="text-primary font-bold">Elektronik</span>
</h3>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed/50 text-on-primary-fixed font-label-sm text-label-sm font-semibold" style="background: rgb(255, 248, 225) !important; color: rgb(122, 62, 0) !important; border: 1px solid rgb(255, 222, 170) !important;">
                Level 1 Root
              </span>
</div>
<div class="grid grid-cols-2 p-1 bg-surface-container-low rounded-lg gap-1">
<button class="py-1.5 text-center font-label-md text-label-md rounded-md bg-surface-container-lowest text-primary shadow-xs font-bold transition-all" id="tabEdit" style="background-color: rgb(255, 255, 255); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(255, 222, 170);">
                Edit Kategori Aktif
              </button>
<button class="py-1.5 text-center font-label-md text-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all" id="tabNew">
                + Kategori Baru
              </button>
</div>
</div>
<!-- The Form Inputs -->
<form class="flex flex-col gap-space-md" id="categoryForm" onsubmit="event.preventDefault();">
<!-- Nama Kategori & Character Count -->
<div class="flex flex-col gap-1.5">
<div class="flex justify-between items-center">
<label class="font-label-md text-label-md text-on-surface flex items-center gap-1" for="categoryName">
                  Nama Kategori <span class="text-error">*</span>
</label>
<span class="font-label-sm text-label-sm text-outline" id="nameCount">20 / 50</span>
</div>
<input class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container outline-none transition-all" id="categoryName" maxlength="50" type="text" value="Elektronik">
</div>
<!-- Slug URL Preview with Copy -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Slug URL Etalase</label>
<div class="flex items-center rounded-lg bg-surface-container-low px-3 py-2 text-on-surface font-body-sm text-body-sm">
<span class="text-outline truncate">zelvashop.id/kategori/</span>
<input class="bg-transparent text-primary font-semibold outline-none flex-1 min-w-0 px-0.5" id="categorySlug" type="text" value="elektronik-gadget">
<button class="text-outline hover:text-primary transition-colors p-1" onclick="navigator.clipboard.writeText('zelvashop.id/kategori/' + document.getElementById('categorySlug').value)" title="Salin tautan" type="button">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
</div>
</div>
<!-- Parent Category Select -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface" for="parentCategory">Kategori Induk (Parent Hierarchy)</label>
<div class="relative">
<select class="w-full appearance-none px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container outline-none pr-10 cursor-pointer" id="parentCategory">
<option selected="" value="none">[ Tidak Ada - Jadikan Kategori Utama / Root ]</option>
<option value="fashion">Fashion</option>
<option value="produk">Rumah Tangga</option>
<option value="produk">Sepatu &amp; Olahraga</option>
<option value="rumah">Rumah Tangga</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-3 text-outline text-body-md">unfold_more</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Biarkan kosong jika ingin item ini tampil sebagai tab level pertama.</span>
</div>
<!-- Category Icon & Thumbnail Upload Dropzone -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Upload Ikon / Foto Kategori</label>
<div class="flex items-center gap-space-md p-3 rounded-xl bg-surface-container-low">
<!-- Image Preview Container -->
<div class="relative w-16 h-16 rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-center overflow-hidden flex-shrink-0 group">
<img class="w-full h-full object-cover" data-alt="High quality clean photography of modern electronics, headphones and smart accessories with soft neutral lighting Zelva Shop aesthetic" id="categoryThumbPreview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsz_WIg21O9HBZg8V7gC28p6IOAJVQQo-2BMeoZgb5UlXqkRTi5uCWn6PvP4_mFqig4RMLrb8XHQdw6lTYmwNJdhVO6sVhDgPiCAA9_iHsaX3UrvQvJuryd_aKiqpA24pJbEXv6xAch8HOj66-kh2l28nFg6v8tDMV9sIBE9fcCAUHi56g7Zf7tuiPSia5WdPXJ4g31Qqzj4JL2HGh7pcRzqQaEc4jyLxHgYKfCz66">
<div class="absolute inset-0 bg-inverse-surface/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-on-primary text-[20px]">photo_camera</span>
</div>
</div>
<!-- Upload details & triggers -->
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center gap-2">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors shadow-2xs" type="button">
                      Ganti Gambar
                    </button>
<button class="p-1.5 rounded-lg text-outline hover:text-error transition-colors" title="Hapus foto" type="button">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
<span class="font-body-sm text-body-sm text-outline mt-1.5">Rasio 1:1 format SVG, PNG, atau WEBP. Maks 2MB.</span>
</div>
</div>
</div>
<!-- Short Description (Storefront & SEO) -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface" for="categoryDesc">Deskripsi Singkat (Etalase &amp; SEO)</label>
<textarea class="w-full p-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container outline-none transition-all placeholder:text-outline resize-none" id="categoryDesc" rows="3">Koleksi perangkat audio premium, aksesoris gawai mutakhir, dan gadget penunjang produktivitas dengan garansi resmi.</textarea>
</div>
<!-- Visibility Status Radio Cards -->
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md text-on-surface">Status Visibilitas &amp; Tampilan</label>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
<!-- Option 1: Active -->
<label class="relative flex items-start gap-2.5 p-3 rounded-lg bg-surface-container-low hover:bg-surface-container-high/60 cursor-pointer transition-colors">
<input checked="" class="mt-1 accent-[#0e7c66] w-4 h-4 cursor-pointer" name="visibilityStatus" type="radio" value="published" style="accent-color: rgb(255, 184, 28) !important;">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                      Aktif di Etalase
                    </span>
<span class="font-body-sm text-body-sm text-outline text-[11px] leading-tight mt-0.5">Tampil di header storefront &amp; pencarian pembeli</span>
</div>
</label>
<!-- Option 2: Hidden -->
<label class="relative flex items-start gap-2.5 p-3 rounded-lg bg-surface-container-low hover:bg-surface-container-high/60 cursor-pointer transition-colors">
<input class="mt-1 accent-[#0e7c66] w-4 h-4 cursor-pointer" name="visibilityStatus" type="radio" value="draft" style="accent-color: rgb(255, 184, 28) !important;">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-outline-variant"></span>
                      Sembunyikan
                    </span>
<span class="font-body-sm text-body-sm text-outline text-[11px] leading-tight mt-0.5">Draft / Arsip katalog sementara</span>
</div>
</label>
</div>
</div>
<!-- Featured & Sort Order Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-1">
<!-- Checkbox Featured -->
<label class="flex items-center gap-2.5 p-2.5 rounded-lg bg-surface-container-low cursor-pointer">
<input checked="" class="accent-[#0e7c66] w-4 h-4 rounded cursor-pointer" id="featuredCheck" type="checkbox" style="accent-color: rgb(255, 184, 28) !important;">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-container text-[16px] fill-current">star</span>
                    Sematkan di Beranda
                  </span>
<span class="font-body-sm text-body-sm text-outline text-[11px]">Muncul di Carousel Utama</span>
</div>
</label>
<!-- Sort Order Input -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex flex-col">
<label class="font-label-md text-label-md text-on-surface" for="sortOrder">Urutan Posisi</label>
<span class="font-body-sm text-body-sm text-outline text-[11px]">Indeks ke-1</span>
</div>
<div class="flex items-center gap-1">
<button class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors" onclick="const el = document.getElementById('sortOrder'); if(+el.value &gt; 1) el.value = +el.value - 1;" type="button">
<span class="material-symbols-outlined text-[16px]">remove</span>
</button>
<input class="w-10 text-center bg-surface-container-lowest rounded py-0.5 font-label-md text-label-md text-on-surface outline-none" id="sortOrder" max="99" min="1" type="number" value="1">
<button class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors" onclick="const el = document.getElementById('sortOrder'); el.value = +el.value + 1;" type="button">
<span class="material-symbols-outlined text-[16px]">add</span>
</button>
</div>
</div>
</div>
<!-- Form Action Buttons -->
<div class="flex items-center justify-between gap-space-sm pt-space-md border-t-0">
<button class="px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg transition-colors" id="btnCancel" type="button">
                Batalkan
              </button>
<button class="flex-1 inline-flex items-center justify-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:brightness-110 active:scale-[0.98] transition-all" id="btnSubmitForm" type="submit" style="border-radius: 0.5rem; background: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important; font-weight: bold !important;">
<span class="material-symbols-outlined text-body-lg">check_circle</span>
<span>Simpan Perubahan Kategori</span>
</button>
</div>
</form>
</div>
</aside>
</div>
</div>
<!-- Interactive Client-side Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
      // 1. Expand / Collapse individual categories
      const chevronBtns = document.querySelectorAll('.chevron-btn');
      chevronBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const targetId = btn.getAttribute('data-target');
          const subTree = document.getElementById(targetId);
          const icon = btn.querySelector('.material-symbols-outlined');
          
          if (subTree) {
            const isHidden = subTree.classList.toggle('hidden');
            if (isHidden) {
              icon.classList.add('-rotate-90');
            } else {
              icon.classList.remove('-rotate-90');
            }
          }
        });
      });

      // 2. Global Toggle All Tree Items
      const toggleAllBtn = document.getElementById('toggleAllBtn');
      let allExpanded = true;
      if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', () => {
          allExpanded = !allExpanded;
          const subTrees = document.querySelectorAll('.sub-tree');
          const icons = document.querySelectorAll('.chevron-btn .material-symbols-outlined');

          subTrees.forEach(st => {
            if (allExpanded) {
              st.classList.remove('hidden');
            } else {
              st.classList.add('hidden');
            }
          });

          icons.forEach(icon => {
            if (allExpanded) {
              icon.classList.remove('-rotate-90');
            } else {
              icon.classList.add('-rotate-90');
            }
          });

          toggleAllBtn.innerHTML = allExpanded 
            ? `<span class="material-symbols-outlined text-[18px]">unfold_less</span><span>Tutup Semua</span>`
            : `<span class="material-symbols-outlined text-[18px]">unfold_more</span><span>Buka Semua</span>`;
        });
      }

      // 3. Name input & character counter + Slug generator
      const catNameInput = document.getElementById('categoryName');
      const nameCount = document.getElementById('nameCount');
      const slugInput = document.getElementById('categorySlug');

      if (catNameInput && nameCount && slugInput) {
        catNameInput.addEventListener('input', () => {
          const val = catNameInput.value;
          nameCount.textContent = `${val.length} / 50`;
          
          // Auto slug generate if not manually customized heavily
          const generatedSlug = val.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
          slugInput.value = generatedSlug;
        });
      }

      // 4. Tab Switch: Edit Active vs Create New
      const tabEdit = document.getElementById('tabEdit');
      const tabNew = document.getElementById('tabNew');
      const formTitle = document.getElementById('formTitle');
      const btnSubmit = document.getElementById('btnSubmitForm');
      const btnOpenAdd = document.getElementById('btnOpenAddModal');

      function switchToNew() {
        tabNew.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');
        tabNew.classList.remove('text-on-surface-variant');
        tabEdit.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');
        tabEdit.classList.add('text-on-surface-variant');

        formTitle.innerHTML = `+ Tambah <span class="text-primary font-bold">Kategori Baru</span>`;
        btnSubmit.innerHTML = `<span class="material-symbols-outlined text-body-lg">add_circle</span><span>Terbitkan Kategori Baru</span>`;
        catNameInput.value = '';
        slugInput.value = '';
        nameCount.textContent = '0 / 50';
        document.getElementById('categoryDesc').value = '';
        catNameInput.focus();
      }

      function switchToEdit(name = 'Elektronik & Gadget') {
        tabEdit.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');
        tabEdit.classList.remove('text-on-surface-variant');
        tabNew.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');
        tabNew.classList.add('text-on-surface-variant');

        formTitle.innerHTML = `Edit Kategori: <span class="text-primary font-bold">${name}</span>`;
        btnSubmit.innerHTML = `<span class="material-symbols-outlined text-body-lg">check_circle</span><span>Simpan Perubahan Kategori</span>`;
        catNameInput.value = name;
        catNameInput.dispatchEvent(new Event('input'));
      }

      if (tabNew) tabNew.addEventListener('click', switchToNew);
      if (tabEdit) tabEdit.addEventListener('click', () => switchToEdit('Elektronik & Gadget'));
      if (btnOpenAdd) btnOpenAdd.addEventListener('click', switchToNew);

      // 5. Tree Edit buttons interaction
      const editButtons = document.querySelectorAll('.edit-btn');
      editButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const targetName = btn.getAttribute('data-name') || 'Kategori';
          switchToEdit(targetName);
        });
      });

      // 6. Search Filter Filter
      const searchInput = document.getElementById('searchInput');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          const query = e.target.value.toLowerCase();
          const groups = document.querySelectorAll('.category-group');
          groups.forEach(group => {
            const text = group.textContent.toLowerCase();
            if (text.includes(query)) {
              group.style.display = 'flex';
            } else {
              group.style.display = 'none';
            }
          });
        });
      }

      // 7. Save Order Toast Simulation
      const btnSaveOrder = document.getElementById('btnSaveOrder');
      if (btnSaveOrder) {
        btnSaveOrder.addEventListener('click', () => {
          const original = btnSaveOrder.innerHTML;
          btnSaveOrder.innerHTML = `<span class="material-symbols-outlined text-[18px] animate-spin">sync</span><span>Menyimpan...</span>`;
          setTimeout(() => {
            btnSaveOrder.innerHTML = `<span class="material-symbols-outlined text-[18px] text-primary">done_all</span><span>Urutan Tersimpan!</span>`;
            setTimeout(() => {
              btnSaveOrder.innerHTML = original;
            }, 1800);
          }, 600);
        });
      }
    });
  </script>
</div></main></div>







<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.453-5.266-4.656-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391s.406 0 .594.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.281.5-.141.172-.297.375-.422.5-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.688-.156.281.094 1.766.828 2.063.984.297.156.5.234.578.359.078.125.078.734-.172 1.438z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>