<?php
// Zelva Shop — tes CLI tanpa network / database.
//   php tests/run.php
// Menguji: total order, SHA512 Midtrans, mesin status, pemetaan 7 event
// api.co.id, HMAC, dan idempotensi (settlement ganda = paid sekali).
require_once __DIR__ . '/../lib/logic.php';

$pass = $fail = 0;
function check(bool $ok, string $name): void {
    global $pass, $fail;
    if ($ok) { $pass++; echo "  ok  $name\n"; }
    else { $fail++; echo "FAIL  $name\n"; }
}

// 1. Total: subtotal + ongkir - diskon
$t = zelva_calc_total(
    [['price' => 50000, 'qty' => 2], ['price' => 12000, 'qty' => 1]], 10500, 5000);
check($t['subtotal'] === 112000 && $t['gross_amount'] === 117500, 'total order 112000 + 10500 - 5000 = 117500');
check(zelva_calc_total([['price' => 1000, 'qty' => 1]], 0, 5000)['gross_amount'] === 0, 'total tidak pernah negatif');

// 2. SHA512 Midtrans: vektor dari spesifikasi (order_id + status_code + gross_amount + key)
$payload = ['order_id' => 'ZELVA-20261205-0001', 'status_code' => '200',
    'gross_amount' => '117500', 'signature_key' => ''];
$payload['signature_key'] = hash('sha512', 'ZELVA-20261205-0001200117500' . 'server-key-rahasia');
check(zelva_verify_midtrans_signature($payload, 'server-key-rahasia'), 'signature Midtrans valid diterima');
$payload['signature_key'] = 'salah';
check(!zelva_verify_midtrans_signature($payload, 'server-key-rahasia'), 'signature Midtrans palsu ditolak');

// 3. Mesin status
check(zelva_can_transition('pending_payment', 'paid'), 'pending_payment -> paid boleh');
check(zelva_can_transition('paid', 'shipped'), 'paid -> shipped boleh (resi terbit)');
check(!zelva_can_transition('pending_payment', 'shipped'), 'pending_payment -> shipped ditolak (belum bayar)');
check(!zelva_can_transition('paid', 'pending_payment'), 'paid tidak boleh mundur');
check(!zelva_can_transition('delivered', 'shipped'), 'delivered terminal');
check(zelva_midtrans_to_order_status('settlement') === 'paid', 'settlement -> paid');
check(zelva_midtrans_to_order_status('expire') === 'expired', 'expire -> expired');
check(zelva_midtrans_to_order_status('pending') === null, 'pending tidak mengubah status');

// 4. Pemetaan 7 event api.co.id
$map = zelva_apico_event_map();
check(count($map) === 7, 'api.co.id punya 7 event');
check($map['order.delivered']['order'] === 'delivered', 'order.delivered -> delivered');
check($map['order.problem']['order'] === null, 'order.problem tidak mengubah status order');
check(zelva_tracking_label('delivered') === 'Paket diterima', 'label tracking delivered');

// 5. HMAC api.co.id
$body = '{"event":"order.delivered"}';
$sig = hash_hmac('sha256', $body, 'secret-webhook');
check(zelva_verify_apico_hmac($body, $sig, 'secret-webhook'), 'HMAC api.co.id valid diterima');
check(!zelva_verify_apico_hmac($body, '00', 'secret-webhook'), 'HMAC api.co.id palsu ditolak');
check(!zelva_verify_apico_hmac($body, $sig, ''), 'HMAC tanpa secret ditolak');

// 6. Idempotensi: settlement ganda — simulasi mesin status (paid -> paid ditolak,
//    jadi pemrosesan kedua tidak mengubah apa-apa).
check(!zelva_can_transition('paid', 'paid'), 'settlement kedua tidak memproses ulang (paid -> paid ditolak)');

// 7. VA Midtrans: builder payload per bank (tanpa network)
foreach (zelva_va_banks() as $bank) {
    $p = zelva_va_charge_payload('ZELVA-20261208-0001', 117500, $bank,
        [['name' => 'Kopi', 'price' => 117500, 'qty' => 1]]);
    check($p['payment_type'] === 'bank_transfer' && $p['bank_transfer']['bank'] === $bank
        && $p['transaction_details']['gross_amount'] === 117500, "payload VA $bank");
}
check(count(zelva_va_banks()) === 6, 'VA punya 6 bank');
check(zelva_va_number_from_response(['va_numbers' => [['bank' => 'bca', 'va_number' => '1234567890']]]) === '1234567890', 'va_number dibaca dari va_numbers');
check(zelva_va_number_from_response(['bill_key' => '887788123456', 'biller_code' => '70012']) === '887788123456', 'mandiri pakai bill_key, bukan va_number');
check(zelva_va_number_from_response([]) === null, 'tanpa va_numbers/bill_key -> null');
check(zelva_manual_banks() === ['bca', 'bri', 'mandiri'], 'bank manual toko: bca/bri/mandiri');
check(!in_array('cimb', zelva_manual_banks(), true), 'cimb bukan bank manual toko');

// 8. Transfer manual: nominal + kode unik
check(zelva_transfer_amount(117500, 123) === 117623, 'transfer = gross + kode unik');
check(strtotime(zelva_manual_pay_before(24)) > time(), 'batas bayar 24 jam ke depan');

// 9. Mesin status baru: waiting_verification (bukti transfer)
check(zelva_can_transition('pending_payment', 'waiting_verification'), 'pending_payment -> waiting_verification boleh');
check(zelva_can_transition('waiting_verification', 'paid'), 'waiting_verification -> paid boleh (accept)');
check(zelva_can_transition('waiting_verification', 'pending_payment'), 'reject: waiting_verification -> pending_payment boleh');
check(!zelva_can_transition('waiting_verification', 'expired'), 'waiting_verification tidak bisa expired');
check(!zelva_can_transition('paid', 'waiting_verification'), 'paid tidak boleh mundur ke waiting_verification');

// 10. Kode unik + expiry — pakai SQLite in-memory (tanpa MySQL, tanpa network)
$mem = new PDO('sqlite::memory:');
$mem->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$mem->exec(file_get_contents(__DIR__ . '/../schema-sqlite.sql'));
$mem->exec("INSERT INTO orders (order_id, subtotal, shipping_cost, discount, gross_amount, status)
    VALUES ('ZELVA-TEST-0001', 100000, 0, 0, 100000, 'pending_payment')");
$mem->exec("INSERT INTO payments (order_id, provider, method, unique_code, transfer_amount, status)
    VALUES ('ZELVA-TEST-0001', 'manual', 'manual', 123, 100123, 'waiting_proof')");
$draws = [123, 456];
$code = zelva_generate_unique_code($mem, function () use (&$draws) { return array_shift($draws); });
check($code === 456, 'kode unik bentrok dilewati (123 sudah dipakai order aktif)');
check(zelva_generate_unique_code($mem, fn() => 500) === 500, 'kode unik bebas langsung dipakai');
check(zelva_generate_unique_code($mem, fn() => 99) === null, 'kode di luar 100-999 ditolak');

// 11. Expiry: hanya pending_payment lama yang expired
$old = date('Y-m-d H:i:s', time() - 25 * 3600);
$recent = date('Y-m-d H:i:s', time() - 60);
$mem->exec("INSERT INTO orders (order_id, subtotal, shipping_cost, discount, gross_amount, status, created_at)
    VALUES ('ZELVA-TEST-0002', 50000, 0, 0, 50000, 'pending_payment', '$old')");
$mem->exec("INSERT INTO orders (order_id, subtotal, shipping_cost, discount, gross_amount, status, created_at)
    VALUES ('ZELVA-TEST-0003', 50000, 0, 0, 50000, 'pending_payment', '$recent')");
$mem->exec("INSERT INTO orders (order_id, subtotal, shipping_cost, discount, gross_amount, status, created_at)
    VALUES ('ZELVA-TEST-0004', 50000, 0, 0, 50000, 'waiting_verification', '$old')");
check(zelva_order_is_expired('pending_payment', $old, 24), 'pending lama -> expired');
check(!zelva_order_is_expired('pending_payment', $recent, 24), 'pending baru belum expired');
check(!zelva_order_is_expired('waiting_verification', $old, 24), 'waiting_verification tidak ikut expire');
check(zelva_expire_orders($mem, 24) === 1, 'expire hanya mengubah 1 order pending lama');
$st = $mem->query("SELECT order_id, status FROM orders WHERE order_id LIKE 'ZELVA-TEST-%' ORDER BY order_id");
$rows = array_column($st->fetchAll(), 'status', 'order_id');
check($rows['ZELVA-TEST-0002'] === 'expired' && $rows['ZELVA-TEST-0003'] === 'pending_payment'
    && $rows['ZELVA-TEST-0004'] === 'waiting_verification', 'status setelah expire sesuai');

// 12. Validasi bukti transfer
$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='); // PNG 1x1
$tmp = tempnam(sys_get_temp_dir(), 'proof');
file_put_contents($tmp, $png);
check(zelva_validate_proof_upload(['error' => UPLOAD_ERR_OK, 'size' => strlen($png), 'tmp_name' => $tmp], 5 * 1024 * 1024) === null, 'bukti PNG valid diterima');
check(zelva_validate_proof_upload(['error' => UPLOAD_ERR_OK, 'size' => 6 * 1024 * 1024, 'tmp_name' => $tmp], 5 * 1024 * 1024) !== null, 'bukti >5MB ditolak');
check(zelva_validate_proof_upload(['error' => UPLOAD_ERR_NO_FILE], 5 * 1024 * 1024) !== null, 'tanpa file ditolak');
file_put_contents($tmp, 'bukan gambar');
check(zelva_validate_proof_upload(['error' => UPLOAD_ERR_OK, 'size' => 12, 'tmp_name' => $tmp], 5 * 1024 * 1024) !== null, 'bukti bukan gambar ditolak');
unlink($tmp);
check(preg_match('/^[0-9a-f]{32}\.(jpg|png)$/', zelva_proof_filename('image/png')) === 1, 'nama file bukti acak + ekstensi png');

echo "\n$pass lolos, $fail gagal\n";
exit($fail > 0 ? 1 : 0);
