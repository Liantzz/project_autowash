<?php
require_once 'config.php';
$db = new Database();

if (!empty($_SESSION['id_user'])) {
    header('Location: ' . $_SESSION['role'] . '/index.php');
    exit;
}

$error = '';
if (isset($_POST['clogin'])) {
    csrf_check();
    $username = trim($_POST['tusername'] ?? '');
    $password = $_POST['tpassword'] ?? '';
    $user = $db->get('users', ['username' => $username]);
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header('Location: ' . $user['role'] . '/index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
$info = ambil_flash();
?>
<!doctype html>
<html lang="id" data-bs-theme="dark" data-lte-color-mode="off">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - AutoWash</title>
<link rel="stylesheet" href="assets/adminlte/css/adminlte.min.css">
<link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="card auth-box shadow">
    <div class="card-body p-4">
        <img src="assets/img/logo.png" alt="AutoWash" height="64" class="d-block mx-auto mb-2">
        <h3 class="text-center mb-1">AutoWash</h3>
        <p class="text-center text-secondary">Masuk ke akun Anda</p>
        <?php if ($info) { ?><div class="alert alert-<?= e($info['jenis']) ?>"><?= e($info['pesan']) ?></div><?php } ?>
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tusername">Username</label>
                <input type="text" class="form-control" id="tusername" name="tusername" maxlength="50" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="tpassword">Password</label>
                <input type="password" class="form-control" id="tpassword" name="tpassword" required>
            </div>
            <button type="submit" name="clogin" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar sebagai pelanggan</a></p>
        <p class="text-center mt-2 mb-0"><a href="index.php">&larr; Beranda</a></p>
    </div>
</div>
</body>
</html>
