
<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin UMKM</title>
<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    color: #27334a;
}
.sidebar {
    position: fixed;
    width: 230px;
    height: 100vh;
    background: #263c68;
    color: white;
    padding: 25px 18px;
}
.sidebar h2 { font-size: 21px; }
.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin-top: 12px;
    border-radius: 7px;
}
.sidebar a.active, .sidebar a:hover {
    background: #405b91;
}
main {
    margin-left: 230px;
    padding: 30px;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.header h1 { margin: 0; }
.card {
    margin-top: 25px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px #00000008;
}
.stat {
    font-size: 30px;
    font-weight: bold;
    color: #3157a4;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
th { background: #f5f7fb; }
@media(max-width:700px) {
    .sidebar { width: 100%; height: auto; position: static; }
    main { margin-left: 0; padding: 18px; }
}
</style>
</head>
<body>

<aside class="sidebar">
    <h2>Admin UMKM</h2>
    <a href="index.php" class="active">Dashboard</a>
    <a href="data.php">Data Pendaftar</a>
    <a href="logout.php">Logout</a>
</aside>

<main>
    <div class="header">
        <h1>Dashboard</h1>
        <p>Panel Admin Pendaftaran UMKM</p>
    </div>

    <div class="card">
        <h3>Selamat Datang, Admin!</h3>
        <p>Kelola data pendaftaran UMKM melalui halaman ini.</p>
    </div>

    <div class="card">
        <h3>Total Pendaftar UMKM</h3>
        <div class="stat">-</div>
        <p>Jumlah data akan ditampilkan setelah database dihubungkan.</p>
    </div>

    <div class="card">
        <h3>Data Pendaftar Terbaru</h3>
        <p>Data pendaftar akan ditampilkan di bagian ini.</p>
    </div>
</main>

</body>
</html>
