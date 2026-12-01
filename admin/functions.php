<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/../config/supabase.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function require_admin() {
    if (empty($_SESSION['admin_login'])) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }
}

function admin_api($method, $path = '', $body = null) {
    $localConfigFile = __DIR__ . '/../config/local.php';

$localConfig = file_exists($localConfigFile)
    ? require $localConfigFile
    : [];

$adminKey = getenv('SUPABASE_ADMIN_KEY')
    ?: ($localConfig['SUPABASE_ADMIN_KEY'] ?? '');

if ($adminKey === '') {
    throw new RuntimeException('SUPABASE_ADMIN_KEY belum diatur.');
}

    $url = rtrim(SUPABASE_URL, '/') .
        '/rest/v1/pendaftaran_umkm' . $path;

    $headers = [
        'apikey: ' . $adminKey,
        'Authorization: Bearer ' . $adminKey,
        'Content-Type: application/json',
        'Accept: application/json',
        'Prefer: return=representation'
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('Koneksi database gagal: ' . $error);
    }

    $result = json_decode($response, true);

    if ($status < 200 || $status >= 300) {
        $message = $result['message'] ?? 'Permintaan database gagal.';
        throw new RuntimeException($message);
    }

    return $result ?? [];
}
