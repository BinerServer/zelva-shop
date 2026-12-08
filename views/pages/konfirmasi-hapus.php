<?php
// Zelva Shop — Konfirmasi Hapus Produk (/halaman/konfirmasi-hapus)
// Layar export Google Stitch "TokoSegar" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-tint":"#E67E00","outline":"#9E6B3B","tertiary-container":"#FF8F00","surface-bright":"#FFF8E1","inverse-on-surface":"#FFF8E1","background":"#FFF8E1","on-secondary":"#ffffff","on-secondary-fixed":"#7A3E00","surface-container":"#FFEECB","secondary-fixed":"#FFE5B4","surface-dim":"#F5E2B8","on-primary":"#7A3E00","primary-fixed":"#FFB81C","on-secondary-fixed-variant":"#7A3E00","on-secondary-container":"#7A3E00","inverse-surface":"#4E2600","on-error-container":"#93000a","on-tertiary-container":"#FFF8E1","on-tertiary-fixed":"#2a1800","primary":"#E67E00","on-surface":"#7A3E00","secondary-container":"#FFB81C","tertiary-fixed":"#ffddb6","on-error":"#ffffff","tertiary-fixed-dim":"#ffb959","on-tertiary-fixed-variant":"#643f00","on-primary-container":"#7A3E00","on-tertiary":"#ffffff","surface":"#FFF8E1","on-surface-variant":"#7A3E00","on-primary-fixed-variant":"#7A3E00","tertiary":"#784c00","error-container":"#ffdad6","inverse-primary":"#FFB81C","surface-container-highest":"#FFDCA0","secondary":"#8C5319","surface-container-lowest":"#ffffff","surface-variant":"#FFE5B4","on-background":"#7A3E00","surface-container-high":"#FFE5B4","on-primary-fixed":"#7A3E00","surface-container-low":"#FFF5D6","primary-fixed-dim":"#FF8F00","secondary-fixed-dim":"#FFDCA0","outline-variant":"#E6D2B5","primary-container":"#FFB81C","error":"#ba1a1a"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","space-md":"1rem",margin:"2rem",gutter:"1.25rem","gutter-mobile":"0.75rem","space-xl":"2rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",fontWeight:"700"}],"body-md":["14px",{lineHeight:"20px",fontWeight:"400"}],"headline-sm":["18px",{lineHeight:"24px",fontWeight:"600"}],"body-sm":["12px",{lineHeight:"18px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"800"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"700"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"700"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"800"}]}}}};</script></head><body class="bg-[#FFF8E1] font-body-md text-[#7A3E00] antialiased"><aside id="admin-sidebar" class="fixed left-0 top-0 h-full w-64 bg-[#7A3E00] text-[#FFF8E1] z-50 hidden lg:flex flex-col justify-between py-space-md"><div class="flex flex-col gap-space-lg"><div class="px-space-md flex items-center gap-space-sm"><a class="flex items-center gap-space-sm hover:opacity-90 transition-opacity" href="/halaman/admin"><svg class="h-8 w-8 shrink-0" viewBox="0 0 64 64" role="img" aria-label="Zelva Shop Brand Logo"><g stroke="#FF8F00" stroke-width="4" stroke-linecap="round"><line x1="32" y1="4" x2="32" y2="12"/><line x1="32" y1="52" x2="32" y2="60"/><line x1="4" y1="32" x2="12" y2="32"/><line x1="52" y1="32" x2="60" y2="32"/><line x1="12" y1="12" x2="18" y2="18"/><line x1="46" y1="46" x2="52" y2="52"/><line x1="12" y1="52" x2="18" y2="46"/><line x1="46" y1="18" x2="52" y2="12"/></g><circle cx="32" cy="32" r="17" fill="#FFC93C" stroke="#7A3E00" stroke-width="2.5"/><circle cx="23" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><circle cx="41" cy="34" r="2" fill="#FFAB91" opacity="0.7"/><path d="M24 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M34 30 q3 -3.5 6 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/><path d="M24 36 q8 7 16 0" fill="none" stroke="#7A3E00" stroke-width="2.5" stroke-linecap="round"/></svg><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-[#FFB81C] leading-none">TokoSegar</span><span class="font-label-sm text-label-sm text-[#FFF8E1]/80 tracking-wider uppercase">Merchant Portal</span></div></a></div><nav class="flex flex-col gap-1 px-space-sm" data-active-classes="bg-[#FFB81C] text-[#7A3E00] font-bold"><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-dashboard" href="/halaman/admin"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">grid_view</span><span class="font-label-lg text-label-lg">Dashboard</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg bg-[#FFB81C] text-[#7A3E00] font-bold" data-path="admin-produk" href="/halaman/manajemen-produk"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">inventory_2</span><span class="font-label-lg text-label-lg">Produk</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-kategori" href="/halaman/manajemen-kategori"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">category</span><span class="font-label-lg text-label-lg">Kategori</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-pesanan" href="/halaman/manajemen-pesanan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">receipt_long</span><span class="font-label-lg text-label-lg">Pesanan</span></div><span class="bg-error text-on-error font-label-sm text-label-sm px-space-xs rounded-full">14</span></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-pelanggan" href="/halaman/manajemen-pelanggan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">group</span><span class="font-label-lg text-label-lg">Pelanggan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-pembayaran" href="/halaman/manajemen-pembayaran"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">payments</span><span class="font-label-lg text-label-lg">Pembayaran</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-laporan" href="/halaman/laporan-penjualan"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">monitoring</span><span class="font-label-lg text-label-lg">Laporan</span></div></a><a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-[#FFF8E1]/80 hover:bg-[#FFF8E1]/10 hover:text-[#FFF8E1] transition-colors" data-path="admin-pengaturan" href="/halaman/pengaturan-website"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-body-lg">settings</span><span class="font-label-lg text-label-lg">Pengaturan</span></div></a></nav></div><div class="px-space-md"><div class="p-space-sm bg-[#FFF8E1]/10 rounded-lg flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-[#FFB81C]"></span><span class="font-label-sm text-label-sm text-[#FFF8E1]">Hub Segar Jakarta</span></div><span class="material-symbols-outlined text-body-md text-[#FFF8E1]/70">swap_horiz</span></div></div></aside><div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" aria-hidden="true"></div><div class="pl-0 lg:pl-64"><header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-[#FFFFFF]/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(122,62,0,0.06)] z-40 flex items-center justify-between px-margin"><button id="admin-menu-btn" type="button" aria-label="Buka menu admin" aria-expanded="false" class="lg:hidden shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><div class="flex items-center gap-space-sm"><a class="font-label-md text-label-md text-[#7A3E00] hover:text-[#E67E00] transition-colors" href="/halaman/admin">TokoSegar Admin</a><span class="font-body-sm text-body-sm text-outline">/</span><a class="font-label-md text-label-md text-[#E67E00] hover:underline" href="/halaman/manajemen-produk">Katalog Produk &amp; Inventaris</a></div><div class="flex items-center gap-space-lg"><div class="hidden md:flex items-center bg-[#FFF8E1] rounded-full px-space-md py-space-xs w-64 border border-[#E6D2B5]/50"><span class="material-symbols-outlined text-outline text-body-md mr-space-xs">search</span><input class="w-full bg-transparent border-0 focus:outline-none font-body-sm text-body-sm text-[#7A3E00] placeholder:text-[#9E6B3B]" placeholder="Cari SKU, no order..." type="text"></div><div class="flex items-center gap-space-xs bg-[#FFB81C] px-space-sm py-space-xs rounded-full"><span class="w-2 h-2 rounded-full bg-[#7A3E00]"></span><span class="font-label-sm text-label-sm text-[#7A3E00] font-bold">Toko Buka</span></div><button aria-label="Pemberitahuan Pesanan" class="relative p-space-xs text-[#7A3E00] hover:text-[#E67E00] transition-colors"><span class="material-symbols-outlined">notifications</span><span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span></button><div class="flex items-center gap-space-sm pl-space-sm border-l border-[#E6D2B5]"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxpv7YDN5X9R0Hk3lYBl2MzTNQ12RsiNWt-vj25aGk38XYhRIzXjCVQFqtj04Fo_1-e4hYWQQOMpimQtpxEWpiIV_50kNE752HEc16TYEb3KkjI6hQtYJK_lSKhs_u_vFuaopeR8BPN2kqQf3CBNry-JFEibTsyZgbT6rekv8pu7M5zIUuLQm4TcwWZp28zNRZg7tE0QyqQMiLhkLmKwfq-_koIQXOK1M5YEfHVQI-"><div class="hidden sm:flex flex-col text-left"><span class="font-label-md text-label-md text-[#7A3E00]">Admin Utama</span><span class="font-body-sm text-body-sm text-outline">Super Administrator</span></div></div></div></header><main class="w-full pt-16 bg-[#FFF8E1]"><div class="flex flex-col w-full relative">
<!-- TOP CONTEXT BAR & PATTERN SWITCHER (FOR DESIGN / DEV INSPECTION) -->
<section class="w-full bg-[#FFFFFF] px-margin py-space-md shadow-sm border-b border-[#E6D2B5]/40 z-10 flex flex-wrap items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-xl bg-[#FFB81C]/20 flex items-center justify-center text-[#E67E00]">
<span class="material-symbols-outlined text-headline-sm">rule_settings</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-[#7A3E00]">Katalog Produk &amp; Inventaris</span>
<span class="bg-[#FFB81C] text-[#7A3E00] font-label-sm text-label-sm px-space-xs py-0.5 rounded-full font-bold">48 Item Aktif</span>
</div>
<span class="font-body-sm text-body-sm text-[#8C5319]">Desain Sistem &amp; Pola Konfirmasi Hapus Produk (Destructive Flow Patterns)</span>
</div>
</div>
<!-- Mode Selector & Pattern Showcase Controls -->
<div class="flex items-center gap-space-sm bg-[#FFF8E1] p-1 rounded-xl border border-[#E6D2B5]/50">
<button class="pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all bg-[#FFB81C] text-[#7A3E00] shadow-sm font-bold flex items-center gap-1.5" id="btn-showcase-all" onclick="switchView('side-by-side')">
<span class="material-symbols-outlined text-body-lg">dashboard</span>
<span>Perbandingan Semua Pola</span>
</button>
<button class="pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all text-[#7A3E00] hover:bg-[#FFFFFF]/60 flex items-center gap-1.5" id="btn-showcase-live" onclick="switchView('interactive-overlay')">
<span class="material-symbols-outlined text-body-lg">layers</span>
<span>Mode Overlay Live Table</span>
</button>
<div class="h-4 w-px bg-[#E6D2B5] mx-1"></div>
<button class="px-space-md py-space-xs rounded-lg font-label-md text-label-md bg-[#FFF8E1] text-[#7A3E00] hover:bg-[#FFB81C]/30 transition-colors flex items-center gap-1.5 font-semibold" onclick="triggerToastDemo()">
<span class="material-symbols-outlined text-body-lg text-[#E67E00]">send</span>
<span>Tes Toast Undo</span>
</button>
</div>
</section>
<!-- VIEWPORT 1: SIDE-BY-SIDE PATTERN SHOWCASE (Primary High-Density Inspector View) -->
<div class="w-full px-margin py-space-lg flex flex-col gap-space-xl" id="view-side-by-side">
<!-- Header Banner -->
<div class="w-full bg-[#FFFFFF] border border-[#E6D2B5]/60 p-space-lg rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex flex-col gap-1 max-w-2xl">
<div class="flex items-center gap-space-xs text-[#E67E00] font-label-md text-label-md">
<span class="material-symbols-outlined text-body-md">verified_user</span>
<span>Panduan UX Transaksi TokoSegar - Penanganan Data Kritis</span>
</div>
<p class="font-body-md text-body-md text-[#7A3E00]">
          Pola hapus terbagi menjadi tiga tingkatan proteksi: Konfirmasi Kritis Tanpa Hambatan (Pola 1), Proteksi Kunci Pesanan Berjalan (Pola 2), dan Umpan Balik Instan Berdurasi dengan Tombol Pembatalan (Pola 3).
        </p>
</div>
<div class="flex items-center gap-space-sm">
<button class="px-space-md py-2.5 rounded-lg bg-error-container text-on-error-container font-label-lg text-label-lg hover:bg-error/20 transition-all flex items-center gap-2" onclick="openModal('modal-pattern-1')">
<span class="material-symbols-outlined text-body-md">delete</span>
<span>Buka Modal Hapus</span>
</button>
<button class="px-space-md py-2.5 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed font-label-lg text-label-lg hover:bg-tertiary-fixed-dim transition-all flex items-center gap-2" onclick="openModal('modal-pattern-2')">
<span class="material-symbols-outlined text-body-md">lock</span>
<span>Buka Modal Terkunci</span>
</button>
</div>
</div>
<!-- Grid of 3 Core Patterns Laid Out Side-by-Side -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- PATTERN 1 CARD -->
<div class="lg:col-span-6 flex flex-col bg-[#FFFFFF] border border-[#E6D2B5]/60 rounded-2xl shadow-md overflow-hidden relative">
<div class="bg-error/5 px-space-lg py-space-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-2.5 rounded-full bg-error"></span>
<span class="font-label-lg text-label-lg text-error uppercase tracking-wider">Pola 1 • Dialog Konfirmasi Hapus</span>
</div>
<span class="font-label-sm text-label-sm bg-error/10 text-error px-2 py-0.5 rounded-md">Status: Stok Habis / Siap Hapus</span>
</div>
<div class="p-space-lg flex flex-col gap-space-lg flex-1">
<!-- Modal Header Content -->
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-error-container text-on-error-container flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-headline-md">delete_forever</span>
</div>
<div class="flex flex-col gap-0.5 flex-1 min-w-0">
<div class="flex items-center gap-space-xs flex-wrap">
<h3 class="font-headline-sm text-headline-sm text-[#7A3E00]">Hapus Produk Ini?</h3>
<span class="bg-error-container text-on-error-container font-label-sm text-label-sm px-2 py-0.5 rounded-full">Tindakan Permanen</span>
</div>
<p class="font-body-sm text-body-sm text-[#8C5319]">Produk akan dicabut dari katalog toko dan tidak dapat dipulihkan.</p>
</div>
</div>
<!-- Product Preview Card -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex items-center gap-space-md border border-[#E6D2B5]/50">
<img class="w-16 h-16 rounded-lg object-cover shrink-0 shadow-sm bg-[#FFE5B4]" data-alt="Close up fresh vibrant organic spinach leaves bunch tied with eco-friendly brown twine rustic market light crisp natural green textures farm harvest TokoSegar merchant" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0w-EvrES9qo7r6WL6kMW1WCC7FVPLZY_njKRaI3QfrrWrGvArLkkc2X5SCFr5NXYD33nsKhGaf8rS6nuJ1IJpSE1U2AzXo32uVuQ8IIaoIMga_9q44owvAAzWSDQ9e2b4BVhxPyN9fa2nkoM2Yvm1j-CEj0DmaY5az3feLfiggOsbBOZZZ8XEq3UMXBwcWid49k4ViJV1iVH0Dprj_TlTpjKhmsdOr8g8RwcLjjAd">
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center justify-between gap-2">
<span class="font-label-lg text-label-lg text-[#7A3E00] truncate">Bayam Hijau Organik Cisarua</span>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold shrink-0">Sayur Daun</span>
</div>
<div class="flex items-center gap-space-sm mt-1">
<span class="font-body-sm text-body-sm text-outline font-mono">SKU-BAY-02</span>
<span class="text-outline-variant">•</span>
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 8.500 <span class="font-body-sm text-body-sm text-[#8C5319] font-normal">/ 250g</span></span>
</div>
<div class="flex items-center gap-1.5 mt-1.5">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="font-label-sm text-label-sm text-error font-medium">Stok Habis (0 ikat) • Tidak ada pesanan tertunda</span>
</div>
</div>
</div>
<!-- Caution Callout -->
<div class="bg-error-container/30 rounded-xl p-space-md flex items-start gap-space-sm text-on-error-container">
<span class="material-symbols-outlined text-body-lg text-error shrink-0 mt-0.5">warning</span>
<div class="flex flex-col gap-1">
<span class="font-label-md text-label-md text-error">Peringatan Penghapusan Katalog</span>
<p class="font-body-sm text-body-sm leading-relaxed text-[#7A3E00]">
                Tindakan ini tidak dapat dibatalkan. Menghapus produk akan mencabutnya secara permanen dari etalase TokoSegar dan menghapus data analitik produk terkait. Ketik konfirmasi tidak diperlukan.
              </p>
</div>
</div>
<!-- Action Buttons -->
<div class="pt-space-sm mt-auto flex items-center justify-end gap-space-sm"><a class="px-space-md py-2.5 rounded-lg bg-[#FFF8E1] hover:bg-[#FFEECB] text-[#7A3E00] font-label-lg text-label-lg transition-colors flex items-center justify-center border border-[#E6D2B5]" href="/halaman/manajemen-produk">Batal</a><a class="px-space-lg py-2.5 rounded-lg bg-error text-on-error font-label-lg text-label-lg hover:bg-error/90 transition-all shadow-sm flex items-center gap-2" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-md">delete</span><span>Ya, Hapus Produk</span></a></div>
</div>
</div>
<!-- PATTERN 2 CARD -->
<div class="lg:col-span-6 flex flex-col bg-[#FFFFFF] border border-[#E6D2B5]/60 rounded-2xl shadow-md overflow-hidden relative">
<div class="bg-tertiary-fixed/30 px-space-lg py-space-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
<span class="font-label-lg text-label-lg text-tertiary uppercase tracking-wider">Pola 2 • Blokir Hapus (Proteksi Transaksi Aktif)</span>
</div>
<span class="font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed font-bold px-2 py-0.5 rounded-md">Status: Terkunci Sistem</span>
</div>
<div class="p-space-lg flex flex-col gap-space-lg flex-1">
<!-- Modal Header Content -->
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-headline-md">lock</span>
</div>
<div class="flex flex-col gap-0.5 flex-1 min-w-0">
<div class="flex items-center gap-space-xs flex-wrap">
<h3 class="font-headline-sm text-headline-sm text-[#7A3E00]">Tidak Dapat Menghapus Produk</h3>
<span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded-full">Sedang Dalam Transaksi Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-[#8C5319]">Sistem mencegah kehilangan referensi tagihan dan logistik mitra.</p>
</div>
</div>
<!-- Product Preview Card -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex items-center gap-space-md border border-[#E6D2B5]/50">
<img class="w-16 h-16 rounded-lg object-cover shrink-0 shadow-sm bg-[#FFE5B4]" data-alt="Whole and sliced buttery avocado fruit creamy yellow green texture on natural wooden cutting board organic farmers produce premium quality TokoSegar market lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBHWzj3B_mi1R9sU8hXcaSLejKSS8tO6GXXaHmXEjyc5fU9gdC7JxG4AyD8N-ChPDzJxTvdrApzKPec5MD2zIgaaq68FNNCRtSlAkUqtRApyxa_64FlNsK-DbuLspjGTFOqSBXONcJd9J7XdsiRpQllde9VIXyCXlQJVoIil3Lgx7rGwZDsxWYmOpY0LFKVK97sx4weVMXri3Iuv0CvQD4CY4ZBu2fId4CYebH0z72t">
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center justify-between gap-2">
<span class="font-label-lg text-label-lg text-[#7A3E00] truncate">Alpukat Mentega Super Probolinggo</span>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold shrink-0">Buah Segar</span>
</div>
<div class="flex items-center gap-space-sm mt-1">
<span class="font-body-sm text-body-sm text-outline font-mono">SKU-AVO-01</span>
<span class="text-outline-variant">•</span>
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 38.500 <span class="font-body-sm text-body-sm text-[#8C5319] font-normal">/ 1 kg</span></span>
</div>
<div class="flex items-center gap-1.5 mt-1.5">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
<span class="font-label-sm text-label-sm text-tertiary font-bold">14 Pesanan Berjalan (4 Dikemas, 10 Dalam Pengiriman)</span>
</div>
</div>
</div>
<!-- Active Order Block Notification -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex flex-col gap-space-xs text-[#7A3E00] border border-[#E6D2B5]/50">
<div class="flex items-center gap-space-xs text-tertiary font-label-md text-label-md">
<span class="material-symbols-outlined text-body-md">info</span>
<span>Alasan Sistem Memblokir:</span>
</div>
<p class="font-body-sm text-body-sm leading-relaxed text-[#7A3E00]">
              Produk ini memiliki <strong class="text-[#7A3E00] font-semibold">14 pesanan aktif</strong> yang sedang diproses atau dalam pengiriman kurir. Demi menjaga integritas data riwayat pesanan pelanggan dan invoice, produk tidak dapat dihapus permanen saat ini.
            </p>
<div class="mt-2 pt-2 border-t border-tertiary/10 flex items-start gap-2">
<span class="material-symbols-outlined text-body-md text-[#E67E00] mt-0.5">tips_and_updates</span>
<p class="font-body-sm text-body-sm text-[#7A3E00]">
                Rekomendasi: Anda dapat <strong class="text-[#E67E00] font-semibold">Mengarsipkan Produk</strong> agar tersembunyi dari pencarian pembeli, sementara pesanan berjalan tetap dapat diselesaikan dengan aman.
              </p>
</div>
</div>
<!-- Action Buttons -->
<div class="pt-space-sm mt-auto flex items-center justify-end gap-space-sm"><a class="px-space-md py-2.5 rounded-lg bg-[#FFF8E1] hover:bg-[#FFEECB] text-[#7A3E00] font-label-lg text-label-lg transition-colors flex items-center justify-center border border-[#E6D2B5]" href="/halaman/manajemen-produk">Tutup</a><a class="px-space-lg py-2.5 rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-lg text-label-lg hover:bg-[#FF8F00] transition-all shadow-sm flex items-center gap-2 font-bold" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-md">archive</span><span>Arsipkan Saja (Rekomendasi)</span></a></div>
</div>
</div>
</div>
<!-- PATTERN 3 SECTION: FLOATING UNDO TOAST NOTIFICATIONS & EXPLANATION -->
<div class="w-full bg-[#FFFFFF] border border-[#E6D2B5]/60 rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-[#FFB81C]/20 flex items-center justify-center text-[#E67E00]">
<span class="material-symbols-outlined text-headline-sm">replay</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-[#7A3E00]">Pola 3 • Toast Feedback dengan Aksi Batalkan (Undo Toast)</span>
<span class="font-body-sm text-body-sm text-[#8C5319]">Umpan balik non-intrusif yang memungkinkan merchant mengembalikan produk yang terhapus secara instan.</span>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-outline">Durasi Otomatis: 8 Detik</span>
</div>
</div>
<!-- Toast Card Mockup (Static Display) -->
<div class="w-full bg-[#FFF8E1] p-space-lg rounded-xl flex flex-col md:flex-row items-center justify-between gap-space-lg border border-[#E6D2B5]/40">
<div class="flex items-center gap-space-md w-full md:w-auto">
<!-- The Toast Bar Component -->
<div class="bg-[#4E2600] text-[#FFF8E1] rounded-xl px-space-lg py-3.5 shadow-xl flex items-center gap-space-md max-w-xl w-full">
<div class="w-7 h-7 rounded-full bg-[#FFB81C] text-[#7A3E00] flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-body-md font-bold">check</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-body-sm text-body-sm text-[#FFF8E1] truncate">
                Produk <strong class="text-[#FFB81C] font-semibold">Bayam Hijau Organik</strong> berhasil dihapus dari katalog.
              </span>
<span class="font-label-sm text-label-sm text-[#FFDCA0] font-mono">Tersedia tombol pemulihan darurat</span>
</div>
<div class="flex items-center gap-space-sm shrink-0"><a class="px-space-sm py-1 rounded bg-[#FFB81C]/20 hover:bg-[#FFB81C]/30 text-[#FFB81C] font-label-md text-label-md transition-colors flex items-center gap-1" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-sm">undo</span><span>Urungkan</span><span class="text-[#FFB81C]/80 text-label-sm font-mono ml-0.5">(8s)</span></a><a class="text-[#FFDCA0] hover:text-[#FFF8E1] transition-colors p-1" href="/halaman/manajemen-produk" title="Kembali ke Produk"><span class="material-symbols-outlined text-body-md">close</span></a></div>
</div>
</div>
<div class="flex items-center gap-space-md text-[#7A3E00] font-body-sm text-body-sm"><div class="flex items-center gap-2 bg-[#FFFFFF] px-space-md py-2 rounded-lg border border-[#E6D2B5]/50"><span class="w-2 h-2 rounded-full bg-[#E67E00] animate-ping"></span><span>Optimistic Deletion UX: Item langsung lenyap dari tabel dengan rollback transaksional aman.</span></div><div class="flex items-center gap-space-xs shrink-0"><button class="px-space-md py-2 rounded-lg bg-[#FFFFFF] hover:bg-[#FFEECB] text-[#7A3E00] font-label-md text-label-md transition-colors shrink-0 border border-[#E6D2B5]" onclick="triggerToastDemo()">Simulasikan Toast</button><a class="px-space-md py-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-md text-label-md hover:bg-[#FF8F00] transition-colors flex items-center gap-1 shrink-0 font-bold" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-[18px]">arrow_back</span><span>Kembali ke Produk</span></a></div></div>
</div>
</div>
</div>
<!-- VIEWPORT 2: RICH PRODUCT MANAGEMENT BACKGROUND TABLE WITH LIVE MODAL OVERLAY -->
<div class="w-full flex-col hidden relative" id="view-interactive-overlay">
<!-- Table Toolbar -->
<div class="px-margin py-space-md bg-[#FFF8E1] flex flex-wrap items-center justify-between gap-space-md">
<!-- Search and Filter Bar -->
<div class="flex items-center gap-space-sm flex-1 max-w-xl">
<div class="flex items-center bg-[#FFFFFF] rounded-xl px-space-md py-2 w-full shadow-sm border border-[#E6D2B5]/50">
<span class="material-symbols-outlined text-outline text-body-lg mr-space-xs">search</span>
<input class="w-full bg-transparent border-0 focus:outline-none font-body-md text-body-md text-[#7A3E00] placeholder:text-outline" placeholder="Cari nama produk, SKU, barcode..." type="text" value="">
</div>
<button class="bg-[#FFFFFF] hover:bg-[#FFEECB] px-space-md py-2.5 rounded-xl font-label-md text-label-md text-[#7A3E00] flex items-center gap-2 shadow-sm shrink-0 border border-[#E6D2B5]/50">
<span class="material-symbols-outlined text-body-md">tune</span>
<span>Filter</span>
</button>
</div>
<!-- Action Cluster -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 bg-[#FFFFFF] p-1 rounded-xl border border-[#E6D2B5]/50">
<button class="px-space-md py-1.5 rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-md text-label-md font-bold shadow-sm">Semua (48)</button>
<button class="px-space-md py-1.5 rounded-lg text-[#8C5319] font-label-md text-label-md hover:text-[#7A3E00]">Aktif (42)</button>
<button class="px-space-md py-1.5 rounded-lg text-[#8C5319] font-label-md text-label-md hover:text-[#7A3E00]">Stok Habis (4)</button>
<button class="px-space-md py-1.5 rounded-lg text-[#8C5319] font-label-md text-label-md hover:text-[#7A3E00]">Diarsipkan (2)</button>
</div>
<button class="bg-[#FFB81C] text-[#7A3E00] px-space-md py-2.5 rounded-xl font-label-lg text-label-lg hover:bg-[#FF8F00] transition-colors flex items-center gap-2 shadow-sm font-bold">
<span class="material-symbols-outlined text-body-md">add_circle</span>
<span>Tambah Produk</span>
</button>
</div>
</div>
<!-- Authentic TokoSegar Data Table -->
<div class="px-margin pb-space-xl">
<div class="w-full bg-[#FFFFFF] rounded-2xl shadow-sm overflow-hidden border border-[#E6D2B5]/60">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-[#FFF8E1] text-[#8C5319] font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-space-md pl-space-lg pr-space-sm w-12 text-center">
<input class="w-4 h-4 rounded bg-[#FFF8E1] text-[#E67E00] focus:ring-0" type="checkbox">
</th>
<th class="py-space-md px-space-md">Informasi Produk</th>
<th class="py-space-md px-space-md">Kategori</th>
<th class="py-space-md px-space-md">Harga Satuan</th>
<th class="py-space-md px-space-md">Total Stok</th>
<th class="py-space-md px-space-md">Status Transaksi</th>
<th class="py-space-md pr-space-lg pl-space-md text-right">Aksi</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-[#7A3E00]" id="product-table-body">
<!-- Row 1: Bayam Hijau (Eligible for Delete, No Active Orders) -->
<tr class="hover:bg-[#FFF8E1]/60 transition-colors" id="row-bay-02">
<td class="py-space-md pl-space-lg pr-space-sm text-center">
<input class="w-4 h-4 rounded text-[#E67E00]" type="checkbox">
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm bg-[#FFE5B4] shrink-0" data-alt="Fresh organic green spinach leaves rustic market TokoSegar food photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAchKDNbicT3MVwnPRgbsVoUzGyeg2zl34OXGxOeuqu_DeU5YE9DnziFpbNJi3A6_s4Ef3CbTXn6MrPJu3njQRBHti8A3wvKitT9D1M4mYuimrkcQzHdza73D2Hw488Q7EQ1usTGTtvs_9feFbj7wdlz6IoCS74oIzGyAP2azqGUoUYDL2mYMlHDmhR4f31jALHhL0WLXf-iq7Rn6iZ33_EOL6NCWZ_EqHradx-1rET">
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Bayam Hijau Organik Cisarua</span>
<div class="flex items-center gap-2 text-outline font-body-sm text-body-sm">
<span class="font-mono">SKU-BAY-02</span>
<span>•</span>
<span>Kemasan 250gr</span>
</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold">Sayur Daun</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 8.500</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5 text-error">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="font-label-sm text-label-sm font-bold">0 ikat (Habis)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFF8E1] text-[#7A3E00] border border-[#E6D2B5]">0 Pesanan Aktif</span>
</td>
<td class="py-space-md pr-space-lg pl-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-[#8C5319] hover:text-[#7A3E00] hover:bg-[#FFF8E1] transition-colors" title="Ubah Produk">
<span class="material-symbols-outlined text-body-lg">edit</span>
</button>
<!-- Trigger Pattern 1 Modal -->
<button class="p-2 rounded-lg text-error hover:bg-error-container/50 transition-colors" onclick="openModal('modal-pattern-1')" title="Hapus Produk">
<span class="material-symbols-outlined text-body-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 2: Alpukat Mentega (Locked, Active Orders) -->
<tr class="hover:bg-[#FFF8E1]/60 transition-colors bg-[#FFFFFF]">
<td class="py-space-md pl-space-lg pr-space-sm text-center">
<input class="w-4 h-4 rounded text-[#E67E00]" type="checkbox">
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm bg-[#FFE5B4] shrink-0" data-alt="Cut and whole buttery creamy avocado on wood tray farm harvest TokoSegar marketplace" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCccRZkVBsCuh7jQgzjuatmhCt52rIGyLBdEUCZBTFPu-BYSqcL_1W1gp7pApQ2tn4sUZYbv3kp9ZlMjBXEzwcxTI0XBwsquz7AmjJWRYYZ-QT3XtWuq_Zar0s81BM0ihtZiWb03FF_bprBD8pG5qliaV6oicrDutttPIAibdgWQt6lMqmPkPSotm7uLsd-Tq-OZ5ZdKKu9poi6TQMqiemILNL9FGtJBdpZKN8MO7hk">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Alpukat Mentega Super Probolinggo</span>
<span class="font-label-sm text-label-sm bg-[#FFB81C]/30 text-[#7A3E00] px-1.5 py-0.2 rounded font-bold">Terlaris</span>
</div>
<div class="flex items-center gap-2 text-outline font-body-sm text-body-sm">
<span class="font-mono">SKU-AVO-01</span>
<span>•</span>
<span>1 kg (Isi 3-4 buah)</span>
</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold">Buah Segar</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 38.500</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5 text-[#E67E00]">
<span class="w-2 h-2 rounded-full bg-[#E67E00]"></span>
<span class="font-label-sm text-label-sm font-semibold">45 kg (Tersedia)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-bold">14 Pesanan Berjalan</span>
</td>
<td class="py-space-md pr-space-lg pl-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-[#8C5319] hover:text-[#7A3E00] hover:bg-[#FFF8E1] transition-colors" title="Ubah Produk">
<span class="material-symbols-outlined text-body-lg">edit</span>
</button>
<!-- Trigger Pattern 2 Modal -->
<button class="p-2 rounded-lg text-error hover:bg-error-container/50 transition-colors" onclick="openModal('modal-pattern-2')" title="Hapus Produk (Terkunci)">
<span class="material-symbols-outlined text-body-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 3: Salmon Fillet Sashimi Grade -->
<tr class="hover:bg-[#FFF8E1]/60 transition-colors">
<td class="py-space-md pl-space-lg pr-space-sm text-center">
<input class="w-4 h-4 rounded text-[#E67E00]" type="checkbox">
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm bg-[#FFE5B4] shrink-0" data-alt="Vibrant fresh raw salmon fillet cut with fresh herbs ice bed TokoSegar seafood culinary" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0J5gOnB-kStfxBKgpmsMr0Z4D62Nk1-W1-Glrmjzo06nPtcnftY2LFVABqNJS4QA3iv4CWPDeJlUQywKPVH-yO5EsbLCb_73irUj3YA157ZVdrsr0rD8Y_TetKualNz5hH8jH1NEQR_5WTJXN_JAOZGMLZvj_RZlKVLmWRoyMjJ5hlMrjsXY0LF4uejVU1Ulx9miR2FaehGr76tGe9IHiYFnxn6Al3wCrFm-g6DzX">
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Salmon Fillet Sashimi Grade Norwegia</span>
<div class="flex items-center gap-2 text-outline font-body-sm text-body-sm">
<span class="font-mono">SKU-SAL-99</span>
<span>•</span>
<span>Vacuum Pack 500gr</span>
</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold">Daging &amp; Seafood</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 145.000</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5 text-[#E67E00]">
<span class="w-2 h-2 rounded-full bg-[#E67E00]"></span>
<span class="font-label-sm text-label-sm font-semibold">18 pack</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFF8E1] text-[#7A3E00] border border-[#E6D2B5]">3 Pesanan Selesai</span>
</td>
<td class="py-space-md pr-space-lg pl-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-[#8C5319] hover:text-[#7A3E00] hover:bg-[#FFF8E1] transition-colors">
<span class="material-symbols-outlined text-body-lg">edit</span>
</button>
<button class="p-2 rounded-lg text-error hover:bg-error-container/50 transition-colors" onclick="openModal('modal-pattern-1')">
<span class="material-symbols-outlined text-body-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Brokoli Hidroponik Lembang -->
<tr class="hover:bg-[#FFF8E1]/60 transition-colors">
<td class="py-space-md pl-space-lg pr-space-sm text-center">
<input class="w-4 h-4 rounded text-[#E67E00]" type="checkbox">
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm bg-[#FFE5B4] shrink-0" data-alt="Fresh green hydroponic broccoli florets water mist droplets natural clean green aesthetic TokoSegar market" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVAdsO1n0HQvD8CUaRKfDeCa_qOwuMKtWgneoWmU5a6SCqWDb5WpL-ikPx7laJiWQh3LvnJy3vgb1EN5oHw8Tp3w4l-EriNOMJhub848nOyrnjoUKuM6RMgfSEYoJD6pTSqLEHaydLj1ctxs46mC6trUMBKNCrb2DQnJY0mpw8HB2Ciinf2cWsa1iONkEHqO2Ocrsomi2sryIP1wHqH0kHsodNRqwiqInScMOp1pUs">
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Brokoli Hidroponik Lembang Super</span>
<div class="flex items-center gap-2 text-outline font-body-sm text-body-sm">
<span class="font-mono">SKU-BRO-08</span>
<span>•</span>
<span>500gr pack</span>
</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold">Sayur Mayur</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 19.800</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5 text-[#E67E00]">
<span class="w-2 h-2 rounded-full bg-[#E67E00]"></span>
<span class="font-label-sm text-label-sm font-semibold">82 pack</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-bold">2 Pesanan Berjalan</span>
</td>
<td class="py-space-md pr-space-lg pl-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-[#8C5319] hover:text-[#7A3E00] hover:bg-[#FFF8E1] transition-colors">
<span class="material-symbols-outlined text-body-lg">edit</span>
</button>
<button class="p-2 rounded-lg text-error hover:bg-error-container/50 transition-colors" onclick="openModal('modal-pattern-2')">
<span class="material-symbols-outlined text-body-lg">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 5: Daging Wagyu Slice A5 -->
<tr class="hover:bg-[#FFF8E1]/60 transition-colors">
<td class="py-space-md pl-space-lg pr-space-sm text-center">
<input class="w-4 h-4 rounded text-[#E67E00]" type="checkbox">
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm bg-[#FFE5B4] shrink-0" data-alt="Marbled Japanese wagyu beef slice raw gourmet meat tray luxury restaurant presentation TokoSegar gourmet butcher" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiawGVdjzwPrEtQ6WQ13TPahrRGTmcJHHu9Ldhrk0obd3ba9TTt2qIrKtgVQatNMbqUeFp8JEpraCCZYHyiV24KcadLC5jdvHjtCN3Y5rvMvMVtefP6alBjBpTkiBz-_cmBu945I9jDDk5UiFmFQ6-2XvaxKsfJXMqFpK_vpGX6ZxN1FSXY2znDkF_8txFH2U7C-IT0zTQxKgKwUYMuasnmTYM9YN30mkQNn_mHrGq">
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Daging Wagyu Slice Sukiyaki A5 Meltique</span>
<div class="flex items-center gap-2 text-outline font-body-sm text-body-sm">
<span class="font-mono">SKU-WAG-05</span>
<span>•</span>
<span>Tray 250gr</span>
</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold">Daging Sapi</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 235.000</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-1.5 text-[#E67E00]">
<span class="w-2 h-2 rounded-full bg-[#E67E00]"></span>
<span class="font-label-sm text-label-sm font-semibold">12 tray</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-[#FFF8E1] text-[#7A3E00] border border-[#E6D2B5]">0 Pesanan Aktif</span>
</td>
<td class="py-space-md pr-space-lg pl-space-md text-right">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-[#8C5319] hover:text-[#7A3E00] hover:bg-[#FFF8E1] transition-colors">
<span class="material-symbols-outlined text-body-lg">edit</span>
</button>
<button class="p-2 rounded-lg text-error hover:bg-error-container/50 transition-colors" onclick="openModal('modal-pattern-1')">
<span class="material-symbols-outlined text-body-lg">delete</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination Bar -->
<div class="px-space-lg py-space-md bg-[#FFFFFF] flex items-center justify-between border-t border-[#E6D2B5]/40">
<span class="font-body-sm text-body-sm text-[#8C5319]">Menampilkan 1-5 dari 48 produk</span>
<div class="flex items-center gap-space-xs">
<button class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8C5319] hover:bg-[#FFF8E1] transition-colors">
<span class="material-symbols-outlined text-body-md">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-sm text-label-sm font-bold">1</button>
<button class="w-8 h-8 rounded-lg hover:bg-[#FFF8E1] text-[#7A3E00] font-label-sm text-label-sm">2</button>
<button class="w-8 h-8 rounded-lg hover:bg-[#FFF8E1] text-[#7A3E00] font-label-sm text-label-sm">3</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8C5319] hover:bg-[#FFF8E1] transition-colors">
<span class="material-symbols-outlined text-body-md">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</div>
<!-- MODAL BACKDROP CONTAINER (Used by both views when a dialog is opened) -->
<div class="fixed inset-0 z-50 bg-[#7A3E00]/50 backdrop-blur-sm hidden items-center justify-center p-4 transition-opacity duration-200" id="modal-backdrop">
<!-- MODAL INSTANCE 1: CONFIRMATION MODAL -->
<div class="hidden w-full max-w-lg bg-[#FFFFFF] rounded-2xl shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-150 border border-[#E6D2B5]" id="modal-pattern-1">
<div class="p-space-lg flex flex-col gap-space-lg">
<!-- Header with Danger Circular Icon -->
<div class="flex items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-error-container text-on-error-container flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-headline-md">delete_forever</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs flex-wrap">
<h3 class="font-headline-sm text-headline-sm text-[#7A3E00]">Hapus Produk Ini?</h3>
<span class="bg-error-container text-on-error-container font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">Tindakan Permanen</span>
</div>
<p class="font-body-sm text-body-sm text-[#8C5319]">Katalog akan diperbarui secara langsung di aplikasi konsumen.</p>
</div>
</div>
<button class="text-outline hover:text-[#7A3E00] transition-colors p-1" onclick="closeModals()">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Product Preview Card -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex items-center gap-space-md border border-[#E6D2B5]/50">
<img class="w-16 h-16 rounded-lg object-cover shrink-0 shadow-sm bg-[#FFE5B4]" data-alt="Fresh crisp organic spinach bundle eco paper tie TokoSegar product showcase" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB55W5NSQnHC-3aIQbcCSBaW--IeyPsRxPjvRb-37LkO6knPxlGdNgNTsCW6CUahHUc3OacDTt94sSu-palpmbUl0lnGL8Uivnc3pI46DzqQxJmh_6gCcEctgObmlDyJWTw9_Wwxn3PxNGE2cznzj-Q2cAXn19nNh37n6HLwAJe8evd6JDUmZ4qTQDnLfUAhUEdp-wIbC6eRmk5Fb1sCmQyyBEeb_iFiWemf1kitsUw">
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center justify-between gap-2">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Bayam Hijau Organik Cisarua</span>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold shrink-0">Sayur Daun</span>
</div>
<div class="flex items-center gap-space-sm mt-1">
<span class="font-body-sm text-body-sm text-outline font-mono">SKU-BAY-02</span>
<span class="text-outline-variant">•</span>
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 8.500 <span class="font-body-sm text-body-sm text-[#8C5319] font-normal">/ 250g</span></span>
</div>
<div class="flex items-center gap-1.5 mt-1">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="font-label-sm text-label-sm text-error font-semibold">Stok Habis (0 ikat)</span>
</div>
</div>
</div>
<!-- Warning Explanation Box -->
<div class="bg-error-container/30 rounded-xl p-space-md flex items-start gap-space-sm text-on-error-container">
<span class="material-symbols-outlined text-body-lg text-error shrink-0 mt-0.5">info</span>
<p class="font-body-sm text-body-sm leading-relaxed text-[#7A3E00]">
            Tindakan ini tidak dapat dibatalkan. Menghapus produk akan mencabutnya secara permanen dari etalase TokoSegar dan menghapus data analitik produk terkait. Ketik konfirmasi tidak diperlukan.
          </p>
</div>
<!-- Action Row -->
<div class="flex items-center justify-end gap-space-sm pt-space-xs"><a class="px-space-md py-2.5 rounded-lg bg-[#FFF8E1] hover:bg-[#FFEECB] text-[#7A3E00] font-label-lg text-label-lg transition-colors flex items-center justify-center border border-[#E6D2B5]" href="/halaman/manajemen-produk">Batal</a><a class="px-space-lg py-2.5 rounded-lg bg-error hover:bg-error/90 text-on-error font-label-lg text-label-lg transition-all shadow-sm flex items-center gap-2" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-md">delete</span><span>Ya, Hapus</span></a></div>
</div>
</div>
<!-- MODAL INSTANCE 2: BLOCKED STATE (ACTIVE ORDERS) -->
<div class="hidden w-full max-w-lg bg-[#FFFFFF] rounded-2xl shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-150 border border-[#E6D2B5]" id="modal-pattern-2">
<div class="p-space-lg flex flex-col gap-space-lg">
<!-- Header with Warning Shield Lock Icon -->
<div class="flex items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-headline-md">lock</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs flex-wrap">
<h3 class="font-headline-sm text-headline-sm text-[#7A3E00]">Tidak Dapat Menghapus Produk</h3>
<span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded-full font-bold">Sedang Dalam Transaksi Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-[#8C5319]">Integritas data transaksi pelanggan wajib dijaga.</p>
</div>
</div>
<button class="text-outline hover:text-[#7A3E00] transition-colors p-1" onclick="closeModals()">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Product Preview Card -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex items-center gap-space-md border border-[#E6D2B5]/50">
<img class="w-16 h-16 rounded-lg object-cover shrink-0 shadow-sm bg-[#FFE5B4]" data-alt="Ripe buttery avocados organic farm harvest TokoSegar market lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBnEy1cnlsFAC8fHceg4dVyp_FZcWxKoZ6V2ZhBu5QUWbwhERfREYGtc95aSrayCpAb71bYVeO-Yfvb3sIj8wwnNidDmn1d47byBzBLaXUS5UItQwWnWEGi1WmmV-Wek486J2okJjplj0wFUoiXvs2daBu03pSkuJp4RqF1X9Ziw6HDAUDwdlydLrrEmwvl6KKCDu86nGIUbSKh7UVEt4ARHe92Nh3yQxq7sm-5RjC-">
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center justify-between gap-2">
<span class="font-label-lg text-label-lg text-[#7A3E00] font-semibold truncate">Alpukat Mentega Super Probolinggo</span>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-[#FFB81C] text-[#7A3E00] font-bold shrink-0">Buah Segar</span>
</div>
<div class="flex items-center gap-space-sm mt-1">
<span class="font-body-sm text-body-sm text-outline font-mono">SKU-AVO-01</span>
<span class="text-outline-variant">•</span>
<span class="font-label-md text-label-md text-[#E67E00] font-bold">Rp 38.500 <span class="font-body-sm text-body-sm text-[#8C5319] font-normal">/ 1 kg</span></span>
</div>
</div>
</div>
<!-- Informative Explanation Box -->
<div class="bg-[#FFF8E1] rounded-xl p-space-md flex flex-col gap-space-sm border border-[#E6D2B5]/50">
<div class="flex items-start gap-space-xs text-[#7A3E00]">
<span class="material-symbols-outlined text-body-lg text-tertiary shrink-0 mt-0.5">report_problem</span>
<p class="font-body-sm text-body-sm leading-relaxed text-[#7A3E00]">
              Produk ini memiliki <strong class="text-[#7A3E00] font-bold">14 pesanan aktif</strong> yang sedang diproses atau dalam pengiriman kurir. Demi menjaga integritas data riwayat pesanan pelanggan dan invoice, produk tidak dapat dihapus permanen saat ini.
            </p>
</div>
<div class="bg-[#FFFFFF] rounded-lg p-2.5 flex items-start gap-2 border border-[#E6D2B5]/40">
<span class="material-symbols-outlined text-body-md text-[#E67E00] mt-0.5">lightbulb</span>
<p class="font-body-sm text-body-sm text-[#7A3E00]">
              Anda dapat <strong class="text-[#E67E00] font-bold">Mengarsipkan Produk</strong> agar produk tersembunyi dari pencarian dan etalase toko pelanggan, sementara pesanan berjalan tetap dapat diselesaikan dengan aman.
            </p>
</div>
</div>
<!-- Action Row -->
<div class="flex items-center justify-end gap-space-sm pt-space-xs"><a class="px-space-md py-2.5 rounded-lg bg-[#FFF8E1] hover:bg-[#FFEECB] text-[#7A3E00] font-label-lg text-label-lg transition-colors flex items-center justify-center border border-[#E6D2B5]" href="/halaman/manajemen-produk">Batal / Tutup</a><a class="px-space-lg py-2.5 rounded-lg bg-[#FFB81C] hover:bg-[#FF8F00] text-[#7A3E00] font-label-lg text-label-lg transition-all shadow-sm flex items-center gap-2 font-bold" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-md">archive</span><span>Arsipkan Saja</span></a></div>
</div>
</div>
</div>
<!-- PATTERN 3: LIVE FLOATING SUCCESS TOAST NOTIFICATION WITH UNDO ACTION -->
<div class="fixed bottom-8 right-8 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none" id="live-floating-toast">
<div class="bg-[#4E2600] text-[#FFF8E1] rounded-2xl px-space-lg py-3.5 shadow-2xl flex items-center gap-space-md max-w-lg border border-[#FFB81C]/30 pointer-events-auto">
<!-- Orange/Gold pulse check circle -->
<div class="relative shrink-0 flex items-center justify-center">
<span class="absolute w-full h-full rounded-full bg-[#FFB81C]/40 animate-ping"></span>
<div class="w-8 h-8 rounded-full bg-[#FFB81C] text-[#7A3E00] flex items-center justify-center relative">
<span class="material-symbols-outlined text-body-md font-bold">check</span>
</div>
</div>
<!-- Toast text info -->
<div class="flex flex-col min-w-0 pr-2">
<span class="font-body-sm text-body-sm text-[#FFF8E1]">
          Produk <strong class="text-[#FFB81C] font-bold">Bayam Hijau Organik</strong> berhasil dihapus dari katalog.
        </span>
<div class="flex items-center gap-2 mt-0.5 text-label-sm text-[#FFDCA0] font-mono">
<span>Otomatis permanen dalam <span class="text-[#FFB81C]" id="toast-countdown-val">8</span>s</span>
</div>
</div>
<!-- Actions cluster -->
<div class="flex items-center gap-space-sm shrink-0 pl-space-sm border-l border-[#FFF8E1]/20"><a class="px-3 py-1.5 rounded-lg bg-[#FFB81C] text-[#7A3E00] font-label-md text-label-md hover:bg-[#FFF8E1] transition-colors flex items-center gap-1 shadow-sm font-bold" href="/halaman/manajemen-produk"><span class="material-symbols-outlined text-body-sm font-bold">undo</span><span>Urungkan</span></a><button class="text-[#FFDCA0] hover:text-[#FFF8E1] transition-colors p-1" onclick="dismissToast()"><span class="material-symbols-outlined text-body-md">close</span></button></div>
</div>
</div>
<!-- SCRIPT FOR DYNAMIC DEMO INTERACTIONS & COUNTDOWN -->
<script>
    let toastTimeout = null;
    let countdownInterval = null;
    let currentSeconds = 8;

    function switchView(mode) {
      const sideBySide = document.getElementById('view-side-by-side');
      const interactive = document.getElementById('view-interactive-overlay');
      const btnSide = document.getElementById('btn-showcase-all');
      const btnLive = document.getElementById('btn-showcase-live');

      if (mode === 'interactive-overlay') {
        sideBySide.classList.add('hidden');
        interactive.classList.remove('hidden');
        interactive.classList.add('flex');

        btnLive.className = 'pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all bg-[#FFB81C] text-[#7A3E00] shadow-sm font-bold flex items-center gap-1.5';
        btnSide.className = 'pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all text-[#7A3E00] hover:bg-[#FFFFFF]/60 flex items-center gap-1.5';
      } else {
        interactive.classList.add('hidden');
        interactive.classList.remove('flex');
        sideBySide.classList.remove('hidden');

        btnSide.className = 'pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all bg-[#FFB81C] text-[#7A3E00] shadow-sm font-bold flex items-center gap-1.5';
        btnLive.className = 'pattern-toggle-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-all text-[#7A3E00] hover:bg-[#FFFFFF]/60 flex items-center gap-1.5';
      }
    }

    function openModal(modalId) {
      const backdrop = document.getElementById('modal-backdrop');
      const modal1 = document.getElementById('modal-pattern-1');
      const modal2 = document.getElementById('modal-pattern-2');

      modal1.classList.add('hidden');
      modal2.classList.add('hidden');

      const targetModal = document.getElementById(modalId);
      if (targetModal) {
        targetModal.classList.remove('hidden');
      }

      backdrop.classList.remove('hidden');
      backdrop.classList.add('flex');
    }

    function closeModals() {
      const backdrop = document.getElementById('modal-backdrop');
      backdrop.classList.add('hidden');
      backdrop.classList.remove('flex');
    }

    function executeDeletePattern() {
      closeModals();
      const row = document.getElementById('row-bay-02');
      if (row) {
        row.classList.add('opacity-30', 'line-through');
      }
      triggerToastDemo();
    }

    function archiveProductDemo() {
      closeModals();
      alert('Produk berhasil dipindahkan ke tab Arsip. Transaksi pelanggan tetap berjalan tanpa gangguan.');
    }

    function triggerToastDemo() {
      const toast = document.getElementById('live-floating-toast');
      const countdownElem = document.getElementById('toast-countdown-val');
      
      clearTimeout(toastTimeout);
      clearInterval(countdownInterval);

      currentSeconds = 8;
      countdownElem.textContent = currentSeconds;

      toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
      toast.classList.add('translate-y-0', 'opacity-100');

      countdownInterval = setInterval(() => {
        currentSeconds--;
        if (currentSeconds >= 0) {
          countdownElem.textContent = currentSeconds;
        } else {
          dismissToast();
        }
      }, 1000);

      toastTimeout = setTimeout(() => {
        dismissToast();
      }, 8200);
    }

    function dismissToast() {
      const toast = document.getElementById('live-floating-toast');
      toast.classList.remove('translate-y-0', 'opacity-100');
      toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
      clearInterval(countdownInterval);
      clearTimeout(toastTimeout);
    }

    function undoDeleteDemo() {
      dismissToast();
      const row = document.getElementById('row-bay-02');
      if (row) {
        row.classList.remove('opacity-30', 'line-through');
      }
      alert('Penghapusan dibatalkan! Produk Bayam Hijau Organik berhasil dikembalikan ke katalog TokoSegar.');
    }
  </script>
</div></main></div>


<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed bottom-[20px] right-[20px] z-[9999] w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] shadow-lg flex items-center justify-center hover:scale-[1.08] hover:bg-[#1EBE5D] transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M16.004 2.667C8.64 2.667 2.667 8.64 2.667 16.004c0 2.352.615 4.646 1.783 6.668L2.556 29.59l7.09-1.86a13.28 13.28 0 0 0 6.358 1.611h.005c7.36 0 13.331-5.972 13.331-13.336 0-3.562-1.387-6.911-3.905-9.431a13.25 13.25 0 0 0-9.431-3.907zm0 24.422h-.004a11.04 11.04 0 0 1-5.631-1.542l-.404-.24-4.207 1.104 1.123-4.101-.263-.419a11.03 11.03 0 0 1-1.693-5.887c0-6.102 4.965-11.067 11.073-11.067 2.957 0 5.736 1.152 7.826 3.244a10.99 10.99 0 0 1 3.242 7.826c0 6.103-4.966 11.068-11.062 11.068zm6.071-8.29c-.333-.167-1.969-.972-2.274-1.083-.305-.111-.527-.167-.749.167-.222.333-.86 1.083-1.054 1.305-.194.222-.388.25-.721.083-.333-.167-1.406-.518-2.678-1.653-.99-.883-1.658-1.974-1.852-2.307-.194-.333-.021-.513.146-.679.15-.149.333-.388.499-.583.167-.194.222-.333.333-.555.111-.222.056-.416-.028-.583-.083-.167-.749-1.805-1.027-2.471-.27-.649-.545-.561-.749-.571-.194-.01-.416-.012-.638-.012-.222 0-.583.083-.888.416-.305.333-1.165 1.139-1.165 2.777s1.193 3.221 1.359 3.443c.167.222 2.347 3.583 5.685 5.025.794.343 1.414.548 1.897.701.797.253 1.523.217 2.096.132.639-.095 1.969-.805 2.246-1.583.277-.777.277-1.444.194-1.583-.083-.139-.305-.222-.638-.388z"></path></svg></a><script>
(function(){var btn=document.getElementById('admin-menu-btn');var aside=document.getElementById('admin-sidebar');var back=document.getElementById('admin-sidebar-backdrop');if(!btn||!aside||!back){return;}function setOpen(open){aside.classList.toggle('hidden',!open);aside.classList.toggle('flex',open);back.classList.toggle('hidden',!open);btn.setAttribute('aria-expanded',open?'true':'false');}btn.addEventListener('click',function(){setOpen(aside.classList.contains('hidden'));});back.addEventListener('click',function(){setOpen(false);});aside.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setOpen(false);});});})();
</script></body></html>