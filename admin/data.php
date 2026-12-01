<?php
require_once __DIR__ . '/functions.php';
require_admin();

$error = '';
$rows = [];
$search = trim($_GET['q'] ?? '');

try {
    $rows = admin_api('GET', '?select=*&order=created_at.desc');

    if ($search !== '') {
        $rows = array_filter($rows, function ($row) use ($search) {
            foreach (['nama_pemilik', 'nama_usaha', 'whatsapp'] as $field) {
                if (stripos($row[$field] ?? '', $search) !== false) {
                    return true;
                }
            }
            return false;
        });
    }
} catch (Throwable $ex) {
    $error = $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar | Supporter Repreneur</title>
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
        <h1>Data Pendaftar UMKM</h1>
        <p class="muted">Daftar seluruh UMKM yang telah mendaftar.</p>

        <form method="GET" class="search-form">
            <input type="search" name="q" placeholder="Cari nama, usaha, atau WhatsApp..."
                   value="<?= e($search) ?>">
            <button class="btn-primary">Cari</button>
        </form>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php else: ?>
            <section class="panel">
                <p>Total hasil: <strong><?= count($rows) ?></strong></p>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pemilik</th>
                                <th>Nama Usaha</th>
                                <th>WhatsApp</th>
                                <th>Jenis Usaha</th>
                                <th>Domain</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= (int)$row['id'] ?></td>
                                <td><?= e($row['nama_pemilik']) ?></td>
                                <td><?= e($row['nama_usaha']) ?></td>
                                <td><?= e($row['whatsapp']) ?></td>
                                <td><?= e($row['jenis_usaha']) ?></td>
                                <td><?= e($row['domain'] ?: '-') ?></td>
                                <td class="actions">
                                    <a class="btn-small" href="detail.php?id=<?= (int)$row['id'] ?>">Detail</a>
                                    <a class="btn-small edit" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                                    <form action="delete.php" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                        <button class="btn-small danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$rows): ?>
                            <tr><td colspan="7">Data tidak ditemukan.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
