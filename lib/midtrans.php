<?php
// Zelva Shop — Midtrans Core API (QRIS dinamis) via cURL, tanpa SDK.
// POST /v2/charge { payment_type: "qris", transaction_details, ... }

require_once __DIR__ . '/logic.php'; // builder payload VA + baca nomor VA

function midtrans_base_url(bool $isProduction): string {
    return $isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
}

function midtrans_charge_qris(array $cfg, string $orderId, int $grossAmount, array $items): array {
    $url = midtrans_base_url($cfg['midtrans_prod']) . '/v2/charge';
    $payload = [
        'payment_type' => 'qris',
        'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
        'item_details' => array_map(fn($it) => [
            'id' => $it['name'] ?? 'item', 'price' => (int)$it['price'],
            'quantity' => (int)$it['qty'], 'name' => $it['name'] ?? 'item',
        ], $items),
        'qris' => ['acquirer' => $cfg['qris_acquirer']],
        'custom_expiry' => [
            'order_time' => gmdate('Y-m-d H:i:s O'),
            'expiry_duration' => $cfg['qris_expiry'],
            'unit' => 'minute',
        ],
    ];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json', 'Accept: application/json',
            'Authorization: Basic ' . base64_encode($cfg['midtrans_key'] . ':'),
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $res = json_decode((string)$raw, true) ?? [];
    if ($code >= 400) return ['error' => $res['status_message'] ?? "Midtrans HTTP $code"];
    // Cari action generate-qr-code (URL gambar QR).
    $qrUrl = null;
    foreach ($res['actions'] ?? [] as $a) {
        if (($a['name'] ?? '') === 'generate-qr-code') $qrUrl = $a['url'];
    }
    return [
        'transaction_id' => $res['transaction_id'] ?? null,
        'qr_url' => $qrUrl, 'qr_string' => $res['qr_string'] ?? null,
        'status' => $res['transaction_status'] ?? null,
        'expiry_time' => $res['expiry_time'] ?? null,
        'raw' => $res,
    ];
}

// Charge Virtual Account: POST /v2/charge { payment_type: "bank_transfer",
// bank_transfer: { bank } }. Jawaban membawa va_numbers[].va_number
// (Mandiri: bill_key + biller_code) dan expiry_time.
function midtrans_charge_va(array $cfg, string $orderId, int $grossAmount, string $bank, array $items): array {
    $url = midtrans_base_url($cfg['midtrans_prod']) . '/v2/charge';
    $payload = zelva_va_charge_payload($orderId, $grossAmount, $bank, $items);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json', 'Accept: application/json',
            'Authorization: Basic ' . base64_encode($cfg['midtrans_key'] . ':'),
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $res = json_decode((string)$raw, true) ?? [];
    if ($code >= 400) return ['error' => $res['status_message'] ?? "Midtrans HTTP $code"];
    return [
        'transaction_id' => $res['transaction_id'] ?? null,
        'va_number' => zelva_va_number_from_response($res),
        'biller_code' => $res['biller_code'] ?? null,
        'bill_key' => $res['bill_key'] ?? null,
        'status' => $res['transaction_status'] ?? null,
        'expiry_time' => $res['expiry_time'] ?? null,
        'raw' => $res,
    ];
}

function midtrans_get_status(array $cfg, string $orderId): array {
    $url = midtrans_base_url($cfg['midtrans_prod']) . "/v2/{$orderId}/status";
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json',
            'Authorization: Basic ' . base64_encode($cfg['midtrans_key'] . ':')],
        CURLOPT_TIMEOUT => 30,
    ]);
    $raw = curl_exec($ch);
    curl_close($ch);
    return json_decode((string)$raw, true) ?? [];
}
