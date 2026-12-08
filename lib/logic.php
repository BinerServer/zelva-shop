<?php
// Zelva Shop — logika murni (tanpa DB/network): total, mesin status,
// verifikasi webhook Midtrans (SHA512) + api.co.id (HMAC), pemetaan event.
// Dipakai public/index.php DAN tests/run.php — satu sumber kebenaran.

function zelva_calc_total(array $items, int $shippingCost, int $discount): array {
    $subtotal = 0;
    foreach ($items as $it) {
        $subtotal += (int)$it['price'] * (int)$it['qty'];
    }
    $gross = max(0, $subtotal + $shippingCost - $discount);
    return ['subtotal' => $subtotal, 'gross_amount' => $gross];
}

function zelva_new_order_id(PDO $db, string $prefix = 'ZELVA'): string {
    $date = date('Ymd');
    $n = (int)$db->query("SELECT COUNT(*) FROM orders WHERE order_id LIKE '{$prefix}-{$date}-%'")->fetchColumn() + 1;
    return sprintf('%s-%s-%04d', $prefix, $date, $n);
}

// Mesin status order. 'paid' tidak pernah mundur; transisi ilegal ditolak.
function zelva_can_transition(string $from, string $to): bool {
    $allowed = [
        'pending_payment'     => ['paid', 'waiting_verification', 'expired', 'cancelled'],
        'waiting_verification' => ['paid', 'pending_payment'],
        'paid'            => ['processed', 'shipped', 'cancelled'],
        'processed'       => ['shipped', 'cancelled'],
        'shipped'         => ['delivered', 'returned'],
        'delivered'       => [],
        'expired'         => [],
        'cancelled'       => [],
        'returned'        => [],
    ];
    return in_array($to, $allowed[$from] ?? [], true);
}

// Midtrans: signature_key = SHA512(order_id + status_code + gross_amount + server_key)
function zelva_verify_midtrans_signature(array $payload, string $serverKey): bool {
    $expect = hash('sha512', ($payload['order_id'] ?? '') . ($payload['status_code'] ?? '')
        . ($payload['gross_amount'] ?? '') . $serverKey);
    return hash_equals($expect, (string)($payload['signature_key'] ?? ''));
}

function zelva_midtrans_to_order_status(string $txStatus): ?string {
    return match ($txStatus) {
        'settlement', 'capture' => 'paid',
        'expire' => 'expired',
        'cancel', 'deny' => 'cancelled',
        default => null,
    };
}

// api.co.id: 7 event -> status shipment + status order.
function zelva_apico_event_map(): array {
    return [
        'order.created'   => ['shipment' => 'created',   'order' => 'shipped',   'label' => 'Resi terbit'],
        'order.shipping'  => ['shipment' => 'shipping',  'order' => 'shipped',   'label' => 'Paket dalam perjalanan'],
        'order.delivered' => ['shipment' => 'delivered', 'order' => 'delivered', 'label' => 'Paket diterima'],
        'order.returned'  => ['shipment' => 'returned',  'order' => 'returned',  'label' => 'Paket dikembalikan'],
        'order.cancelled' => ['shipment' => 'cancelled', 'order' => 'cancelled', 'label' => 'Pengiriman dibatalkan'],
        'order.problem'   => ['shipment' => 'problem',   'order' => null,        'label' => 'Ada kendala pengiriman'],
        'order.failed'    => ['shipment' => 'failed',    'order' => null,        'label' => 'Pengiriman gagal'],
    ];
}

// HMAC webhook api.co.id: format persisnya cek di dashboard saat mendaftarkan
// webhook (nama header + algoritma ada di .env.example sebagai placeholder).
// Fungsi ini menerima payload mentah + signature header, bandingkan HMAC-SHA256.
function zelva_verify_apico_hmac(string $rawBody, string $signature, string $secret): bool {
    if ($secret === '' || $signature === '') return false;
    $expect = hash_hmac('sha256', $rawBody, $secret);
    $sig = str_starts_with($signature, 'sha256=') ? substr($signature, 7) : $signature;
    return hash_equals($expect, $sig);
}

function zelva_tracking_label(string $rawStatus): string {
    $map = zelva_apico_event_map();
    foreach ($map as $ev => $m) {
        if ($m['shipment'] === $rawStatus) return $m['label'];
    }
    return $rawStatus;
}

// --- Pembayaran: VA Midtrans + transfer manual -------------------------------
// Bank yang didukung Midtrans untuk Virtual Account (bank_transfer).
function zelva_va_banks(): array {
    return ['bca', 'bri', 'bni', 'mandiri', 'permata', 'cimb'];
}

// Bank toko untuk transfer manual (rekening di .env, bukan di kode).
function zelva_manual_banks(): array {
    return ['bca', 'bri', 'mandiri'];
}

// Payload charge VA — fungsi murni supaya bisa dites tanpa network.
// Dipakai lib/midtrans.php::midtrans_charge_va().
function zelva_va_charge_payload(string $orderId, int $grossAmount, string $bank, array $items): array {
    return [
        'payment_type' => 'bank_transfer',
        'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
        'item_details' => array_map(fn($it) => [
            'id' => $it['name'] ?? 'item', 'price' => (int)$it['price'],
            'quantity' => (int)$it['qty'], 'name' => $it['name'] ?? 'item',
        ], $items),
        'bank_transfer' => ['bank' => $bank],
    ];
}

// Nomor VA dari jawaban Midtrans. Mandiri tidak mengembalikan va_number,
// melainkan bill_key + biller_code — pakai bill_key sebagai nomor bayarnya.
function zelva_va_number_from_response(array $res): ?string {
    $va = $res['va_numbers'][0]['va_number'] ?? null;
    if (is_string($va) && $va !== '') return $va;
    $billKey = $res['bill_key'] ?? null;
    return is_string($billKey) && $billKey !== '' ? $billKey : null;
}

// Transfer manual: kode unik 3 digit (100-999). Nominal yang ditransfer
// customer = harga + ongkir + kode unik, supaya tiap transfer bisa dikenali
// dari mutasi tanpa perlu bukti saja.
function zelva_transfer_amount(int $grossAmount, int $uniqueCode): int {
    return $grossAmount + $uniqueCode;
}

// Cari kode unik yang belum dipakai order manual lain yang masih aktif
// (menunggu bukti / menunggu verifikasi). $rand bisa diisi fungsi penentu
// di tes; di produksi pakai random_int().
function zelva_generate_unique_code(PDO $db, ?callable $rand = null): ?int {
    $draw = $rand ?? fn() => random_int(100, 999);
    for ($i = 0; $i < 20; $i++) {
        $code = (int)$draw();
        if ($code < 100 || $code > 999) continue;
        $st = $db->prepare("SELECT COUNT(*) FROM payments WHERE method = 'manual'
            AND unique_code = ? AND status IN ('waiting_proof', 'waiting_verification')");
        $st->execute([$code]);
        if ((int)$st->fetchColumn() === 0) return $code;
    }
    return null; // 900 kode habis — praktisnya tidak terjadi
}

// Batas bayar transfer manual (format DATETIME, zona waktu server).
function zelva_manual_pay_before(int $hours, ?int $now = null): string {
    return date('Y-m-d H:i:s', ($now ?? time()) + $hours * 3600);
}

// Validasi file bukti transfer (array $_FILES). Kembalikan pesan error
// dalam Bahasa Indonesia, atau null bila file boleh diterima.
function zelva_validate_proof_upload(array $file, int $maxBytes): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return 'bukti transfer belum dipilih';
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) return 'gagal mengunggah bukti transfer';
    if (($file['size'] ?? 0) > $maxBytes) return 'ukuran bukti maksimal ' . (int)($maxBytes / 1024 / 1024) . 'MB';
    if (!is_file($file['tmp_name'] ?? '')) return 'file bukti tidak ditemukan';
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png'], true)) return 'bukti harus berupa gambar JPG atau PNG';
    return null;
}

// Nama file bukti yang disimpan: acak, tanpa nama asli customer.
function zelva_proof_filename(string $mime): string {
    $ext = $mime === 'image/png' ? 'png' : 'jpg';
    return bin2hex(random_bytes(16)) . '.' . $ext;
}

// --- Expiry otomatis ---------------------------------------------------------
// Order dianggap kedaluwarsa bila masih pending_payment dan dibuat lebih
// dari $hours jam lalu. waiting_verification TIDAK ikut: bukti sudah masuk,
// tinggal admin yang memeriksa.
function zelva_order_is_expired(string $status, string $createdAt, int $hours, ?int $now = null): bool {
    if ($status !== 'pending_payment') return false;
    return strtotime($createdAt) < ($now ?? time()) - $hours * 3600;
}

// Ubah semua order pending_payment yang sudah lewat batas jadi expired.
// Kembalikan jumlah order yang diubah. Dipakai scripts/expire-orders.php.
function zelva_expire_orders(PDO $db, int $hours): int {
    $cutoff = date('Y-m-d H:i:s', time() - $hours * 3600);
    $st = $db->prepare("UPDATE orders SET status = 'expired'
        WHERE status = 'pending_payment' AND created_at < ?");
    $st->execute([$cutoff]);
    return $st->rowCount();
}
