<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$tcari = trim($_GET['tcari'] ?? '');
$data = $db->sql(
    "SELECT u.*, (SELECT COUNT(*) FROM pemesanan WHERE user_id = u.id_user) AS jml_pesan
     FROM users u WHERE u.role = 'pelanggan' AND (u.nama LIKE ? OR u.username LIKE ? OR u.no_telepon LIKE ?)
     ORDER BY u.id_user DESC",
    ['%' . $tcari . '%', '%' . $tcari . '%', '%' . $tcari . '%']
);
?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
        <form method="get" class="d-flex gap-2">
            <input type="hidden" name="page" value="pelanggan">
            <input type="text" class="form-control" name="tcari" placeholder="Cari nama / username / telepon" value="<?= e($tcari) ?>">
            <button type="submit" name="ccari" class="btn btn-outline-info">Cari</button>
        </form>
        <a href="index.php?page=form-pelanggan" class="btn btn-primary">Tambah Pelanggan</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama</th><th>Username</th><th>Telepon</th><th>Terdaftar</th><th>Pemesanan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $r) { ?>
                <tr>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['username']) ?></td>
                    <td><?= e($r['no_telepon']) ?></td>
                    <td><?= tgl($r['dibuat_pada']) ?></td>
                    <td><?= (int)$r['jml_pesan'] ?></td>
                    <td class="text-nowrap">
                        <a href="index.php?page=form-pelanggan&id=<?= (int)$r['id_user'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="post" action="index.php?page=del-pelanggan" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                            <?= csrf_input() ?>
                            <input type="hidden" name="id" value="<?= (int)$r['id_user'] ?>">
                            <button type="submit" name="chapus" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$data) { ?><tr><td colspan="6" class="text-center text-secondary">Data tidak ditemukan.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
</div>
