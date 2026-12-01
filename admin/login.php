
<?php
require_once __DIR__ . '/functions.php';

if (!empty($_SESSION['admin_login'])) {
    header('Location: index.php');
    exit;
}

$error = '';

$localConfigFile = __DIR__ . '/../config/local.php';
$localConfig = file_exists($localConfigFile)
    ? require $localConfigFile
    : [];

$adminUsername = getenv('ADMIN_USERNAME')
    ?: ($localConfig['ADMIN_USERNAME'] ?? '');

$adminPassword = getenv('ADMIN_PASSWORD')
    ?: ($localConfig['ADMIN_PASSWORD'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $adminUsername !== '' &&
        $adminPassword !== '' &&
        hash_equals($adminUsername, $username) &&
        hash_equals($adminPassword, $password)
    ) {
        session_regenerate_id(true);
        $_SESSION['admin_login'] = true;

        header('Location: index.php');
        exit;
    }

    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Supporter Repreneur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-brand">
            <img src="../assets/logo-supporter.jpeg" alt="Logo Supporter Repreneur">
            <h1>SUPPORTER REPRENEUR</h1>
        </div>
        <p>Silakan masuk untuk mengelola data pendaftar.</p>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-primary full">Masuk</button>
        </form>
    </div>
</body>
</html>
