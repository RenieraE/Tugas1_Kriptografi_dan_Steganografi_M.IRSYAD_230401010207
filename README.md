# Tugas1 Kriptografi dan Steganografi — XOR Stream CRUD (PHP + MySQL)

Proyek demo CRUD (Create, Read, Update, Delete) menggunakan PHP dan MySQL yang menerapkan enkripsi simetris berbasis XOR stream. Program ini dibuat untuk memenuhi Tugas 1 dimatakuliah Kriptografi dan Steganografi dengan dosen pengampu Bapak Alun Sujjada, S.Kom., M.T.

## Isi Folder
- `index.php`, `create.php`, `edit.php`, `delete.php` — antarmuka CRUD
- `functions.php` — koneksi DB dan fungsi implementasi XOR stream (encrypt/decrypt)
- `config.php` — konfigurasi database dan `master_key`
- `dump-kriptodb1-202511270126-IRSYAD` — skrip pembuatan database dan tabel
- `header.php`, `footer.php` — layout Bootstrap dan bantuan (help modal)

## Mekanisme XOR Stream yang Dipakai

1) Komponen utama
- Master key: string di `config.php` dipakai untuk menurunkan keystream.
- Nonce: 16 byte acak yang dibuat tiap enkripsi, disimpan bersama ciphertext.
- Keystream: dihasilkan oleh fungsi `derive_keystream($key, $nonce, $length)` menggunakan SHA-256 berulang pada kombinasi `key || nonce || counter` hingga panjang yang diperlukan.

2) Alur enkripsi (saat Create / Edit)
- Buat `nonce = random_bytes(16)`.
- Bangun keystream sepanjang plaintext.
- Lakukan XOR: `cipher = plaintext ^ keystream`.
- Simpan `base64(nonce || cipher)` ke kolom database (`name`, `email`).

3) Alur dekripsi (saat Read / Edit tampil)
- Ambil nilai `stored = base64(...)` dari database.
- Pisahkan `nonce` dan `cipher`.
- Bangun kembali keystream dengan `derive_keystream(master_key, nonce, strlen(cipher))`.
- Dapatkan plaintext: `plaintext = cipher ^ keystream`.

4) Lokasi fungsi di kode
- `functions.php`: `derive_keystream()`, `stream_xor_encrypt()`, `stream_xor_decrypt()`.
- `create.php` / `edit.php`: panggil `stream_xor_encrypt()` sebelum menyimpan.
- `index.php` / `edit.php`: panggil `stream_xor_decrypt()` untuk menampilkan data.

5) Contoh pseudocode

```php
// encrypt
$nonce = random_bytes(16);
$keystream = derive_keystream($master_key, $nonce, strlen($msg));
$cipher = $msg ^ $keystream;
$stored = base64_encode($nonce . $cipher);

// decrypt
$decoded = base64_decode($stored);
$nonce = substr($decoded, 0, 16);
$cipher = substr($decoded, 16);
$keystream = derive_keystream($master_key, $nonce, strlen($cipher));
$msg = $cipher ^ $keystream;
```

## Struktur DB (import `dump-kriptodb1-202511270126-IRSYAD`)
File `dump-kriptodb1-202511270126-IRSYAD` membuat database `kriptodb1` dan tabel `users`:

```sql
CREATE DATABASE IF NOT EXISTS kriptodb1;
USE kriptodb1;

CREATE TABLE `users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `name` TEXT NOT NULL,
  `email` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
);

```

## Cara menjalankan (Laragon / XAMPP / PHP built-in)

1. Salin folder proyek ke `www`/`htdocs` (mis. `C:\laragon\www\Kriptografi_dan_Steganografi_Tugas1`).
2. Import database: menggunakan Dbeaver
3. setting pada `config.php` dan set `master_key` serta kredensial DB.
4. Jalankan server (Laragon: start Apache/MySQL), lalu buka `http://localhost/Kriptografi_dan_Steganografi_Tugas1/` atau `http://Kriptografi_dan_Steganografi_Tugas1.test/` menggunakan feature auto virtual host yang secara otomatis membuat virtual host untuk setiap proyek yang ditempatkan di folder www.
