<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$bukti = $db->sql(
    'SELECT p.*, b.id_pembayaran, b.metode, b.jumlah, b.tanggal_bayar, u.nama AS nama_petugas
     FROM pemesanan p
     JOIN pembayaran b ON b.pemesanan_id = p.id_pemesanan
     LEFT JOIN users u ON u.id_user = b.petugas_id
     WHERE p.id_pemesanan = ?',
    [$id]
);
if (!$bukti) {
    flash('danger', 'Bukti pembayaran tidak ditemukan.');
    header('Location: index.php?page=pembayaran');
    exit;
}
$b = $bukti[0];
?>
<div class="card" style="max-width:640px">
    <div class="card-body">
        <h4 class="text-center mb-0">AutoWash</h4>
        <p class="text-center text-secondary">Bukti Pembayaran Tunai</p>
        <dl class="row">
            <dt class="col-sm-5">No. Transaksi</dt><dd class="col-sm-7">TRX-<?= str_pad((int)$b['id_pembayaran'], 5, '0', STR_PAD_LEFT) ?></dd>
            <dt class="col-sm-5">Kode Pemesanan</dt><dd class="col-sm-7"><?= e($b['kode_pemesanan']) ?></dd>
            <dt class="col-sm-5">Tanggal Bayar</dt><dd class="col-sm-7"><?= e(date('d/m/Y H:i', strtotime($b['tanggal_bayar']))) ?></dd>
            <dt class="col-sm-5">Pelanggan</dt><dd class="col-sm-7"><?= e($b['nama_pelanggan']) ?></dd>
            <dt class="col-sm-5">Kendaraan</dt><dd class="col-sm-7"><?= e($b['jenis_kendaraan']) ?> - <?= e($b['no_polisi']) ?></dd>
            <dt class="col-sm-5">Paket</dt><dd class="col-sm-7"><?= e($b['nama_paket']) ?></dd>
            <dt class="col-sm-5">Metode</dt><dd class="col-sm-7"><?= e($b['metode']) ?></dd>
            <dt class="col-sm-5">Jumlah Dibayar</dt><dd class="col-sm-7 fs-5"><?= rupiah($b['jumlah']) ?></dd>
            <dt class="col-sm-5">Status</dt><dd class="col-sm-7"><?= badge($b['status_pembayaran']) ?></dd>
            <dt class="col-sm-5">Petugas</dt><dd class="col-sm-7"><?= e($b['nama_petugas']) ?></dd>
        </dl>
        <div class="no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
            <a href="index.php?page=pembayaran" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
