<?php
// Zelva Shop — Riwayat Pesanan (/halaman/riwayat)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/halaman/riwayat" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer"><span class="material-symbols-outlined text-3xl" style="color: rgb(230, 126, 0);">shopping_bag</span><span class="font-headline-sm text-headline-sm" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800; font-size: 24px;">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors" href="/halaman/keranjang"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(230, 126, 0); color: rgb(255, 255, 255);">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full">
<div class="max-w-7xl w-full mx-auto px-margin py-space-lg">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant mb-space-lg">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/">Akun Saya</a>
<span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span>
<span class="font-label-md text-label-md text-primary" style="color: rgb(230, 126, 0); font-weight: 700;">Riwayat Pesanan</span>
</nav>
<!-- 2-Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Left Sidebar (Menu Akun) -->
<aside class="lg:col-span-3 flex flex-col gap-space-md">
<!-- Profile Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm relative overflow-hidden" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none"></div>
<div class="flex items-center gap-space-md relative z-10">
<img alt="Budi Santoso" class="w-14 h-14 rounded-full object-cover shrink-0 shadow-sm" data-alt="Portrait of Budi Santoso, a friendly Indonesian man in his 30s wearing a casual smart olive shirt, smiling warmly in soft natural daylight against a clean mint-tinted studio background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAPVBhCvg3xBK9Abr7VBHWIa_ShQhcU4Y5WziuSB7-vSpZQve-w6XB5qufYjikTjvgpz2zwlTu_R-DyugwIAYDizPkH7uU7fswQ3fnDsT_NZ20OMV4x2JYFRvrFVytud1E5b0el8PSya_BsNijcuffo7J2O_0J3VHAkrssMNHhk0mK0rOpmmxTqkdJAEeOYKwQswwposcXSIQvc3TtWEQnXMZxUoRpp0BqrAXXf1whl">
<div class="min-w-0">
<h2 class="font-headline-sm text-headline-sm text-on-surface truncate" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 700;">Budi Santoso</h2>
<div class="inline-flex items-center gap-space-xs bg-tertiary-fixed text-on-tertiary-fixed-variant px-space-sm py-space-xs rounded-full mt-space-xs" style="background-color: rgb(255, 224, 130); color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-body-sm" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
<span class="font-label-sm text-label-sm">Member Gold</span>
</div>
</div>
</div>
<div class="mt-space-md pt-space-md bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant">Poin Baru</span>
<span class="font-label-lg text-label-lg text-primary" style="color: rgb(230, 126, 0); font-weight: 700;">2.450 Poin</span>
</div>
</div>
<!-- Account Navigation -->
<nav aria-label="Menu Akun" class="bg-surface-container-lowest rounded-xl p-space-sm shadow-sm flex flex-col gap-space-xs" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="/halaman/profil#profil-saya">
<span class="material-symbols-outlined text-headline-sm">person</span>
<span class="font-label-lg text-label-lg">Profil Saya</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="/halaman/profil#alamat-saya">
<span class="material-symbols-outlined text-headline-sm">location_on</span>
<span class="font-label-lg text-label-lg">Daftar Alamat</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary shadow-sm transition-colors" href="/halaman/riwayat" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-headline-sm" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
<span class="font-label-lg text-label-lg">Riwayat Pesanan</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#">
<span class="material-symbols-outlined text-headline-sm">confirmation_number</span>
<span class="font-label-lg text-label-lg">Voucher Saya</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#">
<span class="material-symbols-outlined text-headline-sm">star</span>
<span class="font-label-lg text-label-lg">Ulasan &amp; Rating</span>
</a>
<a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="/halaman/profil#keamanan-akun">
<span class="material-symbols-outlined text-headline-sm">shield</span>
<span class="font-label-lg text-label-lg">Pengaturan Keamanan</span>
</a>
</nav>
</aside>
<!-- Right Main Content -->
<section class="lg:col-span-9 flex flex-col gap-space-lg min-w-0">
<!-- Header & Filters -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div>
<h1 class="font-headline-lg text-headline-lg text-on-surface" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 700;">Riwayat Pesanan</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Pantau status pengiriman dan kelola seluruh transaksi belanja baru Anda.</p>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm">
<div class="flex items-center bg-surface-container-low rounded-lg px-space-md py-space-sm min-w-0 sm:w-72">
<span class="material-symbols-outlined text-outline text-headline-sm mr-space-sm">search</span>
<input class="w-full bg-transparent focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" id="order-search-input" placeholder="Cari no. pesanan atau nama produk..." type="text">
</div>
<button class="flex items-center justify-between gap-space-sm bg-surface-container-low hover:bg-surface-container px-space-md py-space-sm rounded-lg text-on-surface transition-colors shrink-0">
<span class="material-symbols-outlined text-primary text-headline-sm">calendar_today</span>
<span class="font-label-md text-label-md">30 Hari Terakhir</span>
<span class="material-symbols-outlined text-on-surface-variant text-body-md">expand_more</span>
</button>
</div>
</div>
<!-- Horizontal Status Tabs -->
<div class="flex items-center gap-space-sm overflow-x-auto pb-space-xs" id="order-status-tabs"><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="all" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1.5px solid rgb(230, 126, 0);">Semua</button><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="menunggu" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">Menunggu Bayar (1)</button><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="diproses" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">Diproses (1)</button><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="dikirim" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">Dikirim (1)</button><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="selesai" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">Selesai (2)</button><button class="order-tab px-space-md py-space-sm rounded-full font-label-md text-label-md whitespace-nowrap transition-colors" data-filter="dibatalkan" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">Dibatalkan</button></div>
</div>
<!-- Order Cards List -->
<div class="flex flex-col gap-space-md" id="order-list">
<!-- Card 1: Menunggu Bayar -->
<article class="order-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md" data-status="menunggu" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-sm bg-surface-container-low/50 -mx-space-lg -mt-space-lg px-space-lg py-space-md rounded-t-xl" style="background-color: rgb(255, 248, 231); border-bottom: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center gap-space-md">
<span class="font-label-lg text-label-lg text-on-surface">#TSG-20250418-8921</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">18 Apr 2025, 14:30 WIB</span>
</div>
<span class="inline-flex items-center gap-space-xs bg-tertiary-fixed text-on-tertiary-fixed-variant px-space-md py-space-xs rounded-full font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
                Menunggu Bayar
              </span>
</div>
<!-- Products -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-space-md">
<a href="/halaman/detail-produk" class="flex items-center gap-space-md min-w-0 group cursor-pointer"><img alt="Headphone Wireless ANC" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low group-hover:opacity-90 transition-opacity" data-alt="Headphone Wireless ANC" src="/assets/products/headphone-hitam.png"><div class="min-w-0"><h3 class="font-label-lg text-label-lg text-on-surface truncate group-hover:text-primary transition-colors">Headphone Wireless ANC</h3><p class="font-body-sm text-body-sm text-on-surface-variant">2x • Rp32.000 / pack</p></div></a>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp64.000</span>
</div>
<div class="flex items-center justify-between gap-space-md">
<a href="/halaman/detail-produk" class="flex items-center gap-space-md min-w-0 group cursor-pointer"><img alt="Sepatu Lari Terraflow Trail" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low group-hover:opacity-90 transition-opacity" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/terraflow-trail.png"><div class="min-w-0"><h3 class="font-label-lg text-label-lg text-on-surface truncate group-hover:text-primary transition-colors">Jam Tangan Analog Klasik</h3><p class="font-body-sm text-body-sm text-on-surface-variant">1x • Hitam</p></div></a>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp89.300</span>
</div>
<div class="flex items-center justify-between gap-space-md">
<a href="/halaman/detail-produk" class="flex items-center gap-space-md min-w-0 group cursor-pointer"><img alt="Sepatu Lari Velocity Pro" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low group-hover:opacity-90 transition-opacity" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-hitam-hijau.png"><div class="min-w-0"><h3 class="font-label-lg text-label-lg text-on-surface truncate group-hover:text-primary transition-colors">Sepatu Lari Velocity Pro</h3><p class="font-body-sm text-body-sm text-on-surface-variant">1x • 200g</p></div></a>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp58.000</span>
</div>
</div>
<!-- Footer CTA -->
<div class="flex flex-wrap items-center justify-between gap-space-md pt-space-sm bg-surface-container-low/40 -mx-space-lg -mb-space-lg px-space-lg py-space-md rounded-b-xl">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Total Belanja</span>
<span class="font-headline-md text-headline-md text-primary" style="color: rgb(230, 126, 0); font-weight: 700; font-family: &quot;Baloo 2&quot;, cursive;">Rp211.300</span>
</div>
<div class="flex items-center gap-space-sm">
<button class="px-space-lg py-space-sm rounded-lg bg-error-container text-on-error-container hover:opacity-90 font-label-lg text-label-lg transition-opacity">
                  Batalkan
                </button>
<a href="/halaman/pembayaran" class="inline-flex items-center justify-center px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-colors shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Bayar Sekarang</a>
</div>
</div>
</article>
<!-- Card 2: Dikirim (EXPANDED / TERBUKA) -->
<article class="order-card bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md" data-status="dikirim" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-sm bg-surface-container-low/60 -mx-space-lg -mt-space-lg px-space-lg py-space-md rounded-t-xl" style="background-color: rgb(255, 248, 231); border-bottom: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center gap-space-md">
<span class="font-label-lg text-label-lg text-on-surface">#TSG-20250417-7410</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">17 Apr 2025, 09:15 WIB</span>
</div>
<span class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed-variant px-space-md py-space-xs rounded-full font-label-sm text-label-sm" style="background-color: rgb(255, 224, 130); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-body-sm">local_shipping</span>
                Dikirim
              </span>
</div>
<!-- Resi & Kurir Info -->
<div class="flex flex-wrap items-center justify-between gap-space-md bg-surface-container-low rounded-lg px-space-md py-space-sm" style="background-color: rgb(255, 243, 224); border: 1px solid rgb(255, 224, 178);">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-headline-sm">ac_unit</span>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Kurir Zelva Shop</span>
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-on-surface">No. Resi: TSG-EXP-992837412</span>
<button class="inline-flex items-center gap-space-xs text-primary hover:text-primary-container font-label-sm text-label-sm px-space-xs py-space-xs rounded transition-colors" onclick="copyResi('TSG-EXP-992837412', this)" title="Salin Nomor Resi">
<span class="material-symbols-outlined text-body-sm">content_copy</span>
<span class="copy-label">Salin</span>
</button>
</div>
</div>
</div>
<span class="font-label-sm text-label-sm text-primary bg-surface-container-lowest px-space-sm py-space-xs rounded-full">Estimasi Tiba: Hari Ini, 12:00 WIB</span>
</div>
<!-- Products -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-space-md">
<a href="/halaman/detail-produk" class="flex items-center gap-space-md min-w-0 group cursor-pointer"><img alt="Sepatu Lari Velocity Pro" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low group-hover:opacity-90 transition-opacity" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/stealth-nitro.png"><div class="min-w-0"><h3 class="font-label-lg text-label-lg text-on-surface truncate group-hover:text-primary transition-colors">Sepatu Lari Stealth Nitro</h3><p class="font-body-sm text-body-sm text-on-surface-variant">2x • Rp18.500 / pack</p></div></a>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp37.000</span>
</div>
<div class="flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md min-w-0">
<img alt="Sepatu Lari Terraflow Trail" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/terraflow-trail.png">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Power Bank 10000mAh</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">1x • 1 pcs</p>
</div>
</div>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp25.300</span>
</div>
</div>
<!-- Expanded Vertical Delivery Tracking Timeline -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md" id="tracking-timeline-7410" style="background-color: rgb(255, 253, 247); border: 1px solid rgb(255, 224, 178);"><div class="flex items-center justify-between"><h4 class="font-label-lg text-label-lg flex items-center gap-space-xs" style="font-family: 'Baloo 2', cursive; color: #7A3E00; font-weight: 700;"><span class="material-symbols-outlined text-headline-sm" style="color: #E67E00;">route</span>Linimasa Pelacakan Pengiriman</h4><span class="font-label-sm text-label-sm font-bold" style="color: #E67E00;">Live Tracking</span></div><div class="relative pl-space-lg flex flex-col gap-space-md"><div class="absolute left-[7px] top-2 bottom-2 w-0.5" style="background-color: #FFB81C;"></div><div class="relative flex items-start gap-space-md"><span class="absolute -left-space-lg top-1 w-4 h-4 rounded-full flex items-center justify-center shadow-sm" style="background-color: #FF8F00;"><span class="w-2 h-2 rounded-full bg-white animate-pulse"></span></span><div class="flex flex-col sm:flex-row sm:items-center justify-between w-full gap-space-xs"><div><p class="font-label-md text-label-md" style="color: #7A3E00; font-weight: 700;">Kurir sedang menuju lokasi Anda (Tebet Barat, Jakarta Selatan).</p><span class="font-body-sm text-body-sm" style="color: #8D6E63;">Suhu box terjaga stabil di 4°C</span></div><span class="font-label-sm text-label-sm shrink-0 font-semibold" style="color: #E67E00;">17 Apr, 11:20 WIB</span></div></div><div class="relative flex items-start gap-space-md"><span class="absolute -left-space-lg top-1.5 w-3.5 h-3.5 rounded-full" style="background-color: #FFB81C;"></span><div class="flex flex-col sm:flex-row sm:items-center justify-between w-full gap-space-xs"><p class="font-body-md text-body-md" style="color: #7A3E00;">Paket keluar dari Hub Zelva Shop Jakarta Selatan.</p><span class="font-body-sm text-body-sm shrink-0" style="color: #8D6E63;">17 Apr, 10:45 WIB</span></div></div><div class="relative flex items-start gap-space-md"><span class="absolute -left-space-lg top-1.5 w-3.5 h-3.5 rounded-full" style="background-color: #FFB81C;"></span><div class="flex flex-col sm:flex-row sm:items-center justify-between w-full gap-space-xs"><p class="font-body-md text-body-md" style="color: #7A3E00;">Pesanan selesai dikemas &amp; lolos cek kualitas.</p><span class="font-body-sm text-body-sm shrink-0" style="color: #8D6E63;">17 Apr, 09:40 WIB</span></div></div><div class="relative flex items-start gap-space-md"><span class="absolute -left-space-lg top-1.5 w-3.5 h-3.5 rounded-full" style="background-color: #FFB81C;"></span><div class="flex flex-col sm:flex-row sm:items-center justify-between w-full gap-space-xs"><p class="font-body-md text-body-md" style="color: #7A3E00;">Pembayaran diverifikasi otomatis.</p><span class="font-body-sm text-body-sm shrink-0" style="color: #8D6E63;">17 Apr, 09:16 WIB</span></div></div></div></div>
<!-- Footer CTA -->
<div class="flex flex-wrap items-center justify-between gap-space-md pt-space-sm bg-surface-container-low/40 -mx-space-lg -mb-space-lg px-space-lg py-space-md rounded-b-xl">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Total Belanja</span>
<span class="font-headline-md text-headline-md text-primary" style="color: rgb(230, 126, 0); font-weight: 700; font-family: &quot;Baloo 2&quot;, cursive;">Rp62.300</span>
</div>
<div class="flex items-center gap-space-sm">
<button class="px-space-lg py-space-sm rounded-lg bg-surface-container-low text-primary hover:bg-surface-container font-label-lg text-label-lg transition-colors flex items-center gap-space-xs">
<span class="material-symbols-outlined text-body-lg">chat</span>
                  Hubungi Kurir
                </button>
<button class="px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-colors shadow-sm flex items-center gap-space-xs" onclick="toggleTimeline('tracking-timeline-7410', this)" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-body-lg">expand_less</span>
                  Lacak Pesanan
                </button>
</div>
</div>
</article>
<!-- Card 3: Selesai -->
<article class="order-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md" data-status="selesai" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-sm bg-surface-container-low/50 -mx-space-lg -mt-space-lg px-space-lg py-space-md rounded-t-xl" style="background-color: rgb(255, 248, 231); border-bottom: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center gap-space-md">
<span class="font-label-lg text-label-lg text-on-surface">#TSG-20250412-5102</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">12 Apr 2025</span>
</div>
<span class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed px-space-md py-space-xs rounded-full font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                Selesai
              </span>
</div>
<!-- Products -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md min-w-0">
<img alt="Tas Ransel Kulit Premium" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low" data-alt="Tas Ransel Kulit Premium" src="/assets/products/velocity-pro.png">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Tas Ransel Kulit Premium</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">1x • Hitam</p>
</div>
</div>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp42.800</span>
</div>
<div class="flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md min-w-0">
<img alt="Dompet Kulit Pria" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low" data-alt="Dompet Kulit Pria" src="/assets/products/sepatu-koral.png">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Dompet Kulit Pria</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">2x • Rp22.500 / pcs</p>
</div>
</div>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp45.000</span>
</div>
</div>
<!-- Footer CTA -->
<div class="flex flex-wrap items-center justify-between gap-space-md pt-space-sm bg-surface-container-low/40 -mx-space-lg -mb-space-lg px-space-lg py-space-md rounded-b-xl">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Total Belanja</span>
<span class="font-headline-md text-headline-md text-primary" style="color: rgb(230, 126, 0); font-weight: 700; font-family: &quot;Baloo 2&quot;, cursive;">Rp87.800</span>
</div>
<div class="flex items-center gap-space-sm">
<button class="px-space-lg py-space-sm rounded-lg bg-surface-container-low text-primary hover:bg-surface-container font-label-lg text-label-lg transition-colors">
                  Beri Ulasan
                </button>
<a href="/halaman/keranjang" class="inline-flex items-center justify-center px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-colors shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Beli Lagi</a>
</div>
</div>
</article>
<!-- Card 4: Dibatalkan -->
<article class="order-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md" data-status="dibatalkan" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-sm bg-surface-container-low/50 -mx-space-lg -mt-space-lg px-space-lg py-space-md rounded-t-xl" style="background-color: rgb(255, 248, 231); border-bottom: 1px solid rgb(255, 224, 178);">
<div class="flex flex-wrap items-center gap-space-md">
<span class="font-label-lg text-label-lg text-on-surface">#TSG-20250405-3319</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">05 Apr 2025</span>
</div>
<span class="inline-flex items-center gap-space-xs bg-error-container text-on-error-container px-space-md py-space-xs rounded-full font-label-sm text-label-sm">
<span class="material-symbols-outlined text-body-sm">cancel</span>
                Dibatalkan
              </span>
</div>
<!-- Products -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md min-w-0">
<img alt="Mouse Wireless Ergonomis" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-surface-container-low" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-putih-hijau.png">
<div class="min-w-0">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Mouse Wireless Ergonomis</h3> <p class="font-body-sm text-body-sm text-on-surface-variant">1x • Putih</p>
</div>
</div>
<span class="font-label-md text-label-md text-on-surface shrink-0">Rp58.000</span>
</div>
</div>
<!-- Footer CTA -->
<div class="flex flex-wrap items-center justify-between gap-space-md pt-space-sm bg-surface-container-low/40 -mx-space-lg -mb-space-lg px-space-lg py-space-md rounded-b-xl">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Total Belanja</span>
<span class="font-headline-md text-headline-md text-on-surface-variant">Rp58.000</span>
</div>
<div class="flex items-center gap-space-sm">
<a href="/halaman/keranjang" class="inline-flex items-center justify-center px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-colors shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Beli Lagi</a>
</div>
</div>
</article>
</div>
</section>
</div>
</div>
</div>
<script>
  function copyResi(resi, btn) {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(resi);
    }
    const label = btn.querySelector('.copy-label');
    if (label) {
      label.textContent = 'Tersalin!';
      setTimeout(() => {
        label.textContent = 'Salin';
      }, 2000);
    }
  }

  function toggleTimeline(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    const isHidden = el.classList.toggle('hidden');
    const icon = btn.querySelector('.material-symbols-outlined');
    if (icon) {
      icon.textContent = isHidden ? 'expand_more' : 'expand_less';
    }
  }

  document.querySelectorAll('.order-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.order-tab').forEach(t => {
        t.classList.remove('bg-primary-container', 'text-on-primary');
        t.classList.add('bg-surface-container-low', 'text-on-surface-variant');
      });
      tab.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
      tab.classList.add('bg-primary-container', 'text-on-primary');

      const filter = tab.getAttribute('data-filter');
      document.querySelectorAll('.order-card').forEach(card => {
        if (filter === 'all' || card.getAttribute('data-status') === filter) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });

  const searchInput = document.getElementById('order-search-input');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase();
      document.querySelectorAll('.order-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.classList.toggle('hidden', !text.includes(q));
      });
    });
  }
</script></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl" style="background-color: rgb(255, 243, 224); border-top: 1px solid rgb(255, 224, 178);"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-3xl" style="color: rgb(230, 126, 0);">shopping_bag</span><span class="font-headline-sm text-headline-sm" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800; font-size: 22px;">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-3xl" style="color: rgb(230, 126, 0);">shopping_bag</span><span class="font-headline-sm text-headline-sm" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-weight: 800; font-size: 22px;">Zelva Shop</span></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>