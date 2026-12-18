<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$pesan = $db->get('pemesanan', ['id_pemesanan' => $id]);
if (!$pesan) {
    flash('danger', 'Pemesanan tidak ditemukan.');
    header('Location: index.php?page=pembayaran');
    exit;
}
if ($pesan['status_pemesanan'] !== 'Selesai' || $pesan['status_pembayaran'] !== 'Belum Bayar' || $db->get('pembayaran', ['pemesanan_id' => $id])) {
    flash('danger', 'Pemesanan ini tidak dapat dibayar (belum selesai, dibatalkan, atau sudah lunas).');
    header('Location: index.php?page=pembayaran');
    exit;
}

$error = '';
if (isset($_POST['cbayar'])) {
    $diterima = $_POST['tditerima'] ?? '';
    if (!is_numeric($diterima) || $diterima < $pesan['harga']) {
        $error = 'Uang yang diterima harus berupa angka dan minimal sebesar total tagihan.';
    } else {
        try {
            $db->begin();
            $sukses = false;
            $kini = $db->sql('SELECT * FROM pemesanan WHERE id_pemesanan = ? FOR UPDATE', [$id])[0];
            if ($kini['status_pemesanan'] !== 'Selesai' || $kini['status_pembayaran'] !== 'Belum Bayar' || $db->get('pembayaran', ['pemesanan_id' => $id])) {
                $db->rollback();
                flash('danger', 'Pembayaran ditolak: pemesanan sudah dibayar atau statusnya berubah.');
            } else {
                $db->insert('pembayaran', [
                    'pemesanan_id' => $id,
                    'petugas_id'   => (int)$_SESSION['id_user'],
                    'metode'       => 'Tunai',
                    'jumlah'       => $kini['harga'],
                ]);
                $db->save('pemesanan', ['status_pembayaran' => 'Lunas'], ['id_pemesanan' => $id]);
                $db->commit();
                $sukses = true;
                flash('success', 'Pembayaran tunai ' . $kini['kode_pemesanan'] . ' sebesar ' . rupiah($kini['harga']) . ' tercatat. Kembalian: ' . rupiah($diterima - $kini['harga']) . '.');
            }
            header('Location: index.php?page=' . ($sukses ? 'bukti-pembayaran&id=' . $id : 'pembayaran'));
            exit;
        } catch (Exception $ex) {
            $db->rollback();
            $error = 'Pembayaran gagal dicatat. Coba lagi.';
        }
    }
}
?>
<div class="card" style="max-width:640px">
    <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <dl class="row">
            <dt class="col-sm-4">Kode</dt><dd class="col-sm-8"><?= e($pesan['kode_pemesanan']) ?></dd>
            <dt class="col-sm-4">Pelanggan</dt><dd class="col-sm-8"><?= e($pesan['nama_pelanggan']) ?></dd>
            <dt class="col-sm-4">Kendaraan</dt><dd class="col-sm-8"><?= e($pesan['jenis_kendaraan']) ?> - <?= e($pesan['no_polisi']) ?></dd>
            <dt class="col-sm-4">Paket</dt><dd class="col-sm-8"><?= e($pesan['nama_paket']) ?></dd>
            <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">Tunai</dd>
            <dt class="col-sm-4">Total Tagihan</dt><dd class="col-sm-8 fs-4 text-info"><?= rupiah($pesan['harga']) ?></dd>
        </dl>
        <form method="post" onsubmit="return confirm('Catat pembayaran tunai ini? Tindakan tidak dapat dibatalkan.')">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tditerima">Uang Diterima (Rp)</label>
                <input type="number" class="form-control" id="tditerima" name="tditerima" min="<?= (int)$pesan['harga'] ?>" step="500" required value="<?= e($_POST['tditerima'] ?? (int)$pesan['harga']) ?>">
            </div>
            <button type="submit" name="cbayar" class="btn btn-success">Catat Pembayaran Tunai</button>
            <a href="index.php?page=pembayaran" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
