<?php
require_once __DIR__ . '/functions.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    exit('ID pendaftar tidak valid.');
}

$error = '';

try {
    $rows = admin_api('GET', '?id=eq.' . $id . '&select=*');
    $row = $rows[0] ?? null;
} catch (Throwable $ex) {
    exit('Gagal mengambil data: ' . e($ex->getMessage()));
}

if (!$row) {
    exit('Data pendaftar tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $namaPemilik = trim($_POST['nama_pemilik'] ?? '');
    $namaUsaha = trim($_POST['nama_usaha'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jenisUsaha = trim($_POST['jenis_usaha'] ?? '');
    $memilikiDomain = $_POST['memiliki_domain'] ?? '';
    $domain = trim($_POST['domain'] ?? '');

    if (
        $namaPemilik === '' || $namaUsaha === '' ||
        $whatsapp === '' || $alamat === '' || $jenisUsaha === ''
    ) {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[0-9]{1,15}$/', $whatsapp)) {
        $error = 'Nomor WhatsApp harus berupa angka maksimal 15 digit.';
    } elseif (!in_array($memilikiDomain, ['Ya', 'Tidak'], true)) {
        $error = 'Pilihan domain tidak valid.';
    } elseif ($memilikiDomain === 'Ya' && $domain === '') {
        $error = 'Isi nama domain jika memiliki domain.';
    } else {
        $payload = [
            'nama_pemilik' => $namaPemilik,
            'nama_usaha' => $namaUsaha,
            'whatsapp' => $whatsapp,
            'alamat' => $alamat,
            'jenis_usaha' => $jenisUsaha,
            'memiliki_domain' => $memilikiDomain,
            'domain' => $memilikiDomain === 'Ya' ? $domain : null
        ];

        try {
            admin_api('PATCH', '?id=eq.' . $id, $payload);
            header('Location: detail.php?id=' . $id . '&updated=1');
            exit;
        } catch (Throwable $ex) {
            $error = $ex->getMessage();
        }
    }

    $row = array_merge($row, $payload ?? []);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pendaftar | Supporter Repreneur</title>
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
        <h1>Edit Data Pendaftar</h1>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <section class="panel">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <label>Nama Pemilik</label>
                <input name="nama_pemilik" maxlength="150" required value="<?= e($row['nama_pemilik']) ?>">

                <label>Nama Usaha</label>
                <input name="nama_usaha" maxlength="150" required value="<?= e($row['nama_usaha']) ?>">

                <label>Nomor WhatsApp</label>
                <input name="whatsapp" maxlength="15" inputmode="numeric" required
                       value="<?= e($row['whatsapp']) ?>">

                <label>Alamat Usaha</label>
                <textarea name="alamat" required><?= e($row['alamat']) ?></textarea>

                <label>Jenis Usaha</label>
                <input name="jenis_usaha" maxlength="100" required value="<?= e($row['jenis_usaha']) ?>">

                <label>Memiliki Domain?</label>
                <select name="memiliki_domain" id="memiliki_domain" required>
                    <option value="Ya" <?= $row['memiliki_domain'] === 'Ya' ? 'selected' : '' ?>>Ya</option>
                    <option value="Tidak" <?= $row['memiliki_domain'] === 'Tidak' ? 'selected' : '' ?>>Tidak</option>
                </select>

                <div id="domain_group">
                    <label>Nama Domain</label>
                    <input name="domain" id="domain" maxlength="255"
                           value="<?= e($row['domain']) ?>">
                </div>

                <button class="btn-primary" type="submit">Simpan Perubahan</button>
                <a class="btn-secondary" href="data.php">Batal</a>
            </form>
        </section>
    </main>
</div>

<script>
const pilihanDomain = document.getElementById('memiliki_domain');
const grupDomain = document.getElementById('domain_group');
const inputDomain = document.getElementById('domain');

function aturDomain() {
    const tampil = pilihanDomain.value === 'Ya';
    grupDomain.style.display = tampil ? 'block' : 'none';
    inputDomain.required = tampil;
    inputDomain.disabled = !tampil;
}
pilihanDomain.addEventListener('change', aturDomain);
aturDomain();
</script>
</body>
</html>
