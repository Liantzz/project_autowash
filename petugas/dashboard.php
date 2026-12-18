<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$pesanan = $db->sql("SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status_pemesanan = 'Menunggu'), 0) AS menunggu,
        COALESCE(SUM(status_pemesanan IN ('Dikonfirmasi','Diproses')), 0) AS berjalan,
        COALESCE(SUM(status_pemesanan = 'Selesai'), 0) AS selesai,
        COALESCE(SUM(status_pemesanan = 'Selesai' AND status_pembayaran = 'Belum Bayar'), 0) AS tagihan
    FROM pemesanan")[0];
$uang = $db->sql("SELECT
        COALESCE(SUM(jumlah), 0) AS total,
        COALESCE(SUM(CASE WHEN DATE(tanggal_bayar) = CURDATE() THEN jumlah END), 0) AS hari_ini
    FROM pembayaran")[0];
$jmlPelanggan = $db->sql("SELECT COUNT(*) AS n FROM users WHERE role = 'pelanggan'")[0]['n'];
$jmlPaket = $db->sql('SELECT COUNT(*) AS n, COALESCE(SUM(aktif), 0) AS aktif FROM paket_layanan')[0];
$terbaru = $db->sql('SELECT * FROM pemesanan ORDER BY id_pemesanan DESC LIMIT 8');
?>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner"><h3><?= (int)$pesanan['total'] ?></h3><p>Total Pemesanan</p></div>
            <a href="index.php?page=pemesanan" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner"><h3><?= (int)$pesanan['menunggu'] ?></h3><p>Pemesanan Menunggu</p></div>
            <a href="index.php?page=pemesanan&tstatus=Menunggu" class="small-box-footer link-dark">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info">
            <div class="inner"><h3><?= (int)$pesanan['berjalan'] ?></h3><p>Pencucian Berlangsung</p></div>
            <a href="index.php?page=pemesanan" class="small-box-footer link-dark">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3><?= (int)$pesanan['selesai'] ?></h3><p>Pencucian Selesai</p></div>
            <a href="index.php?page=pemesanan&tstatus=Selesai" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-secondary">
            <div class="inner"><h3><?= (int)$jmlPelanggan ?></h3><p>Total Pelanggan</p></div>
            <a href="index.php?page=pelanggan" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-secondary">
            <div class="inner"><h3><?= (int)$jmlPaket['n'] ?></h3><p>Total Paket (<?= (int)$jmlPaket['aktif'] ?> aktif)</p></div>
            <a href="index.php?page=paket" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3><?= rupiah($uang['total']) ?></h3><p>Total Pendapatan</p></div>
            <a href="index.php?page=laporan" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3><?= rupiah($uang['hari_ini']) ?></h3><p>Pendapatan Hari Ini</p></div>
            <a href="index.php?page=laporan" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
</div>
<?php if ($pesanan['tagihan'] > 0) { ?>
<div class="alert alert-warning">
    <?= (int)$pesanan['tagihan'] ?> pemesanan sudah selesai dicuci dan menunggu pembayaran tunai.
    <a href="index.php?page=pembayaran" class="alert-link">Catat pembayaran</a>
</div>
<?php } ?>

<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Pemesanan Terbaru</h5></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Paket</th><th>Jadwal</th><th>Status</th><th>Pembayaran</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $r) { ?>
                <tr>
                    <td><a href="index.php?page=form-pemesanan&id=<?= (int)$r['id_pemesanan'] ?>"><?= e($r['kode_pemesanan']) ?></a></td>
                    <td><?= e($r['nama_pelanggan']) ?></td>
                    <td><?= e($r['no_polisi']) ?></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= tgl($r['tanggal_kedatangan']) ?> <?= e(substr($r['jam_kedatangan'], 0, 5)) ?></td>
                    <td><?= badge($r['status_pemesanan']) ?></td>
                    <td><?= badge($r['status_pembayaran']) ?></td>
                </tr>
            <?php } ?>
            <?php if (!$terbaru) { ?><tr><td colspan="7" class="text-center text-secondary">Belum ada pemesanan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
