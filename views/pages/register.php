<?php
// Zelva Shop — Pendaftaran Akun Baru (Register) (/halaman/register)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_standard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>
/* Zelva sidebar: toggleable on all widths + proportional scaling */
#zv-sidebar{transition:transform .25s ease;}
body.zv-sidebar-closed #zv-sidebar{transform:translateX(-100%);}
body.zv-sidebar-closed #zv-sidebar-backdrop{display:none!important;}
@media (min-width:1024px){body.zv-sidebar-open .zv-shift-pad{padding-left:16rem;}body.zv-sidebar-open header.zv-shift-left{left:16rem;width:calc(100% - 16rem);}body.zv-sidebar-open #zv-sidebar-backdrop{display:none!important;}}
@media (max-width:1023px){body.zv-sidebar-open #zv-sidebar-backdrop{display:block;}}
@media (max-width:1023px){html{font-size:14px;}}
@media (max-width:640px){html{font-size:12px;}}
@media (max-width:640px){header .zv-header-row{gap:0.5rem!important;}header .zv-header-inner{padding-left:0.75rem!important;padding-right:0.75rem!important;}}
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"on-primary-fixed-variant":"#005141","on-secondary-fixed":"#121e1c","on-secondary-container":"#586562","tertiary-container":"#996200","surface-container-low":"#edf6ef","outline":"#6e7a75","surface-container-lowest":"#ffffff","on-secondary-fixed-variant":"#3d4947","on-primary":"#ffffff","secondary-fixed-dim":"#bcc9c6","on-background":"#151d19","surface-variant":"#dce5de","primary-container":"#0e7c66","on-tertiary-fixed-variant":"#643f00","on-tertiary-fixed":"#2a1800","surface-container":"#e7f0e9","error-container":"#ffdad6","error":"#ba1a1a","primary-fixed-dim":"#7bd7bd","on-tertiary":"#ffffff","primary-fixed":"#97f4d9","on-surface":"#151d19","inverse-surface":"#2a322e","inverse-primary":"#7bd7bd","tertiary":"#784c00","on-error":"#ffffff","secondary-container":"#d5e3df","on-surface-variant":"#3e4945","surface-container-highest":"#dce5de","surface":"#f3fcf5","tertiary-fixed-dim":"#ffb959","on-primary-fixed":"#002019","primary":"#00614f","secondary":"#54615e","inverse-on-surface":"#eaf3ec","surface-bright":"#f3fcf5","on-error-container":"#93000a","surface-tint":"#006b57","on-tertiary-container":"#ffefdf","on-secondary":"#ffffff","surface-dim":"#d3dcd6","background":"#f3fcf5","tertiary-fixed":"#ffddb6","outline-variant":"#bdc9c4","secondary-fixed":"#d8e5e2","surface-container-high":"#e2eae4","on-primary-container":"#bcffe9"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"space-xs":"0.25rem","margin-mobile":"1rem","space-lg":"1.5rem","space-md":"1rem",margin:"2rem","gutter-mobile":"0.75rem",gutter:"1.25rem","space-xl":"2rem","space-sm":"0.5rem"},fontFamily:{"headline-xl-mobile":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"]},fontSize:{"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}]}}}}</script><style id="zv-mobile-fix">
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
</head><body class="min-h-screen flex flex-col bg-surface text-on-surface" style="background-color: rgb(255, 248, 225);"><aside id="zv-sidebar" class="fixed left-0 top-0 h-full w-64 z-50 flex flex-col justify-between py-space-md" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><span class="font-headline-sm text-headline-sm">Zelva Shop</span></div><nav class="flex flex-col gap-1 px-space-sm"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">home</span><span class="font-label-lg text-label-lg">Beranda</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Katalog</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/keranjang"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_bag</span><span class="font-label-lg text-label-lg">Keranjang</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/checkout"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">shopping_cart_checkout</span><span class="font-label-lg text-label-lg">Checkout</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/riwayat"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Riwayat Pesanan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/profil"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">person</span><span class="font-label-lg text-label-lg">Profil</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/login"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">login</span><span class="font-label-lg text-label-lg">Login / Daftar</span></div></a></nav><div class="flex flex-col gap-1 px-space-sm"><span class="px-space-md font-label-md text-label-md" style="color: rgba(255, 248, 225, 0.7);">Kategori</span><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Elektronik</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Fashion</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Sepatu &amp; Olahraga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Rumah Tangga</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Kecantikan &amp; Perawatan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/katalog"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">label</span><span class="font-label-lg text-label-lg">Aksesoris</span></div></a></div></div><div class="px-space-sm flex flex-col gap-1"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-outline-variant hover:bg-surface-container-high/10 hover:text-on-primary transition-colors" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">admin_panel_settings</span><span class="font-label-lg text-label-lg">Admin</span></div></a><span class="px-space-md font-body-sm text-body-sm" style="color: rgba(255, 248, 225, 0.6);">Zelva Shop &mdash; Toko Barang</span></div></aside><div id="zv-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40" style="display:none" aria-hidden="true"></div><header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin-mobile lg:px-margin flex items-center justify-between"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a class="flex items-center gap-space-xs" data-path="marketplace-home" href="/"><div class="w-9 h-9 rounded-lg flex items-center justify-center shadow-sm" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[22px]" style="color: #7A3E00;">storefront</span></div><span class="font-headline-sm text-headline-sm font-bold" style="color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive;">Zelva Shop</span></a><nav class="flex items-center gap-space-lg" data-active-classes="text-primary font-label-lg text-label-lg"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" data-path="marketplace-home" href="/"><div class="w-9 h-9 rounded-lg flex items-center justify-center shadow-sm" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[22px]" style="color: #7A3E00;">storefront</span></div><span class="font-headline-sm text-headline-sm font-bold" style="color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive;">Zelva Shop</span></a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" data-path="customer-support" href="#">Bantuan &amp; Layanan</a><div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[18px]" style="color: #7A3E00;">person</span></div></nav></div></header><main class="w-full flex-1 pt-16 bg-surface zv-shift-pad" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full">
<div class="w-full max-w-7xl mx-auto px-margin-mobile lg:px-margin py-space-md lg:py-space-xl">
<!-- Breadcrumb / Status micro-indicator -->
<div class="flex items-center gap-space-xs mb-space-md">
<a class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" data-path="marketplace-home" href="/">
<span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
      </a>
<span class="text-outline-variant font-label-md text-label-md">•</span>
<span class="font-label-md text-label-md text-primary font-semibold" style="color: rgb(122, 62, 0);">Pendaftaran Pengguna Baru</span>
</div>
<!-- Main Split Register Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-stretch">
<!-- LEFT COLUMN: Brand Visual Hero Panel with Organic Store Photo -->
<div class="lg:col-span-5 flex flex-col">
<div class="relative w-full h-full min-h-[580px] lg:min-h-[720px] rounded-xl overflow-hidden shadow-md flex flex-col justify-between p-space-md lg:p-space-lg text-on-primary"><!-- Background Image -->
<div class="absolute inset-0 bg-cover bg-center" data-alt="Toko online Zelva Shop — elektronik, fashion, dan sepatu pilihan" style="background-image: url(&quot;/assets/products/aura-solar.png);">
</div>
<!-- Warm Orange and Golden Yellow Gradient Overlay (#FFB81C to #E67E00) -->
<div class="absolute inset-0 mix-blend-multiply" style="background: linear-gradient(135deg, rgba(255, 184, 28, 0.94) 0%, rgba(230, 126, 0, 0.96) 100%);"></div>
<div class="absolute inset-0" style="background: linear-gradient(rgba(255, 248, 225, 0.2) 0%, rgba(122, 62, 0, 0.45) 100%);"></div>
<!-- Top Brand Badge & Organic Micro-pill -->
<div class="relative z-10 flex items-center justify-between">
<div class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-full shadow-sm" style="background-color: rgba(255, 255, 255, 0.9);">
<span class="material-symbols-outlined text-[18px] font-bold" style="color: #E67E00;">verified</span>
<span class="font-label-sm text-label-sm tracking-wider uppercase font-bold" style="color: #7A3E00;">100% original &amp; Amanah</span>
</div>
<div class="w-8 h-8 rounded-full flex items-center justify-center shadow-sm" style="background-color: rgba(255, 255, 255, 0.9);">
<span class="material-symbols-outlined text-[18px]" style="color: #7A3E00;">spa</span>
</div>
</div>
<!-- Middle Value Propositions Content -->
<div class="relative z-10 my-auto py-space-lg" style="color: rgb(74, 35, 0);">
<span class="inline-block font-label-md text-label-md uppercase tracking-wider mb-2 font-bold px-2.5 py-0.5 rounded-full" style="background-color: rgba(255, 255, 255, 0.85); color: #7A3E00;">Toko Produk Nusantara</span>
<h1 class="font-headline-lg text-headline-lg mb-space-md leading-tight" style="color: #381A00; font-family: 'Baloo 2', cursive; font-size: 34px;">
              Mulai Belanja Bersama Zelva Shop
            </h1>
<p class="font-body-md text-body-md mb-space-lg font-medium" style="color: #4E2600;">
              Solusi belanja dari pemasok lokal pilihan, original, dan dikirimkan kilat langsung ke pintu rumah Anda.
            </p>
<!-- 3 Signature Benefits List -->
<div class="space-y-space-md">
<!-- Benefit 1 -->
<div class="flex items-start gap-space-sm p-3 rounded-xl shadow-sm" style="background-color: rgba(255, 255, 255, 0.88);">
<div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 mt-0.5" style="background-color: #FFB81C; color: #7A3E00;">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div>
<h2 class="font-label-lg text-label-lg font-bold" style="color: #4A2300;">100% Garansi Keaslian</h2>
<p class="font-body-sm text-body-sm mt-0.5" style="color: #6A3800;">Barang rusak atau tidak sesuai? Kami ganti baru seketika tanpa komplikasi.</p>
</div>
</div>
<!-- Benefit 2 -->
<div class="flex items-start gap-space-sm p-3 rounded-xl shadow-sm" style="background-color: rgba(255, 255, 255, 0.88);">
<div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 mt-0.5" style="background-color: #FFB81C; color: #7A3E00;">
<span class="material-symbols-outlined text-[16px] font-bold">local_shipping</span>
</div>
<div>
<h2 class="font-label-lg text-label-lg font-bold" style="color: #4A2300;">Gratis Ongkir &amp; Voucher Pengguna Baru</h2>
<p class="font-body-sm text-body-sm mt-0.5" style="color: #6A3800;">Dapatkan kupon potongan belanja Rp50.000 untuk transaksi perdana.</p>
</div>
</div>
<!-- Benefit 3 -->
<div class="flex items-start gap-space-sm p-3 rounded-xl shadow-sm" style="background-color: rgba(255, 255, 255, 0.88);">
<div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 mt-0.5" style="background-color: #FFB81C; color: #7A3E00;">
<span class="material-symbols-outlined text-[16px] font-bold">eco</span>
</div>
<div>
<h2 class="font-label-lg text-label-lg font-bold" style="color: #4A2300;">Produk original Terkurasi</h2>
<p class="font-body-sm text-body-sm mt-0.5" style="color: #6A3800;">Terverifikasi original dan bergaransi resmi.</p>
</div>
</div>
</div>
</div>
<!-- Bottom Security Badge & Trust Proof -->
<div class="relative z-10 pt-space-sm p-3.5 rounded-xl flex items-center justify-between shadow-sm" style="background-color: rgba(255, 255, 255, 0.9);">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #FFB81C;">
<span class="material-symbols-outlined text-[18px]" style="color: #7A3E00;">lock</span>
</div>
<div>
<p class="font-label-md text-label-md font-bold" style="color: #4A2300;">Data Terenkripsi 256-bit</p>
<p class="font-body-sm text-body-sm" style="color: #7A3E00;">Privasi terlindungi standar ISO/IEC 27001</p>
</div>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-sm text-label-sm font-bold" style="color: #7A3E00;">4.9/5</span>
</div>
</div></div>
</div>
<!-- RIGHT COLUMN: Registration Form Container -->
<div class="lg:col-span-7 flex flex-col justify-center">
<div class="bg-surface-container-lowest rounded-xl p-space-md sm:p-space-lg lg:p-space-xl shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178); box-shadow: rgba(122, 62, 0, 0.06) 0px 4px 20px;">
<!-- Form Header -->
<div class="mb-space-lg"><div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-space-xs" style="background-color: rgb(255, 243, 224); color: rgb(122, 62, 0); border: 1px solid rgb(255, 224, 178);">
<span class="material-symbols-outlined text-[15px]" style="color: #E67E00;">how_to_reg</span>
<span class="font-label-sm text-label-sm font-bold">Registrasi Pelanggan</span>
</div>
<h2 class="text-headline-lg font-bold leading-tight" style="color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive; font-size: 30px;">Daftar Akun Zelva Shop</h2>
<p class="font-body-md text-body-md mt-1" style="color: rgb(106, 56, 0);">
              Penuhi kebutuhan barang Anda dengan produk baru pilihan terbaik.
            </p></div>
<!-- Form Body -->
<form class="space-y-space-md" onsubmit="event.preventDefault();"><!-- 1. Full Name (Nama Lengkap) - VALID STATE with Warm Orange Accents -->
<div class="space-y-1">
<label class="font-label-lg text-label-lg flex items-center justify-between" for="reg-fullname" style="color: #7A3E00; font-weight: 700;">
<span>Nama Lengkap</span>
<span class="font-label-sm text-label-sm font-bold flex items-center gap-0.5" style="color: #E67E00;">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Valid
                </span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-[20px]" style="color: #9C6028;">person</span>
<input class="w-full h-11 pl-10 pr-10 rounded-lg font-body-md text-body-md transition-all focus:outline-none" id="reg-fullname" type="text" value="Budi Santoso" style="background-color: #FFFDF8; border: 1.5px solid #FFB81C; color: #4A2300; outline: none; box-shadow: 0 0 0 1px #FFB81C;">
<span class="material-symbols-outlined absolute right-3 text-[20px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<p class="font-body-sm text-body-sm pt-0.5" style="color: #8D541B;">Sesuai nama pada KTP/identitas</p>
</div>
<!-- 2. Email Address - VALID STATE with Warm Orange Accents -->
<div class="space-y-1">
<label class="font-label-lg text-label-lg flex items-center justify-between" for="reg-email" style="color: #7A3E00; font-weight: 700;">
<span>Alamat Email</span>
<span class="font-label-sm text-label-sm font-bold flex items-center gap-0.5" style="color: #E67E00;">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Tersedia
                </span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-[20px]" style="color: #9C6028;">mail</span>
<input class="w-full h-11 pl-10 pr-10 rounded-lg font-body-md text-body-md transition-all focus:outline-none" id="reg-email" type="email" value="budi.santoso@gmail.com" style="background-color: #FFFDF8; border: 1.5px solid #FFB81C; color: #4A2300; outline: none; box-shadow: 0 0 0 1px #FFB81C;">
<span class="material-symbols-outlined absolute right-3 text-[20px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<p class="font-body-sm text-body-sm pt-0.5" style="color: #8D541B;">Digunakan untuk konfirmasi pesanan dan bukti struk belanjaan.</p>
</div>
<!-- 3. Phone Number - ERROR STATE with Warm Accent Highlights -->
<div class="space-y-1">
<label class="font-label-lg text-label-lg flex items-center justify-between" for="reg-phone" style="color: #7A3E00; font-weight: 700;">
<span>Nomor WhatsApp / Ponsel</span>
<span class="font-label-sm text-label-sm text-error font-bold flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">error</span>
                  Format salah
                </span>
</label>
<div class="relative flex items-center">
<!-- Country Prefix Pill -->
<div class="absolute left-3 flex items-center gap-1 pr-2" style="color: #7A3E00;">
<span class="font-label-lg text-label-lg font-bold">+62</span>
<span class="w-[1px] h-4 bg-outline-variant ml-1"></span>
</div>
<input class="w-full h-11 pl-16 pr-10 rounded-lg font-body-md text-body-md shadow-[0_0_0_1.5px_#ba1a1a] focus:outline-none transition-all" id="reg-phone" type="tel" value="08123456789" style="background-color: #FFF2F0; color: #4A2300;">
<span class="material-symbols-outlined absolute right-3 text-error text-[20px]" style="font-variation-settings: 'FILL' 1;">error</span>
</div>
<!-- Red Error Message Guidance -->
<div class="flex items-start gap-1.5 pt-1 text-error">
<span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">info</span>
<p class="font-body-sm text-body-sm text-error leading-snug">
                  Nomor ponsel tidak perlu diawali angka 0 setelah kode negara +62 (contoh: 8123456789)
                </p>
</div>
</div>
<!-- 4. Password with Strength Meter & Hints -->
<div class="space-y-1.5 pt-1">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg" for="reg-password" style="color: #7A3E00; font-weight: 700;">Kata Sandi</label>
<button class="font-label-sm text-label-sm hover:underline flex items-center gap-0.5 font-bold" type="button" style="color: #E67E00;">
<span class="material-symbols-outlined text-[14px]">info</span>
                  Panduan Sandi
                </button>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-[20px]" style="color: #9C6028;">lock</span>
<input class="w-full h-11 pl-10 pr-10 rounded-lg font-body-md text-body-md transition-all focus:outline-none" id="reg-password" type="password" value="BudiSantoso2024" style="background-color: #FFFDF8; border: 1.5px solid #FFD180; color: #4A2300;">
<button class="absolute right-3 p-1 flex items-center justify-center transition-colors" id="toggle-pwd-btn" type="button" style="color: #9C6028;">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<!-- Password Strength Meter (3/4 filled - Cukup Kuat with warm orange) -->
<div class="p-3 rounded-lg space-y-2 mt-2" style="background-color: #FFF8E1; border: 1px solid #FFE0B2;">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm font-semibold" style="color: #7A3E00;">Indikator Kekuatan Sandi:</span>
<span class="font-label-sm text-label-sm font-bold flex items-center gap-1" style="color: #E67E00;">
<span class="w-2 h-2 rounded-full inline-block" style="background-color: #FFB81C;"></span>
                    Cukup Kuat
                  </span>
</div>
<!-- 4 Bar Progress Gauge -->
<div class="grid grid-cols-4 gap-1.5 h-1.5 w-full">
<div class="h-full rounded-full" style="background-color: #FFB81C;"></div>
<div class="h-full rounded-full" style="background-color: #FFB81C;"></div>
<div class="h-full rounded-full" style="background-color: #E67E00;"></div>
<div class="h-full rounded-full" style="background-color: #FFE0B2;"></div>
</div>
<!-- Password Rules Checklist -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 pt-1">
<div class="flex items-center gap-1.5 font-body-sm text-body-sm font-semibold" style="color: #E67E00;">
<span class="material-symbols-outlined text-[16px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">check_circle</span>
<span>Minimal 8 karakter</span>
</div>
<div class="flex items-center gap-1.5 font-body-sm text-body-sm font-semibold" style="color: #E67E00;">
<span class="material-symbols-outlined text-[16px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">check_circle</span>
<span>Huruf besar &amp; huruf kecil</span>
</div>
<div class="flex items-center gap-1.5 font-body-sm text-body-sm font-semibold" style="color: #E67E00;">
<span class="material-symbols-outlined text-[16px]" style="color: #E67E00; font-variation-settings: 'FILL' 1;">check_circle</span>
<span>Mengandung angka</span>
</div>
<div class="flex items-center gap-1.5 font-body-sm text-body-sm text-error">
<span class="material-symbols-outlined text-[16px] text-error" style="font-variation-settings: 'FILL' 1;">cancel</span>
<span>Belum ada simbol khusus (@#$%)</span>
</div>
</div>
</div>
</div>
<!-- Terms & Conditions Checkbox -->
<div class="flex items-start gap-space-sm pt-space-xs">
<label class="relative flex items-center cursor-pointer mt-0.5">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-5 h-5 rounded flex items-center justify-center transition-colors" style="background-color: #FFB81C;">
<span class="material-symbols-outlined text-[16px] font-bold" style="color: #7A3E00;">check</span>
</div>
</label>
<div class="font-body-sm text-body-sm leading-relaxed" style="color: #6A3800;">
                Saya menyetujui <a class="font-bold hover:underline" data-path="terms-of-service" href="#" style="color: #E67E00;">Syarat &amp; Ketentuan</a> serta <a class="font-bold hover:underline" data-path="privacy-policy" href="#" style="color: #E67E00;">Kebijakan Privasi</a> Zelva Shop dalam mengelola data pribadi saya.
              </div>
</div>
<!-- Primary CTA Button: Golden yellow #FFB81C with dark brown #7A3E00 text, rounded corners -->
<button class="w-full h-12 rounded-lg font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-xs shadow-md transition-all active:scale-[0.99] mt-space-md hover:brightness-105" type="submit" data-path="customer-profile" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive; font-size: 17px; border: 1px solid rgb(245, 166, 0);">
<span>Daftar Akun Baru</span>
<span class="material-symbols-outlined text-[20px] font-bold" style="color: #7A3E00;">arrow_forward</span>
</button>
<!-- Social Auth Divider -->
<div class="relative flex items-center justify-center py-space-xs">
<div class="w-full h-[1px]" style="background-color: #FFE0B2;"></div>
<span class="absolute px-3 font-label-sm text-label-sm font-medium" style="background-color: #FFFFFF; color: #8D541B;">atau daftar dengan</span>
</div>
<!-- Google OAuth Button -->
<button class="w-full h-11 rounded-lg font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2.5 transition-colors hover:bg-surface-container-high" type="button" data-path="customer-profile" style="background-color: rgb(255, 248, 225); border: 1px solid rgb(255, 224, 178); color: rgb(122, 62, 0);">
<svg class="w-5 h-5" viewBox="0 0 24 24">
<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
</svg>
<span>Daftar dengan Google</span>
</button>
<!-- Login Redirection Footer -->
<div class="text-center pt-space-xs">
<p class="font-body-md text-body-md" style="color: #6A3800;">
                Sudah memiliki akun Zelva Shop? 
                <a class="font-label-lg text-label-lg font-bold hover:underline ml-1" data-path="login" href="/halaman/login" style="color: #E67E00;">
                  Masuk di sini
                </a>
</p>
</div></form>
</div>
</div>
</div>
<!-- Assurance Mini Banners below Grid -->
<div class="mt-space-lg grid grid-cols-2 md:grid-cols-4 gap-space-sm"><div class="p-space-sm rounded-xl flex items-center gap-space-sm shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<span class="material-symbols-outlined text-[24px]" style="color: #E67E00;">verified_user</span>
<div>
<h4 class="font-label-md text-label-md font-bold" style="color: #7A3E00;">Terkurasi Original</h4>
<p class="font-body-sm text-body-sm" style="color: #8D541B;">Sertifikasi resmi Kemenag</p>
</div>
</div>
<div class="p-space-sm rounded-xl flex items-center gap-space-sm shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<span class="material-symbols-outlined text-[24px]" style="color: #E67E00;">electric_moped</span>
<div>
<h4 class="font-label-md text-label-md font-bold" style="color: #7A3E00;">Kirim Instan 2 Jam</h4>
<p class="font-body-sm text-body-sm" style="color: #8D541B;">Jabodetabek &amp; Surabaya</p>
</div>
</div>
<div class="p-space-sm rounded-xl flex items-center gap-space-sm shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<span class="material-symbols-outlined text-[24px]" style="color: #E67E00;">nest_eco_leaf</span>
<div>
<h4 class="font-label-md text-label-md font-bold" style="color: #7A3E00;">Pemasok Lokal Mitra</h4>
<p class="font-body-sm text-body-sm" style="color: #8D541B;">Pemberdayaan adil desa</p>
</div>
</div>
<div class="p-space-sm rounded-xl flex items-center gap-space-sm shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgb(255, 224, 178);">
<span class="material-symbols-outlined text-[24px]" style="color: #E67E00;">support_agent</span>
<div>
<h4 class="font-label-md text-label-md font-bold" style="color: #7A3E00;">Layanan Ramah CS</h4>
<p class="font-body-sm text-body-sm" style="color: #8D541B;">Siap bantu 07.00 - 22.00</p>
</div>
</div></div>
</div>
<!-- Interactive script for demo toggling password -->
<script>
    (function() {
      const toggleBtn = document.getElementById('toggle-pwd-btn');
      const pwdInput = document.getElementById('reg-password');
      if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', function() {
          const isPassword = pwdInput.type === 'password';
          pwdInput.type = isPassword ? 'text' : 'password';
          const icon = toggleBtn.querySelector('span');
          if (icon) {
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
          }
        });
      }
    })();
  </script>
</div></main><footer class="w-full bg-surface-container-low py-space-md" style="background-color: rgb(255, 243, 224); border-top: 1px solid rgb(255, 224, 178);"><div class="max-w-7xl mx-auto px-margin-mobile lg:px-margin flex flex-col sm:flex-row items-center justify-between gap-space-xs"><p class="font-body-sm text-body-sm" style="color: #7A3E00;">© 2024 Zelva Shop Indonesia. Baru, Dekat &amp; Amanah.</p><div class="flex items-center gap-space-md"><a class="font-body-sm text-body-sm hover:underline transition-colors" data-path="privacy-policy" href="#" style="color: #7A3E00;">Kebijakan Privasi</a><a class="font-body-sm text-body-sm hover:underline transition-colors" data-path="terms-of-service" href="#" style="color: #7A3E00;">Syarat &amp; Ketentuan</a></div></div></footer>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg class="w-8 h-8 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.047-.344-1.781-.656-3.109-1.344-5.141-4.484-5.297-4.688-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.281.5-.141.172-.297.375-.422.5-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.703.813 2 .953.297.141.484.219.563.344.078.125.078.719-.172 1.422z"></path></svg></a><script>
(function(){var btn=document.getElementById('zv-menu-btn');var aside=document.getElementById('zv-sidebar');var back=document.getElementById('zv-sidebar-backdrop');if(!btn||!aside){return;}function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}function setOpen(open){document.body.classList.toggle('zv-sidebar-open',open);document.body.classList.toggle('zv-sidebar-closed',!open);if(back){back.style.display=(open&&!isDesktop())?'block':'none';}btn.setAttribute('aria-expanded',open?'true':'false');}setOpen(isDesktop());btn.addEventListener('click',function(){setOpen(!document.body.classList.contains('zv-sidebar-open'));});if(back){back.addEventListener('click',function(){setOpen(false);});}aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){if(!isDesktop()){setOpen(false);}});});window.addEventListener('resize',function(){if(back){back.style.display=(document.body.classList.contains('zv-sidebar-open')&&!isDesktop())?'block':'none';}});})();
</script></body></html>