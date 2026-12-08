<?php
// Zelva Shop — klien api.co.id (REST, header x-api-co-id).
// Base URL SALIN PERSIS dari dashboard/docs.api.co.id — jangan menebak.

function apico_request(array $cfg, string $method, string $path, array $body = []): array {
    if ($cfg['apico_base'] === '' || $cfg['apico_key'] === '') {
        return ['error' => 'API_CO_BASE_URL / API_CO_ID_KEY belum diisi di .env'];
    }
    $url = rtrim($cfg['apico_base'], '/') . $path;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'x-api-co-id: ' . $cfg['apico_key']],
    ];
    if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($body);
        $opts[CURLOPT_HTTPHEADER][] = 'Content-Type: application/x-www-form-urlencoded';
    }
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $res = json_decode((string)$raw, true) ?? [];
    if ($code >= 400) return ['error' => $res['message'] ?? "api.co.id HTTP $code"];
    return $res;
}

// GET /courier/v2/rates — 1 panggilan = tarif 10 kurir. Kuota gratis 1.000/bulan.
function apico_rates(array $cfg, string $origin, string $dest, int $weightGrams): array {
    return apico_request($cfg, 'POST', '/courier/v2/rates', [
        'origin' => $origin, 'destination' => $dest, 'weight' => $weightGrams,
    ]);
}

// POST /courier/v1/orders — dari quote_id + picked_up_time, balik resi.
function apico_create_order(array $cfg, string $quoteId, string $pickedUpTime, array $extra = []): array {
    return apico_request($cfg, 'POST', '/courier/v1/orders',
        array_merge(['quote_id' => $quoteId, 'picked_up_time' => $pickedUpTime], $extra));
}

// GET /courier/v1/orders/track/{resi}
function apico_track(array $cfg, string $resi): array {
    return apico_request($cfg, 'GET', '/courier/v1/orders/track/' . urlencode($resi));
}
