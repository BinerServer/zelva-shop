<?php
// Zelva Shop — Checkout & Pengiriman (/halaman/checkout)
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="theme-override">body, main, .bg-surface, .bg-surface-bright { background-color: #FFF8E1 !important; } input[type="radio"], input[type="checkbox"], input { accent-color: #FFB81C !important; } .text-primary, [class*="text-primary"], .text-on-primary-fixed-variant, .text-on-tertiary-fixed-variant { color: #7A3E00 !important; } .bg-primary, .bg-primary-container, .bg-primary-fixed, [class*="bg-primary"] { background-color: #FFB81C !important; color: #7A3E00 !important; } .bg-primary-fixed\/40, .bg-secondary-fixed, .bg-secondary-fixed\/50, .bg-tertiary-fixed, .bg-tertiary-fixed\/60 { background-color: #FFE6A3 !important; color: #7A3E00 !important; } .text-tertiary, [class*="text-tertiary"] { color: #E67E00 !important; } .border-primary, [class*="ring-primary"] { border-color: #FFB81C !important; --tw-ring-color: #FFE4B5 !important; } .material-symbols-outlined.text-primary, span.material-symbols-outlined.text-primary { color: #7A3E00 !important; } a[href="/halaman/pembayaran"], button.bg-primary-container { background-color: #FFB81C !important; color: #7A3E00 !important; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-family: &quot;Plus Jakarta Sans&quot;, sans-serif;"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/halaman/checkout" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800;">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><button aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center">3</span></button><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Sub-Header / Checkout Progress Breadcrumb Bar -->
<section class="w-full bg-surface-container-lowest shadow-sm mb-space-lg" style="background-color: rgb(255, 253, 247); border-bottom: 1px solid rgb(255, 228, 181);">
<div class="max-w-7xl mx-auto px-margin py-space-md">
<!-- Breadcrumb Navigation -->
<nav class="flex items-center gap-space-xs font-body-sm text-body-sm text-outline mb-space-md">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-outline-variant text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/keranjang">Keranjang</a>
<span class="material-symbols-outlined text-outline-variant text-[14px]">chevron_right</span>
<span class="font-label-md text-label-md text-primary">Checkout Pengiriman</span>
</nav>
<!-- Prominent Step Progress Indicator -->
<div class="relative flex items-center justify-between max-w-3xl mx-auto pt-space-xs pb-space-sm">
<!-- Background Track Lines -->
<div class="absolute left-12 right-12 top-5 h-1 bg-surface-container-high rounded-full -z-0"></div>
<div class="absolute left-12 w-1/2 top-5 h-1 bg-primary-container rounded-full -z-0" style="background-color: rgb(255, 184, 28);"></div>
<!-- Step 1: Keranjang (Completed) -->
<a href="/halaman/keranjang" class="flex flex-col items-center relative z-10 cursor-pointer group"><div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-md group-hover:bg-primary transition-colors" style="background-color: rgb(255, 230, 163); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-body-lg" style="font-variation-settings: 'FILL' 1;">check</span></div><span class="mt-space-xs font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Keranjang</span><span class="font-body-sm text-body-sm text-primary flex items-center gap-0.5"><span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">verified</span> Selesai</span></a>
<!-- Step 2: Pengiriman & Checkout (Active) -->
<div class="flex flex-col items-center relative z-10">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center ring-4 ring-primary-fixed shadow-md" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); box-shadow: rgb(255, 228, 181) 0px 0px 0px 4px;">
<span class="font-label-lg text-label-lg font-bold">2</span>
</div>
<span class="mt-space-xs font-label-md text-label-md text-primary font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 700; font-size: 14px;">Pengiriman &amp; Checkout</span>
<span class="font-body-sm text-body-sm text-tertiary font-semibold flex items-center gap-0.5">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary animate-pulse inline-block mr-0.5"></span>
            Sedang Berlangsung
          </span>
</div>
<!-- Step 3: Pembayaran (Upcoming) -->
<div class="flex flex-col items-center relative z-10">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest text-outline flex items-center justify-center shadow-sm">
<span class="font-label-lg text-label-lg">3</span>
</div>
<span class="mt-space-xs font-label-md text-label-md text-outline">Pembayaran</span>
<span class="font-body-sm text-body-sm text-outline">Menunggu</span>
</div>
</div>
</div>
</section>
<!-- Main Content Layout (Desktop 2-Column Grid: 68% Left, 32% Right Sticky) -->
<div class="max-w-7xl mx-auto px-margin w-full pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN (68% -> lg:col-span-8) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- CARD A: Alamat Pengiriman -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<div class="flex items-center justify-between pb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-sm" style="font-variation-settings: 'FILL' 1;">location_on</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 20px; font-weight: 700;">Alamat Pengiriman</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pastikan kurir dapat menjangkau titik pengantaran pesanan Anda</p>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="bg-secondary-container text-on-secondary-container font-label-sm text-label-sm px-space-sm py-1 rounded-full uppercase">Utama</span>
<span class="bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm px-space-sm py-1 rounded-full uppercase">Rumah</span>
</div>
</div>
<!-- Selected Address Box -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface">Budi Santoso</span>
<span class="text-outline text-body-sm">|</span>
<span class="font-body-md text-body-md text-on-surface-variant">(+62 812-3456-7890)</span>
</div>
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-primary-container transition-colors" type="button">
<span class="material-symbols-outlined text-body-md">edit_location_alt</span>
<span>Ganti Alamat</span>
</button>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface pt-1 leading-relaxed">
              Jl. Tebet Barat Dalam Raya No. 42, RT 05 / RW 03, Tebet, Kota Jakarta Selatan, DKI Jakarta 12810
            </p>
<p class="font-body-sm text-body-sm text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-body-sm text-outline">signpost</span>
              Catatan Lokasi: Dekat Masjid Al-Ikhlas, Pagar Hitam nomor 42
            </p>
</div>
<!-- Dispatch Hub Proximity Banner -->
<div class="mt-space-md bg-secondary-fixed/50 rounded-lg p-space-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-headline-sm">storefront</span>
<div>
<p class="font-label-md text-label-md text-on-surface">
                  Dikirim dari <span class="text-primary font-bold">Hub Zelva Shop Jakarta Selatan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-normal">(1.8 km dari lokasimu)</span>
</p>
<p class="font-body-sm text-body-sm text-primary">Garansi Cepat Tiba &amp; Produk Bebas Rusak dengan Packing Aman</p>
</div>
</div>
<button class="text-primary hover:text-primary-container font-label-sm text-label-sm flex items-center gap-0.5 shrink-0 px-space-sm py-1 bg-surface-container-lowest rounded-md shadow-sm" type="button">
<span class="material-symbols-outlined text-label-md">add_circle</span>
              + Tambah Alamat Baru
            </button>
</div>
</section>
<!-- CARD B: Rincian Barang yang Dipesan -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<div class="flex items-center justify-between pb-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 20px; font-weight: 700;">Rincian Barang yang Dipesan</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">3 Macam Produk (Total 4 Item) siap dikemas khusus</p>
</div>
<div class="flex items-center gap-space-xs text-primary font-label-md text-label-md bg-primary-fixed/40 px-space-sm py-1 rounded-full">
<span class="material-symbols-outlined text-body-sm">local_shipping</span>
<span>Hub Tebet Baru Express</span>
</div>
</div>
<!-- Product Item Rows -->
<div class="flex flex-col gap-space-md">
<!-- Product Item 1 -->
<div class="flex items-start gap-space-md p-space-sm bg-surface-bright rounded-lg">
<img alt="Headphone Wireless ANC" class="w-20 h-20 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Headphone Wireless ANC" src="/assets/products/headphone-hitam.png">
<div class="flex-1 min-w-0">
<div class="flex items-start justify-between gap-space-sm">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Headphone Wireless ANC</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Varian: Hitam • Promo Hari Ini</p>
</div>
<div class="text-right shrink-0">
<span class="font-label-lg text-label-lg text-primary block" style="color: rgb(230, 126, 0); font-weight: 700;">Rp59.800</span>
<span class="font-body-sm text-body-sm text-outline">2x Rp29.900</span>
</div>
</div>
<div class="mt-space-xs flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed px-space-xs py-0.5 rounded">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">eco</span>
                    Promo
                  </span>
<span class="font-body-sm text-body-sm text-outline-variant">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Garansi produk Tidak Berulat</span>
</div>
</div>
</div>
<!-- Product Item 2 -->
<div class="flex items-start gap-space-md p-space-sm bg-surface-bright rounded-lg">
<img alt="Sepatu Lari Aura Solar Marathon" class="w-20 h-20 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Sepatu Lari Aura Solar Marathon" src="/assets/products/aura-solar.png">
<div class="flex-1 min-w-0">
<div class="flex items-start justify-between gap-space-sm">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Jam Tangan Analog Klasik</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Original • Tanpa Cacat</p>
</div>
<div class="text-right shrink-0">
<span class="font-label-lg text-label-lg text-primary block" style="color: rgb(230, 126, 0); font-weight: 700;">Rp74.500</span>
<span class="font-body-sm text-body-sm text-outline">1x Rp74.500</span>
</div>
</div>
<div class="mt-space-xs flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm bg-secondary-fixed text-on-secondary-fixed px-space-xs py-0.5 rounded">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">ac_unit</span>
                    Kemasan Aman & Rapi
                  </span>
<span class="font-body-sm text-body-sm text-outline-variant">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bubble Wrap Included</span>
</div>
</div>
</div>
<!-- Product Item 3 -->
<div class="flex items-start gap-space-md p-space-sm bg-surface-bright rounded-lg">
<img alt="Sepatu Lari Velocity Pro" class="w-20 h-20 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Sepatu Lari Velocity Pro" src="/assets/products/sepatu-hitam-hijau.png">
<div class="flex-1 min-w-0">
<div class="flex items-start justify-between gap-space-sm">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Sepatu Lari Velocity Pro</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Ketebalan: 1.5mm • Cocok Shabu &amp; Sukiyaki</p>
</div>
<div class="text-right shrink-0">
<span class="font-label-lg text-label-lg text-primary block" style="color: rgb(230, 126, 0); font-weight: 700;">Rp89.000</span>
<span class="font-body-sm text-body-sm text-outline">1x Rp89.000</span>
</div>
</div>
<div class="mt-space-xs flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm bg-primary-fixed text-on-primary-fixed-variant px-space-xs py-0.5 rounded">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                    Original
                  </span>
<span class="font-body-sm text-body-sm text-outline-variant">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kemasan Rapi & Aman</span>
</div>
</div>
</div>
</div>
<!-- Buyer Note Field -->
<div class="mt-space-lg pt-space-md bg-surface-container-low/60 p-space-md rounded-xl">
<div class="flex items-center justify-between mb-space-xs">
<label class="font-label-md text-label-md text-on-surface flex items-center gap-1" for="order-note">
<span class="material-symbols-outlined text-primary text-body-md">edit_note</span>
                Catatan untuk Penjual &amp; Kurir Baru:
              </label>
<span class="font-body-sm text-body-sm text-outline" id="note-counter">88/200 Karakter</span>
</div>
<textarea class="w-full bg-surface-container-lowest text-on-surface font-body-sm text-body-sm p-space-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-primary resize-none placeholder:text-outline" id="order-note" placeholder="Tulis instruksi khusus kemasan atau kurir (cth: jangan dibanting, taruh di garasi)..." rows="2">Mohon kemas produk dengan rapi dan aman. Terima kasih!</textarea>
</div>
</section>
<!-- CARD C: Pilihan Layanan Kurir & Pengiriman -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<div class="flex items-center justify-between pb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-sm">two_wheeler</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 20px; font-weight: 700;">Metode Pengiriman Produk Pilihan</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pilihan kurir terpercaya dengan pengiriman cepat dan aman</p>
</div>
</div>
<!-- Applied Promo Badge -->
<div class="inline-flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed-variant px-space-sm py-1 rounded-full font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">redeem</span>
<span>Gratis Ongkir Diskon Rp15.000 Terpasang!</span>
</div>
</div>
<!-- Radio Selection List -->
<div class="space-y-space-sm">
<!-- Option 1: Instan (Selected & Recommended) -->
<label class="relative flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-low cursor-pointer transition-all" style="background-color: rgb(255, 253, 245); border: 2px solid rgb(255, 184, 28);">
<input checked="" class="mt-1 w-5 h-5 accent-[#FF8F00] cursor-pointer" name="shipping_method" type="radio" value="instant">
<div class="flex-1">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs min-w-0">
<span class="font-label-lg text-label-lg text-on-surface font-bold truncate">Instan &amp; Same Day</span>
<span class="bg-primary text-on-primary font-label-sm text-label-sm px-space-xs py-0.5 rounded-full hidden sm:inline-flex whitespace-nowrap">
                      Paling Direkomendasikan
                    </span>
</div>
<div class="text-right">
<span class="font-label-lg text-label-lg text-primary font-bold" style="color: rgb(230, 126, 0); font-weight: 700;">Rp20.000</span>
<span class="font-body-sm text-body-sm text-tertiary block line-through">Rp35.000</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                  Estimasi tiba dalam <strong class="text-on-surface">1 - 2 Jam</strong> setelah dipacking via GrabExpress / GoSend Instant (Maksimal pkl 17:00 WIB). Ideal untuk produk baru.
                </p>
<div class="mt-space-xs flex items-center gap-space-xs font-body-sm text-body-sm text-primary">
<span class="material-symbols-outlined text-[15px]">flash_on</span>
<span>Driver khusus Zelva Shop</span>
</div>
</div>
</label>
<!-- Option 2: Sameday Zelva Shop -->
<label class="relative flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container-low cursor-pointer transition-all" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<input class="mt-1 w-5 h-5 accent-[#FF8F00] cursor-pointer" name="shipping_method" type="radio" value="sameday">
<div class="flex-1">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Sameday Zelva Shop</span>
<span class="bg-secondary-container text-on-secondary-container font-label-sm text-label-sm px-space-xs py-0.5 rounded">
                      Armada Zelva
                    </span>
</div>
<div class="text-right">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Rp15.000</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                  Estimasi tiba <strong class="text-on-surface">hari ini sebelum pkl 20:00 WIB</strong>. Dikirim serentak menggunakan armada Zelva Shop.
                </p>
</div>
</label>
<!-- Option 3: Reguler SiCepat / Anteraja Baru -->
<label class="relative flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container-low cursor-pointer transition-all" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<input class="mt-1 w-5 h-5 accent-[#FF8F00] cursor-pointer" name="shipping_method" type="radio" value="reguler">
<div class="flex-1">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Reguler SiCepat / Anteraja Baru Next Day</span>
</div>
<div class="text-right">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Rp10.000</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                  Estimasi tiba <strong class="text-on-surface">besok (1-2 hari)</strong>.
                </p>
</div>
</label>
</div>
</section>
<!-- CARD D: Asuransi & Proteksi Keaslian -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<label class="flex items-start gap-space-md cursor-pointer select-none">
<div class="pt-0.5">
<input checked="" class="w-5 h-5 accent-[#FF8F00] rounded cursor-pointer" id="protection-check" type="checkbox">
</div>
<div class="flex-1">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-headline-sm" style="font-variation-settings: 'FILL' 1;">security</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">
                  Proteksi Keaslian 100% (+Rp1.000)
                </span>
<span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-space-xs py-0.5 rounded">Rekomendasi</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Jaminan pengembalian uang 100% atau kirim ulang instan tanpa ribet jika ada produk cacat, kemasan pecah, atau produk rusak saat tiba. Klaim foto cukup via aplikasi dalam 6 jam.
              </p>
</div>
</label>
</section>
</div>
<!-- RIGHT COLUMN (32% -> lg:col-span-4 Sticky Summary) -->
<aside class="lg:col-span-4 sticky top-32 flex flex-col gap-space-md">
<!-- CARD Ringkasan Pembayaran -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 228, 181);">
<h2 class="font-headline-sm text-headline-sm text-on-surface pb-space-sm" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 22px; font-weight: 700;">Ringkasan Pembayaran</h2>
<!-- Active Vouchers Section -->
<div class="bg-surface-container-low rounded-lg p-space-sm mb-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-outline uppercase">Promo &amp; Voucher Aktif</span>
<button class="font-label-sm text-label-sm text-primary hover:underline">Ganti</button>
</div>
<div class="flex flex-wrap gap-1.5 pt-1">
<span class="inline-flex items-center gap-1 bg-surface-container-lowest text-primary font-label-sm text-label-sm px-2 py-1 rounded shadow-sm">
<span class="material-symbols-outlined text-[13px]">confirmation_number</span>
                ZELVAHEMAT20 (-Rp20.000)
              </span>
<span class="inline-flex items-center gap-1 bg-surface-container-lowest text-tertiary font-label-sm text-label-sm px-2 py-1 rounded shadow-sm">
<span class="material-symbols-outlined text-[13px]">local_shipping</span>
                Free Ongkir (-Rp15.000)
              </span>
</div>
</div>
<!-- Price Breakdown Rows -->
<div class="space-y-space-xs text-body-sm font-body-sm pb-space-md">
<div class="flex items-center justify-between text-on-surface-variant">
<span>Total Harga (4 Item)</span>
<span class="text-on-surface font-semibold">Rp223.300</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<span>Biaya Pengiriman (GrabExpress Instant)</span>
<span class="text-on-surface font-semibold">Rp20.000</span>
</div>
<div class="flex items-center justify-between text-primary">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">high_res</span>
                Diskon Ongkir (Kupon Zelva Shop)
              </span>
<span class="font-semibold">-Rp15.000</span>
</div>
<div class="flex items-center justify-between text-primary">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">sell</span>
                Diskon Voucher (ZELVAHEMAT20)
              </span>
<span class="font-semibold">-Rp20.000</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<span class="flex items-center gap-0.5">
                Biaya Layanan &amp; Kemasan Rapi
                <span class="material-symbols-outlined text-[13px] text-outline" title="Kemasan aman &amp; rapi">info</span>
</span>
<span class="text-on-surface font-semibold">Rp2.000</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant" id="protection-fee-row">
<span class="flex items-center gap-0.5">
                Proteksi Produk 100%
                <span class="material-symbols-outlined text-[13px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
</span>
<span class="text-on-surface font-semibold">Rp1.000</span>
</div>
</div>
<!-- Total Calculation Divider -->
<div class="h-px bg-surface-container-high my-space-sm"></div>
<!-- Grand Total Section -->
<div class="pt-space-xs pb-space-sm">
<div class="flex items-baseline justify-between">
<div>
<span class="font-label-lg text-label-lg text-on-surface block font-bold">Total Tagihan</span>
<span class="font-body-sm text-body-sm text-outline">Termasuk PPN 11%</span>
</div>
<div class="text-right">
<span class="font-headline-md text-headline-md text-primary font-extrabold" id="total-tagihan" style="color: rgb(230, 126, 0); font-family: &quot;Baloo 2&quot;, cursive; font-weight: 800; font-size: 26px;">Rp211.300</span>
</div>
</div>
<!-- Savings Banner -->
<div class="mt-space-sm bg-tertiary-fixed/60 rounded-lg p-space-xs flex items-center justify-center gap-1 text-on-tertiary-fixed">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">savings</span>
<span class="font-label-sm text-label-sm font-bold">Anda Berhasil Hemat Rp35.000 pada pesanan ini!</span>
</div>
</div>
<!-- Primary CTA Button -->
<a href="/halaman/pembayaran" class="w-full mt-space-md py-3.5 px-space-md bg-primary-container hover:bg-primary text-on-primary rounded-xl font-label-lg text-label-lg font-bold shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-space-xs group cursor-pointer" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive; font-size: 16px; font-weight: 700; border-radius: 0.75rem;"><span>Buat Pesanan &amp; Bayar</span><span class="material-symbols-outlined text-body-lg group-hover:translate-x-1 transition-transform">arrow_forward</span></a>
<!-- Security & Guarantee Badge -->
<div class="mt-space-md pt-space-sm text-center">
<div class="flex items-center justify-center gap-1 text-outline font-body-sm text-body-sm mb-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">lock</span>
<span>100% Pembayaran Aman dengan Enkripsi SSL 256-bit</span>
</div>
<!-- Supported Payment Logos Minimal Chips -->
<div class="flex items-center justify-center flex-wrap gap-1.5 pt-1 text-outline-variant font-label-sm text-label-sm">
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">BCA</span>
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">Mandiri</span>
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">BRI</span>
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">QRIS</span>
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">GoPay</span>
<span class="bg-surface-container-low px-2 py-0.5 rounded text-on-surface-variant font-bold">ShopeePay</span>
</div>
</div>
</div>
<!-- Help & Contact Micro-Card -->
<div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-md text-on-surface-variant">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm shrink-0">
<span class="material-symbols-outlined">headset_mic</span>
</div>
<div class="flex-1 min-w-0">
<h4 class="font-label-md text-label-md text-on-surface">Butuh bantuan pesanan?</h4>
<p class="font-body-sm text-body-sm text-outline truncate">Tim Customer Care Baru siap 06:00 - 23:00</p>
</div>
<button class="font-label-sm text-label-sm text-primary hover:underline shrink-0" type="button">Hubungi</button>
</div>
</aside>
</div>
</div>
<!-- Inline Micro-interactions Script -->
<script>
    (function() {
      // Note Counter
      const noteInput = document.getElementById('order-note');
      const noteCounter = document.getElementById('note-counter');
      if (noteInput && noteCounter) {
        noteInput.addEventListener('input', function() {
          const len = this.value.length;
          noteCounter.textContent = `${len}/200 Karakter`;
        });
      }

      // Dynamic total calculation for protection checkbox
      const protectionCheck = document.getElementById('protection-check');
      const protectionFeeRow = document.getElementById('protection-fee-row');
      const totalDisplay = document.getElementById('total-tagihan');
      const baseTotal = 210300; // Rp210.300 without 1k protection

      if (protectionCheck && protectionFeeRow && totalDisplay) {
        protectionCheck.addEventListener('change', function() {
          if (this.checked) {
            protectionFeeRow.style.display = 'flex';
            totalDisplay.textContent = 'Rp211.300';
          } else {
            protectionFeeRow.style.display = 'none';
            totalDisplay.textContent = 'Rp210.300';
          }
        });
      }
    })();
  </script>
</div></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl" style="background-color: rgb(255, 248, 225); border-top: 1px solid rgb(255, 228, 181); color: rgb(122, 62, 0);"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800; font-size: 20px;">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Toko Baru Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>







<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] hover:bg-[#1EBE5D] hover:scale-[1.08] transition-all duration-200 flex items-center justify-center shadow-lg" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.002 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.25.59 4.45 1.71 6.39L3.2 28.8l6.58-1.72a12.74 12.74 0 0 0 6.22 1.62h.01c7.06 0 12.8-5.74 12.8-12.8 0-3.42-1.33-6.63-3.75-9.05A12.73 12.73 0 0 0 16.002 3.2zm0 23.34h-.01a10.6 10.6 0 0 1-5.41-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.39a10.6 10.6 0 0 1-1.63-5.66c0-5.86 4.77-10.63 10.64-10.63 2.84 0 5.51 1.11 7.51 3.11a10.56 10.56 0 0 1 3.12 7.52c0 5.86-4.77 10.64-10.64 10.64zm5.83-7.96c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.48 4.84.77.33 1.37.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.89-.77 2.16-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>