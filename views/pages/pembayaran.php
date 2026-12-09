<?php
// Zelva Shop — Pembayaran — Virtual Account (/halaman/pembayaran)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a href="/" class="flex items-center gap-space-sm shrink-0 hover:opacity-90 transition-opacity"><div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-headline-sm font-black shadow-sm"><span class="material-symbols-outlined text-[20px] text-tertiary">wb_sunny</span></div><span class="font-headline-sm text-headline-sm text-tertiary font-bold tracking-tight">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><button class="bg-primary-container text-tertiary font-bold hover:opacity-90 font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><button aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(230, 126, 0); color: rgb(255, 255, 255);">3</span></button><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Toast Notification Overlay for Copy Action -->
<div class="fixed right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-space-sm bg-inverse-surface text-inverse-on-surface px-space-md py-space-sm rounded-lg shadow-xl" style="bottom:76px" id="toastNotification">
<span class="material-symbols-outlined text-primary-fixed text-body-lg">check_circle</span>
<span class="font-label-md text-label-md" id="toastMessage">Teks berhasil disalin!</span>
</div>
<div class="max-w-7xl mx-auto px-margin w-full py-space-lg flex flex-col gap-space-lg">
<!-- 1. BREADCRUMBS & 3-STEP PROGRESS INDICATOR -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-space-md">
<!-- Breadcrumbs -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-outline-variant text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/keranjang">Keranjang Belanja</a>
<span class="material-symbols-outlined text-outline-variant text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/checkout">Checkout</a>
<span class="material-symbols-outlined text-outline-variant text-[16px]">chevron_right</span>
<span class="font-label-md text-label-md text-primary" style="color: rgb(230, 126, 0);">Pembayaran</span>
</nav>
<!-- Stepper Badge Tracker -->
<div class="flex items-center gap-space-xs sm:gap-space-sm bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm"><a href="/halaman/keranjang" class="flex items-center gap-space-xs hover:opacity-80 transition-opacity font-label-md text-label-md cursor-pointer" style="color: rgb(122, 62, 0);"><span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-label-sm" style="background-color: #FFB81C; color: #7A3E00;"><span class="material-symbols-outlined text-[16px]">check</span></span><span class="hidden sm:inline">Keranjang</span></a><span class="w-4 h-0.5" style="background-color: rgb(255, 184, 28);"></span><a href="/halaman/checkout" class="flex items-center gap-space-xs hover:opacity-80 transition-opacity font-label-md text-label-md cursor-pointer" style="color: rgb(122, 62, 0);"><span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-label-sm" style="background-color: #FFB81C; color: #7A3E00;"><span class="material-symbols-outlined text-[16px]">check</span></span><span class="hidden sm:inline">Pengiriman</span></a><span class="w-4 h-0.5" style="background-color: rgb(230, 126, 0);"></span><div class="flex items-center gap-space-xs font-label-md text-label-md"><span class="px-space-sm py-0.5 rounded-full font-label-sm text-label-sm flex items-center gap-1 shadow-sm font-bold" style="background-color: #E67E00; color: #FFFFFF;"><span class="w-2 h-2 rounded-full animate-pulse" style="background-color: #FFB81C;"></span>Langkah 3: Pembayaran</span></div></div>
</div>
<!-- 2. TOP STATUS BANNER & DEADLINE COUNTDOWN -->
<div class="relative overflow-hidden bg-gradient-to-r from-surface-container-lowest via-surface-container-low to-surface-container rounded-xl p-space-md lg:p-space-lg shadow-sm">
<div class="absolute -right-12 -top-12 w-48 h-48 bg-tertiary-fixed/30 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md relative z-10">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed/60 text-tertiary flex items-center justify-center shrink-0" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined text-[28px] animate-spin" style="animation-duration: 9s;">hourglass_top</span>
</div>
<div>
<div class="flex items-center gap-space-sm flex-wrap">
<span class="px-space-xs py-0.5 bg-tertiary text-on-tertiary font-label-sm text-label-sm rounded uppercase tracking-wider" style="background-color: rgb(230, 126, 0); color: rgb(255, 255, 255);">Menunggu Pembayaran</span>
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                No. Pesanan: 
                <span class="font-label-md text-label-md text-on-surface select-all" id="orderNumber">#TSG-20250418-8921</span>
<button class="p-1 hover:text-primary transition-colors" onclick="copyText('orderNumber', 'Nomor Pesanan berhasil disalin')" title="Salin Nomor Pesanan" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-2xl">
              Segera selesaikan pembayaran sebelum batas waktu berakhir agar pesanan produk promo hari ini tidak dibatalkan otomatis oleh sistem.
            </p>
</div>
</div>
<!-- Prominent Timer Pill -->
<div class="bg-surface-container-lowest px-space-lg py-space-sm rounded-xl shadow-sm flex flex-col items-start lg:items-end shrink-0 w-full sm:w-auto">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary" style="color: rgb(230, 126, 0);">timer</span>
            Selesaikan dalam
          </span>
<div class="font-headline-md text-headline-md text-tertiary font-bold tracking-tight font-mono my-0.5" id="countdownClock" style="color: rgb(230, 126, 0);">23:57:31</div>
<span class="font-body-sm text-body-sm text-outline">
            Berakhir: <span class="font-label-sm text-label-sm text-on-surface">Sabtu, 19 Apr 2025, 14:30 WIB</span>
</span>
</div>
</div>
</div>
<!-- MAIN TWO-COLUMN CONTENT AREA -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: Payment Methods Selector (7 Cols on LG) -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<!-- Payment Methods Card Accordions -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg">
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Pilih Metode Pembayaran</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Transaksi 100% aman dan terverifikasi otomatis dalam 1 menit.</p>
</div>
<span class="material-symbols-outlined text-primary text-[28px]" style="color: rgb(230, 126, 0);">verified_user</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Category A: VIRTUAL ACCOUNT (ACTIVE / EXPANDED) -->
<div class="rounded-xl overflow-hidden bg-surface-container-low/40">
<button class="w-full flex items-center justify-between p-space-md hover:bg-surface-container-low transition-colors text-left" onclick="toggleAccordion('vaContent', 'vaChevron')" type="button">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined">account_balance</span>
</div>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Virtual Account (Otomatis)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Verifikasi instan bebas biaya admin</span>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="px-space-xs py-0.5 rounded bg-primary-fixed font-label-sm text-label-sm text-on-primary-fixed" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Rekomendasi</span>
<span class="material-symbols-outlined text-outline transition-transform duration-200 rotate-180" id="vaChevron">expand_more</span>
</div>
</button>
<!-- VA Options Inner Grid -->
<div class="px-space-md pb-space-md flex flex-col gap-space-xs" id="vaContent">
<!-- Option 1: BCA (Selected) -->
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest shadow-sm cursor-pointer hover:bg-surface-bright transition-all">
<div class="flex items-center gap-space-sm">
<input checked="" class="w-4 h-4 text-primary focus:ring-0 accent-primary" name="payment_method" type="radio" value="bca">
<div class="w-12 h-7 bg-surface-container flex items-center justify-center rounded px-1">
<span class="font-headline-sm text-label-sm font-extrabold text-primary tracking-tighter" style="color: rgb(122, 62, 0);">BCA</span>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface block">BCA Virtual Account</span>
<span class="font-body-sm text-body-sm text-outline">Bebas biaya admin perbankan</span>
</div>
</div>
<span class="w-2 h-2 rounded-full bg-primary" style="background-color: rgb(230, 126, 0);"></span>
</label>
<!-- Option 2: Mandiri -->
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary focus:ring-0 accent-primary" name="payment_method" type="radio" value="mandiri">
<div class="w-12 h-7 bg-surface-container flex items-center justify-center rounded px-1">
<span class="font-headline-sm text-label-sm font-bold text-tertiary tracking-tighter" style="color: rgb(230, 126, 0);">MANDIRI</span>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface block">Mandiri Virtual Account</span>
<span class="font-body-sm text-body-sm text-outline">Livin' by Mandiri &amp; ATM</span>
</div>
</div>
<span class="text-outline font-body-sm text-body-sm">Pilih</span>
</label>
<!-- Option 3: BRI -->
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary focus:ring-0 accent-primary" name="payment_method" type="radio" value="bri">
<div class="w-12 h-7 bg-surface-container flex items-center justify-center rounded px-1">
<span class="font-headline-sm text-label-sm font-bold text-primary-container tracking-tighter">BRIVA</span>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface block">BRI Virtual Account (BRIVA)</span>
<span class="font-body-sm text-body-sm text-outline">BRImo &amp; ATM BRI</span>
</div>
</div>
<span class="text-outline font-body-sm text-body-sm">Pilih</span>
</label>
<!-- Option 4: BNI -->
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary focus:ring-0 accent-primary" name="payment_method" type="radio" value="bni">
<div class="w-12 h-7 bg-surface-container flex items-center justify-center rounded px-1">
<span class="font-headline-sm text-label-sm font-bold text-tertiary-container tracking-tighter">BNI</span>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface block">BNI Virtual Account</span>
<span class="font-body-sm text-body-sm text-outline">BNI Mobile &amp; Agen46</span>
</div>
</div>
<span class="text-outline font-body-sm text-body-sm">Pilih</span>
</label>
</div>
</div>
<!-- Category B: QRIS Instan -->
<div class="rounded-xl overflow-hidden bg-surface-container-low/40">
<label class="w-full flex items-center justify-between p-space-md hover:bg-surface-container-low transition-colors cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary focus:ring-0 accent-primary" name="payment_method" type="radio" value="qris">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined">qr_code_scanner</span>
</div>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">QRIS (Semua E-Wallet &amp; M-Banking)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">BCA, GoPay, OVO, ShopeePay, Dana, Livin'</span>
</div>
</div>
<div class="flex items-center gap-1">
<span class="font-label-sm text-label-sm bg-surface-container-highest px-space-xs py-0.5 rounded text-on-surface-variant">Scan Cepat</span>
</div>
</label>
</div>
<!-- Category C: E-Wallet -->
<div class="rounded-xl overflow-hidden bg-surface-container-low/40">
<button class="w-full flex items-center justify-between p-space-md hover:bg-surface-container-low transition-colors text-left" onclick="toggleAccordion('ewalletContent', 'ewalletChevron')" type="button">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined">account_balance_wallet</span>
</div>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">E-Wallet Direct Debit</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sambungkan saldo akun e-wallet Anda</span>
</div>
</div>
<span class="material-symbols-outlined text-outline transition-transform duration-200" id="ewalletChevron">expand_more</span>
</button>
<div class="hidden px-space-md pb-space-md flex flex-col gap-space-xs" id="ewalletContent">
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="gopay">
<span class="font-label-md text-label-md text-on-surface">GoPay</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Promo Cashback 5%</span>
</label>
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="ovo">
<span class="font-label-md text-label-md text-on-surface">OVO</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Tersedia</span>
</label>
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="dana">
<span class="font-label-md text-label-md text-on-surface">DANA</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Tersedia</span>
</label>
<label class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-lowest/60 hover:bg-surface-container-lowest cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="shopeepay">
<span class="font-label-md text-label-md text-on-surface">ShopeePay</span>
</div>
<span class="font-body-sm text-body-sm text-outline">Koin Shopee</span>
</label>
</div>
</div>
<!-- Category D: Transfer Bank Manual -->
<div class="rounded-xl overflow-hidden bg-surface-container-low/40">
<label class="w-full flex items-center justify-between p-space-md hover:bg-surface-container-low transition-colors cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="manual_transfer">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined">receipt_long</span>
</div>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Transfer Bank Manual</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Unggah bukti transfer (Verifikasi ~15 menit)</span>
</div>
</div>
<span class="text-outline font-body-sm text-body-sm">Pilih</span>
</label>
</div>
<!-- Category E: COD (Cash on Delivery) -->
<div class="rounded-xl overflow-hidden bg-surface-container-low/40">
<label class="w-full flex items-center justify-between p-space-md hover:bg-surface-container-low transition-colors cursor-pointer">
<div class="flex items-center gap-space-sm">
<input class="w-4 h-4 text-primary accent-primary" name="payment_method" type="radio" value="cod">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs" style="background-color: rgb(255, 248, 225); color: rgb(230, 126, 0);">
<span class="material-symbols-outlined">payments</span>
</div>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Bayar di Tempat (COD)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bayar tunai ke kurir saat produk &amp; produk tiba</span>
</div>
</div>
<span class="font-label-sm text-label-sm bg-surface-container-high px-space-xs py-0.5 rounded text-on-surface-variant">Area Terbatas</span>
</label>
</div>
</div>
</div>
<!-- 5. SELECTED VIRTUAL ACCOUNT DETAILS BOX -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg relative overflow-hidden">
<div class="flex items-center justify-between pb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary-fixed/40 flex items-center justify-center text-primary font-extrabold text-headline-sm" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);">
                BCA
              </div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Instruksi Pembayaran BCA VA</h3>
<span class="font-body-sm text-body-sm text-primary flex items-center gap-1 font-semibold" style="color: rgb(230, 126, 0);">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
                  Verifikasi Otomatis Tanpa Konfirmasi
                </span>
</div>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Akun Resmi Zelva Shop</span>
</div>
<!-- VA Number Highlight Card -->
<div class="bg-surface-container-low rounded-xl p-space-md mb-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<span class="font-body-sm text-body-sm text-outline block">Nomor Virtual Account BCA</span>
<span class="font-headline-md text-headline-md font-extrabold text-on-surface font-mono tracking-wider select-all" id="vaNumberDisplay">
                  80777 0812 3456 7890
                </span>
<span class="font-body-sm text-body-sm text-on-surface-variant block mt-0.5">Nama Akun: <strong class="text-on-surface">Zelva Shop - Budi S.</strong></span>
</div>
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest hover:bg-surface-container-high text-primary font-label-md text-label-md rounded-lg shadow-sm transition-colors shrink-0" onclick="copyText('vaNumberDisplay', 'Nomor Virtual Account disalin!')" type="button" style="color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
                Salin No. Rekening
              </button>
</div>
</div>
<!-- Amount to Transfer Card -->
<div class="bg-surface-container-low rounded-xl p-space-md mb-space-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<span class="font-body-sm text-body-sm text-outline block">Total Nominal yang Harus Ditransfer</span>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-md text-headline-md font-black text-primary font-mono select-all" id="transferAmount" style="color: rgb(230, 126, 0);">Rp211.300</span>
<span class="font-body-sm text-body-sm text-tertiary font-medium" style="color: rgb(230, 126, 0);">Tepat hingga 3 digit terakhir</span>
</div>
</div>
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg shadow-sm transition-colors shrink-0" onclick="copyRawNumber('211300', 'Nominal transfer Rp211.300 disalin!')" type="button">
<span class="material-symbols-outlined text-[18px]">copy_all</span>
                Salin Jumlah
              </button>
</div>
</div>
<!-- Step-by-Step Payment Instructions Tabs -->
<div>
<span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Tata Cara Pembayaran</span>
<!-- Tab Headers -->
<div class="flex items-center gap-space-xs border-b border-surface-container-high pb-px mb-space-md overflow-x-auto whitespace-nowrap">
<button class="px-space-md py-space-xs font-label-md text-label-md text-primary bg-surface-container rounded-t-lg transition-colors" id="tabBtn1" onclick="switchGuideTab(1)" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
                m-BCA (BCA Mobile)
              </button>
<button class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface rounded-t-lg transition-colors" id="tabBtn2" onclick="switchGuideTab(2)" type="button">
                KlikBCA (Internet Banking)
              </button>
<button class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface rounded-t-lg transition-colors" id="tabBtn3" onclick="switchGuideTab(3)" type="button">
                ATM BCA
              </button>
</div>
<!-- Tab Content 1: m-BCA -->
<div class="flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant" id="tabContent1"><div class="flex items-start gap-space-sm"><span class="w-6 h-6 rounded-full font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0" style="background-color: #FFB81C; color: #7A3E00;">1</span><p>Buka aplikasi <strong class="text-on-surface">BCA Mobile</strong> pada ponsel pintar Anda lalu pilih menu <strong class="text-on-surface">m-BCA</strong>.</p></div><div class="flex items-start gap-space-sm"><span class="w-6 h-6 rounded-full font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0" style="background-color: #FFB81C; color: #7A3E00;">2</span><p>Masukkan kode akses Anda, kemudian pilih navigasi <strong class="text-on-surface">m-Transfer</strong> &gt; <strong class="text-on-surface">BCA Virtual Account</strong>.</p></div><div class="flex items-start gap-space-sm"><span class="w-6 h-6 rounded-full font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0" style="background-color: #FFB81C; color: #7A3E00;">3</span><p>Masukkan nomor Virtual Account <span class="font-mono font-bold text-on-surface bg-surface-container-low px-1 rounded">80777 0812 3456 7890</span> lalu tekan tombol <strong class="text-on-surface">Send</strong>.</p></div><div class="flex items-start gap-space-sm"><span class="w-6 h-6 rounded-full font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0" style="background-color: #FFB81C; color: #7A3E00;">4</span><p>Periksa layar konfirmasi. Pastikan nama penerima tertera <strong class="text-on-surface">Zelva Shop - Budi Santoso</strong> dan total tagihan <strong class="font-bold" style="color: #E67E00;">Rp211.300</strong>.</p></div><div class="flex items-start gap-space-sm"><span class="w-6 h-6 rounded-full font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0" style="background-color: #FFB81C; color: #7A3E00;">5</span><p>Masukkan PIN m-BCA Anda dan simpan bukti transfer digital. Status pesanan akan terverifikasi seketika.</p></div></div>
<!-- Tab Content 2: KlikBCA -->
<div class="hidden flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant" id="tabContent2">
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">1</span>
<p>Login ke laman resmi <strong class="text-on-surface">KlikBCA Individual</strong> (https://ibank.klikbca.com).</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">2</span>
<p>Pilih menu <strong class="text-on-surface">Transfer Dana</strong> &gt; <strong class="text-on-surface">Transfer ke BCA Virtual Account</strong>.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">3</span>
<p>Ketik nomor VA <span class="font-mono font-bold text-on-surface bg-surface-container-low px-1 rounded">80777 0812 3456 7890</span> dan validasi nama toko.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">4</span>
<p>Nyalakan KeyBCA, masukkan respon APPLI 1 dan selesaikan otentikasi.</p>
</div>
</div>
<!-- Tab Content 3: ATM BCA -->
<div class="hidden flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant" id="tabContent3">
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">1</span>
<p>Masukkan kartu ATM BCA dan 6 digit PIN Anda di gerai ATM terdekat.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">2</span>
<p>Tekan menu <strong class="text-on-surface">Transaksi Lainnya</strong> &gt; <strong class="text-on-surface">Transfer</strong> &gt; <strong class="text-on-surface">Ke Rekening BCA Virtual Account</strong>.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">3</span>
<p>Masukkan kode <span class="font-mono font-bold text-on-surface bg-surface-container-low px-1 rounded">80777 0812 3456 7890</span>, tekan Benar.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="w-6 h-6 rounded-full bg-surface-container text-primary font-bold font-label-sm text-label-sm flex items-center justify-center shrink-0">4</span>
<p>Ambil struk pembayaran sebagai arsip transaksi.</p>
</div>
</div>
</div>
</div>
</div>
<!-- RIGHT COLUMN: Total Tagihan Card, Order Summary & Actions (5 Cols on LG) -->
<div class="lg:col-span-5 flex flex-col gap-space-lg lg:sticky lg:top-32">
<!-- 3. HIGHLIGHTED TOTAL AMOUNT CARD / BAR -->
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg">
<div class="flex items-center justify-between pb-space-sm border-b border-surface-container-high">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Total Tagihan Pembayaran</span>
<div class="font-headline-xl text-headline-xl font-extrabold text-primary tracking-tight" style="color: rgb(230, 126, 0);">
                Rp211.300
              </div>
</div>
<span class="px-space-sm py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-full flex items-center gap-1" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0); font-weight: 600;">
<span class="material-symbols-outlined text-[16px]">local_shipping</span>
              Pengiriman Instan
            </span>
</div>
<!-- Order Summary Dropdown Accordion -->
<div class="py-space-md">
<button class="w-full flex items-center justify-between text-on-surface font-label-md text-label-md hover:text-primary transition-colors py-1" onclick="toggleDetailsAccordion()" type="button">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px]">receipt</span>
                Lihat Rincian Pesanan (4 Produk)
              </span>
<span class="material-symbols-outlined text-[20px] transition-transform duration-200" id="detailChevron">expand_more</span>
</button>
<!-- Collapsible Items Breakdown -->
<div class="hidden flex flex-col gap-space-sm pt-space-md text-body-sm text-on-surface-variant" id="orderBreakdown">
<!-- Mini Product Thumbnails Grid -->
<div class="grid grid-cols-4 gap-space-xs pb-space-sm border-b border-surface-container-high">
<div class="relative rounded-lg overflow-hidden bg-surface-container-low aspect-square">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute bottom-0 right-0 bg-inverse-surface/80 text-inverse-on-surface font-label-sm text-[10px] px-1 rounded-tl">x2</span>
</div>
<div class="relative rounded-lg overflow-hidden bg-surface-container-low aspect-square">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-koral.png">
<span class="absolute bottom-0 right-0 bg-inverse-surface/80 text-inverse-on-surface font-label-sm text-[10px] px-1 rounded-tl">x1</span>
</div>
<div class="relative rounded-lg overflow-hidden bg-surface-container-low aspect-square">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute bottom-0 right-0 bg-inverse-surface/80 text-inverse-on-surface font-label-sm text-[10px] px-1 rounded-tl">x1</span>
</div>
<div class="relative rounded-lg overflow-hidden bg-surface-container-low aspect-square">
<img class="w-full h-full object-cover" data-alt="Produk Zelva Shop" src="/assets/products/sepatu-teal.png">
<span class="absolute bottom-0 right-0 bg-inverse-surface/80 text-inverse-on-surface font-label-sm text-[10px] px-1 rounded-tl">x1</span>
</div>
</div>
<div class="flex justify-between items-center">
<span>Subtotal 4 Produk Baru</span>
<span class="font-label-md text-label-md text-on-surface">Rp223.300</span>
</div>
<div class="flex justify-between items-center">
<span>Biaya Pengiriman Instant (3 Jam)</span>
<span class="font-label-md text-label-md text-on-surface">Rp20.000</span>
</div>
<div class="flex justify-between items-center text-primary" style="color: rgb(230, 126, 0);">
<span>Diskon Kupon Hemat</span>
<span class="font-label-md text-label-md font-bold">-Rp35.000</span>
</div>
<div class="flex justify-between items-center">
<span class="flex items-center gap-1">
                  Biaya Layanan &amp; Garansi Original
                  <span class="material-symbols-outlined text-[14px] text-outline" title="Garansi tukar gratis jika rusak saat diterima">info</span>
</span>
<span class="font-label-md text-label-md text-on-surface">Rp3.000</span>
</div>
<!-- Shipping Info Snippet -->
<div class="p-space-sm bg-surface-container-low rounded-lg mt-space-xs text-body-sm">
<span class="font-label-sm text-label-sm text-on-surface block mb-0.5">Alamat Pengantaran:</span>
<p class="text-on-surface-variant truncate">Budi Santoso • Jl. Tebet Barat Dalam VII No. 12, Pancoran, Jaksel</p>
</div>
</div>
</div>
<!-- 6. PRIMARY ACTION BUTTONS -->
<div class="flex flex-col gap-space-sm pt-space-xs">
<a href="/halaman/riwayat" class="w-full py-3.5 px-space-md bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-space-sm active:scale-[0.99] cursor-pointer" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><span class="material-symbols-outlined text-[20px]">sync</span><span>Cek Status Pembayaran</span></a>
<a class="w-full py-3 px-space-md bg-surface-container-lowest hover:bg-surface-container-low text-primary font-label-lg text-label-lg rounded-lg transition-colors flex items-center justify-center gap-space-xs" href="/halaman/riwayat" style="color: rgb(122, 62, 0); border: 1px solid rgb(255, 222, 170);">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
              Lihat Riwayat Pesanan Saya
            </a>
</div>
<!-- Original Guarantee Micro-badge -->
<div class="mt-space-md pt-space-sm border-t border-surface-container-high flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[20px]">eco</span>
<span>Jaminan 100% Produk Baru atau Penggantian Instan</span>
</div>
</div>
<!-- 6. ASSISTANCE / CUSTOMER CARE CARD -->
<div class="bg-surface-container-low rounded-xl p-space-md flex items-start gap-space-md" style="background-color: rgb(255, 253, 248); border: 1px solid rgb(255, 222, 170);">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-[22px]">support_agent</span>
</div>
<div class="flex-1">
<h4 class="font-label-lg text-label-lg text-on-surface">Butuh Bantuan Pembayaran?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Kendala saat mentransfer atau butuh perpanjangan waktu? Tim Customer Care Zelva Shop siap membantu 24 jam setiap hari.
            </p>
<div class="flex items-center gap-space-md mt-space-sm">
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:underline" href="{{DATA:SCREEN:SCREEN_34}}" style="color: #7A3E00; font-weight: 700;">
<span class="material-symbols-outlined text-[16px]">chat</span>
                WhatsApp Care
              </a>
<span class="text-outline-variant">•</span>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:underline" href="tel:0800173427" style="color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[16px]">call</span>
                Bebas Pulsa 0800-1-ZELVA
              </a>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Micro-interactions & Behavior Script -->
<script>
    // 1. Toast Notification Helper
    function showToast(msg) {
      const toast = document.getElementById('toastNotification');
      const toastMessage = document.getElementById('toastMessage');
      if (toast && toastMessage) {
        toastMessage.textContent = msg;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
          toast.classList.remove('translate-y-0', 'opacity-100');
          toast.classList.add('translate-y-24', 'opacity-0');
        }, 2600);
      }
    }

    // 2. Clipboard Helpers
    function copyText(elementId, successMessage) {
      const el = document.getElementById(elementId);
      if (el) {
        const text = el.innerText.trim();
        navigator.clipboard.writeText(text).then(() => {
          showToast(successMessage || 'Berhasil disalin ke papan klip!');
        }).catch(() => {
          showToast('Teks: ' + text);
        });
      }
    }

    function copyRawNumber(value, successMessage) {
      navigator.clipboard.writeText(value).then(() => {
        showToast(successMessage || 'Disalin ke papan klip!');
      }).catch(() => {
        showToast('Disalin: ' + value);
      });
    }

    // 3. Accordion Helpers
    function toggleAccordion(contentId, chevronId) {
      const content = document.getElementById(contentId);
      const chevron = document.getElementById(chevronId);
      if (content) {
        content.classList.toggle('hidden');
      }
      if (chevron) {
        chevron.classList.toggle('rotate-180');
      }
    }

    function toggleDetailsAccordion() {
      const content = document.getElementById('orderBreakdown');
      const chevron = document.getElementById('detailChevron');
      if (content) {
        content.classList.toggle('hidden');
      }
      if (chevron) {
        chevron.classList.toggle('rotate-180');
      }
    }

    // 4. Instruction Tabs Switcher
    function switchGuideTab(tabIndex) {
      for (let i = 1; i <= 3; i++) {
        const btn = document.getElementById('tabBtn' + i);
        const content = document.getElementById('tabContent' + i);
        if (i === tabIndex) {
          btn.className = 'px-space-md py-space-xs font-label-md text-label-md text-primary bg-surface-container rounded-t-lg transition-colors';
          content.classList.remove('hidden');
        } else {
          btn.className = 'px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface rounded-t-lg transition-colors';
          content.classList.add('hidden');
        }
      }
    }

    // 5. Dynamic Countdown Clock Simulator
    (function initCountdown() {
      let totalSeconds = 23 * 3600 + 59 * 60 + 12;
      const clockElement = document.getElementById('countdownClock');

      setInterval(() => {
        if (totalSeconds > 0) {
          totalSeconds--;
          const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
          const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
          const seconds = String(totalSeconds % 60).padStart(2, '0');
          if (clockElement) {
            clockElement.textContent = hours + ':' + minutes + ':' + seconds;
          }
        }
      }, 1000);
    })();

    // 6. Check Payment Action Feedback
    function checkPaymentStatus() {
      showToast('Memeriksa mutasi rekening... Mohon tunggu 3 detik');
      setTimeout(() => {
        showToast('Menunggu transfer masuk ke BCA Virtual Account');
      }, 2000);
    }
  </script>
</div></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl" style="background-color: rgb(255, 248, 225);"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><div class="w-7 h-7 rounded-full flex items-center justify-center" style="background-color: #FFB81C; color: #7A3E00;"><span class="material-symbols-outlined text-[18px]">wb_sunny</span></div><span class="font-headline-sm text-headline-sm font-bold" style="color: #7A3E00;">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan harian berkualitas langsung dari mitra produsen pilihan dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs font-label-md text-label-md mt-space-sm" style="color: rgb(230, 126, 0);"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (93582)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999;" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>