<?php
// Zelva Shop — Manajemen Pembayaran (/halaman/manajemen-pembayaran)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html class="light" lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;0,800;1,400&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Manajemen Pembayaran</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface px-space-xl py-space-lg"><div class="flex flex-col w-full pb-space-xl">
<!-- Top Breadcrumb & Page Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-outline">
<a href="/halaman/admin" class="hover:text-primary transition-colors cursor-pointer">Zelva Shop Admin</a>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<span>Keuangan &amp; Transaksi</span>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<span class="text-primary font-bold">Manajemen Pembayaran</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 32px; font-weight: 800;">Manajemen &amp; Konfigurasi Pembayaran</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Atur gateway pembayaran aktif, biaya admin transaksi, dan verifikasi mutasi transfer manual dari pelanggan.
      </p>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface-container-low transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Unduh Rekap Finansial</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>Tambah Rekening / Saluran</span>
</button>
</div>
</div>
<!-- Metric Summary Cards (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
<!-- Card 1: Omzet Hari Ini -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm relative overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-primary/5 pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-outline font-semibold">Total Transaksi Hari Ini</span>
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">payments</span>
</div>
</div>
<div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">Rp 42.850.000</div>
<div class="flex items-center gap-space-xs mt-space-xs">
<span class="inline-flex items-center text-primary font-label-md text-label-md font-bold bg-primary-fixed/30 px-1.5 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">trending_up</span> +14.2%
          </span>
<span class="font-body-sm text-body-sm text-outline">184 transaksi berhasil</span>
</div>
</div>
</div>
<!-- Card 2: Menunggu Verifikasi (High Priority) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm relative overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-tertiary-fixed/40 pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-tertiary font-bold">Perlu Verifikasi Manual</span>
<div class="w-9 h-9 rounded-lg bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
<span class="material-symbols-outlined text-[20px]">assignment_late</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-tertiary font-extrabold tracking-tight">7 Transaksi</span>
</div>
<div class="flex items-center gap-space-xs mt-space-xs">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-tertiary-fixed bg-tertiary-fixed-dim/40 px-2 py-0.5 rounded-full font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary animate-ping"></span>
            Perlu cek bukti transfer segera
          </span>
</div>
</div>
</div>
<!-- Card 3: Gateway Health -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm relative overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-outline font-semibold">Sukses Gateway Otomatis</span>
<div class="w-9 h-9 rounded-lg bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
</div>
</div>
<div>
<div class="font-headline-lg text-headline-lg text-primary font-extrabold tracking-tight">98.4%</div>
<div class="flex items-center gap-space-xs mt-space-xs">
<span class="w-2 h-2 rounded-full bg-primary-container"></span>
<span class="font-body-sm text-body-sm text-outline">QRIS &amp; VA gateway optimal</span>
</div>
</div>
</div>
<!-- Card 4: Settlement / Saldo Siap Tarik -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm relative overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-outline font-semibold">Saldo Settlement Tersedia</span>
<div class="w-9 h-9 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
</div>
</div>
<div class="flex items-end justify-between">
<div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">Rp 128.450.000</div>
<span class="font-body-sm text-body-sm text-outline">Siap cair ke Rekening Operasional</span>
</div>
<button class="px-space-sm py-1.5 bg-primary-container text-on-primary font-label-md text-label-md rounded-lg hover:bg-primary transition-all shrink-0" type="button">
          Tarik Saldo
        </button>
</div>
</div>
</div>
<!-- Section 2: Payment Method Channels Cards -->
<div class="flex flex-col gap-space-md mb-space-xl">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 20px; font-weight: 700;">Metode Pembayaran Aktif di Checkout</h2>
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-bold">
          5 Metode Tersedia
        </span>
</div>
<span class="font-body-sm text-body-sm text-outline">Pelanggan dapat memilih metode di bawah ini pada halaman pembayaran akhir.</span>
</div>
<!-- 5 Horizontal / Grid Method Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-space-md" style="border-radius: 0.75rem;">
<!-- 1. QRIS Dinamis -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm hover:shadow-md transition-all relative">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">qr_code_scanner</span>
</div>
<!-- Interactive Switch -->
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div>
<div class="flex items-center gap-1 font-headline-sm text-[15px] font-bold text-on-surface">
              QRIS Dinamis (All E-Wallet)
            </div>
<p class="font-body-sm text-body-sm text-outline mt-0.5 line-clamp-2">GoPay, OVO, ShopeePay, DANA, BCA QR, LinkAja.</p>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Provider</span>
<span class="font-semibold text-on-surface">Midtrans Gateway</span>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">MDR / Fee</span>
<span class="font-bold text-primary">0.7% (Merchant)</span>
</div>
<div class="font-label-sm text-label-sm text-outline truncate mt-1">NMID: ID1020048291048</div>
</div>
</div>
<div class="mt-space-md pt-space-xs">
<button class="w-full py-1.5 text-center font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container rounded-lg transition-colors" type="button">
            Pengaturan API &amp; Webhook
          </button>
</div>
</div>
<!-- 2. Virtual Account Bank -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm hover:shadow-md transition-all relative">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">account_balance</span>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div>
<div class="flex items-center gap-1 font-headline-sm text-[15px] font-bold text-on-surface">
              Virtual Account Otomatis
            </div>
<p class="font-body-sm text-body-sm text-outline mt-0.5 line-clamp-2">BCA, Mandiri, BRI, BNI, BSI terintegrasi.</p>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Verifikasi</span>
<span class="font-semibold text-primary">Real-time 24 Jam</span>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Biaya VA</span>
<span class="font-bold text-on-surface">Rp 2.500 / trx</span>
</div>
<div class="font-label-sm text-label-sm text-outline truncate mt-1">4 Bank Master Aktif</div>
</div>
</div>
<div class="mt-space-md pt-space-xs">
<button class="w-full py-1.5 text-center font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container rounded-lg transition-colors" type="button">
            Kelola Bank VA (4)
          </button>
</div>
</div>
<!-- 3. E-Wallet Direct -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm hover:shadow-md transition-all relative">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">wallet</span>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div>
<div class="flex items-center gap-1 font-headline-sm text-[15px] font-bold text-on-surface">
              E-Wallet Direct Link
            </div>
<p class="font-body-sm text-body-sm text-outline mt-0.5 line-clamp-2">GoPay Deeplink, ShopeePay direct check.</p>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Integrasi</span>
<span class="font-semibold text-on-surface">App Redirection</span>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">MDR Promosi</span>
<span class="font-bold text-primary">1.5% Cashback</span>
</div>
<div class="font-label-sm text-label-sm text-outline truncate mt-1">Status: Terhubung Aktif</div>
</div>
</div>
<div class="mt-space-md pt-space-xs">
<button class="w-full py-1.5 text-center font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container rounded-lg transition-colors" type="button">
            Konfigurasi Promosi
          </button>
</div>
</div>
<!-- 4. Transfer BCA Manual -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm hover:shadow-md transition-all relative">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-10 h-10 rounded-lg bg-tertiary-fixed flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-[24px]">contactless</span>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div>
<div class="flex items-center gap-1 font-headline-sm text-[15px] font-bold text-on-surface">
              Transfer Bank Manual
            </div>
<p class="font-body-sm text-body-sm text-outline mt-0.5 line-clamp-2">BCA Rekening Toko Resmi Zelva Shop.</p>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">No. Rekening</span>
<span class="font-bold text-on-surface">822-019-3388</span>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Atas Nama</span>
<span class="font-medium text-on-surface truncate">PT Toko Baru</span>
</div>
<div class="font-label-sm text-label-sm text-tertiary font-bold mt-1">Cek Bukti Manual (7 Antri)</div>
</div>
</div>
<div class="mt-space-md pt-space-xs">
<button class="w-full py-1.5 text-center font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container rounded-lg transition-colors" type="button">
            Ubah Nomor Rekening
          </button>
</div>
</div>
<!-- 5. Bayar di Tempat (COD) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col justify-between shadow-sm hover:shadow-md transition-all relative">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">local_shipping</span>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div>
<div class="flex items-center gap-1 font-headline-sm text-[15px] font-bold text-on-surface">
              Bayar di Tempat (COD)
            </div>
<p class="font-body-sm text-body-sm text-outline mt-0.5 line-clamp-2">Khusus radius hub &lt; 10 km.</p>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Batas Nilai</span>
<span class="font-semibold text-on-surface">Maks Rp 300.000</span>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline">Armada</span>
<span class="font-medium text-on-surface">Zelva Express</span>
</div>
<div class="font-label-sm text-label-sm text-primary font-bold mt-1">Area: Jabodetabek Hub</div>
</div>
</div>
<div class="mt-space-md pt-space-xs">
<button class="w-full py-1.5 text-center font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container rounded-lg transition-colors" type="button">
            Batasan Area &amp; Kurir COD
          </button>
</div>
</div>
</div>
</div>
<!-- Section 3: Transactions Audit Table with Status Tabs & Filters -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<!-- Status Tabs Header -->
<div class="p-space-md pb-0 flex flex-wrap items-center justify-between gap-space-md bg-surface-container-lowest">
<div class="flex items-center gap-space-xs overflow-x-auto pb-space-sm scrollbar-none">
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md bg-surface-container font-semibold text-on-surface hover:bg-surface-container-high transition-colors" type="button">
          Semua (191)
        </button>
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md bg-tertiary-fixed text-on-tertiary-fixed font-bold flex items-center gap-1.5 shadow-sm" type="button">
<span>Menunggu Verifikasi</span>
<span class="w-5 h-5 rounded-full bg-tertiary text-on-tertiary font-label-sm text-label-sm flex items-center justify-center">7</span>
</button>
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md text-outline hover:text-on-surface hover:bg-surface-container transition-colors" type="button">
          Berhasil (178)
        </button>
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md text-outline hover:text-on-surface hover:bg-surface-container transition-colors" type="button">
          Pending Gateway (4)
        </button>
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md text-outline hover:text-on-surface hover:bg-surface-container transition-colors" type="button">
          Gagal / Batal (2)
        </button>
<button class="px-space-md py-2 rounded-lg font-label-md text-label-md text-outline hover:text-on-surface hover:bg-surface-container transition-colors" type="button">
          Refund (0)
        </button>
</div>
<div class="flex items-center gap-space-xs pb-space-sm">
<span class="font-body-sm text-body-sm text-outline">Pembaruan otomatis tiap 30 detik</span>
<button class="p-1.5 text-primary hover:bg-surface-container rounded-lg" title="Rebaru" type="button">
<span class="material-symbols-outlined text-[18px]">sync</span>
</button>
</div>
</div>
<!-- Filters Bar -->
<div class="px-space-md py-space-sm bg-surface-container-low flex flex-col md:flex-row items-center justify-between gap-space-sm">
<div class="relative w-full md:w-80">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-outline">search</span>
<input class="w-full pl-9 pr-3 py-1.5 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Cari ID Transaksi, No. Order, Nama Pelanggan..." type="text">
</div>
<div class="flex flex-wrap items-center gap-space-xs w-full md:w-auto">
<select class="px-3 py-1.5 bg-surface-container-lowest rounded-lg font-label-md text-label-md text-on-surface focus:outline-none">
<option>Semua Metode Pembayaran</option>
<option>Transfer Manual BCA</option>
<option>QRIS Dinamis</option>
<option>Virtual Account</option>
<option>E-Wallet Direct</option>
<option>Cash on Delivery</option>
</select>
<select class="px-3 py-1.5 bg-surface-container-lowest rounded-lg font-label-md text-label-md text-on-surface focus:outline-none">
<option>Rentang Tanggal: Hari ini (24 Mei 2024)</option>
<option>7 Hari Terakhir</option>
<option>Bulan Ini</option>
<option>Pilih Rentang Kustom...</option>
</select>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-md text-label-md flex items-center gap-1 hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">tune</span>
          Filter
        </button>
</div>
</div>
<!-- Table Content -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
<th class="py-space-sm px-space-md font-semibold">ID Transaksi &amp; Referensi</th>
<th class="py-space-sm px-space-md font-semibold">No. Pesanan</th>
<th class="py-space-sm px-space-md font-semibold">Pelanggan</th>
<th class="py-space-sm px-space-md font-semibold">Metode Bayar</th>
<th class="py-space-sm px-space-md font-semibold">Nominal Total</th>
<th class="py-space-sm px-space-md font-semibold">Status</th>
<th class="py-space-sm px-space-md font-semibold">Waktu Dibuat</th>
<th class="py-space-sm px-space-md font-semibold text-right">Tindakan Admin</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm">
<!-- Row 1: Priority Verification (Modal trigger candidate) -->
<tr class="bg-tertiary-fixed/10 hover:bg-tertiary-fixed/20 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">TRX-20240524-8841</span>
<span class="text-outline font-mono text-[11px]">MUT-BCA-94825</span>
</div>
</td>
<td class="py-space-md px-space-md">
<a class="font-label-md text-label-md text-primary font-bold hover:underline" href="/halaman/manajemen-pesanan">#TS-94825</a>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center font-bold text-[11px]">
                  HG
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">Hendra Gunawan</span>
<span class="text-outline text-[11px]">0812-9988-7711</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-tertiary">contactless</span>
<span>BCA Transfer Manual</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 348.523</span>
<span class="text-[11px] text-tertiary font-medium">Kode unik: 523</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-bold animate-pulse">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                Perlu Verifikasi
              </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col text-outline">
<span>Hari ini, 11:15 WIB</span>
<span class="text-[11px]">12 menit lalu</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-space-md py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-sm hover:bg-primary transition-all flex items-center gap-1" onclick="document.getElementById('verification-modal').classList.remove('hidden')" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Verifikasi Bukti</span>
</button>
<button class="p-1.5 text-outline hover:text-on-surface rounded-lg hover:bg-surface-container" title="Menu lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 2: QRIS Success -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">TRX-20240524-8840</span>
<span class="text-outline font-mono text-[11px]">QRIS-GOPAY-49102</span>
</div>
</td>
<td class="py-space-md px-space-md">
<a class="font-label-md text-label-md text-primary font-bold hover:underline" href="/halaman/manajemen-pesanan">#TS-94824</a>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-[11px]">
                  SN
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">Siti Nurhaliza</span>
<span class="text-outline text-[11px]">siti.nur@gmail.com</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">qr_code_scanner</span>
<span>QRIS Dinamis (GoPay)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 175.000</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check</span>
                Berhasil
              </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col text-outline">
<span>Hari ini, 11:08 WIB</span>
<span class="text-[11px]">19 menit lalu</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button">
                  Detail Invoice
                </button>
<button class="p-1.5 text-outline hover:text-on-surface rounded-lg hover:bg-surface-container" title="Menu lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 3: Mandiri VA Success -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">TRX-20240524-8839</span>
<span class="text-outline font-mono text-[11px]">VA-MDR-8870829</span>
</div>
</td>
<td class="py-space-md px-space-md">
<a class="font-label-md text-label-md text-primary font-bold hover:underline" href="/halaman/manajemen-pesanan">#TS-94823</a>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center font-bold text-[11px]">
                  BP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">Budi Prasetyo</span>
<span class="text-outline text-[11px]">0813-8822-1100</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">account_balance</span>
<span>Mandiri Virtual Account</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 520.400</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check</span>
                Berhasil
              </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col text-outline">
<span>Hari ini, 10:52 WIB</span>
<span class="text-[11px]">35 menit lalu</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button">
                  Detail Invoice
                </button>
<button class="p-1.5 text-outline hover:text-on-surface rounded-lg hover:bg-surface-container" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Pending VA Gateway -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">TRX-20240524-8838</span>
<span class="text-outline font-mono text-[11px]">VA-BCA-390141</span>
</div>
</td>
<td class="py-space-md px-space-md">
<a class="font-label-md text-label-md text-primary font-bold hover:underline" href="/halaman/manajemen-pesanan">#TS-94821</a>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold text-[11px]">
                  AW
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">Agus Wibowo</span>
<span class="text-outline text-[11px]">0857-1122-3344</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">account_balance</span>
<span>BCA Virtual Account</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 89.000</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">history</span>
                Pending Gateway
              </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col text-outline">
<span>Hari ini, 10:45 WIB</span>
<span class="text-[11px]">Exp: 12:45 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button">
                  Kirim Ulang Notif
                </button>
<button class="p-1.5 text-outline hover:text-on-surface rounded-lg hover:bg-surface-container" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 5: COD (Cash on Delivery) -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">TRX-20240524-8837</span>
<span class="text-outline font-mono text-[11px]">COD-EXP-1102</span>
</div>
</td>
<td class="py-space-md px-space-md">
<a class="font-label-md text-label-md text-primary font-bold hover:underline" href="/halaman/manajemen-pesanan">#TS-94819</a>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold text-[11px]">
                  RW
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface">Rina Wijaya</span>
<span class="text-outline text-[11px]">0821-4455-6677</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-outline">local_shipping</span>
<span>COD (Tunai ke Kurir)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 210.000</span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">two_wheeler</span>
                Kurir Menuju Lokasi
              </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col text-outline">
<span>Hari ini, 09:30 WIB</span>
<span class="text-[11px]">Hub Pancoran</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button">
                  Lacak Kurir
                </button>
<button class="p-1.5 text-outline hover:text-on-surface rounded-lg hover:bg-surface-container" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination & Summary -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<span class="font-body-sm text-body-sm text-outline">
        Menampilkan <strong class="text-on-surface">1 - 5</strong> dari <strong class="text-on-surface">191</strong> total transaksi pembayaran
      </span>
<div class="flex items-center gap-space-xs">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-outline hover:text-on-surface font-label-md text-label-md disabled:opacity-50" disabled="" type="button">
          Sebelumnya
        </button>
<button class="w-8 h-8 rounded-lg bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center font-bold" type="button">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center hover:bg-surface-container-high" type="button">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center hover:bg-surface-container-high" type="button">3</button>
<span class="text-outline px-1">...</span>
<button class="w-8 h-8 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center hover:bg-surface-container-high" type="button">39</button>
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high" type="button">
          Selanjutnya
        </button>
</div>
</div>
</div>
<!-- Interactive Modal / Slide-Over Drawer for Proof Verification -->
<!-- Initially rendered in DOM and shown with clean UI, can be toggled via JS -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-space-md bg-inverse-surface/50 backdrop-blur-sm transition-opacity duration-200" id="verification-modal">
<div class="bg-surface-container-lowest w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[921px]" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<!-- Modal Header -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between border-b border-surface-container">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 22px; font-weight: 700;">Verifikasi Pembayaran Manual</h3>
<span class="px-2 py-0.5 rounded-md bg-tertiary-fixed font-label-sm text-label-sm text-on-tertiary-fixed font-bold">Pesanan #TS-94825</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Cocokkan bukti screenshot m-banking pelanggan dengan saldo mutasi rekening Zelva Shop.</span>
</div>
</div>
<button class="w-9 h-9 rounded-full bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors" onclick="document.getElementById('verification-modal').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Modal Body (Two-Column Layout: Proof on Left, Admin Action on Right) -->
<div class="p-space-lg grid grid-cols-1 md:grid-cols-12 gap-space-lg overflow-y-auto">
<!-- Left: Receipt Viewer Card (Realistic m-BCA format) -->
<div class="md:col-span-6 flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface font-bold">Bukti Transfer Diunggah</span>
<div class="flex items-center gap-1">
<button class="p-1 rounded text-primary hover:bg-surface-container font-label-sm text-label-sm flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">zoom_in</span>
                Perbesar
              </button>
<button class="p-1 rounded text-outline hover:text-on-surface font-label-sm text-label-sm flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">download</span>
                Unduh
              </button>
</div>
</div>
<!-- Realistic Digital Banking Receipt Mockup -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-md border border-surface-container flex flex-col relative overflow-hidden">
<!-- Simulated Bank Receipt Header -->
<div class="bg-[#002D62] text-white p-space-md -m-space-md mb-space-md flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[24px]">account_balance</span>
<span class="font-bold tracking-wider text-[15px]">m-BCA</span>
</div>
<span class="text-[11px] font-mono tracking-widest uppercase bg-white/20 px-2 py-0.5 rounded">TRANSFER BERHASIL</span>
</div>
<!-- Receipt Content Fields -->
<div class="space-y-2.5 font-mono text-[12px] text-on-surface pt-1">
<div class="flex justify-between border-b border-surface-container-high pb-1.5">
<span class="text-outline">TANGGAL/JAM</span>
<span class="font-semibold text-on-surface">24/05/2024 11:12:44</span>
</div>
<div class="flex justify-between border-b border-surface-container-high pb-1.5">
<span class="text-outline">NO. REFERENSI</span>
<span class="font-semibold text-on-surface">BCA-8841-948250</span>
</div>
<div class="flex flex-col border-b border-surface-container-high pb-1.5">
<span class="text-outline">DARI REKENING</span>
<span class="font-semibold text-on-surface">5210***891 - HENDRA GUNAWAN</span>
</div>
<div class="flex flex-col border-b border-surface-container-high pb-1.5">
<span class="text-outline">KE REKENING TOKO</span>
<span class="font-semibold text-on-surface">822-019-3388</span>
<span class="text-primary font-bold text-[11px]">PT ZELVA SHOP INDONESIA</span>
</div>
<div class="flex justify-between border-b border-surface-container-high pb-1.5 bg-primary-fixed/20 p-1.5 rounded">
<span class="font-bold text-primary">JUMLAH TRANSFER</span>
<span class="font-extrabold text-[15px] text-primary">Rp 348.523</span>
</div>
<div class="flex justify-between border-b border-surface-container-high pb-1.5">
<span class="text-outline">BERITA / CATATAN</span>
<span class="font-semibold text-on-surface">Pesanan TS-94825</span>
</div>
<div class="flex justify-between pt-1">
<span class="text-outline">STATUS MUTASI</span>
<span class="font-bold text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  TRANSAKSI BERHASIL
                </span>
</div>
</div>
<div class="mt-space-md p-2 rounded bg-surface-container-low text-[11px] text-outline flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">verified_user</span>
<span>Metadata gambar valid: Diupload via Zelva Shop Android App (11:14 WIB)</span>
</div>
</div>
</div>
<!-- Right: Verification Checks & Admin Confirmation Form -->
<div class="md:col-span-6 flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-on-surface font-bold">Ringkasan Validasi Sistem</span>
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-body-sm text-body-sm text-outline">Total Tagihan Pesanan</span>
<span class="font-headline-sm text-headline-sm font-extrabold text-on-surface">Rp 348.523</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm">
<span class="text-outline">Kode Unik Verifikasi</span>
<span class="font-mono font-bold text-primary bg-primary-fixed/30 px-2 py-0.5 rounded">+ Rp 523</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm">
<span class="text-outline">Rekening Penampung</span>
<span class="font-medium text-on-surface">BCA 822-019-3388 (IDR)</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm">
<span class="text-outline">Mutasi Terdeteksi di i-Bank</span>
<span class="font-bold text-primary flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                  Ada di Mutasi (11:12 WIB)
                </span>
</div>
</div>
<!-- Validation Checklist Checklist Items -->
<div class="space-y-space-xs mt-space-xs">
<label class="flex items-center gap-space-sm p-2 rounded-lg bg-surface-container-lowest border border-surface-container hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-primary" type="checkbox">
<span class="font-label-md text-label-md text-on-surface">Nominal transfer persis sama (<strong class="text-primary">Rp 348.523</strong>)</span>
</label>
<label class="flex items-center gap-space-sm p-2 rounded-lg bg-surface-container-lowest border border-surface-container hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-primary" type="checkbox">
<span class="font-label-md text-label-md text-on-surface">Nama rekening pengirim sesuai profil (<strong class="text-on-surface">Hendra Gunawan</strong>)</span>
</label>
<label class="flex items-center gap-space-sm p-2 rounded-lg bg-surface-container-lowest border border-surface-container hover:bg-surface-container-low cursor-pointer transition-colors">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-primary" type="checkbox">
<span class="font-label-md text-label-md text-on-surface">Tanggal dan jam transfer valid dalam batas waktu yang ditentukan</span>
</label>
</div>
<!-- Admin Internal Note -->
<div class="mt-space-xs">
<label class="font-label-sm text-label-sm text-outline font-semibold mb-1 block">Catatan Verifikator (Opsional)</label>
<input class="w-full px-3 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-1 focus:ring-primary" type="text" value="Mutasi BCA jam 11:12 cocok, resi m-BCA valid.">
</div>
<label class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-1 cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-primary" type="checkbox">
<span>Kirim notifikasi WhatsApp &amp; Email lunas otomatis ke pembeli</span>
</label>
</div>
<!-- Action Buttons -->
<div class="flex items-center justify-end gap-space-sm pt-space-md border-t border-surface-container">
<button class="px-space-md py-2.5 rounded-lg bg-error-container text-on-error-container font-label-md text-label-md font-bold hover:bg-error hover:text-on-error transition-colors flex items-center gap-1" onclick="alert('Pembayaran ditolak. Pelanggan diminta mengunggah ulang bukti transfer.'); document.getElementById('verification-modal').classList.add('hidden');" type="button">
<span class="material-symbols-outlined text-[18px]">cancel</span>
<span>Tolak (Minta Upload Ulang)</span>
</button>
<button class="px-space-lg py-2.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-md hover:bg-primary transition-all flex items-center gap-1.5" onclick="alert('Berhasil disetujui! Status Pesanan #TS-94825 telah berubah menjadi LUNAS dan diteruskan ke Hub Logistik.'); document.getElementById('verification-modal').classList.add('hidden');" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border-width: medium; border-style: none; border-color: currentcolor; border-image: none;">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Setujui &amp; Tandai Lunas</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
  // Simple micro-interaction: escape key closes modal
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      const modal = document.getElementById('verification-modal');
      if (modal) modal.classList.add('hidden');
    }
  });
</script></main></div>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" class="w-7 h-7 md:w-8 md:h-8"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5.016l-1.406 5.156 5.281-1.391c1.484.813 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969s-4.453-10-9.969-10zm5.813 14.125c-.25.703-1.438 1.344-2 1.438-.531.078-1.219.125-1.969-.109-.453-.141-1.047-.344-1.781-.656-3.109-1.344-5.141-4.469-5.297-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.625-.391.828-.391.203 0 .406 0 .594.016.188.016.438-.078.688.531.266.625.891 2.172.969 2.328.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.328.391-.469.516-.156.141-.313.297-.141.594.172.297.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.422 1.5.297.156.469.125.641-.078.172-.203.734-.859.938-1.156.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.719-.172 1.422z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>