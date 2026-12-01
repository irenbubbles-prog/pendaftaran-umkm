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
    <title>Dashboard Admin UMKM</title>

    <link rel="stylesheet" href="style.css">

    <style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    color: #263247;
}

/* LAYOUT UTAMA */
.dashboard {
    display: flex;
    min-height: 100vh;
    width: 100%;
}

/* SIDEBAR */
.dashboard .sidebar {
    position: static;
    top: auto;
    left: auto;
    width: 245px;
    min-width: 245px;
    min-height: 100vh;
    height: auto;
    padding: 28px 20px;
    background: #183b72;
    color: white;
    flex-shrink: 0;
}

.sidebar h2 {
    margin: 0 0 8px;
    font-size: 22px;
}

.sidebar p {
    color: #cbd8ed;
    font-size: 13px;
    margin: 0 0 35px;
}

.dashboard .sidebar a {
    display: block;
    width: 100%;
    padding: 13px 15px;
    margin: 0 0 8px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.dashboard .sidebar a:hover,
.dashboard .sidebar a.active {
    background: #315b99;
}

.dashboard .logout-form {
    margin: 20px 0 0;
}

.logout-btn {
    border: none;
    background: #e74c3c;
    color: white;
    padding: 11px 18px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 14px;
}

/* KONTEN */
.dashboard .main {
    flex: 1;
    min-width: 0;
    width: calc(100% - 245px);
    margin: 0;
    padding: 35px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.header h1 {
    margin: 0;
    font-size: 27px;
    color: #263247;
}

.header p {
    color: #718096;
    margin: 8px 0 0;
    line-height: 1.5;
}

/* KARTU STATISTIK */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.stat-card p {
    color: #718096;
    margin: 0 0 12px;
}

.stat-card h2 {
    color: #183b72;
    font-size: 32px;
    margin: 0;
}

/* TABEL DATA */
.content-card {
    width: 100%;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
    overflow-x: auto;
}

.content-card h2 {
    margin: 0 0 20px;
    font-size: 20px;
}

.content-card table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.content-card th,
.content-card td {
    text-align: left;
    padding: 15px;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
    white-space: nowrap;
}

.content-card th {
    color: #52627a;
    background: #f8faff;
}

.content-card tbody tr:hover {
    background: #fafbfe;
}

.action-link {
    color: #2459a6;
    text-decoration: none;
    font-weight: bold;
}

.action-link:hover {
    text-decoration: underline;
}

/* PESAN */
.alert {
    background: #fff0f0;
    color: #b42318;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    overflow-wrap: anywhere;
}

.empty {
    color: #718096;
    padding: 20px 0;
}

/* TABLET */
@media (max-width: 900px) {
    .dashboard .sidebar {
        width: 210px;
        min-width: 210px;
        padding: 25px 15px;
    }

    .dashboard .main {
        width: calc(100% - 210px);
        padding: 25px 20px;
    }

    .content-card {
        padding: 18px;
    }
}

/* MOBILE */
@media (max-width: 600px) {
    .dashboard {
        display: flex;
        flex-direction: column;
    }

    .dashboard .sidebar {
        width: 100%;
        min-width: 0;
        min-height: auto;
        height: auto;
        padding: 18px 15px;
    }

    .sidebar h2 {
        font-size: 20px;
    }

    .sidebar p {
        margin-bottom: 15px;
    }

    .dashboard .sidebar a {
        display: inline-block;
        width: auto;
        padding: 10px 12px;
        margin: 0 5px 5px 0;
        font-size: 14px;
    }

    .dashboard .logout-form {
        display: inline-block;
        margin: 0;
    }

    .logout-btn {
        padding: 10px 14px;
    }

    .dashboard .main {
        width: 100%;
        padding: 22px 15px;
    }

    .header {
        margin-bottom: 22px;
    }

    .header h1 {
        font-size: 24px;
    }

    .header p {
        font-size: 13px;
    }

    .stats {
        grid-template-columns: 1fr;
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        padding: 20px;
    }

    .stat-card h2 {
        font-size: 28px;
    }

    .content-card {
        padding: 16px;
        border-radius: 10px;
    }

    .content-card h2 {
        font-size: 18px;
    }

    .content-card th,
    .content-card td {
        padding: 12px;
        font-size: 13px;
    }
}
</style>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>Admin UMKM</h2>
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
