<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$daftarStatus = ['Menunggu', 'Dikonfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];
$tcari   = trim($_GET['tcari'] ?? '');
$tstatus = $_GET['tstatus'] ?? '';

$sql = 'SELECT * FROM pemesanan WHERE (kode_pemesanan LIKE ? OR nama_pelanggan LIKE ? OR no_polisi LIKE ?)';
$param = ['%' . $tcari . '%', '%' . $tcari . '%', '%' . $tcari . '%'];
if (in_array($tstatus, $daftarStatus, true)) {
    $sql .= ' AND status_pemesanan = ?';
    $param[] = $tstatus;
}
$sql .= ' ORDER BY id_pemesanan DESC LIMIT 200';
$data = $db->sql($sql, $param);
?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
        <form method="get" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="page" value="pemesanan">
            <input type="text" class="form-control w-auto" name="tcari" placeholder="Kode / nama / plat" value="<?= e($tcari) ?>">
            <select class="form-select w-auto" name="tstatus">
                <option value="">Semua Status</option>
                <?php foreach ($daftarStatus as $s) { ?>
                    <option value="<?= e($s) ?>" <?= $tstatus === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php } ?>
            </select>
            <button type="submit" name="ccari" class="btn btn-outline-info">Cari</button>
        </form>
        <a href="index.php?page=form-pemesanan" class="btn btn-primary">Pemesanan Langsung</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Paket</th><th>Jadwal</th><th class="text-end">Harga</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $r) { ?>
                <tr>
                    <td><?= e($r['kode_pemesanan']) ?><br><small class="text-secondary"><?= e($r['jenis_pemesanan']) ?></small></td>
                    <td><?= e($r['nama_pelanggan']) ?><br><small class="text-secondary"><?= e($r['no_telepon']) ?></small></td>
                    <td><?= e($r['jenis_kendaraan']) ?><br><small><?= e($r['no_polisi']) ?></small></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= tgl($r['tanggal_kedatangan']) ?> <?= e(substr($r['jam_kedatangan'], 0, 5)) ?></td>
                    <td class="text-end"><?= rupiah($r['harga']) ?></td>
                    <td><?= badge($r['status_pemesanan']) ?></td>
                    <td><?= badge($r['status_pembayaran']) ?></td>
                    <td class="text-nowrap">
                        <a href="index.php?page=form-pemesanan&id=<?= (int)$r['id_pemesanan'] ?>" class="btn btn-sm btn-info">Kelola</a>
                        <?php if ($r['status_pemesanan'] === 'Selesai' && $r['status_pembayaran'] === 'Belum Bayar') { ?>
                            <a href="index.php?page=form-pembayaran&id=<?= (int)$r['id_pemesanan'] ?>" class="btn btn-sm btn-success">Bayar</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$data) { ?><tr><td colspan="9" class="text-center text-secondary">Data tidak ditemukan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-secondary small">Menampilkan maksimal 200 pemesanan terbaru. Gunakan pencarian untuk data lain.</div>
</div>
