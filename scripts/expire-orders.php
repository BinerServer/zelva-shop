<?php
// Zelva Shop — expiry otomatis order yang tidak dibayar.
//   php scripts/expire-orders.php
// Dijalankan lewat cron (lihat README): order pending_payment yang lebih tua
// dari PAYMENT_EXPIRY_HOURS (bawaan 24 jam) diubah jadi expired.
// Order waiting_verification TIDAK ikut: bukti sudah masuk, tinggal admin cek.
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("hanya boleh dijalankan dari CLI\n");
}
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/logic.php';

$cfg = zelva_config();
$db = zelva_db();
$n = zelva_expire_orders($db, $cfg['payment_expiry_hours']);
echo "$n order kedaluwarsa (pending_payment lebih dari {$cfg['payment_expiry_hours']} jam)\n";
