<?php
// Zelva Shop — Pengaturan Website & Toko (/halaman/pengaturan-website)
// Layar export Google Stitch "TokoSegar" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"><link href="https://fonts.googleapis.com" rel="preconnect"><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = {"darkMode":"class","theme":{"extend":{"colors":{"on-secondary":"#ffffff","on-secondary-container":"#586562","on-tertiary-container":"#ffefdf","on-error":"#ffffff","on-background":"#151d19","primary-container":"#0e7c66","secondary":"#54615e","secondary-fixed-dim":"#bcc9c6","surface-container-lowest":"#ffffff","surface-container-low":"#edf6ef","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#bcffe9","on-error-container":"#93000a","on-tertiary-fixed":"#2a1800","outline":"#6e7a75","error":"#ba1a1a","on-surface":"#151d19","inverse-surface":"#2a322e","on-surface-variant":"#3e4945","outline-variant":"#bdc9c4","tertiary-fixed":"#ffddb6","primary-fixed-dim":"#7bd7bd","surface-bright":"#f3fcf5","surface-container":"#e7f0e9","inverse-on-surface":"#eaf3ec","secondary-container":"#d5e3df","on-secondary-fixed-variant":"#3d4947","on-secondary-fixed":"#121e1c","background":"#f3fcf5","tertiary-fixed-dim":"#ffb959","surface-container-highest":"#dce5de","primary":"#00614f","surface-container-high":"#e2eae4","on-primary-fixed":"#002019","surface-tint":"#006b57","secondary-fixed":"#d8e5e2","surface-dim":"#d3dcd6","tertiary":"#784c00","surface":"#f3fcf5","error-container":"#ffdad6","on-primary":"#ffffff","on-tertiary":"#ffffff","inverse-primary":"#7bd7bd","on-primary-fixed-variant":"#005141","tertiary-container":"#996200","surface-variant":"#dce5de","primary-fixed":"#97f4d9"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"margin":"2rem","space-lg":"1.5rem","space-md":"1rem","space-xs":"0.25rem","space-xl":"2rem","gutter":"1.25rem","gutter-mobile":"0.75rem","margin-mobile":"1rem","space-sm":"0.5rem"},"fontFamily":{"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"]},"fontSize":{"headline-sm":["18px",{"lineHeight":"24px","fontWeight":"600"}],"body-sm":["12px",{"lineHeight":"18px","fontWeight":"400"}],"body-md":["14px",{"lineHeight":"20px","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.03em","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.02em","fontWeight":"700"}],"headline-md":["22px",{"lineHeight":"28px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","letterSpacing":"-0.01em","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"700"}],"body-lg":["16px",{"lineHeight":"24px","fontWeight":"400"}],"headline-xl":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"800"}]}}}};</script></head><body class="bg-background font-body-md text-on-surface antialiased" style="background-color: rgb(255, 248, 225); color: rgb(122, 62, 0);"><aside id="admin-sidebar" class="fixed left-0 top-0 h-screen w-64 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 hidden lg:flex flex-col justify-between" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><div class="flex flex-col"><a href="/halaman/admin" class="h-16 px-space-lg flex items-center gap-space-sm bg-surface-container-lowest hover:bg-surface-container-low transition-colors" style="background-color: transparent; border-bottom: 1px solid rgba(255, 248, 225, 0.12);"><div class="w-9 h-9 rounded-lg flex items-center justify-center text-[#7A3E00] shadow-sm" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[20px]">storefront</span></div><div class="flex flex-col"><span class="text-[20px] font-bold tracking-tight leading-tight" style="font-family: 'Baloo 2', cursive; color: #FFF8E1;">Zelva Shop</span><span class="text-[11px] opacity-80 -mt-1 tracking-wider uppercase font-semibold" style="color: #FFE082;">Merchant Portal</span></div></a><div class="px-space-md py-space-sm"><nav class="space-y-space-xs" data-active-classes="bg-primary-container text-on-primary font-semibold"><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="dashboard" href="/halaman/admin"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>Dashboard</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="produk" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-[20px]">inventory_2</span><span>Produk</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="kategori" href="/halaman/manajemen-kategori"><span class="material-symbols-outlined text-[20px]">category</span><span>Kategori</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-md"><span class="material-symbols-outlined text-[20px]">receipt_long</span><span>Pesanan</span></div><span class="font-label-sm text-label-sm px-space-xs py-0.5 rounded-full font-bold" style="background-color: #BA1A1A; color: #FFFFFF;">14</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="pelanggan" href="/halaman/manajemen-pelanggan"><span class="material-symbols-outlined text-[20px]">group</span><span>Pelanggan</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="pembayaran" href="/halaman/manajemen-pembayaran"><span class="material-symbols-outlined text-[20px]">account_balance_wallet</span><span>Pembayaran</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-label-lg text-label-lg hover:bg-[#8D4902]" style="color: rgb(255, 248, 225);" data-path="laporan" href="/halaman/laporan-penjualan"><span class="material-symbols-outlined text-[20px]">insights</span><span>Laporan</span></a><a aria-current="page" class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-colors font-semibold shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);" data-path="pengaturan" href="/halaman/pengaturan-website"><span class="material-symbols-outlined text-[20px]">settings</span><span>Pengaturan</span></a></nav></div></div><div class="p-space-md"><div class="bg-surface-container-low p-space-md rounded-xl flex items-center gap-space-sm" style="background-color: rgba(255, 248, 225, 0.1); border: 1px solid rgba(255, 248, 225, 0.15);"><div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-[18px]">storefront</span></div><div class="flex flex-col min-w-0"><span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Lokasi Hub</span><span class="font-label-md text-label-md text-on-surface truncate font-semibold" style="color: rgb(255, 248, 225);">Hub Segar Jakarta</span></div></div></div></aside><div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" aria-hidden="true"></div><div class="pl-0 lg:pl-64"><header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-xl flex items-center justify-between" style="background-color: rgba(255, 248, 225, 0.95); border-bottom: 1px solid rgba(122, 62, 0, 0.1); color: rgb(122, 62, 0);"><button id="admin-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="lg:hidden shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="w-96 flex items-center"><div class="relative w-full"><span class="material-symbols-outlined text-on-surface-variant absolute left-space-md top-1/2 -translate-y-1/2 text-[20px]">search</span><input class="w-full h-10 pl-10 pr-space-md bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm rounded-full focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all" placeholder="Cari transaksi, produk, SKU..." type="text" style="background-color: rgb(255, 255, 255); border: 1px solid rgba(122, 62, 0, 0.15); color: rgb(122, 62, 0);"></div></div><div class="flex items-center gap-space-lg"><div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-1.5 rounded-full"><span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span><span class="font-label-md text-label-md text-on-surface font-semibold">Toko Buka</span></div><button class="relative p-space-xs text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-full transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="h-6 w-[1px] bg-outline-variant"></div><div class="flex items-center gap-space-md"><div class="flex flex-col text-right"><span class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">Admin Utama</span><span class="font-label-sm text-label-sm text-on-surface-variant">Super Administrator</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 bg-background px-space-xl py-space-xl" style="background-color: rgb(255, 248, 225);"><div class="flex flex-col w-full pb-28">
<!-- Top Navigation & Page Header -->
<div class="flex flex-col gap-space-sm mb-space-lg">
<!-- Breadcrumb -->
<nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
<a href="/halaman/admin" class="hover:text-primary transition-colors cursor-pointer">TokoSegar Admin</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span>Sistem &amp; Pengaturan</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Pengaturan Website</span>
</nav>
<!-- Header Actions & Meta -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex flex-col max-w-2xl">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); font-size: 34px; font-weight: 700;">Pengaturan Website &amp; Toko</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
          Kelola identitas etalase, tampilan banner promosi, jangkauan ekspedisi pengiriman, serta operasional toko secara terpusat.
        </p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto">
<a class="h-10 px-space-md rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg flex items-center gap-space-xs transition-colors shadow-sm" href="#">
<span class="material-symbols-outlined text-[18px]">history</span>
<span>Riwayat Perubahan</span>
</a>
<a class="h-10 px-space-md rounded-lg bg-primary-container text-on-primary hover:opacity-90 font-label-lg text-label-lg flex items-center gap-space-xs transition-opacity shadow-sm" href="/" target="_blank" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span>Lihat Toko Online</span>
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
</a>
</div>
</div>
</div>
<!-- Tabbed Navigation Bar -->
<div class="bg-surface-container-lowest rounded-xl p-1.5 shadow-sm mb-space-lg flex items-center gap-1 overflow-x-auto" style="background-color: rgb(255, 255, 255); border: 1px solid rgba(122, 62, 0, 0.12);">
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm whitespace-nowrap" type="button" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">storefront</span>
<span>Umum &amp; Identitas</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low font-label-lg text-label-lg transition-colors whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">view_carousel</span>
<span>Tampilan &amp; Banner</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low font-label-lg text-label-lg transition-colors whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">local_shipping</span>
<span>Pengiriman &amp; Logistik</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low font-label-lg text-label-lg transition-colors whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">payments</span>
<span>Metode Pembayaran</span>
<span class="bg-surface-container px-2 py-0.5 rounded-full font-label-sm text-label-sm text-on-surface font-semibold ml-1">5 Aktif</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low font-label-lg text-label-lg transition-colors whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">notifications_active</span>
<span>Notifikasi &amp; Pesan</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded-full font-label-sm text-label-sm text-primary font-semibold ml-1">WhatsApp &amp; Email</span>
</button>
</div>
<!-- Maintenance Mode Warning Card -->
<div class="bg-amber-50 rounded-xl p-space-lg mb-space-xl shadow-sm relative overflow-hidden" style="background-color: rgb(255, 243, 224); border: 1px solid rgb(255, 224, 130);">
<div class="absolute top-0 left-0 w-1.5 h-full bg-tertiary" style="background-color: rgb(253, 144, 30);"></div>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md max-w-3xl">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed shrink-0 mt-0.5" style="background-color: rgb(255, 224, 130); color: rgb(122, 62, 0);">
<span class="material-symbols-outlined text-[22px]">build_circle</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Mode Pemeliharaan (Maintenance Mode) Toko</span>
<span class="px-2.5 py-0.5 bg-surface-container rounded-full text-secondary font-label-sm text-label-sm uppercase tracking-wider font-bold">Non-Aktif</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1 leading-relaxed">
            Saat aktif, etalase website dan aplikasi mobile TokoSegar hanya akan menampilkan halaman informasi maintenance. Pelanggan tidak dapat melakukan penjelajahan katalog atau checkout pesanan baru.
          </p>
</div>
</div>
<!-- Maintenance Toggle Switch -->
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input class="sr-only peer" id="maintenanceToggle" type="checkbox">
<div class="w-14 h-7 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[4px] after:bg-surface-container-lowest after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-tertiary" style="border: 1px solid rgba(122, 62, 0, 0.2);"></div>
<span class="ml-space-sm font-label-md text-label-md text-on-surface font-semibold">Aktifkan Mode</span>
</label>
</div>
<!-- Collapsible/Secondary inputs for maintenance config -->
<div class="mt-space-md pt-space-md grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="md:col-span-2">
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Pesan Pemeliharaan untuk Pengunjung</label>
<input class="w-full h-10 px-space-md bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-tertiary shadow-sm" type="text" value="TokoSegar sedang melakukan peningkatan sistem dan penyegaran inventaris berkala untuk kualitas belanja pangan terbaik.">
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Estimasi Selesai (WIB)</label>
<input class="w-full h-10 px-space-md bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-tertiary shadow-sm" type="text" value="Hari ini, 23:59 WIB">
</div>
</div>
</div>
<div class="space-y-space-xl">
<!-- Section 1: Formulir Identitas Toko -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgba(122, 62, 0, 0.12);">
<div class="flex items-center justify-between pb-space-md mb-space-lg bg-surface-container-low -mx-space-lg -mt-space-lg p-space-lg rounded-t-xl" style="background-color: rgb(255, 253, 247); border-bottom: 1px solid rgba(122, 62, 0, 0.1);">
<div class="flex items-center gap-space-sm">
<span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span class="material-symbols-outlined text-[20px]">badge</span>
</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Identitas &amp; Informasi Resmi Toko</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Data ini digunakan untuk faktur, profil etalase publik, dan indexing mesin pencari.</p>
</div>
</div>
<span class="px-space-sm py-1 bg-primary-container/10 text-primary font-label-sm text-label-sm rounded-full font-bold">Profil Terverifikasi</span>
</div>
<!-- Logo & Favicon Management -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg pb-space-lg mb-space-lg">
<!-- Main Logo Box -->
<div class="lg:col-span-2 flex flex-col md:flex-row items-start md:items-center gap-space-lg bg-surface-container-low p-space-md rounded-xl">
<div class="w-32 h-32 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col items-center justify-center p-3 text-center shrink-0"><div class="w-12 h-12 rounded-lg flex items-center justify-center mb-1 shadow-sm" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-[28px]">storefront</span></div><span class="leading-tight font-extrabold tracking-tight text-[16px]" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0);">Zelva Shop</span><span class="text-[9px] font-bold tracking-widest uppercase" style="color: rgb(144, 77, 0);">Official Store</span></div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Logo Utama Etalase</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 mb-space-sm">
              Format yang didukung: PNG atau SVG latar transparan. Maksimal 2MB, rasio proporsional horizontal atau 1:1.
            </p>
<div class="flex items-center gap-space-sm flex-wrap">
<button class="h-9 px-space-md rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md flex items-center gap-space-xs transition-colors shadow-sm" type="button" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span class="material-symbols-outlined text-[16px]">upload</span>
<span>Unggah Logo Baru</span>
</button>
<button class="h-9 px-space-md rounded-lg bg-error-container text-on-error-container hover:opacity-90 font-label-md text-label-md transition-opacity" type="button">
<span>Hapus</span>
</button>
</div>
</div>
</div>
<!-- Favicon Box -->
<div class="flex items-center gap-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="w-14 h-14 rounded-lg bg-surface-container-lowest shadow-sm flex items-center justify-center text-primary shrink-0 relative">
<span class="material-symbols-outlined text-[24px]">eco</span>
<span class="absolute bottom-1 right-1 text-[9px] font-bold bg-surface-container px-1 rounded text-on-surface-variant">32px</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Favicon Tab Browser</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ikon browser 32x32px .ico / .png</span>
<button class="mt-2 text-primary font-label-sm text-label-sm font-bold flex items-center gap-1 hover:underline text-left" type="button" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span>Ganti Favicon</span>
<span class="material-symbols-outlined text-[14px]">edit</span>
</button>
</div>
</div>
</div>
<!-- Core Details Form -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div>
<div class="flex items-center justify-between mb-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold">Nama Resmi Toko</label>
<span class="font-label-sm text-label-sm text-on-surface-variant">21/50</span>
</div>
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" type="text" value="Zelva Shop Indonesia">
</div>
<div>
<div class="flex items-center justify-between mb-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold">Slogan / Tagline Toko</label>
<span class="font-label-sm text-label-sm text-on-surface-variant">52/80</span>
</div>
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" type="text" value="Belanja Pangan &amp; Sayur Segar Langsung dari Petani Lokal">
</div>
<div class="md:col-span-2">
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1.5">Deskripsi Toko (SEO, Google Meta &amp; Footer)</label>
<textarea class="w-full p-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" rows="3">Pusat pemenuhan kebutuhan pangan harian keluarga: aneka sayur mayur hidroponik, buah musiman segar, daging sapi higienis, serta rempah dapur berkualitas tinggi langsung dipetik dan dikirim dengan proteksi rantai dingin terpadu.</textarea>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1.5">Email Kontak Resmi</label>
<div class="relative">
<span class="material-symbols-outlined text-on-surface-variant absolute left-space-md top-1/2 -translate-y-1/2 text-[18px]">mail</span>
<input class="w-full h-11 pl-11 pr-24 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" type="email" value="bantuan@tokosegar.co.id">
<span class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 text-primary font-label-sm text-label-sm font-bold bg-primary/10 px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
            </span>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1.5">WhatsApp Customer Care</label>
<div class="relative">
<span class="material-symbols-outlined text-on-surface-variant absolute left-space-md top-1/2 -translate-y-1/2 text-[18px]">chat</span>
<input class="w-full h-11 pl-11 pr-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" type="text" value="+62 812-9988-7711">
<span class="absolute right-3 top-1/2 -translate-y-1/2 font-label-sm text-label-sm text-primary font-medium">WhatsApp API Aktif</span>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1.5">Alamat Kantor &amp; Hub Utama</label>
<textarea class="w-full p-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" rows="3">Komp. Pergudangan Eco-Hub Blok B3, Jl. TB Simatupang No. 88, Cilandak, Jakarta Selatan, DKI Jakarta 12430</textarea>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1.5">Jam Operasional Etalase &amp; Pengiriman</label>
<textarea class="w-full p-space-md bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" rows="3">Senin - Minggu: 06:00 - 21:00 WIB (Pengiriman Same Day s/d 17:00 WIB, Instant kurir s/d 20:30 WIB)</textarea>
</div>
</div>
</section>
<!-- Section 2: Pengelola Banner Beranda -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgba(122, 62, 0, 0.12);">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pengelola Banner Beranda (Homepage Sliders)</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Urutkan banner dengan menarik ikon pegangan (drag handle). Banner teratas akan ditampilkan pertama kali.</p>
</div>
<button class="h-10 px-space-md rounded-lg bg-primary-container text-on-primary hover:opacity-90 font-label-md text-label-md flex items-center gap-space-xs transition-opacity self-start sm:self-auto shrink-0 shadow-sm" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">add</span>
<span>Tambah Banner Baru</span>
</button>
</div>
<!-- Banner List Container -->
<div class="space-y-space-sm">
<!-- Banner Item 1 -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between p-space-md bg-surface-container-low hover:bg-surface-container transition-colors rounded-xl gap-space-md group">
<div class="flex items-center gap-space-md w-full lg:w-auto">
<button class="cursor-grab active:cursor-grabbing text-on-surface-variant hover:text-on-surface p-1" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[22px]">drag_indicator</span>
</button>
<div class="w-28 h-16 rounded-lg overflow-hidden shrink-0 bg-surface-container-high relative shadow-sm">
<img class="w-full h-full object-cover" data-alt="A lush Indonesian agricultural promo banner mockup with vivid green background, showcasing fresh organic leafy greens, crisp broccoli, and ripe tomatoes with an attractive promotional tag in warm golden hues, professional product commercial photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAImPSec3XogYlmpJU5FEJbFqEJmlVq776TEKqYrU-J_Y7XY1eXXF7M_bzM7PBOb0fJBNoxKZKf8hKuRfe-4bjn3zq5akD2PpB4Rg-LzVjG50DgED0wecEM3VjOK1JYzsS2D0iz1_GcahMhkGBs-jv49hslDN-O2l1DRPHv96dxXFMm0_3lpWHvKCaLFC3XKS13ZC8z64E2Z2Z8cIgNmhP6_QP4_HCzi_oYJXvsxVd2">
<span class="absolute bottom-1 right-1 bg-on-background/80 text-surface-container-lowest font-label-sm text-[10px] px-1 rounded">16:9</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-[15px] text-on-surface font-bold truncate">Promo Panen Raya &amp; Diskon Sayur Hidroponik</span>
<span class="bg-primary/10 text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">Aktif / Ditampilkan</span>
</div>
<div class="flex items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant mt-1 flex-wrap">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">link</span>
<span>/kategori/pangan-segar</span>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">calendar_month</span>
<span>01 Mei 2024 - 31 Mei 2024</span>
</span>
</div>
</div>
</div>
<div class="flex items-center justify-between w-full lg:w-auto gap-space-lg border-t lg:border-t-0 pt-space-xs lg:pt-0">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<div class="flex items-center gap-space-xs">
<button class="p-2 text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Banner Item 2 -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between p-space-md bg-surface-container-low hover:bg-surface-container transition-colors rounded-xl gap-space-md group">
<div class="flex items-center gap-space-md w-full lg:w-auto">
<button class="cursor-grab active:cursor-grabbing text-on-surface-variant hover:text-on-surface p-1" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[22px]">drag_indicator</span>
</button>
<div class="w-28 h-16 rounded-lg overflow-hidden shrink-0 bg-surface-container-high relative shadow-sm">
<img class="w-full h-full object-cover" data-alt="Vibrant cold-chain grocery courier on an eco-friendly scooter delivery concept with insulated mint emerald box, clean studio setting, soft daylighting, high-resolution fresh delivery promotional badge." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA0656D_XMHiEEFmvT4VhrRyelAGgK4UODHEHEw_95a5CcYu16G9R653iGfbAgwLYD1igmwdsghGkv8HYa-ATm0bYzHueAC8qZUAz3acycOjSi5hVdlpmMePdb_0QFkJKPIoobTAhU8FlISIvviJGYFolEHJ5T4UhIdtXrHaPqz_PQIZz-VSmzKrQXALaYO7lmJKqTfyQnxPhYIqKweVZdYMUqft3WTDlPS67_N2r28">
<span class="absolute bottom-1 right-1 bg-on-background/80 text-surface-container-lowest font-label-sm text-[10px] px-1 rounded">16:9</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-[15px] text-on-surface font-bold truncate">Bebas Ongkir Cold-Chain Min. Belanja Rp 150rb</span>
<span class="bg-primary/10 text-primary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">Aktif / Ditampilkan</span>
</div>
<div class="flex items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant mt-1 flex-wrap">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">link</span>
<span>/promo/bebas-ongkir</span>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">all_inclusive</span>
<span>Selalu Aktif</span>
</span>
</div>
</div>
</div>
<div class="flex items-center justify-between w-full lg:w-auto gap-space-lg border-t lg:border-t-0 pt-space-xs lg:pt-0">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<div class="flex items-center gap-space-xs">
<button class="p-2 text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Banner Item 3 -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between p-space-md bg-surface-container-low hover:bg-surface-container transition-colors rounded-xl gap-space-md group opacity-80 hover:opacity-100">
<div class="flex items-center gap-space-md w-full lg:w-auto">
<button class="cursor-grab active:cursor-grabbing text-on-surface-variant hover:text-on-surface p-1" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[22px]">drag_indicator</span>
</button>
<div class="w-28 h-16 rounded-lg overflow-hidden shrink-0 bg-surface-container-high relative shadow-sm">
<img class="w-full h-full object-cover" data-alt="Exquisite close-up cut of fresh marbled Australian Wagyu beef steak and glistening Norwegian salmon fillet served on crushed ice bed with lemon slices, gourmet high-end culinary photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDClWnzW72zGpgldu8hixXcIXimlM15UylMQd037Y2PAp-VSL1X0SdUjUHoj5haDhOytxRcnS_swj0K7PzavqLnkZaIIJTNQiCdwcv6fj9ZXuE5z0eSs0TDgjIfYh4ktCLMFKGuB5pHAlvijN_AdJ-ROgX-t2ROwFCEx9EbPdDaPP6kq8i5xAJpZH_s6RLsZ93snSSkUvEmMJCeNFdG02EHvp4GmM8LeXQoQhXBdiA7">
<span class="absolute bottom-1 right-1 bg-on-background/80 text-surface-container-lowest font-label-sm text-[10px] px-1 rounded">16:9</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-[15px] text-on-surface font-bold truncate">Daging Sapi Wagyu &amp; Salmon Segar Impor</span>
<span class="bg-surface-container-highest text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">Dijadwalkan</span>
</div>
<div class="flex items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant mt-1 flex-wrap">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">link</span>
<span>/kategori/daging-seafood</span>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">schedule</span>
<span>Draft - Mulai 01 Juni 2024</span>
</span>
</div>
</div>
</div>
<div class="flex items-center justify-between w-full lg:w-auto gap-space-lg border-t lg:border-t-0 pt-space-xs lg:pt-0">
<label class="relative inline-flex items-center cursor-pointer">
<input class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
<div class="flex items-center gap-space-xs">
<button class="p-2 text-on-surface-variant hover:text-primary hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-error hover:bg-surface-container-lowest rounded-lg transition-colors" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700;">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Pengaturan Pengiriman & Ekspedisi -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm" style="background-color: rgb(255, 255, 255); border: 1px solid rgba(122, 62, 0, 0.12);">
<div class="flex items-center gap-space-sm mb-space-lg">
<span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center" style="background-color: rgb(122, 62, 0); color: rgb(255, 248, 225);">
<span class="material-symbols-outlined text-[20px]">local_shipping</span>
</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Konfigurasi Ekspedisi &amp; Jangkauan Pengiriman</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Atur regulasi subsidi bebas ongkir serta integrasi kurir instan dan logistik berpendingin.</p>
</div>
</div>
<!-- Free Shipping Subsidies Rule -->
<div class="bg-surface-container-low p-space-lg rounded-xl mb-space-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md mb-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">redeem</span>
<div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">Subsidi Bebas Ongkir Otomatis</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Potongan ongkos kirim langsung dipotong di keranjang saat memenuhi nominal minimum belanja.</p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" type="checkbox">
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Minimal Belanja untuk Bebas Ongkir</label>
<div class="relative">
<span class="absolute left-space-md top-1/2 -translate-y-1/2 font-label-md text-label-md text-on-surface-variant font-bold">Rp</span>
<input class="w-full h-11 pl-12 pr-space-md bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" type="text" value="150.000">
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1 block">Berlaku untuk total belanja produk segar (sebelum PPN).</span>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Maksimal Subsidi Ongkir per Transaksi</label>
<div class="relative">
<span class="absolute left-space-md top-1/2 -translate-y-1/2 font-label-md text-label-md text-on-surface-variant font-bold">Rp</span>
<input class="w-full h-11 pl-12 pr-space-md bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" type="text" value="25.000">
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1 block">Kelebihan ongkir ditanggung oleh pembeli pada saat checkout.</span>
</div>
</div>
</div>
<!-- Courier Logistics Options -->
<div class="mb-space-lg">
<label class="block font-label-md text-label-md text-on-surface font-bold mb-space-sm">Mitra Ekspedisi &amp; Layanan Terintegrasi</label>
<div class="space-y-space-xs">
<!-- Courier 1: TokoSegar Express -->
<label class="flex items-start gap-space-md p-space-md bg-surface-container-low hover:bg-surface-container rounded-xl cursor-pointer transition-colors">
<input checked="" class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-bold">TokoSegar Express (Armada Internal Cold-Chain)</span>
<span class="bg-primary-container text-on-primary font-label-sm text-[10px] px-2 py-0.5 rounded-full font-bold uppercase">Rekomendasi Utama</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Layanan pengantaran Instant (&lt; 2 Jam) &amp; Sameday dilengkapi thermal box berinsulasi pendingin untuk menjaga kualitas sayur &amp; susu segar.</span>
</div>
<span class="font-label-sm text-label-sm font-semibold text-primary shrink-0 self-start sm:self-center">Prioritas #1</span>
</div>
</label>
<!-- Courier 2: GoSend -->
<label class="flex items-start gap-space-md p-space-md bg-surface-container-low hover:bg-surface-container rounded-xl cursor-pointer transition-colors">
<input checked="" class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">GoSend Instant &amp; Sameday</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Terintegrasi otomatis via Gojek On-Demand API, tarif dinamis real-time, jangkauan maksimal 40 KM dari Hub Jakarta.</span>
</div>
<span class="font-label-sm text-label-sm font-semibold text-primary shrink-0 self-start sm:self-center">API Terhubung</span>
</div>
</label>
<!-- Courier 3: GrabExpress -->
<label class="flex items-start gap-space-md p-space-md bg-surface-container-low hover:bg-surface-container rounded-xl cursor-pointer transition-colors">
<input checked="" class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">GrabExpress Instant</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Penjemputan instan armada motor Grab, live tracking lokasi kurir untuk pesanan prioritas pelanggan.</span>
</div>
<span class="font-label-sm text-label-sm font-semibold text-primary shrink-0 self-start sm:self-center">API Terhubung</span>
</div>
</label>
<!-- Courier 4: Anteraja -->
<label class="flex items-start gap-space-md p-space-md bg-surface-container-low/60 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors opacity-75">
<input class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Anteraja Same Day / Next Day Reguler</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Non-aktif. Khusus paket bumbu kering dan komoditas non-perishable.</span>
</div>
<span class="font-label-sm text-label-sm font-medium text-on-surface-variant shrink-0 self-start sm:self-center">Non-Aktif</span>
</div>
</label>
<!-- Courier 5: JNE YES -->
<label class="flex items-start gap-space-md p-space-md bg-surface-container-low/60 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors opacity-75">
<input class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">JNE YES (Yakin Esok Sampai) Khusus Luar Kota</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Non-aktif. Pengiriman antar kota belum didukung untuk cabang Hub Jakarta Selatan.</span>
</div>
<span class="font-label-sm text-label-sm font-medium text-on-surface-variant shrink-0 self-start sm:self-center">Non-Aktif</span>
</div>
</label>
</div>
</div>
<!-- Packaging Safeguards -->
<div class="p-space-md bg-surface-container-low rounded-xl">
<label class="flex items-start gap-space-md cursor-pointer">
<input checked="" class="mt-1 w-5 h-5 rounded bg-surface-container-lowest text-primary-container focus:ring-primary accent-primary-container" type="checkbox">
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Wajibkan Thermal Ice Gel Pack untuk Produk Daging &amp; Susu Segar</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Sistem akan secara otomatis menyertakan instruksi pengemasan dingin tanpa membebankan biaya tambahan pada pembeli (Biaya ditanggung TokoSegar).</span>
</div>
</label>
</div>
</section>
</div>
<!-- Sticky Bottom Action Bar -->
<div class="fixed bottom-0 left-64 right-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md px-space-xl py-space-md shadow-[0_-4px_16px_rgba(0,0,0,0.06)]" style="background-color: rgba(255, 248, 225, 0.95); border-top: 1px solid rgba(122, 62, 0, 0.15);">
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md max-w-7xl mx-auto">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-2.5 rounded-full bg-tertiary-container animate-pulse"></span>
<span class="font-body-md text-body-md text-on-surface font-medium">Ada 2 perubahan yang belum disimpan pada tab <strong class="font-semibold text-primary">Umum &amp; Pengiriman</strong>.</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<button class="h-11 px-space-lg rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg transition-colors" type="button">
          Batalkan Perubahan
        </button>
<button class="h-11 px-space-xl rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg flex items-center gap-space-xs transition-colors shadow-md" type="button" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-weight: 700; border: 1px solid rgb(230, 157, 0);">
<span class="material-symbols-outlined text-[20px]">check</span>
<span>Simpan Pengaturan</span>
</button>
</div>
</div>
</div>
</div></main></div>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#FFFFFF" class="w-7 h-7 md:w-8 md:h-8"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.047-.344-1.781-.656-3.109-1.344-5.141-4.5-5.297-4.703-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.625-.391.828-.391.203 0 .406.016.594.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.703.813 2 .953.297.156.484.219.563.344.078.125.078.719-.172 1.422z"></path></svg></a><script>
(function(){var btn=document.getElementById('admin-menu-btn');var aside=document.getElementById('admin-sidebar');var back=document.getElementById('admin-sidebar-backdrop');if(!btn||!aside||!back){return;}function setOpen(open){aside.classList.toggle('hidden',!open);aside.classList.toggle('flex',open);back.classList.toggle('hidden',!open);btn.setAttribute('aria-expanded',open?'true':'false');}btn.addEventListener('click',function(){setOpen(aside.classList.contains('hidden'));});back.addEventListener('click',function(){setOpen(false);});aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setOpen(false);});});})();
</script></body></html>