<?php
require_once 'config.php';
$db = new Database();

$paket = $db->sql('SELECT * FROM paket_layanan WHERE aktif = 1 ORDER BY jenis_kendaraan, harga');
$masuk = !empty($_SESSION['id_user']);
?>
<!doctype html>
<html lang="id" data-bs-theme="dark" data-lte-color-mode="off">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Beranda - AutoWash</title>
<link rel="stylesheet" href="assets/adminlte/css/adminlte.min.css">
<link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>
<nav class="navbar navbar-expand bg-body-tertiary border-bottom border-secondary-subtle">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php"><img src="assets/img/logo.png" alt="" height="32" class="me-1"> AutoWash</a>
        <div class="ms-auto">
            <?php if ($masuk) { ?>
                <a class="btn btn-primary btn-sm" href="<?= e($_SESSION['role']) ?>/index.php">Dashboard</a>
                <a class="btn btn-outline-secondary btn-sm" href="logout.php">Keluar</a>
            <?php } else { ?>
                <a class="btn btn-outline-light btn-sm" href="login.php">Login</a>
                <a class="btn btn-primary btn-sm" href="register.php">Daftar</a>
            <?php } ?>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Cuci Motor dan Mobil, Tanpa Antre Lama</h1>
        <p class="lead text-secondary">Pesan layanan secara online, datang sesuai jadwal, dan bayar tunai setelah kendaraan selesai dicuci.</p>
        <?php if (!$masuk) { ?>
            <a class="btn btn-primary btn-lg" href="register.php">Daftar Sekarang</a>
            <a class="btn btn-outline-light btn-lg" href="login.php">Login</a>
        <?php } else { ?>
            <a class="btn btn-primary btn-lg" href="<?= e($_SESSION['role']) ?>/index.php">Ke Dashboard</a>
        <?php } ?>
    </div>
</section>

<section class="container py-5">
    <h3 class="text-center mb-4">Paket Layanan</h3>
    <div class="row g-3">
        <?php foreach ($paket as $p) { ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge text-bg-secondary mb-2"><?= e($p['jenis_kendaraan']) ?></span>
                        <h5 class="card-title"><?= e($p['nama_paket']) ?></h5>
                        <p class="text-secondary small"><?= e($p['deskripsi']) ?></p>
                        <h4 class="text-info mb-0"><?= rupiah($p['harga']) ?></h4>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php if (!$paket) { ?><p class="text-center text-secondary">Belum ada paket layanan.</p><?php } ?>
    </div>
</section>
<section class="container pb-5">
    <h3 class="text-center mb-4">Cara Memesan</h3>
    <div class="row g-3 text-center">
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><h2 class="text-info">1</h2>Daftar dan login sebagai pelanggan.</div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><h2 class="text-info">2</h2>Pilih paket, isi data kendaraan dan jadwal.</div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><h2 class="text-info">3</h2>Datang sesuai jadwal. Petugas memproses pencucian.</div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><h2 class="text-info">4</h2>Bayar tunai di tempat setelah selesai.</div></div></div>
    </div>
</section>

<footer class="footer-public text-center py-3">AutoWash <?= date('Y') ?></footer>
</body>
</html>
