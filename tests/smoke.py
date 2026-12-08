#!/usr/bin/env python3
# Smoke test PHP native starter — end-to-end via php -S + SQLite, TANPA network.
# Dijalankan tests/smoke.sh. Rekening manual + kunci Midtrans diisi lewat
# environment oleh smoke.sh (nilai dummy), jadi tidak ada panggilan live.
import hashlib
import json
import os
import sqlite3
import subprocess
import sys
import urllib.request
import urllib.error
from datetime import datetime, timedelta, timezone

BASE = "http://127.0.0.1:8126"
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DB = os.path.join(ROOT, "zelva_dev.db")

passed = failed = 0


def check(ok, name):
    global passed, failed
    if ok:
        passed += 1
        print(f"  ok  {name}")
    else:
        failed += 1
        print(f"FAIL  {name}")


def req(method, path, body=None, headers=None):
    data = json.dumps(body).encode() if body is not None else None
    r = urllib.request.Request(BASE + path, data=data, method=method)
    r.add_header("Content-Type", "application/json")
    for k, v in (headers or {}).items():
        r.add_header(k, v)
    try:
        with urllib.request.urlopen(r) as resp:
            return resp.status, json.loads(resp.read() or b"{}")
    except urllib.error.HTTPError as e:
        return e.code, json.loads(e.read() or b"{}")


def multipart(path, fields, file_field, filename, content, mime):
    boundary = "----zelva-smoke-boundary"
    body = b""
    for k, v in fields.items():
        body += f"--{boundary}\r\nContent-Disposition: form-data; name=\"{k}\"\r\n\r\n{v}\r\n".encode()
    body += (f"--{boundary}\r\nContent-Disposition: form-data; name=\"{file_field}\"; "
             f"filename=\"{filename}\"\r\nContent-Type: {mime}\r\n\r\n").encode()
    body += content + f"\r\n--{boundary}--\r\n".encode()
    r = urllib.request.Request(BASE + path, data=body, method="POST")
    r.add_header("Content-Type", f"multipart/form-data; boundary={boundary}")
    try:
        with urllib.request.urlopen(r) as resp:
            return resp.status, json.loads(resp.read() or b"{}")
    except urllib.error.HTTPError as e:
        return e.code, json.loads(e.read() or b"{}")


def db_status(order_id):
    con = sqlite3.connect(DB)
    row = con.execute("SELECT status FROM orders WHERE order_id = ?", (order_id,)).fetchone()
    pay = con.execute(
        "SELECT method, status, va_number, unique_code, transfer_amount, proof_path, paid_at "
        "FROM payments WHERE order_id = ?", (order_id,)).fetchone()
    con.close()
    return (row[0] if row else None), pay


def make_order():
    code, o = req("POST", "/api/orders", {
        "items": [{"name": "Kopi Gula Aren 500g", "price": 50000, "qty": 2, "weight_grams": 500}],
        "shipping": {"cost": 10500, "courier": "jnt", "service": "EZ"},
        "recipient": {"name": "Budi", "address": "Jl. Merdeka No. 1",
                      "subdistrict": "Cikole", "subdistrict_code": "3272010001"}})
    assert code == 201, f"buat order gagal: {o}"
    return o["order_id"], o["gross_amount"]


PNG_1X1 = bytes.fromhex(
    "89504e470d0a1a0a0000000d49484452000000010000000108060000001f15c489"
    "0000000a49444154789c6360000000020001e221bc330000000049454e44ae426082")

# 1. Health
code, _ = req("GET", "/health")
check(code == 200, "health ok")

# 2. Transfer manual: kode unik + nominal
oid_a, gross_a = make_order()
code, m = req("POST", f"/api/orders/{oid_a}/pay-manual", {"bank": "bca"})
check(code == 200 and m.get("bank") == "bca" and m.get("account_number") == "1234567890"
      and m.get("account_name") == "Zelva Shop", "pay-manual bca kembalikan rekening toko")
check(code == 200 and 100 <= m.get("unique_code", 0) <= 999
      and m.get("transfer_amount") == gross_a + m.get("unique_code", 0),
      "transfer_amount = gross + kode unik 3 digit")
check(code == 200 and m.get("pay_before"), "pay-manual kembalikan batas bayar")
code, _ = req("POST", f"/api/orders/{oid_a}/pay-manual", {"bank": "cimb"})
check(code == 400, "pay-manual bank di luar daftar toko ditolak (cimb)")
code, _ = req("POST", f"/api/orders/{oid_a}/pay-manual", {"bank": "bca"})
check(code == 200, "pay-manual ulang boleh (kode baru, satu baris payment)")

# 3. Bukti transfer: upload -> verifikasi -> reject -> upload ulang -> accept
code, p = multipart(f"/api/orders/{oid_a}/proof", {}, "proof", "bukti.png", PNG_1X1, "image/png")
check(code == 200 and p.get("status") == "waiting_verification", "upload bukti -> waiting_verification")
st, pay = db_status(oid_a)
check(st == "waiting_verification" and pay and pay[1] == "waiting_verification"
      and pay[5] and pay[5].endswith(".png"), "payment tersimpan: status + proof_path acak")
code, _ = multipart(f"/api/orders/{oid_a}/proof", {}, "proof", "bukti.png", PNG_1X1, "image/png")
check(code == 409, "upload bukti kedua saat menunggu verifikasi ditolak")
code, v = req("POST", f"/api/admin/orders/{oid_a}/verify-payment", {"decision": "reject"})
check(code == 200 and v.get("status") == "pending_payment", "reject: order kembali pending_payment")
code, p = multipart(f"/api/orders/{oid_a}/proof", {}, "proof", "bukti2.png", PNG_1X1, "image/png")
check(code == 200, "upload bukti ulang setelah reject boleh")
code, v = req("POST", f"/api/admin/orders/{oid_a}/verify-payment", {"decision": "accept"})
check(code == 200 and v.get("status") == "paid", "accept: order -> paid")
st, pay = db_status(oid_a)
check(st == "paid" and pay and pay[1] == "paid" and pay[6], "payment paid + paid_at terisi")
code, _ = req("POST", f"/api/admin/orders/{oid_a}/verify-payment", {"decision": "accept"})
check(code == 409, "verify order yang sudah paid ditolak")
code, _ = multipart(f"/api/orders/{oid_a}/proof", {}, "proof", "bukti.png", PNG_1X1, "image/png")
check(code == 409, "upload bukti ke order paid ditolak")
code, _ = multipart(f"/api/orders/{oid_a}/proof", {}, "proof", "bukti.txt", b"bukan gambar",
                    "text/plain")
check(code == 409, "bukti non-gambar ke order paid tetap ditolak duluan (status)")

# 4. Validasi file bukti pada order manual baru (bukan gambar / terlalu besar)
oid_b, _ = make_order()
req("POST", f"/api/orders/{oid_b}/pay-manual", {"bank": "bri"})
code, _ = multipart(f"/api/orders/{oid_b}/proof", {}, "proof", "bukti.txt", b"bukan gambar",
                    "text/plain")
check(code == 400, "bukti bukan JPG/PNG ditolak")

# 5. Expiry otomatis: pending lama -> expired, waiting_verification tidak ikut
oid_c, _ = make_order()
req("POST", f"/api/orders/{oid_c}/pay-manual", {"bank": "mandiri"})
multipart(f"/api/orders/{oid_c}/proof", {}, "proof", "bukti.png", PNG_1X1, "image/png")
old = (datetime.now(timezone.utc) - timedelta(hours=25)).strftime("%Y-%m-%d %H:%M:%S")
con = sqlite3.connect(DB)
con.execute("UPDATE orders SET created_at = ? WHERE order_id = ?", (old, oid_b))
con.execute("UPDATE orders SET created_at = ? WHERE order_id = ?", (old, oid_c))
con.commit()
con.close()
out = subprocess.run(["php", "scripts/expire-orders.php"], cwd=ROOT,
                     capture_output=True, text=True)
check(out.returncode == 0 and out.stdout.startswith("1 order kedaluwarsa"),
      f"expire-orders.php: 1 order kedaluwarsa ({out.stdout.strip()})")
st_b, _ = db_status(oid_b)
st_c, _ = db_status(oid_c)
st_a, _ = db_status(oid_a)
check(st_b == "expired", "pending_payment 25 jam -> expired")
check(st_c == "waiting_verification", "waiting_verification 25 jam TIDAK ikut expired")
check(st_a == "paid", "order paid tidak ikut expired")
out = subprocess.run(["php", "scripts/expire-orders.php"], cwd=ROOT,
                     capture_output=True, text=True)
check(out.stdout.startswith("0 order kedaluwarsa"), "expire kedua: 0 order")

# 6. VA Midtrans: validasi bank + tanpa kunci (tanpa network)
oid_d, _ = make_order()
code, _ = req("POST", f"/api/orders/{oid_d}/pay-va", {"bank": "danamon"})
check(code == 400, "pay-va bank di luar daftar ditolak")
code, _ = req("POST", f"/api/orders/{oid_d}/pay-va", {"bank": "bca"})
check(code == 500, "pay-va tanpa MIDTRANS_SERVER_KEY -> 500 (belum panggil network)")
code, _ = req("POST", f"/api/orders/{oid_d}/pay-qris", {})
check(code == 500, "pay-qris tanpa kunci tetap 500 (perilaku lama tidak berubah)")

# 7. Webhook Midtrans VA: signature SHA512 + va_numbers -> paid, va_number tersimpan
oid_e, gross_e = make_order()
req("POST", f"/api/orders/{oid_e}/pay-manual", {"bank": "bca"})
payload = {"order_id": oid_e, "status_code": "200", "gross_amount": str(gross_e),
           "transaction_status": "settlement", "transaction_id": "trx-va-1",
           "va_numbers": [{"bank": "bca", "va_number": "1234567890"}]}
payload["signature_key"] = hashlib.sha512(
    (oid_e + "200" + str(gross_e)).encode()).hexdigest()  # kunci kosong (smoke)
code, w = req("POST", "/webhook/midtrans", payload)
check(code == 200 and w.get("order_status") == "paid", "webhook VA settlement -> paid")
st_e, pay_e = db_status(oid_e)
check(st_e == "paid" and pay_e and pay_e[2] == "1234567890",
      "webhook VA menyimpan va_number ke payments")
payload["signature_key"] = "salah"
code, _ = req("POST", "/webhook/midtrans", payload)
check(code == 403, "webhook signature palsu ditolak")
code, w = req("POST", "/webhook/midtrans", {**payload, "signature_key":
              hashlib.sha512((oid_e + "200" + str(gross_e)).encode()).hexdigest()})
check(code == 200 and w.get("order_status") == "paid",
      "webhook settlement kedua idempotent (paid tidak berubah)")

print(f"\n{passed} lolos, {failed} gagal")
sys.exit(1 if failed else 0)
