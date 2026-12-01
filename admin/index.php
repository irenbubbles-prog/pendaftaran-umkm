
<?php
require_once __DIR__ . '/functions.php';

require_admin();

// Mengambil data pendaftar dari Supabase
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

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #183b72;
            color: white;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .sidebar p {
            color: #cbd8ed;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315b99;
        }

        .main {
            flex: 1;
            padding: 35px;
            min-width: 0;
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
        }

        .header p {
            color: #718096;
            margin-bottom: 0;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            border: none;
            background: #e74c3c;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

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

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .content-card h2 {
            margin-top: 0;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            text-align: left;
            padding: 14px;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        th {
            color: #52627a;
            background: #f8faff;
        }

        .action-link {
            color: #2459a6;
            text-decoration: none;
            font-weight: bold;
        }

        .alert {
            background: #fff0f0;
            color: #b42318;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            color: #718096;
            padding: 20px 0;
        }

        @media (max-width: 700px) {
            .dashboard {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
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
