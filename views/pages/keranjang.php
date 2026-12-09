<?php
// Zelva Shop — Keranjang Belanja (/halaman/keranjang)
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="no-green-theme-override">:root{--primary-color:#7A3E00;--primary-bg:#FFB81C;--orange-price:#E67E00;--warm-cream:#FFF8E1;--brown-text:#7A3E00;}body,main{background-color:#FFF8E1 !important;color:#7A3E00 !important;}h1,h2,h3,h4,h5,p,span,a,div{color:inherit;}input[type="checkbox"]{accent-color:#FFB81C !important;border-color:#7A3E00 !important;}.text-primary,.text-primary-container,[class*="text-primary"],.text-surface-tint{color:#E67E00 !important;}.bg-primary,.bg-primary-container{background-color:#FFB81C !important;color:#7A3E00 !important;}.bg-primary-fixed,.bg-primary-fixed\/20,.bg-primary-fixed\/50{background-color:#FFF8E1 !important;color:#7A3E00 !important;border-color:#E67E00 !important;}.bg-surface,.bg-surface-bright{background-color:#FFF8E1 !important;}.bg-surface-container-low,.bg-surface-container-low\/60,.bg-surface-container-low\/40{background-color:#FFF8E1 !important;}.bg-surface-container,.bg-surface-container-high,.bg-surface-variant{background-color:#FDEFD6 !important;}.bg-surface-tint{background-color:#FFB81C !important;color:#7A3E00 !important;}.bg-tertiary-container{background-color:#FFB81C !important;color:#7A3E00 !important;}.text-on-tertiary-container{color:#7A3E00 !important;}.text-on-primary-fixed-variant,.text-on-primary{color:#7A3E00 !important;}.text-on-surface,.text-on-surface-variant{color:#7A3E00 !important;}header{background-color:rgba(255,255,255,0.96) !important;border-bottom:1px solid #FDEFD6;}footer{background-color:#FFF8E1 !important;border-top:1px solid #FDEFD6;}</style><style id="stepper-style-override">.flex.items-center.bg-surface-container-low.rounded-lg.p-0\.5{background-color:#FFF8E1 !important;border:1px solid #E67E00;}.flex.items-center.bg-surface-container-low.rounded-lg.p-0\.5 button{color:#7A3E00 !important;background-color:#FFF8E1 !important;}.flex.items-center.bg-surface-container-low.rounded-lg.p-0\.5 button:hover{background-color:#FFB81C !important;}.flex.items-center.bg-surface-container-low.rounded-lg.p-0\.5 span{color:#7A3E00 !important;}</style><style id="price-color-override">.text-headline-sm.text-primary,.text-headline-md.text-primary,.min-w-\[80px\] span.font-bold,.lg\:col-span-4 .text-primary span.font-semibold{color:#E67E00 !important;}</style><style id="recommendations-color-override">button[title="Tambah ke keranjang"]{background-color:#FFB81C !important;color:#7A3E00 !important;}button[title="Tambah ke keranjang"]:hover{background-color:#E67E00 !important;color:#ffffff !important;}.grid-cols-2 .bg-primary-container,.grid-cols-2 .bg-surface-tint{background-color:#FFB81C !important;color:#7A3E00 !important;}</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/halaman/keranjang" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer hover:opacity-90 transition-opacity"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><button aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">3</span></button><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Content Area -->
<div class="max-w-7xl mx-auto w-full px-margin py-space-md">
<!-- Breadcrumb & Page Header -->
<div class="flex flex-col gap-space-xs mb-space-lg">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="/">
<span class="material-symbols-outlined text-body-md">storefront</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
<span class="text-on-surface font-label-md text-label-md">Keranjang Belanja</span>
</nav>
<div class="flex items-center justify-between mt-space-xs">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Keranjang Belanja</h1>
<span class="bg-primary-fixed text-on-primary-fixed-variant font-label-md text-label-md px-space-sm py-0.5 rounded-full" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); border: 1px solid rgb(230, 126, 0);">
            3 Produk
          </span>
</div>
<div class="hidden sm:flex items-center gap-space-xs text-primary font-label-md text-label-md bg-surface-container-low px-space-md py-space-xs rounded-full" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); border: 1px solid rgb(230, 126, 0);">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Jaminan Keaslian 100% atau Ganti Baru</span>
</div>
</div>
</div>
<!-- Main 2-Column Cart Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Left Column: Items List & Promotions (approx 68% -> 8 cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-md">
<!-- Top Select All Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<label class="flex items-center gap-space-sm cursor-pointer select-none">
<input checked="" class="w-5 h-5 accent-primary-container rounded cursor-pointer transition-colors" id="selectAllCheckbox" type="checkbox">
<span class="font-label-lg text-label-lg text-on-surface">Pilih Semua (3 Produk)</span>
</label>
<button class="flex items-center gap-1 text-outline hover:text-error font-label-md text-label-md transition-colors py-1 px-space-sm rounded-lg hover:bg-error-container/30" id="bulkDeleteBtn">
<span class="material-symbols-outlined text-body-md">delete_sweep</span>
<span>Hapus Pilihan</span>
</button>
</div>
<!-- Seller Group Container -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
<!-- Seller Header & Free Shipping Milestone -->
<div class="bg-surface-container-low/60 p-space-md" style="background-color: rgb(255, 248, 225); border-bottom: 1px solid rgb(240, 222, 180);">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs pb-space-sm">
<div class="flex items-center gap-space-sm">
<input checked="" class="w-5 h-5 accent-primary-container rounded cursor-pointer" type="checkbox">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">warehouse</span>
<span class="font-label-lg text-label-lg text-on-surface">Hub Zelva Shop Jakarta Selatan</span>
<span class="material-symbols-outlined text-primary-container text-[18px]" style="font-variation-settings: 'FILL' 1;" title="Verified Hub">verified_user</span>
</div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-body-sm text-primary">electric_moped</span>
                Pengiriman Instan &amp; Sameday
              </span>
</div>
<!-- Free Ongkir Progress Indicator -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg flex flex-col gap-1.5 mt-space-xs" style="background-color: rgb(255, 248, 225); border: 1px solid rgb(230, 126, 0); color: rgb(122, 62, 0);">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="flex items-center gap-1 text-primary-container">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                  Bebas Ongkir Min. Rp50.000
                </span>
<span class="text-primary font-bold bg-primary-fixed px-2 py-0.5 rounded-full" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">
                  Tercapai! (Hemat Rp15.000)
                </span>
</div>
<!-- Progress Bar -->
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="background-color: rgb(230, 126, 0); width: 100%;"></div>
</div>
</div>
</div>
<!-- Product Item 1: Headphone ANC -->
<div class="p-space-md bg-surface-container-lowest flex flex-col gap-space-sm">
<div class="flex items-start gap-space-md">
<input checked="" class="w-5 h-5 accent-primary-container rounded mt-2 cursor-pointer shrink-0" type="checkbox">
<!-- Thumbnail -->
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 bg-surface-container-low relative">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-1.5 left-1.5 bg-tertiary-container text-on-tertiary-container font-label-sm text-[10px] px-1.5 py-0.5 rounded font-bold" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
                  -35%
                </span>
</div>
<!-- Product Details & Pricing -->
<div class="flex-1 min-w-0 flex flex-col justify-between">
<div>
<div class="flex items-start justify-between gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface truncate">
                      Headphone Wireless ANC
                    </h2>
</div>
<div class="mt-1 flex flex-wrap items-center gap-space-xs">
<span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded-md">
                      Varian: Hitam
                    </span>
<span class="text-tertiary font-body-sm text-[11px] font-semibold bg-tertiary-fixed/40 px-2 py-0.5 rounded-md">
                      Sisa 18 pcs
                    </span>
</div>
</div>
<div class="mt-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<!-- Pricing Group -->
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp29.900</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp46.000</span>
</div>
<!-- Stepper & Actions -->
<div class="zv-cart-actions flex items-center justify-between sm:justify-end gap-space-md">
<!-- Wishlist & Trash -->
<div class="flex items-center gap-1">
<button aria-label="Pindahkan ke Wishlist" class="p-1.5 text-outline hover:text-primary rounded-lg hover:bg-surface-container transition-colors" title="Pindahkan ke Favorit">
<span class="material-symbols-outlined text-[20px]">favorite</span>
</button>
<button aria-label="Hapus Item" class="p-1.5 text-outline hover:text-error rounded-lg hover:bg-error-container/40 transition-colors" title="Hapus Produk">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</div>
<!-- Quantity Stepper -->
<div class="flex items-center bg-surface-container-low rounded-lg p-0.5">
<button class="w-8 h-8 flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-md transition-all font-bold">
<span class="material-symbols-outlined text-[16px]">remove</span>
</button>
<span class="w-8 text-center font-label-lg text-label-lg text-on-surface font-bold">2</span>
<button class="w-8 h-8 flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-md transition-all font-bold">
<span class="material-symbols-outlined text-[16px]">add</span>
</button>
</div>
<!-- Line Total -->
<div class="text-right min-w-[80px]">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Subtotal</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Rp59.800</span>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="h-px bg-surface-container mx-space-md"></div>
<!-- Product Item 2: Jam Tangan Analog Klasik -->
<div class="p-space-md bg-surface-container-lowest flex flex-col gap-space-sm">
<div class="flex items-start gap-space-md">
<input checked="" class="w-5 h-5 accent-primary-container rounded mt-2 cursor-pointer shrink-0" type="checkbox">
<!-- Thumbnail -->
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 bg-surface-container-low relative">
<img class="w-full h-full object-cover" data-alt="Sepatu Lari Velocity Pro" src="/assets/products/sepatu-hitam-hijau.png">
<span class="absolute top-1.5 left-1.5 bg-tertiary-container text-on-tertiary-container font-label-sm text-[10px] px-1.5 py-0.5 rounded font-bold" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
                  -25%
                </span>
</div>
<!-- Product Details & Pricing -->
<div class="flex-1 min-w-0 flex flex-col justify-between">
<div>
<div class="flex items-start justify-between gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface truncate">
                      Jam Tangan Analog Klasik
                    </h2>
</div>
<div class="mt-1 flex flex-wrap items-center gap-space-xs">
<span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded-md">
                      Varian: Hitam
                    </span>
<span class="text-primary-container font-body-sm text-[11px] font-semibold bg-primary-fixed/50 px-2 py-0.5 rounded-md flex items-center gap-1" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); border: 1px solid rgb(230, 126, 0);">
<span class="material-symbols-outlined text-[12px]">verified</span> Kemasan Aman &amp; Rapi
                    </span>
</div>
</div>
<div class="mt-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<!-- Pricing Group -->
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp74.500</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp99.000</span>
</div>
<!-- Stepper & Actions -->
<div class="zv-cart-actions flex items-center justify-between sm:justify-end gap-space-md">
<!-- Wishlist & Trash -->
<div class="flex items-center gap-1">
<button aria-label="Pindahkan ke Wishlist" class="p-1.5 text-outline hover:text-primary rounded-lg hover:bg-surface-container transition-colors" title="Pindahkan ke Favorit">
<span class="material-symbols-outlined text-[20px]">favorite</span>
</button>
<button aria-label="Hapus Item" class="p-1.5 text-outline hover:text-error rounded-lg hover:bg-error-container/40 transition-colors" title="Hapus Produk">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</div>
<!-- Quantity Stepper -->
<div class="flex items-center bg-surface-container-low rounded-lg p-0.5">
<button class="w-8 h-8 flex items-center justify-center text-outline hover:text-primary rounded-md transition-all font-bold cursor-not-allowed opacity-50">
<span class="material-symbols-outlined text-[16px]">remove</span>
</button>
<span class="w-8 text-center font-label-lg text-label-lg text-on-surface font-bold">1</span>
<button class="w-8 h-8 flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-md transition-all font-bold">
<span class="material-symbols-outlined text-[16px]">add</span>
</button>
</div>
<!-- Line Total -->
<div class="text-right min-w-[80px]">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Subtotal</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Rp74.500</span>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="h-px bg-surface-container mx-space-md"></div>
<!-- Product Item 3: produk Slice -->
<div class="p-space-md bg-surface-container-lowest flex flex-col gap-space-sm">
<div class="flex items-start gap-space-md">
<input checked="" class="w-5 h-5 accent-primary-container rounded mt-2 cursor-pointer shrink-0" type="checkbox">
<!-- Thumbnail -->
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 bg-surface-container-low relative">
<img class="w-full h-full object-cover" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/sepatu-hitam-hijau.png">
<span class="absolute top-1.5 left-1.5 bg-tertiary-container text-on-tertiary-container font-label-sm text-[10px] px-1.5 py-0.5 rounded font-bold" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
                  -20%
                </span>
</div>
<!-- Product Details & Pricing -->
<div class="flex-1 min-w-0 flex flex-col justify-between">
<div>
<div class="flex items-start justify-between gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface truncate">
                      Sepatu Lari Velocity Pro
                    </h2>
</div>
<div class="mt-1 flex flex-wrap items-center gap-space-xs">
<span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded-md">
                      Varian: Putih
                    </span>
<span class="text-on-surface-variant font-body-sm text-[11px] bg-surface-container-high px-2 py-0.5 rounded-md">
                      Garansi Resmi ID0011000
                    </span>
</div>
</div>
<div class="mt-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<!-- Pricing Group -->
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp89.000</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp112.000</span>
</div>
<!-- Stepper & Actions -->
<div class="zv-cart-actions flex items-center justify-between sm:justify-end gap-space-md">
<!-- Wishlist & Trash -->
<div class="flex items-center gap-1">
<button aria-label="Pindahkan ke Wishlist" class="p-1.5 text-outline hover:text-primary rounded-lg hover:bg-surface-container transition-colors" title="Pindahkan ke Favorit">
<span class="material-symbols-outlined text-[20px]">favorite</span>
</button>
<button aria-label="Hapus Item" class="p-1.5 text-outline hover:text-error rounded-lg hover:bg-error-container/40 transition-colors" title="Hapus Produk">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</div>
<!-- Quantity Stepper -->
<div class="flex items-center bg-surface-container-low rounded-lg p-0.5">
<button class="w-8 h-8 flex items-center justify-center text-outline hover:text-primary rounded-md transition-all font-bold cursor-not-allowed opacity-50">
<span class="material-symbols-outlined text-[16px]">remove</span>
</button>
<span class="w-8 text-center font-label-lg text-label-lg text-on-surface font-bold">1</span>
<button class="w-8 h-8 flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-md transition-all font-bold">
<span class="material-symbols-outlined text-[16px]">add</span>
</button>
</div>
<!-- Line Total -->
<div class="text-right min-w-[80px]">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Subtotal</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Rp89.000</span>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Voucher & Promo Section -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-on-surface font-label-lg text-label-lg">
<span class="material-symbols-outlined text-primary" style="color: rgb(230, 126, 0) !important;">confirmation_number</span>
<span>Kupon &amp; Voucher Diskon Zelva Shop</span>
</div>
<span class="text-outline font-body-sm text-body-sm">Maks. 2 voucher per transaksi</span>
</div>
<!-- Input Code Row -->
<div class="flex flex-col sm:flex-row items-stretch gap-space-sm">
<div class="relative flex-1">
<input class="w-full bg-surface-container-low text-on-surface font-body-md text-body-md px-space-md py-2.5 rounded-lg border-0 focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary outline-none transition-all placeholder:text-outline" placeholder="Masukkan kode promo (misal: ZELVAHEMAT20)" type="text">
<span class="absolute right-3 top-2.5 text-primary material-symbols-outlined text-body-lg" style="color: rgb(230, 126, 0) !important;">loyalty</span>
</div>
<button class="bg-primary hover:bg-surface-tint text-on-primary font-label-lg text-label-lg px-space-lg py-2.5 rounded-lg transition-colors shrink-0 flex items-center justify-center gap-1 shadow-sm" style="font-weight: 700; background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
<span>Pakai</span>
</button>
</div>
<!-- Active Applied Voucher Chip -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between bg-primary-fixed/20 p-space-sm rounded-lg gap-space-xs" style="background-color: rgb(255, 248, 225) !important; border: 1px solid rgb(230, 126, 0) !important; color: rgb(122, 62, 0) !important;">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-[18px]">done</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-primary font-bold tracking-wider" style="color: rgb(230, 126, 0) !important;">ZELVAHEMAT20</span>
<span class="bg-primary text-on-primary text-[10px] font-bold px-2 py-0.2 rounded-full uppercase" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Potongan langsung Rp20.000 • Berlaku hingga hari ini 23:59</p>
</div>
</div>
<button class="text-outline hover:text-error text-body-sm font-label-md flex items-center gap-0.5 ml-auto sm:ml-0" title="Lepas Voucher">
<span class="material-symbols-outlined text-[16px]">close</span>
<span>Lepas</span>
</button>
</div>
<!-- Quick Recommendation Banner -->
<div class="flex items-center justify-between bg-surface-container-low px-space-md py-space-xs rounded-lg cursor-pointer hover:bg-surface-container transition-colors group" style="background-color: rgb(255, 248, 225) !important; border: 1px solid rgb(230, 126, 0) !important; color: rgb(122, 62, 0) !important;">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]" style="color: rgb(230, 126, 0) !important;">local_offer</span>
<span class="font-label-md text-label-md text-on-surface">Voucher Gratis Ongkir Rp15.000 sudah otomatis diterapkan!</span>
</div>
<span class="text-primary font-label-md text-label-md group-hover:translate-x-1 transition-transform flex items-center">
              Lihat Kupon Lain <span class="material-symbols-outlined text-[16px]">chevron_right</span>
</span>
</div>
</div>
</div>
<!-- Right Column: Sticky Order Summary (approx 32% -> 4 cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-md sticky top-32">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Ringkasan Belanja</h2>
<span class="text-primary font-label-md text-label-md bg-surface-container-low px-2 py-0.5 rounded-full" style="border: 1px solid rgb(230, 126, 0); background-color: rgb(255, 248, 225) !important; color: rgb(122, 62, 0) !important;">4 Barang</span>
</div>
<!-- Cost Breakdown List -->
<div class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface-variant">
<div class="flex items-center justify-between">
<span>Total Harga (4 Barang)</span>
<span class="text-on-surface font-medium">Rp223.300</span>
</div>
<div class="flex items-center justify-between">
<div class="flex items-center gap-1">
<span>Estimasi Ongkos Kirim</span>
<span class="material-symbols-outlined text-outline text-[16px]" title="Dihitung berdasarkan Hub Jakarta Selatan">info</span>
</div>
<span class="text-on-surface font-medium">Rp15.000</span>
</div>
<div class="flex items-center justify-between text-primary">
<div class="flex items-center gap-1">
<span>Diskon Ongkir (Kupon Zelva Shop)</span>
</div>
<span class="font-semibold">-Rp15.000</span>
</div>
<div class="flex items-center justify-between text-primary">
<div class="flex items-center gap-1">
<span>Diskon Kupon (ZELVAHEMAT20)</span>
</div>
<span class="font-semibold">-Rp20.000</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<div class="flex items-center gap-1">
<span>Biaya Layanan &amp; Kemasan Rapi</span>
<span class="material-symbols-outlined text-outline text-[16px]" title="Termasuk bubble wrap dan kardus ramah lingkungan">help</span>
</div>
<span class="text-on-surface font-medium">Rp2.000</span>
</div>
</div>
<!-- Highlight Savings Badge -->
<div class="bg-tertiary-fixed/30 text-tertiary font-label-md text-label-md px-space-md py-space-xs rounded-lg flex items-center justify-center gap-1.5" style="border: 1px solid rgb(230, 126, 0); background-color: rgb(255, 248, 225) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-[18px]">savings</span>
<span>Total Hemat <strong>Rp52.200</strong> dari harga normal!</span>
</div>
<!-- Total Bill -->
<div class="pt-space-xs border-t border-surface-container flex flex-col gap-1">
<div class="flex items-baseline justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">Total Tagihan</span>
<span class="font-headline-md text-headline-md text-primary font-bold">Rp205.300</span>
</div>
<span class="text-outline font-body-sm text-body-sm text-right">Sudah termasuk PPN 11% jika berlaku</span>
</div>
<!-- Primary Checkout CTA Button -->
<a href="/halaman/checkout" class="w-full py-3.5 px-space-md rounded-xl font-label-lg text-label-lg flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all group active:scale-[0.99] cursor-pointer" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="font-bold tracking-wide">Lanjut ke Pembayaran / Checkout (4 Item)</span><span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform" style="color: #7A3E00;">arrow_forward</span></a>
<!-- Trust Badges & Guarantee -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex items-start gap-space-xs" style="border: 1px solid rgb(230, 126, 0); background-color: rgb(255, 248, 225) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5" style="color: rgb(230, 126, 0) !important;">verified_user</span>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-tight"><strong>Jaminan Zelva Shop:</strong> Kualitas 100% terjamin atau uang kembali dalam 1 jam setelah pesanan diterima.</p>
</div>
<!-- Accepted Payment Methods -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider text-center">Metode Pembayaran Instan</span>
<div class="flex items-center justify-center gap-2 text-outline-variant">
<span class="font-bold text-[12px] bg-surface-container-low px-2 py-1 rounded text-on-surface-variant">BCA</span>
<span class="font-bold text-[12px] bg-surface-container-low px-2 py-1 rounded text-on-surface-variant">MANDIRI</span>
<span class="font-bold text-[12px] bg-surface-container-low px-2 py-1 rounded text-on-surface-variant">BRI</span>
<span class="font-bold text-[12px] bg-surface-container-low px-2 py-1 rounded text-on-surface-variant">QRIS</span>
<span class="font-bold text-[12px] bg-surface-container-low px-2 py-1 rounded text-on-surface-variant">GOPAY</span>
</div>
</div>
</div>
</div>
</div>
<!-- Secondary Showcase Section: "Preview Tampilan Keranjang Kosong" -->
<div class="mt-space-xl pt-space-lg border-t border-surface-container">
<div class="flex items-center justify-between mb-space-md">
<div>
<span class="text-outline font-label-sm text-label-sm uppercase tracking-wider block">State Pattern Display</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Tampilan Ketika Keranjang Masih Kosong</h2>
</div>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">
          Preview Komponen UI Kosong
        </span>
</div>
<!-- Empty State Card Container -->
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm flex flex-col items-center justify-center text-center">
<!-- Illustration Vector representation -->
<div class="w-28 h-28 rounded-full bg-surface-container-low flex items-center justify-center mb-space-md relative" style="border: 2px solid rgb(230, 126, 0); background-color: rgb(255, 248, 225) !important;">
<span class="material-symbols-outlined text-primary text-[56px]" style="color: rgb(230, 126, 0) !important;">remove_shopping_cart</span>
<div class="absolute -bottom-1 -right-1 w-9 h-9 bg-primary-fixed rounded-full flex items-center justify-center shadow-sm" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-primary text-[20px]" style="color: rgb(122, 62, 0) !important;">spa</span>
</div>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-space-xs font-bold">
          Wah, Keranjang Belanjamu Masih Kosong!
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-lg mb-space-lg">
          Yuk penuhi kebutuhan barang harianmu langsung dari pemasok mitra serta pemasok terbaik Nusantara dengan garansi kualitas promo.
        </p>
<a class="font-label-lg text-label-lg px-space-xl py-3 rounded-xl transition-all shadow-md flex items-center gap-2 mb-space-xl font-bold cursor-pointer" href="/halaman/katalog" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;"><span class="material-symbols-outlined text-[20px]" style="color: #7A3E00;">storefront</span><span>Mulai Belanja</span></a>
<!-- Quick Recommendations in Empty State -->
<div class="w-full text-left pt-space-lg border-t border-surface-container">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary">recommend</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">Rekomendasi Cepat Untukmu</h4>
</div>
<a class="text-primary font-label-md text-label-md hover:underline flex items-center" href="/halaman/katalog">
              Lihat Semua Rekomendasi <span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
<!-- Quick Card 1 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col group p-space-sm bg-surface-container-low/40">
<div class="w-full aspect-square rounded-lg overflow-hidden relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-primary-container text-on-primary font-label-sm text-[10px] px-2 py-0.5 rounded-full font-bold" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">Paling Laris</span>
</div>
<div class="pt-space-sm flex flex-col flex-1 justify-between">
<div>
<h5 class="font-label-lg text-label-lg text-on-surface line-clamp-1 group-hover:text-primary transition-colors">Power Bank 10000mAh original</h5>
<span class="text-outline font-body-sm text-[12px]">Gudang Zelva • Jakarta Selatan</span>
</div>
<div class="mt-space-sm flex items-center justify-between">
<div>
<span class="font-headline-sm text-headline-sm text-primary font-bold block">Rp28.500</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp32.000</span>
</div>
<button class="bg-primary hover:bg-surface-tint text-on-primary w-9 h-9 rounded-lg flex items-center justify-center transition-transform active:scale-95 shadow-sm" title="Tambah ke keranjang">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
<!-- Quick Card 2 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col group p-space-sm bg-surface-container-low/40">
<div class="w-full aspect-square rounded-lg overflow-hidden relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute top-2 left-2 bg-surface-tint text-on-primary font-label-sm text-[10px] px-2 py-0.5 rounded-full font-bold" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">Gudang Jakarta</span>
</div>
<div class="pt-space-sm flex flex-col flex-1 justify-between">
<div>
<h5 class="font-label-lg text-label-lg text-on-surface line-clamp-1 group-hover:text-primary transition-colors">Sepatu Lari Stealth Nitro</h5>
<span class="text-outline font-body-sm text-[12px]">Pemasok original • Garansi Resmi</span>
</div>
<div class="mt-space-sm flex items-center justify-between">
<div>
<span class="font-headline-sm text-headline-sm text-primary font-bold block">Rp16.900</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp22.000</span>
</div>
<button class="bg-primary hover:bg-surface-tint text-on-primary w-9 h-9 rounded-lg flex items-center justify-center transition-transform active:scale-95 shadow-sm" title="Tambah ke keranjang">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
<!-- Quick Card 3 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col group p-space-sm bg-surface-container-low/40">
<div class="w-full aspect-square rounded-lg overflow-hidden relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</div>
<div class="pt-space-sm flex flex-col flex-1 justify-between">
<div>
<h5 class="font-label-lg text-label-lg text-on-surface line-clamp-1 group-hover:text-primary transition-colors">Keyboard Mechanical RGB</h5>
<span class="text-outline font-body-sm text-[12px]">Switch Nyaman • RGB Terang</span>
</div>
<div class="mt-space-sm flex items-center justify-between">
<div>
<span class="font-headline-sm text-headline-sm text-primary font-bold block">Rp22.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp29.000</span>
</div>
<button class="bg-primary hover:bg-surface-tint text-on-primary w-9 h-9 rounded-lg flex items-center justify-center transition-transform active:scale-95 shadow-sm" title="Tambah ke keranjang">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
<!-- Quick Card 4 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col group p-space-sm bg-surface-container-low/40">
<div class="w-full aspect-square rounded-lg overflow-hidden relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/hardcase.png">
<span class="absolute top-2 left-2 bg-tertiary-container text-on-tertiary-container font-label-sm text-[10px] px-2 py-0.5 rounded-full font-bold">Diskon 15%</span>
</div>
<div class="pt-space-sm flex flex-col flex-1 justify-between">
<div>
<h5 class="font-label-lg text-label-lg text-on-surface line-clamp-1 group-hover:text-primary transition-colors">Dompet Kulit Pria</h5>
<span class="text-outline font-body-sm text-[12px]">Kulit Asli • 1 pcs</span>
</div>
<div class="mt-space-sm flex items-center justify-between">
<div>
<span class="font-headline-sm text-headline-sm text-primary font-bold block">Rp24.900</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp29.500</span>
</div>
<button class="bg-primary hover:bg-surface-tint text-on-primary w-9 h-9 rounded-lg flex items-center justify-center transition-transform active:scale-95 shadow-sm" title="Tambah ke keranjang">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
  // Simple interactive micro-behaviors for cart
  document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAllCheckbox');
    if (selectAll) {
      selectAll.addEventListener('change', (e) => {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
      });
    }
  });
</script></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">Zelva Shop</span><span>Zelva Shop</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>









<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>