<?php
// Zelva Shop — Beranda (/)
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style>
.btn-cta-micro, .btn-ripple {
  position: relative;
  overflow: hidden;
  transition: transform 0.1s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s ease, background-color 0.2s ease;
}
.btn-cta-micro:active, .btn-ripple:active {
  transform: scale(0.96) !important;
}
.btn-cta-micro:hover {
  transform: translateY(-2px);
}
</style><style id="theme-color-override">:root, body, main { --color-primary-override: #7A3E00 !important; } .bg-primary, .bg-primary-container, a.bg-primary, button.bg-primary, .to-\[\#054336\], .to-\[\#085a4a\] { background: linear-gradient(135deg, #FFB81C 0%, #FF8F00 100%) !important; color: #7A3E00 !important; } .text-primary, .text-primary-container, span.text-primary, a.text-primary, .text-primary-fixed { color: #E67E00 !important; } .bg-primary-fixed\/10, .bg-surface, .bg-surface-bright, .bg-surface-container-low, .bg-surface-container { background-color: #FFF8E1 !important; } .bg-surface-container-lowest { background-color: #FFFFFF !important; } .bg-surface-container-low:hover, .hover\:bg-surface-container:hover { background-color: #FFE6A3 !important; } .text-on-primary { color: #7A3E00 !important; } .text-surface-container-low { color: #5C3A1E !important; } .text-tertiary-fixed { color: #8F4200 !important; } .bg-tertiary-fixed { background-color: #FFB81C !important; color: #7A3E00 !important; } .bg-tertiary-fixed:hover, .hover\:bg-tertiary-fixed-dim:hover { background-color: #FF8F00 !important; } .bg-surface-container-lowest\/15, .bg-surface-container-lowest\/10, .bg-surface-container-lowest\/95, .bg-surface-container-lowest\/90 { background-color: rgba(255, 255, 255, 0.85) !important; color: #7A3E00 !important; } .animate-ping { background-color: #FFB81C !important; } button.bg-surface-container-low, button.bg-surface-container-low:hover { background-color: #FFB81C !important; color: #7A3E00 !important; } button.bg-surface-container-low:hover { background-color: #FF8F00 !important; color: #FFFFFF !important; } </style><style id="zelva-absolute-no-green">:root { --color-primary: #FFB81C; --color-primary-dark: #7A3E00; --color-orange: #E67E00; --color-orange-dark: #FF8F00; --color-cream: #FFF8E1; --color-cream-light: #FFFDF7; }
body, main { background-color: #FFFDF7 !important; color: #7A3E00 !important; }
.bg-primary, .bg-primary-container, .bg-surface-tint, [class*="from-primary"], [class*="to-[#054336]"], [class*="to-[#085a4a]"], section.bg-gradient-to-br, div.bg-gradient-to-r { background: linear-gradient(135deg, #FFB81C 0%, #FF8F00 100%) !important; color: #7A3E00 !important; }
.text-primary, .text-primary-container, .text-primary-fixed, [class*="text-primary"] { color: #7A3E00 !important; }
.text-outline-variant, .text-on-surface-variant { color: #8F5524 !important; }
.material-symbols-outlined { color: inherit; }
.material-symbols-outlined.text-primary, .material-symbols-outlined.text-primary-fixed { color: #7A3E00 !important; }
.bg-surface, .bg-surface-bright, .bg-surface-container-low, .bg-surface-container, .bg-surface-container-high, .bg-surface-container-highest { background-color: #FFF8E1 !important; }
.bg-surface-container-lowest { background-color: #FFFFFF !important; }
.bg-primary-fixed\/10, .bg-tertiary-fixed-dim\/10, .bg-surface-container-lowest\/10, .bg-surface-container-lowest\/15, .bg-surface-container-lowest\/90, .bg-surface-container-lowest\/95 { background-color: rgba(255, 255, 255, 0.85) !important; color: #7A3E00 !important; }
.text-surface-container-low { color: #5C2C00 !important; }
.animate-ping, .bg-primary.animate-ping { background-color: #E67E00 !important; }
a.bg-primary, button.bg-primary, button.bg-surface-container-low, a.bg-tertiary-fixed, button.bg-tertiary-fixed, a.bg-primary-container, button.bg-primary-container { background-color: #FFB81C !important; color: #7A3E00 !important; font-weight: 700 !important; }
button.bg-surface-container-low:hover, a.bg-primary:hover, button.bg-primary:hover, button.bg-tertiary-fixed:hover, a.bg-tertiary-fixed:hover { background-color: #FF8F00 !important; color: #FFFFFF !important; }
.text-tertiary, .text-tertiary-fixed { color: #8F4200 !important; }
.border-surface-container-high { border-color: #FFDEAA !important; }
.bg-tertiary, .bg-tertiary-container { background-color: #FFB81C !important; color: #7A3E00 !important; }
.text-on-tertiary, .text-on-tertiary-container { color: #7A3E00 !important; }
span.text-primary-fixed, span.text-primary { color: #7A3E00 !important; }
[style*="color: rgb(0, 97, 79)"], [style*="#00614f"], [style*="#006b57"], [style*="#0e7c66"], [style*="#054336"], [style*="#085a4a"] { color: #7A3E00 !important; }</style><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased zv-has-cart-pill"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a aria-current="page" class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-bold" href="/" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm shrink-0"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><form action="/halaman/pencarian-desktop" onsubmit="event.preventDefault(); window.location.href='/halaman/pencarian-desktop';" class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari headphone, sepatu lari, tas kulit..." type="text"><a href="/halaman/pencarian-desktop" class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0 inline-flex items-center justify-center cursor-pointer" style="font-weight: 700; background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">Cari</a></form></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" href="/halaman/keranjang" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors cursor-pointer"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">3</span></a><a href="/halaman/login" class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></a></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Top Banner / Hero Promo Section -->
<section class="relative w-full overflow-hidden bg-gradient-to-br from-primary-container via-primary to-[#054336] text-on-primary" style="background: linear-gradient(135deg, rgb(255, 184, 28) 0%, rgb(255, 143, 0) 100%) !important; color: rgb(122, 62, 0) !important;">
<!-- Ambient organic backdrop decor -->
<div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-primary-fixed/10 blur-3xl pointer-events-none"></div>
<div class="absolute left-1/3 -bottom-32 w-80 h-80 rounded-full bg-tertiary-fixed-dim/10 blur-3xl pointer-events-none"></div>
<div class="relative max-w-7xl mx-auto px-margin py-space-xl lg:py-16">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<!-- Hero Text & Countdown -->
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-lowest/15 backdrop-blur-md self-start text-on-primary shadow-sm">
<span class="material-symbols-outlined text-tertiary-fixed text-body-md animate-pulse">local_fire_department</span>
<span class="font-label-md text-label-md uppercase tracking-wide text-tertiary-fixed">Promo Besar &amp; Diskon Pilihan</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-primary tracking-tight leading-tight" style="color: rgb(122, 62, 0) !important;">
            Kebutuhan Rumah Tangga &amp; Elektronik Langsung dari Gudang Zelva Shop
          </h1>
<p class="font-body-lg text-body-lg text-surface-container-low max-w-xl" style="color: rgb(92, 44, 0) !important;">
            Garansi pengiriman cepat sampai di tangan Anda hari ini. Nikmati elektronik, fashion, serta sepatu kualitas premium.
          </p>
<!-- Countdown Unit Component -->
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<div class="flex items-center gap-space-xs bg-surface-container-lowest/10 backdrop-blur-md px-space-md py-space-sm rounded-xl" style="background-color: rgba(255, 255, 255, 0.4) !important; color: rgb(122, 62, 0) !important;">
<span class="font-body-sm text-body-sm text-surface-container-low mr-space-xs">Berakhir dalam:</span>
<div class="flex items-center gap-space-xs">
<span class="bg-surface-container-lowest text-primary font-headline-sm text-headline-sm px-space-sm py-0.5 rounded-lg shadow-sm" id="cd-hours">02</span>
<span class="font-headline-sm text-headline-sm text-surface-container-low">:</span>
<span class="bg-surface-container-lowest text-primary font-headline-sm text-headline-sm px-space-sm py-0.5 rounded-lg shadow-sm" id="cd-minutes">43</span>
<span class="font-headline-sm text-headline-sm text-surface-container-low">:</span>
<span class="bg-surface-container-lowest text-primary font-headline-sm text-headline-sm px-space-sm py-0.5 rounded-lg shadow-sm" id="cd-seconds">45</span>
</div>
</div>
<div class="text-tertiary-fixed font-label-md text-label-md flex items-center gap-space-xs">
<span class="material-symbols-outlined text-body-md">bolt</span>
<span>Diskon hingga 70% Hari Ini</span>
</div>
</div>
<!-- CTAs -->
<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
<a href="/halaman/katalog" class="bg-tertiary-fixed text-on-tertiary-fixed hover:bg-tertiary-fixed-dim px-space-xl py-3 rounded-xl font-label-lg text-label-lg transition-transform hover:-translate-y-0.5 active:translate-y-0 shadow-lg flex items-center gap-space-xs cursor-pointer btn-ripple"><span>Belanja Sekarang</span><span class="material-symbols-outlined text-body-md">arrow_forward</span></a>
<a href="/halaman/katalog" class="bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 backdrop-blur-md text-on-primary px-space-xl py-3 rounded-xl font-label-lg text-label-lg transition-colors flex items-center gap-space-xs cursor-pointer btn-ripple"><span>Lihat Katalog Lengkap</span><span class="material-symbols-outlined text-body-md">inventory_2</span></a>
</div>
<!-- Value Micro-stats Pill -->
<div class="flex flex-wrap gap-space-sm pt-space-sm font-label-sm text-label-sm text-surface-container-low">
<span class="flex items-center gap-1 bg-surface-container-lowest/10 px-space-sm py-1 rounded-full backdrop-blur-sm">
<span class="material-symbols-outlined text-xs text-primary-fixed">verified</span> Garansi 100% Original
            </span>
<span class="flex items-center gap-1 bg-surface-container-lowest/10 px-space-sm py-1 rounded-full backdrop-blur-sm">
<span class="material-symbols-outlined text-xs text-primary-fixed">local_shipping</span> Bebas Ongkir Min. Rp50rb
            </span>
<span class="flex items-center gap-1 bg-surface-container-lowest/10 px-space-sm py-1 rounded-full backdrop-blur-sm">
<span class="material-symbols-outlined text-xs text-primary-fixed">speed</span> Kirim Instant 2 Jam Sampai
            </span>
</div>
</div>
<!-- Hero Visual Showcase -->
<div class="lg:col-span-5 relative">
<div class="relative mx-auto max-w-md lg:max-w-none">
<!-- Decorative badge floating top -->
<div class="absolute -top-4 -left-4 z-20 bg-surface-container-lowest text-on-surface rounded-xl p-space-sm shadow-xl flex items-center gap-space-sm animate-bounce" style="animation-duration: 4s;">
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined">local_shipping</span>
</div>
<div>
<span class="block font-label-sm text-label-sm text-on-surface-variant">Pengiriman Cepat 2 Jam</span>
<span class="font-headline-sm text-headline-sm text-primary">Gudang Jakarta</span>
</div>
</div>
<!-- Main Promo Media Image -->
<div class="relative w-full h-80 sm:h-96 rounded-2xl overflow-hidden shadow-2xl bg-surface-container">
<img alt="Sepatu Lari Terraflow Trail" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/sepatu-putih-hijau.png">
<div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
<!-- Bottom overlay badge -->
<div class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md rounded-xl p-space-sm flex items-center justify-between shadow-md">
<div class="flex items-center gap-space-sm">
<div class="w-2.5 h-2.5 rounded-full bg-primary animate-ping"></div>
<span class="font-label-md text-label-md text-on-surface">Paket Produk Rumah Tangga Komplit</span>
</div>
<div class="flex items-baseline gap-1">
<span class="font-body-sm text-body-sm line-through text-outline">Rp28.000</span>
<span class="font-label-lg text-label-lg text-primary">Rp14.900</span>
</div>
</div>
</div>
<!-- Decorative floating sales badge -->
<div class="absolute -bottom-4 -right-4 z-20 bg-tertiary text-on-tertiary rounded-xl px-space-md py-space-xs shadow-xl flex items-center gap-space-xs" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;">
<span class="material-symbols-outlined text-tertiary-fixed" style="color: rgb(122, 62, 0) !important;">eco</span>
<span class="font-label-md text-label-md text-on-tertiary" style="color: rgb(122, 62, 0) !important; font-weight: 700 !important;">Original Bersertifikat</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Produk Terlaris Minggu Ini (Best Seller Carousel) -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm">
<div>
<div class="flex items-center gap-space-xs text-tertiary mb-space-xs font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-lg">local_fire_department</span>
<span>POPULARITAS TINGGI</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Terlaris Minggu Ini</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Paling sering dibeli ibu rumah tangga &amp; pelanggan setia kami di Jabodetabek.</p>
</div>
<div class="flex items-center gap-space-xs">
<button aria-label="Sebelumnya" class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm hover:bg-surface-container flex items-center justify-center text-on-surface transition-colors" id="carousel-prev">
<span class="material-symbols-outlined text-sm">arrow_back</span>
</button>
<button aria-label="Selanjutnya" class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm hover:bg-surface-container flex items-center justify-center text-on-surface transition-colors" id="carousel-next">
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
</div>
<!-- Horizontal Best Seller Cards Container -->
<div class="flex gap-gutter overflow-x-auto pb-space-md scroll-smooth scrollbar-none" id="bestseller-container"><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-primary text-on-primary px-space-md py-2.5 rounded-xl font-label-md text-label-md shadow-sm transition-all cursor-pointer"><span class="material-symbols-outlined text-body-md">storefront</span><span>Semua Kategori</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">home</span><span>Rumah Tangga</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">checkroom</span><span>Fashion Pria &amp; Wanita</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">directions_run</span><span>Sepatu &amp; Olahraga</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">watch</span><span>Aksesoris</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">spa</span><span>Kecantikan &amp; Perawatan</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">devices</span><span>Elektronik</span></a><a href="/halaman/katalog" class="shrink-0 flex items-center gap-space-xs bg-surface-container-low hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-xl font-label-md text-label-md transition-all cursor-pointer"><span class="material-symbols-outlined text-primary text-body-md">local_mall</span><span>Paket Hemat Mingguan</span></a></div>
</div>
</section>
<!-- Jaminan Kepercayaan Zelva Shop (Trust Badges Row) -->
<section class="max-w-7xl mx-auto px-margin py-space-xl">
<div class="text-center max-w-2xl mx-auto mb-space-lg">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary">Komitmen Zelva Shop</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Jaminan Berbelanja Amanah &amp; Nyaman</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Kenyamanan dan kepuasan Anda adalah prioritas utama setiap rantai pasok kami.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Badge 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-md">local_shipping</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Gratis Ongkir Cepat</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Bebas biaya kirim se-Jabodetabek dengan minimum belanja Rp50.000. Tersedia pilihan instant kurir 2 jam sampai.
        </p>
</div>
<!-- Badge 2 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-md">verified_user</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Garansi 100% Original</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Barang rusak atau cacat saat tiba? Ambil foto dan klaim ganti baru atau uang kembali seketika tanpa ribet.
        </p>
</div>
<!-- Badge 3 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-md">account_balance_wallet</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pembayaran Lengkap</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Dukungan QRIS instan, Virtual Account semua bank ternama, Kartu Kredit, GoPay, OVO, ShopeePay hingga Bayar di Tempat (COD).
        </p>
</div>
<!-- Badge 4 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-headline-md">support_agent</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Customer Service 24/7</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Tim layanan pelanggan kami siap membantu pertanyaan pesanan, pelacakan kurir, serta konsultasi kebutuhan rumah kapan pun.
        </p>
</div>
</div>
</section>
<!-- Testimoni Pelanggan Setia -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary">Kepuasan Nyata</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Cerita Pelanggan Zelva Shop</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Dipercaya oleh ribuan keluarga, pemilik toko, dan pelaku usaha harian.</p>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-space-xs rounded-full">
<span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-lg text-label-lg text-on-surface">4.9 / 5.0</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">dari 38.000+ Ulasan</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Testimonial 1 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center gap-1 text-tertiary mb-space-sm">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface leading-relaxed italic mb-space-md">"Belanja di Zelva Shop sudah jadi langganan keluarga kami. Sepatu anak awet, tas sekolah kuat, dan harganya masuk akal. Pesan pagi, sore sudah sampai di rumah!"</p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm">
<div class="w-11 h-11 rounded-full bg-surface-container-highest overflow-hidden">
<img alt="Ratna Dewi" class="w-full h-full object-cover" data-alt="Portrait of a smiling Indonesian modern mother wearing neat casual hijab looking at camera warmly, soft indoor natural light." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7eQCCl5xiuxQgP2CidRH7HJn-QWoO6HrGteqjFv5Dg45Adzl0RRwbB-9LZhzW4Ucl9Om3zjLz8TTKM9SrKzB52fXqaoHAYneZyHYR4cxdJuQXUHYQWBVpHsZqoKdBoYgopsomd5siTmPIVCgmtZRbnPEAtSxLKuDy_4y-vjcQdk21Jao97GUHZlRofVlYEq9l0WvC0ETxBL836-KeylEdJImHVaxUPnOfFUMItQNx">
</div>
<div>
<div class="flex items-center gap-1">
<h4 class="font-label-md text-label-md text-on-surface">Ratna Dewi</h4>
<span class="material-symbols-outlined text-xs text-primary" title="Pembeli Terverifikasi">verified</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ibu Rumah Tangga, Jakarta Selatan</span>
</div>
</div>
</div>
<!-- Testimonial 2 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center gap-1 text-tertiary mb-space-sm">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface leading-relaxed italic mb-space-md">"Usaha kami membutuhkan stok barang yang konsisten kualitasnya. Zelva Shop selalu tepat waktu dan packing-nya rapi serta aman saat kurir tiba. Highly recommended!"</p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm">
<div class="w-11 h-11 rounded-full bg-surface-container-highest overflow-hidden">
<img alt="Sepatu Lari Aura Solar Marathon" class="w-full h-full object-cover" data-alt="Sepatu Lari Aura Solar Marathon" src="/assets/products/aura-solar.png">
</div>
<div>
<div class="flex items-center gap-1">
<h4 class="font-label-md text-label-md text-on-surface">Melia Gunawan</h4>
<span class="material-symbols-outlined text-xs text-primary" title="Pembeli Terverifikasi">verified</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Owner Toko Elektronik Jaya, Serpong</span>
</div>
</div>
</div>
<!-- Testimonial 3 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center gap-1 text-tertiary mb-space-sm">
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-body-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface leading-relaxed italic mb-space-md">
              "Harga power bank dan aksesori di sini jauh lebih stabil daripada toko lain. Pengiriman cepat dan barang selalu original — langganan buat stok toko kami."
            </p>
</div>
<div class="flex items-center gap-space-sm pt-space-sm">
<div class="w-11 h-11 rounded-full bg-surface-container-highest overflow-hidden">
<img alt="Sepatu Lari Terraflow Trail" class="w-full h-full object-cover" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/terraflow-trail.png">
</div>
<div>
<div class="flex items-center gap-1">
<h4 class="font-label-md text-label-md text-on-surface">Hendra Prasetyo</h4>
<span class="material-symbols-outlined text-xs text-primary" title="Pembeli Terverifikasi">verified</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pemilik Toko Elektronik, Jakarta Barat</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Newsletter & Promo Subscription Section -->
<section class="max-w-7xl mx-auto px-margin py-space-xl">
<div class="relative bg-gradient-to-r from-primary via-primary-container to-[#085a4a] text-on-primary rounded-2xl p-space-lg md:p-space-xl overflow-hidden shadow-xl" style="background: linear-gradient(135deg, rgb(255, 184, 28) 0%, rgb(255, 143, 0) 100%) !important; color: rgb(122, 62, 0) !important;">
<!-- Ambient background circle decor -->
<div class="absolute right-0 top-0 w-80 h-80 bg-surface-container-lowest/10 rounded-full blur-2xl pointer-events-none"></div>
<div class="relative grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-xs">
<span class="inline-flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-space-sm py-1 rounded-full self-start font-bold">
<span class="material-symbols-outlined text-xs">redeem</span> VOUCHER PENGGUNA BARU
          </span>
<h2 class="font-headline-lg text-headline-lg text-on-primary" style="color: rgb(122, 62, 0) !important;">
            Dapatkan Diskon Rp50.000 untuk Pesanan Pertamamu!
          </h2>
<p class="font-body-md text-body-md text-surface-container-low max-w-xl" style="color: #5C2C00 !important;">
            Daftarkan email atau nomor WhatsApp aktif Anda. Kami akan mengirimkan kode voucher eksklusif serta info promo harian secara langsung.
          </p>
</div>
<div class="lg:col-span-5 flex flex-col gap-space-xs">
<form class="flex flex-col sm:flex-row gap-space-xs" id="voucher-form" onsubmit="event.preventDefault(); alert('Terima kasih! Voucher diskon Rp50.000 telah dikirim ke WhatsApp/Email Anda.');">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3 top-3 text-outline">mail</span>
<input class="w-full bg-surface-container-lowest text-on-surface pl-10 pr-4 py-3 rounded-xl font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" placeholder="Email atau No. WhatsApp (08...)" required="" type="text">
</div>
<button class="bg-tertiary-fixed hover:bg-tertiary-fixed-dim text-on-tertiary-fixed px-space-lg py-3 rounded-xl font-label-md text-label-md font-bold transition-all shrink-0 shadow-md flex items-center justify-center gap-1 btn-ripple hover:-translate-y-0.5" type="submit">
<span>Klaim Sekarang</span>
<span class="material-symbols-outlined text-sm">send</span>
</button>
</form>
<div class="flex items-center gap-space-xs text-surface-container-low font-body-sm text-body-sm pt-space-xs">
<span class="material-symbols-outlined text-xs text-primary-fixed">lock</span>
<span>Data Anda 100% terjaga kerahasiaannya. Bebas spam promosi berlebihan.</span>
</div>
</div>
</div>
</div>
</section>
<!-- Quick Floating Action for Mobile Browsing -->
<div class="fixed z-40 lg:hidden" style="bottom:76px;right:20px">
<a href="/halaman/keranjang" class="bg-primary text-on-primary shadow-2xl p-space-md rounded-full flex items-center gap-space-xs cursor-pointer" style="background-color: rgb(255, 184, 28) !important; color: rgb(122, 62, 0) !important;"><span class="material-symbols-outlined">shopping_basket</span><span class="font-label-md text-label-md pr-1">Keranjang (3)</span></a>
</div>
</div>
<script>
  // Countdown Timer Micro-Interaction
  (function initCountdown() {
    let totalSeconds = 2 * 3600 + 45 * 60 + 18;
    const hoursEl = document.getElementById('cd-hours');
    const minutesEl = document.getElementById('cd-minutes');
    const secondsEl = document.getElementById('cd-seconds');

    if (!hoursEl || !minutesEl || !secondsEl) return;

    setInterval(function () {
      if (totalSeconds <= 0) {
        totalSeconds = 3 * 3600; // Reset for demo looping
      }
      totalSeconds--;

      const h = Math.floor(totalSeconds / 3600);
      const m = Math.floor((totalSeconds % 3600) / 60);
      const s = totalSeconds % 60;

      hoursEl.textContent = String(h).padStart(2, '0');
      minutesEl.textContent = String(m).padStart(2, '0');
      secondsEl.textContent = String(s).padStart(2, '0');
    }, 1000);
  })();

  // Best Seller Horizontal Scroll Controller
  (function initCarousel() {
    const container = document.getElementById('bestseller-container');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');

    if (!container || !prevBtn || !nextBtn) return;

    prevBtn.addEventListener('click', () => {
      container.scrollBy({ left: -300, behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
      container.scrollBy({ left: 300, behavior: 'smooth' });
    });
  })();
</script></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan barang harian langsung dari pemasok tepercaya di seluruh Indonesia dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-ZELVA (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat REG</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Keaslian atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>

















<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999;" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" class="w-7 h-7 md:w-8 md:h-8"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.328-5.109-4.453-5.266-4.656-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.625.172.297.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.422 1.5.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.688-.141.281.109 1.781.844 2.078 1 .297.156.5.234.578.359.078.125.078.734-.172 1.438z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>