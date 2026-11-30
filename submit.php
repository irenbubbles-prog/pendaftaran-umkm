<?php

require_once __DIR__ . '/config/supabase.php';

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Ambil data formulir
$nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
$nama_usaha = trim($_POST['nama_usaha'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenis_usaha = trim($_POST['jenis_usaha'] ?? '');
$memiliki_domain = trim($_POST['memiliki_domain'] ?? '');
$domain = trim($_POST['domain'] ?? '');

// Validasi data wajib
if (
    $nama_pemilik === '' ||
    $nama_usaha === '' ||
    $whatsapp === '' ||
    $alamat === '' ||
    $jenis_usaha === '' ||
    !in_array($memiliki_domain, ['Ya', 'Tidak'], true)
) {
    die('Mohon lengkapi semua data wajib.');
}

// Validasi nomor WhatsApp
if (!preg_match('/^[0-9]{10,15}$/', $whatsapp)) {
    die('Nomor WhatsApp harus terdiri dari 10-15 angka.');
}

// Validasi domain
if ($memiliki_domain === 'Ya' && $domain === '') {
    die('Nama domain wajib diisi.');
}

if ($memiliki_domain === 'Tidak') {
    $domain = null;
}

// Siapkan data untuk Supabase
$data = [
    'nama_pemilik' => $nama_pemilik,
    'nama_usaha' => $nama_usaha,
    'whatsapp' => $whatsapp,
    'alamat' => $alamat,
    'jenis_usaha' => $jenis_usaha,
    'memiliki_domain' => $memiliki_domain,
    'domain' => $domain
];

// Kirim data menggunakan cURL
$ch = curl_init(SUPABASE_TABLE);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json',
        'Prefer: return=minimal'
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 20
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

// Periksa hasil pengiriman
if ($response === false) {
    die('Koneksi gagal: ' . htmlspecialchars($error));
}

if ($httpCode >= 200 && $httpCode < 300) {
    header('Location: success.php');
    exit;
}

echo 'Gagal menyimpan data. Kode HTTP: ' . $httpCode;
echo '<br>';
echo htmlspecialchars($response);

?>
