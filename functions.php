<?php
$config = require __DIR__ . '/config.php';

// --- DB connection via PDO
function get_pdo() {
    global $config;
    static $pdo = null;
    if ($pdo === null) {
        $db = $config['db'];
        $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['dbname']};charset={$db['charset']}";
        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

// --- Stream XOR functions
function derive_keystream($key, $nonce, $length) {
    $keystream = '';
    $counter = 0;
    while (strlen($keystream) < $length) {
        $block = hash('sha256', $key . $nonce . pack('N', $counter), true);
        $keystream .= $block;
        $counter++;
    }
    return substr($keystream, 0, $length);
}

function stream_xor_encrypt($plaintext, $key) {
    $nonce = random_bytes(16);
    $keystream = derive_keystream($key, $nonce, strlen($plaintext));
    $cipher = $plaintext ^ $keystream;
    return base64_encode($nonce . $cipher);
}

function stream_xor_decrypt($ciphertext_b64, $key) {
    $decoded = base64_decode($ciphertext_b64);
    if (!$decoded || strlen($decoded) < 16) return '';
    $nonce = substr($decoded, 0, 16);
    $cipher = substr($decoded, 16);
    $keystream = derive_keystream($key, $nonce, strlen($cipher));
    return $cipher ^ $keystream;
}

// CRUD Functions
function fetch_all_users() {
    $pdo = get_pdo();
    return $pdo->query("SELECT * FROM users ORDER BY user_id DESC")->fetchAll();
}

function fetch_user($id) {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function insert_user($name_enc, $email_enc) {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO users (`name`, `email`) VALUES (?, ?)");
    return $stmt->execute([$name_enc, $email_enc]);
}

function update_user($id, $name_enc, $email_enc) {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("UPDATE users SET `name`=?, `email`=? WHERE user_id=?");
    return $stmt->execute([$name_enc, $email_enc, $id]);
}

function delete_user($id) {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id=?");
    return $stmt->execute([$id]);
}