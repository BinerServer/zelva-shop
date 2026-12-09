<?php
// Zelva Shop — Tambah Produk Baru (/halaman/tambah-produk)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><style>h1, h2, h3, .font-headline-lg, .font-headline-sm { font-family: 'Baloo 2', sans-serif !important; color: #7A3E00 !important; } .font-label-lg, .font-label-md, .font-label-sm { color: #7A3E00; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#0D2B23] text-on-primary z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary-fixed leading-none">Zelva Shop</span><span class="font-label-sm text-label-sm text-outline-variant tracking-wider uppercase">Merchant Portal</span></div></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-primary-container text-on-primary font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" data-path="admin-produk" href="/halaman/manajemen-produk" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-surface-container-high/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span><span class="font-label-sm text-label-sm text-primary-fixed">Gudang Zelva Jakarta</span></div><span class="material-symbols-outlined text-body-md text-outline-variant">swap_horiz</span></div></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><div class="pl-0 zv-shift-pad"><header class="fixed top-0 left-0  right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-margin zv-shift-left" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(255, 231, 184); color: rgb(122, 62, 0);"><button id="zv-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><span class="font-label-md text-label-md text-on-surface-variant">Zelva Shop Admin</span><span class="font-body-sm text-body-sm text-outline">/</span><span class="font-label-md text-label-md text-primary">Tambah Produk</span></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs w-64"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-secondary-container px-space-sm py-space-xs rounded-full" style="background-color: rgb(255, 224, 130) !important; color: rgb(122, 62, 0) !important;"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0) !important;"></span><span class="font-label-sm text-label-sm text-on-secondary-container">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-surface-container-high"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-on-surface">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-surface" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full pb-32">
<div class="px-margin pt-space-lg pb-space-md flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-outline font-label-md text-label-md"><a href="/halaman/admin" class="hover:text-primary transition-colors cursor-pointer">Zelva Shop Admin</a><span class="material-symbols-outlined text-[14px]">chevron_right</span><a href="/halaman/manajemen-produk" class="hover:text-primary transition-colors cursor-pointer">Produk &amp; Inventaris</a><span class="material-symbols-outlined text-[14px]">chevron_right</span><span class="text-primary font-bold">Tambah Produk Baru</span></div>
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<a class="w-10 h-10 rounded-xl bg-surface-container-lowest hover:bg-surface-container shadow-sm flex items-center justify-center text-on-surface-variant hover:text-primary transition-all group" href="/halaman/manajemen-produk">
<span class="material-symbols-outlined group-hover:-translate-x-0.5 transition-transform">arrow_back</span>
</a>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm flex-wrap">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Tambah Produk Baru</h1>
<span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
              Draft Baru (Otomatis tersimpan 1 mnt lalu)
            </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
            Lengkapi rincian produk, foto berkualitas tinggi, varian, dan inventaris untuk mulai berjualan di Zelva Shop.
          </p>
</div>
</div>
<div class="flex items-center gap-space-sm self-start lg:self-auto">
<button class="px-space-md h-10 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg flex items-center gap-space-xs transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">help_outline</span>
          Panduan Merchant
        </button>
</div>
</div>
</div>
<div class="px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-8 flex flex-col gap-space-lg"><a href="/halaman/admin" class="hover:text-primary transition-colors cursor-pointer">Zelva Shop Admin</a><span class="material-symbols-outlined text-[14px]">chevron_right</span><a href="/halaman/manajemen-produk" class="hover:text-primary transition-colors cursor-pointer">Produk &amp; Inventaris</a><span class="material-symbols-outlined text-[14px]">chevron_right</span><span class="text-primary font-bold">Tambah Produk Baru</span></div>
<!-- RIGHT RAIL (32%) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Card 1: Foto & Media Produk -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Foto &amp; Media Produk</h2>
<span class="font-body-sm text-body-sm text-outline mt-0.5">Wajib min. 1 foto (Format PNG, JPG, WebP)</span>
</div>
<span class="px-2 py-0.5 rounded bg-primary-container/10 text-primary font-label-sm text-label-sm font-bold">3/8 Diunggah</span>
</div>
<!-- Upload Dropzone -->
<div class="p-space-md rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors flex flex-col items-center justify-center text-center cursor-pointer group">
<div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary group-hover:scale-110 transition-transform mb-2">
<span class="material-symbols-outlined text-[24px]">cloud_upload</span>
</div>
<span class="font-label-lg text-label-lg text-on-surface">Tarik &amp; lepas foto produk di sini</span>
<span class="font-body-sm text-body-sm text-outline mt-0.5">atau <strong class="text-primary hover:underline">Klik untuk Telusuri Galeri</strong></span>
<span class="font-label-sm text-label-sm text-outline mt-2">Maks. 5MB per file • Rasio 1:1 direkomendasikan</span>
</div>
<!-- Photo Grid with 4 slots -->
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<!-- Photo 1: Cover -->
<div class="relative group rounded-lg overflow-hidden bg-surface-container aspect-square shadow-sm">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
<span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-primary text-on-primary font-label-sm text-label-sm font-bold shadow-sm">
              Foto Utama
            </span>
<div class="absolute bottom-2 right-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded-full bg-surface-container-lowest text-on-surface flex items-center justify-center hover:bg-error hover:text-on-error transition-colors" title="Hapus foto" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
<div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity cursor-grab text-white">
<span class="material-symbols-outlined text-[18px]">drag_indicator</span>
</div>
</div>
<!-- Photo 2 -->
<div class="relative group rounded-lg overflow-hidden bg-surface-container aspect-square shadow-sm">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/velocity-pro.png">
<div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
<div class="absolute bottom-2 right-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded-full bg-surface-container-lowest text-on-surface flex items-center justify-center hover:bg-error hover:text-on-error transition-colors" title="Hapus foto" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
<div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity cursor-grab text-white">
<span class="material-symbols-outlined text-[18px]">drag_indicator</span>
</div>
</div>
<!-- Photo 3 -->
<div class="relative group rounded-lg overflow-hidden bg-surface-container aspect-square shadow-sm">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/hardcase.png">
<div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
<div class="absolute bottom-2 right-2 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded-full bg-surface-container-lowest text-on-surface flex items-center justify-center hover:bg-error hover:text-on-error transition-colors" title="Hapus foto" type="button">
<span class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
<div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity cursor-grab text-white">
<span class="material-symbols-outlined text-[18px]">drag_indicator</span>
</div>
</div>
<!-- Slot 4: Empty Add Button -->
<div class="rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors aspect-square flex flex-col items-center justify-center text-center p-space-xs cursor-pointer group">
<div class="w-8 h-8 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shadow-sm mb-1 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[20px]">add_a_photo</span>
</div>
<span class="font-label-md text-label-md text-on-surface font-bold">+ Tambah</span>
<span class="font-label-sm text-label-sm text-outline">Slot 4/8</span>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-tertiary mt-0.5">lightbulb</span>
<span><strong>Tips Foto Produk:</strong> Gunakan pencahayaan alami tanpa filter berlebih untuk menunjukkan kualitas dan warna asli produk.</span>
</div>
</section>
<!-- Card 2: Pengaturan Publikasi & Status Penjualan -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Visibilitas &amp; Penayangan</h2>
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Status Visibilitas</span>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-primary-fixed/20 cursor-pointer">
<input checked="" class="mt-1 text-primary focus:ring-0 accent-primary cursor-pointer" name="visibility" type="radio">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Aktif &amp; Tampil di Toko</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Produk dapat langsung dicari dan dibeli oleh pelanggan</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input class="mt-1 text-primary focus:ring-0 accent-primary cursor-pointer" name="visibility" type="radio">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Nonaktif / Arsip</span>
<span class="font-body-sm text-body-sm text-outline">Disembunyikan sementara tanpa menghapus data</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg hover:bg-surface-container-low cursor-pointer transition-colors">
<input class="mt-1 text-primary focus:ring-0 accent-primary cursor-pointer" name="visibility" type="radio">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Jadwalkan Tayang Otomatis</span>
<span class="font-body-sm text-body-sm text-outline">Tentukan tanggal promo besar untuk aktivasi otomatis</span>
</div>
</label>
</div>
<div class="h-[1px] bg-surface-container-high"></div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Label &amp; Badges Etalase</span>
<div class="flex flex-col gap-2 pt-1">
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-primary"></span> Stok Tersedia Hari Ini
              </span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-surface-tint"></span> 100% original Terverifikasi
              </span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-tertiary"></span> Promo Mingguan Zelva Shop
              </span>
</label>
</div>
</div>
<div class="h-[1px] bg-surface-container-high"></div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Kanal Distribusi</span>
<div class="flex flex-col gap-2 pt-1">
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Zelva Shop Consumer App (iOS/Android)</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Website Zelva Shop Storefront</span>
</label>
<label class="flex items-center gap-space-sm cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container focus:ring-0 accent-primary cursor-pointer" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Program Pasokan Mitra B2B</span>
</label>
</div>
</div>
</section>
<!-- Card 3: Quality Assurance Widget -->
<section class="bg-primary/5 rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm" style="background-color: rgb(255, 241, 233); border: 1px solid rgb(255, 220, 196);">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[20px]">verified</span>
<h3 class="font-label-lg text-label-lg font-bold">Standar Jaminan Mutu Zelva Shop</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Sebelum produk dapat ditayangkan, pastikan produk memenuhi standar kualitas platform:
        </p>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant pt-1">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Cek kondisi fisik produk sebelum serah terima kurir logistik.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Wajib menggunakan segel rapat Zelva Shop pada packaging luar.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Cantumkan label promo pada stiker kemasan.</span>
</li>
</ul>
</section>
</div>
</div>
<!-- Sticky Bottom Action Bar -->
<aside aria-label="Aksi Formulir Produk" class="fixed bottom-0 left-64 right-0 bg-surface-container-lowest/95 backdrop-blur-md shadow-[0_-4px_20px_rgba(0,0,0,0.06)] z-30 px-margin py-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm" style="background-color: rgba(255, 255, 255, 0.96); border-top: 1px solid #FFE3D1;">
<div class="flex items-center gap-space-xs text-outline font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px] text-primary">cloud_done</span>
<span>Terakhir disimpan otomatis pada <strong>14:32 WIB</strong> • Semua perubahan draft aman di cloud.</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end"><button class="px-space-md h-11 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg flex items-center gap-1.5 transition-colors" type="button"><span class="material-symbols-outlined text-[18px]">visibility</span>Pratinjau</button><a href="/halaman/manajemen-produk" class="px-space-md h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-colors inline-flex items-center justify-center" style="background-color: rgb(255, 248, 225); border: 1.5px solid rgb(255, 220, 196); color: rgb(122, 62, 0); font-weight: 600;">Simpan Draft</a><a href="/halaman/manajemen-produk" class="px-space-lg h-11 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center gap-2 shadow-sm transition-all hover:shadow-md inline-flex justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border-width: medium; border-style: none; border-color: currentcolor; border-image: none;"><span>Tayangkan Produk Sekarang</span><span class="material-symbols-outlined text-[18px]">rocket_launch</span></a></div>
</aside>
</div></main></div>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>