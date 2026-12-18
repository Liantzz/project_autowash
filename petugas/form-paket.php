<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$paket = null;
if ($id) {
    $paket = $db->get('paket_layanan', ['id_paket' => $id]);
    if (!$paket) {
        flash('danger', 'Paket tidak ditemukan.');
        header('Location: index.php?page=paket');
        exit;
    }
}

$error = '';
if (isset($_POST['csimpan'])) {
    $nama   = trim($_POST['tnama'] ?? '');
    $jenis  = $_POST['tjenis'] ?? '';
    $desk   = trim($_POST['tdeskripsi'] ?? '');
    $harga  = $_POST['tharga'] ?? '';
    $aktif  = isset($_POST['taktif']) ? 1 : 0;

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama paket wajib diisi (maksimal 100 karakter).';
    } elseif (!in_array($jenis, ['Motor', 'Mobil'], true)) {
        $error = 'Jenis kendaraan tidak valid.';
    } elseif (!is_numeric($harga) || $harga <= 0 || $harga > 9999999999) {
        $error = 'Harga harus berupa angka lebih dari 0.';
    } else {
        $data = ['nama_paket' => $nama, 'jenis_kendaraan' => $jenis, 'deskripsi' => $desk, 'harga' => $harga, 'aktif' => $aktif];
        if ($id) {
            $db->save('paket_layanan', $data, ['id_paket' => $id]);
            flash('success', 'Paket berhasil diperbarui.');
        } else {
            $db->insert('paket_layanan', $data);
            flash('success', 'Paket berhasil ditambahkan.');
        }
        header('Location: index.php?page=paket');
        exit;
    }
}

$v = [
    'nama'  => $_POST['tnama'] ?? ($paket['nama_paket'] ?? ''),
    'jenis' => $_POST['tjenis'] ?? ($paket['jenis_kendaraan'] ?? 'Motor'),
    'desk'  => $_POST['tdeskripsi'] ?? ($paket['deskripsi'] ?? ''),
    'harga' => $_POST['tharga'] ?? (isset($paket['harga']) ? (int)$paket['harga'] : ''),
    'aktif' => isset($_POST['csimpan']) ? isset($_POST['taktif']) : ($paket['aktif'] ?? 1),
];
?>
<div class="card" style="max-width:720px">
    <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tnama">Nama Paket</label>
                <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($v['nama']) ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tjenis">Jenis Kendaraan</label>
                    <select class="form-select" id="tjenis" name="tjenis">
                        <option value="Motor" <?= $v['jenis'] === 'Motor' ? 'selected' : '' ?>>Motor</option>
                        <option value="Mobil" <?= $v['jenis'] === 'Mobil' ? 'selected' : '' ?>>Mobil</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tharga">Harga (Rp)</label>
                    <input type="number" class="form-control" id="tharga" name="tharga" min="1" step="1" required value="<?= e($v['harga']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="tdeskripsi">Deskripsi</label>
                <textarea class="form-control" id="tdeskripsi" name="tdeskripsi" rows="3"><?= e($v['desk']) ?></textarea>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="taktif" name="taktif" <?= $v['aktif'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="taktif">Aktif (tampil untuk pelanggan)</label>
            </div>
            <button type="submit" name="csimpan" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=paket" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
