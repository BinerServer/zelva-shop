<?php
// Zelva Shop — Profil Pelanggan (/halaman/profil)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}header .zv-header-row a span{font-size:18px!important;}}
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/halaman/profil" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a class="flex items-center gap-space-sm shrink-0 cursor-pointer" data-path="marketplace-storefront" href="/"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><a class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0 inline-flex items-center justify-center" data-path="hasil-pencarian" href="#hasil-pencarian" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</a></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors cursor-pointer inline-flex" data-path="keranjang-belanja" href="#keranjang-belanja"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full">
<div class="max-w-7xl mx-auto w-full px-margin py-space-lg flex flex-col gap-space-lg">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-sm font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="/" data-path="marketplace-storefront">Beranda</a>
<span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/profil">Akun Saya</a>
<span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span>
<span class="text-primary font-bold">Profil Saya</span>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<aside class="lg:col-span-4 xl:col-span-3 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-lg sticky top-32" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex items-center gap-space-md pb-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="relative shrink-0">
<img alt="Budi Santoso" class="w-14 h-14 rounded-full object-cover shadow-sm" data-alt="Warm natural portrait of a friendly Indonesian man in his early 30s named Budi Santoso, wearing a clean casual emerald-green polo shirt, soft daylight background, approachable smile, high-resolution lifestyle photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhXiQ7AMtiqrxCNvlNlRJxfGngwjJ9823T1RCMOsrsCvrsuP8gjBVrU0SDfpXcQqB9c5zH4ADRnRZdax90YDMtIC_KliqRsnEx7kAacUdMC8_anr0ysb7kkjEpcQuAsAM1I0jIgzt58QFr7OVBnqOOup1VOJu9nQ_mSfOKxA5RJv5hTviYd_Pu-oyG6wdO0oTorETz5ciAXjwkdlKv5ForH1GeZtJmH0PLu2XN4rkE">
<span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 bg-primary-container rounded-full flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[10px]" style="font-variation-settings: 'FILL' 1;">verified</span>
</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-headline-sm text-headline-sm text-on-surface truncate">Budi Santoso</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">budi.santoso@gmail.com</span>
<div class="mt-space-xs inline-flex items-center gap-space-xs bg-tertiary-fixed text-on-tertiary-fixed-variant px-space-sm py-0.5 rounded-full w-fit" style="background-color: rgb(255, 222, 170); color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
<span class="font-label-sm text-label-sm">Member Gold</span>
</div>
</div>
</div>
<nav class="flex flex-col gap-space-xs">
<a class="flex items-center gap-space-md px-space-md py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all" href="#profil-saya" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">person</span>
<span>Profil Saya</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary font-label-lg text-label-lg transition-colors" href="#alamat-saya">
<span class="material-symbols-outlined">location_on</span>
<span>Alamat Saya</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary font-label-lg text-label-lg transition-colors" href="#riwayat-pesanan" data-path="riwayat-pesanan">
<span class="material-symbols-outlined">receipt_long</span>
<span>Riwayat Pesanan</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary font-label-lg text-label-lg transition-colors" href="#">
<span class="material-symbols-outlined">favorite</span>
<span>Wishlist</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary font-label-lg text-label-lg transition-colors" href="#keamanan-akun">
<span class="material-symbols-outlined">shield</span>
<span>Keamanan</span>
</a>
</nav>
<div class="h-px w-full bg-surface-container-high"></div>
<button class="flex items-center gap-space-md px-space-md py-3 rounded-lg text-error hover:bg-error-container/50 font-label-lg text-label-lg transition-colors w-full text-left" type="button">
<span class="material-symbols-outlined">logout</span>
<span>Keluar</span>
</button>
</aside>
<div class="lg:col-span-8 xl:col-span-9 flex flex-col gap-space-xl">
<section class="bg-surface-container-lowest rounded-xl shadow-sm p-space-xl flex flex-col gap-space-lg" id="profil-saya" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex flex-col gap-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Profil Saya</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Kelola informasi pribadi Anda untuk pengalaman belanja yang lebih personal.</p>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg bg-surface-container-low p-space-lg rounded-xl">
<div class="relative shrink-0">
<img alt="Foto Profil Budi Santoso" class="w-24 h-24 rounded-full object-cover shadow-md" data-alt="Close-up studio portrait of Budi Santoso, friendly Indonesian professional in his 30s, natural warm lighting, clean mint-tinted background, crisp focus, high-resolution avatar" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDVATono9VYfuFj_hA8AgUIwPI8Taet8dZlzLS1qv68WkpRssQwfym-XKMDyJpXSBOG5hi-9GdHb8YqbIhGbBulL6DjNfSeAJ29_3q1v3BYBSuVbwpUCw1fJ0uaKpe-cevUWXqd8leM2HRKITR5VzQoRIJcEgxgsJbsi-UHlkaPcE8d0uhPeDG7MbAWte6L8Eb465_hNAAqlnYFBeFtSQiXRmy1x33iLCdLFbnRJUc2">
<button aria-label="Unggah Foto" class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-primary-container text-on-primary shadow-md flex items-center justify-center hover:bg-primary transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-body-md">photo_camera</span>
</button>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-wrap items-center gap-space-sm">
<button class="bg-surface-container-lowest text-primary hover:bg-primary-fixed/40 font-label-lg text-label-lg px-space-md py-2.5 rounded-lg shadow-sm transition-colors flex items-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-body-lg">upload</span>
<span>Ubah Foto Profil</span>
</button>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Format JPG, PNG, atau WebP. Maksimal 2MB.</p>
</div>
</div>
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-lg" id="profile-form">
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="nama-lengkap">Nama Lengkap</label>
<input class="h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none transition-colors" id="nama-lengkap" type="text" value="Budi Santoso">
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md text-on-surface" for="alamat-email">Alamat Email</label>
<span class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed-variant px-space-sm py-0.5 rounded-full font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  Terverifikasi
                </span>
</div>
<input class="h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none transition-colors" id="alamat-email" type="email" value="budi.santoso@gmail.com">
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="nomor-telepon">Nomor Telepon / WhatsApp</label>
<input class="h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none transition-colors" id="nomor-telepon" type="tel" value="+62 812-3456-7890">
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="tanggal-lahir">Tanggal Lahir</label>
<div class="relative">
<input class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none transition-colors" id="tanggal-lahir" type="text" value="14 Agustus 1992">
<span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant pointer-events-none">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-space-sm md:col-span-2">
<span class="font-label-md text-label-md text-on-surface">Jenis Kelamin</span>
<div class="flex items-center gap-space-xl">
<label class="inline-flex items-center gap-space-sm cursor-pointer">
<input checked="" class="accent-primary-container w-5 h-5 cursor-pointer" name="jenis_kelamin" type="radio" value="Laki-laki">
<span class="font-body-md text-body-md text-on-surface">Laki-laki</span>
</label>
<label class="inline-flex items-center gap-space-sm cursor-pointer">
<input class="accent-primary-container w-5 h-5 cursor-pointer" name="jenis_kelamin" type="radio" value="Perempuan">
<span class="font-body-md text-body-md text-on-surface">Perempuan</span>
</label>
</div>
</div>
<div class="md:col-span-2 flex items-center justify-end pt-space-sm">
<button class="bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg px-space-xl h-11 rounded-lg shadow-sm transition-colors flex items-center gap-space-sm" type="submit" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-body-lg">save</span>
<span>Simpan Perubahan</span>
</button>
</div>
</form>
</section>
<section class="bg-surface-container-lowest rounded-xl shadow-sm p-space-xl flex flex-col gap-space-lg" id="alamat-saya" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h2 class="font-headline-md text-headline-md text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Alamat Saya</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Atur alamat pengiriman untuk proses checkout yang lebih cepat.</p>
</div>
<button class="bg-primary-fixed/50 hover:bg-primary-fixed text-primary font-label-lg text-label-lg px-space-md h-11 rounded-lg transition-colors inline-flex items-center gap-space-xs shrink-0 w-fit" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-body-lg">add</span>
<span>Tambah Alamat Baru</span>
</button>
</div>
<div class="grid grid-cols-1 gap-space-md">
<div class="bg-primary-fixed/20 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-sm transition-all" style="background-color: rgb(255, 241, 233); border: 1.5px solid rgb(255, 184, 28);">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Rumah</span>
<span class="bg-primary-container text-on-primary font-label-sm text-label-sm px-space-sm py-0.5 rounded-full">Utama</span>
</div>
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface">Budi Santoso <span class="font-body-md text-body-md text-on-surface-variant">(+62 812-3456-7890)</span></span>
<p class="font-body-md text-body-md text-on-surface-variant">Jl. Tebet Barat Dalam Raya No. 42, RT 05 / RW 03, Tebet, Kota Jakarta Selatan, DKI Jakarta 12810</p>
</div>
<div class="flex items-center gap-space-md pt-space-sm">
<button class="font-label-md text-label-md text-primary hover:underline" type="button">Ubah Alamat</button>
<span class="text-outline-variant">•</span>
<button class="font-label-md text-label-md text-error hover:underline" type="button">Hapus</button>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm transition-all hover:bg-surface-container" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex items-center justify-between gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Kantor</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface">Budi Santoso <span class="font-body-md text-body-md text-on-surface-variant">(+62 812-3456-7890)</span></span>
<p class="font-body-md text-body-md text-on-surface-variant">Menara Sudirman Lt. 12, Jl. Jend. Sudirman Kav. 60, Kebayoran Baru, Jakarta Selatan 12190</p>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
<button class="font-label-md text-label-md text-primary hover:underline" type="button">Jadikan Utama</button>
<span class="text-outline-variant">•</span>
<button class="font-label-md text-label-md text-primary hover:underline" type="button">Ubah Alamat</button>
<span class="text-outline-variant">•</span>
<button class="font-label-md text-label-md text-error hover:underline" type="button">Hapus</button>
</div>
</div>
</div>
</section>
<section class="bg-surface-container-lowest rounded-xl shadow-sm p-space-xl flex flex-col gap-space-lg" id="keamanan-akun" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 227, 209);">
<div class="flex flex-col gap-space-xs">
<h2 class="font-headline-md text-headline-md text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Keamanan &amp; Kata Sandi</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Zelva Shop Anda.</p>
</div>
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-lg" id="password-form">
<div class="flex flex-col gap-space-xs md:col-span-2">
<label class="font-label-md text-label-md text-on-surface" for="kata-sandi-lama">Kata Sandi Saat Ini</label>
<div class="relative">
<input class="w-full h-11 px-space-md pr-11 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none transition-colors" id="kata-sandi-lama" placeholder="Masukkan kata sandi saat ini" type="password">
<button class="absolute right-3 top-2.5 text-on-surface-variant hover:text-primary transition-colors" data-toggle-password="kata-sandi-lama" type="button">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="kata-sandi-baru">Kata Sandi Baru</label>
<div class="relative">
<input class="w-full h-11 px-space-md pr-11 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none transition-colors" id="kata-sandi-baru" placeholder="Masukkan kata sandi baru" type="password">
<button class="absolute right-3 top-2.5 text-on-surface-variant hover:text-primary transition-colors" data-toggle-password="kata-sandi-baru" type="button">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Minimal 8 karakter, kombinasi huruf besar, kecil, dan angka</span>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="konfirmasi-kata-sandi">Konfirmasi Kata Sandi Baru</label>
<div class="relative">
<input class="w-full h-11 px-space-md pr-11 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none transition-colors" id="konfirmasi-kata-sandi" placeholder="Ulangi kata sandi baru" type="password">
<button class="absolute right-3 top-2.5 text-on-surface-variant hover:text-primary transition-colors" data-toggle-password="konfirmasi-kata-sandi" type="button">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
</div>
<div class="md:col-span-2 flex items-center justify-end pt-space-sm">
<button class="bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg px-space-xl h-11 rounded-lg shadow-sm transition-colors flex items-center gap-space-sm" type="submit" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-body-lg">lock_reset</span>
<span>Perbarui Kata Sandi</span>
</button>
</div>
</form>
</section>
</div>
</div>
</div>
<div class="fixed right-6 z-50 hidden items-center gap-space-sm bg-inverse-surface text-inverse-on-surface px-space-lg py-3 rounded-xl shadow-xl font-label-lg text-label-lg" style="bottom:76px" id="toast-notification">
<span class="material-symbols-outlined text-primary-fixed" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span id="toast-message">Perubahan berhasil disimpan!</span>
</div>
</div>
<script>
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      var icon = btn.querySelector('.material-symbols-outlined');
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility';
      } else {
        input.type = 'password';
        icon.textContent = 'visibility_off';
      }
    });
  });

  function showToast(message) {
    var toast = document.getElementById('toast-notification');
    var msgEl = document.getElementById('toast-message');
    msgEl.textContent = message;
    toast.classList.remove('hidden');
    toast.classList.add('flex');
    setTimeout(function () {
      toast.classList.add('hidden');
      toast.classList.remove('flex');
    }, 3000);
  }

  document.getElementById('profile-form').addEventListener('submit', function (e) {
    e.preventDefault();
    showToast('Profil Anda berhasil diperbarui.');
  });

  document.getElementById('password-form').addEventListener('submit', function (e) {
    e.preventDefault();
    showToast('Kata sandi Anda berhasil diperbarui.');
  });
</script></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] hover:bg-[#1EBE5D] hover:scale-[1.08] transition-all duration-200 shadow-lg flex items-center justify-center" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white"><path d="M16.004 2.667C8.64 2.667 2.667 8.64 2.667 16c0 2.347.613 4.64 1.773 6.667L2.667 29.333l6.827-1.787A13.28 13.28 0 0 0 16.004 29.333C23.36 29.333 29.333 23.36 29.333 16S23.36 2.667 16.004 2.667zm7.773 18.88c-.32.907-1.88 1.733-2.6 1.84-.667.107-1.507.147-2.427-.147-.56-.173-1.28-.413-2.2-.813-3.867-1.667-6.387-5.56-6.587-5.827-.187-.253-1.573-2.093-1.573-3.987 0-1.893.987-2.827 1.333-3.213.347-.387.76-.48 1.013-.48.253 0 .507.003.733.013.24.013.56-.093.88.667.32.773 1.093 2.667 1.187 2.867.093.2.16.427.027.68-.12.253-.187.413-.373.64-.187.227-.4.507-.56.68-.187.187-.387.387-.16.76.227.373.987 1.627 2.12 2.64 1.453 1.293 2.68 1.693 3.053 1.88.373.187.587.16.8-.093.213-.253.92-1.08 1.16-1.453.24-.373.493-.307.827-.187.333.12 2.133 1.013 2.507 1.2.373.187.613.28.707.44.093.16.093.92-.227 1.827z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>