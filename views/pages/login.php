<?php
// Zelva Shop — Masuk ke Akun (Login) (/halaman/login)
// Layar export Google Stitch "Zelva Shop" (2026-12-08), diubah ke PHP.
// Hanya atribut href yang diubah (navigasi ke /halaman/<slug>);
// HTML, CSS, teks, dan gambar tidak diubah.

$zv_active = 'login';
$zv_variant = 'buyer';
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
</head><body class="min-h-screen flex flex-col bg-surface text-on-surface" style="background-color: rgb(255, 248, 225); font-family: &quot;Plus Jakarta Sans&quot;, sans-serif;"><?php include __DIR__ . '/../components/sidebar.php'; ?><header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] zv-shift-left"><div class="h-16 max-w-7xl mx-auto px-margin-mobile lg:px-margin flex items-center justify-between"><button id="zv-menu-btn" type="button" aria-label="Buka menu" aria-expanded="true" class="shrink-0 p-2 rounded-lg bg-[#FFB81C] text-[#7A3E00] hover:bg-[#FF8F00] hover:text-white transition-colors flex items-center justify-center"><span class="material-symbols-outlined">menu</span></button><a class="flex items-center gap-space-xs" data-path="marketplace-home" href="/"><div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[20px]" style="color: #7A3E00;">shopping_bag</span></div><span class="font-headline-sm text-headline-sm" style="font-family: &quot;Baloo 2&quot;, cursive; font-weight: 800; color: rgb(122, 62, 0);">Zelva Shop</span></a><nav class="flex items-center gap-space-lg" data-active-classes="text-primary font-label-lg text-label-lg"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" data-path="marketplace-home" href="/"><div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background-color: rgb(255, 184, 28);"><span class="material-symbols-outlined text-[20px]" style="color: #7A3E00;">shopping_bag</span></div><span class="font-headline-sm text-headline-sm" style="font-family: &quot;Baloo 2&quot;, cursive; font-weight: 800; color: rgb(122, 62, 0);">Zelva Shop</span></a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" data-path="customer-support" href="#">Bantuan &amp; Layanan</a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0);"><span class="material-symbols-outlined text-on-primary text-[18px]" style="color: rgb(122, 62, 0);">person</span></div></nav></div></header><main class="w-full flex-1 pt-16 bg-surface zv-shift-pad"><div class="flex flex-col w-full">
<div class="w-full max-w-7xl mx-auto px-margin-mobile lg:px-margin py-space-md lg:py-space-xl">
<!-- Split Layout Card Container -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[640px]">
<!-- Left Visual Hero Brand Panel (5 cols on lg) -->
<div class="relative lg:col-span-5 flex flex-col justify-between p-space-lg lg:p-space-xl overflow-hidden" style="background: linear-gradient(145deg, rgb(255, 222, 170) 0%, rgb(255, 184, 28) 45%, rgb(255, 143, 0) 80%, rgb(122, 62, 0) 100%); color: rgb(122, 62, 0);"><div class="absolute -right-16 -top-16 w-64 h-64 rounded-full pointer-events-none opacity-25" style="background: radial-gradient(circle, #FFFFFF 0%, rgba(255,255,255,0) 70%);"></div><div class="relative z-10 space-y-space-md"><div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full shadow-sm" style="background-color: rgba(255, 255, 255, 0.65); backdrop-filter: blur(8px); color: #7A3E00;"><span class="material-symbols-outlined text-[18px]" style="color: #FF8F00;">wb_sunny</span><span class="font-label-sm text-label-sm uppercase tracking-wider font-bold" style="color: #7A3E00;">Toko Produk &amp; Ceria</span></div><div class="flex items-center gap-3 pt-1"><div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-md" style="background-color: #FFF8E1; border: 2px solid #FF8F00;"><span class="material-symbols-outlined text-[32px]" style="color: #FF8F00; font-variation-settings: 'FILL' 1;">light_mode</span></div><div><span class="block text-[12px] font-bold tracking-wider uppercase opacity-80" style="color: #7A3E00;">Maskot Resmi</span><span class="block text-[15px] font-bold" style="font-family: 'Baloo 2', cursive; color: #7A3E00;">Si Zelva yang Hangat</span></div></div><h2 class="text-[28px] leading-tight tracking-tight font-extrabold" style="font-family: 'Baloo 2', cursive; color: #532900;">Belanja Produk Langsung Dari Pemasok Nusantara</h2><p class="font-body-md text-body-md max-w-md font-medium" style="color: #633300;">Menghubungkan rumah keluarga Indonesia dengan hasil bumi terbaik nusantara dalam hitungan jam setelah promo.</p></div><div class="relative z-10 py-space-lg space-y-space-md"><div class="flex items-start gap-space-md p-space-sm rounded-lg shadow-sm" style="background-color: rgba(255, 255, 255, 0.6); backdrop-filter: blur(4px);"><div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 shadow-sm" style="background-color: #7A3E00; color: #FFF8E1;"><span class="material-symbols-outlined text-[22px]">verified_user</span></div><div><h4 class="font-label-lg text-label-lg font-bold" style="color: #532900;">100% Garansi Keaslian</h4><p class="font-body-sm text-body-sm" style="color: #6e3900;">Produk baru dikemas rapi dan diantar dengan aman.</p></div></div><div class="flex items-start gap-space-md p-space-sm rounded-lg shadow-sm" style="background-color: rgba(255, 255, 255, 0.6); backdrop-filter: blur(4px);"><div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 shadow-sm" style="background-color: #7A3E00; color: #FFF8E1;"><span class="material-symbols-outlined text-[22px]">bolt</span></div><div><h4 class="font-label-lg text-label-lg font-bold" style="color: #532900;">Pengiriman Kilat 2 Jam</h4><p class="font-body-sm text-body-sm" style="color: #6e3900;">Tersedia kurir instan ke seluruh Jabodetabek.</p></div></div><div class="flex items-start gap-space-md p-space-sm rounded-lg shadow-sm" style="background-color: rgba(255, 255, 255, 0.6); backdrop-filter: blur(4px);"><div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 shadow-sm" style="background-color: #7A3E00; color: #FFF8E1;"><span class="material-symbols-outlined text-[22px]">savings</span></div><div><h4 class="font-label-lg text-label-lg font-bold" style="color: #532900;">Harga Langsung Pemasok</h4><p class="font-body-sm text-body-sm" style="color: #6e3900;">Tanpa perantara berlebih, lebih hemat hingga 30% setiap hari untuk produk harian.</p></div></div></div><div class="relative z-10 pt-space-sm flex items-center justify-between border-t" style="border-color: rgba(122, 62, 0, 0.2);"><div class="flex items-center gap-space-sm"><div class="flex -space-x-2"><div class="w-7 h-7 rounded-full flex items-center justify-center font-label-sm text-[10px] font-bold shadow-sm" style="background-color: #FFF8E1; color: #7A3E00;">ZS</div><div class="w-7 h-7 rounded-full flex items-center justify-center font-label-sm text-[10px] font-bold shadow-sm" style="background-color: #FFB81C; color: #7A3E00;">RA</div><div class="w-7 h-7 rounded-full flex items-center justify-center font-label-sm text-[10px] font-bold shadow-sm" style="background-color: #7A3E00; color: #FFF8E1;">KW</div></div><div><span class="block font-label-md text-label-md font-bold" style="color: #532900;">50.000+</span><span class="block font-body-sm text-body-sm" style="color: #6e3900;">Keluarga Langganan Zelva</span></div></div><div class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-full shadow-sm" style="background-color: rgba(255, 255, 255, 0.7); backdrop-filter: blur(6px);"><span class="material-symbols-outlined text-[18px]" style="color: #FF8F00; font-variation-settings: 'FILL' 1;">star</span><span class="font-label-md text-label-md font-bold" style="color: #532900;">4.9 / 5</span><span class="font-body-sm text-body-sm" style="color: #6e3900;">(12rb+ ulasan)</span></div></div></div>
<!-- Right Login Form Panel (7 cols on lg) -->
<div class="lg:col-span-7 p-space-lg lg:p-space-xl flex flex-col justify-center bg-surface-container-lowest">
<div class="w-full max-w-md mx-auto space-y-space-lg">
<!-- Form Header -->
<div class="space-y-space-xs"><div class="flex items-center gap-space-xs mb-space-xs" style="color: rgb(255, 143, 0);"><span class="material-symbols-outlined text-[20px]" style="color: #FF8F00;">lock_open</span><span class="font-label-sm text-label-sm uppercase tracking-wide font-bold" style="color: #7A3E00;">Akses Aman Akun</span></div><h1 class="text-[28px] font-bold" style="font-family: &quot;Baloo 2&quot;, cursive; color: rgb(122, 62, 0); line-height: 1.2;">Selamat Datang Kembali!</h1><p class="font-body-md text-body-md" style="color: rgb(99, 51, 0);">Masuk ke akun Zelva Shop Anda untuk melanjutkan belanja kebutuhan harian.</p></div>
<!-- Authentication Form -->
<form class="space-y-space-md" onsubmit="event.preventDefault();">
<!-- Email Input with Inline Error State -->
<div class="space-y-space-xs">
<label class="block font-label-lg text-label-lg text-on-surface" for="email" style="font-family: &quot;Baloo 2&quot;, cursive; font-size: 16px; font-weight: 700; color: rgb(122, 62, 0);">
                Alamat Email
              </label>
<div class="relative flex items-center">
<span class="absolute left-space-md material-symbols-outlined text-error text-[20px] pointer-events-none">
                  mail
                </span>
<input aria-describedby="email-error" aria-invalid="true" class="w-full h-11 pl-11 pr-10 rounded-lg bg-surface font-body-md text-body-md text-on-surface border-2 border-error focus:outline-none focus:ring-2 focus:ring-error/20 transition-all" id="email" name="email" type="email" value="budi.santoso@email">
<span class="absolute right-space-md material-symbols-outlined text-error text-[20px] pointer-events-none" style="font-variation-settings: 'FILL' 1;">
                  error
                </span>
</div>
<!-- Red Error Helper Message -->
<div class="flex items-start gap-1.5 pt-0.5 text-error" id="email-error">
<span class="material-symbols-outlined text-[15px] mt-0.5 shrink-0">info</span>
<p class="font-body-sm text-body-sm text-error">
                  Format email tidak valid (harus mengandung domain lengkap seperti .com atau .id).
                </p>
</div>
</div>
<!-- Password Input with Toggle Visibility -->
<div class="space-y-space-xs">
<div class="flex items-center justify-between">
<label class="block font-label-lg text-label-lg text-on-surface" for="password" style="font-family: &quot;Baloo 2&quot;, cursive; font-size: 16px; font-weight: 700; color: rgb(122, 62, 0);">
                  Kata Sandi
                </label>
<a class="font-label-md text-label-md text-primary hover:text-on-primary-fixed-variant transition-colors" data-path="forgot-password" href="#" style="color: rgb(122, 62, 0); font-weight: 700; text-decoration: underline;">
                  Lupa kata sandi?
                </a>
</div>
<div class="relative flex items-center">
<span class="absolute left-space-md material-symbols-outlined text-on-surface-variant text-[20px] pointer-events-none">
                  lock
                </span>
<input class="w-full h-11 pl-11 pr-11 rounded-lg bg-surface font-body-md text-body-md text-on-surface border border-outline-variant focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" id="password" name="password" placeholder="Masukkan kata sandi" type="password" value="RahasiaBaru2024!">
<button aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-space-sm p-1.5 rounded text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors" id="togglePasswordBtn" type="button">
<span class="material-symbols-outlined text-[20px] block" id="togglePasswordIcon">visibility</span>
</button>
</div>
</div>
<!-- Remember Me Checkbox -->
<div class="flex items-center justify-between pt-space-xs">
<label class="flex items-center gap-space-sm cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-primary border-outline-variant focus:ring-primary focus:ring-offset-0 transition-colors" id="remember" name="remember" type="checkbox">
<span class="font-body-md text-body-md text-on-surface">Ingat saya di perangkat ini</span>
</label>
</div>
<!-- Primary Login CTA Button -->
<button class="w-full h-12 mt-space-sm rounded-xl flex items-center justify-center gap-space-xs shadow-md transition-all active:scale-[0.99]" type="submit" data-path="customer-profile" style="background-color: rgb(255, 184, 28); color: rgb(122, 62, 0); font-family: &quot;Baloo 2&quot;, cursive; font-size: 17px; font-weight: 800; border-width: medium; border-style: none; border-color: currentcolor; border-image: none; box-shadow: rgba(255, 184, 28, 0.4) 0px 4px 14px;"><span>Masuk ke Akun</span><span class="material-symbols-outlined text-[20px] font-bold" style="color: #7A3E00;">arrow_forward</span></button>
</form>
<!-- Centered Divider -->
<div class="relative flex items-center justify-center my-space-md">
<div class="w-full border-t border-surface-variant"></div>
<span class="absolute px-space-md bg-surface-container-lowest font-body-sm text-body-sm text-on-surface-variant">
              atau masuk dengan
            </span>
</div>
<!-- Social Login: Google -->
<button class="w-full h-11 rounded-lg bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant text-on-surface font-label-lg text-label-lg flex items-center justify-center gap-space-md shadow-sm transition-all" type="button" data-path="customer-profile">
<!-- Google G Logo SVG -->
<svg aria-hidden="true" class="w-5 h-5 shrink-0" viewBox="0 0 24 24">
<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
</svg>
<span>Masuk dengan Google</span>
</button>
<!-- Alternative Registration Link -->
<div class="text-center pt-space-xs"><p class="font-body-md text-body-md" style="color: rgb(99, 51, 0);">Belum punya akun Zelva Shop? <a class="font-label-lg text-label-lg transition-colors ml-1" data-path="register" href="/halaman/register" style="color: #7A3E00; font-weight: 800; text-decoration: underline;">Daftar Sekarang</a></p></div>
<!-- Trust Security Micro-badge -->
<div class="pt-space-sm flex items-center justify-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-primary" style="color: rgb(122, 62, 0);">encrypted</span>
<span class="font-body-sm text-body-sm">Enkripsi 256-Bit SSL &amp; Terdaftar di OJK</span>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
  (function() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    if (passwordInput && toggleBtn && toggleIcon) {
      toggleBtn.addEventListener('click', function() {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
      });
    }
  })();
</script></main><footer class="w-full py-space-md border-t" style="background-color: rgb(255, 243, 208); border-color: rgba(122, 62, 0, 0.15);"><div class="max-w-7xl mx-auto px-margin-mobile lg:px-margin flex flex-col sm:flex-row items-center justify-between gap-space-xs"><p class="font-body-sm text-body-sm" style="color: #7A3E00;">© 2024 Zelva Shop Indonesia. Baru, Dekat &amp; Amanah.</p><div class="flex items-center gap-space-md"><a class="font-body-sm text-body-sm transition-colors hover:underline" data-path="privacy-policy" href="#" style="color: #7A3E00;">Kebijakan Privasi</a><a class="font-body-sm text-body-sm transition-colors hover:underline" data-path="terms-of-service" href="#" style="color: #7A3E00;">Syarat &amp; Ketentuan</a></div></div></footer>





<a href="https://wa.me/6281234567890?text=Halo%20Zelva%20Shop%2C%20saya%20mau%20tanya%20tentang%20produk." target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp" class="fixed w-14 h-14 md:w-[60px] md:h-[60px] rounded-full bg-[#25D366] hover:bg-[#1EBE5D] hover:scale-[1.08] transition-all duration-200 shadow-lg flex items-center justify-center" style="bottom: 20px; right: 20px; z-index: 9999;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 md:w-8 md:h-8 fill-white" aria-hidden="true"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.625-.391.828-.391.203 0 .406.016.594.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.688 2.094 1.156 1.031 2.141 1.359 2.453 1.516.313.156.5.125.688-.094.188-.219.797-.922 1.016-1.234.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"></path></svg></a></body></html>