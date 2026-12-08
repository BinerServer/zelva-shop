<?php
// Zelva Shop — PDO: MySQL (produksi/shared hosting) atau SQLite (tes lokal).
// Semua query di index.php memakai prepared statement.

require_once __DIR__ . '/../config.php';

function zelva_db(): PDO {
    static $db = null;
    if ($db !== null) return $db;
    $cfg = zelva_config();
    if ($cfg['db_dsn'] !== '') {
        $db = new PDO($cfg['db_dsn'], $cfg['db_user'], $cfg['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } else {
        $db = new PDO('sqlite:' . $cfg['sqlite_path'], null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        // Migrasi lokal otomatis dari schema-sqlite.sql bila tabel belum ada.
        $has = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='orders'")->fetch();
        if (!$has) {
            $db->exec(file_get_contents(dirname(__DIR__) . '/schema-sqlite.sql'));
        }
    }
    return $db;
}

function zelva_json_out(int $code, array $data): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function zelva_json_in(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
