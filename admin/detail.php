<?php
require_once __DIR__ . '/functions.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    exit('ID pendaftar tidak valid.');
}

try {
    $rows = admin_api('GET', '?id=eq.' . $id . '&select=*');
    $row = $rows[0] ?? null;
} catch (Throwable $ex) {
    exit('Gagal mengambil data: ' . e($ex->getMessage()));
}

if (!$row) {
    exit('Data pendaftar tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar | Supporter Repreneur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="admin-brand">
            <img src="../assets/logo-supporter.jpeg" alt="Logo Supporter Repreneur">
            <div><strong>SUPPORTER</strong><span>REPRENEUR</span></div>
        </div>
        <a href="index.php">Dashboard</a>
        <a class="active" href="data.php">Data Pendaftar</a>
        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="nav-logout" type="submit">Logout</button>
        </form>
    </aside>

    <main class="main-content">
        <h1>Detail Pendaftar</h1>

        <section class="panel detail-list">
            <div><strong>ID Pendaftar</strong><span><?= (int)$row['id'] ?></span></div>
            <div><strong>Nama Pemilik</strong><span><?= e($row['nama_pemilik']) ?></span></div>
            <div><strong>Nama Usaha</strong><span><?= e($row['nama_usaha']) ?></span></div>
            <div><strong>WhatsApp</strong><span><?= e($row['whatsapp']) ?></span></div>
            <div><strong>Alamat</strong><span><?= nl2br(e($row['alamat'])) ?></span></div>
            <div><strong>Jenis Usaha</strong><span><?= e($row['jenis_usaha']) ?></span></div>
            <div><strong>Memiliki Domain</strong><span><?= e($row['memiliki_domain']) ?></span></div>
            <div><strong>Domain</strong><span><?= e($row['domain'] ?: '-') ?></span></div>
            <div><strong>Tanggal Pendaftaran</strong><span><?= e($row['created_at']) ?></span></div>
        </section>

        <a class="btn-primary" href="edit.php?id=<?= (int)$row['id'] ?>">Edit Data</a>
        <a class="btn-secondary" href="data.php">Kembali</a>
    </main>
</div>
</body>
</html>
