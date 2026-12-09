<?php
// Zelva Shop — Katalog Produk (/halaman/katalog)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="zelva-theme-override">:root { --primary: #FFB81C; --primary-dark: #7A3E00; --primary-orange: #E67E00; --cream-bg: #FFF8E1; } body, main, .bg-surface, .bg-surface-bright, .bg-surface-container-low { background-color: #FFF8E1 !important; } .text-on-surface, h1, h2, h3, h4, .font-headline-lg, .font-headline-md, .font-headline-sm { color: #7A3E00 !important; } .text-primary, .text-primary-container, .text-tertiary, span.text-primary, a.text-primary, .material-symbols-outlined.text-primary, .material-symbols-outlined.text-primary-container { color: #E67E00 !important; } .text-tertiary-fixed-dim { color: #E67E00 !important; } .bg-primary, .bg-primary-container, button.bg-primary-container, button.bg-primary { background-color: #FFB81C !important; color: #7A3E00 !important; } .bg-primary-fixed { background-color: #FFDEAA !important; color: #7A3E00 !important; } .text-on-primary-fixed { color: #7A3E00 !important; } .bg-secondary-fixed { background-color: #FFE0B2 !important; color: #7A3E00 !important; } .text-on-secondary-fixed { color: #7A3E00 !important; } .bg-surface-container-lowest { background-color: #FFFFFF !important; } .bg-surface-container { background-color: #FFF3D6 !important; } .bg-surface-container-high { background-color: #FFECC0 !important; } .bg-surface-container-highest { background-color: #FFE4A8 !important; } .bg-primary\/10 { background-color: #FFEBB8 !important; color: #7A3E00 !important; } .bg-primary\/5 { background-color: #FFF8E1 !important; } .border-primary-container, .border-primary { border-color: #FFB81C !important; } input[type="checkbox"], input[type="radio"], .accent-primary-container { accent-color: #FFB81C !important; } a.bg-surface-container-low, button.bg-surface-container-low { background-color: #FFB81C !important; color: #7A3E00 !important; font-weight: 700 !important; } a.bg-surface-container-low:hover, button.bg-surface-container-low:hover { background-color: #FFA700 !important; color: #7A3E00 !important; } .aspect-square span.bg-surface-container-lowest\/90 { background-color: #FFF8E1 !important; color: #7A3E00 !important; border: 1px solid #FFE082 !important; font-weight: 700 !important; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/halaman/katalog" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" href="/halaman/keranjang" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors inline-block"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 143, 0); color: rgb(255, 255, 255);">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Top Banner & Breadcrumb Context -->
<div class="w-full bg-surface-container-low py-space-md border-b border-surface-container-high/50" style="background-color: rgb(255, 243, 208); border-color: rgb(240, 220, 176);">
<div class="max-w-7xl mx-auto px-margin">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-body-sm font-body-sm text-on-surface-variant mb-space-sm">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/katalog">Belanja Baru</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="text-on-surface font-label-md">Katalog Produk &amp; Kebutuhan Rumah</span>
</nav>
<!-- Page Header with Visual Metadata -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md pt-space-xs">
<div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm uppercase tracking-wider mb-space-xs" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[14px]" style="color: rgb(122, 62, 0);">eco</span>
            Garansi 100% Original
          </div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Katalog Produk Pilihan &amp; Kebutuhan Rumah Tangga</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt- space-xs max-w-3xl">
            Dikirim langsung dari 120+ pemasok mitra pilihan di seluruh Indonesia dengan jaminan mutu terbaik &amp; pengiriman cepat.
          </p>
</div>
<!-- Quick Info Badges -->
<div class="flex items-center gap-space-md shrink-0">
<div class="flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-sm rounded-xl shadow-sm">
<span class="material-symbols-outlined text-primary-container text-headline-sm">local_shipping</span>
<div class="text-left">
<span class="font-label-sm block text-outline">Jabodetabek</span>
<span class="font-label-md text-on-surface">Instan 2 Jam Tiba</span>
</div>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-sm rounded-xl shadow-sm">
<span class="material-symbols-outlined text-primary-container text-headline-sm">verified</span>
<div class="text-left">
<span class="font-label-sm block text-outline">Sertifikasi</span>
<span class="font-label-md text-on-surface">Original &amp; Bergaransi</span>
</div>
</div>
</div>
</div>
<!-- Active Filters Tag Bar -->
<div class="flex flex-wrap items-center gap-space-xs pt-space-md mt-space-sm border-t border-surface-container" style="border-color: rgb(255, 224, 178);">
<span class="font-label-sm text-outline uppercase tracking-wider mr-space-xs flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">tune</span> Filter Aktif:
        </span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-1 bg-surface-container-lowest rounded-full font-label-md text-primary shadow-sm hover:bg-surface-container-high transition-colors cursor-pointer group">
<span>Rumah Tangga</span>
<span class="material-symbols-outlined text-[16px] text-outline group-hover:text-error">close</span>
</span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-1 bg-surface-container-lowest rounded-full font-label-md text-primary shadow-sm hover:bg-surface-container-high transition-colors cursor-pointer group">
<span class="flex items-center gap-0.5">Rating 4.8+ <span class="material-symbols-outlined text-[14px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">star</span></span>
<span class="material-symbols-outlined text-[16px] text-outline group-hover:text-error">close</span>
</span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-1 bg-surface-container-lowest rounded-full font-label-md text-primary shadow-sm hover:bg-surface-container-high transition-colors cursor-pointer group">
<span>Harga &lt; Rp100.000</span>
<span class="material-symbols-outlined text-[16px] text-outline group-hover:text-error">close</span>
</span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-1 bg-surface-container-lowest rounded-full font-label-md text-primary shadow-sm hover:bg-surface-container-high transition-colors cursor-pointer group">
<span>Siap Kirim Instan</span>
<span class="material-symbols-outlined text-[16px] text-outline group-hover:text-error">close</span>
</span>
<button class="font-label-sm text-error hover:text-error-container hover:underline ml-space-sm transition-colors py-1 px-2">
          Reset Semua Filter
        </button>
</div>
</div>
</div>
<!-- Main Catalog Content Container -->
<div class="max-w-7xl mx-auto px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- ================= LEFT SIDEBAR FILTER (3 Columns on Desktop) ================= -->
<aside class="lg:col-span-3 w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-surface-container-high/60 sticky top-32">
<div class="flex items-center justify-between pb-space-sm mb-space-sm border-b border-surface-container-high">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-headline-sm">filter_alt</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Filter Produk</span>
</div>
<button class="font-label-md text-primary hover:text-primary-container font-semibold transition-colors">Reset</button>
</div>
<!-- Filter Section 1: Kategori Produk -->
<div class="py-space-sm border-b border-surface-container-high">
<div class="flex items-center justify-between mb-space-sm cursor-pointer">
<span class="font-label-lg text-on-surface">Kategori Produk</span>
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">expand_less</span>
</div>
<div class="space-y-space-xs">
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface font-semibold">Rumah Tangga</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm" style="background-color: rgb(255, 224, 130); color: rgb(122, 62, 0); font-weight: 700;">142</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Fashion</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">88</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Sepatu &amp; Olahraga</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">64</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Aksesoris</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">52</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Kecantikan &amp; Perawatan</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">45</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Elektronik</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">38</span>
</label>
</div>
</div>
<!-- Filter Section 2: Rentang Harga Slider -->
<div class="py-space-sm border-b border-surface-container-high">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-lg text-on-surface">Rentang Harga (IDR)</span>
<span class="font-label-sm text-primary font-semibold">Terapkan</span>
</div>
<!-- Inputs -->
<div class="grid grid-cols-2 gap-space-xs mb-space-sm">
<div class="bg-surface-container-low rounded-lg p-space-xs flex flex-col">
<span class="text-[10px] text-outline font-label-sm">Minimum</span>
<input class="bg-transparent font-label-md text-on-surface border-0 focus:outline-none w-full" type="text" value="Rp0">
</div>
<div class="bg-surface-container-low rounded-lg p-space-xs flex flex-col">
<span class="text-[10px] text-outline font-label-sm">Maksimum</span>
<input class="bg-transparent font-label-md text-on-surface border-0 focus:outline-none w-full" type="text" value="Rp100.000">
</div>
</div>
<!-- Visual Range Slider Track -->
<div class="px-1 py-space-xs mb-space-sm">
<div class="relative w-full h-1.5 bg-surface-container-high rounded-full">
<div class="absolute left-0 right-1/4 h-full bg-primary-container rounded-full" style="background-color: rgb(255, 184, 28);"></div>
<div class="absolute left-0 top-1/2 -translate-y-1/2 w-4 h-4 bg-surface-container-lowest rounded-full border-2 border-primary-container shadow cursor-pointer" style="border-color: rgb(255, 184, 28);"></div>
<div class="absolute right-1/4 top-1/2 -translate-y-1/2 w-4 h-4 bg-surface-container-lowest rounded-full border-2 border-primary-container shadow cursor-pointer" style="border-color: rgb(255, 184, 28);"></div>
</div>
</div>
<!-- Quick Price Chips -->
<div class="grid grid-cols-2 gap-space-xs">
<button class="bg-surface-container-low hover:bg-secondary-fixed/50 text-left px-space-xs py-1 rounded text-body-sm font-label-md text-on-surface-variant transition-colors truncate">&lt; Rp25.000</button>
<button class="bg-surface-container-low hover:bg-secondary-fixed/50 text-left px-space-xs py-1 rounded text-body-sm font-label-md text-on-surface-variant transition-colors truncate">Rp25rb - Rp50rb</button>
<button class="bg-primary/10 text-primary text-left px-space-xs py-1 rounded text-body-sm font-label-md font-semibold truncate" style="background-color: rgb(255, 230, 181); color: rgb(122, 62, 0); font-weight: 700;">Rp50rb - Rp100rb</button>
<button class="bg-surface-container-low hover:bg-secondary-fixed/50 text-left px-space-xs py-1 rounded text-body-sm font-label-md text-on-surface-variant transition-colors truncate">&gt; Rp100.000</button>
</div>
</div>
<!-- Filter Section 3: Rating Minimum -->
<div class="py-space-sm border-b border-surface-container-high">
<span class="font-label-lg text-on-surface block mb-space-sm">Rating Ulasan Pelanggan</span>
<div class="space-y-space-xs">
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<span class="flex items-center gap-space-xs">
<input checked="" class="accent-primary-container" name="rating-filter" type="radio">
<span class="flex items-center text-tertiary-fixed-dim">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface ml-1 font-semibold">4.8 ke atas</span>
</span>
</span>
<span class="font-body-sm text-outline">320+</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="accent-primary-container" name="rating-filter" type="radio">
<span class="flex items-center text-tertiary-fixed-dim">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface ml-1">4.5 ke atas</span>
</span>
</span>
<span class="font-body-sm text-outline">189+</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="accent-primary-container" name="rating-filter" type="radio">
<span class="flex items-center text-tertiary-fixed-dim">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface ml-1">4.0 ke atas</span>
</span>
</span>
<span class="font-body-sm text-outline">48+</span>
</label>
</div>
</div>
<!-- Filter Section 4: Lokasi & Asal Pengiriman -->
<div class="py-space-sm border-b border-surface-container-high">
<span class="font-label-lg text-on-surface block mb-space-sm">Asal Promo &amp; Pengiriman</span>
<div class="space-y-space-xs">
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Hub Terdekat (&lt; 5km)</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Pemasok Dataran Tinggi Lembang</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Gudang Batu Malang</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Gudang Muara Baru</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Kemitraan Pemasok Lokal</span>
</label>
</div>
</div>
<!-- Filter Section 5: Sertifikasi & Jaminan -->
<div class="pt-space-sm">
<span class="font-label-lg text-on-surface block mb-space-sm">Sertifikasi &amp; Kecepatan</span>
<div class="space-y-space-xs">
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface font-semibold text-primary" style="color: rgb(122, 62, 0); font-weight: 700;">original Tersertifikasi</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Original Terjamin</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Uji Garansi Original 100%</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Ready Instant (Kirim Cepat)</span>
</label>
</div>
</div>
</aside>
<!-- ================= RIGHT CATALOG CONTENT (9 Columns on Desktop) ================= -->
<section class="lg:col-span-9 w-full flex flex-col gap-space-lg">
<!-- Toolbar & Sorting Bar -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-surface-container-high/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div>
<span class="font-body-sm text-outline block">Hasil Pencarian</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Menampilkan 1 – 16 dari 458 Produk</h2>
</div>
<!-- Jabodetabek badge -->
<div class="hidden xl:flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary">electric_bolt</span>
<span>Siap Kirim Instan 2 Jam Jabodetabek</span>
</div>
</div>
<div class="flex items-center gap-space-md self-end md:self-auto">
<!-- Sort dropdown -->
<div class="flex items-center gap-space-xs">
<span class="font-body-sm text-on-surface-variant whitespace-nowrap">Urutkan:</span>
<div class="relative inline-block">
<select class="appearance-none bg-surface-container-low border-0 text-on-surface font-label-md py-space-xs pl-space-md pr-space-xl rounded-lg focus:outline-none cursor-pointer">
<option selected="">Paling Sesuai</option>
<option>Terlaris Bulan Ini</option>
<option>Harga: Terendah ke Tertinggi</option>
<option>Harga: Tertinggi ke Terendah</option>
<option>Promo Terbaru</option>
<option>Ulasan Terbanyak</option>
</select>
<span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[18px]">expand_more</span>
</div>
</div>
<!-- View Switcher -->
<div class="flex items-center bg-surface-container-low p-1 rounded-lg">
<button aria-label="Mode Grid" class="p-1 rounded bg-surface-container-lowest text-primary shadow-sm">
<span class="material-symbols-outlined text-[20px]">grid_view</span>
</button>
<button aria-label="Mode List" class="p-1 rounded text-outline hover:text-on-surface transition-colors">
<span class="material-symbols-outlined text-[20px]">view_list</span>
</button>
</div>
</div>
</div>
<!-- 12 PRODUCT CARDS GRID (4 COLUMNS DESKTOP) -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-gutter w-full">
<!-- Product Card 1 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<a href="/halaman/detail-produk" class="block w-full h-full" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png"></a>
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-35%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Promo</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Jakarta • Produk Lokal</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors"><a href="/halaman/detail-produk" class="hover:underline">Headphone Wireless ANC</a></h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp29.900</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp46.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.9</span>
<span class="text-outline text-[12px] font-body-sm">| 1.2rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Garansi</span>
</div>
<a href="/halaman/keranjang" class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[18px]">shopping_cart</span><span>+ Keranjang</span></a>
</div>
</div>
</div>
<!-- Product Card 2 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-hitam-hijau.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-20%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Original</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Gudang Zelva • Jakarta</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Sepatu Lari Velocity Pro
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp89.000</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp112.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">5.0</span>
<span class="text-outline text-[12px] font-body-sm">| 840 terjual</span>
</div>
<span class="bg-secondary-fixed text-on-secondary-fixed text-[10px] font-bold px-1.5 py-0.5 rounded">Promo</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 3 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Hardcase Headphone dan Kabel Audio" src="/assets/products/hardcase.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-25%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Original</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Jakarta • produk original</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Jam Tangan Analog Klasik
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp74.500</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp99.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.9</span>
<span class="text-outline text-[12px] font-body-sm">| 2.1rb terjual</span>
</div>
<span class="bg-primary-fixed text-on-primary-fixed text-[10px] font-bold px-1.5 py-0.5 rounded">Instan</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 4 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-40%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Original</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Lembang • Rumah Tangga</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Sepatu Lari Stealth Nitro
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp16.500</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp27.500</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.8</span>
<span class="text-outline text-[12px] font-body-sm">| 3.4rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Promo</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 5 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-hitam-hijau.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-18%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Promo</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Impor Premium • produk</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Tas Ransel Kulit Premium
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp38.000</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp46.500</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.9</span>
<span class="text-outline text-[12px] font-body-sm">| 1.9rb terjual</span>
</div>
<span class="bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold px-1.5 py-0.5 rounded">Paling Laris</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 6 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-22%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Reguler</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Sukabumi • produk original</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Sepatu Lari Teal Pro
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp54.500</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp70.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.9</span>
<span class="text-outline text-[12px] font-body-sm">| 950 terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Original 100%</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 7 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Sepatu Lari AeroFlow" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-30%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Baru</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Malang • Fashion</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Kacamata Hitam Polarized
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp32.000</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp45.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.8</span>
<span class="text-outline text-[12px] font-body-sm">| 4.1rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Favorit</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 8 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Sepatu Lari Aura Solar Marathon" src="/assets/products/sepatu-koral.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-15%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Garansi Resmi</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Bogor • Gudang Zelva</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Power Bank 10000mAh
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp26.900</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp31.500</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">5.0</span>
<span class="text-outline text-[12px] font-body-sm">| 6.8rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Bebas Bakteri</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 9 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-31%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Original</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Bandung • Kota</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Sepatu Stealth Nitro Original
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp12.500</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp18.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.8</span>
<span class="text-outline text-[12px] font-body-sm">| 3.1rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Bersih Siap Pakai</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 10 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/hardcase.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-25%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Promo</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Jakarta • Gudang Zelva</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Keyboard Mechanical RGB
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp28.500</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp38.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.8</span>
<span class="text-outline text-[12px] font-body-sm">| 5.4rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Tahan Lama</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 11 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-putih-hijau.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-23%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Baru</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Laut Selatan • produk</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Mouse Wireless Ergonomis
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp58.000</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp75.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.7</span>
<span class="text-outline text-[12px] font-body-sm">| 920 terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Bebas Pengawet</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
<!-- Product Card 12 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 border border-surface-container-high/60 flex flex-col group">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-22%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">100% Original</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Jakarta • Sepatu &amp; Olahraga</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Sepatu Lari Aura Solar
                </h3>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-primary text-[17px] font-bold">Rp48.000</span>
<span class="font-body-sm text-outline line-through text-[12px]">Rp62.000</span>
</div>
<div class="flex items-center justify-between mt-1 mb-space-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-on-surface text-[12px]">4.9</span>
<span class="text-outline text-[12px] font-body-sm">| 1.8rb terjual</span>
</div>
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Original</span>
</div>
<button class="w-full py-2 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-primary font-label-md rounded-lg flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</div>
</div>
<!-- Pagination Section -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-surface-container-high/60 flex flex-col sm:flex-row items-center justify-between gap-space-md mt-space-sm">
<span class="font-body-sm text-on-surface-variant">
            Menampilkan halaman <strong class="text-on-surface font-semibold">1</strong> dari <strong class="text-on-surface font-semibold">29</strong>
</span>
<div class="flex items-center gap-space-xs min-w-0 overflow-x-auto max-w-full">
<button class="flex items-center gap-1 px-space-md py-2 rounded-lg bg-surface-container-low text-outline cursor-not-allowed font-label-md">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
<span>Sebelumnya</span>
</button>
<div class="flex items-center gap-1">
<button class="w-9 h-9 rounded-lg bg-primary-container text-on-primary font-label-md font-bold shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">1</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container-low text-on-surface font-label-md transition-colors">2</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container-low text-on-surface font-label-md transition-colors">3</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container-low text-on-surface font-label-md transition-colors">4</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container-low text-on-surface font-label-md transition-colors">5</button>
<span class="px-1 text-outline font-label-md">...</span>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container-low text-on-surface font-label-md transition-colors">29</button>
</div>
<button class="flex items-center gap-1 px-space-md py-2 rounded-lg bg-surface-container-low hover:bg-secondary-fixed/60 text-on-surface font-label-md transition-colors">
<span>Berikutnya</span>
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</section>
</div>
<!-- ================= DEDICATED EMPTY STATE SHOWCASE PREVIEW SECTION ================= -->
<div class="mt-space-xl pt-space-xl border-t border-surface-container-high/60">
<div class="flex items-center justify-between mb-space-md">
<div>
<span class="font-label-sm uppercase tracking-wider text-outline block">Showcase Desain Terpadu</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Pratinjau: Tampilan Ketika Produk Tidak Ditemukan (Empty State Filter)</h2>
</div>
<span class="px-space-sm py-1 bg-surface-container-high text-on-surface-variant font-label-sm rounded-full">
          Simulasi Sistem Marketplace
        </span>
</div>
<!-- Empty State Card Surface -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm border border-surface-container-high/70 flex flex-col items-center text-center relative overflow-hidden">
<!-- Decorative subtle background circle -->
<div class="absolute -top-16 -right-16 w-64 h-64 bg-primary/5 rounded-full pointer-events-none blur-2xl"></div>
<div class="absolute -bottom-16 -left-16 w-64 h-64 bg-tertiary-fixed/20 rounded-full pointer-events-none blur-2xl"></div>
<!-- Custom Illustrated Empty State Graphics -->
<div class="relative w-28 h-28 mb-space-md flex items-center justify-center">
<div class="w-24 h-24 rounded-full bg-surface-container-low flex items-center justify-center">
<span class="material-symbols-outlined text-[54px] text-primary-container">shopping_basket</span>
</div>
<div class="absolute bottom-1 right-1 w-10 h-10 rounded-full bg-surface-container-lowest shadow-md flex items-center justify-center border-2 border-surface-container-low">
<span class="material-symbols-outlined text-[22px] text-tertiary">search_off</span>
</div>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface max-w-lg mb-space-xs">
          Yah, Produk yang Anda Cari Belum Ditemukan
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl mb-space-lg">
          Kombinasi kata kunci atau filter yang Anda pilih saat ini belum memiliki stok tersedia di Hub terdekat. Coba longgarkan rentang harga, hapus beberapa tag filter, atau pilih produk alternatif berikut.
        </p>
<!-- Empty State Action CTA Buttons -->
<div class="flex flex-wrap items-center justify-center gap-space-md mb-space-xl">
<button class="px-space-lg py-2.5 bg-primary-container text-on-primary hover:bg-primary font-label-lg rounded-xl shadow-sm hover:shadow transition-all flex items-center gap-2" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[20px]">rebaru</span>
<span>Reset Semua Filter</span>
</button>
<button class="px-space-lg py-2.5 bg-surface-container-low hover:bg-secondary-fixed text-primary font-label-lg rounded-xl transition-colors flex items-center gap-2" style="background-color: rgb(255, 243, 214); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(255, 222, 170);">
<span class="material-symbols-outlined text-[20px]">help_center</span>
<span>Titip Produk / Hubungi Bantuan</span>
</button>
</div>
<!-- Recommended Alternative Products Preview Row -->
<div class="w-full pt-space-lg border-t border-surface-container-high/50 text-left">
<div class="flex items-center justify-between mb-space-md">
<div>
<span class="font-label-lg text-on-surface block font-bold">Rekomendasi Produk Alternatif Terpopuler</span>
<span class="font-body-sm text-outline">Banyak dibeli warga sekitar dalam 2 jam terakhir</span>
</div>
<a class="font-label-md text-primary hover:underline flex items-center gap-1" href="/halaman/katalog">
<span>Lihat Semua Rekomendasi</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter w-full">
<!-- Alternative 1 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Lembang Pilihan</span>
<h4 class="font-label-md text-on-surface truncate">Lampu Meja LED</h4>
<span class="font-label-md text-primary font-bold">Rp12.000</span>
</div>
</div>
<!-- Alternative 2 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Lampung Pilihan</span>
<h4 class="font-label-md text-on-surface truncate">Dompet Kulit Pria</h4>
<span class="font-label-md text-primary font-bold">Rp24.500</span>
</div>
</div>
<!-- Alternative 3 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Original</span>
<h4 class="font-label-md text-on-surface truncate">Speaker Bluetooth Mini</h4>
<span class="font-label-md text-primary font-bold">Rp34.000</span>
</div>
</div>
<!-- Alternative 4 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/aura-solar.png">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Jakarta • Original</span>
<h4 class="font-label-md text-on-surface truncate">Lampu Meja LED Premium 5kg</h4>
<span class="font-label-md text-primary font-bold">Rp79.000</span>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>











<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999; background-color: rgb(37, 211, 102);" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>