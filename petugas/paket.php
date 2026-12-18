<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$tcari = trim($_GET['tcari'] ?? '');
$data = $db->sql(
    'SELECT p.*, (SELECT COUNT(*) FROM pemesanan WHERE paket_id = p.id_paket) AS dipakai
     FROM paket_layanan p WHERE p.nama_paket LIKE ? ORDER BY p.jenis_kendaraan, p.harga',
    ['%' . $tcari . '%']
);
?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
        <form method="get" class="d-flex gap-2">
            <input type="hidden" name="page" value="paket">
            <input type="text" class="form-control" name="tcari" placeholder="Cari nama paket" value="<?= e($tcari) ?>">
            <button type="submit" name="ccari" class="btn btn-outline-info">Cari</button>
        </form>
        <a href="index.php?page=form-paket" class="btn btn-primary">Tambah Paket</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama Paket</th><th>Kendaraan</th><th>Deskripsi</th><th class="text-end">Harga</th><th>Status</th><th>Dipakai</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $r) { ?>
                <tr>
                    <td><?= e($r['nama_paket']) ?></td>
                    <td><?= e($r['jenis_kendaraan']) ?></td>
                    <td><?= e($r['deskripsi']) ?></td>
                    <td class="text-end"><?= rupiah($r['harga']) ?></td>
                    <td><?= $r['aktif'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                    <td><?= (int)$r['dipakai'] ?>x</td>
                    <td class="text-nowrap">
                        <a href="index.php?page=form-paket&id=<?= (int)$r['id_paket'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="post" action="index.php?page=del-paket" class="d-inline" onsubmit="return confirm('Hapus paket ini? Paket yang sudah dipakai pemesanan hanya dinonaktifkan.')">
                            <?= csrf_input() ?>
                            <input type="hidden" name="id" value="<?= (int)$r['id_paket'] ?>">
                            <button type="submit" name="chapus" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$data) { ?><tr><td colspan="7" class="text-center text-secondary">Data tidak ditemukan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
