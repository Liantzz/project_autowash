<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$idUser = (int)$_SESSION['id_user'];
$ringkas = $db->sql("SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status_pemesanan IN ('Menunggu','Dikonfirmasi','Diproses')), 0) AS aktif,
        COALESCE(SUM(status_pemesanan = 'Selesai'), 0) AS selesai,
        COALESCE(SUM(CASE WHEN status_pemesanan = 'Selesai' AND status_pembayaran = 'Belum Bayar' THEN harga END), 0) AS tagihan
    FROM pemesanan WHERE user_id = ?", [$idUser])[0];
$terbaru = $db->sql('SELECT * FROM pemesanan WHERE user_id = ? ORDER BY id_pemesanan DESC LIMIT 5', [$idUser]);
?>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner"><h3><?= (int)$ringkas['total'] ?></h3><p>Total Pemesanan</p></div>
            <a href="index.php?page=riwayat" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner"><h3><?= (int)$ringkas['aktif'] ?></h3><p>Sedang Berjalan</p></div>
            <a href="index.php?page=riwayat" class="small-box-footer link-dark">Lihat status </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3><?= (int)$ringkas['selesai'] ?></h3><p>Selesai Dicuci</p></div>
            <a href="index.php?page=riwayat" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner"><h3><?= rupiah($ringkas['tagihan']) ?></h3><p>Perlu Dibayar Tunai</p></div>
            <a href="index.php?page=riwayat" class="small-box-footer link-light">Lihat </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="card-title mb-0">Pemesanan Terbaru</h5>
        <a href="index.php?page=form-pemesanan" class="btn btn-sm btn-primary">Buat Pemesanan</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Kendaraan</th><th>Paket</th><th>Jadwal</th><th>Status</th><th>Pembayaran</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $r) { ?>
                <tr>
                    <td><a href="index.php?page=detail-pemesanan&id=<?= (int)$r['id_pemesanan'] ?>"><?= e($r['kode_pemesanan']) ?></a></td>
                    <td><?= e($r['no_polisi']) ?></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= tgl($r['tanggal_kedatangan']) ?> <?= e(substr($r['jam_kedatangan'], 0, 5)) ?></td>
                    <td><?= badge($r['status_pemesanan']) ?></td>
                    <td><?= badge($r['status_pembayaran']) ?></td>
                </tr>
            <?php } ?>
            <?php if (!$terbaru) { ?><tr><td colspan="6" class="text-center text-secondary">Anda belum pernah memesan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
