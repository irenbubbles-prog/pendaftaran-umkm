
<?php
require_once __DIR__ . '/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

check_csrf();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID pendaftar tidak valid.');
}

try {
    admin_api('DELETE', '?id=eq.' . $id);
    header('Location: data.php?deleted=1');
    exit;
} catch (Throwable $ex) {
    http_response_code(500);
    exit('Gagal menghapus data: ' . e($ex->getMessage()));
}
