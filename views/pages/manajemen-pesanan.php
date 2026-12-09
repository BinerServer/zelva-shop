<?php
// Zelva Shop — Manajemen Pesanan & Detail Order (/halaman/manajemen-pesanan)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-pesanan" href="/halaman/manajemen-pesanan" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Manajemen Pesanan</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Top Context / Breadcrumb Bar Indicator -->
<div class="px-margin pt-space-lg pb-space-sm flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-xs">
<a href="/halaman/admin" class="hover:text-primary transition-colors">Zelva Shop Admin</a>
<span class="text-outline">/</span>
<span>Pesanan</span>
<span class="text-outline">/</span>
<span class="text-primary font-bold">Manajemen Pesanan</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800;">Manajemen Pesanan Pelanggan</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Pantau alur transaksi, pemrosesan pesanan baru harian, pencetakan resi logistik, dan SLA pemenuhan produk.
      </p>
</div>
<!-- Quick Actions -->
<div class="flex items-center gap-space-sm self-start md:self-auto">
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest text-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined text-body-lg">download</span>
<span>Ekspor Laporan</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-md hover:bg-primary transition-all shadow-primary-container/20" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(224, 158, 0);">
<span class="material-symbols-outlined text-body-lg">print</span>
<span>Pembaruan Massal / Cetak</span>
</button>
</div>
</div>
<!-- 4 Key Metric Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter px-margin py-space-md">
<!-- Metric 1 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<a href="/halaman/admin" class="hover:text-primary transition-colors">Zelva Shop Admin</a>
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-body-lg">shopping_basket</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-headline-lg text-headline-lg text-on-surface leading-none">342</div>
<div class="flex items-center gap-space-xs mt-space-xs text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-sm">trending_up</span>
<span>+18.4% vs kemarin</span>
</div>
</div>
<div class="w-full bg-surface-container-low h-1 rounded-full mt-space-md overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 78%;"></div>
</div>
</div>
<!-- Metric 2 (Urgent SLA) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">Perlu Segera Diproses</span>
<span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
</div>
<div class="w-9 h-9 rounded-lg bg-tertiary-fixed flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-body-lg">timer</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-headline-lg text-headline-lg text-on-surface leading-none text-tertiary">28</div>
<div class="flex items-center gap-space-xs mt-space-xs text-tertiary font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-body-sm">warning</span>
<span>SLA darurat &lt; 45 menit</span>
</div>
</div>
<div class="w-full bg-tertiary-fixed h-1 rounded-full mt-space-md overflow-hidden">
<div class="bg-tertiary-container h-full rounded-full" style="width: 62%;"></div>
</div>
</div>
<!-- Metric 3 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Dalam Pengiriman Kurir</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-body-lg">local_shipping</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-headline-lg text-headline-lg text-on-surface leading-none">84</div>
<div class="flex items-center gap-space-xs mt-space-xs text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-sm">ac_unit</span>
<span>Armada aktif (12 armada)</span>
</div>
</div>
<div class="w-full bg-surface-container-low h-1 rounded-full mt-space-md overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 44%;"></div>
</div>
</div>
<!-- Metric 4 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Pesanan Selesai</span>
<div class="w-9 h-9 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-body-lg">check_circle</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-headline-lg text-headline-lg text-on-surface leading-none">216</div>
<div class="flex items-center gap-space-xs mt-space-xs text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-sm">task_alt</span>
<span>Tingkat sukses 98.6%</span>
</div>
</div>
<div class="w-full bg-surface-container-low h-1 rounded-full mt-space-md overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 92%;"></div>
</div>
</div>
</div>
<!-- Status Filter Tabs -->
<div class="px-margin pt-space-xs">
<div class="flex items-center gap-space-xs overflow-x-auto pb-space-xs border-b border-surface-container-high scrollbar-none">
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs text-on-surface-variant hover:bg-surface-container-low transition-colors whitespace-nowrap">
<span>Semua</span>
<span class="bg-surface-container-high px-space-xs py-0.5 rounded-full text-label-sm">342</span>
</button>
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs text-on-surface-variant hover:bg-surface-container-low transition-colors whitespace-nowrap">
<span>Menunggu Bayar</span>
<span class="bg-tertiary-fixed text-on-tertiary-fixed px-space-xs py-0.5 rounded-full text-label-sm font-bold">14</span>
</button>
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs bg-primary text-on-primary shadow-sm whitespace-nowrap" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(224, 158, 0);">
<span class="w-2 h-2 rounded-full bg-primary-fixed animate-ping"></span>
<span>Perlu Diproses</span>
<span class="bg-on-primary/20 text-on-primary px-space-xs py-0.5 rounded-full text-label-sm font-bold">28</span>
</button>
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs text-on-surface-variant hover:bg-surface-container-low transition-colors whitespace-nowrap">
<span>Dikirim (Armada)</span>
<span class="bg-surface-container-high px-space-xs py-0.5 rounded-full text-label-sm">84</span>
</button>
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs text-on-surface-variant hover:bg-surface-container-low transition-colors whitespace-nowrap">
<span>Selesai</span>
<span class="bg-surface-container-high px-space-xs py-0.5 rounded-full text-label-sm">206</span>
</button>
<button class="px-space-md py-space-sm rounded-full font-label-md text-label-md flex items-center gap-space-xs text-on-surface-variant hover:bg-surface-container-low transition-colors whitespace-nowrap">
<span>Dibatalkan</span>
<span class="bg-error-container text-on-error-container px-space-xs py-0.5 rounded-full text-label-sm">10</span>
</button>
</div>
</div>
<!-- Main Workstation Layout: Orders Table (Left) + Detail Slide-over Drawer (Right) -->
<div class="px-margin py-space-md flex flex-col xl:flex-row gap-gutter items-start">
<!-- LEFT PANEL: Orders Table Container -->
<div class="w-full xl:w-[58%] flex flex-col gap-space-md transition-all duration-300" id="table-container">
<!-- Toolbar & Interactive Filter Controls -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex flex-col md:flex-row items-center gap-space-sm">
<!-- Main Search Input -->
<div class="relative flex-1 w-full">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-body-md">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all" placeholder="Cari No. Order (#TS-...), nama pembeli, resi..." type="text">
</div>
<!-- Dropdown Filter: Logistics -->
<div class="flex items-center gap-space-xs w-full md:w-auto">
<select class="px-space-sm py-2 bg-surface-container-low rounded-lg font-label-md text-label-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container cursor-pointer">
<option>Semua Kurir</option>
<option>Zelva Express</option>
<option>GrabExpress Instant</option>
<option>GoSend Sameday</option>
</select>
<!-- Date Filter -->
<button class="flex items-center gap-space-xs px-space-sm py-2 bg-surface-container-low rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors whitespace-nowrap">
<span class="material-symbols-outlined text-body-md text-primary">calendar_today</span>
<span>24 Mei 2024</span>
</button>
</div>
</div>
<!-- Bulk Action Sub-bar -->
<div class="flex items-center justify-between pt-space-xs">
<div class="flex items-center gap-space-sm">
<label class="flex items-center gap-space-xs cursor-pointer">
<input class="w-4 h-4 rounded text-primary focus:ring-0 cursor-pointer accent-primary" type="checkbox">
<span class="font-label-sm text-label-sm text-on-surface-variant font-semibold">Pilih Semua Halaman Ini</span>
</label>
<span class="text-outline-variant">|</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">3 pesanan terpilih</span>
</div>
<div class="flex items-center gap-space-xs">
<button class="px-space-sm py-1.5 bg-surface-container-high text-primary font-label-sm text-label-sm rounded-lg hover:bg-surface-container-highest transition-colors flex items-center gap-space-xs" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(224, 158, 0);">
<span class="material-symbols-outlined text-body-sm">print</span>
<span>Cetak Label Pengiriman (3)</span>
</button>
<button class="px-space-sm py-1.5 bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm rounded-lg hover:bg-surface-container-highest transition-colors">
<span class="material-symbols-outlined text-body-sm">more_vert</span>
</button>
</div>
</div>
</div>
<!-- Table Section -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178); box-shadow: rgba(122, 62, 0, 0.05) 0px 2px 8px;">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="p-space-md w-10 text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</th>
<th class="py-space-md px-space-sm">No. Order &amp; Waktu</th>
<th class="py-space-md px-space-sm">Pelanggan</th>
<th class="py-space-md px-space-sm">Item Baru</th>
<th class="py-space-md px-space-sm">Total Belanja</th>
<th class="py-space-md px-space-sm">Status Pemenuhan</th>
<th class="py-space-md px-space-md text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y-0 text-on-surface font-body-sm text-body-sm">
<!-- ROW 1 (ACTIVE / SELECTED - Ratna Kusuma) -->
<tr class="bg-secondary-container/40 hover:bg-secondary-container/60 transition-colors cursor-pointer group">
<td class="p-space-md text-center">
<input checked="" class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">#TS-94821</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Hari ini, 10:42 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md font-bold text-on-surface">Ibu Ratna Kusuma</span>
<span class="bg-tertiary-fixed text-tertiary font-label-sm text-[10px] px-1 rounded font-bold">GOLD</span>
</div>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Kebayoran Baru, Jaksel</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary font-bold text-label-sm">
                      3
                    </div>
<span class="text-on-surface truncate max-w-[130px]" title="Headphone ANC, Sepatu Lari, Smartwatch">produk, produk +1</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 248.500</span>
<span class="text-primary font-label-sm text-label-sm flex items-center gap-0.5">
<span class="material-symbols-outlined text-[13px]">verified</span> QRIS (Lunas)
                    </span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-bold">
<span class="w-2 h-2 rounded-full bg-tertiary-container animate-ping"></span>
                    Perlu Diproses (SLA 28m)
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<div class="inline-flex items-center gap-space-xs">
<button class="px-space-sm py-1 bg-primary text-on-primary rounded font-label-sm text-label-sm shadow-sm hover:bg-primary-container transition-colors">
                      Detail
                    </button>
<button class="p-1 rounded text-outline hover:text-primary hover:bg-surface-container-high transition-colors" title="Cetak Surat Jalan">
<span class="material-symbols-outlined text-body-lg">print</span>
</button>
</div>
</td>
</tr>
<!-- ROW 2 (Hendra Wijaya) -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94820</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Hari ini, 10:35 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Hendra Wijaya</span>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Kelapa Gading, Jakut</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary font-bold text-label-sm">
                      5
                    </div>
<span class="text-on-surface truncate max-w-[130px]">Jam Tangan Analog Klasik, produk +3</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 412.000</span>
<span class="text-primary font-label-sm text-label-sm">BCA VA (Lunas)</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-surface-tint"></span>
                    Siap Dikirim
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<div class="inline-flex items-center gap-space-xs">
<button class="px-space-sm py-1 bg-surface-container-high text-on-surface rounded font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                      Detail
                    </button>
<button class="p-1 rounded text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-body-lg">print</span>
</button>
</div>
</td>
</tr>
<!-- ROW 3 (Siska Amelia) -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94819</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Hari ini, 10:18 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Siska Amelia</span>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Tebet Barat, Jaksel</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary font-bold text-label-sm">
                      2
                    </div>
<span class="text-on-surface truncate max-w-[130px]">Power Bank, Power Bank</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 94.900</span>
<span class="text-primary font-label-sm text-label-sm">ShopeePay (Lunas)</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">local_shipping</span>
                    Armada #04 (Di Jalan)
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<button class="px-space-sm py-1 bg-surface-container-high text-on-surface rounded font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                    Lacak
                  </button>
</td>
</tr>
<!-- ROW 4 (Budi Santoso) -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94818</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Hari ini, 09:55 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Budi Santoso</span>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Bintaro Sektor 7</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary font-bold text-label-sm">
                      4
                    </div>
<span class="text-on-surface truncate max-w-[130px]">Tas Ransel Kulit, Jam Tangan +2</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 160.500</span>
<span class="text-primary font-label-sm text-label-sm">Mandiri VA (Lunas)</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px] text-primary">check_circle</span>
                    Selesai Diterima
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<button class="px-space-sm py-1 bg-surface-container-high text-on-surface rounded font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                    Detail
                  </button>
</td>
</tr>
<!-- ROW 5 (Diana Lestari) -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">#TS-94812</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Hari ini, 08:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Diana Lestari</span>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Menteng, Jakpus</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary font-bold text-label-sm">
                      1
                    </div>
<span class="text-on-surface truncate max-w-[130px]">Sepatu Lari Velocity Pro A5</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 185.000</span>
<span class="text-tertiary font-label-sm text-label-sm">BRI VA (Pending)</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                    Menunggu Bayar
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<button class="px-space-sm py-1 bg-surface-container-high text-on-surface rounded font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                    Detail
                  </button>
</td>
</tr>
<!-- ROW 6 (Farhan Maulana) -->
<tr class="hover:bg-surface-container-low transition-colors cursor-pointer group opacity-75">
<td class="p-space-md text-center">
<input class="w-4 h-4 rounded text-primary accent-primary" type="checkbox">
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface line-through">#TS-94799</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Kemarin, 21:15 WIB</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Farhan Maulana</span>
<span class="text-on-surface-variant font-body-sm text-body-sm truncate max-w-[140px]">Cilandak, Jaksel</span>
</div>
</td>
<td class="py-space-md px-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-outline font-bold text-label-sm">
                      2
                    </div>
<span class="text-on-surface-variant truncate max-w-[130px]">produk, produk Sunpride</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-outline">Rp 64.000</span>
<span class="text-error font-label-sm text-label-sm">Batal</span>
</div>
</td>
<td class="py-space-md px-space-sm whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm">
                    Dibatalkan Pembeli
                  </span>
</td>
<td class="py-space-md px-space-md text-right whitespace-nowrap">
<button class="px-space-sm py-1 bg-surface-container-high text-outline rounded font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                    Detail
                  </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Controls -->
<div class="p-space-md bg-surface-container-lowest flex items-center justify-between border-t border-surface-container-high">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan 1-6 dari 342 transaksi pesanan</span>
<div class="flex items-center gap-space-xs">
<button class="p-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors" disabled="">
<span class="material-symbols-outlined text-body-md">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-bold">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">3</button>
<span class="text-outline">...</span>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">57</button>
<button class="p-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-body-md">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
<!-- RIGHT PANEL: Slide-over / Comprehensive Order Detail Drawer (42% width) -->
<div class="w-full xl:w-[42%] bg-surface-container-lowest rounded-2xl shadow-xl flex flex-col overflow-hidden transition-all duration-300" id="drawer-container" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178); box-shadow: rgba(122, 62, 0, 0.08) 0px 4px 16px;">
<!-- Drawer Header Bar -->
<div class="p-space-md bg-surface-container-low flex items-start justify-between">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold tracking-tight" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800;">Detail Pesanan #TS-94821</span>
<button class="text-primary hover:text-primary-container p-0.5" title="Salin ID Pesanan">
<span class="material-symbols-outlined text-body-md">content_copy</span>
</button>
</div>
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-bold">
<span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
              Diproses (SLA: 28 Menit)
            </span>
<span class="text-outline text-body-sm">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Hub Jakarta Selatan</span>
</div>
</div>
<div class="flex items-center gap-space-xs">
<button class="p-2 rounded-lg bg-surface-container-lowest text-primary hover:bg-primary hover:text-on-primary shadow-sm transition-all" title="Cetak Surat Jalan &amp; Label Resi">
<span class="material-symbols-outlined text-body-md">print</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-error-container hover:text-on-error-container shadow-sm transition-all" title="Tutup Detail">
<span class="material-symbols-outlined text-body-md">close</span>
</button>
</div>
</div>
<!-- Drawer Scrollable Content -->
<div class="p-space-md flex flex-col gap-space-lg max-h-[750px] overflow-y-auto">
<!-- Section 1: Vertical Timeline Stepper -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Status &amp; Alur Pemenuhan</span>
<span class="font-label-sm text-label-sm text-primary">ID: FLW-94821</span>
</div>
<div class="relative pl-6 space-y-4 pt-space-xs before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-surface-container-high">
<!-- Step 1 -->
<div class="relative flex items-start gap-space-sm group">
<div class="absolute -left-6 top-0.5 w-4 h-4 rounded-full bg-primary flex items-center justify-center text-on-primary ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[10px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Pesanan Dibuat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">24 Mei 2024, 10:40 WIB</span>
</div>
</div>
<!-- Step 2 -->
<div class="relative flex items-start gap-space-sm group">
<div class="absolute -left-6 top-0.5 w-4 h-4 rounded-full bg-primary flex items-center justify-center text-on-primary ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[10px]">check</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-on-surface font-semibold">Pembayaran Diverifikasi</span>
<span class="px-1.5 py-0.2 bg-primary-fixed text-primary font-label-sm text-[10px] rounded">QRIS GoPay</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">24 Mei 2024, 10:42 WIB</span>
</div>
</div>
<!-- Step 3 (Active) -->
<div class="relative flex items-start gap-space-sm group">
<div class="absolute -left-6 top-0.5 w-4 h-4 rounded-full bg-tertiary-container animate-pulse ring-4 ring-surface-container-lowest"></div>
<div class="flex flex-col p-space-xs bg-tertiary-fixed/30 rounded-lg -ml-1 w-full">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-tertiary font-bold">Sedang Dipacking di Gudang Hub Jakarta</span>
<span class="text-tertiary font-label-sm text-label-sm font-bold">10:48 WIB</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tahap Aktif • Petugas Packing: <strong>Siti Aisyah</strong></span>
</div>
</div>
<!-- Step 4 -->
<div class="relative flex items-start gap-space-sm group opacity-60">
<div class="absolute -left-6 top-0.5 w-4 h-4 rounded-full bg-surface-container-highest ring-4 ring-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Serah Terima Kurir &amp; Pengiriman</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Menunggu Pick-up armada Zelva Express</span>
</div>
</div>
<!-- Step 5 -->
<div class="relative flex items-start gap-space-sm group opacity-60">
<div class="absolute -left-6 top-0.5 w-4 h-4 rounded-full bg-surface-container-highest ring-4 ring-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Pesanan Diterima Pelanggan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Estimasi Tiba: 12:30 WIB</span>
</div>
</div>
</div>
</div>
<!-- Section 2: Customer Profile & Delivery Address Card -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-body-md">person_pin</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Informasi Penerima &amp; Lokasi</span>
</div>
<span class="bg-surface-container-highest text-primary font-label-sm text-label-sm px-space-xs py-0.5 rounded-full font-bold">
              Member Loyal (24 Transaksi)
            </span>
</div>
<div class="flex flex-col gap-1 mt-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg font-bold text-on-surface">Ibu Ratna Kusuma</span>
<a class="text-primary font-label-sm text-label-sm flex items-center gap-1 hover:underline" href="https://wa.me/6281289219920" target="_blank">
<span class="material-symbols-outlined text-[14px]">chat</span> +62 812-8921-9920
              </a>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Jl. Wijaya Timur Raya No. 42B, RT 04/RW 02, Melawai, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12160
            </p>
</div>
<!-- Note for Courier -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg flex items-start gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-body-md shrink-0">inventory</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-tertiary">Instruksi Khusus Pengiriman:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant italic">
                "Tolong titipkan di pos satpam gerbang depan jika tidak ada yang membukakan pintu. Paket mohon tidak terkena sinar matahari langsung."
              </p>
</div>
</div>
</div>
<!-- Section 3: Ordered Products Breakdown with Thumbnails -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Item Dalam Pesanan (3 Item)</span>
<span class="font-label-sm text-label-sm text-outline">Total Bobot: ~2.5 kg</span>
</div>
<div class="flex flex-col gap-space-xs">
<!-- Item 1 -->
<div class="p-space-sm bg-surface-container-low/60 rounded-xl flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-14 h-14 rounded-lg object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Headphone Wireless ANC</span>
<div class="flex items-center gap-space-xs text-body-sm text-outline">
<span>SKU: SKU-HPH-01</span>
<span>•</span>
<span>1 pcs</span>
</div>
<span class="font-body-sm text-body-sm text-primary font-semibold">Rp 38.500 <span class="text-outline font-normal">x 1</span></span>
</div>
</div>
<span class="font-label-md text-label-md font-bold text-on-surface whitespace-nowrap">Rp 38.500</span>
</div>
<!-- Item 2 -->
<div class="p-space-sm bg-surface-container-low/60 rounded-xl flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-14 h-14 rounded-lg object-cover" data-alt="Produk Zelva Shop" src="/assets/products/headphone-hitam.png">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Sepatu Lari Stealth Nitro</span>
<div class="flex items-center gap-space-xs text-body-sm text-outline">
<span>SKU: SKU-SPT-04</span>
<span>•</span>
<span>2 Pack</span>
</div>
<span class="font-body-sm text-body-sm text-primary font-semibold">Rp 24.000 <span class="text-outline font-normal">x 2</span></span>
</div>
</div>
<span class="font-label-md text-label-md font-bold text-on-surface whitespace-nowrap">Rp 48.000</span>
</div>
<!-- Item 3 -->
<div class="p-space-sm bg-surface-container-low/60 rounded-xl flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<img class="w-14 h-14 rounded-lg object-cover" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-hitam-hijau.png">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Sepatu Lari Velocity Pro Premium</span>
<div class="flex items-center gap-space-xs text-body-sm text-outline">
<span>SKU: SKU-SPT-08</span>
<span>•</span>
<span>1 pcs</span>
</div>
<span class="font-body-sm text-body-sm text-primary font-semibold">Rp 145.000 <span class="text-outline font-normal">x 1</span></span>
</div>
</div>
<span class="font-label-md text-label-md font-bold text-on-surface whitespace-nowrap">Rp 145.000</span>
</div>
</div>
<!-- Free packaging note -->
<div class="p-space-xs px-space-sm bg-primary-fixed/20 rounded-lg flex items-center gap-space-xs mt-space-xs text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">eco</span>
<span>Kemasan Aman + Bubble Wrap Baru: <strong>Gratis (Standar SOP Zelva Shop)</strong></span>
</div>
</div>
<!-- Section 4: Logistic Assignment & Tracking Input -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface font-bold">Penetapan Logistik &amp; Kurir</span>
<span class="text-primary font-label-sm text-label-sm font-semibold flex items-center gap-1 cursor-pointer hover:underline">
<span class="material-symbols-outlined text-[14px]">autorenew</span> Resi Otomatis
            </span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface-variant font-medium">Metode Kurir</label>
<select class="w-full bg-surface-container-lowest px-space-sm py-2 rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-1 focus:ring-primary-container">
<option selected="">Zelva Express</option>
<option>GrabExpress Instant Car</option>
<option>GoSend Instant</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface-variant font-medium">Nomor Resi / AWB</label>
<input class="w-full bg-surface-container-lowest px-space-sm py-2 rounded-lg font-body-sm text-body-sm font-mono text-on-surface focus:outline-none focus:ring-1 focus:ring-primary-container" type="text" value="TSX-JKT-89210492">
</div>
</div>
<!-- Driver Assignment Badge -->
<div class="flex items-center justify-between bg-surface-container-lowest p-space-sm rounded-lg mt-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-body-lg">two_wheeler</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-surface">Pak Joko Susilo (Armada #04)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Motor Box Termal • B 4821 TKS</span>
</div>
</div>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-on-surface-variant font-label-sm text-[11px]">Siap Muat</span>
</div>
</div>
<!-- Section 5: Financial & Payment Breakdown -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider mb-space-xs">Rincian Pembayaran</span>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Subtotal Produk (3 item)</span>
<span>Rp 231.500</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Ongkos Kirim (Sameday)</span>
<span>Rp 25.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-primary font-medium">
<span>Diskon Voucher ("ZELVAHEMAT")</span>
<span>-Rp 12.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Asuransi Produk &amp; Kualitas</span>
<span>Rp 4.000</span>
</div>
<div class="my-space-xs pt-space-xs border-t border-surface-container-high flex justify-between items-center">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-extrabold text-on-surface">Total Transaksi</span>
<span class="font-body-sm text-[11px] text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Lunas via QRIS GoPay ID: TRX-GP-9921820
              </span>
</div>
<span class="font-headline-sm text-headline-sm font-extrabold text-primary" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800;">Rp 248.500</span>
</div>
</div>
</div>
<!-- Drawer Persistent Sticky Action Footer -->
<div class="p-space-md bg-surface-container-low border-t border-surface-container-high flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm">
<!-- Primary CTA Button -->
<button class="flex-1 py-space-sm px-space-md bg-primary text-on-primary font-label-lg text-label-lg rounded-xl shadow-md hover:bg-primary-container transition-all flex items-center justify-center gap-space-xs" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 800; border: 1px solid rgb(224, 158, 0);">
<span class="material-symbols-outlined text-body-lg">check_circle</span>
<span>Proses Pesanan (Siap Dikirim)</span>
</button>
<!-- Secondary Action: Print PDF Label -->
<button class="p-space-sm px-space-md bg-surface-container-lowest text-primary font-label-md text-label-md rounded-xl hover:bg-surface-container-high transition-colors flex items-center gap-space-xs shadow-sm" title="Unduh dan Cetak PDF Resi Thermal">
<span class="material-symbols-outlined text-body-lg">receipt_long</span>
<span class="hidden sm:inline">Cetak Resi</span>
</button>
</div>
<div class="flex items-center justify-between pt-1">
<button class="text-error font-label-sm text-label-sm hover:underline flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[14px]">cancel</span> Batalkan Pesanan Ini
          </button>
<span class="font-body-sm text-[11px] text-outline">Terakhir diperbarui: 1 menit yang lalu</span>
</div>
</div>
</div>
</div>
</div></main></div>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999;" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.004 2.667C8.64 2.667 2.667 8.64 2.667 16.004c0 2.353.615 4.652 1.783 6.678L2.56 29.333l6.817-1.788a13.28 13.28 0 0 0 6.627 1.788h.006c7.363 0 13.323-5.973 13.323-13.329 0-3.562-1.387-6.911-3.904-9.429a13.24 13.24 0 0 0-9.425-3.908zm0 24.435h-.005a11.08 11.08 0 0 1-5.647-1.545l-.405-.24-4.198 1.101 1.121-4.091-.264-.42a11.06 11.06 0 0 1-1.696-5.903c0-6.118 4.978-11.095 11.1-11.095 2.963 0 5.748 1.155 7.842 3.251a11.02 11.02 0 0 1 3.247 7.844c0 6.122-4.977 11.098-11.095 11.098zm6.086-8.313c-.334-.167-1.974-.974-2.28-.1085-.306-.111-.528-.167-.751.167-.222.334-.862 1.085-1.057 1.307-.195.223-.39.25-.724.084-.334-.167-1.41-.52-2.685-1.658-.992-.885-1.662-1.978-1.857-2.312-.195-.334-.021-.514.146-.681.15-.15.334-.39.501-.585.167-.195.222-.334.334-.557.111-.223.056-.418-.028-.585-.084-.167-.751-1.809-1.029-2.477-.271-.651-.546-.563-.751-.573-.194-.01-.417-.012-.64-.012-.222 0-.584.084-.89.418-.306.334-1.168 1.141-1.168 2.783s1.196 3.229 1.363 3.452c.167.223 2.353 3.594 5.702 5.04.797.344 1.419.55 1.904.704.8.254 1.528.218 2.104.132.642-.096 1.974-.807 2.252-1.587.278-.78.278-1.448.195-1.587-.084-.139-.306-.223-.64-.39z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>