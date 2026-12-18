<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$idUser = (int)$_SESSION['id_user'];

if (isset($_POST['cbatal'])) {
    $id = (int)($_POST['id'] ?? 0);
    try {
        $db->begin();
        $baris = $db->sql('SELECT status_pemesanan FROM pemesanan WHERE id_pemesanan = ? AND user_id = ? FOR UPDATE', [$id, $idUser]);
        if ($baris && in_array($baris[0]['status_pemesanan'], ['Menunggu', 'Dikonfirmasi'], true)) {
            $db->save('pemesanan', ['status_pemesanan' => 'Dibatalkan', 'alasan_pembatalan' => 'Dibatalkan oleh pelanggan'], ['id_pemesanan' => $id, 'user_id' => $idUser]);
            $db->commit();
            flash('success', 'Pemesanan berhasil dibatalkan.');
        } else {
            $db->rollback();
            flash('danger', 'Pemesanan tidak dapat dibatalkan (tidak ditemukan atau sudah diproses).');
        }
    } catch (Exception $ex) {
        $db->rollback();
        flash('danger', 'Pembatalan gagal. Coba lagi.');
    }
    header('Location: index.php?page=riwayat');
    exit;
}

$daftarStatus = ['Menunggu', 'Dikonfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];
$tcari   = trim($_GET['tcari'] ?? '');
$tstatus = $_GET['tstatus'] ?? '';
$sql = 'SELECT p.*, b.tanggal_bayar FROM pemesanan p LEFT JOIN pembayaran b ON b.pemesanan_id = p.id_pemesanan
        WHERE p.user_id = ? AND (p.kode_pemesanan LIKE ? OR p.no_polisi LIKE ?)';
$param = [$idUser, '%' . $tcari . '%', '%' . $tcari . '%'];
if (in_array($tstatus, $daftarStatus, true)) {
    $sql .= ' AND p.status_pemesanan = ?';
    $param[] = $tstatus;
}
$data = $db->sql($sql . ' ORDER BY p.id_pemesanan DESC', $param);
?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
        <form method="get" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="page" value="riwayat">
            <input type="text" class="form-control w-auto" name="tcari" placeholder="Kode / plat" value="<?= e($tcari) ?>">
            <select class="form-select w-auto" name="tstatus">
                <option value="">Semua Status</option>
                <?php foreach ($daftarStatus as $s) { ?>
                    <option value="<?= e($s) ?>" <?= $tstatus === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php } ?>
            </select>
            <button type="submit" name="ccari" class="btn btn-outline-info">Cari</button>
        </form>
        <a href="index.php?page=form-pemesanan" class="btn btn-primary">Buat Pemesanan</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Kendaraan</th><th>Paket</th><th>Jadwal</th><th class="text-end">Harga</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $r) { ?>
                <tr>
                    <td><a href="index.php?page=detail-pemesanan&id=<?= (int)$r['id_pemesanan'] ?>"><?= e($r['kode_pemesanan']) ?></a></td>
                    <td><?= e($r['jenis_kendaraan']) ?><br><small><?= e($r['no_polisi']) ?></small></td>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= tgl($r['tanggal_kedatangan']) ?> <?= e(substr($r['jam_kedatangan'], 0, 5)) ?></td>
                    <td class="text-end"><?= rupiah($r['harga']) ?></td>
                    <td><?= badge($r['status_pemesanan']) ?>
                        <?php if ($r['alasan_pembatalan']) { ?><br><small class="text-secondary"><?= e($r['alasan_pembatalan']) ?></small><?php } ?>
                    </td>
                    <td><?= badge($r['status_pembayaran']) ?>
                        <?php if ($r['tanggal_bayar']) { ?><br><small class="text-secondary"><?= e(date('d/m/Y H:i', strtotime($r['tanggal_bayar']))) ?></small><?php } ?>
                    </td>
                    <td>
                        <?php if (in_array($r['status_pemesanan'], ['Menunggu', 'Dikonfirmasi'], true)) { ?>
                            <form method="post" onsubmit="return confirm('Batalkan pemesanan ini?')">
                                <?= csrf_input() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id_pemesanan'] ?>">
                                <button type="submit" name="cbatal" class="btn btn-sm btn-danger">Batalkan</button>
                            </form>
                        <?php } elseif ($r['status_pemesanan'] === 'Selesai' && $r['status_pembayaran'] === 'Belum Bayar') { ?>
                            <small class="text-warning">Bayar tunai ke petugas</small>
                        <?php } else { ?>-<?php } ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$data) { ?><tr><td colspan="8" class="text-center text-secondary">Belum ada pemesanan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
