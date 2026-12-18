<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$tcari = trim($_GET['tcari'] ?? '');
$tagihan = $db->sql("SELECT * FROM pemesanan WHERE status_pemesanan = 'Selesai' AND status_pembayaran = 'Belum Bayar' ORDER BY id_pemesanan");
$riwayat = $db->sql(
    'SELECT b.*, p.kode_pemesanan, p.nama_pelanggan, p.nama_paket, p.no_polisi, u.nama AS nama_petugas
     FROM pembayaran b
     JOIN pemesanan p ON p.id_pemesanan = b.pemesanan_id
     LEFT JOIN users u ON u.id_user = b.petugas_id
     WHERE p.kode_pemesanan LIKE ? OR p.nama_pelanggan LIKE ? OR p.no_polisi LIKE ?
     ORDER BY b.tanggal_bayar DESC, b.id_pembayaran DESC LIMIT 200',
    ['%' . $tcari . '%', '%' . $tcari . '%', '%' . $tcari . '%']
);
?>
<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Menunggu Pembayaran Tunai</h5></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Paket</th><th class="text-end">Total</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($tagihan as $r) { ?>
                <tr>
                    <td><?= e($r['kode_pemesanan']) ?></td>
                    <td><?= e($r['nama_pelanggan']) ?></td>
                    <td><?= e($r['no_polisi']) ?></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td class="text-end"><?= rupiah($r['harga']) ?></td>
                    <td><a href="index.php?page=form-pembayaran&id=<?= (int)$r['id_pemesanan'] ?>" class="btn btn-sm btn-success">Catat Pembayaran</a></td>
                </tr>
            <?php } ?>
            <?php if (!$tagihan) { ?><tr><td colspan="6" class="text-center text-secondary">Tidak ada pemesanan yang menunggu pembayaran.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
        <h5 class="card-title mb-0">Riwayat Transaksi</h5>
        <form method="get" class="d-flex gap-2">
            <input type="hidden" name="page" value="pembayaran">
            <input type="text" class="form-control" name="tcari" placeholder="Kode / nama / plat" value="<?= e($tcari) ?>">
            <button type="submit" name="ccari" class="btn btn-outline-info">Cari</button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Tanggal Bayar</th><th>Kode</th><th>Pelanggan</th><th>Paket</th><th>Metode</th><th class="text-end">Jumlah</th><th>Petugas</th><th>Bukti</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $r) { ?>
                <tr>
                    <td><?= e(date('d/m/Y H:i', strtotime($r['tanggal_bayar']))) ?></td>
                    <td><?= e($r['kode_pemesanan']) ?></td>
                    <td><?= e($r['nama_pelanggan']) ?> <small class="text-secondary">(<?= e($r['no_polisi']) ?>)</small></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= e($r['metode']) ?></td>
                    <td class="text-end"><?= rupiah($r['jumlah']) ?></td>
                    <td><?= e($r['nama_petugas']) ?></td>
                    <td><a href="index.php?page=bukti-pembayaran&id=<?= (int)$r['pemesanan_id'] ?>" class="btn btn-sm btn-outline-info">Lihat</a></td>
                </tr>
            <?php } ?>
            <?php if (!$riwayat) { ?><tr><td colspan="8" class="text-center text-secondary">Belum ada transaksi.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
