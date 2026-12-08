<?php
// Zelva Shop — config: baca .env (format KEY=value, tanpa library).
// Letakkan .env di root project (sejajar folder public/), bukan di public/.

function zelva_load_env(string $path): array {
    $env = [];
    if (!is_file($path)) return $env;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        $env[trim($k)] = trim($v);
    }
    return $env;
}

function zelva_config(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;
    // config.php ada di root project, jadi __DIR__ sudah root project.
    $root = __DIR__;
    $env = array_merge($_SERVER, zelva_load_env($root . '/.env'));
    $get = fn($k, $d = '') => $env[$k] ?? getenv($k) ?: $d;
    $cfg = [
        'db_dsn'        => $get('DB_DSN', ''),
        'db_user'       => $get('DB_USER', ''),
        'db_pass'       => $get('DB_PASS', ''),
        'sqlite_path'   => (function () use ($get, $root) {
            $p = $get('SQLITE_PATH', $root . '/zelva_dev.db');
            // Jalur relatif di .env diartikan terhadap root project, bukan CWD
            // proses (CWD di shared hosting / php -S bisa beda-beda).
            return str_starts_with($p, '/') ? $p : $root . '/' . ltrim($p, './');
        })(),
        'midtrans_key'  => $get('MIDTRANS_SERVER_KEY', ''),
        'midtrans_sig'  => $get('MIDTRANS_SIGNATURE_KEY', ''),
        'midtrans_prod' => filter_var($get('MIDTRANS_IS_PRODUCTION', 'false'), FILTER_VALIDATE_BOOLEAN),
        'qris_acquirer' => $get('MIDTRANS_QRIS_ACQUIRER', 'gopay'),
        'qris_expiry'   => (int)($get('MIDTRANS_QRIS_EXPIRY_MINUTES', '15') ?: 15),
        'apico_key'     => $get('API_CO_ID_KEY', ''),
        'apico_base'    => $get('API_CO_MODE', 'sandbox') === 'live'
            ? $get('API_CO_BASE_URL_LIVE', '') : $get('API_CO_BASE_URL_SANDBOX', ''),
        'apico_secret'  => $get('API_CO_WEBHOOK_SECRET', ''),
        'apico_sig_hdr' => $get('API_CO_WEBHOOK_SIGNATURE_HEADER', 'x-api-co-signature'),
        'origin_code'   => $get('ZELVA_ORIGIN_SUBDISTRICT_CODE', ''),
        'origin_name'   => $get('ZELVA_ORIGIN_NAME', 'Zelva Shop'),
        'rates_cache_min' => (int)($get('SHIPPING_RATES_CACHE_MINUTES', '60') ?: 60),
        'tracking_stale_min' => (int)($get('TRACKING_STALE_MINUTES', '120') ?: 120),
        // Rekening toko untuk transfer manual (bca/bri/mandiri). Nomor + nama
        // pemilik HANYA di .env — jangan pernah ditulis di kode atau README.
        'manual_banks' => [
            'bca' => ['account' => $get('MANUAL_BANK_BCA_ACCOUNT', ''),
                      'name' => $get('MANUAL_BANK_BCA_NAME', '')],
            'bri' => ['account' => $get('MANUAL_BANK_BRI_ACCOUNT', ''),
                      'name' => $get('MANUAL_BANK_BRI_NAME', '')],
            'mandiri' => ['account' => $get('MANUAL_BANK_MANDIRI_ACCOUNT', ''),
                          'name' => $get('MANUAL_BANK_MANDIRI_NAME', '')],
        ],
        // Order pending_payment lebih tua dari ini (jam) diubah jadi expired
        // oleh scripts/expire-orders.php. Bawaan 24 jam.
        'payment_expiry_hours' => (int)($get('PAYMENT_EXPIRY_HOURS', '24') ?: 24),
        // Bukti transfer: ukuran maksimal (MB) + folder simpan (di luar public/).
        'proof_max_mb' => (int)($get('PROOF_MAX_MB', '5') ?: 5),
        'proof_dir' => $root . '/uploads/proofs',
    ];
    return $cfg;
}
