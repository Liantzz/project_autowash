<?php
require_once '../config.php';
$db = new Database();

$user = $db->get('users', ['id_user' => $_SESSION['id_user'] ?? 0]);
if (!$user) {
    header('Location: ../logout.php');
    exit;
}
if ($user['role'] !== 'petugas') {
    header('Location: ../pelanggan/index.php');
    exit;
}
$_SESSION['nama'] = $user['nama'];
csrf_check();

$page  = $_GET['page'] ?? 'dashboard';
$judul = 'Dashboard';
$menu  = 'dashboard';

ob_start();
require 'route.php';
$isi = ob_get_clean();
$flash = ambil_flash();

$daftarMenu = [
    'dashboard'  => 'Dashboard',
    'paket'      => 'Paket Layanan',
    'pelanggan'  => 'Pelanggan',
    'pemesanan'  => 'Pemesanan',
    'pembayaran' => 'Pembayaran',
    'laporan'    => 'Laporan Pendapatan',
];
?>
<!doctype html>
<html lang="id" data-bs-theme="dark" data-lte-color-mode="off">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - AutoWash Petugas</title>
    <link rel="stylesheet" href="../assets/adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Menu">Menu</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><span class="nav-link"><?= e($user['nama']) ?> (Petugas)</span></li>
                <li class="nav-item"><a class="nav-link text-warning" href="../logout.php">Keluar</a></li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="index.php" class="brand-link"><img src="../assets/img/logo.png" alt="AutoWash" class="brand-image"><span class="brand-text">AutoWash</span></a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <?php foreach ($daftarMenu as $kunci => $m) { ?>
                        <li class="nav-item">
                            <a href="index.php?page=<?= e($kunci) ?>" class="nav-link <?= $menu === $kunci ? 'active' : '' ?>">
                                <p><?= e($m) ?></p>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid"><h3 class="mb-0"><?= e($judul) ?></h3></div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <?php if ($flash) { ?>
                    <div class="alert alert-<?= e($flash['jenis']) ?> alert-dismissible fade show">
                        <?= e($flash['pesan']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php } ?>
                <?= $isi ?>
            </div>
        </div>
    </main>

    <footer class="app-footer"><strong>AutoWash</strong> <?= date('Y') ?></footer>
</div>
<script src="../assets/adminlte/js/bootstrap.bundle.min.js"></script>
<script src="../assets/adminlte/js/adminlte.min.js"></script>
</body>
</html>
