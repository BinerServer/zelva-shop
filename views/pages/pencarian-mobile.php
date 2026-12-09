<?php
// Zelva Shop — Hasil Pencarian (Mobile) (/halaman/pencarian-mobile)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"><meta content="mobile_stack" name="shell-type"><title>Zelva Shop - Hasil Pencarian &amp; Filter</title><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Rubik:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
          "on-primary-container": "#6c4b00",
          "on-error-container": "#93000a",
          "secondary": "#904d00",
          "on-secondary": "#ffffff",
          "on-background": "#2f1400",
          "tertiary-container": "#ffb575",
          "surface": "#fff8f5",
          "outline-variant": "#d5c4ac",
          "on-tertiary-fixed": "#2e1500",
          "primary": "#7d5700",
          "primary-container": "#ffb81c",
          "on-primary-fixed": "#271900",
          "secondary-fixed": "#ffdcc3",
          "error": "#ba1a1a",
          "secondary-fixed-dim": "#ffb77d",
          "surface-bright": "#fff8f5",
          "on-primary-fixed-variant": "#5f4100",
          "error-container": "#ffdad6",
          "on-surface-variant": "#514533",
          "tertiary-fixed-dim": "#ffb77a",
          "surface-container-lowest": "#ffffff",
          "inverse-surface": "#4e2600",
          "primary-fixed-dim": "#ffba2c",
          "surface-variant": "#ffdcc4",
          "tertiary-fixed": "#ffdcc2",
          "outline": "#837560",
          "on-error": "#ffffff",
          "on-secondary-fixed-variant": "#6e3900",
          "on-tertiary-container": "#7c4300",
          "primary-fixed": "#ffdeaa",
          "inverse-on-surface": "#ffede3",
          "on-primary": "#ffffff",
          "surface-dim": "#ffd1b1",
          "secondary-container": "#fd901e",
          "on-secondary-container": "#633300",
          "surface-container-high": "#ffe3d1",
          "inverse-primary": "#ffba2c",
          "surface-tint": "#7d5700",
          "surface-container-highest": "#ffdcc4",
          "on-secondary-fixed": "#2f1500",
          "background": "#fff8f5",
          "tertiary": "#8f4e00",
          "on-surface": "#2f1400",
          "surface-container": "#ffeadd",
          "on-tertiary": "#ffffff",
          "on-tertiary-fixed-variant": "#6d3a00",
          "surface-container-low": "#fff1e9"
        },
        "borderRadius": {
          "DEFAULT": "0.25rem",
          "lg": "0.5rem",
          "xl": "0.75rem",
          "full": "9999px"
        },
        "spacing": {
          "space-md": "1rem",
          "gutter-desktop": "1.5rem",
          "gutter": "1rem",
          "space-xl": "2rem",
          "space-sm": "0.5rem",
          "space-xs": "0.25rem",
          "margin-desktop": "2.5rem",
          "space-lg": "1.5rem",
          "margin": "1rem"
        },
        "fontFamily": {
          "headline-md": ["Rubik", "sans-serif"],
          "price-md": ["Rubik", "sans-serif"],
          "body-lg": ["Plus Jakarta Sans", "sans-serif"],
          "price-lg": ["Rubik", "sans-serif"],
          "label-sm": ["Plus Jakarta Sans", "sans-serif"],
          "headline-lg": ["Rubik", "sans-serif"],
          "headline-lg-mobile": ["Rubik", "sans-serif"],
          "headline-xl-mobile": ["Rubik", "sans-serif"],
          "label-md": ["Plus Jakarta Sans", "sans-serif"],
          "headline-xl": ["Rubik", "sans-serif"],
          "body-md": ["Plus Jakarta Sans", "sans-serif"],
          "body-sm": ["Plus Jakarta Sans", "sans-serif"],
          "headline-sm": ["Rubik", "sans-serif"]
        }
      }
    }
  };
</script><style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}}

@layer base {
  html, body {
    width: 100vw;
    margin: 0;
    padding: 0;
    background-color: #FFF8E1;
    color: #2F1400;
  }
  body {
    overscroll-behavior: none;
  }
  .pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 16px);
  }
  .pt-safe {
    padding-top: env(safe-area-inset-top, 0px);
  }
}
::-webkit-scrollbar {
  display: none;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style><style id="zv-mobile-fix">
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
</head><body class="bg-[#FFF8E1] font-body-md text-[#2F1400] flex flex-col min-h-screen antialiased select-none"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 inset-x-0 z-40 bg-[#FFF8E1]/95 backdrop-blur-md pt-safe border-b border-[#FFE0B2] zv-shift-left"><div class="h-16 px-4 flex items-center justify-between gap-2.5"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button>
<!-- Back Button -->
<button aria-label="Kembali" class="w-10 h-10 flex items-center justify-center text-[#7A3E00] rounded-full hover:bg-[#FFEADD] transition-colors shrink-0" data-path="Zelva Shop - Katalog Produk Produk" onclick="history.back()">
<span class="material-symbols-outlined text-[24px]">arrow_back</span>
</button>
<!-- Search Input Prefilled -->
<div class="flex-1 flex items-center bg-white rounded-full px-3.5 py-2 shadow-sm border border-[#FFE0B2]/60">
<span class="material-symbols-outlined text-[20px] text-[#FFB81C] mr-2">search</span>
<input class="w-full bg-transparent border-0 p-0 text-[14px] font-semibold text-[#7A3E00] focus:ring-0 focus:outline-none" placeholder="Cari di Zelva Shop..." type="text" value="sepatu lari">
<button aria-label="Hapus kata kunci" class="w-5 h-5 rounded-full flex items-center justify-center bg-[#FFEADD] text-[#7A3E00] shrink-0 hover:bg-[#FFDCC4]">
<span class="material-symbols-outlined text-[14px]">close</span>
</button>
</div>
<!-- Actions: Cart & Filter Icon -->
<div class="flex items-center gap-1 shrink-0">
<a class="relative w-10 h-10 flex items-center justify-center text-[#7A3E00] rounded-full hover:bg-[#FFEADD] transition-colors" data-path="Zelva Shop - Keranjang Belanja &amp; Status Kosong" href="/halaman/keranjang">
<span class="material-symbols-outlined text-[24px]">shopping_cart</span>
<span class="absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#E67E00] text-white font-bold text-[10px] rounded-full flex items-center justify-center leading-none shadow-sm">3</span>
</a>
<button aria-label="Buka Filter" class="w-10 h-10 rounded-full bg-[#FFB81C] text-[#7A3E00] flex items-center justify-center shadow-sm hover:brightness-95 active:scale-95 transition-all" id="headerFilterBtn">
<span class="material-symbols-outlined text-[20px]">tune</span>
</button>
</div>
</div></header><main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-[#FFF8E1] zv-shift-pad"><div class="flex flex-col w-full relative">
<!-- Delivery Location Header -->
<section class="px-4 pt-2.5 pb-2 flex items-center justify-between text-[12px] bg-[#FFF8E1]">
<div class="flex items-center gap-1.5 text-[#7A3E00] truncate">
<span class="material-symbols-outlined text-[#E67E00] text-[18px] shrink-0">location_on</span>
<span class="text-[#837560]">Dikirim ke:</span>
<span class="font-bold text-[#2F1400] truncate">Pancoran, Jakarta Selatan</span>
<span class="material-symbols-outlined text-[#837560] text-[16px] shrink-0">expand_more</span>
</div>
<span class="text-[#837560] font-medium text-[11px] shrink-0">84 Produk</span>
</section>
<!-- Filter Chips Horizontal Scroll --> <section class="py-1 bg-[#FFF8E1] border-b border-[#FFE0B2]/50"> <div class="flex items-center gap-2 overflow-x-auto px-4 no-scrollbar py-1"> <!-- Filter (4) Main Badge Button -->
<button class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold text-[12px] shrink-0 shadow-sm active:scale-95 transition-transform" id="openFilterBtn">
<span class="material-symbols-outlined text-[17px]">filter_list</span>
<span>Filter (4)</span>
</button>
<!-- Filter Chip: Kategori: Olahraga -->
<div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FFF3D6] text-[#7A3E00] font-semibold text-[12px] border border-[#FFE0B2] shrink-0 shadow-xs">
<span>Kategori: Olahraga</span>
<button aria-label="Hapus filter kategori" class="flex items-center text-[#7A3E00] hover:opacity-75">
<span class="material-symbols-outlined text-[15px]">close</span>
</button>
</div>
<!-- Filter Chip: Rating 4.5+ -->
<div class="flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#FFF3D6] text-[#7A3E00] font-semibold text-[12px] border border-[#FFE0B2] shrink-0 shadow-xs">
<span class="material-symbols-outlined text-[#E67E00] text-[15px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span>Rating 4.5+</span>
<button aria-label="Hapus filter rating" class="flex items-center text-[#7A3E00] hover:opacity-75 ml-0.5">
<span class="material-symbols-outlined text-[15px]">close</span>
</button>
</div>
<!-- Filter Chip: Jabodetabek -->
<div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FFF3D6] text-[#7A3E00] font-semibold text-[12px] border border-[#FFE0B2] shrink-0 shadow-xs">
<span>Jabodetabek</span>
<button aria-label="Hapus filter lokasi" class="flex items-center text-[#7A3E00] hover:opacity-75">
<span class="material-symbols-outlined text-[15px]">close</span>
</button>
</div>
<!-- Filter Chip: Baru -->
<div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FFF3D6] text-[#7A3E00] font-semibold text-[12px] border border-[#FFE0B2] shrink-0 shadow-xs">
<span>Baru</span>
<button aria-label="Hapus filter baru" class="flex items-center text-[#7A3E00] hover:opacity-75">
<span class="material-symbols-outlined text-[15px]">close</span>
</button>
</div>
</div>
</section>
<!-- Product Cards Grid (Listing Behind / Underneath Drawer) -->
<section class="px-3.5 py-2 grid grid-cols-2 gap-3 mb-28">
<!-- Product Card 1 -->
<div class="bg-white rounded-2xl p-2.5 flex flex-col justify-between border border-[#FFE0B2] shadow-sm relative">
<div>
<div class="relative w-full aspect-square rounded-xl overflow-hidden bg-[#FFF9F2] mb-2">
<img alt="Aura Velocity Pro Running Shoes" class="w-full h-full object-cover" src="/assets/products/velocity-pro.png">
<span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#FFB81C] text-[#7A3E00] font-bold text-[10px] tracking-wide shadow-xs">Instan 2 Jam</span>
<button aria-label="Favoritkan" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center text-[#ba1a1a] shadow-xs">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
</button>
</div>
<div class="flex items-center gap-1 text-[#E67E00] mb-1">
<span class="material-symbols-outlined text-[14px]">verified</span>
<span class="font-bold text-[10px] tracking-wide text-[#7A3E00]">OFFICIAL STORE</span>
</div>
<h2 class="font-body-md text-[#2F1400] font-semibold text-[13px] line-clamp-2 leading-snug mb-1">
Aura Velocity Pro Speed Light Running Shoes
</h2>
<div class="flex items-baseline gap-1.5 mb-1.5">
<span class="font-price-md text-[#E67E00] font-extrabold text-[15px]">Rp 649.000</span>
<span class="text-[11px] text-[#837560] line-through">Rp 899.000</span>
</div>
<div class="flex items-center gap-1 text-[#837560] text-[11px] mb-2">
<span class="material-symbols-outlined text-[#FFB81C] text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-[#2F1400]">4.9</span>
<span>•</span>
<span>1.2rb terjual</span>
</div>
</div>
<div>
<div class="flex items-center justify-between pb-2 text-[10px] text-[#837560]">
<span class="flex items-center gap-0.5 truncate"><span class="material-symbols-outlined text-[12px] text-[#E67E00]">location_on</span> Jakarta Barat</span>
<span class="bg-[#FFF3D6] text-[#7A3E00] font-bold px-1.5 py-0.5 rounded">Bebas Ongkir</span>
</div>
<button class="w-full py-1.5 rounded-lg bg-[#FFB81C] hover:bg-[#fcae07] text-[#7A3E00] font-bold text-[12px] flex items-center justify-center gap-1 transition-colors active:scale-98 shadow-xs">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
<!-- Product Card 2 -->
<div class="bg-white rounded-2xl p-2.5 flex flex-col justify-between border border-[#FFE0B2] shadow-sm relative">
<div>
<div class="relative w-full aspect-square rounded-xl overflow-hidden bg-[#FFF9F2] mb-2">
<img alt="Headphone Wireless ANC" class="w-full h-full object-cover" src="/assets/products/stealth-nitro.png">
<span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#FF8F00] text-white font-bold text-[10px] tracking-wide shadow-xs">Bebas Ongkir</span>
<button aria-label="Favoritkan" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center text-[#837560] shadow-xs">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="flex items-center gap-1 text-[#E67E00] mb-1">
<span class="material-symbols-outlined text-[14px]">local_shipping</span>
<span class="font-bold text-[10px] tracking-wide text-[#7A3E00]">KIRIM CEPAT</span>
</div>
<h2 class="font-body-md text-[#2F1400] font-semibold text-[13px] line-clamp-2 leading-snug mb-1">
Volt Zoom Nitro Racer Carbon Cushioning
</h2>
<div class="flex items-baseline gap-1.5 mb-1.5">
<span class="font-price-md text-[#E67E00] font-extrabold text-[15px]">Rp 789.000</span>
</div>
<div class="flex items-center gap-1 text-[#837560] text-[11px] mb-2">
<span class="material-symbols-outlined text-[#FFB81C] text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-[#2F1400]">4.8</span>
<span>•</span>
<span>890 terjual</span>
</div>
</div>
<div>
<div class="flex items-center justify-between pb-2 text-[10px] text-[#837560]">
<span class="flex items-center gap-0.5 truncate"><span class="material-symbols-outlined text-[12px] text-[#E67E00]">location_on</span> Tangerang</span>
<span class="bg-[#FFF3D6] text-[#7A3E00] font-bold px-1.5 py-0.5 rounded">Instan 2 Jam</span>
</div>
<button class="w-full py-1.5 rounded-lg bg-[#FFB81C] hover:bg-[#fcae07] text-[#7A3E00] font-bold text-[12px] flex items-center justify-center gap-1 transition-colors active:scale-98 shadow-xs">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
<!-- Product Card 3 -->
<div class="bg-white rounded-2xl p-2.5 flex flex-col justify-between border border-[#FFE0B2] shadow-sm relative">
<div>
<div class="relative w-full aspect-square rounded-xl overflow-hidden bg-[#FFF9F2] mb-2">
<img alt="Terraflow Trail Blazer Running Shoes" class="w-full h-full object-cover" src="/assets/products/terraflow-trail.png">
<span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#FFB81C] text-[#7A3E00] font-bold text-[10px] tracking-wide shadow-xs">Instan 2 Jam</span>
<button aria-label="Favoritkan" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center text-[#837560] shadow-xs">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="flex items-center gap-1 text-[#E67E00] mb-1">
<span class="material-symbols-outlined text-[14px]">terrain</span>
<span class="font-bold text-[10px] tracking-wide text-[#7A3E00]">TRAIL RUN</span>
</div>
<h2 class="font-body-md text-[#2F1400] font-semibold text-[13px] line-clamp-2 leading-snug mb-1">
TerraFlow Mountain Trail Ripstop All-Terrain
</h2>
<div class="flex items-baseline gap-1.5 mb-1.5">
<span class="font-price-md text-[#E67E00] font-extrabold text-[15px]">Rp 525.000</span>
<span class="text-[11px] text-[#837560] line-through">Rp 699.000</span>
</div>
<div class="flex items-center gap-1 text-[#837560] text-[11px] mb-2">
<span class="material-symbols-outlined text-[#FFB81C] text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-[#2F1400]">4.7</span>
<span>•</span>
<span>430 terjual</span>
</div>
</div>
<div>
<div class="flex items-center justify-between pb-2 text-[10px] text-[#837560]">
<span class="flex items-center gap-0.5 truncate"><span class="material-symbols-outlined text-[12px] text-[#E67E00]">location_on</span> Bandung</span>
<span class="bg-[#FFF3D6] text-[#7A3E00] font-bold px-1.5 py-0.5 rounded">Bebas Ongkir</span>
</div>
<button class="w-full py-1.5 rounded-lg bg-[#FFB81C] hover:bg-[#fcae07] text-[#7A3E00] font-bold text-[12px] flex items-center justify-center gap-1 transition-colors active:scale-98 shadow-xs">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
<!-- Product Card 4 -->
<div class="bg-white rounded-2xl p-2.5 flex flex-col justify-between border border-[#FFE0B2] shadow-sm relative">
<div>
<div class="relative w-full aspect-square rounded-xl overflow-hidden bg-[#FFF9F2] mb-2">
<img alt="Aura Solar Marathon Racing Shoes" class="w-full h-full object-cover" src="/assets/products/aura-solar.png">
<span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#FF8F00] text-white font-bold text-[10px] tracking-wide shadow-xs">Bebas Ongkir</span>
<button aria-label="Favoritkan" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center text-[#837560] shadow-xs">
<span class="material-symbols-outlined text-[16px]">favorite</span>
</button>
</div>
<div class="flex items-center gap-1 text-[#E67E00] mb-1">
<span class="material-symbols-outlined text-[14px]">military_tech</span>
<span class="font-bold text-[10px] tracking-wide text-[#7A3E00]">MARATHON GRADE</span>
</div>
<h2 class="font-body-md text-[#2F1400] font-semibold text-[13px] line-clamp-2 leading-snug mb-1">
Aura Solar Pro Elite Featherweight Peach Orange
</h2>
<div class="flex items-baseline gap-1.5 mb-1.5">
<span class="font-price-md text-[#E67E00] font-extrabold text-[15px]">Rp 1.120.000</span>
</div>
<div class="flex items-center gap-1 text-[#837560] text-[11px] mb-2">
<span class="material-symbols-outlined text-[#FFB81C] text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-[#2F1400]">4.9</span>
<span>•</span>
<span>2.1rb terjual</span>
</div>
</div>
<div>
<div class="flex items-center justify-between pb-2 text-[10px] text-[#837560]">
<span class="flex items-center gap-0.5 truncate"><span class="material-symbols-outlined text-[12px] text-[#E67E00]">location_on</span> Jakarta Selatan</span>
<span class="bg-[#FFF3D6] text-[#7A3E00] font-bold px-1.5 py-0.5 rounded">Instan 2 Jam</span>
</div>
<button class="w-full py-1.5 rounded-lg bg-[#FFB81C] hover:bg-[#fcae07] text-[#7A3E00] font-bold text-[12px] flex items-center justify-center gap-1 transition-colors active:scale-98 shadow-xs">
<span class="material-symbols-outlined text-[15px]">add</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</section>
<!-- ======================================================== -->
<!-- MOBILE SLIDE-IN BOTTOM SHEET FILTER PANEL OVERLAY        -->
<!-- Complete Zelva Shop Warm Palette - ZERO Green            -->
<!-- ======================================================== -->
<div class="fixed inset-0 z-50 flex flex-col justify-end transition-opacity duration-300" id="filterModalContainer">
<!-- Dimmed Semi-transparent Backdrop Overlay -->
<div class="fixed inset-0 bg-[#2F1400]/60 backdrop-blur-[2px] transition-opacity" id="filterBackdrop"></div>
<!-- Slide-In Drawer Sheet -->
<div class="relative w-full max-h-[88vh] bg-white rounded-t-3xl shadow-[0_-8px_32px_rgba(47,20,0,0.22)] flex flex-col overflow-hidden z-10 border-t border-[#FFE0B2]">
<!-- Drawer Handle & Header -->
<div class="pt-3 pb-2.5 px-4 flex flex-col items-center bg-white shrink-0 border-b border-[#FFEADD]">
<!-- Rounded Pill Drag Bar Indicator -->
<div class="w-12 h-1.5 rounded-full bg-[#D5C4AC] mb-3"></div>
<div class="w-full flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#7A3E00] text-[22px]">tune</span>
<h3 class="font-headline-sm text-[18px] text-[#2F1400] font-bold">Filter &amp; Urutkan</h3>
</div>
<button class="font-bold text-[13px] text-[#7A3E00] py-1 px-3 rounded-full hover:bg-[#FFF3D6] transition-colors" id="resetFilterBtn">
Reset
</button>
</div>
</div>
<!-- Scrollable Filter Options Body -->
<div class="flex-1 overflow-y-auto px-4 py-3 flex flex-col gap-5 no-scrollbar">
<!-- 1. Urutkan Section -->
<div class="flex flex-col gap-2">
<span class="text-[14px] text-[#2F1400] font-bold">Urutkan</span>
<div class="grid grid-cols-2 gap-2 pt-0.5">
<button class="py-2.5 px-3 rounded-xl bg-[#FFF3D6] border-2 border-[#FFB81C] text-[#7A3E00] font-bold text-[12px] flex items-center justify-between">
<span>Paling Sesuai</span>
<span class="material-symbols-outlined text-[16px] text-[#7A3E00]">check_circle</span>
</button>
<button class="py-2.5 px-3 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[12px] flex items-center justify-between">
<span>Terlaris</span>
</button>
<button class="py-2.5 px-3 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[12px] flex items-center justify-between">
<span>Terbaru</span>
</button>
<button class="py-2.5 px-3 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[12px] flex items-center justify-between">
<span>Harga Terendah</span>
</button>
</div>
</div>
<!-- 2. Kategori Section -->
<div class="flex flex-col gap-2">
<span class="text-[14px] text-[#2F1400] font-bold">Kategori</span>
<div class="flex flex-col gap-2 pt-0.5">
<label class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFF9F2] border border-[#FFE0B2] cursor-pointer">
<span class="text-[13px] text-[#2F1400] font-semibold">Sepatu Lari Pria</span>
<div class="w-5 h-5 rounded-md bg-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-xs">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
</label>
<label class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFF9F2] border border-[#FFE0B2] cursor-pointer">
<span class="text-[13px] text-[#2F1400] font-semibold">Sepatu Lari Wanita</span>
<div class="w-5 h-5 rounded-md bg-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-xs">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
</label>
<label class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFF9F2] border border-[#FFE0B2]/60 cursor-pointer">
<span class="text-[13px] text-[#514533] font-medium">Trail &amp; Outdoor Running</span>
<div class="w-5 h-5 rounded-md border-2 border-[#D5C4AC] bg-white flex items-center justify-center"></div>
</label>
</div>
</div>
<!-- 3. Rentang Harga Section -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="text-[14px] text-[#2F1400] font-bold">Rentang Harga (Rp)</span>
<span class="text-[12px] text-[#837560]">Jabodetabek</span>
</div>
<div class="grid grid-cols-2 gap-2 pt-0.5">
<div class="bg-[#FFF9F2] border border-[#FFE0B2] rounded-xl px-3 py-2 flex flex-col">
<span class="text-[11px] text-[#837560]">Minimum</span>
<span class="font-bold text-[14px] text-[#2F1400]">Rp 300.000</span>
</div>
<div class="bg-[#FFF9F2] border border-[#FFE0B2] rounded-xl px-3 py-2 flex flex-col">
<span class="text-[11px] text-[#837560]">Maksimum</span>
<span class="font-bold text-[14px] text-[#2F1400]">Rp 700.000</span>
</div>
</div>
<!-- Slider Range Visual -->
<div class="px-1 py-1">
<div class="w-full bg-[#FFEADD] h-2 rounded-full relative">
<div class="absolute left-[20%] right-[30%] bg-[#FFB81C] h-2 rounded-full"></div>
<div class="absolute left-[20%] -top-1.5 w-5 h-5 rounded-full bg-white border-2 border-[#FFB81C] shadow-sm"></div>
<div class="absolute right-[30%] -top-1.5 w-5 h-5 rounded-full bg-white border-2 border-[#FFB81C] shadow-sm"></div>
</div>
</div>
<!-- Quick Price Pills -->
<div class="flex items-center gap-2 pt-1 overflow-x-auto no-scrollbar">
<span class="text-[12px] px-3 py-1.5 rounded-full bg-[#FFF8E1] border border-[#FFE0B2] text-[#7A3E00] font-medium shrink-0 cursor-pointer">&lt; Rp300rb</span>
<span class="text-[12px] px-3 py-1.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-extrabold shrink-0 cursor-pointer shadow-xs">Rp300rb - Rp700rb</span>
<span class="text-[12px] px-3 py-1.5 rounded-full bg-[#FFF8E1] border border-[#FFE0B2] text-[#7A3E00] font-medium shrink-0 cursor-pointer">&gt; Rp700rb</span>
</div>
</div>
<!-- 4. Ukuran Sepatu (EU) Section -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="text-[14px] text-[#2F1400] font-bold">Ukuran Sepatu (EU)</span>
<span class="text-[11px] text-[#E67E00] font-bold">2 Dipilih</span>
</div>
<div class="flex flex-wrap gap-2 pt-0.5">
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">38</button>
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">39</button>
<button class="w-10 h-10 rounded-xl bg-[#FFB81C] border-2 border-[#FF8F00] text-[#7A3E00] font-extrabold text-[13px] shadow-xs">40</button>
<button class="w-10 h-10 rounded-xl bg-[#FFB81C] border-2 border-[#FF8F00] text-[#7A3E00] font-extrabold text-[13px] shadow-xs">41</button>
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">42</button>
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">43</button>
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">44</button>
<button class="w-10 h-10 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] text-[#514533] font-semibold text-[13px]">45</button>
</div>
</div>
<!-- 5. Opsi Pengiriman Section -->
<div class="flex flex-col gap-2 pb-2">
<span class="text-[14px] text-[#2F1400] font-bold">Opsi Pengiriman Cepat</span>
<div class="flex flex-col gap-2 pt-0.5">
<label class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFF9F2] border border-[#FFE0B2] cursor-pointer">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[#E67E00] text-[20px]">electric_bolt</span>
<span class="text-[13px] text-[#2F1400] font-semibold">Instan 2 Jam Tiba</span>
</div>
<div class="w-5 h-5 rounded-md bg-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-xs">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
</label>
<label class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFF9F2] border border-[#FFE0B2] cursor-pointer">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[#E67E00] text-[20px]">local_shipping</span>
<span class="text-[13px] text-[#2F1400] font-semibold">Bebas Ongkir Seluruh Indonesia</span>
</div>
<div class="w-5 h-5 rounded-md bg-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-xs">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
</label>
</div>
</div>
</div>
<!-- Sticky Bottom Action Bar -->
<div class="p-4 bg-white shrink-0 border-t border-[#FFEADD] shadow-[0_-4px_16px_rgba(47,20,0,0.06)] flex items-center gap-3">
<button aria-label="Tutup Filter" class="w-12 h-12 rounded-xl bg-[#FFF8E1] border border-[#FFE0B2] flex items-center justify-center text-[#7A3E00] shrink-0 hover:bg-[#FFEADD] transition-colors" id="closeFilterBtn">
<span class="material-symbols-outlined text-[22px]">close</span>
</button>
<!-- Primary CTA "Terapkan Filter (84 Produk)" in Golden Yellow #FFB81C and Dark Brown #7A3E00 text -->
<button class="flex-1 h-12 rounded-xl bg-[#FFB81C] hover:bg-[#fcae07] text-[#7A3E00] font-bold text-[14px] flex items-center justify-center gap-1.5 shadow-[0_4px_16px_rgba(255,184,28,0.45)] transition-transform active:scale-[0.98]" data-path="Zelva Shop - Katalog Produk Produk" id="applyFilterBtn">
<span>Terapkan Filter</span>
<span class="px-2 py-0.5 rounded-full bg-[#7A3E00]/15 text-[#7A3E00] text-[12px] font-extrabold">(84 Produk)</span>
</button>
</div>
</div>
</div>
</div>
<script>
  // Filter Bottom Sheet Interaction
  (function() {
    const modal = document.getElementById('filterModalContainer');
    const openBtn = document.getElementById('openFilterBtn');
    const headerFilterBtn = document.getElementById('headerFilterBtn');
    const closeBtn = document.getElementById('closeFilterBtn');
    const applyBtn = document.getElementById('applyFilterBtn');
    const backdrop = document.getElementById('filterBackdrop');
    const resetBtn = document.getElementById('resetFilterBtn');

    function closeModal() {
      if (modal) {
        modal.classList.add('opacity-0', 'pointer-events-none');
      }
    }

    function openModal() {
      if (modal) {
        modal.classList.remove('opacity-0', 'pointer-events-none');
      }
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);
    if (openBtn) openBtn.addEventListener('click', openModal);
    if (headerFilterBtn) headerFilterBtn.addEventListener('click', openModal);

    if (applyBtn) {
      applyBtn.addEventListener('click', function() {
        this.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin text-[#7A3E00]">rebaru</span> Memuat...';
        setTimeout(() => {
          this.innerHTML = '<span>Terapkan Filter</span> <span class="px-2 py-0.5 rounded-full bg-[#7A3E00]/15 text-[#7A3E00] text-[12px] font-extrabold">(84 Produk)</span>';
          closeModal();
        }, 300);
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function() {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-24 left-1/2 -translate-x-1/2 bg-[#4E2600] text-[#FFFEDE] px-4 py-2 rounded-full text-[13px] font-bold shadow-xl z-50 transition-all';
        toast.innerText = 'Filter telah direset';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 1800);
      });
    }
  })();
</script></main>

<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[88px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.004 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.256.592 4.456 1.716 6.396L3.2 28.8l6.544-1.716A12.74 12.74 0 0 0 16.004 28.8c7.06 0 12.8-5.74 12.8-12.8s-5.74-12.8-12.8-12.8zm0 23.448a10.61 10.61 0 0 1-5.412-1.48l-.388-.232-3.884 1.02 1.036-3.788-.252-.4a10.608 10.608 0 0 1-1.632-5.668c0-5.868 4.776-10.644 10.644-10.644 5.868 0 10.644 4.776 10.644 10.644 0 5.868-4.776 10.644-10.644 10.644zm5.836-7.972c-.32-.16-1.892-.932-2.184-1.04-.292-.108-.504-.16-.716.16-.212.32-.824 1.04-1.012 1.252-.188.212-.372.24-.692.08-.32-.16-1.352-.496-2.576-1.588-.952-.848-1.596-1.896-1.784-2.216-.188-.32-.02-.492.14-.652.144-.144.32-.372.48-.56.16-.188.212-.32.32-.532.108-.212.052-.4-.028-.56-.08-.16-.716-1.728-.984-2.368-.26-.624-.524-.54-.716-.548-.188-.008-.4-.012-.612-.012-.212 0-.56.08-.852.4-.292.32-1.116 1.092-1.116 2.66s1.144 3.084 1.304 3.296c.16.212 2.248 3.432 5.448 4.812.76.328 1.356.524 1.82.672.764.244 1.46.208 2.008.128.612-.092 1.892-.772 2.156-1.52.268-.748.268-1.388.188-1.52-.08-.132-.292-.212-.612-.372z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>