<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$data = $db->sql(
    'SELECT p.*, b.jumlah, b.metode, b.tanggal_bayar
     FROM pemesanan p LEFT JOIN pembayaran b ON b.pemesanan_id = p.id_pemesanan
     WHERE p.id_pemesanan = ? AND p.user_id = ?',
    [$id, (int)$_SESSION['id_user']]
);
if (!$data) {
    flash('danger', 'Pemesanan tidak ditemukan.');
    header('Location: index.php?page=riwayat');
    exit;
}
$r = $data[0];
?>
<div class="card" style="max-width:720px">
    <div class="card-header"><h5 class="card-title mb-0"><?= e($r['kode_pemesanan']) ?></h5></div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Kendaraan</dt><dd class="col-sm-8"><?= e($r['jenis_kendaraan']) ?> - <?= e($r['no_polisi']) ?></dd>
            <dt class="col-sm-4">Paket</dt><dd class="col-sm-8"><?= e($r['nama_paket']) ?></dd>
            <dt class="col-sm-4">Harga</dt><dd class="col-sm-8"><?= rupiah($r['harga']) ?></dd>
            <dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8"><?= tgl($r['tanggal_kedatangan']) ?> <?= e(substr($r['jam_kedatangan'], 0, 5)) ?></dd>
            <dt class="col-sm-4">Dipesan Pada</dt><dd class="col-sm-8"><?= e(date('d/m/Y H:i', strtotime($r['dibuat_pada']))) ?></dd>
            <dt class="col-sm-4">Status Pencucian</dt><dd class="col-sm-8"><?= badge($r['status_pemesanan']) ?></dd>
            <?php if ($r['alasan_pembatalan']) { ?>
                <dt class="col-sm-4">Alasan Batal</dt><dd class="col-sm-8"><?= e($r['alasan_pembatalan']) ?></dd>
            <?php } ?>
            <dt class="col-sm-4">Pembayaran</dt>
            <dd class="col-sm-8"><?= badge($r['status_pembayaran']) ?>
                <?php if ($r['tanggal_bayar']) { ?>
                    <br><small class="text-secondary"><?= e($r['metode']) ?> <?= rupiah($r['jumlah']) ?>, <?= e(date('d/m/Y H:i', strtotime($r['tanggal_bayar']))) ?></small>
                <?php } elseif ($r['status_pemesanan'] === 'Selesai') { ?>
                    <br><small class="text-warning">Silakan bayar tunai ke petugas.</small>
                <?php } ?>
            </dd>
        </dl>
    </div>
    <div class="card-footer"><a href="index.php?page=riwayat" class="btn btn-secondary">Kembali</a></div>
</div>
