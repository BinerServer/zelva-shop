<?php
// Zelva Shop — Laporan Penjualan (/halaman/laporan-penjualan)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}.zv-chart-tip{transform:translateX(-40px);}}
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = {"darkMode":"class","theme":{"extend":{"colors":{"on-secondary":"#ffffff","on-secondary-container":"#586562","on-tertiary-container":"#ffefdf","on-error":"#ffffff","on-background":"#151d19","primary-container":"#0e7c66","secondary":"#54615e","secondary-fixed-dim":"#bcc9c6","surface-container-lowest":"#ffffff","surface-container-low":"#edf6ef","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-error-container":"#93000a","on-tertiary-fixed":"#2a1800","outline":"#6e7a75","error":"#ba1a1a","on-surface":"#151d19","inverse-surface":"#2a322e","on-surface-variant":"#3e4945","outline-variant":"#bdc9c4","tertiary-fixed":"#ffddb6","primary-fixed-dim":"#7bd7bd","surface-bright":"#f3fcf5","surface-container":"#e7f0e9","inverse-on-surface":"#eaf3ec","secondary-container":"#d5e3df","on-secondary-fixed-variant":"#3d4947","on-secondary-fixed":"#121e1c","background":"#f3fcf5","tertiary-fixed-dim":"#ffb959","surface-container-highest":"#dce5de","primary":"#00614f","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-tint":"#006b57","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","tertiary":"#784c00","surface":"#f3fcf5","error-container":"#ffdad6","on-primary":"#ffffff","on-tertiary":"#ffffff","inverse-primary":"#7bd7bd","on-primary-fixed-variant":"#005141","tertiary-container":"#996200","surface-variant":"#dce5de","primary-fixed":"#97f4d9"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"margin":"2rem","space-lg":"1.5rem","space-md":"1rem","space-xs":"0.25rem","space-xl":"2rem","gutter":"1.25rem","gutter-mobile":"0.75rem","margin-mobile":"1rem","space-sm":"0.5rem"},"fontFamily":{"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"]},"fontSize":{"headline-sm":["18px",{"lineHeight":"24px","fontWeight":"600"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"body-md":["14px",{"lineHeight":"20px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.03em","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.02em","fontWeight":"700"}],"headline-md":["22px",{"lineHeight":"28px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","letterSpacing":"-0.01em","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"700"}],"body-lg":["16px",{"lineHeight":"24px","fontWeight":"400"}],"headline-xl":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"800"}]}}}};</script><style id="zelva-absolute-no-green">
  /* Root & Page Background */
  body, main, .bg-background {
    background-color: #FFFDF7 !important;
  }

  /* Cards & Containers */
  .bg-surface-container-lowest {
    background-color: #FFFFFF !important;
  }

  /* Override Greens in Chart & Stats */
  .bg-primary, .bg-primary-container {
    background-color: #FF8F00 !important;
    color: #FFFFFF !important;
  }
  .bg-primary-fixed-dim {
    background-color: #FFB81C !important;
  }
  .text-primary, .text-primary-container, .text-emerald-500, .text-emerald-600, .text-green-600 {
    color: #E67E00 !important;
  }

  /* KPI card icon containers */
  .w-10.h-10.rounded-xl.bg-secondary-container {
    background-color: #FFF3D6 !important;
    color: #E67E00 !important;
  }
  .w-10.h-10.rounded-xl.bg-secondary-container span {
    color: #E67E00 !important;
  }

  /* Stat card positive change badges and margin pill */
  .bg-secondary-container {
    background-color: #FFF3D6 !important;
    color: #7A3E00 !important;
  }

  /* Chart Bars */
  .h-52 > .bg-primary-container, .h-52 > .bg-primary {
    background-color: #FF8F00 !important;
  }
  .h-52 > .bg-primary-fixed-dim {
    background-color: #FFB81C !important;
  }

  /* Table badges & progress bars */
  table .bg-secondary-container, table .bg-surface-container {
    background-color: #FFF3D6 !important;
    color: #7A3E00 !important;
  }
  table .bg-primary-container {
    background-color: #FF8F00 !important;
  }
  table .bg-primary {
    background-color: #FF8F00 !important;
  }
  table .bg-primary-fixed-dim {
    background-color: #FFB81C !important;
  }
  table .bg-tertiary-fixed-dim {
    background-color: #FFDCC2 !important;
  }
  table .bg-secondary-fixed-dim {
    background-color: #FFB77D !important;
  }
  table .text-primary, table .text-primary-container {
    color: #E67E00 !important;
  }
  table span.material-symbols-outlined.text-primary {
    color: #E67E00 !important;
  }

  /* Action Buttons & Active Filter Pill */
  button.bg-primary-container, #btnExportExcel, #periodPillsContainer button.bg-secondary-container {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  button.bg-primary-container span, #btnExportExcel span, #periodPillsContainer button.bg-secondary-container span {
    color: #7A3E00 !important;
  }

  /* Bottom Verified Banner */
  main > div > div.bg-surface-container-low:last-child {
    background-color: #FFF8E1 !important;
    color: #7A3E00 !important;
    border: 1px solid #FFDEAA !important;
  }
  main > div > div.bg-surface-container-low:last-child .text-primary {
    color: #FF8F00 !important;
  }
  main > div > div.bg-surface-container-low:last-child .text-on-surface-variant {
    color: #8C5300 !important;
  }
  main > div > div.bg-surface-container-low:last-child button {
    color: #E67E00 !important;
  }

  /* Sidebar Theme Enforced */
  aside {
    background-color: #4E2600 !important;
    color: #FFF8F5 !important;
  }
  aside a, aside span, aside .text-on-surface-variant {
    color: #FFEADD !important;
  }
  aside [aria-current="page"], aside [data-active-classes] {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  aside [aria-current="page"] span, aside [aria-current="page"] * {
    color: #7A3E00 !important;
  }
  aside .bg-surface-container-lowest {
    background-color: #4E2600 !important;
  }
  aside .bg-primary-container {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  aside .bg-primary-container span {
    color: #7A3E00 !important;
  }

  /* Sidebar admin kanonis (disamakan dengan layar admin lain) */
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
</style><style id="zv-mobile-fix">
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
</head><body class="bg-background font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-laporan" href="/halaman/laporan-penjualan" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Laporan Penjualan</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-background px-space-xl py-space-xl"><div class="flex flex-col w-full">
<!-- Top Breadcrumb & Header Section -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="/halaman/admin">Zelva Shop Admin</a>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/laporan-penjualan">Laporan</a>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<span class="text-primary font-semibold">Laporan Penjualan</span>
</div>
<div class="flex flex-wrap items-center gap-space-sm mt-1">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Laporan &amp; Analitik Penjualan</h1>
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-sm py-1 rounded-full">
<span class="w-2 h-2 rounded-full bg-primary-container" style="background-color: rgb(230, 126, 0) !important;"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Data Terakhir Diperbarui: Hari Ini, 14:00 WIB</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Pantau performa pendapatan, volume pesanan, margin laba kotor, dan komparasi penjualan antar periode secara transparan.
      </p>
</div>
<!-- Export Action Buttons (Right aligned) -->
<div class="flex items-center gap-space-sm self-start lg:self-auto">
<button class="flex items-center gap-space-xs bg-surface-container-lowest hover:bg-surface-container-low text-primary-container px-space-md h-11 rounded-lg font-label-lg text-label-lg shadow-sm transition-all active:scale-95" id="btnExportExcel" onclick="downloadExcelMock()" title="Unduh data dalam format Spreadsheet" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">table_view</span>
<span>Ekspor Excel (.xlsx)</span>
</button>
<button class="flex items-center gap-space-xs bg-primary-container hover:bg-primary text-on-primary px-space-md h-11 rounded-lg font-label-lg text-label-lg shadow-sm transition-all active:scale-95" onclick="window.print()" title="Cetak ringkasan halaman atau simpan PDF" type="button">
<span class="material-symbols-outlined text-[20px]">print</span>
<span>Cetak / Ekspor PDF</span>
</button>
</div>
</div>
<!-- Filter & Period Selector Bar -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm mb-space-lg flex flex-col gap-space-md">
<!-- Quick Select Pills & Custom Range -->
<div class="flex flex-wrap items-center justify-between gap-space-md">
<!-- Period Pills -->
<div class="flex flex-wrap items-center gap-space-xs" id="periodPillsContainer">
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="selectPeriod(this, 'Hari Ini')" type="button">Hari Ini</button>
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="selectPeriod(this, '7 Hari Terakhir')" type="button">7 Hari Terakhir</button>
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-secondary-container text-primary-container font-semibold transition-colors" onclick="selectPeriod(this, 'Bulan Ini')" type="button">Bulan Ini</button>
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="selectPeriod(this, 'Kuartal Ini')" type="button">Kuartal Ini</button>
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="selectPeriod(this, 'Tahun Ini')" type="button">Tahun Ini</button>
<button class="px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="selectPeriod(this, 'Kustom')" type="button">Kustom</button>
</div>
<!-- Date Range Display Pill -->
<div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-2 rounded-lg">
<span class="material-symbols-outlined text-[20px] text-primary">calendar_month</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant leading-none">Rentang Periode Aktif</span>
<span class="font-label-md text-label-md text-on-surface font-semibold" id="activeDateRange">01 Mei 2024 - 31 Mei 2024 (Bulan Ini)</span>
</div>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant ml-space-xs">expand_more</span>
</div>
</div>
<!-- Secondary Filters (Category, Channels, Status) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md pt-space-xs">
<!-- Filter Kategori -->
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface-variant font-medium">Kategori Produk</label>
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">category</span>
<select class="w-full h-10 pl-9 pr-8 bg-surface-container-low text-on-surface font-body-sm text-body-sm rounded-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all cursor-pointer appearance-none">
<option selected="" value="all">Semua Kategori</option>
<option value="produk">Rumah Tangga</option>
<option value="produk">Elektronik</option>
<option value="produk">Fashion</option>
<option value="rumah">Rumah Tangga</option>
<option value="produk">Kecantikan &amp; Perawatan</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">unfold_more</span>
</div>
</div>
<!-- Filter Saluran -->
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface-variant font-medium">Saluran Penjualan</label>
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">storefront</span>
<select class="w-full h-10 pl-9 pr-8 bg-surface-container-low text-on-surface font-body-sm text-body-sm rounded-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all cursor-pointer appearance-none">
<option selected="" value="all">Semua Saluran (Website, Android, iOS, Marketplace)</option>
<option value="android">Aplikasi Mobile Android</option>
<option value="ios">Aplikasi Mobile iOS</option>
<option value="web">Website &amp; PWA Desktop</option>
<option value="marketplace">Integrasi Marketplace Hub</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">unfold_more</span>
</div>
</div>
<!-- Filter Gudang / Lokasi Hub -->
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface-variant font-medium">Gudang Distribusi / Hub</label>
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">warehouse</span>
<select class="w-full h-10 pl-9 pr-8 bg-surface-container-low text-on-surface font-body-sm text-body-sm rounded-lg focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all cursor-pointer appearance-none">
<option selected="" value="all">Semua Hub Distribusi (DKI &amp; Sekitarnya)</option>
<option value="hub-jkt">Gudang Zelva Jakarta Selatan (Pancoran)</option>
<option value="hub-bdg">Gudang Zelva Bandung</option>
<option value="hub-tng">Gudang Zelva Serpong BSD Tangerang</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">unfold_more</span>
</div>
</div>
</div>
</div>
<!-- 4 Summary KPI Metric Cards with Period Comparison -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1: Gross Revenue -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Total Omzet (Gross Revenue)</span>
<span class="font-headline-md text-headline-md text-on-surface font-extrabold mt-1">Rp 842.650.000</span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-container text-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">payments</span>
</div>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between">
<div class="flex items-center gap-1 text-primary-container font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[18px]">trending_up</span>
<span>+18.4%</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">vs Apr 2024 (Rp 711.5 Jt)</span>
</div>
</div>
<!-- Card 2: Order Volume -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Total Transaksi Selesai</span>
<span class="font-headline-md text-headline-md text-on-surface font-extrabold mt-1">4.892 <span class="font-body-md text-body-md font-normal text-on-surface-variant">Pesanan</span></span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-container text-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">shopping_bag</span>
</div>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between">
<div class="flex items-center gap-1 text-primary-container font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[18px]">trending_up</span>
<span>+12.6%</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">vs Apr 2024 (4.345 pesanan)</span>
</div>
</div>
<!-- Card 3: Average Order Value (AOV) -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Rata-Rata Nilai Order (AOV)</span>
<span class="font-headline-md text-headline-md text-on-surface font-extrabold mt-1">Rp 172.250</span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-container text-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">receipt</span>
</div>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between">
<div class="flex items-center gap-1 text-primary-container font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[18px]">trending_up</span>
<span>+5.1%</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">vs Apr 2024 (Rp 163.800)</span>
</div>
</div>
<!-- Card 4: Gross Profit & Margin -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Estimasi Laba Kotor</span>
<span class="bg-secondary-container text-primary font-label-sm text-label-sm px-1.5 py-0.5 rounded font-bold">26.0% Margin</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface font-extrabold mt-1">Rp 219.089.000</span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-container text-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">percent</span>
</div>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between">
<div class="flex items-center gap-1 text-primary-container font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[18px]">trending_up</span>
<span>+21.8%</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">vs Apr 2024 (Rp 180 Jt)</span>
</div>
</div>
</div>
<!-- Monthly Revenue & Profit Chart Section -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm mb-space-lg flex flex-col">
<!-- Header of Chart -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm mb-space-lg">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Pendapatan Bulanan (Tahun Berjalan 2024)</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">Komparasi Omzet Kotor (Gross Sales) vs Laba Kotor (Gross Profit) dari Januari hingga Mei 2024</span>
</div>
<!-- Legends -->
<div class="flex items-center flex-wrap gap-space-md">
<div class="flex items-center gap-space-xs">
<span class="w-3.5 h-3.5 rounded bg-primary-container"></span>
<span class="font-label-md text-label-md text-on-surface">Omzet Kotor</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="w-3.5 h-3.5 rounded bg-primary-fixed-dim"></span>
<span class="font-label-md text-label-md text-on-surface">Laba Kotor</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="w-4 h-0.5 border-b-2 border-dashed border-outline"></span>
<span class="font-label-md text-label-md text-on-surface-variant">Target Realisasi (Rp 800 Jt)</span>
</div>
</div>
</div>
<!-- Chart Visual Canvas (CSS & Clean Flex/SVG Columns) -->
<div class="relative w-full h-80 pt-6 flex flex-col justify-between">
<!-- Target Line Indicator -->
<div class="absolute inset-x-0 top-[22%] z-0 flex items-center pointer-events-none">
<div class="w-full border-b border-dashed border-outline-variant"></div>
<span class="absolute right-0 -top-4 font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">Target Rp 800 Jt</span>
</div>
<!-- Chart Bars Area -->
<div class="relative z-10 w-full h-64 flex items-end justify-between px-space-md md:px-space-xl">
<!-- Jan -->
<div class="group flex flex-col items-center flex-1 max-w-[120px] transition-all">
<div class="w-full flex items-end justify-center gap-1.5 md:gap-3 h-52">
<!-- Omzet Bar 620M (62%) -->
<div class="w-5 md:w-8 bg-primary-container rounded-t-lg transition-all group-hover:brightness-110" style="height: 62%;"></div>
<!-- Laba Bar 155M (24%) -->
<div class="w-5 md:w-8 bg-primary-fixed-dim rounded-t-lg transition-all group-hover:brightness-110" style="height: 24%;"></div>
</div>
<div class="flex flex-col items-center mt-space-sm text-center">
<span class="font-label-md text-label-md text-on-surface font-semibold">Jan</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Rp 620 Jt</span>
</div>
</div>
<!-- Feb -->
<div class="group flex flex-col items-center flex-1 max-w-[120px] transition-all">
<div class="w-full flex items-end justify-center gap-1.5 md:gap-3 h-52">
<!-- Omzet Bar 680M (68%) -->
<div class="w-5 md:w-8 bg-primary-container rounded-t-lg transition-all group-hover:brightness-110" style="height: 68%;"></div>
<!-- Laba Bar 170M (26%) -->
<div class="w-5 md:w-8 bg-primary-fixed-dim rounded-t-lg transition-all group-hover:brightness-110" style="height: 26%;"></div>
</div>
<div class="flex flex-col items-center mt-space-sm text-center">
<span class="font-label-md text-label-md text-on-surface font-semibold">Feb</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Rp 680 Jt</span>
</div>
</div>
<!-- Mar (Ramadhan) -->
<div class="group flex flex-col items-center flex-1 max-w-[120px] transition-all">
<div class="w-full flex items-end justify-center gap-1.5 md:gap-3 h-52">
<!-- Omzet Bar 740M (74%) -->
<div class="w-5 md:w-8 bg-primary-container rounded-t-lg transition-all group-hover:brightness-110" style="height: 74%;"></div>
<!-- Laba Bar 192M (30%) -->
<div class="w-5 md:w-8 bg-primary-fixed-dim rounded-t-lg transition-all group-hover:brightness-110" style="height: 30%;"></div>
</div>
<div class="flex flex-col items-center mt-space-sm text-center">
<span class="font-label-md text-label-md text-on-surface font-semibold">Mar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Rp 740 Jt</span>
</div>
</div>
<!-- Apr (Lebaran) -->
<div class="group flex flex-col items-center flex-1 max-w-[120px] transition-all">
<div class="w-full flex items-end justify-center gap-1.5 md:gap-3 h-52">
<!-- Omzet Bar 790M (79%) -->
<div class="w-5 md:w-8 bg-primary-container rounded-t-lg transition-all group-hover:brightness-110" style="height: 79%;"></div>
<!-- Laba Bar 205M (32%) -->
<div class="w-5 md:w-8 bg-primary-fixed-dim rounded-t-lg transition-all group-hover:brightness-110" style="height: 32%;"></div>
</div>
<div class="flex flex-col items-center mt-space-sm text-center">
<span class="font-label-md text-label-md text-on-surface font-semibold">Apr</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Rp 790 Jt</span>
</div>
</div>
<!-- Mei (Active / Current Month with Tooltip Badge) -->
<div class="group relative flex flex-col items-center flex-1 max-w-[120px]">
<!-- Interactive Tooltip Pill -->
<div class="absolute -top-12 z-20 zv-chart-tip flex flex-col items-center bg-inverse-surface text-inverse-on-surface px-space-sm py-1 rounded shadow-lg whitespace-nowrap">
<span class="font-label-sm text-label-sm font-bold text-on-primary-container">Omzet: Rp 842,6 Jt (105% Target)</span>
<span class="font-label-sm text-label-sm opacity-80">Laba: Rp 219,0 Jt (26%)</span>
<div class="w-2 h-2 bg-inverse-surface rotate-45 -mb-1 mt-0.5"></div>
</div>
<div class="w-full flex items-end justify-center gap-1.5 md:gap-3 h-52">
<!-- Omzet Bar 842.6M (86%) -->
<div class="w-5 md:w-8 bg-primary rounded-t-lg shadow-sm transition-all" style="height: 86%;"></div>
<!-- Laba Bar 219M (36%) -->
<div class="w-5 md:w-8 bg-primary-fixed-dim rounded-t-lg shadow-sm transition-all" style="height: 36%;"></div>
</div>
<div class="flex flex-col items-center mt-space-sm text-center">
<span class="font-label-md text-label-md text-primary font-bold">Mei 2024</span>
<span class="font-label-sm text-label-sm text-primary font-semibold">Rp 842,6 Jt ★</span>
</div>
</div>
</div>
<!-- X-axis Base line -->
<div class="w-full h-1 bg-surface-container rounded-full"></div>
</div>
</div>
<!-- Table 1: Top Performing Products -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm mb-space-lg overflow-hidden flex flex-col">
<div class="p-space-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Penjualan per Produk (Top Performing Products)</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ringkasan produk dengan volume dan kontribusi pendapatan terbesar di bulan Mei 2024</span>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-primary-container flex items-center gap-1 font-semibold transition-colors" href="/halaman/manajemen-produk">
<span>Lihat Semua 148 Produk</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- Table Container -->
<div class="w-full overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-sm px-space-md text-center w-12">No</th>
<th class="py-space-sm px-space-md">Nama Produk &amp; SKU</th>
<th class="py-space-sm px-space-md">Kategori</th>
<th class="py-space-sm px-space-md text-right">Unit Terjual</th>
<th class="py-space-sm px-space-md text-right">Harga Rata-Rata</th>
<th class="py-space-sm px-space-md text-right">Total Omzet</th>
<th class="py-space-sm px-space-md text-right">Estimasi Laba Kotor</th>
<th class="py-space-sm px-space-md text-center">Kontribusi (%)</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-md text-body-md text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md text-center font-label-md text-label-md text-on-surface-variant">1</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">headphones</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Headphone Wireless ANC</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">SKU-HPH-01</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-label-sm text-label-sm">Elektronik</span>
</td>
<td class="py-space-md px-space-md text-right font-medium">1.840 pcs</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">Rp 38.500</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 70.840.000</td>
<td class="py-space-md px-space-md text-right font-semibold text-on-surface">Rp 21.252.000</td>
<td class="py-space-md px-space-md text-center">
<span class="bg-secondary-container text-primary-container px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">8.4%</span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md text-center font-label-md text-label-md text-on-surface-variant">2</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">watch</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Jam Tangan Analog Klasik</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">SKU-JAM-12</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-label-sm text-label-sm">Aksesoris</span>
</td>
<td class="py-space-md px-space-md text-right font-medium">520 pcs</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">Rp 115.000</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 59.800.000</td>
<td class="py-space-md px-space-md text-right font-semibold text-on-surface">Rp 17.940.000</td>
<td class="py-space-md px-space-md text-center">
<span class="bg-secondary-container text-primary-container px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">7.1%</span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md text-center font-label-md text-label-md text-on-surface-variant">3</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">eco</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Sepatu Lari Stealth Nitro</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">SKU-SPT-04</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-label-sm text-label-sm">Baru</span>
</td>
<td class="py-space-md px-space-md text-right font-medium">1.950 pcs</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">Rp 24.000</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 46.800.000</td>
<td class="py-space-md px-space-md text-right font-semibold text-on-surface">Rp 14.040.000</td>
<td class="py-space-md px-space-md text-center">
<span class="bg-secondary-container text-primary-container px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">5.5%</span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md text-center font-label-md text-label-md text-on-surface-variant">4</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">lightbulb</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Lampu LED Hemat Energi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">SKU-LMP-08</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-label-sm text-label-sm">Kebutuhan Pokok</span>
</td>
<td class="py-space-md px-space-md text-right font-medium">580 pcs</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">Rp 78.000</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 45.240.000</td>
<td class="py-space-md px-space-md text-right font-semibold text-on-surface">Rp 9.048.000</td>
<td class="py-space-md px-space-md text-center">
<span class="bg-secondary-container text-primary-container px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">5.4%</span>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md text-center font-label-md text-label-md text-on-surface-variant">5</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">battery_charging_full</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Power Bank 10000mAh (10 pcs)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">SKU-PWB-02</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-label-sm text-label-sm">Elektronik</span>
</td>
<td class="py-space-md px-space-md text-right font-medium">1.200 pcs</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">Rp 32.000</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 38.400.000</td>
<td class="py-space-md px-space-md text-right font-semibold text-on-surface">Rp 9.600.000</td>
<td class="py-space-md px-space-md text-center">
<span class="bg-secondary-container text-primary-container px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">4.6%</span>
</td>
</tr>
</tbody>
<!-- Sticky / Emphasized Totals Row -->
<tfoot>
<tr class="bg-surface-container-high text-on-surface font-semibold border-t-2 border-surface-container-highest">
<td class="py-space-md px-space-md text-left font-label-lg text-label-lg" colspan="3">
<span class="text-primary font-bold">TOTAL 5 PRODUK UNGGULAN</span>
</td>
<td class="py-space-md px-space-md text-right font-label-lg text-label-lg">6.090 Unit</td>
<td class="py-space-md px-space-md text-right text-on-surface-variant">-</td>
<td class="py-space-md px-space-md text-right font-headline-sm text-headline-sm text-primary font-bold">Rp 261.080.000</td>
<td class="py-space-md px-space-md text-right font-headline-sm text-headline-sm text-on-surface font-bold">Rp 71.880.000</td>
<td class="py-space-md px-space-md text-center font-bold text-primary-container">31.0%</td>
</tr>
</tfoot>
</table>
</div>
</div>
<!-- Table 2: Sales Breakdown by Category -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm mb-space-lg overflow-hidden flex flex-col">
<div class="p-space-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Penjualan per Kategori (Category Breakdown)</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">Distribusi omzet, volume transaksi, dan margin keuntungan antar klasifikasi katalog</span>
</div>
<div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant bg-surface-container px-space-sm py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px]">pie_chart</span>
<span>5 Kategori Aktif</span>
</div>
</div>
<!-- Table Container -->
<div class="w-full overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-sm px-space-md">Kategori Utama</th>
<th class="py-space-sm px-space-md text-center">Jumlah SKU Aktif</th>
<th class="py-space-sm px-space-md text-right">Volume Transaksi</th>
<th class="py-space-sm px-space-md text-right">Total Omzet (Rp)</th>
<th class="py-space-sm px-space-md text-center">Porsi Omzet</th>
<th class="py-space-sm px-space-md text-right">Margin Laba (%)</th>
<th class="py-space-sm px-space-md text-right">Total Laba Kotor (Rp)</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-md text-body-md text-on-surface">
<!-- Cat 1 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-3 h-3 rounded-full bg-primary-container"></div>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Rumah Tangga</span>
</div>
</td>
<td class="py-space-md px-space-md text-center text-on-surface-variant">48 SKU</td>
<td class="py-space-md px-space-md text-right font-medium">1.620 pesanan</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 269.648.000</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<div class="w-16 h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 32%;"></div>
</div>
<span class="font-label-sm text-label-sm font-semibold">32.0%</span>
</div>
</td>
<td class="py-space-md px-space-md text-right font-medium text-primary">28.5%</td>
<td class="py-space-md px-space-md text-right font-bold text-on-surface">Rp 76.850.000</td>
</tr>
<!-- Cat 2 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-3 h-3 rounded-full bg-primary"></div>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Elektronik</span>
</div>
</td>
<td class="py-space-md px-space-md text-center text-on-surface-variant">32 SKU</td>
<td class="py-space-md px-space-md text-right font-medium">1.150 pesanan</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 219.089.000</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<div class="w-16 h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full" style="width: 26%;"></div>
</div>
<span class="font-label-sm text-label-sm font-semibold">26.0%</span>
</div>
</td>
<td class="py-space-md px-space-md text-right font-medium text-primary">27.0%</td>
<td class="py-space-md px-space-md text-right font-bold text-on-surface">Rp 59.154.000</td>
</tr>
<!-- Cat 3 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-3 h-3 rounded-full bg-primary-fixed-dim"></div>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Fashion</span>
</div>
</td>
<td class="py-space-md px-space-md text-center text-on-surface-variant">36 SKU</td>
<td class="py-space-md px-space-md text-right font-medium">1.280 pesanan</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 185.383.000</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<div class="w-16 h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-fixed-dim rounded-full" style="width: 22%;"></div>
</div>
<span class="font-label-sm text-label-sm font-semibold">22.0%</span>
</div>
</td>
<td class="py-space-md px-space-md text-right font-medium text-primary">25.0%</td>
<td class="py-space-md px-space-md text-right font-bold text-on-surface">Rp 46.345.000</td>
</tr>
<!-- Cat 4 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-3 h-3 rounded-full bg-tertiary-fixed-dim"></div>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Rumah Tangga</span>
</div>
</td>
<td class="py-space-md px-space-md text-center text-on-surface-variant">20 SKU</td>
<td class="py-space-md px-space-md text-right font-medium">540 pesanan</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 101.118.000</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<div class="w-16 h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-tertiary-fixed-dim rounded-full" style="width: 12%;"></div>
</div>
<span class="font-label-sm text-label-sm font-semibold">12.0%</span>
</div>
</td>
<td class="py-space-md px-space-md text-right font-medium text-primary">18.0%</td>
<td class="py-space-md px-space-md text-right font-bold text-on-surface">Rp 18.201.000</td>
</tr>
<!-- Cat 5 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-3 h-3 rounded-full bg-secondary-fixed-dim"></div>
<span class="font-label-lg text-label-lg font-bold text-on-surface">Tas Ransel Kulit Premium</span>
</div>
</td>
<td class="py-space-md px-space-md text-center text-on-surface-variant">12 SKU</td>
<td class="py-space-md px-space-md text-right font-medium">302 pesanan</td>
<td class="py-space-md px-space-md text-right font-bold text-primary">Rp 67.412.000</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<div class="w-16 h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 8%;"></div>
</div>
<span class="font-label-sm text-label-sm font-semibold">8.0%</span>
</div>
</td>
<td class="py-space-md px-space-md text-right font-medium text-primary">27.5%</td>
<td class="py-space-md px-space-md text-right font-bold text-on-surface">Rp 18.539.000</td>
</tr>
</tbody>
<!-- Totals Row -->
<tfoot>
<tr class="bg-surface-container-high text-on-surface font-semibold border-t-2 border-surface-container-highest">
<td class="py-space-md px-space-md font-label-lg text-label-lg text-primary font-bold">TOTAL KESELURUHAN</td>
<td class="py-space-md px-space-md text-center font-label-lg text-label-lg font-bold">148 SKU</td>
<td class="py-space-md px-space-md text-right font-label-lg text-label-lg font-bold">4.892 Pesanan</td>
<td class="py-space-md px-space-md text-right font-headline-sm text-headline-sm text-primary font-bold">Rp 842.650.000</td>
<td class="py-space-md px-space-md text-center font-bold text-primary-container">100.0%</td>
<td class="py-space-md px-space-md text-right font-label-lg text-label-lg font-bold text-primary">26.0% (Rata-rata)</td>
<td class="py-space-md px-space-md text-right font-headline-sm text-headline-sm text-on-surface font-bold">Rp 219.089.000</td>
</tr>
</tfoot>
</table>
</div>
</div>
<!-- Financial Notes & Verification Audit Footer -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[24px] text-primary">verified_user</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Laporan Terverifikasi Sistem Rekonsiliasi Otomatis</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Seluruh data penjualan, retur, dan komisi payment gateway telah diaudit &amp; sinkron dengan pembukuan Hub Jakarta.</span>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">HASH: 9A8F-TK-202405-FIN</span>
<button class="text-primary hover:text-primary-container font-label-md text-label-md font-semibold underline underline-offset-4" type="button">Log Rekonsiliasi</button>
</div>
</div>
</div>
<script>
  function selectPeriod(btn, label) {
    const parent = document.getElementById('periodPillsContainer');
    const buttons = parent.querySelectorAll('button');
    buttons.forEach(b => {
      b.className = 'px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors';
    });
    btn.className = 'px-space-md py-1.5 rounded-full font-label-md text-label-md bg-secondary-container text-primary-container font-semibold transition-colors';
    
    const rangeDisplay = document.getElementById('activeDateRange');
    if (label === 'Hari Ini') {
      rangeDisplay.innerText = '31 Mei 2024 (Hari Ini)';
    } else if (label === '7 Hari Terakhir') {
      rangeDisplay.innerText = '25 Mei 2024 - 31 Mei 2024 (7 Hari)';
    } else if (label === 'Bulan Ini') {
      rangeDisplay.innerText = '01 Mei 2024 - 31 Mei 2024 (Bulan Ini)';
    } else if (label === 'Kuartal Ini') {
      rangeDisplay.innerText = '01 Apr 2024 - 30 Jun 2024 (Q2 2024)';
    } else if (label === 'Tahun Ini') {
      rangeDisplay.innerText = '01 Jan 2024 - 31 Des 2024 (YTD 2024)';
    } else {
      rangeDisplay.innerText = 'Pilih Rentang Tanggal Manual...';
    }
  }

  function downloadExcelMock() {
    const btn = document.getElementById('btnExportExcel');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">rebaru</span><span>Menyiapkan .xlsx...</span>';
    setTimeout(() => {
      btn.innerHTML = originalText;
      alert('File "Laporan_Penjualan_Zelva Shop_Mei_2024.xlsx" berhasil disiapkan dan mulai diunduh.');
    }, 900);
  }
</script></main></div>









<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999;" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.656.188.328.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.625 1.609.328.156.516.141.703-.078.188-.219.813-.938 1.031-1.266.219-.328.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>