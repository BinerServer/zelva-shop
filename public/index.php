<?php
// Zelva Shop — front controller (PHP native, tanpa framework).
// Router sederhana: cocokkan METHOD + path, semua jawaban JSON.
// Jalankan: php -S localhost:8000 -t public   (atau Apache + .htaccess)

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/logic.php';
require_once __DIR__ . '/../lib/midtrans.php';
require_once __DIR__ . '/../lib/apico.php';

$cfg = zelva_config();
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';

// --- Helper -----------------------------------------------------------------
function find_order(PDO $db, string $orderId): ?array {
    $st = $db->prepare('SELECT * FROM orders WHERE order_id = ?');
    $st->execute([$orderId]);
    return $st->fetch() ?: null;
}
function set_order_status(PDO $db, string $orderId, string $to): bool {
    $o = find_order($db, $orderId);
    if (!$o || !zelva_can_transition($o['status'], $to)) return false;
    $st = $db->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $st->execute([$to, $orderId]);
    return true;
}
// Satu order = satu baris payments (UNIQUE order_id di skema). Simpan atau
// timpa baris payment order ini. MySQL: ON DUPLICATE KEY UPDATE;
// SQLite: INSERT OR REPLACE.
function upsert_payment(PDO $db, array $row): void {
    $cols = array_keys($row);
    $marks = implode(',', array_fill(0, count($cols), '?'));
    $upd = implode(',', array_map(fn($c) => "$c=VALUES($c)", $cols));
    try {
        $db->prepare('INSERT INTO payments (' . implode(',', $cols) . ") VALUES ($marks) ON DUPLICATE KEY UPDATE $upd")
            ->execute(array_values($row));
    } catch (PDOException $e) {
        $db->prepare('INSERT OR REPLACE INTO payments (' . implode(',', $cols) . ") VALUES ($marks)")
            ->execute(array_values($row));
    }
}
function find_payment(PDO $db, string $orderId): ?array {
    $st = $db->prepare('SELECT * FROM payments WHERE order_id = ?');
    $st->execute([$orderId]);
    return $st->fetch() ?: null;
}

// --- GET /health -------------------------------------------------------------
if ($method === 'GET' && $path === '/health') {
    zelva_json_out(200, ['status' => 'ok', 'app' => 'zelva-shop-php']);
}

// --- Halaman toko (PHP, dari export Stitch) ----------------------------------
// views/pages/<slug>.php adalah layar Google Stitch "TokoSegar" yang diubah
// ke PHP: HANYA atribut href yang diubah (navigasi antar-layar ke
// /halaman/<slug>); HTML, CSS, teks, dan gambar tidak diubah. Setiap halaman
// menyimpan head + konfigurasi Tailwind-nya sendiri seperti hasil export.
// Thumbnail layar ada di public/assets/thumbs/<folder-asli>.png; sisa export
// (gambar produk + DESIGN.md) masih di views/stitch/ sebagai arsip.
$pages = [
    'beranda'             => 'Beranda',
    'marketplace'         => 'Marketplace Storefront',
    'katalog'             => 'Katalog Produk',
    'detail-produk'       => 'Detail Produk',
    'pencarian-mobile-1'  => 'Hasil Pencarian (Mobile) v1',
    'pencarian-mobile-2'  => 'Hasil Pencarian (Mobile) v2',
    'pencarian-desktop-1' => 'Hasil Pencarian (Desktop) v1',
    'pencarian-desktop-2' => 'Hasil Pencarian (Desktop) v2',
    'keranjang'           => 'Keranjang Belanja',
    'checkout'            => 'Checkout & Pengiriman',
    'pembayaran'          => 'Pembayaran — Virtual Account',
    'riwayat'             => 'Riwayat Pesanan',
    'riwayat-2'           => 'Riwayat Pesanan v2',
    'login'               => 'Masuk ke Akun (Login)',
    'register'            => 'Pendaftaran Akun Baru (Register)',
    'profil'              => 'Profil Pelanggan',
    'admin'               => 'Admin Dashboard Lengkap',
    'admin-dashboard-1'   => 'Admin Dashboard v1',
    'admin-dashboard-2'   => 'Admin Dashboard v2',
    'manajemen-produk'    => 'Manajemen Produk & Inventaris',
    'tambah-produk'       => 'Tambah Produk Baru',
    'edit-produk-1'       => 'Edit Produk v1',
    'edit-produk-2'       => 'Edit Produk v2',
    'konfirmasi-hapus-1'  => 'Konfirmasi Hapus Produk v1',
    'konfirmasi-hapus-2'  => 'Konfirmasi Hapus Produk v2',
    'manajemen-kategori'  => 'Manajemen Kategori',
    'manajemen-pesanan'   => 'Manajemen Pesanan & Detail Order',
    'manajemen-pelanggan' => 'Manajemen Pelanggan',
    'manajemen-pembayaran' => 'Manajemen Pembayaran',
    'laporan-penjualan'   => 'Laporan Penjualan',
    'pengaturan-website'  => 'Pengaturan Website & Toko',
    'prototype-1'         => 'Prototype (tanpa judul) 1',
    'prototype-2'         => 'Prototype (tanpa judul) 2',
];
// Folder export Stitch asal tiap halaman (untuk thumbnail /galeri).
$page_folders = [
    'beranda' => 'tokosegar_homepage_storefront',
    'marketplace' => 'tokosegar_marketplace_storefront',
    'katalog' => 'tokosegar_katalog_produk_pangan_segar',
    'detail-produk' => 'tokosegar_detail_produk_pangan_segar',
    'pencarian-mobile-1' => 'tokosegar_hasil_pencarian_panel_filter_mobile_1',
    'pencarian-mobile-2' => 'tokosegar_hasil_pencarian_panel_filter_mobile_2',
    'pencarian-desktop-1' => 'tokosegar_hasil_pencarian_sepatu_lari_desktop_1',
    'pencarian-desktop-2' => 'tokosegar_hasil_pencarian_sepatu_lari_desktop_2',
    'keranjang' => 'tokosegar_keranjang_belanja_status_kosong',
    'checkout' => 'tokosegar_checkout_pengiriman',
    'pembayaran' => 'tokosegar_pembayaran_virtual_account',
    'riwayat' => 'tokosegar_riwayat_pesanan_order_history_1',
    'riwayat-2' => 'tokosegar_riwayat_pesanan_order_history_2',
    'login' => 'tokosegar_masuk_ke_akun_login',
    'register' => 'tokosegar_pendaftaran_akun_baru_register',
    'profil' => 'tokosegar_profil_pelanggan_customer_profile',
    'admin' => 'tokosegar_admin_dashboard_lengkap',
    'admin-dashboard-1' => 'tokosegar_admin_dashboard_1',
    'admin-dashboard-2' => 'tokosegar_admin_dashboard_2',
    'manajemen-produk' => 'tokosegar_manajemen_produk_inventaris_admin',
    'tambah-produk' => 'tokosegar_tambah_produk_baru_admin_form',
    'edit-produk-1' => 'tokosegar_edit_produk_headphone_wireless_anc_1',
    'edit-produk-2' => 'tokosegar_edit_produk_headphone_wireless_anc_2',
    'konfirmasi-hapus-1' => 'tokosegar_pola_konfirmasi_hapus_produk_admin_1',
    'konfirmasi-hapus-2' => 'tokosegar_pola_konfirmasi_hapus_produk_admin_2',
    'manajemen-kategori' => 'tokosegar_manajemen_kategori_taksonomi_admin',
    'manajemen-pesanan' => 'tokosegar_manajemen_pesanan_detail_order_admin',
    'manajemen-pelanggan' => 'tokosegar_manajemen_pelanggan_admin',
    'manajemen-pembayaran' => 'tokosegar_manajemen_pembayaran_audit_transaksi_admin',
    'laporan-penjualan' => 'tokosegar_laporan_penjualan_analitik_finansial_admin',
    'pengaturan-website' => 'tokosegar_pengaturan_website_toko_admin',
    'prototype-1' => 'untitled_prototype_1',
    'prototype-2' => 'untitled_prototype_2',
];
function zelva_serve_page(string $slug): void {
    global $pages;
    $file = dirname(__DIR__) . '/views/pages/' . $slug . '.php';
    if (!isset($pages[$slug]) || !is_file($file)) zelva_json_out(404, ['error' => 'halaman tidak ditemukan']);
    header('Content-Type: text/html; charset=utf-8');
    include $file;
    exit;
}
if ($method === 'GET' && $path === '/') zelva_serve_page('beranda');
if ($method === 'GET' && preg_match('#^/halaman/([a-z0-9-]+)$#', $path, $m)) {
    zelva_serve_page($m[1]);
}
// --- GET /galeri (dev only) ---------------------------------------------------
// Daftar 33 layar + thumbnail. Ini BUKAN halaman toko, hanya daftar
// untuk developer. Thumbnail disajikan lewat /thumb/<folder-asli>.
if ($method === 'GET' && $path === '/galeri') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Zelva Shop — Galeri Layar (dev only)</title></head><body>';
    echo '<h1>Zelva Shop — Galeri Layar (dev only)</h1>';
    echo '<p>Layar toko Zelva Shop (dari export Google Stitch TokoSegar), 33 layar. Bukan halaman toko — klik kartu untuk membuka layarnya lewat /halaman/&lt;slug&gt;.</p>';
    foreach ($pages as $slug => $title) {
        $folder = $page_folders[$slug];
        $thumb = is_file(__DIR__ . '/assets/thumbs/' . $folder . '.png')
            ? '<img src="/thumb/' . htmlspecialchars($folder) . '" alt="" style="width:240px">'
            : '(tanpa thumbnail)';
        echo '<p>' . $thumb . '<br><a href="/halaman/' . $slug . '">' . htmlspecialchars($title)
            . '</a> — /halaman/' . $slug . '</p>';
    }
    echo '</body></html>';
    exit;
}
if ($method === 'GET' && preg_match('#^/thumb/([A-Za-z0-9_.-]+)$#', $path, $m)) {
    if (str_contains($m[1], '..')) zelva_json_out(404, ['error' => 'thumbnail tidak ditemukan']);
    $file = __DIR__ . '/assets/thumbs/' . $m[1] . '.png';
    if (!is_file($file)) zelva_json_out(404, ['error' => 'thumbnail tidak ditemukan']);
    header('Content-Type: image/png');
    readfile($file);
    exit;
}

// --- POST /api/orders --------------------------------------------------------
// Body: items[{name,price,qty,weight_grams}], shipping{cost,courier,service,quote_id},
//       recipient{name,phone,address,subdistrict,subdistrict_code}, discount?
if ($method === 'POST' && $path === '/api/orders') {
    $in = zelva_json_in();
    $items = $in['items'] ?? [];
    if (!is_array($items) || count($items) === 0) zelva_json_out(400, ['error' => 'items kosong']);
    $ship = $in['shipping'] ?? [];
    $tot = zelva_calc_total($items, (int)($ship['cost'] ?? 0), (int)($in['discount'] ?? 0));
    $db = zelva_db();
    $orderId = zelva_new_order_id($db);
    $r = $in['recipient'] ?? [];
    $st = $db->prepare('INSERT INTO orders
        (order_id, subtotal, shipping_cost, discount, gross_amount, status,
         recipient_name, recipient_phone, address, subdistrict, subdistrict_code,
         courier, service, quote_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $st->execute([$orderId, $tot['subtotal'], (int)($ship['cost'] ?? 0), (int)($in['discount'] ?? 0),
        $tot['gross_amount'], 'pending_payment', $r['name'] ?? null, $r['phone'] ?? null,
        $r['address'] ?? null, $r['subdistrict'] ?? null, $r['subdistrict_code'] ?? null,
        $ship['courier'] ?? null, $ship['service'] ?? null, $ship['quote_id'] ?? null]);
    zelva_json_out(201, ['order_id' => $orderId, 'gross_amount' => $tot['gross_amount'], 'status' => 'pending_payment']);
}

// --- POST /api/orders/<id>/pay-qris ------------------------------------------
if ($method === 'POST' && preg_match('#^/api/orders/([^/]+)/pay-qris$#', $path, $m)) {
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] !== 'pending_payment') zelva_json_out(409, ['error' => 'order sudah ' . $o['status']]);
    if ($cfg['midtrans_key'] === '') zelva_json_out(500, ['error' => 'MIDTRANS_SERVER_KEY belum diisi']);
    $items = [['name' => 'Pesanan ' . $o['order_id'], 'price' => $o['gross_amount'], 'qty' => 1]];
    $res = midtrans_charge_qris($cfg, $o['order_id'], (int)$o['gross_amount'], $items);
    if (isset($res['error'])) zelva_json_out(502, ['error' => $res['error']]);
    $st = $db->prepare('INSERT INTO payments (order_id, transaction_id, qr_url, expires_at, status)
        VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE transaction_id=VALUES(transaction_id), qr_url=VALUES(qr_url)');
    // SQLite tidak kenal ON DUPLICATE KEY — pakai INSERT OR REPLACE bila driver sqlite.
    try { $st->execute([$o['order_id'], $res['transaction_id'], $res['qr_url'], $res['expiry_time'], 'pending']); }
    catch (PDOException $e) {
        $st = $db->prepare('INSERT OR REPLACE INTO payments (order_id, transaction_id, qr_url, expires_at, status) VALUES (?,?,?,?,?)');
        $st->execute([$o['order_id'], $res['transaction_id'], $res['qr_url'], $res['expiry_time'], 'pending']);
    }
    zelva_json_out(200, ['qr_url' => $res['qr_url'], 'transaction_id' => $res['transaction_id'], 'expires_at' => $res['expiry_time']]);
}

// --- POST /api/orders/<id>/pay-va ---------------------------------------------
// Body: {bank} — bca, bri, bni, mandiri, permata, cimb. Minta Virtual Account
// ke Midtrans (bank_transfer). Biaya VA ditanggung penjual, dipotong dari
// saldo Midtrans — customer hanya bayar harga barang + ongkir.
if ($method === 'POST' && preg_match('#^/api/orders/([^/]+)/pay-va$#', $path, $m)) {
    $in = zelva_json_in();
    $bank = strtolower((string)($in['bank'] ?? ''));
    if (!in_array($bank, zelva_va_banks(), true)) zelva_json_out(400, ['error' => 'bank tidak didukung: ' . $bank]);
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] !== 'pending_payment') zelva_json_out(409, ['error' => 'order sudah ' . $o['status']]);
    if ($cfg['midtrans_key'] === '') zelva_json_out(500, ['error' => 'MIDTRANS_SERVER_KEY belum diisi']);
    $items = [['name' => 'Pesanan ' . $o['order_id'], 'price' => $o['gross_amount'], 'qty' => 1]];
    $res = midtrans_charge_va($cfg, $o['order_id'], (int)$o['gross_amount'], $bank, $items);
    if (isset($res['error'])) zelva_json_out(502, ['error' => $res['error']]);
    upsert_payment($db, ['order_id' => $o['order_id'], 'provider' => 'midtrans', 'method' => 'va',
        'transaction_id' => $res['transaction_id'], 'bank' => $bank,
        'va_number' => $res['va_number'], 'expires_at' => $res['expiry_time'], 'status' => 'pending']);
    $out = ['va_number' => $res['va_number'], 'bank' => $bank, 'expires_at' => $res['expiry_time'],
        'transaction_id' => $res['transaction_id']];
    // Mandiri: nomor bayar = bill_key, kode perusahaan = biller_code.
    if ($res['biller_code'] !== null) $out['biller_code'] = $res['biller_code'];
    if ($res['bill_key'] !== null) $out['bill_key'] = $res['bill_key'];
    zelva_json_out(200, $out);
}

// --- POST /api/orders/<id>/pay-manual -----------------------------------------
// Body: {bank} — bank toko: bca, bri, mandiri (rekening di .env).
// Tanpa Midtrans, tanpa fee. Nominal transfer = gross_amount + kode unik
// 3 digit, supaya transfer bisa dikenali dari mutasi.
if ($method === 'POST' && preg_match('#^/api/orders/([^/]+)/pay-manual$#', $path, $m)) {
    $in = zelva_json_in();
    $bank = strtolower((string)($in['bank'] ?? ''));
    if (!in_array($bank, zelva_manual_banks(), true)) zelva_json_out(400, ['error' => 'bank tidak didukung: ' . $bank]);
    $rek = $cfg['manual_banks'][$bank] ?? ['account' => '', 'name' => ''];
    if ($rek['account'] === '' || $rek['name'] === '') zelva_json_out(500, ['error' => "rekening toko $bank belum diisi di .env"]);
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] !== 'pending_payment') zelva_json_out(409, ['error' => 'order sudah ' . $o['status']]);
    $code = zelva_generate_unique_code($db);
    if ($code === null) zelva_json_out(503, ['error' => 'kode unik habis, coba lagi sebentar']);
    $amount = zelva_transfer_amount((int)$o['gross_amount'], $code);
    upsert_payment($db, ['order_id' => $o['order_id'], 'provider' => 'manual', 'method' => 'manual',
        'bank' => $bank, 'unique_code' => $code, 'transfer_amount' => $amount, 'status' => 'waiting_proof']);
    zelva_json_out(200, ['bank' => $bank, 'account_number' => $rek['account'], 'account_name' => $rek['name'],
        'gross_amount' => (int)$o['gross_amount'], 'unique_code' => $code, 'transfer_amount' => $amount,
        'pay_before' => zelva_manual_pay_before($cfg['payment_expiry_hours'])]);
}

// --- POST /api/orders/<id>/proof ----------------------------------------------
// Upload bukti transfer (multipart, field "proof": JPG/PNG maks 5MB).
// Order: pending_payment -> waiting_verification. Boleh upload ulang bila
// bukti sebelumnya ditolak admin.
if ($method === 'POST' && preg_match('#^/api/orders/([^/]+)/proof$#', $path, $m)) {
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] === 'waiting_verification') zelva_json_out(409, ['error' => 'bukti sudah dikirim, menunggu verifikasi admin']);
    if ($o['status'] !== 'pending_payment') zelva_json_out(409, ['error' => 'order sudah ' . $o['status']]);
    $pay = find_payment($db, $o['order_id']);
    if (!$pay || $pay['method'] !== 'manual' || !in_array($pay['status'], ['waiting_proof', 'rejected'], true)) {
        zelva_json_out(409, ['error' => 'order ini bukan pembayaran manual yang menunggu bukti']);
    }
    $err = zelva_validate_proof_upload($_FILES['proof'] ?? [], $cfg['proof_max_mb'] * 1024 * 1024);
    if ($err !== null) zelva_json_out(400, ['error' => $err]);
    $file = $_FILES['proof'];
    if (!is_dir($cfg['proof_dir'])) mkdir($cfg['proof_dir'], 0750, true);
    $name = zelva_proof_filename(mime_content_type($file['tmp_name']));
    $dest = $cfg['proof_dir'] . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) zelva_json_out(500, ['error' => 'gagal menyimpan bukti transfer']);
    $st = $db->prepare("UPDATE payments SET proof_path = ?, status = 'waiting_verification' WHERE order_id = ?");
    $st->execute([$name, $o['order_id']]);
    set_order_status($db, $o['order_id'], 'waiting_verification');
    zelva_json_out(200, ['status' => 'waiting_verification', 'message' => 'bukti diterima, menunggu verifikasi admin']);
}

// --- POST /api/admin/orders/<id>/verify-payment --------------------------------
// Body: {decision: "accept"|"reject"}. Accept: order -> paid.
// Reject: order kembali pending_payment, customer boleh upload bukti ulang.
// (Belum ada auth — sama seperti endpoint resi manual; lihat README.)
if ($method === 'POST' && preg_match('#^/api/admin/orders/([^/]+)/verify-payment$#', $path, $m)) {
    $in = zelva_json_in();
    $decision = (string)($in['decision'] ?? '');
    if (!in_array($decision, ['accept', 'reject'], true)) zelva_json_out(400, ['error' => 'decision harus accept atau reject']);
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] !== 'waiting_verification') zelva_json_out(409, ['error' => 'order tidak menunggu verifikasi']);
    $pay = find_payment($db, $o['order_id']);
    if (!$pay || $pay['method'] !== 'manual' || $pay['status'] !== 'waiting_verification') {
        zelva_json_out(409, ['error' => 'tidak ada pembayaran manual yang menunggu verifikasi']);
    }
    if ($decision === 'accept') {
        $st = $db->prepare("UPDATE payments SET status = 'paid', paid_at = ? WHERE order_id = ?");
        $st->execute([date('Y-m-d H:i:s'), $o['order_id']]);
        set_order_status($db, $o['order_id'], 'paid');
        zelva_json_out(200, ['status' => 'paid']);
    }
    $st = $db->prepare("UPDATE payments SET status = 'rejected' WHERE order_id = ?");
    $st->execute([$o['order_id']]);
    set_order_status($db, $o['order_id'], 'pending_payment');
    zelva_json_out(200, ['status' => 'pending_payment', 'message' => 'bukti ditolak, customer boleh upload ulang']);
}

// --- POST /webhook/midtrans ---------------------------------------------------
// Verifikasi SHA512 dulu, cocokkan nominal, idempotent (paid tidak diulang).
if ($method === 'POST' && $path === '/webhook/midtrans') {
    $raw = file_get_contents('php://input');
    $p = json_decode($raw, true) ?? [];
    $key = $cfg['midtrans_sig'] !== '' ? $cfg['midtrans_sig'] : $cfg['midtrans_key'];
    if (!zelva_verify_midtrans_signature($p, $key)) zelva_json_out(403, ['error' => 'signature tidak cocok']);
    $db = zelva_db();
    $o = find_order($db, (string)($p['order_id'] ?? ''));
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ((int)($p['gross_amount'] ?? 0) !== (int)$o['gross_amount']) zelva_json_out(400, ['error' => 'nominal tidak cocok']);
    $to = zelva_midtrans_to_order_status((string)($p['transaction_status'] ?? ''));
    // Payload VA membawa va_numbers[].va_number (Mandiri: bill_key).
    // Simpan supaya nomor VA tetap tercatat walau charge dan webhook terpisah.
    $vaNumber = zelva_va_number_from_response($p);
    if ($vaNumber !== null) {
        $st = $db->prepare('UPDATE payments SET status = ?, va_number = ?, last_payload = ? WHERE order_id = ?');
        $st->execute([(string)($p['transaction_status'] ?? 'pending'), $vaNumber, $raw, $o['order_id']]);
    } else {
        $st = $db->prepare('UPDATE payments SET status = ?, last_payload = ? WHERE order_id = ?');
        $st->execute([(string)($p['transaction_status'] ?? 'pending'), $raw, $o['order_id']]);
    }
    if ($to !== null) set_order_status($db, $o['order_id'], $to); // idempotent: paid tidak mundur
    zelva_json_out(200, ['ok' => true, 'order_status' => $to]);
}

// --- POST /api/shipping/rates -------------------------------------------------
if ($method === 'POST' && $path === '/api/shipping/rates') {
    $in = zelva_json_in();
    $res = apico_rates($cfg, $cfg['origin_code'], (string)($in['destination_subdistrict_code'] ?? ''),
        (int)($in['weight_grams'] ?? 1000));
    if (isset($res['error'])) zelva_json_out(502, ['error' => $res['error']]);
    zelva_json_out(200, $res['data'] ?? $res);
}

// --- POST /api/shipping/orders -------------------------------------------------
if ($method === 'POST' && $path === '/api/shipping/orders') {
    $in = zelva_json_in();
    $db = zelva_db();
    $o = find_order($db, (string)($in['order_id'] ?? ''));
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if ($o['status'] !== 'paid' && $o['status'] !== 'processed') zelva_json_out(409, ['error' => 'order belum paid']);
    $res = apico_create_order($cfg, (string)($in['quote_id'] ?? ''), (string)($in['picked_up_time'] ?? ''));
    if (isset($res['error'])) zelva_json_out(502, ['error' => $res['error']]);
    $d = $res['data'] ?? $res;
    $st = $db->prepare("INSERT INTO shipments (order_id, courier, service, resi, source, status, quote_id)
        VALUES (?,?,?,?, 'agregator', 'created', ?)");
    $st->execute([$o['order_id'], $o['courier'], $o['service'], $d['resi'] ?? null, $in['quote_id'] ?? null]);
    set_order_status($db, $o['order_id'], 'shipped');
    zelva_json_out(201, ['resi' => $d['resi'] ?? null, 'status' => $d['status'] ?? 'created']);
}

// --- GET /api/orders/<id>/tracking ---------------------------------------------
if ($method === 'GET' && preg_match('#^/api/orders/([^/]+)/tracking$#', $path, $m)) {
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    $st = $db->prepare('SELECT * FROM shipments WHERE order_id = ? ORDER BY id DESC LIMIT 1');
    $st->execute([$o['order_id']]);
    $ship = $st->fetch();
    if (!$ship) zelva_json_out(200, ['order_id' => $o['order_id'], 'status' => $o['status'], 'events' => []]);
    $st = $db->prepare('SELECT event_time, raw_status, label, location FROM tracking_events WHERE shipment_id = ? ORDER BY event_time');
    $st->execute([$ship['id']]);
    zelva_json_out(200, ['order_id' => $o['order_id'], 'resi' => $ship['resi'],
        'courier' => $ship['courier'], 'status' => $o['status'], 'events' => $st->fetchAll()]);
}

// --- POST /webhook/api-co-id -----------------------------------------------------
if ($method === 'POST' && $path === '/webhook/api-co-id') {
    $raw = file_get_contents('php://input');
    $p = json_decode($raw, true) ?? [];
    $sig = $_SERVER['HTTP_' . strtoupper(str_replace('-', '_', $cfg['apico_sig_hdr']))] ?? '';
    if (!zelva_verify_apico_hmac($raw, $sig, $cfg['apico_secret'])) zelva_json_out(403, ['error' => 'HMAC tidak cocok']);
    $map = zelva_apico_event_map();
    $ev = $p['event'] ?? '';
    if (!isset($map[$ev])) zelva_json_out(200, ['ok' => true, 'ignored' => $ev]);
    $db = zelva_db();
    $resi = $p['data']['resi'] ?? $p['resi'] ?? null;
    $st = $db->prepare('SELECT * FROM shipments WHERE resi = ?');
    $st->execute([$resi]);
    $ship = $st->fetch();
    if (!$ship) zelva_json_out(404, ['error' => 'shipment tidak ditemukan']);
    $st = $db->prepare('INSERT INTO tracking_events (shipment_id, raw_status, label) VALUES (?,?,?)');
    try { $st->execute([$ship['id'], $map[$ev]['shipment'], $map[$ev]['label']]); } catch (PDOException $e) { /* duplikat: abaikan */ }
    $st = $db->prepare('UPDATE shipments SET status = ? WHERE id = ?');
    $st->execute([$map[$ev]['shipment'], $ship['id']]);
    if ($map[$ev]['order']) set_order_status($db, $ship['order_id'], $map[$ev]['order']);
    zelva_json_out(200, ['ok' => true, 'event' => $ev]);
}

// --- POST /api/admin/orders/<id>/resi (resi manual) ------------------------------
if ($method === 'POST' && preg_match('#^/api/admin/orders/([^/]+)/resi$#', $path, $m)) {
    $in = zelva_json_in();
    $db = zelva_db();
    $o = find_order($db, $m[1]);
    if (!$o) zelva_json_out(404, ['error' => 'order tidak ditemukan']);
    if (!in_array($o['status'], ['paid', 'processed'], true)) zelva_json_out(409, ['error' => 'order belum paid']);
    $st = $db->prepare("INSERT INTO shipments (order_id, courier, service, resi, source, status)
        VALUES (?,?,?,?,'manual','created')");
    try {
        $st->execute([$o['order_id'], $in['courier'] ?? 'jnt', $in['service'] ?? null, $in['resi'] ?? null]);
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'UNIQUE') || $e->getCode() === '23000') {
            zelva_json_out(409, ['error' => 'resi sudah dipakai order lain']);
        }
        throw $e;
    }
    set_order_status($db, $o['order_id'], 'shipped');
    zelva_json_out(201, ['resi' => $in['resi'] ?? null, 'source' => 'manual']);
}

zelva_json_out(404, ['error' => 'endpoint tidak ditemukan: ' . $method . ' ' . $path]);
