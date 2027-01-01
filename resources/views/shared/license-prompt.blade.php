Tambahkan pemeriksaan lisensi VibeTool ke software ini. Kerjakan langsung di kodenya, lalu uji.

Produk: <span x-text="name">{{ $name }}</span>
Slug produk: <span x-text="slug">{{ $slug }}</span>

API
POST {{ url('/api/license/validate') }}
Header: Content-Type: application/json dan Accept: application/json
Body JSON:
{
  "key": "kunci lisensi yang diketik pengguna",
  "product_slug": "<span x-text="slug">{{ $slug }}</span>",
  "device_fingerprint": "ID perangkat, paling banyak 128 karakter",
  "device_label": "nama perangkat, paling banyak 64 karakter"
}

Jawaban API
- HTTP 200, "valid": true. Nama pemilik ada di license.user.name. Tanggal berakhir ada di license.expires_at (format ISO 8601), null berarti selamanya.
- HTTP 404, "error": "license_not_found". Kunci salah, sudah dicabut, atau milik produk lain.
- HTTP 403, "error": "license_expired". Masa berlakunya habis.
- HTTP 403, "error": "device_limit_exceeded". Kunci sudah dipakai di perangkat lain.
- HTTP 422. Isian kosong atau terlalu panjang.
Semua penolakan di atas punya "message" berbahasa Indonesia yang siap ditampilkan.

Aturan
1. Saat software dibuka pertama kali, tampilkan isian kunci lisensi dan tombol Aktifkan. Fitur lain baru terbuka setelah API menjawab "valid": true. Aktivasi pertama wajib online.
2. Setelah aktivasi berhasil, simpan kunci dan waktu pemeriksaannya di folder data pengguna. Saat software dibuka lagi, pakai kunci itu tanpa bertanya.
3. Periksa ulang kunci ke API satu kali setiap software dibuka, tidak lebih sering. Untuk aplikasi web, satu kali sehari.
4. Kalau API menolak, tampilkan "message" apa adanya, tutup akses ke fitur lain, dan tampilkan isian kunci lagi.
   - device_limit_exceeded: kalau license.user.id tidak null, tambahkan tautan {{ route('dashboard.licenses') }} dan petunjuk "klik Reset Perangkat, lalu aktifkan lagi di sini". Kalau null, kuncinya dibuat admin dan hanya admin yang bisa melepas perangkatnya, jadi "message" saja sudah cukup.
   - license_expired: tambahkan tautan {{ url('/p') }}/<span x-text="slug">{{ $slug }}</span> untuk membeli masa berlaku baru.
   - Kalau kunci yang tersimpan ditolak, jangan menghapusnya. Periksa lagi saat software dibuka berikutnya, karena kunci itu bisa berlaku lagi setelah perangkat direset atau lisensinya diperpanjang. Yang dihapus hanya waktu pemeriksaan terakhirnya, supaya software tidak bisa dibuka tanpa internet.
5. Kalau internet mati, server tidak menjawab dalam 10 detik, atau jawabannya tidak ada di daftar di atas, software tetap terbuka selama pemeriksaan terakhir yang berhasil belum lewat 7 hari dan tanggal berakhirnya belum lewat.
6. device_fingerprint harus selalu sama di satu perangkat dan berbeda di perangkat lain. Isinya hash SHA-256 dari:
   - Aplikasi desktop: ID mesin (Windows: MachineGuid di registry HKLM\SOFTWARE\Microsoft\Cryptography, macOS: IOPlatformUUID, Linux: /etc/machine-id). Kalau tidak terbaca, pakai nama komputer. Jangan memakai alamat MAC karena bisa berubah.
   - Aplikasi Android: ANDROID_ID.
   - Ekstensi browser: ID acak yang dibuat sekali lalu disimpan.
   - Aplikasi web: ID akun pengguna. Panggil API dari server, bukan dari browser.
   - Skrip web yang dipasang pembeli di hosting sendiri: nama domainnya.
   - Kalau software ini sudah mengirim device_fingerprint, pertahankan caranya supaya perangkat pembeli lama tetap dikenali.
7. Tampilkan nama pemilik dan tanggal berakhir lisensi di halaman Tentang atau Pengaturan.
8. Jangan menulis kunci lisensi di kode atau log, dan jangan membuat jalan pintas yang melewati pemeriksaan ini.

Setelah selesai
- Coba kunci COBA-0000-0000-0000. Hasil yang benar: ditolak dengan pesan "Kunci lisensi tidak ditemukan atau belum dialokasikan."
- Beri tahu saya cara menguji dengan kunci asli, dan di mana kunci disimpan supaya bisa saya hapus saat menguji ulang.
