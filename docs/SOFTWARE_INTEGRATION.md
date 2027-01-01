# Dokumen Teknis Lisensi VibeTool

Untuk developer, atau AI, yang membuat software yang dijual di [vibetool.id](https://vibetool.id). Isinya cara software memeriksa lisensi pembeli lewat API. Anda tidak perlu membuka kode sumber situsnya.

Langkah di dashboard (memilih tipe produk, menguji, melayani pembeli) ada di Panduan Lisensi, [untuk member penjual](https://vibetool.id/dashboard/license-guide) dan [untuk admin](https://vibetool.id/admin/licenses/guide). Kalau software Anda dibuat dengan AI, salin saja instruksi yang ada di sana.

> Semua permintaan dan jawaban memakai JSON. API-nya publik dan tidak butuh API key.

**Isi dokumen**

- [1. Konsep singkat](#1-konsep-singkat)
- [2. Daftar endpoint](#2-daftar-endpoint)
- [3. Mode A: software berbayar](#3-mode-a-software-berbayar)
- [4. Mode B: software gratis](#4-mode-b-software-gratis)
- [5. Tombol Hubungi Admin](#5-tombol-hubungi-admin)
- [6. Contoh kode](#6-contoh-kode)
- [7. Daftar periksa](#7-daftar-periksa)
- [8. Tanya jawab](#8-tanya-jawab)
- [9. Untuk AI yang memasang lisensi](#9-untuk-ai-yang-memasang-lisensi)

---

## 1. Konsep singkat

| Tipe produk | Cara pembeli mendapat akses | Cara software memeriksa |
|---|---|---|
| Software berbayar (`software`) | Setelah pesanannya lunas, kunci lisensi muncul di menu [Lisensi Saya](https://vibetool.id/dashboard/licenses). Kunci tidak dikirim lewat email. Admin juga bisa membuat kunci tanpa pesanan (lihat 3.8). | Meminta kunci lisensi, lalu memeriksanya ke `/api/license/validate`. Ini Mode A. |
| Software gratis (`free`) | Klaim produknya dengan akun VibeTool yang sudah aktif. | Meminta email dan password akun VibeTool, lalu memeriksanya ke `/api/auth/validate-member`. Ini Mode B. |

---

## 2. Daftar endpoint

Base URL: `https://vibetool.id/api`

| Endpoint | Method | Kegunaan | Mode | Batas per IP |
|---|---|---|---|---|
| `/license/validate` | `POST` | Memeriksa kunci lisensi | A | Lihat 3.5 |
| `/auth/validate-member` | `POST` | Memeriksa email dan password member | B | 30 per menit |
| `/auth/register` | `POST` | Mendaftarkan member baru dari dalam software (opsional) | B | 10 per menit |
| `/setting/whatsapp-admin` | `GET` | Mengambil nomor WhatsApp admin | A dan B | 60 per menit |

Permintaan yang melewati batas dijawab HTTP 429. Anggap itu gangguan sementara, bukan penolakan lisensi.

VibeTool juga bisa mengirim webhook ke server Anda saat lisensi terbit, dicabut, atau diperpanjang. Lihat [bagian 3.7](#37-webhook).

---

## 3. Mode A: software berbayar

### 3.1 Alur

1. Saat software dibuka pertama kali, tampilkan isian kunci lisensi.
2. Pembeli menempel kunci dari menu Lisensi Saya.
3. Software mengirim kunci itu ke `/api/license/validate`.
4. Kalau `valid` bernilai `true`, simpan kunci dan waktu pemeriksaannya di folder data pengguna, lalu buka software.
5. Kalau `valid` bernilai `false`, tampilkan `message` dari jawaban API apa adanya. Isinya sudah berbahasa Indonesia.

Setelah aktif:

- Periksa ulang satu kali setiap software dibuka, tidak lebih sering.
- Kalau pemeriksaan ulang ditolak, tutup software dan tampilkan isian kunci lagi. Kuncinya tetap disimpan dan diperiksa lagi saat software dibuka berikutnya, karena bisa berlaku lagi setelah perangkat direset atau lisensinya diperpanjang. Hapus waktu pemeriksaan terakhirnya supaya software tidak bisa dibuka tanpa internet.
- Kalau internet mati, server tidak menjawab dalam 10 detik, atau jawabannya bukan salah satu di 3.3 dan 3.4, biarkan software terbuka selama pemeriksaan terakhir yang berhasil belum lewat 7 hari dan `expires_at` belum lewat.

### 3.2 Permintaan

`POST https://vibetool.id/api/license/validate`

Header wajib:

```
Content-Type: application/json
Accept: application/json
```

Tanpa header `Accept`, isian yang salah dijawab dengan pengalihan halaman (HTTP 302), bukan JSON.

Body:

```json
{
  "key": "ABCD-1234-EFGH-5678",
  "product_slug": "telegram-blaster-pro",
  "device_fingerprint": "9f86d081884c7d65...",
  "device_label": "Laptop Budi"
}
```

| Isian | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `key` | ya | string | Kunci lisensi yang diketik pembeli. |
| `product_slug` | disarankan | string atau array | Slug produk Anda. Tanpa isian ini, kunci produk VibeTool lain ikut membuka software Anda. |
| `device_fingerprint` | disarankan | string, paling banyak 128 karakter | ID perangkat, lihat 3.6. Tanpa isian ini, batas perangkat tidak berlaku. |
| `device_label` | tidak | string, paling banyak 64 karakter | Nama perangkat yang tampil ke pembeli dan admin. |

Slug bisa disalin dari halaman edit produk, isian **Slug Produk**, atau dari Panduan Lisensi. Slug juga menjadi bagian terakhir alamat halaman produk: slug dari `https://vibetool.id/p/telegram-blaster-pro` adalah `telegram-blaster-pro`. Tulis slug ini langsung di kode software.

Slug bisa diganti di isian yang sama. Slug lama tetap diterima, jadi software yang sudah beredar tidak perlu diubah. Mengganti judul produk tidak mengubah slug-nya.

#### 3.2.1 Satu software untuk beberapa produk (opsional)

Kalau satu software bisa dibuka oleh beberapa produk, misalnya paket Basic dan Pro, kirim `product_slug` sebagai array:

```json
{
  "key": "ABCD-1234-EFGH-5678",
  "product_slug": ["tools-basic", "tools-pro"]
}
```

Kunci diterima kalau cocok dengan salah satu slug. Isian `license.matched_slug` di jawabannya memberi tahu produk mana yang dibeli, jadi software bisa membuka fitur sesuai paketnya.

Untuk permintaan `form-urlencoded` yang sulit mengirim array, kirim array JSON sebagai teks: `product_slug=["tools-basic","tools-pro"]`.

### 3.3 Jawaban berhasil (HTTP 200)

```json
{
  "valid": true,
  "message": "Lisensi valid.",
  "license": {
    "key": "ABCD-1234-EFGH-5678",
    "product": {
      "id": 7,
      "title": "Telegram Blaster Pro",
      "slug": "telegram-blaster-pro",
      "max_devices": 2
    },
    "matched_slug": "telegram-blaster-pro",
    "user": {
      "id": 42,
      "name": "Budi",
      "email": "budi@example.com"
    },
    "assigned_at": "2026-05-20T10:23:00+00:00",
    "expires_at": "2027-05-20T10:23:00+00:00",
    "is_lifetime": false
  },
  "device": {
    "fingerprint": "9f86d081884c7d65...",
    "label": "Laptop Budi",
    "first_seen_at": "2026-05-30T07:34:00+00:00",
    "last_seen_at": "2026-05-31T08:12:00+00:00"
  },
  "max_devices": 2
}
```

| Isian | Kegunaan |
|---|---|
| `license.user.name` | Nama pemilik. Tampilkan di halaman Tentang atau Pengaturan. |
| `license.user.id` | ID akun pemilik di VibeTool. `null` kalau kuncinya dibuat admin (lihat 3.8). |
| `license.expires_at` | Tanggal berakhir. `null` berarti selamanya. |
| `license.is_lifetime` | `true` kalau lisensinya berlaku selamanya. |
| `license.matched_slug` | Slug produk milik kunci ini. Kalau software masih mengirim slug lama, isinya slug lama itu. |
| `device` | Perangkat yang baru dicatat atau dikenali. |
| `max_devices` | Jumlah perangkat yang boleh memakai satu kunci. |

`device` dan `max_devices` di tingkat teratas hanya ada kalau `device_fingerprint` dikirim.

### 3.4 Jawaban ditolak

| HTTP | `error` | Artinya | Yang dilakukan software |
|---|---|---|---|
| 422 | tidak ada | Isian kosong atau terlalu panjang. Rinciannya ada di `errors`. | Minta pembeli mengisi kuncinya. |
| 404 | `license_not_found` | Kunci salah, sudah dicabut, atau milik produk lain. | Minta pembeli menyalin ulang kunci dari Lisensi Saya. |
| 403 | `license_expired` | Masa berlakunya habis. | Beri tautan ke halaman produk untuk membeli lagi. |
| 403 | `device_limit_exceeded` | Jumlah perangkatnya sudah penuh. | Beri tautan ke Lisensi Saya. Pembeli klik Reset Perangkat, lalu mengaktifkan lagi. Kalau `license.user.id` bernilai `null`, cukup tampilkan `message`. |

Contoh `license_not_found`:

```json
{
  "valid": false,
  "error": "license_not_found",
  "message": "Kunci lisensi tidak ditemukan atau belum dialokasikan."
}
```

Contoh `device_limit_exceeded`, lengkap dengan perangkat yang sudah terdaftar. Isian `license` sama bentuknya dengan di 3.3 dan dipersingkat di sini:

```json
{
  "valid": false,
  "error": "device_limit_exceeded",
  "message": "Lisensi ini sudah dipakai di 1 device (batas maksimum). Hubungi admin untuk reset device kalau ganti perangkat.",
  "license": { "key": "ABCD-1234-EFGH-5678" },
  "devices": [
    {
      "fingerprint": "2c26b46b68ffc68f...",
      "label": "PC Kantor",
      "first_seen_at": "2026-05-30T07:34:00+00:00",
      "last_seen_at": "2026-05-31T08:12:00+00:00"
    }
  ],
  "max_devices": 1
}
```

### 3.5 Batas permintaan

Endpoint ini tidak punya batas khusus, tetapi server hosting bisa menahan permintaan yang terlalu sering. Satu kali setiap software dibuka sudah cukup.

### 3.6 Batas perangkat

1. Jumlahnya diatur di halaman edit produk, isian **Jumlah PC per Lisensi**. Admin juga bisa mengubahnya di menu Lisensi, tombol **Kelola**. Bawaannya 1. Perubahannya langsung berlaku untuk semua kunci pembeli produk itu, termasuk yang sudah terjual. Satu kunci bisa diberi angka sendiri lewat tombol **Ubah** di halaman yang sama. Menurunkan angkanya tidak melepas perangkat yang sudah tercatat.
2. Software membuat ID perangkat, lalu mengirimnya sebagai `device_fingerprint` di setiap pemeriksaan.
3. Perangkat baru dicatat selama jumlahnya belum penuh. Perangkat yang sudah tercatat selalu diterima.
4. Kalau sudah penuh, perangkat baru ditolak dengan `device_limit_exceeded`.
5. Pembeli yang ganti perangkat membuka Lisensi Saya, lalu klik **Reset Perangkat**. Admin juga bisa menghapus perangkat di menu Lisensi: klik **Kelola**, lalu angka di kolom Perangkat.

#### 3.6.1 Membuat ID perangkat

ID harus selalu sama di satu perangkat dan berbeda di perangkat lain. Kirim hash SHA-256 dari sumber berikut, bukan nilai aslinya. Contoh kodenya ada di [bagian 6](#6-contoh-kode).

| Jenis software | Sumber ID |
|---|---|
| Aplikasi Windows | `MachineGuid` di registry `HKLM\SOFTWARE\Microsoft\Cryptography` |
| Aplikasi macOS | `IOPlatformUUID` dari perintah `ioreg` |
| Aplikasi Linux | Isi file `/etc/machine-id` |
| Aplikasi Android | `ANDROID_ID` |
| Ekstensi browser | ID acak yang dibuat sekali, lalu disimpan |
| Aplikasi web | ID akun pengguna di aplikasi itu, dikirim dari server |
| Skrip web yang dipasang pembeli di hosting | Nama domain tempat skripnya dipasang |

Yang perlu dihindari:

- **Alamat MAC.** Nilainya bisa berubah saat pembeli pindah dari Wi-Fi ke kabel, memakai VPN, atau menyalakan mesin virtual. Perangkat yang sama lalu dihitung sebagai perangkat baru dan ditolak.
- **ID acak di aplikasi desktop.** ID-nya hilang saat software dipasang ulang.
- **Mengganti cara membuat ID setelah software beredar.** Perangkat semua pembeli lama akan dihitung sebagai perangkat baru.

### 3.7 Webhook

Bagian ini opsional, untuk software yang punya server sendiri. VibeTool bisa memberi tahu server Anda setiap kali status lisensi berubah, misalnya supaya akun pembeli di sana ikut dinonaktifkan.

| Kejadian | Kapan dikirim |
|---|---|
| `license.issued` | Pesanan lunas dan kuncinya dibuat, atau admin klik **Generate Lisensi** |
| `license.revoked` | Admin menghapus kunci atau klik **Batalkan Lunas** |
| `license.renewed` | Admin memperpanjang masa berlaku |

Kunci uji milik pembuat produk dan kunci yang dibuat admin (lihat 3.8) tidak memicu webhook.

#### 3.7.1 Menyalakan webhook

Hanya admin yang bisa mengaturnya:

1. Login di [vibetool.id/login](https://vibetool.id/login), buka **Produk**, lalu klik **Edit** pada software-nya.
2. Di bagian **Webhook (opsional)**, isi **Webhook URL**, misalnya `https://software-anda.com/api/vibetool-webhook`. Pakai HTTPS.
3. Isi **Webhook Secret** dengan teks acak, 32 sampai 128 karakter. Simpan teks yang sama di server Anda.
4. Klik **Update Produk**.

#### 3.7.2 Isi kiriman

VibeTool mengirim `POST` berisi JSON dan menunggu jawaban paling lama 10 detik. Header-nya:

```
Content-Type: application/json
User-Agent: Vibetool-Webhook/1.0
X-Vibetool-Event: license.issued
X-Vibetool-Delivery: 5f0c2a4e-8a1d-4b7e-9c55-0d7f6f1f2b3a
X-Vibetool-Signature: sha256=<HMAC-SHA256 dari body mentah dengan Webhook Secret>
```

`X-Vibetool-Signature` hanya ada kalau Webhook Secret diisi.

Body, sama untuk ketiga kejadian:

```json
{
  "event": "license.issued",
  "occurred_at": "2026-12-25T10:30:00+00:00",
  "license": {
    "key": "ABCD-1234-EFGH-5678",
    "assigned_at": "2026-12-25T10:30:00+00:00",
    "expires_at": "2027-12-25T10:30:00+00:00",
    "is_lifetime": false
  },
  "product": {
    "id": 12,
    "title": "Telegram Blaster Pro",
    "slug": "telegram-blaster-pro"
  },
  "user": {
    "id": 345,
    "name": "Budi Hartono",
    "email": "budi@example.com"
  }
}
```

#### 3.7.3 Memeriksa tanda tangan (wajib)

Tanpa pemeriksaan ini, siapa pun bisa mengirim data palsu ke URL webhook Anda. Hitung tanda tangan dari body mentah, bukan dari JSON yang sudah diurai, lalu bandingkan dengan header-nya.

**Node.js (Express)**

```javascript
const crypto = require('node:crypto');
const express = require('express');

const app = express();
const SECRET = process.env.VIBETOOL_WEBHOOK_SECRET;

app.post('/api/vibetool-webhook', express.raw({ type: 'application/json' }), (req, res) => {
  const expected = Buffer.from('sha256=' + crypto.createHmac('sha256', SECRET).update(req.body).digest('hex'));
  const received = Buffer.from(req.header('X-Vibetool-Signature') || '');
  if (received.length !== expected.length || !crypto.timingSafeEqual(received, expected)) {
    return res.status(401).json({ error: 'invalid signature' });
  }

  const payload = JSON.parse(req.body.toString());
  // proses payload.event di sini

  res.json({ ok: true });
});
```

**Python (Flask)**

```python
import hashlib
import hmac
import os

from flask import Flask, abort, request

app = Flask(__name__)
SECRET = os.environ['VIBETOOL_WEBHOOK_SECRET']


@app.post('/api/vibetool-webhook')
def webhook():
    expected = 'sha256=' + hmac.new(SECRET.encode(), request.get_data(), hashlib.sha256).hexdigest()
    received = request.headers.get('X-Vibetool-Signature', '')
    if not hmac.compare_digest(received.encode(), expected.encode()):
        abort(401)

    payload = request.get_json()
    # proses payload['event'] di sini

    return {'ok': True}
```

**PHP**

```php
<?php

$secret = getenv('VIBETOOL_WEBHOOK_SECRET');
if (! $secret) {
    http_response_code(500);
    exit('Webhook Secret belum diatur.');
}

$raw = file_get_contents('php://input');
$expected = 'sha256='.hash_hmac('sha256', $raw, $secret);
if (! hash_equals($expected, $_SERVER['HTTP_X_VIBETOOL_SIGNATURE'] ?? '')) {
    http_response_code(401);
    exit('invalid signature');
}

$payload = json_decode($raw, true);
// proses $payload['event'] di sini

echo json_encode(['ok' => true]);
```

#### 3.7.4 Kiriman gagal dan kiriman ganda

- Jawab `200` segera setelah tanda tangannya cocok, lalu kerjakan hal berat di latar belakang. Jawaban selain `2xx`, atau yang lebih lama dari 10 detik, dicatat gagal.
- VibeTool tidak mengirim ulang sendiri. Admin melihat setiap kiriman lewat tautan **Riwayat pengiriman** di halaman edit produk, dan bisa klik **Kirim ulang** pada yang gagal.
- Kiriman ulang memakai `X-Vibetool-Delivery` baru dengan isi yang sama. Kenali kiriman ganda dari gabungan `event`, `license.key`, dan `occurred_at`.

### 3.8 Kunci yang dibuat admin

Admin bisa membuat kunci tanpa pesanan, misalnya untuk pembeli di luar website: buka menu Lisensi, klik **Kelola**, lalu **Buat Lisensi**. API memeriksanya dengan cara yang sama, dengan tiga perbedaan:

- Jumlah perangkat dan masa berlakunya diatur per kunci, tidak mengikuti pengaturan produk.
- Masa berlakunya dihitung sejak API pertama kali menjawab `"valid": true` untuk kunci itu, bukan sejak kuncinya dibuat.
- Kuncinya tidak terhubung ke akun member. `license.user.name` berisi nama yang ditulis admin atau "Pemilik lisensi", sedangkan `license.user.id` dan `license.user.email` bernilai `null`. Pemegang kunci tidak punya halaman Lisensi Saya, jadi hanya admin yang bisa melepas perangkatnya.

---

## 4. Mode B: software gratis

### 4.1 Alur

1. Software menampilkan isian email dan password akun VibeTool.
2. Software mengirimnya ke `/api/auth/validate-member`.
3. Kalau `valid` bernilai `true`, simpan tanda sudah masuk beserta `user.id` dan `user.email`, lalu buka software.
4. Kalau ditolak, tampilkan `message` dan tombol yang sesuai dari tabel 4.4.

Jangan menyimpan password di perangkat.

### 4.2 Permintaan

`POST https://vibetool.id/api/auth/validate-member`, dengan header yang sama seperti di 3.2.

```json
{
  "email": "budi@example.com",
  "password": "RahasiaUser123",
  "product_slug": "wa-multi-device-free"
}
```

| Isian | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `email` | ya | string | Email akun VibeTool. |
| `password` | ya | string | Password akun VibeTool. |
| `product_slug` | ya | string atau array | Slug produk gratis Anda. Array berlaku seperti di 3.2.1. |

### 4.3 Jawaban berhasil (HTTP 200)

```json
{
  "valid": true,
  "message": "Akses valid.",
  "user": {
    "id": 42,
    "name": "Budi",
    "email": "budi@example.com"
  },
  "product": {
    "id": 7,
    "title": "WA Multi Device Free",
    "slug": "wa-multi-device-free",
    "type": "free"
  },
  "matched_slug": "wa-multi-device-free"
}
```

Kalau `product_slug` dikirim sebagai array, `matched_slug` berisi slug pertama di daftar Anda yang sudah diklaim atau dibeli akun itu.

### 4.4 Jawaban ditolak

| HTTP | `error` | Artinya | Yang dilakukan software |
|---|---|---|---|
| 422 | tidak ada | Isian kosong atau formatnya salah. Rinciannya ada di `errors`. | Tampilkan isiannya lagi. |
| 404 | `product_not_found` | Slug salah, atau produknya dinonaktifkan admin. | Periksa slug di kode software. |
| 401 | `invalid_credentials` | Email atau password salah. | Tampilkan isiannya lagi. |
| 403 | `account_inactive` | Akun belum diaktifkan admin. | Tampilkan tombol Hubungi Admin. |
| 403 | `no_access` | Akun belum klaim produk ini. | Beri tautan ke `https://vibetool.id/p/{slug}` untuk klaim. |

Pembuat produk tidak bisa klaim produknya sendiri, jadi ujilah dengan akun lain.

### 4.5 Mendaftarkan member baru dari software (opsional)

`POST https://vibetool.id/api/auth/register`, dengan header yang sama seperti di 3.2.

```json
{
  "name": "Budi Tester",
  "email": "budi@example.com",
  "whatsapp_number": "081234567890",
  "password": "Rahasia123!",
  "password_confirmation": "Rahasia123!"
}
```

| Isian | Wajib | Keterangan |
|---|---|---|
| `name` | ya | Nama lengkap. |
| `email` | ya | Email yang benar-benar ada dan belum terdaftar. |
| `whatsapp_number` | disarankan | Dipakai admin untuk mengaktifkan akun. Format `08...`, `8...`, dan `+62...` diubah menjadi `62...`. |
| `password` | ya | Paling sedikit 8 karakter. |
| `password_confirmation` | ya | Sama dengan `password`. |

Jawaban berhasil (HTTP 201):

```json
{
  "ok": true,
  "status": "pending",
  "message": "Registrasi berhasil. Akun menunggu aktivasi admin via WhatsApp.",
  "user": {
    "id": 99,
    "name": "Budi Tester",
    "email": "budi@example.com",
    "whatsapp_number": "6281234567890"
  }
}
```

Akun baru harus diaktifkan admin sebelum bisa dipakai. Beri tahu pengguna, misalnya: "Akun berhasil dibuat. Admin akan menghubungi Anda lewat WhatsApp untuk aktivasi."

Jawaban ditolak (HTTP 422), dengan pesan per isian di `errors`:

```json
{
  "ok": false,
  "error": "validation_error",
  "message": "Data tidak valid. Periksa kembali isian.",
  "errors": {
    "email": ["Email ini sudah dipakai."],
    "password": ["Ulangan password tidak sama."]
  }
}
```

---

## 5. Tombol Hubungi Admin

Ambil nomornya dari API supaya tetap benar kalau admin mengganti nomor:

`GET https://vibetool.id/api/setting/whatsapp-admin`

```json
{ "number": "6281234567890" }
```

Kalau admin belum mengisinya, API menjawab HTTP 404 dengan `"number": null`.

Buka tautan ini di browser pengguna:

```
https://wa.me/6281234567890?text=Halo%20admin%2C%20saya%20butuh%20bantuan%20software%20Telegram%20Blaster%20Pro
```

---

## 6. Contoh kode

Fungsi di bawah melempar error kalau lisensinya belum bisa diperiksa: internet mati, lewat 10 detik, atau server sedang bermasalah. Perlakukan error itu dengan aturan 7 hari di [3.1](#31-alur), bukan sebagai penolakan.

### 6.1 Node.js

Node.js 18 ke atas, tanpa paket tambahan.

```javascript
const { execFileSync } = require('node:child_process');
const crypto = require('node:crypto');
const fs = require('node:fs');
const os = require('node:os');

const BASE_URL = 'https://vibetool.id/api';
const PRODUCT_SLUG = 'telegram-blaster-pro'; // ganti dengan slug produk Anda

function machineId() {
  try {
    if (process.platform === 'win32') {
      const args = ['query', 'HKLM\\SOFTWARE\\Microsoft\\Cryptography', '/v', 'MachineGuid', '/reg:64'];
      return execFileSync('reg', args, { encoding: 'utf8', windowsHide: true }).match(/REG_SZ\s+(\S+)/)[1];
    }
    if (process.platform === 'darwin') {
      const args = ['-rd1', '-c', 'IOPlatformExpertDevice'];
      return execFileSync('ioreg', args, { encoding: 'utf8' }).match(/"IOPlatformUUID" = "([^"]+)"/)[1];
    }
    return fs.readFileSync('/etc/machine-id', 'utf8').trim();
  } catch {
    return os.hostname();
  }
}

async function request(path, body) {
  const res = await fetch(BASE_URL + path, {
    method: body ? 'POST' : 'GET',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: body && JSON.stringify(body),
    signal: AbortSignal.timeout(10_000),
  });
  if (res.status === 429 || res.status >= 500) throw new Error(`Server menjawab HTTP ${res.status}`);
  return res.json();
}

function validateLicense(key) {
  return request('/license/validate', {
    key,
    product_slug: PRODUCT_SLUG,
    device_fingerprint: crypto.createHash('sha256').update(machineId()).digest('hex'),
    device_label: os.hostname().slice(0, 64),
  });
}

function validateMember(email, password) {
  return request('/auth/validate-member', { email, password, product_slug: PRODUCT_SLUG });
}

async function adminWhatsapp() {
  return (await request('/setting/whatsapp-admin')).number; // null kalau belum diatur
}

// Contoh pemakaian
validateLicense('ABCD-1234-EFGH-5678')
  .then((r) => console.log(r.valid ? `Aktif atas nama ${r.license.user.name}` : r.message))
  .catch((e) => console.log(`Belum bisa diperiksa: ${e.message}`));
```

### 6.2 Python

Butuh paket `requests` (`pip install requests`).

```python
import hashlib
import platform
import re
import subprocess

import requests

BASE_URL = 'https://vibetool.id/api'
PRODUCT_SLUG = 'telegram-blaster-pro'  # ganti dengan slug produk Anda


def machine_id() -> str:
    try:
        if platform.system() == 'Windows':
            import winreg
            access = winreg.KEY_READ | winreg.KEY_WOW64_64KEY
            with winreg.OpenKey(winreg.HKEY_LOCAL_MACHINE, r'SOFTWARE\Microsoft\Cryptography', 0, access) as key:
                return winreg.QueryValueEx(key, 'MachineGuid')[0]
        if platform.system() == 'Darwin':
            out = subprocess.check_output(['ioreg', '-rd1', '-c', 'IOPlatformExpertDevice'], text=True)
            return re.search(r'"IOPlatformUUID" = "([^"]+)"', out).group(1)
        with open('/etc/machine-id') as file:
            return file.read().strip()
    except Exception:
        return platform.node()


def request(path: str, body: dict | None = None) -> dict:
    method = 'POST' if body else 'GET'
    r = requests.request(method, BASE_URL + path, json=body, headers={'Accept': 'application/json'}, timeout=10)
    if r.status_code == 429 or r.status_code >= 500:
        r.raise_for_status()
    return r.json()


def validate_license(key: str) -> dict:
    return request('/license/validate', {
        'key': key,
        'product_slug': PRODUCT_SLUG,
        'device_fingerprint': hashlib.sha256(machine_id().encode()).hexdigest(),
        'device_label': platform.node()[:64],
    })


def validate_member(email: str, password: str) -> dict:
    return request('/auth/validate-member', {'email': email, 'password': password, 'product_slug': PRODUCT_SLUG})


def admin_whatsapp() -> str | None:
    return request('/setting/whatsapp-admin').get('number')


# Contoh pemakaian
if __name__ == '__main__':
    try:
        result = validate_license('ABCD-1234-EFGH-5678')
        print(f"Aktif atas nama {result['license']['user']['name']}" if result.get('valid') else result['message'])
    except requests.RequestException as error:
        print(f'Belum bisa diperiksa: {error}')
```

### 6.3 PHP

PHP 8 ke atas dengan ekstensi cURL. Contoh ini untuk skrip web yang dipasang pembeli di hosting, jadi satu domain dihitung satu perangkat. Periksa sekali sehari, bukan di setiap halaman.

```php
<?php

const VIBETOOL_URL = 'https://vibetool.id/api';
const VIBETOOL_SLUG = 'telegram-blaster-pro'; // ganti dengan slug produk Anda

function vibetoolRequest(string $path, ?array $body = null): array
{
    $ch = curl_init(VIBETOOL_URL.$path);
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    if ($body) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $data = json_decode((string) curl_exec($ch), true);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    if (! is_array($data) || $status === 429 || $status >= 500) {
        throw new RuntimeException(curl_error($ch) ?: "Server menjawab HTTP $status");
    }

    return $data;
}

function validateLicense(string $key, string $domain): array
{
    $domain = preg_replace('/^www\./', '', strtolower($domain));

    return vibetoolRequest('/license/validate', [
        'key' => $key,
        'product_slug' => VIBETOOL_SLUG,
        'device_fingerprint' => hash('sha256', $domain),
        'device_label' => substr($domain, 0, 64),
    ]);
}

function validateMember(string $email, string $password): array
{
    return vibetoolRequest('/auth/validate-member', [
        'email' => $email,
        'password' => $password,
        'product_slug' => VIBETOOL_SLUG,
    ]);
}

function adminWhatsapp(): ?string
{
    return vibetoolRequest('/setting/whatsapp-admin')['number'] ?? null;
}

// Contoh pemakaian
try {
    $result = validateLicense('ABCD-1234-EFGH-5678', $_SERVER['HTTP_HOST'] ?? 'toko-budi.com');
    echo ($result['valid'] ?? false) ? "Aktif atas nama {$result['license']['user']['name']}" : $result['message'];
} catch (RuntimeException $e) {
    echo "Belum bisa diperiksa: {$e->getMessage()}";
}
```

---

## 7. Daftar periksa

Semua software:

- Slug di kode sama dengan **Slug Produk** di halaman edit produknya.
- Semua permintaan memakai `https://` dan batas waktu 10 detik.
- Pesan penolakan diambil dari `message`, bukan ditulis sendiri.
- Software tidak macet dan tidak terkunci saat internet mati (aturan 7 hari di 3.1).

Software berbayar (Mode A):

- Isian kunci muncul saat software dibuka pertama kali.
- Kunci asal, misalnya `COBA-0000-0000-0000`, ditolak.
- Kunci yang benar membuka software, dan tidak ditanyakan lagi saat software dibuka ulang.
- ID perangkatnya sama setelah komputer dinyalakan ulang dan setelah ganti jaringan.
- `license_expired` dan `device_limit_exceeded` menampilkan tautan yang sesuai (lihat 3.4).

Software gratis (Mode B):

- Password tidak disimpan di perangkat.
- `account_inactive` dan `no_access` menampilkan tombol yang sesuai (lihat 4.4).

---

## 8. Tanya jawab

**Bagaimana mendapat kunci asli untuk menguji?**\
Admin membuatnya di menu Lisensi: klik **Kelola**, lalu **Buat Lisensi**. Member penjual otomatis mendapat satu kunci untuk produknya sendiri begitu produknya disetujui. Kuncinya ada di Lisensi Saya.

**Bagaimana mencabut lisensi pembeli yang uangnya dikembalikan?**\
Admin klik **Batalkan Lunas** di detail member, atau menghapus kuncinya di menu Lisensi. Sejak itu API menjawab `license_not_found`, dan software terkunci pada pemeriksaan berikutnya.

**Kunci yang benar ditolak dengan `license_not_found`. Kenapa?**\
Biasanya slug di software tidak sama dengan slug produknya. Cocokkan dengan **Slug Produk** di halaman edit produknya.

**Apakah API butuh API key?**\
Tidak. Kunci lisensi, atau email dan password member, sudah menjadi buktinya.

**Bolehkah memakai nomor WhatsApp luar negeri saat mendaftar?**\
Boleh. Nomornya disimpan sebagai angka saja, tanpa tanda `+`.

---

## 9. Untuk AI yang memasang lisensi

1. Tanyakan ke pemilik software: produknya berbayar atau gratis, dan apa slug-nya? Slug ada di halaman edit produk, isian **Slug Produk**, atau di alamat halaman produk, `https://vibetool.id/p/{slug}`.
2. Untuk software berbayar ikuti bagian 3, untuk software gratis ikuti bagian 4.
3. Pakai contoh kode di bagian 6 sesuai bahasa software-nya, lalu ganti slug-nya.
4. Kerjakan semua butir di bagian 7.
5. Kalau software-nya sudah mengirim `device_fingerprint`, pertahankan cara membuatnya.
6. Jangan menambah lapisan lain seperti JWT atau OAuth. API ini tidak membutuhkannya.
7. Kalau butuh endpoint yang belum ada, sampaikan ke pemilik software supaya diminta ke admin VibeTool. Jangan membuat jalan pintas.

---

Versi 1.4, 1 Januari 2027.
