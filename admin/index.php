<?php
require_once __DIR__ . '/functions.php';

require_admin();

try {
    $data = admin_api('GET', '?select=*&order=created_at.desc');
    $totalPendaftar = count($data);
    $pendaftarTerbaru = array_slice($data, 0, 5);
    $error = '';
} catch (Throwable $e) {
    $data = [];
    $totalPendaftar = 0;
    $pendaftarTerbaru = [];
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Supporter Repreneur</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <div class="admin-brand">
            <img src="../assets/logo-supporter.jpeg" alt="Logo Supporter Repreneur">
            <div><strong>SUPPORTER</strong><span>REPRENEUR</span></div>
        </div>
        <p>Panel Pengelolaan Pendaftaran</p>

        <a href="index.php" class="active">Dashboard</a>
        <a href="data.php">Data Pendaftar</a>

        <form action="logout.php" method="POST" class="logout-form">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <button type="submit" class="logout-btn">
                Keluar
            </button>
        </form>
    </aside>

    <main class="main">

        <div class="header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di panel admin pendaftaran UMKM.</p>
            </div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert">
                Gagal mengambil data: <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <p>Total Pendaftar UMKM</p>
                <h2><?= e($totalPendaftar) ?></h2>
            </div>
        </div>

        <section class="content-card">
            <h2>5 Pendaftar Terbaru</h2>

            <?php if (empty($pendaftarTerbaru)): ?>

                <p class="empty">Belum ada data pendaftar.</p>

            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pemilik</th>
                            <th>Nama Usaha</th>
                            <th>WhatsApp</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($pendaftarTerbaru as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($row['nama_pemilik'] ?? '') ?></td>
                                <td><?= e($row['nama_usaha'] ?? '') ?></td>
                                <td><?= e($row['whatsapp'] ?? '') ?></td>
                                <td>
                                    <a class="action-link"
                                       href="detail.php?id=<?= urlencode((string)($row['id'] ?? '')) ?>">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </section>

    </main>
</div>

</body>
</html>
