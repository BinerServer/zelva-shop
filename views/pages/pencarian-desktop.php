<?php
// Zelva Shop — Hasil Pencarian (Desktop) (/halaman/pencarian-desktop)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Rubik:wght@500;600;700;800&amp;family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">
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
          "headline-md": ["Rubik"],
          "price-md": ["Rubik"],
          "body-lg": ["Plus Jakarta Sans"],
          "price-lg": ["Rubik"],
          "label-sm": ["Plus Jakarta Sans"],
          "headline-lg": ["Rubik"],
          "headline-lg-mobile": ["Rubik"],
          "headline-xl-mobile": ["Rubik"],
          "label-md": ["Plus Jakarta Sans"],
          "headline-xl": ["Rubik"],
          "body-md": ["Plus Jakarta Sans"],
          "body-sm": ["Plus Jakarta Sans"],
          "headline-sm": ["Rubik"]
        },
        "fontSize": {
          "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
          "price-md": ["18px", { "lineHeight": "24px", "fontWeight": "700" }],
          "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
          "price-lg": ["24px", { "lineHeight": "28px", "fontWeight": "700" }],
          "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }],
          "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "600" }],
          "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
          "headline-xl-mobile": ["30px", { "lineHeight": "38px", "fontWeight": "700" }],
          "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
          "headline-xl": ["40px", { "lineHeight": "48px", "fontWeight": "700" }],
          "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
          "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
          "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "600" }]
        }
      }
    }
  }
</script><style id="zv-mobile-fix">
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
</head><body class="bg-surface font-body-md text-on-surface antialiased"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin zv-header-inner flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg min-w-0 zv-header-row"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a class="flex items-center gap-space-sm shrink-0 cursor-pointer" data-path="marketplace-storefront" href="/"><div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#FF8F00] to-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-sm"><span class="material-symbols-outlined text-[24px]">shopping_bag</span></div><span class="font-headline-sm text-headline-sm text-[#7A3E00] font-['Rubik'] font-bold">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-[#FF8F00] text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-[#7A3E00] font-bold">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative min-w-0"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full min-w-0 bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari sepatu lari, pakaian olahraga, perlengkapan di Zelva Shop..." type="text"><button class="bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white font-label-md text-label-md font-bold px-space-md py-space-xs rounded-full transition-colors shrink-0 shadow-sm">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-[#7A3E00] transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-[#FF8F00] rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-[#7A3E00] transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" class="relative p-space-xs text-on-surface-variant hover:text-[#7A3E00] transition-colors cursor-pointer" data-path="keranjang-belanja" href="/halaman/keranjang"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-[#FF8F00] text-white font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center font-bold shadow-sm">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-[#7A3E00] font-semibold">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div></div></header><main class="w-full pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<!-- Container for Entire Search Experience -->
<div class="max-w-7xl mx-auto w-full px-margin pb-space-xl flex flex-col gap-space-lg">
<!-- Top Breadcrumb & Active Search Notification Bar -->
<div class="pt-space-md flex flex-col gap-space-xs">
<nav class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant"><a class="hover:text-[#7A3E00] transition-colors" data-path="marketplace-storefront" href="/">Beranda</a><span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span><a class="hover:text-[#7A3E00] transition-colors" data-path="katalog-produk" href="/halaman/katalog">Katalog Produk</a><span class="material-symbols-outlined text-body-sm text-outline">chevron_right</span><span class="font-label-md text-label-md text-[#7A3E00] font-bold">“sepatu lari”</span></nav>
<!-- Headline + Meta Counter -->
<div class="flex flex-wrap items-baseline justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-md text-headline-md text-[#7A3E00]">Hasil Pencarian untuk “sepatu lari”</h1>
<span class="bg-[#FFF3D6] text-[#7A3E00] font-label-sm text-label-sm px-space-sm py-0.5 rounded-full font-bold">
            Menampilkan 1 - 16 dari 84 Produk
          </span>
</div>
<div class="flex items-center gap-space-xs text-[#7A3E00] font-label-md text-label-md cursor-pointer hover:underline">
<span class="material-symbols-outlined text-[#FF8F00] text-body-md">verified_user</span>
<span class="font-semibold">100% Produk Original &amp; Garansi 7 Hari</span>
</div>
</div>
</div>
<!-- Active Filters Bar -->
<div class="flex flex-wrap items-center gap-space-xs bg-[#FFF3D6]/70 p-space-sm rounded-xl border border-[#FFE8B6]">
<span class="font-label-sm text-label-sm text-[#7A3E00] font-bold px-space-xs">Filter Aktif:</span>
<div class="flex items-center gap-1.5 bg-[#FFF3D6] text-[#7A3E00] border border-[#FFE8B6] px-space-sm py-1 rounded-full shadow-sm font-label-sm text-label-sm font-semibold">
<span>Kategori: Sepatu Olahraga</span>
<button aria-label="Hapus filter kategori" class="material-symbols-outlined text-[16px] text-[#FF8F00] hover:text-error transition-colors">close</button>
</div>
<div class="flex items-center gap-1.5 bg-[#FFF3D6] text-[#7A3E00] border border-[#FFE8B6] px-space-sm py-1 rounded-full shadow-sm font-label-sm text-label-sm font-semibold">
<span>Rating: 4.5+</span>
<button aria-label="Hapus filter rating" class="material-symbols-outlined text-[16px] text-[#FF8F00] hover:text-error transition-colors">close</button>
</div>
<div class="flex items-center gap-1.5 bg-[#FFF3D6] text-[#7A3E00] border border-[#FFE8B6] px-space-sm py-1 rounded-full shadow-sm font-label-sm text-label-sm font-semibold">
<span>Lokasi: Jabodetabek</span>
<button aria-label="Hapus filter lokasi" class="material-symbols-outlined text-[16px] text-[#FF8F00] hover:text-error transition-colors">close</button>
</div>
<div class="flex items-center gap-1.5 bg-[#FFF3D6] text-[#7A3E00] border border-[#FFE8B6] px-space-sm py-1 rounded-full shadow-sm font-label-sm text-label-sm font-semibold">
<span>Kondisi: Baru</span>
<button aria-label="Hapus filter kondisi" class="material-symbols-outlined text-[16px] text-[#FF8F00] hover:text-error transition-colors">close</button>
</div>
<a class="text-[#7A3E00] hover:text-[#FF8F00] font-label-sm text-label-sm px-space-sm py-1 font-bold transition-colors underline ml-auto cursor-pointer" data-path="katalog-produk" href="/halaman/katalog">Reset Semua Filter</a>
</div>
<!-- Main Content Layout (Sidebar + Results Grid) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT SIDEBAR: FILTERS -->
<aside class="lg:col-span-3 flex flex-col gap-space-md bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-[#FFE8B6]/50">
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container-high">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[#FF8F00] text-body-lg">tune</span>
<span class="font-headline-sm text-headline-sm text-[#7A3E00]">Filter Zelva Shop</span>
</div>
<a class="font-label-sm text-label-sm text-[#7A3E00] font-semibold cursor-pointer hover:underline" data-path="katalog-produk" href="/halaman/katalog">Reset</a>
</div>
<!-- Filter 1: Kategori Terkait -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Kategori Terkait</span>
<div class="flex flex-col gap-1.5 font-body-sm text-body-sm text-on-surface-variant">
<label class="flex items-center justify-between cursor-pointer hover:text-[#7A3E00] transition-colors">
<span class="flex items-center gap-2">
<input checked="" class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span class="font-medium text-[#7A3E00]">Sepatu Lari Pria</span>
</span>
<span class="font-label-sm text-label-sm text-outline">42</span>
</label>
<label class="flex items-center justify-between cursor-pointer hover:text-[#7A3E00] transition-colors">
<span class="flex items-center gap-2">
<input checked="" class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span class="font-medium text-[#7A3E00]">Sepatu Lari Wanita</span>
</span>
<span class="font-label-sm text-outline">28</span>
</label>
<label class="flex items-center justify-between cursor-pointer hover:text-[#7A3E00] transition-colors">
<span class="flex items-center gap-2">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>Sepatu Trail &amp; Outdoor</span>
</span>
<span class="font-label-sm text-outline">14</span>
</label>
</div>
</div>
<div class="h-px bg-surface-container-high w-full"></div>
<!-- Filter 2: Rentang Harga -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Rentang Harga (Rp)</span>
<div class="grid grid-cols-2 gap-2 mt-1">
<div class="bg-surface-container-low px-space-sm py-1.5 rounded-lg flex flex-col border border-[#FFE8B6]">
<span class="font-label-sm text-[10px] text-outline">Harga Terendah</span>
<input class="bg-transparent font-label-md text-label-md text-[#7A3E00] font-semibold focus:outline-none w-full" type="text" value="150.000">
</div>
<div class="bg-surface-container-low px-space-sm py-1.5 rounded-lg flex flex-col border border-[#FFE8B6]">
<span class="font-label-sm text-[10px] text-outline">Harga Tertinggi</span>
<input class="bg-transparent font-label-md text-label-md text-[#7A3E00] font-semibold focus:outline-none w-full" type="text" value="1.500.000">
</div>
</div>
<!-- Quick Price Chips -->
<div class="flex flex-wrap gap-1.5 pt-1">
<button class="bg-surface-container-low hover:bg-[#FFF3D6] font-label-sm text-[11px] text-[#7A3E00] px-2.5 py-1 rounded-full transition-colors border border-surface-container-high">&lt; Rp300rb</button>
<button class="bg-[#FFB81C] font-label-sm text-[11px] text-[#7A3E00] font-bold px-2.5 py-1 rounded-full transition-colors shadow-sm">Rp300rb - Rp700rb</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] font-label-sm text-[11px] text-[#7A3E00] px-2.5 py-1 rounded-full transition-colors border border-surface-container-high">&gt; Rp700rb</button>
</div>
</div>
<div class="h-px bg-surface-container-high w-full"></div>
<!-- Filter 3: Ukuran Sepatu (Size Chips) -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Ukuran Sepatu (EU)</span>
<span class="font-label-sm text-[11px] text-[#FF8F00] font-bold cursor-pointer hover:underline">Panduan</span>
</div>
<div class="grid grid-cols-4 gap-1.5 pt-1">
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">38</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">39</button>
<button class="bg-[#FFB81C] text-[#7A3E00] font-bold font-label-sm text-label-sm py-1.5 rounded-lg text-center shadow-sm">40</button>
<button class="bg-[#FFB81C] text-[#7A3E00] font-bold font-label-sm text-label-sm py-1.5 rounded-lg text-center shadow-sm">41</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">42</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">43</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">44</button>
<button class="bg-surface-container-low hover:bg-[#FFF3D6] text-on-surface font-label-sm text-label-sm py-1.5 rounded-lg text-center transition-colors">45</button>
</div>
</div>
<div class="h-px bg-surface-container-high w-full"></div>
<!-- Filter 4: Brand / Merek -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Merek Produk</span>
<div class="flex flex-col gap-1.5 font-body-sm text-body-sm text-on-surface-variant">
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input checked="" class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span class="font-semibold text-[#7A3E00]">Zelva Motion</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>Ortuseight</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>Mills Athletic</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>910 Nineten</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>Specs Running</span>
</label>
</div>
</div>
<div class="h-px bg-surface-container-high w-full"></div>
<!-- Filter 5: Pengiriman & Lokasi -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Pengiriman &amp; Lokasi</span>
<div class="flex flex-col gap-1.5 font-body-sm text-body-sm text-on-surface-variant">
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input checked="" class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span class="flex items-center gap-1 font-label-sm text-label-sm text-[#7A3E00] font-semibold">
<span class="material-symbols-outlined text-[16px] text-[#FF8F00]">bolt</span>
                Instan 2 Jam (Jabodetabek)
              </span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input checked="" class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span class="flex items-center gap-1 font-semibold text-[#7A3E00]">
<span class="material-symbols-outlined text-[16px] text-[#FF8F00]">local_shipping</span>
                Bebas Ongkir Ekstra
              </span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="w-4 h-4 accent-[#FFB81C] text-[#FFB81C] rounded cursor-pointer focus:ring-[#FFB81C]" type="checkbox">
<span>Dikirim dari Jakarta</span>
</label>
</div>
</div>
<div class="h-px bg-surface-container-high w-full"></div>
<!-- Filter 6: Rating Pelanggan -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-[#7A3E00] font-bold">Rating Pelanggan</span>
<div class="flex flex-col gap-1 font-body-sm text-body-sm text-on-surface-variant">
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="accent-[#FFB81C]" name="rating-filter" type="radio">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[#FF8F00] text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-[#7A3E00]">4.8 ke atas</span>
</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input checked="" class="accent-[#FFB81C]" name="rating-filter" type="radio">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[#FF8F00] text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-[#7A3E00] font-bold">4.5 ke atas</span>
</span>
</label>
<label class="flex items-center gap-2 cursor-pointer hover:text-[#7A3E00]">
<input class="accent-[#FFB81C]" name="rating-filter" type="radio">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[#FF8F00] text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-[#7A3E00]">4.0 ke atas</span>
</span>
</label>
</div>
</div>
</aside>
<!-- RIGHT COLUMN: SORT BAR + PRODUCT GRID (4 COLS) + PAGINATION -->
<section class="lg:col-span-9 flex flex-col gap-space-md">
<!-- Top Sort Bar -->
<div class="bg-surface-container-lowest p-space-sm rounded-xl flex flex-wrap items-center justify-between gap-space-sm shadow-sm border border-[#FFE8B6]/50">
<div class="flex items-center gap-space-xs overflow-x-auto">
<span class="font-label-md text-label-md text-on-surface-variant whitespace-nowrap pl-space-xs font-medium">Urutkan:</span>
<button class="bg-[#FFB81C] text-[#7A3E00] font-label-md text-label-md font-bold px-space-md py-1.5 rounded-full flex items-center gap-1 shadow-sm border border-[#FFE082]">
<span>Paling Sesuai</span>
<span class="material-symbols-outlined text-body-sm text-[#7A3E00]">expand_more</span>
</button>
<button class="hover:bg-[#FFF3D6] text-on-surface hover:text-[#7A3E00] font-label-md text-label-md px-space-md py-1.5 rounded-full transition-colors">
              Terlaris
            </button>
<button class="hover:bg-[#FFF3D6] text-on-surface hover:text-[#7A3E00] font-label-md text-label-md px-space-md py-1.5 rounded-full transition-colors">
              Harga Terendah
            </button>
<button class="hover:bg-[#FFF3D6] text-on-surface hover:text-[#7A3E00] font-label-md text-label-md px-space-md py-1.5 rounded-full transition-colors">
              Harga Tertinggi
            </button>
<button class="hover:bg-[#FFF3D6] text-on-surface hover:text-[#7A3E00] font-label-md text-label-md px-space-md py-1.5 rounded-full transition-colors">
              Ulasan Terbanyak
            </button>
</div>
<div class="flex items-center gap-space-xs text-outline text-body-sm pr-space-xs">
<span class="material-symbols-outlined cursor-pointer text-[#FF8F00]">grid_view</span>
<span class="material-symbols-outlined cursor-pointer hover:text-[#7A3E00]">view_list</span>
</div>
</div>
<!-- 4-Column Product Grid -->
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-sm">
<!-- PRODUCT CARD 1 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img alt="Sepatu Lari Zelva AeroFlow Light Running Shoes Amber Sun" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIwEUjQjXjLkxJbubjkaUuaMMgOf9plmnnJBgPemqU3oH3ImoIcfGVlOmvusmsm2r8o_ex-KANZCdss1Je7MhXAf7fZn7trLEdwxDmwO5_51gnAQHTX0EWBSfLur0iFuci6bOySyDng39i80-Es5pDdpmJfvPlO6ycbuOmDvuATTnrx8D4gFpma_Lz4bMConZJUaHYKhtnW-fnaN8h9Sstkj4eQQO935tW6jihQY70">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                29% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">flash_on</span> Instan 2 Jam
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Zelva Motion • Jakarta</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">Zelva AeroFlow Light Running Shoes Amber Sun</h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 459.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 650.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="text-[11px] text-outline pl-0.5">(1.2rb)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 1.2rb</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 2 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img alt="Velocity Nitro Road Running Carbon Black Amber" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7ggi925HOY9BnmSw9Dao2tgpvmn_JOK3795NeT531cF6capsPSKqRR4GyEFGXg1B3y5_zMo3GutKIEI-pBmvNguqqZ-PsMH_cSp-mKHM-JkJyvSviAOhe9Pt-p7xqKhU898may43iN1UEfcqlkO3rbs00V1OrkNk1ru9RHs4oKS-BXxiXBhf86Q4Zm9MZu3oNaaIvGhtpxOwqvwkjA_sDuzfT0bdKJynbKsL1xxAJ">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                21% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">local_shipping</span> Bebas Ongkir
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Nitro Tech • Jakarta Barat</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  Velocity Nitro Road Running Carbon Black Amber
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 789.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 999.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.8</span>
<span class="text-[11px] text-outline pl-0.5">(410)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 850+</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 3 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img alt="Sepatu Lari Terraflow Trail" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="/assets/products/sepatu-putih-hijau.png">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                30% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">flash_on</span> Instan 2 Jam
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Terra Outdoors • Bogor</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  TerraGrip Mountain Trail Running Shoes Sunfire White
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 520.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 750.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="text-[11px] text-outline pl-0.5">(942)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 2.1rb</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 4 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img alt="Marathon Elite Pro Carbon Cushion Neon Coral Gold" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuVPHgzZ5RfwTGOhU75qWOz0JoL6zPCPnWFfmCpwuNz__JicslgNR8RO5xgE5nlUJqRbvuuwPAdD7H6fHHtw6O-1tELeUO4ZFqS-p0ldVM_oTyDDuHpcNShWjjvfSf6g5zsJv22GYtKLtubWvCv2dSQiei84YB1c80TTptVcctlseIT9megqcLtyNlkxtyqZB73PQbWhUmXex_f46JuqZES2arm7ZQjfoY6IvMEmRA">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                23% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#FFB81C] text-[#7A3E00] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold shadow-sm">
<span class="material-symbols-outlined text-[12px] text-[#7A3E00]">verified</span> Official Store
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Marathon Lab • Jakarta Selatan</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  Marathon Elite Pro Carbon Cushion Neon Coral Gold
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 1.150.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 1.500.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">5.0</span>
<span class="text-[11px] text-outline pl-0.5">(280)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 430</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 5 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A pair of stylish olive khaki and mint green lightweight running shoes placed on a minimal concrete pedestal with diffused natural sunlight studio lighting, showing side profile and sole cushion." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIwEUjQjXjLkxJbubjkaUuaMMgOf9plmnnJBgPemqU3oH3ImoIcfGVlOmvusmsm2r8o_ex-KANZCdss1Je7MhXAf7fZn7trLEdwxDmwO5_51gnAQHTX0EWBSfLur0iFuci6bOySyDng39i80-Es5pDdpmJfvPlO6ycbuOmDvuATTnrx8D4gFpma_Lz4bMConZJUaHYKhtnW-fnaN8h9Sstkj4eQQO935tW6jihQY70">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                22% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">flash_on</span> Instan 2 Jam
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Speed Athletic • Tangerang</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  HyperSpeed Breathable Daily Jogging Shoes Khaki Amber
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 389.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 499.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.8</span>
<span class="text-[11px] text-outline pl-0.5">(1.8rb)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 3.4rb</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 6 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Sepatu Lari Terraflow Trail" src="/assets/products/sepatu-putih-hijau.png">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                26% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">local_shipping</span> Bebas Ongkir
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">AirGlide Official • Jakarta Pusat</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  AirGlide SuperLight Athletic Sneaker White Gold
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 429.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 580.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.7</span>
<span class="text-[11px] text-outline pl-0.5">(320)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 950</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 7 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Rugged waterproof charcoal grey trail running shoes with deep green lugs and waterproof membrane details, high resolution studio footwear photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7ggi925HOY9BnmSw9Dao2tgpvmn_JOK3795NeT531cF6capsPSKqRR4GyEFGXg1B3y5_zMo3GutKIEI-pBmvNguqqZ-PsMH_cSp-mKHM-JkJyvSviAOhe9Pt-p7xqKhU898may43iN1UEfcqlkO3rbs00V1OrkNk1ru9RHs4oKS-BXxiXBhf86Q4Zm9MZu3oNaaIvGhtpxOwqvwkjA_sDuzfT0bdKJynbKsL1xxAJ">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                27% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">flash_on</span> Instan 2 Jam
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">Storm Gear • Bandung</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  StormChaser Waterproof Trail Running Shoes Charcoal
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 649.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 890.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="text-[11px] text-outline pl-0.5">(280)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 620</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
<!-- PRODUCT CARD 8 -->
<article class="bg-surface-container-lowest rounded-xl flex flex-col justify-between overflow-hidden shadow-sm hover:shadow-md transition-shadow group relative border border-[#FFE8B6]/40">
<div class="relative w-full aspect-square bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Chunky recovery running shoes with plush mint green foam midsole and breathable mesh upper, angled perspective in clean white backdrop studio." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuVPHgzZ5RfwTGOhU75qWOz0JoL6zPCPnWFfmCpwuNz__JicslgNR8RO5xgE5nlUJqRbvuuwPAdD7H6fHHtw6O-1tELeUO4ZFqS-p0ldVM_oTyDDuHpcNShWjjvfSf6g5zsJv22GYtKLtubWvCv2dSQiei84YB1c80TTptVcctlseIT9megqcLtyNlkxtyqZB73PQbWhUmXex_f46JuqZES2arm7ZQjfoY6IvMEmRA">
<!-- Badges -->
<span class="absolute top-2 left-2 bg-[#FF8F00] text-white font-label-sm text-label-sm px-2 py-0.5 rounded shadow-sm font-bold">
                23% OFF
              </span>
<span class="absolute bottom-2 left-2 bg-[#7A3E00]/90 backdrop-blur-sm text-[#FFB81C] font-label-sm text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-[12px] text-[#FFB81C]">local_shipping</span> Bebas Ongkir
              </span>
</div>
<div class="p-space-sm flex flex-col gap-1 flex-1 justify-between">
<div>
<span class="font-body-sm text-[11px] text-outline block">CloudSport • Jakarta Timur</span>
<h3 class="font-label-lg text-label-lg text-on-surface line-clamp-2 mt-0.5 group-hover:text-[#7A3E00] font-semibold transition-colors">
                  CloudFoam Max Cushioned Recovery Running Shoes Amber
                </h3>
</div>
<div class="pt-2 flex flex-col gap-1">
<div class="flex items-baseline gap-1.5">
<span class="font-headline-sm text-headline-sm text-[#E67E00] font-['Rubik'] font-bold">Rp 499.000</span>
<span class="font-body-sm text-[11px] text-outline line-through">Rp 650.000</span>
</div>
<div class="flex items-center justify-between text-body-sm text-on-surface-variant pt-1 border-t border-surface-container-high">
<div class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[#FF8F00] text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">4.9</span>
<span class="text-[11px] text-outline pl-0.5">(912)</span>
</div>
<span class="font-label-sm text-[11px] text-on-surface-variant">Terjual 1.8rb</span>
</div>
<button class="mt-2 w-full bg-[#FFB81C] hover:bg-[#FF8F00] hover:text-white text-[#7A3E00] font-bold font-label-md text-label-md py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>+ Keranjang</span>
</button>
</div>
</div>
</article>
</div>
<!-- Pagination Controls -->
<div class="flex items-center justify-center gap-space-xs pt-space-lg">
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-outline hover:bg-[#FFF3D6] transition-colors shadow-sm disabled:opacity-50" disabled="">
<span class="material-symbols-outlined text-body-md">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-[#FFB81C] text-[#7A3E00] font-bold font-label-md text-label-md shadow-sm border border-[#FFE082]">1</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-on-surface hover:bg-[#FFF3D6] hover:text-[#7A3E00] font-label-md text-label-md transition-colors shadow-sm">2</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-on-surface hover:bg-[#FFF3D6] hover:text-[#7A3E00] font-label-md text-label-md transition-colors shadow-sm">3</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-on-surface hover:bg-[#FFF3D6] hover:text-[#7A3E00] font-label-md text-label-md transition-colors shadow-sm">4</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-on-surface hover:bg-[#FFF3D6] hover:text-[#7A3E00] font-label-md text-label-md transition-colors shadow-sm">5</button>
<span class="w-8 text-center text-outline font-label-md text-label-md">...</span>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest text-on-surface hover:bg-[#FFF3D6] hover:text-[#7A3E00] font-label-md text-label-md transition-colors shadow-sm">6</button>
<button class="h-10 px-space-md rounded-lg flex items-center gap-1 bg-surface-container-lowest text-[#7A3E00] hover:bg-[#FFF3D6] font-label-md text-label-md font-bold transition-colors shadow-sm">
<span>Berikutnya</span>
<span class="material-symbols-outlined text-body-md">chevron_right</span>
</button>
</div>
</section>
</div>
</div>
<script>
    // Synchronize the App Shell's search input with "sepatu lari"
    document.addEventListener("DOMContentLoaded", function () {
      const headerInput = document.querySelector('header input[type="text"]');
      if (headerInput) {
        headerInput.value = "sepatu lari";
      }
    });
  </script>
</div></main><footer class="w-full bg-[#FFF5EB] pt-space-xl pb-space-lg mt-space-xl border-t border-[#FFE8B6]"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#FF8F00] to-[#FFB81C] flex items-center justify-center text-[#7A3E00] shadow-sm"><span class="material-symbols-outlined text-[20px]">shopping_bag</span></div><span class="font-headline-sm text-headline-sm font-['Rubik'] font-bold text-[#7A3E00]">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-[#7A3E00]/80">Destinasi utama belanja online terpercaya untuk sepatu lari, perlengkapan olahraga, dan gaya hidup aktif dengan jaminan 100% original.</p><div class="flex items-center gap-space-xs text-[#7A3E00] font-label-md text-label-md mt-space-sm font-bold"><span class="material-symbols-outlined text-[#FF8F00]">support_agent</span><span>Careline: 0800-1-ZELVA (93582)</span></div></div><div><span class="font-label-lg text-label-lg text-[#7A3E00] font-bold block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-[#7A3E00]"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-[#7A3E00] font-bold block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-[#7A3E00]"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg shadow-sm border border-[#FFE8B6]">SiCepat Ekspres</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-[#7A3E00] font-bold block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Produk Original atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-[#7A3E00] font-bold block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm shadow-sm border border-[#FFE8B6]"><span class="material-symbols-outlined text-[#FF8F00]">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-[#7A3E00] font-bold">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm shadow-sm border border-[#FFE8B6]"><span class="material-symbols-outlined text-[#FF8F00]">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-[#7A3E00] font-bold">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-[#FFE8B6] flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>

<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-[0_4px_12px_rgba(0,0,0,0.15)] flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>