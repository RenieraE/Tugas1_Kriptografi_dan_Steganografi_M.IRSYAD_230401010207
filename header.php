<?php
// common header with Bootstrap
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kriptografi dan Steganografi CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Tugas 1 Kriptografi dan Steganografi - Muhammad Irsyad Izzatulhaq 230401010207</a>
    <div class="ms-auto">
      <!-- Help icon-->
      <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#helpModal" aria-label="Help">
        ?
      </button>
    </div>
  </div>
</nav>
<div class="container my-4">

<!-- Help Modal Dialog -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="helpModalLabel">Cara Kerja & Penerapan XOR Stream di Aplikasi Ini</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h6>1. Konsep dasar</h6>
        <p>XOR stream adalah teknik enkripsi di mana plaintext dioperasikan dengan <em>keystream</em> menggunakan operasi XOR (exclusive-or) satu per satu. Keystream berfungsi seperti aliran byte acak yang digabungkan dengan pesan untuk menghasilkan ciphertext.</p>

        <h6>2. Komponen di program ini</h6>
        <ul>
          <li><strong>Master key</strong>: string tetap yang disimpan di `config.php` (dipakai sebagai bahan derivasi keystream).</li>
          <li><strong>Nonce</strong>: 16 byte acak yang dibuat untuk setiap enkripsi (agar keystream berbeda tiap pesan).</li>
          <li><strong>Keystream</strong>: dihasilkan oleh fungsi <code>derive_keystream($key, $nonce, $length)</code> yang memakai SHA-256 berulang (key || nonce || counter) sampai panjang yang dibutuhkan.</li>
          <li><strong>Ciphertext</strong>: hasil XOR antara plaintext dan keystream, disimpan bersama nonce sebagai <code>base64(nonce || ciphertext)</code> di kolom database.</li>
        </ul>

        <h6>3. Alur enkripsi (fungsi & kapan dijalankan)</h6>
        <ol>
          <li>Pengguna men-submit form Create atau Edit.</li>
          <li>Aplikasi memanggil <code>stream_xor_encrypt($plaintext, $key)</code> (lihat `functions.php`).
            <ul>
              <li>Fungsi membuat <code>$nonce = random_bytes(16)</code>.</li>
              <li>Membangun keystream sepanjang plaintext dengan <code>derive_keystream()</code>.</li>
              <li>Melakukan <code>$cipher = $plaintext ^ $keystream</code> dan menyimpan <code>base64_encode($nonce . $cipher)</code>.</li>
            </ul>
          </li>
          <li>Nilai terenkripsi disimpan di database (kolom `name` dan `email`).</li>
        </ol>

        <h6>4. Alur dekripsi</h6>
        <ol>
          <li>Aplikasi mengambil field terenkripsi dari database (mis. pada `index.php` atau `edit.php`).</li>
          <li>Memanggil <code>stream_xor_decrypt($stored_b64, $key)</code> yang:
            <ul>
              <li>Mendecode base64 untuk mendapatkan <code>nonce</code> dan <code>cipher</code>.</li>
              <li>Membangun kembali keystream dengan <code>derive_keystream($key, $nonce, strlen($cipher))</code>.</li>
              <li>Meng-XOR kembali: <code>$plaintext = $cipher ^ $keystream</code> untuk memperoleh teks asli.</li>
            </ul>
          </li>
        </ol>

        <h6>5. Contoh singkat (pseudocode)</h6>
        <pre><code>// encrypt
$nonce = random_bytes(16);
$keystream = derive_keystream(master_key, $nonce, strlen($msg));
$cipher = $msg ^ $keystream;
$stored = base64_encode($nonce . $cipher);

// decrypt
$decoded = base64_decode($stored);
$nonce = substr($decoded, 0, 16);
$cipher = substr($decoded, 16);
$keystream = derive_keystream(master_key, $nonce, strlen($cipher));
$msg = $cipher ^ $keystream;
        </code></pre>

        <h6>6. Lokasi kode</h6>
        <ul>
          <li><code>functions.php</code>: <code>derive_keystream()</code>, <code>stream_xor_encrypt()</code>, <code>stream_xor_decrypt()</code>.</li>
          <li><code>create.php</code>/<code>edit.php</code>: memanggil enkripsi sebelum menyimpan.</li>
          <li><code>index.php</code>/<code>edit.php</code>: memanggil dekripsi saat menampilkan nilai.</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
