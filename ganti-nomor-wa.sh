#!/bin/bash
# Ganti nomor WhatsApp placeholder di semua layar Zelva Shop.
# Pakai: ./ganti-nomor-wa.sh 628xxxxxxxxxx
# Target: views/stitch/*/code.html (export Stitch — hanya nomor WA yang
# diganti, desain tidak diubah). Jalankan dari root project.
set -e
cd "$(dirname "$0")"
if [ -z "$1" ]; then
  echo "Pakai: ./ganti-nomor-wa.sh 628xxxxxxxxxx"
  exit 1
fi
NOMOR="$1"
if ! echo "$NOMOR" | grep -Eq '^62[0-9]{9,12}$'; then
  echo "Nomor harus diawali 62, contoh: 6281234567890"
  exit 1
fi
grep -rl 'wa.me/6281234567890' --include='code.html' views/stitch/ | while read -r f; do
  sed -i "s|wa.me/6281234567890|wa.me/$NOMOR|g" "$f"
done
echo "Selesai — nomor WA di semua layar diganti jadi $NOMOR."
echo "Cek: grep -r 'wa.me/6281234567890' --include='code.html' views/stitch/ (harus kosong)"
