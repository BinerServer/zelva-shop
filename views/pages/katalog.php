<?php
// Zelva Shop — Katalog Produk (/halaman/katalog)
// Layar export Google Stitch "TokoSegar" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#006b57","outline":"#6e7a75","tertiary-container":"#996200","surface-bright":"#f3fcf5","inverse-on-surface":"#eaf3ec","background":"#f3fcf5","on-secondary":"#ffffff","on-secondary-fixed":"#121e1c","surface-container":"#e7f0e9","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","on-primary":"#ffffff","primary-fixed":"#97f4d9","on-secondary-fixed-variant":"#3d4947","on-secondary-container":"#586562","inverse-surface":"#2a322e","on-error-container":"#93000a","on-tertiary-container":"#ffefdf","on-tertiary-fixed":"#2a1800","primary":"#00614f","on-surface":"#151d19","secondary-container":"#d5e3df","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-tertiary":"#ffffff","surface":"#f3fcf5","on-surface-variant":"#3e4945","on-primary-fixed-variant":"#005141","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#7bd7bd","surface-container-highest":"#dce5de","secondary":"#54615e","surface-container-lowest":"#ffffff","surface-variant":"#dce5de","on-background":"#151d19","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-container-low":"#edf6ef","primary-fixed-dim":"#7bd7bd","secondary-fixed-dim":"#bcc9c6","outline-variant":"#bdc9c4","primary-container":"#0e7c66","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script><style id="zelva-theme-override">:root { --primary: #FFB81C; --primary-dark: #7A3E00; --primary-orange: #E67E00; --cream-bg: #FFF8E1; } body, main, .bg-surface, .bg-surface-bright, .bg-surface-container-low { background-color: #FFF8E1 !important; } .text-on-surface, h1, h2, h3, h4, .font-headline-lg, .font-headline-md, .font-headline-sm { color: #7A3E00 !important; } .text-primary, .text-primary-container, .text-tertiary, span.text-primary, a.text-primary, .material-symbols-outlined.text-primary, .material-symbols-outlined.text-primary-container { color: #E67E00 !important; } .text-tertiary-fixed-dim { color: #E67E00 !important; } .bg-primary, .bg-primary-container, button.bg-primary-container, button.bg-primary { background-color: #FFB81C !important; color: #7A3E00 !important; } .bg-primary-fixed { background-color: #FFDEAA !important; color: #7A3E00 !important; } .text-on-primary-fixed { color: #7A3E00 !important; } .bg-secondary-fixed { background-color: #FFE0B2 !important; color: #7A3E00 !important; } .text-on-secondary-fixed { color: #7A3E00 !important; } .bg-surface-container-lowest { background-color: #FFFFFF !important; } .bg-surface-container { background-color: #FFF3D6 !important; } .bg-surface-container-high { background-color: #FFECC0 !important; } .bg-surface-container-highest { background-color: #FFE4A8 !important; } .bg-primary\/10 { background-color: #FFEBB8 !important; color: #7A3E00 !important; } .bg-primary\/5 { background-color: #FFF8E1 !important; } .border-primary-container, .border-primary { border-color: #FFB81C !important; } input[type="checkbox"], input[type="radio"], .accent-primary-container { accent-color: #FFB81C !important; } a.bg-surface-container-low, button.bg-surface-container-low { background-color: #FFB81C !important; color: #7A3E00 !important; font-weight: 700 !important; } a.bg-surface-container-low:hover, button.bg-surface-container-low:hover { background-color: #FFA700 !important; color: #7A3E00 !important; } .aspect-square span.bg-surface-container-lowest\/90 { background-color: #FFF8E1 !important; color: #7A3E00 !important; border: 1px solid #FFE082 !important; font-weight: 700 !important; }</style></head><body class="bg-surface font-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-28 max-w-7xl mx-auto px-margin flex flex-col justify-between py-space-sm"><div class="flex items-center gap-space-lg"><a href="/" class="flex items-center gap-space-sm shrink-0 cursor-pointer"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></a><div class="hidden lg:flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-primary text-body-md">location_on</span><span class="font-body-sm text-body-sm text-on-surface-variant">Dikirim ke:</span><span class="font-label-md text-label-md text-on-surface">Jakarta Selatan</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div><div class="flex-1 max-w-2xl relative"><div class="flex items-center bg-surface-container-low rounded-full px-space-md py-space-xs"><span class="material-symbols-outlined text-outline text-body-lg mr-space-sm">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline" placeholder="Cari sayur hidroponik, salmon segar, apel fuji..." type="text"><button class="bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md px-space-md py-space-xs rounded-full transition-colors shrink-0" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">Cari</button></div></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="Notifikasi" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><button aria-label="Favorit" class="p-space-xs text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">favorite</span></button><a aria-label="Keranjang Belanja" href="/halaman/keranjang" class="relative p-space-xs text-on-surface-variant hover:text-primary transition-colors inline-block"><span class="material-symbols-outlined">shopping_bag</span><span class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-5 h-5 rounded-full flex items-center justify-center" style="background-color: rgb(255, 143, 0); color: rgb(255, 255, 255);">3</span></a><div class="flex items-center gap-space-xs pl-space-sm border-l border-surface-container-high cursor-pointer"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><span class="hidden md:inline font-label-md text-label-md text-on-surface">Budi S.</span><span class="material-symbols-outlined text-on-surface-variant text-body-sm">expand_more</span></div></div></div><nav class="flex items-center gap-space-lg overflow-x-auto whitespace-nowrap py-space-xs" data-active-classes="text-primary font-bold"><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="marketplace-storefront" href="/halaman/katalog">Semua Kategori</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="flash-sale" href="/halaman/katalog">Flash Sale Diskon 70%</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="kategori-sayur" href="/halaman/katalog">Sayur Organik</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="kategori-buah" href="/halaman/katalog">Buah Segar</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="kategori-daging" href="/halaman/katalog">Daging &amp; Ayam</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="kategori-seafood" href="/halaman/katalog">Seafood</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="kebutuhan-dapur" href="/halaman/katalog">Kebutuhan Dapur</a><a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="mitra-tokosegar" href="#">Mitra TokoSegar</a></nav></div></header><main class="w-full pt-28 bg-surface"><div class="flex flex-col w-full">
<!-- Top Banner & Breadcrumb Context -->
<div class="w-full bg-surface-container-low py-space-md border-b border-surface-container-high/50" style="background-color: rgb(255, 243, 208); border-color: rgb(240, 220, 176);">
<div class="max-w-7xl mx-auto px-margin">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-body-sm font-body-sm text-on-surface-variant mb-space-sm">
<a class="hover:text-primary transition-colors" href="/">Beranda</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="/halaman/katalog">Belanja Segar</a>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="text-on-surface font-label-md">Katalog Produk &amp; Bahan Pangan</span>
</nav>
<!-- Page Header with Visual Metadata -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md pt-space-xs">
<div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm uppercase tracking-wider mb-space-xs" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[14px]" style="color: rgb(122, 62, 0);">eco</span>
            Garansi 100% Segar Subuh
          </div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Katalog Bahan Segar &amp; Kebutuhan Dapur</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt- space-xs max-w-3xl">
            Dipetik langsung subuh hari dari 120+ petani dan nelayan mitra pilihan Nusantara dengan jaminan mutu terbaik &amp; pendingin berstandar pangan higienis.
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
<span class="font-label-md text-on-surface">Halal &amp; Bebas Residu</span>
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
<span>Sayuran Organik</span>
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
<span class="font-label-lg text-on-surface">Kategori Bahan Pangan</span>
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">expand_less</span>
</div>
<div class="space-y-space-xs">
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface font-semibold">Sayuran &amp; Hidroponik</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm" style="background-color: rgb(255, 224, 130); color: rgb(122, 62, 0); font-weight: 700;">142</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Buah Segar Lokal &amp; Impor</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">88</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Daging Sapi &amp; Unggas</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">64</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Seafood &amp; Ikan Tangkap</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">52</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Bumbu Dapur &amp; Rempah</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">45</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Beras &amp; Sembako Pokok</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">38</span>
</label>
<label class="flex items-center justify-between p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer">
<span class="flex items-center gap-space-xs">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:ring-0" type="checkbox">
<span class="font-body-md text-on-surface">Susu, Telur &amp; Olahan</span>
</span>
<span class="font-label-sm text-outline px-1.5 py-0.5 rounded-full bg-surface-container text-body-sm">29</span>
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
<span class="font-label-lg text-on-surface block mb-space-sm">Asal Panen &amp; Pengiriman</span>
<div class="space-y-space-xs">
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Hub Terdekat (&lt; 5km)</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Petani Dataran Tinggi Lembang</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Perkebunan Batu Malang</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Pelelangan Nelayan Muara Baru</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Kemitraan Petani Brebes</span>
</label>
</div>
</div>
<!-- Filter Section 5: Sertifikasi & Jaminan -->
<div class="pt-space-sm">
<span class="font-label-lg text-on-surface block mb-space-sm">Sertifikasi &amp; Kecepatan</span>
<div class="space-y-space-xs">
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface font-semibold text-primary" style="color: rgb(122, 62, 0); font-weight: 700;">Organik Tersertifikasi</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Halal MUI Terdaftar</span>
</label>
<label class="flex items-center gap-space-xs p-1 rounded-lg hover:bg-surface-container-low cursor-pointer">
<input class="w-4 h-4 rounded text-primary-container accent-primary-container" type="checkbox">
<span class="font-body-md text-on-surface">Uji Bebas Residu Pestisida</span>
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
<option>Panen Terbaru</option>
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
<a href="/halaman/detail-produk" class="block w-full h-full" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;"><img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Close-up crisp photo of super ripe buttery Probolinggo avocado cut in half showing creamy yellow core and green outer layer, dewy droplets, resting on rustic burlap, natural morning garden sunlight with vibrant organic fresh produce feel." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsnrLucAe-iGNlOkaEofGaC4TO7-tI0IKSQQXsz5ZmRs_6jN-SRx7pkdSGFR1GAH5IjwO38qq_yZV0ltP9828G-gYCQxFaypZEyNHU5qbO6nJmNBYw_uwdKUHu4lt2pWK_Z8cm9tMneYLeAaFfNavEshkL0XKyvfx9cHEexxNMHlyP_BfGqg0iDOFUa-qV19oUArvvJeEn-u88LvtxY97LoJTtS1pdUm6JKdGQuWgc"></a>
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-35%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Petik Matang</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Probolinggo • Buah Lokal</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors"><a href="/halaman/detail-produk" class="hover:underline">Alpukat Mentega Super Probolinggo 1kg</a></h3>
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Premium fresh Australian Wagyu beef slice meltique arranged neatly on clean slate board, deep red marbling with delicate white fat ribbons, professional food styling with rosemary sprig, studio culinary lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqgNfVuoeORqplBvSjR-fuQVVWl1jDqrG7BQ0M3pe5bjmorBZQbAwqjgFCZ1lIQ7IJqNWObkdqvmiLlCMlxuHRK3Li_AK85RJDS8PqUGCRTyEPEeK9fduDB5qYHve6w48ayQ3pzxm9fKDYPKuMDYBg4R04vIcz-mpsg3Skhsl7dWVGcUCJ3fFmykgxA8fKD7SecWqHxowacPN2nMX2pCUdwEH6mcKre0AFqgEFJg8q">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-20%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Halal MUI</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Cold Chain Hub • Daging</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Daging Wagyu Slice Meltique 500gr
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
<span class="bg-secondary-fixed text-on-secondary-fixed text-[10px] font-bold px-1.5 py-0.5 rounded">Chilled</span>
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Pristine fresh Norwegian salmon fillet portion on crushed ice bed with lemon wedges and dill, bright vivid orange-pink flesh with glistening natural freshness, clean commercial supermarket lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCaeY88F3_9rgSGIG4H7DiWDsubEi6A0CDnRNH8yWG3OB9ZALNUWthDxwahFfMqoCcJT-Mtu88qayFbMukuKywtHubwxgHAIh97Vyndat5XOqLoGTY8MK6MHUgyaro84jrRqhvvCP60TOLTm2nxXZDwaTkTFbhfueEaxNoo3Fjii4YxPC_DAtqNnutvNlCi7tLY2kzttBAEXXQr-bJNuwSgOTsOPGMyZUlolWAhBzha">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-25%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Sashimi Grade</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Norwegia Impor • Seafood</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Salmon Fillet Norwegia Segar 250g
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Dense emerald green organic broccoli head freshly harvested with water droplets on a wooden harvest crate, bright Lembang highland farm background, crisp morning lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCroYtR__ECuBYzx4WTveRhxC6-xxk7OTXUNEyVQZegE2bPu8oWEiGiWsnrAzDox-FUxw2T_mglI0D9jaLxrzzuK_0c8OF3QrI43XylYTEXaj09OkzKzqgsnKAYleOpxBUY86aoYI_ys60kzp4BXJRJ0-BbXKLC2yeU8hffkHpn0PDEEA9L2e7BW__jc-N0K8OvsbZUcOJtdu5jbF67dc-LXkoE9PfAJFhuW6eGeLNJ">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-40%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Bebas Kimia</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Lembang • Sayur Organik</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Brokoli Hijau Organik Lembang 500gr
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
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Panen Subuh</span>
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Red Fuji apples stacked in woven market basket with glossy natural sheen, one apple sliced in half showing crisp juicy translucent interior, soft bright studio glow." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDALxQ-rKAA-vq9wO1024a9XHUD1a4Ofi_EBgRkNCpGYKOEy11PyJgydSQQnMr130RYBRV74dO0Ab6FslLbJABmWLLZKhOTZRjY7cRlhguMvwjjgC3vD4-B3oHIXlZ3au86JqcSvGw59-tzaUhJKGZmSxDgdZGrQgsFZWXR093j7xzkl442vGFUNGME3e6WkEytqiLyDWeE6MvDYfFH-TcRiw2JcggzEjbnMNOPZU1s">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-18%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Kriuk Manis</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Impor Premium • Buah</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Apel Fuji Wangshan Super Manis 1kg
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Whole fresh free-range kampung chicken cleanly prepped and vacuum sealed on food tray, natural pale golden skin tone, clean commercial butcher shot with hygiene guarantee stamp." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqIXMthaBEPZqDZzRJK_hgGHWolh4Iy3nHIgHKZnRSZ185Wjd1wKbX2W_HUCI4L2-yUwehMN_Bqf3zFMjhjwMSyE8JHsAEeuEKbMFKDOV-4m8vUZMga7w-su7lK_T1VlRVGeurdOJ87_8GTV-pFcwWYTxJh64T4F80lrMrkunUS0T2ISAMIoLufVFL-rTWtyK-n15co5nN-pdus-E41ititKRrGecTd_pe8sdRABdY">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-22%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Segar Dingin</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Sukabumi • Ayam Organik</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Ayam Kampung Utuh Higienis Potong 4/8 800gr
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
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Halal 100%</span>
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Vibrant Mandarin santang honey oranges with fresh green leaves attached, peeled segments dripping juice, glistening citrus skin on light wooden surface, warm appetizing daylight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBRGl2ijP0pyb-9G3i0vr6OLVJdiZDcaWOx82vXO5aKRsas3cu8-KINPh1VwI668y_NF87LI2Chr-yMaIyY6OCavlDTxI_FXXH0L8_AdMpUoGFnzukqN45yWgIDBqpiBxHG4LLKsTPRs7A16yxsAw_wSVJ3vuRNBfYr5NsNZrvytrYRuwTX18F0teZBOCYNVAf6lOLYel83acEu1it5z3x3akZBb7OtGYEWeuj6nvRL">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-30%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Manis Berair</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Malang • Buah Segar</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Jeruk Santang Madu Daun Super Manis 1kg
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Brown organic farm eggs resting in molded pulp carton with straw bedding, one cracked egg displaying rich deep golden-orange yolk, clean rustic culinary photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAteymTqoWUNdSiQaFSjaMxOsqnkoGtB9xxZ28F4Z5LH3gws7t2sqth6ctaMOVxUWHjM7xAcg28wkvB0AiRiJ7LJdIBU0CaUrbIeLqQWIp5dEFTxCGp5wYm46jBtfBLjrBZ-tkEVzWM1gZLo1gMkv3u3PrtvS3PkujXGDmNAzBbGXrF9k3vjOAZQwK3ZBwSHIGkCYa2eOEeAmnyFqkTyFALN7zeF7yfltnCeBq0mZi2">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-15%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Omega-3 Alami</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Bogor • Peternakan Sehat</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Telur Ayam Negeri Omega-3 Isi 10 Butir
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Freshly cut vibrant green hydroponic spinach bundle tied with natural raffia twine, fresh dewdrops clinging to broad tender leaves, modern greenhouse background with soft diffused morning light." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBss50MaoJzrb470tCkKZvco7BbXzu8RJ4ss6yiPAyDXbeA-9c4WGKPa8Jo3st3h12JdfANBQUh8ZmV06xBNIEABOvuL-BowA4RPKF6QL_sCy2MdM2Cjgb2gLZNsAEYnrzfMEwBz9_wv3eFZ_YotzPrgQW9pzK4I_iKlIRs5_mlboyt0I-APcOVPLXqedo0LSfek3sxzY6MpAHEgCnIGHq7kdpUZsSXZEvqZQykEOk8">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-31%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Hidroponik</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Bandung • Hidroponik Kota</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Bayam Hijau Hidroponik Bebas Pestisida 250g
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
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Bersih Siap Masak</span>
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Plump dry Indonesian red shallots (Bawang Merah Brebes) with paper-thin crisp purple skin inside woven bamboo tampah, warm kitchen table atmosphere with sunlight casting natural shadows." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5ZP8Rfx_2E_camCXgPtv_QmYU6AfpHkLh8tpAg_ukxYgCq4KFAnzRyVCrk1bTPW1WyARNdCvTg80utFnQotWS1mQpGF1TRD0SRyKXMpoyJOXYnxGLipKGcZ9yT8lYI6P0Sv4YFAE4SPW5sopciWSSSIZC28eMKtUubYUTG_FUa01UKSCr-hGYXY9Lez8z8DG0ajXO0eD_0leenS8cBV-q2hjAWV5YkMU9f3tJSSLj">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-25%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Panen Brebes</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Brebes • Bumbu Rempah</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Bawang Merah Brebes Pilihan Kering Super 500g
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Glazed whole vannamei sea prawns glistening on ice bed with lime slice, clear translucent shells and crisp feel, seafood market high detail fresh presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCy0_cT_Ln7CC_AhSFOPQxoNMf-VDODe0OTNCyOKrvFQmCni3SeAzmBy09F-hb6eRwwZqUASbGtWXT3agDh5gP6v4pAcldCGXZ0giWHyFcNiIW5RIwezJf_4hrjSjkIneqfPRBblo2xKfmnRMu2JqEFrj2r9Jtm4z0QD5DvGWB4-1woAoujRsLL27WN3vPc1XcBhSxMaQJRB3HDVDp8ALF5jQ0XFl_XH1MJFVHpiUnE">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-23%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">Tangkapan Segar</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Laut Selatan • Seafood</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Udang Vaname Segar Laut Selatan 500g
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
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Clear glass bottle containing pure cold-pressed extra virgin coconut oil beside a halved fresh coconut on tropical green banana leaf, clean pristine lighting showing natural purity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCizzOCjo7crPQrExHqiY0apRSWU2yed3xcExG34Vc6sAHayZZFGn2_tjq6VsDKapLmbHmT_qJgW0MKX1jLwIBpNXgmHDnEC0twGvCzDATiTkq961qvVQUAx9tYjTZLCuZoTMm5btEGTsXLH9gNSFhdyc86qef2zUbh8iaqL5TvylH3EQ0Bc9sAgBL8sMA1dU19I_cc80g0HvdKIrU0Ezi7X7De_M8-XiGG9cwTG6th">
<span class="absolute top-2 left-2 bg-error text-on-error font-label-sm px-2 py-0.5 rounded-full font-bold shadow-sm">-22%</span>
<span class="absolute top-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm px-2 py-0.5 rounded-md font-semibold">100% Murni</span>
<button aria-label="Wishlist" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest flex items-center justify-center text-outline hover:text-error transition-colors shadow">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="p-space-sm flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-[11px] font-label-sm text-outline mb-1">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
<span>Kulon Progo • Minyak Nabati</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                  Minyak Kelapa Murni Cold Pressed Segar 1000ml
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
<span class="bg-primary/10 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Cold Pressed</span>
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
<div class="flex items-center gap-space-xs">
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
          Kombinasi kata kunci atau filter yang Anda pilih saat ini belum memiliki stok tersedia di Hub terdekat. Coba longgarkan rentang harga, hapus beberapa tag filter, atau pilih komoditas alternatif berikut.
        </p>
<!-- Empty State Action CTA Buttons -->
<div class="flex flex-wrap items-center justify-center gap-space-md mb-space-xl">
<button class="px-space-lg py-2.5 bg-primary-container text-on-primary hover:bg-primary font-label-lg rounded-xl shadow-sm hover:shadow transition-all flex items-center gap-2" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[20px]">refresh</span>
<span>Reset Semua Filter</span>
</button>
<button class="px-space-lg py-2.5 bg-surface-container-low hover:bg-secondary-fixed text-primary font-label-lg rounded-xl transition-colors flex items-center gap-2" style="background-color: rgb(255, 243, 214); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(255, 222, 170);">
<span class="material-symbols-outlined text-[20px]">help_center</span>
<span>Titip Produk / Hubungi Bantuan</span>
</button>
</div>
<!-- Recommended Alternative Fresh Products Preview Row -->
<div class="w-full pt-space-lg border-t border-surface-container-high/50 text-left">
<div class="flex items-center justify-between mb-space-md">
<div>
<span class="font-label-lg text-on-surface block font-bold">Rekomendasi Bahan Pokok Alternatif Terpopuler</span>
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
<img class="w-full h-full object-cover" data-alt="Small bundle of fresh sweet baby carrots with clean green leafy tops on wood board, natural harvest look." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlA-VrRZfWJKovYRdeyzhTjvH5F95EHM_MxZmz-AHRtvUjC7XOvnrF7kPOT3cJ8bSsijJSu8qtPI9Zr4_ycN1CLt907rpdr4H2mieZd0sHivU9raH1dGPdLl31-h0b9kFr9MyEGEcJBPcG2lQCYhlhMImCmM2xem6jrjYRbz-aIoqpuFEowwn1vFuB3Ab_87twB0dsLvFOBJkF3XKVMRL99HMA4KFyi-ygZ-7Ive9g">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Lembang Pilihan</span>
<h4 class="font-label-md text-on-surface truncate">Wortel Berastagi Manis 500g</h4>
<span class="font-label-md text-primary font-bold">Rp12.000</span>
</div>
</div>
<!-- Alternative 2 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Freshly cut sweet ripe golden Cavendish banana comb on white countertop, spotless yellow fruit peel." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxoE_uOxIm5SiLwZgQ6fb2P2NFEAxKWXmeHuhyBxEMxi9_l-7Q7vayg-5uG2v1FtPC_2GZMe6iCvToxTsaRqLRMDK4ZMtlcBicFFtIVxRZQKEC9ih47OUDWwu26ZSgrg6T03y6U7CSCBuBQh49xSubNDfgehRXFgAnqE8w1W8gLoA2yHXUyP_o1XOA3VpFISKwQ-Vgkeb1Cnswpd0xxBxcvJ_HRrPz3rUdVqzMmK45">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Lampung Pilihan</span>
<h4 class="font-label-md text-on-surface truncate">Pisang Cavendish Sunpride 1 Sisir</h4>
<span class="font-label-md text-primary font-bold">Rp24.500</span>
</div>
</div>
<!-- Alternative 3 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Fresh raw boneless skinless chicken breast fillet sliced on a clean kitchen prep board with basil leaf." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBoMBVB8Z8s8ooe47Yr2bEjlQ-M9levpVgU1XsdjMetFZV99eMRzdqqzOxjgjKLbQJo2ybLu38da0JmI8NLR1GsxeqRD0Lm2rnK3Bre_3RccmFHDEHv_y_OFqwhrJHa0OKXkoY_sXoX7OeQojpMc_TUeCCyzndBFxQfSHB-gBxHZ5Ab5sihAj3xq4ZQs9pbISKVFPcUP3LFVxuyjRLSHgVpQb-nYVSUqDbqLzAUxY5Q">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Higienis Chilled</span>
<h4 class="font-label-md text-on-surface truncate">Dada Ayam Fillet Tanpa Kulit 500g</h4>
<span class="font-label-md text-primary font-bold">Rp34.000</span>
</div>
</div>
<!-- Alternative 4 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low/70 hover:bg-surface-container-low transition-colors border border-surface-container-high/40">
<div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" data-alt="Bag of pure aromatic pandan fragrant white rice with a wooden rice scoop spilling polished raw grains." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxwg8iB9IxrGoXyPdwx7aTc5QdxK-W7-dBRcS_ht1JMcf8hdnbdQlrJikSYbwa-XYivtXzmAej1pXF4nw91NJ8yRLgJ0ls1j69xZhn6rGyop01LgujePXOEgWjgWn_DcrLH9W0EAe92vH09Ez9HXsH1-8hvq8yJiSk5EoTSN76v2WdPjLIPEMC1cdij-oOAvBFzIxOQjB65hTCt3MOkJIMzECjtRQ3lL91_f-g4EdK">
</div>
<div class="min-w-0 flex-1">
<span class="font-label-sm text-primary block truncate">Cianjur Organik</span>
<h4 class="font-label-md text-on-surface truncate">Beras Pandan Wangi Premium 5kg</h4>
<span class="font-label-md text-primary font-bold">Rp79.000</span>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div></main><footer class="w-full bg-surface-container-low pt-space-xl pb-space-lg mt-space-xl"><div class="max-w-7xl mx-auto px-margin"><div class="grid grid-cols-1 md:grid-cols-4 gap-space-xl pb-space-xl"><div class="flex flex-col gap-space-sm"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary">Zelva Shop</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">Pusat belanja kebutuhan pangan harian segar langsung dari petani dan nelayan nusantara dengan jaminan mutu terbaik.</p><div class="flex items-center gap-space-xs text-primary font-label-md text-label-md mt-space-sm"><span class="material-symbols-outlined">support_agent</span><span>Careline: 0800-1-SEGAR (73427)</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Metode Pembayaran</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BCA</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">Mandiri</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">BRI</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">QRIS</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoPay</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">OVO</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Mitra Logistik Cepat</span><div class="flex flex-wrap gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GrabExpress</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">GoSend Instant</span><span class="bg-surface-container-lowest px-space-sm py-space-xs rounded-lg">SiCepat Segar</span></div><div class="mt-space-md"><span class="font-label-sm text-label-sm text-on-surface block mb-space-xs">Jaminan Keamanan</span><span class="font-body-sm text-body-sm text-outline">100% Garansi Kesegaran atau Uang Kembali</span></div></div><div><span class="font-label-lg text-label-lg text-on-surface block mb-space-sm">Unduh Aplikasi</span><p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Belanja lebih mudah dengan diskon ongkir eksklusif di genggaman Anda.</p><div class="flex flex-col gap-space-xs"><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">android</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">TERSEDIA DI</span><span class="font-label-md text-label-md text-on-surface">Google Play Store</span></div></div><div class="bg-surface-container-lowest px-space-md py-space-xs rounded-lg flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary">file_download</span><div><span class="font-label-sm text-label-sm block text-on-surface-variant">DOWNLOAD DI</span><span class="font-label-md text-label-md text-on-surface">Apple App Store</span></div></div></div></div></div><div class="pt-space-md border-t border-surface-container-high flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-outline"><span>© 2025 PT Zelva Shop Nusantara. Seluruh hak cipta dilindungi.</span><span>Kebijakan Privasi • Syarat &amp; Ketentuan • Pusat Bantuan Mitra</span></div></div></footer>











<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" style="bottom: 20px; right: 20px; z-index: 9999; background-color: rgb(37, 211, 102);" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-white" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg></a></body></html>