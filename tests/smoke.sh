#!/bin/bash
# Smoke test PHP native starter — jalankan dari root project.
# End-to-end via php -S + SQLite, TANPA panggilan live (Midtrans/api.co.id
# tidak dipanggil; rekening manual + kunci diisi nilai dummy lewat env).
set -e
cd "$(dirname "$0")/.."
rm -f zelva_dev.db
rm -f uploads/proofs/*.jpg uploads/proofs/*.png
export MANUAL_BANK_BCA_ACCOUNT=1234567890 MANUAL_BANK_BCA_NAME="Zelva Shop"
export MANUAL_BANK_BRI_ACCOUNT=0987654321 MANUAL_BANK_BRI_NAME="Zelva Shop"
export MANUAL_BANK_MANDIRI_ACCOUNT=1122334455 MANUAL_BANK_MANDIRI_NAME="Zelva Shop"
php -S 127.0.0.1:8126 -t public >/tmp/zelva-php-smoke.log 2>&1 &
SRV=$!
trap "kill $SRV 2>/dev/null || true" EXIT
sleep 2
python3 tests/smoke.py
