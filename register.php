<?php
require_once 'config.php';
$db = new Database();

if (!empty($_SESSION['id_user'])) {
    header('Location: ' . $_SESSION['role'] . '/index.php');
    exit;
}

$error = '';
if (isset($_POST['cdaftar'])) {
    csrf_check();
    $nama     = trim($_POST['tnama'] ?? '');
    $username = trim($_POST['tusername'] ?? '');
    $telepon  = trim($_POST['ttelepon'] ?? '');
    $password = $_POST['tpassword'] ?? '';
    $ulang    = $_POST['tulang'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (!preg_match('/^[A-Za-z0-9_.]{4,50}$/', $username)) {
        $error = 'Username 4-50 karakter: huruf, angka, titik, atau garis bawah.';
    } elseif ($telepon !== '' && !preg_match('/^[0-9+]{6,20}$/', $telepon)) {
        $error = 'No. telepon hanya berisi angka (6-20 digit).';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $ulang) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif ($db->get('users', ['username' => $username])) {
        $error = 'Username sudah digunakan.';
    } else {
        $db->insert('users', [
            'nama'       => $nama,
            'username'   => $username,
            'no_telepon' => $telepon,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'role'       => 'pelanggan',
        ]);
        flash('success', 'Pendaftaran berhasil. Silakan login.');
        header('Location: login.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="id" data-bs-theme="dark" data-lte-color-mode="off">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - AutoWash</title>
<link rel="stylesheet" href="assets/adminlte/css/adminlte.min.css">
<link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="card auth-box shadow my-4">
    <div class="card-body p-4">
        <img src="assets/img/logo.png" alt="AutoWash" height="64" class="d-block mx-auto mb-2">
        <h3 class="text-center mb-3">Daftar Pelanggan</h3>
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tnama">Nama Lengkap</label>
                <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($_POST['tnama'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="tusername">Username</label>
                <input type="text" class="form-control" id="tusername" name="tusername" maxlength="50" required value="<?= e($_POST['tusername'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="ttelepon">No. Telepon</label>
                <input type="text" class="form-control" id="ttelepon" name="ttelepon" maxlength="20" value="<?= e($_POST['ttelepon'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="tpassword">Password (minimal 8 karakter)</label>
                <input type="password" class="form-control" id="tpassword" name="tpassword" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="tulang">Ulangi Password</label>
                <input type="password" class="form-control" id="tulang" name="tulang" required>
            </div>
            <button type="submit" name="cdaftar" class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</div>
</body>
</html>
