<?php
// Zelva Shop — Detail Produk (/halaman/detail-produk)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style>.btn-cta-press { position: relative; overflow: hidden; transition: transform 0.1s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s ease, background-color 0.2s ease !important; } .btn-cta-press:hover { transform: translateY(-2px); box-shadow: 0 8px 16px -4px rgba(14, 124, 102, 0.25); } .btn-cta-press:active { transform: scale(0.95) !important; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important; }</style><style id="color-theme-overrides">  :root {
    --primary-color: #7A3E00 !important;
  }
  body, main, .bg-surface, .bg-background {
    background-color: #FFFDF9 !important;
  }
  .bg-surface-container-low,
  .bg-surface-container,
  .bg-surface-container-high {
    background-color: #FFF8E1 !important;
  }
  .bg-surface-container-lowest {
    background-color: #FFFFFF !important;
  }
  .btn-cta-press,
  .bg-primary-container,
  .hover\:bg-primary-container:hover,
  a.btn-cta-press {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  .text-primary,
  .group-hover\:text-primary:hover,
  .hover\:text-primary:hover {
    color: #7A3E00 !important;
  }
  .text-tertiary-container,
  .text-tertiary,
  #display-price,
  #subtotal-display {
    color: #E67E00 !important;
  }
  .tab-link.border-primary,
  .border-primary {
    border-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  .ring-primary,
  .weight-btn.ring-2,
  .color-btn.ring-2 {
    --tw-ring-color: #FFB81C !important;
    border-color: #FFB81C !important;
  }
  .color-btn span.rounded-full {
    background-color: #FFB81C !important;
  }
  .bg-primary {
    background-color: #FFB81C !important;
    color: #7A3E00 !important;
  }
  .bg-error.animate-ping {
    background-color: #E67E00 !important;
  }
  [style*="#00614f"],
  [style*="#006b57"],
  [style*="#0e7c66"],
  [style*="#10b981"],
  [style*="#059669"],
  [style*="rgb(0, 97, 79)"],
  [style*="rgb(0, 107, 87)"] {
    color: #7A3E00 !important;
    background-color: #FFF8E1 !important;
  }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased" style="--primary-color: #7A3E00; background-color: rgb(255, 253, 249); color: rgb(47, 20, 0);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary" style="color: rgb(122, 62, 0); font-weight: 800;">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full" style="background-color: rgb(255, 248, 225);"><span class="material-symbols-outlined text-primary text-body-md" style="color: rgb(122, 62, 0);">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" href="/halaman/keranjang" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Micro Breadcrumb & Status Banner -->
<section class="max-w-7xl mx-auto w-full px-margin py-space-sm">
<div class="flex flex-wrap items-center justify-between gap-y-space-xs text-body-sm font-body-sm">
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-space-xs text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/katalog">Fashion Pria &amp; Wanita</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/katalog">Elektronik</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="text-on-surface font-label-md font-semibold truncate max-w-xs md:max-w-md">Headphone Wireless ANC</span>
</nav>
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 bg-surface-container px-space-sm py-1 rounded-full text-primary font-label-sm text-label-sm" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[15px]" style="color: rgb(230, 126, 0); font-variation-settings: &quot;FILL&quot; 1;">eco</span>
          Stok Tersedia Hari Ini
        </span>
<span class="inline-flex items-center gap-1 bg-surface-container-low text-secondary px-space-sm py-1 rounded-full font-label-sm text-label-sm" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 600;">
<span class="material-symbols-outlined text-[15px]" style="color: rgb(230, 126, 0);">verified</span>
          Garansi Original 100%
        </span>
</div>
</div>
</section>
<!-- Main PDP 2-Column Experience -->
<section class="max-w-7xl mx-auto w-full px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- LEFT COLUMN: Gallery Showcase (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="flex flex-col-reverse sm:flex-row gap-space-md">
<!-- Thumbnail Strip -->
<div class="flex sm:flex-col gap-space-sm overflow-x-auto sm:overflow-visible shrink-0 pb-2 sm:pb-0" id="thumb-strip">
<button class="thumb-btn relative w-16 h-16 rounded-xl overflow-hidden shadow-sm bg-surface-container ring-2 ring-primary transition-all duration-200" onclick="switchPhoto(this, 0)" style="box-shadow: rgb(230, 126, 0) 0px 0px 0px 2px; --tw-ring-color: #E67E00;">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</button>
<button class="thumb-btn relative w-16 h-16 rounded-xl overflow-hidden shadow-sm bg-surface-container ring-1 ring-surface-container-high hover:ring-primary/60 transition-all duration-200" onclick="switchPhoto(this, 1)">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/hardcase.png">
</button>
<button class="thumb-btn relative w-16 h-16 rounded-xl overflow-hidden shadow-sm bg-surface-container ring-1 ring-surface-container-high hover:ring-primary/60 transition-all duration-200" onclick="switchPhoto(this, 2)">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</button>
<button class="thumb-btn relative w-16 h-16 rounded-xl overflow-hidden shadow-sm bg-surface-container ring-1 ring-surface-container-high hover:ring-primary/60 transition-all duration-200" onclick="switchPhoto(this, 3)">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</button>
<button class="thumb-btn relative w-16 h-16 rounded-xl overflow-hidden shadow-sm bg-surface-container ring-1 ring-surface-container-high hover:ring-primary/60 transition-all duration-200" onclick="switchPhoto(this, 4)">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
</button>
</div>
<!-- Main Image Canvas -->
<div class="relative flex-1 rounded-2xl overflow-hidden bg-surface-container-lowest shadow-md aspect-square group">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" id="main-product-img" src="/assets/products/headphone-hitam.png">
<!-- Floating Badges Top -->
<div class="absolute top-3 left-3 flex flex-col gap-1.5 items-start"><span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 font-bold" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-[14px]">local_fire_department</span>Terlaris Elektronik</span><span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 font-bold" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>100% Garansi Original</span></div>
<!-- Floating Action Icons Top Right -->
<div class="absolute top-3 right-3 flex flex-col gap-2">
<button aria-label="Simpan Favorit" class="w-9 h-9 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-on-surface-variant hover:text-error flex items-center justify-center shadow-md transition-colors" onclick="this.classList.toggle('text-error')">
<span class="material-symbols-outlined text-[20px]">favorite</span>
</button>
<button aria-label="Bagikan Produk" class="w-9 h-9 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-on-surface-variant hover:text-primary flex items-center justify-center shadow-md transition-colors">
<span class="material-symbols-outlined text-[20px]">share</span>
</button>
</div>
<!-- Zoom Indicator Bottom Right -->
<div class="absolute bottom-3 right-3 bg-surface-container-lowest/80 backdrop-blur-md px-2.5 py-1 rounded-full flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant pointer-events-none">
<span class="material-symbols-outlined text-[15px]">zoom_in</span>
              Arahkan kursor untuk memperbesar
            </div>
</div>
</div>
<!-- Trust Mini Strips -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-primary text-[22px]" style="color: rgb(230, 126, 0);">photo_camera</span>
<div>
<p class="font-label-sm text-label-sm text-on-surface">Foto Asli Promo</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dari gudang Zelva Shop</p>
</div>
</div>
<div class="flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-primary text-[22px]" style="color: rgb(230, 126, 0);">published_with_changes</span>
<div>
<p class="font-label-sm text-label-sm text-on-surface">Bisa Klaim Retur</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Jika produk cacat atau rusak</p>
</div>
</div>
</div>
</div>
<!-- RIGHT COLUMN: Purchase Details & Operations (7 Cols) -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<!-- Header Information -->
<div class="flex flex-col gap-2">
<!-- Origin Badge -->
<div class="flex items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-primary font-label-md text-label-md" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 600;">
<span class="material-symbols-outlined text-[16px]" style="color: rgb(230, 126, 0); font-variation-settings: &quot;FILL&quot; 1;">verified</span>
              Zelva Official Store
            </span>
<span class="text-on-surface-variant text-body-sm">• Langsung Dari Pemasok</span>
</div>
<!-- Product Title -->
<h1 class="font-headline-md text-headline-md text-on-surface tracking-tight leading-snug">Headphone Wireless ANC — Zelva Shop</h1>
<!-- Ratings & Metrics Row -->
<div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-1 pb-2 border-b border-surface-container">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary-container text-[20px]" style="color: rgb(230, 126, 0); font-variation-settings: &quot;FILL&quot; 1;">star</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">4.9</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(1.240+ ulasan)</span>
</div>
<span class="text-outline-variant">•</span>
<div class="font-body-sm text-body-sm text-on-surface-variant">
              Terjual <span class="font-label-md text-label-md text-on-surface">3.800+ pcs</span>
</div>
<span class="text-outline-variant">•</span>
<a class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1" href="#tab-ulasan" style="color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-[16px]">forum</span>
              Diskusi (48)
            </a>
</div>
</div>
<!-- Pricing Card -->
<div class="p-space-md rounded-2xl bg-surface-container-low shadow-sm flex flex-col gap-2" style="background-color: rgb(255, 248, 225);">
<div class="flex items-baseline gap-space-sm flex-wrap">
<span class="bg-error text-on-error font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold uppercase tracking-wider" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
              Hemat 35%
            </span>
<span class="font-headline-xl text-headline-xl text-primary font-extrabold tracking-tight" id="display-price" style="font-family: &quot;Baloo 2&quot;, &quot;Plus Jakarta Sans&quot;, sans-serif; color: rgb(230, 126, 0) !important;">
              Rp29.900
            </span>
<span class="font-body-md text-body-md text-outline line-through" id="display-original-price">
              Rp46.000
            </span>
</div>
<div class="flex items-center gap-1.5 text-tertiary font-label-sm text-label-sm"><span class="material-symbols-outlined text-[17px]" style="color: rgb(230, 126, 0);">savings</span><span style="color: rgb(122, 62, 0);">Hemat Rp16.100 • Ekstra Cashback 5% Koin Zelva Shop</span></div>
</div>
<!-- Variants Section -->
<div class="flex flex-col gap-space-md">
<!-- Variant 1: Size/Weight -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface">Pilih Berat Kemasan:</span>
<span class="font-body-sm text-body-sm text-primary font-semibold" id="selected-weight-label" style="color: rgb(122, 62, 0); font-weight: 700;">Hitam</span>
</div>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
<button class="weight-btn p-2.5 rounded-xl bg-surface-container-lowest text-left shadow-sm hover:shadow transition-all ring-1 ring-surface-container-high" onclick="selectWeight(this, 'hitam', 16500, 25000, 'Hitam Matte')">
<span class="font-label-md text-label-md text-on-surface block">Hitam</span> <span class="font-body-sm text-body-sm text-on-surface-variant block">Matte</span>
<span class="font-label-sm text-label-sm text-primary block mt-1">Rp16.500</span>
</button>
<button class="weight-btn p-2.5 rounded-xl bg-surface-container text-left shadow-sm transition-all ring-2 ring-primary" onclick="selectWeight(this, 'putih', 29900, 46000, 'Putih Biru Navy')" style="background-color: rgb(255, 248, 225); border: 2px solid rgb(230, 126, 0);">
<span class="font-label-md text-label-md text-primary font-bold block" style="color: rgb(122, 62, 0); font-weight: 700;">Putih</span> <span class="font-body-sm text-body-sm text-on-surface-variant block">Biru Navy</span>
<span class="font-label-sm text-label-sm text-primary font-bold block mt-1" style="color: rgb(230, 126, 0); font-weight: 700;">Rp29.900</span>
</button>
<button class="weight-btn p-2.5 rounded-xl bg-surface-container-lowest text-left shadow-sm hover:shadow transition-all ring-1 ring-surface-container-high" onclick="selectWeight(this, '2pcs', 57000, 89000, '2 pcs (Hemat)')">
<span class="font-label-md text-label-md text-on-surface block">2 pcs</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Abu-abu</span>
<span class="font-label-sm text-label-sm text-primary block mt-1">Rp57.000</span>
</button>
<button class="weight-btn p-2.5 rounded-xl bg-surface-container-lowest text-left shadow-sm hover:shadow transition-all ring-1 ring-surface-container-high" onclick="selectWeight(this, '5pcs', 139000, 210000, '5 pcs (Grosir)')">
<span class="font-label-md text-label-md text-on-surface block">5 pcs</span>
<span class="font-body-sm text-body-sm text-tertiary font-bold block">Grosir</span>
<span class="font-label-sm text-label-sm text-primary block mt-1">Rp139.000</span>
</button>
</div>
</div>
<!-- Variant 2: Warna -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface">Warna:</span>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="selected-color-note">Hitam — tersedia</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
<button class="color-btn p-2.5 rounded-xl bg-surface-container ring-2 ring-primary text-left flex items-start gap-2 transition-all" onclick="selectColor(this, 'Hitam — tersedia')" style="background-color: rgb(255, 248, 225); border: 2px solid rgb(230, 126, 0);">
<span class="w-3 h-3 rounded-full bg-primary mt-1 shrink-0" style="background-color: rgb(255, 184, 28);"></span>
<div>
<span class="font-label-md text-label-md text-primary font-bold block" style="color: rgb(122, 62, 0); font-weight: 700;">Hitam</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Hitam Doff</span>
</div>
</button>
<button class="color-btn p-2.5 rounded-xl bg-surface-container-lowest ring-1 ring-surface-container-high hover:ring-primary/50 text-left flex items-start gap-2 transition-all" onclick="selectColor(this, 'Coklat — tersedia')">
<span class="w-3 h-3 rounded-full bg-tertiary-container mt-1 shrink-0" style="background-color: rgb(230, 126, 0);"></span>
<div>
<span class="font-label-md text-label-md text-on-surface block">Coklat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Coklat Matte</span>
</div>
</button>
<button class="color-btn p-2.5 rounded-xl bg-surface-container-lowest ring-1 ring-surface-container-high hover:ring-primary/50 text-left flex items-start gap-2 transition-all" onclick="selectColor(this, 'Putih — tersedia')">
<span class="w-3 h-3 rounded-full bg-secondary mt-1 shrink-0" style="background-color: rgb(167, 93, 0);"></span>
<div>
<span class="font-label-md text-label-md text-on-surface block">Putih</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Putih Glossy</span>
</div>
</button>
</div>
</div>
</div>
<!-- Stock Meter -->
<div class="p-3 rounded-xl bg-surface-container-low flex flex-col gap-1.5" style="background-color: rgb(255, 248, 225);">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="flex items-center gap-1.5 text-on-surface">
<span class="w-2 h-2 rounded-full bg-error animate-ping" style="background-color: rgb(230, 126, 0);"></span>
              Stok Tersedia di Hub Jakarta Selatan:
            </span>
<span class="font-label-md text-label-md text-error font-bold">Sisa 18 pcs (Cepat Habis!)</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="width: 82%; background-color: rgb(255, 184, 28);"></div>
</div>
</div>
<!-- Quantity & Action Bar -->
<div class="p-space-md rounded-2xl bg-surface-container-lowest shadow-md flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
<!-- Stepper & Subtotal -->
<div class="flex items-center justify-between sm:justify-start gap-4">
<div class="flex items-center bg-surface-container rounded-full p-1 shadow-inner" style="background-color: rgb(255, 248, 225); border: 1.5px solid rgb(122, 62, 0);">
<button aria-label="Kurang kuantitas" class="w-8 h-8 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface flex items-center justify-center font-bold text-headline-sm transition-colors" onclick="adjustQty(-1)" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);">
                -
              </button>
<input class="w-10 text-center bg-transparent font-label-lg text-label-lg font-bold text-on-surface focus:outline-none" id="qty-input" readonly="" type="text" value="1" style="color: rgb(122, 62, 0);">
<button aria-label="Tambah kuantitas" class="w-8 h-8 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface flex items-center justify-center font-bold text-headline-sm transition-colors" onclick="adjustQty(1)" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);">
                +
              </button>
</div>
<div class="flex flex-col">
<span class="font-body-sm text-body-sm text-on-surface-variant">Subtotal Estimasi:</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold" id="subtotal-display" style="font-family: &quot;Baloo 2&quot;, &quot;Plus Jakarta Sans&quot;, sans-serif; color: rgb(230, 126, 0) !important;">Rp29.900</span>
</div>
</div>
<!-- Buttons -->
<div class="flex items-center gap-2 flex-1 sm:justify-end">
<a href="/halaman/keranjang" class="flex-1 sm:flex-initial px-5 h-11 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg hover:bg-secondary-container transition-colors flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border-width: medium; border-style: none; border-color: currentcolor; border-image: none;"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>+ Keranjang</span></a>
<a href="/halaman/checkout" class="flex-1 sm:flex-initial px-6 h-11 rounded-xl bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:shadow transition-all flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 143, 0); color: rgb(122, 62, 0); font-weight: 800; border-width: medium; border-style: none; border-color: currentcolor; border-image: none;"><span class="material-symbols-outlined text-[20px]">bolt</span><span>Beli Sekarang</span></a>
</div>
</div>
<!-- Shipping & Logistics Card -->
<div class="p-space-md rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between pb-2 border-b border-surface-container">
<div class="flex items-center gap-2 text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-primary text-[20px]" style="color: rgb(122, 62, 0);">local_shipping</span>
<span>Pengiriman Cepat &amp; Aman</span>
</div>
<span class="text-body-sm font-body-sm text-on-surface-variant">Hub Kebayoran Baru, Jaksel</span>
</div>
<div class="flex flex-col gap-2.5 pt-1">
<div class="flex items-start justify-between gap-3 p-2 rounded-xl bg-surface-container-low">
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[22px] mt-0.5" style="color: rgb(230, 126, 0);">rocket_launch</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-semibold">Kurir Instan (GrabExpress / GoSend)</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tiba dalam 2 Jam • Gratis min. belanja Rp50rb</p>
</div>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold shrink-0" style="color: rgb(122, 62, 0); font-weight: 700;">Rp15.000</span>
</div>
<div class="flex items-start justify-between gap-3 p-2 rounded-xl bg-surface-container-low">
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[22px] mt-0.5" style="color: rgb(230, 126, 0);">ac_unit</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-semibold">Sameday Zelva Shop</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kemasan aman, barang tiba dengan selamat</p>
</div>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold shrink-0" style="color: rgb(122, 62, 0); font-weight: 700;">Rp10.000</span>
</div>
<div class="flex items-center gap-2 px-2 py-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]" style="color: rgb(122, 62, 0);">shield</span>
<span>Dipacking jaring busa tebal anti gores &amp; kardus corrugated box tebal.</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive Information Tabs Section -->
<section class="w-full bg-surface-container-low py-space-xl" style="background-color: rgb(255, 248, 225);">
<div class="max-w-7xl mx-auto px-margin">
<!-- Tab Headers -->
<div class="flex items-center gap-space-md border-b border-surface-container overflow-x-auto whitespace-nowrap mb-space-lg">
<button class="tab-link pb-space-sm font-label-lg text-label-lg text-primary border-b-2 border-primary transition-all" onclick="switchTab('deskripsi', this)" style="color: rgb(122, 62, 0); border-bottom: 2px solid rgb(230, 126, 0); font-weight: 700;">
          Deskripsi Produk
        </button>
<button class="tab-link pb-space-sm font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-all" onclick="switchTab('spesifikasi', this)">
          Spesifikasi &amp; Perawatan
        </button>
<button class="tab-link pb-space-sm font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-all" id="tab-ulasan" onclick="switchTab('ulasan', this)">
          Ulasan Pembeli (1.240)
        </button>
</div>
<!-- Tab Content 1: Deskripsi -->
<div class="tab-panel flex flex-col lg:flex-row gap-space-xl" id="content-deskripsi">
<div class="flex-1 flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Keistimewaan Headphone Wireless ANC Zelva Shop</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
            Headphone Wireless ANC Zelva Shop memakai driver 40mm dengan suara bass yang dalam dan jernih, Active Noise Cancellation hingga 35dB, dan baterai tahan hingga 40 jam pemakaian. Desain lipat yang ringan dan bantalan telinga empuk membuatnya nyaman dipakai seharian.
          </p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md my-2">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="material-symbols-outlined text-primary text-[28px]" style="color: rgb(230, 126, 0);">energy_savings_leaf</span>
<h3 class="font-label-lg text-label-lg text-on-surface">Original &amp; Berkualitas</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Original 100% dengan garansi resmi 12 bulan. Setiap unit melewati quality control ketat sebelum dikirim dari gudang Zelva Shop.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="material-symbols-outlined text-primary text-[28px]" style="color: rgb(230, 126, 0);">headphones</span>
<h3 class="font-label-lg text-label-lg text-on-surface">Suara Jernih, Harga Bersahabat</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rasio harga dan kualitas terbaik di kelasnya: suara jernih, bass mantap, dan mikrofon jernih untuk telepon dan meeting online.</p>
</div>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface pt-2">Panduan Penggunaan &amp; Perawatan</h3>
<ul class="flex flex-col gap-2 font-body-md text-body-md text-on-surface-variant"><li class="flex items-start gap-2"><span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" style="color: #E67E00;">check_circle</span><span><strong>Jika baterai habis:</strong> Isi daya dengan kabel USB-C selama 1-2 jam hingga lampu indikator menunjukkan penuh.</span></li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" style="color: #E67E00;">check_circle</span><span><strong>Jika suara terdengar pelan:</strong> Bersihkan earpad dengan kain kering dan pastikan volume perangkat sudah maksimal.</span></li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" style="color: #E67E00;">check_circle</span><span><strong>Penggunaan Sehari-hari:</strong> Sangat cocok untuk mendengarkan musik, menonton film, bekerja, hingga meeting online karena suaranya jernih dan nyaman dipakai lama.</span></li></ul>
</div>
<div class="lg:w-80 flex flex-col gap-space-md shrink-0">
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-3">
<h3 class="font-label-lg text-label-lg text-on-surface">Spesifikasi Teknis</h3>
<div class="flex flex-col gap-2 text-body-sm font-body-sm">
<div class="flex justify-between py-1 border-b border-surface-container">
<span class="text-on-surface-variant">Baterai</span> <span class="font-semibold text-on-surface">40 jam</span>
</div>
<div class="flex justify-between py-1 border-b border-surface-container">
<span class="text-on-surface-variant">Bluetooth</span> <span class="font-semibold text-primary" style="color: rgb(122, 62, 0); font-weight: 700;">5.3</span>
</div>
<div class="flex justify-between py-1 border-b border-surface-container">
<span class="text-on-surface-variant">Berat</span> <span class="font-semibold text-on-surface">250 g</span>
</div>
<div class="flex justify-between py-1 border-b border-surface-container">
<span class="text-on-surface-variant">Driver</span> <span class="font-semibold text-on-surface">40 mm</span>
</div>
<div class="flex justify-between py-1">
<span class="text-on-surface-variant">Garansi</span> <span class="font-semibold text-on-surface">1 Tahun</span>
</div>
</div>
</div>
<div class="bg-surface-container p-space-md rounded-2xl flex flex-col gap-2" style="background-color: rgb(255, 248, 225);">
<span class="material-symbols-outlined text-primary text-[32px]" style="color: rgb(230, 126, 0);">handshake</span>
<h3 class="font-label-lg text-label-lg text-primary" style="color: rgb(122, 62, 0);">Kemitraan Pemasok Lokal</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Setiap pembelian produk ini mendukung kemitraan langsung dengan lebih dari 120 pemasok lokal di seluruh Indonesia.
            </p>
</div>
</div>
</div>
<!-- Tab Content 2: Spesifikasi -->
<div class="tab-panel hidden bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm" id="content-spesifikasi">
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-md">Spesifikasi Produk &amp; Perawatan</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div class="flex flex-col gap-3">
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Model</span>
<span class="font-semibold text-on-surface">Headphone Wireless ANC (Hitam)</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Asal Produk</span>
<span class="font-semibold text-on-surface">Jakarta, Indonesia</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Kualitas</span>
<span class="font-semibold text-primary">Original (Kualitas Terjamin)</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Sertifikasi Keamanan Produk</span>
<span class="font-semibold text-on-surface">Garansi Resmi No. ID-089-2024</span>
</div>
</div>
<div class="flex flex-col gap-3">
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Daya Tahan Baterai</span>
<span class="font-semibold text-on-surface">40 Jam</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Garansi</span>
<span class="font-semibold text-on-surface">12 Bulan (Garansi Resmi)</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Metode Pengepakan</span>
<span class="font-semibold text-on-surface">Bubble Wrap &amp; Kotak Pelindung</span>
</div>
<div class="flex justify-between py-2 border-b border-surface-container text-body-md font-body-md">
<span class="text-on-surface-variant">Jaminan Penggantian</span>
<span class="font-semibold text-error">Garansi 24 Jam sejak paket diterima</span>
</div>
</div>
</div>
</div>
<!-- Tab Content 3: Ulasan Pelanggan -->
<div class="tab-panel hidden flex flex-col gap-space-lg" id="content-ulasan">
<!-- Review Summary Matrix -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-space-lg bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm items-center">
<div class="md:col-span-4 flex flex-col items-center justify-center p-space-md text-center border-b md:border-b-0 md:border-r border-surface-container">
<span class="font-headline-xl text-[54px] font-extrabold text-on-surface leading-none">4.9</span>
<div class="flex items-center gap-1 text-tertiary-container my-2">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">Berdasarkan 1.240 ulasan pembeli terverifikasi</p>
</div>
<div class="md:col-span-5 flex flex-col gap-2">
<div class="flex items-center gap-3 text-body-sm font-body-sm">
<span class="w-12 text-on-surface-variant font-semibold">5 Bintang</span>
<div class="flex-1 bg-surface-container h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 92%; background-color: rgb(255, 184, 28);"></div>
</div>
<span class="w-8 text-right font-semibold text-on-surface">92%</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm">
<span class="w-12 text-on-surface-variant font-semibold">4 Bintang</span>
<div class="flex-1 bg-surface-container h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 6%; background-color: rgb(255, 184, 28);"></div>
</div>
<span class="w-8 text-right font-semibold text-on-surface">6%</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm">
<span class="w-12 text-on-surface-variant font-semibold">3 Bintang</span>
<div class="flex-1 bg-surface-container h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 1.5%;"></div>
</div>
<span class="w-8 text-right font-semibold text-on-surface">1.5%</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm">
<span class="w-12 text-on-surface-variant font-semibold">2 Bintang</span>
<div class="flex-1 bg-surface-container h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 0.3%;"></div>
</div>
<span class="w-8 text-right font-semibold text-on-surface">0.3%</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm">
<span class="w-12 text-on-surface-variant font-semibold">1 Bintang</span>
<div class="flex-1 bg-surface-container h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 0.2%;"></div>
</div>
<span class="w-8 text-right font-semibold text-on-surface">0.2%</span>
</div>
</div>
<div class="md:col-span-3 flex flex-col gap-2.5 justify-center">
<div class="p-2.5 rounded-xl bg-surface-container flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface">Tingkat Kepuasan Produk</span>
<span class="font-label-md text-label-md text-primary font-bold" style="color: rgb(122, 62, 0); font-weight: 700;">98% Puas</span>
</div>
<div class="p-2.5 rounded-xl bg-surface-container flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface">Kondisi Tiba Baik</span>
<span class="font-label-md text-label-md text-primary font-bold" style="color: rgb(122, 62, 0); font-weight: 700;">99.4% Original</span>
</div>
<div class="p-2.5 rounded-xl bg-surface-container flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface">Kecepatan Kurir</span>
<span class="font-label-md text-label-md text-primary font-bold" style="color: rgb(122, 62, 0); font-weight: 700;">1.5 Jam</span>
</div>
</div>
</div>
<!-- Customer Unboxing Photo Strip -->
<div class="flex flex-col gap-space-sm">
<h3 class="font-label-lg text-label-lg text-on-surface">Foto Dari Pembeli (284)</h3>
<div class="flex gap-space-sm overflow-x-auto pb-2">
<div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-sm bg-surface-container">
<img class="w-full h-full object-cover hover:scale-110 transition-transform" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/terraflow-trail.png">
</div>
<div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-sm bg-surface-container">
<img class="w-full h-full object-cover hover:scale-110 transition-transform" data-alt="Headphone Wireless ANC — Bantalan Telinga" src="/assets/products/earcup.png">
</div>
<div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-sm bg-surface-container">
<img class="w-full h-full object-cover hover:scale-110 transition-transform" data-alt="Sepatu Lari Aura Solar Marathon" src="/assets/products/aura-solar.png">
</div>
<div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 shadow-sm bg-surface-container">
<img class="w-full h-full object-cover hover:scale-110 transition-transform" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/terraflow-trail.png">
</div>
</div>
</div>
<!-- Verified Reviews List -->
<div class="flex flex-col gap-space-md">
<!-- Review Card 1 -->
<div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-3">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center font-bold text-primary font-headline-sm">
                  DN
                </div>
<div>
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Dewi Novitasari</span>
<span class="bg-surface-container text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full flex items-center gap-0.5" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 600;">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check</span>
                      Pembeli Terverifikasi
                    </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Varian: Hitam • Hitam • 2 hari yang lalu</span>
</div>
</div>
<div class="flex text-tertiary-container">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
              "Beli headphone di sini nggak pernah kecewa. Suaranya jernih, bass mantap, dan nyaman dipakai lama. Dikirim cepat, packing rapi dan aman."
            </p>
<div class="flex items-center gap-4 text-on-surface-variant font-label-sm text-label-sm">
<button class="flex items-center gap-1 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[16px]">thumb_up</span>
                Membantu (42)
              </button>
<span>•</span>
<button class="hover:text-on-surface transition-colors">Laporkan</button>
</div>
</div>
<!-- Review Card 2 -->
<div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-3">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center font-bold text-primary font-headline-sm">
                  RH
                </div>
<div>
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Rian Hidayat</span>
<span class="bg-surface-container text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full flex items-center gap-0.5" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 600;">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check</span>
                      Pembeli Terverifikasi
                    </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Varian: 2 pcs (Hemat) • Siap Kirim Hari Ini • Kemarin</span>
</div>
</div>
<div class="flex text-tertiary-container">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
              "Varian hitamnya cakep banget, langsung dipakai kerja seharian. ANC-nya mantap, baterai awet. Bakal repeat order lagi!"
            </p>
<div class="flex items-center gap-4 text-on-surface-variant font-label-sm text-label-sm">
<button class="flex items-center gap-1 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[16px]">thumb_up</span>
                Membantu (19)
              </button>
<span>•</span>
<button class="hover:text-on-surface transition-colors">Laporkan</button>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Related Products & Zelva Picks -->
<section class="max-w-7xl mx-auto w-full px-margin py-space-xl">
<div class="flex items-center justify-between mb-space-lg">
<div>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-bold block mb-1" style="color: rgb(122, 62, 0);">Rekomendasi Pilihan</span>
<h2 class="font-headline-md text-headline-md text-on-surface">produk Pilihan Dari Pemasok Mitra</h2>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-primary-container flex items-center gap-1 font-bold" href="/halaman/katalog" style="color: rgb(230, 126, 0);">
        Lihat Semua <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- 4-Column Responsive Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
<!-- Card 1 -->
<div class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
<div class="relative aspect-square overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Hardcase Headphone dan Kabel Audio" src="/assets/products/hardcase.png">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">
            -20%
          </span>
<button aria-label="Favorit" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-surface-container-lowest/80 text-on-surface-variant hover:text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="p-3.5 flex flex-col flex-1 justify-between gap-2">
<div>
<span class="text-body-sm font-body-sm text-on-surface-variant block">Malang, Jatim</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
              Kacamata Hitam Polarized
            </h3>
<div class="flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-tertiary-container text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(890)</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-primary font-bold" style="color: rgb(230, 126, 0); font-weight: 700;">Rp32.000</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp40.000</span>
</div>
<a href="/halaman/keranjang" class="flex-1 sm:flex-initial px-5 h-11 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg hover:bg-secondary-container transition-colors flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>+ Keranjang</span></a>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
<div class="relative aspect-square overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-koral.png">
<span class="absolute top-2 left-2 bg-primary text-on-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
            Bebas Ongkir
          </span>
<button aria-label="Favorit" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-surface-container-lowest/80 text-on-surface-variant hover:text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="p-3.5 flex flex-col flex-1 justify-between gap-2">
<div>
<span class="text-body-sm font-body-sm text-on-surface-variant block">Impor Pilihan</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
              Tas Ransel Kulit Premium
            </h3>
<div class="flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-tertiary-container text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.8</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(1.420)</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-primary font-bold" style="color: rgb(230, 126, 0); font-weight: 700;">Rp38.000</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp45.000</span>
</div>
<a href="/halaman/keranjang" class="flex-1 sm:flex-initial px-5 h-11 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg hover:bg-secondary-container transition-colors flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>+ Keranjang</span></a>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
<div class="relative aspect-square overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<button aria-label="Favorit" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-surface-container-lowest/80 text-on-surface-variant hover:text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="p-3.5 flex flex-col flex-1 justify-between gap-2">
<div>
<span class="text-body-sm font-body-sm text-on-surface-variant block">Lampung Timur</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
              Dompet Kulit Pria Premium
            </h3>
<div class="flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-tertiary-container text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(2.100)</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-primary font-bold" style="color: rgb(230, 126, 0); font-weight: 700;">Rp24.500</span>
</div>
<a href="/halaman/keranjang" class="flex-1 sm:flex-initial px-5 h-11 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg hover:bg-secondary-container transition-colors flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>+ Keranjang</span></a>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
<div class="relative aspect-square overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" src="/assets/products/stealth-nitro.png">
<span class="absolute top-2 left-2 bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">
            Original 100%
          </span>
<button aria-label="Favorit" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-surface-container-lowest/80 text-on-surface-variant hover:text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="p-3.5 flex flex-col flex-1 justify-between gap-2">
<div>
<span class="text-body-sm font-body-sm text-on-surface-variant block">Jakarta, Indonesia</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
              Parfum Eau de Toilette 350ml
            </h3>
<div class="flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-tertiary-container text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">5.0</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(430)</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-primary font-bold" style="color: rgb(230, 126, 0); font-weight: 700;">Rp65.000</span>
<span class="font-body-sm text-body-sm text-outline line-through">Rp78.000</span>
</div>
<a href="/halaman/keranjang" class="flex-1 sm:flex-initial px-5 h-11 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg hover:bg-secondary-container transition-colors flex items-center justify-center gap-2 btn-cta-press" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>+ Keranjang</span></a>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive Feedback Toast -->
<div class="fixed right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 bg-inverse-surface text-inverse-on-surface px-4 py-3 rounded-xl shadow-xl flex items-center gap-3" style="bottom:76px" id="cart-toast">
<span class="material-symbols-outlined text-inverse-primary text-[24px]">check_circle</span>
<div>
<p class="font-label-md text-label-md font-semibold">Berhasil dimasukkan keranjang!</p>
<p class="font-body-sm text-body-sm text-surface-variant">Headphone Wireless ANC telah ditambahkan ke keranjang Zelva Shop.</p>
</div>
</div>
<script>
    let currentUnitPrice = 29900;
    let currentQty = 1;

    function formatRupiah(amount) {
      return 'Rp' + amount.toLocaleString('id-ID');
    }

    function switchPhoto(btn, index) {
      const allBtns = document.querySelectorAll('.thumb-btn');
      allBtns.forEach(b => {
        b.classList.remove('ring-2', 'ring-primary');
        b.classList.add('ring-1', 'ring-surface-container-high');
      });
      btn.classList.remove('ring-1', 'ring-surface-container-high');
      btn.classList.add('ring-2', 'ring-primary');

      const clickedImg = btn.querySelector('img');
      const mainImg = document.getElementById('main-product-img');
      if (clickedImg && mainImg) {
        mainImg.src = clickedImg.src;
        mainImg.setAttribute('data-alt', clickedImg.getAttribute('data-alt'));
      }
    }

    function selectWeight(btn, key, price, origPrice, labelText) {
      document.querySelectorAll('.weight-btn').forEach(b => {
        b.className = 'weight-btn p-2.5 rounded-xl bg-surface-container-lowest text-left shadow-sm hover:shadow transition-all ring-1 ring-surface-container-high';
        const spans = b.querySelectorAll('span');
        if (spans[0]) spans[0].className = 'font-label-md text-label-md text-on-surface block';
        if (spans[2]) spans[2].className = 'font-label-sm text-label-sm text-primary block mt-1';
      });

      btn.className = 'weight-btn p-2.5 rounded-xl bg-surface-container text-left shadow-sm transition-all ring-2 ring-primary';
      const spans = btn.querySelectorAll('span');
      if (spans[0]) spans[0].className = 'font-label-md text-label-md text-primary font-bold block';
      if (spans[2]) spans[2].className = 'font-label-sm text-label-sm text-primary font-bold block mt-1';

      currentUnitPrice = price;
      document.getElementById('display-price').innerText = formatRupiah(price);
      document.getElementById('display-original-price').innerText = formatRupiah(origPrice);
      document.getElementById('selected-weight-label').innerText = labelText;
      updateSubtotal();
    }

    function selectColor(btn, noteText) {
      document.querySelectorAll('.color-btn').forEach(b => {
        b.className = 'color-btn p-2.5 rounded-xl bg-surface-container-lowest ring-1 ring-surface-container-high hover:ring-primary/50 text-left flex items-start gap-2 transition-all';
        const title = b.querySelector('.font-label-md');
        if (title) title.className = 'font-label-md text-label-md text-on-surface block';
      });

      btn.className = 'color-btn p-2.5 rounded-xl bg-surface-container ring-2 ring-primary text-left flex items-start gap-2 transition-all';
      const title = btn.querySelector('.font-label-md');
      if (title) title.className = 'font-label-md text-label-md text-primary font-bold block';

      document.getElementById('selected-color-note').innerText = noteText;
    }

    function adjustQty(delta) {
      currentQty = Math.max(1, Math.min(18, currentQty + delta));
      document.getElementById('qty-input').value = currentQty;
      updateSubtotal();
    }

    function updateSubtotal() {
      const total = currentUnitPrice * currentQty;
      document.getElementById('subtotal-display').innerText = formatRupiah(total);
    }

    function switchTab(tabId, el) {
      document.querySelectorAll('.tab-link').forEach(link => {
        link.className = 'tab-link pb-space-sm font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-all';
      });
      el.className = 'tab-link pb-space-sm font-label-lg text-label-lg text-primary border-b-2 border-primary transition-all';

      document.querySelectorAll('.tab-panel').forEach(panel => {
        panel.classList.add('hidden');
      });
      const activePanel = document.getElementById('content-' + tabId);
      if (activePanel) {
        activePanel.classList.remove('hidden');
      }
    }

    function triggerCartToast() {
      const toast = document.getElementById('cart-toast');
      toast.classList.remove('translate-y-24', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
      setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-24', 'opacity-0');
      }, 3000);
    }
  </script>
</div></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl" style="background-color: rgb(255, 248, 225);"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm" style="color: rgb(122, 62, 0);"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">Zelva Shop</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">Zelva Shop</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Zelva Shop</span></div></div></footer>











<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200 shadow-lg" style="bottom: 20px; right: 20px; z-index: 9999; background-color: rgb(37, 211, 102);"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.004 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.256.59 4.46 1.71 6.402L3.1 28.8l6.556-1.72a12.76 12.76 0 0 0 6.348 1.68h.006c7.058 0 12.796-5.74 12.796-12.8 0-3.42-1.332-6.634-3.75-9.052A12.716 12.716 0 0 0 16.004 3.2zm0 23.404h-.004a10.63 10.63 0 0 1-5.418-1.484l-.388-.23-3.89 1.02 1.038-3.792-.252-.402a10.598 10.598 0 0 1-1.628-5.66c0-5.858 4.766-10.624 10.628-10.624 2.838 0 5.506 1.106 7.512 3.114a10.556 10.556 0 0 1 3.112 7.512c0 5.86-4.768 10.626-10.628 10.626zm5.828-7.958c-.32-.16-1.89-.932-2.182-1.038-.292-.106-.504-.16-.718.16-.212.32-.824 1.038-1.01 1.25-.186.214-.372.24-.692.08-.32-.16-1.35-.498-2.57-1.586-.95-.846-1.592-1.892-1.778-2.212-.186-.32-.02-.492.14-.652.144-.144.32-.372.48-.558.16-.186.212-.32.32-.532.106-.214.054-.4-.026-.56-.08-.16-.718-1.73-.984-2.37-.26-.624-.524-.54-.718-.55l-.612-.01c-.212 0-.558.08-.85.4-.292.32-1.116 1.09-1.116 2.66s1.142 3.086 1.302 3.3c.16.212 2.248 3.434 5.446 4.814.76.328 1.354.524 1.816.672.764.242 1.458.208 2.008.126.612-.092 1.89-.772 2.156-1.518.266-.746.266-1.384.186-1.518-.08-.134-.292-.214-.612-.374z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>