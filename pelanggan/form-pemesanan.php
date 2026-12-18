<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$idUser = (int)$_SESSION['id_user'];
$paketAktif = $db->sql('SELECT * FROM paket_layanan WHERE aktif = 1 ORDER BY jenis_kendaraan, harga');
$error = '';

if (isset($_POST['csimpan'])) {
    $nama    = trim($_POST['tnama'] ?? '');
    $telepon = trim($_POST['ttelepon'] ?? '');
    $plat    = strtoupper(trim($_POST['tnopolisi'] ?? ''));
    $paket   = $db->get('paket_layanan', ['id_paket' => (int)($_POST['tpaket'] ?? 0), 'aktif' => 1]);
    $tanggal = $_POST['ttanggal'] ?? '';
    $jam     = $_POST['tjam'] ?? '';

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif ($telepon !== '' && !preg_match('/^[0-9+]{6,20}$/', $telepon)) {
        $error = 'No. telepon hanya berisi angka (6-20 digit).';
    } elseif (!preg_match('/^[A-Z0-9 ]{3,15}$/', $plat)) {
        $error = 'No. polisi tidak valid (3-15 huruf/angka).';
    } elseif (!$paket) {
        $error = 'Pilih paket layanan yang tersedia.';
    } elseif (!valid_format($tanggal, 'Y-m-d') || !valid_format($jam, 'H:i')) {
        $error = 'Tanggal atau jam tidak valid.';
    } elseif (strtotime($tanggal . ' ' . $jam) < time()) {
        $error = 'Jadwal kedatangan tidak boleh sudah lewat.';
    } else {
        $db->insert('pemesanan', [
            'kode_pemesanan'     => kode_pemesanan($db),
            'user_id'            => $idUser,
            'petugas_id'         => null,
            'jenis_pemesanan'    => 'Online',
            'nama_pelanggan'     => $nama,
            'no_telepon'         => $telepon,
            'jenis_kendaraan'    => $paket['jenis_kendaraan'],
            'no_polisi'          => $plat,
            'paket_id'           => $paket['id_paket'],
            'nama_paket'         => $paket['nama_paket'],
            'harga'              => $paket['harga'],
            'tanggal_kedatangan' => $tanggal,
            'jam_kedatangan'     => $jam,
            'status_pemesanan'   => 'Menunggu',
            'status_pembayaran'  => 'Belum Bayar',
        ]);
        flash('success', 'Pemesanan berhasil dikirim. Tunggu konfirmasi petugas dan bayar tunai setelah pencucian selesai.');
        header('Location: index.php?page=riwayat');
        exit;
    }
}

$akun = $db->get('users', ['id_user' => $idUser]);
$v = [
    'nama'    => $_POST['tnama'] ?? $akun['nama'],
    'telepon' => $_POST['ttelepon'] ?? $akun['no_telepon'],
    'paket'   => (int)($_POST['tpaket'] ?? ($_GET['paket'] ?? 0)),
];
?>
<div class="card" style="max-width:720px">
    <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tnama">Nama</label>
                    <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($v['nama']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="ttelepon">No. Telepon</label>
                    <input type="text" class="form-control" id="ttelepon" name="ttelepon" maxlength="20" value="<?= e($v['telepon']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tnopolisi">No. Polisi</label>
                    <input type="text" class="form-control" id="tnopolisi" name="tnopolisi" maxlength="15" required placeholder="Contoh: R 1234 AB" value="<?= e($_POST['tnopolisi'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tpaket">Paket Layanan</label>
                    <select class="form-select" id="tpaket" name="tpaket" required>
                        <option value="">Pilih paket</option>
                        <?php foreach ($paketAktif as $p) { ?>
                            <option value="<?= (int)$p['id_paket'] ?>" <?= $v['paket'] === (int)$p['id_paket'] ? 'selected' : '' ?>>
                                <?= e($p['nama_paket']) ?> (<?= e($p['jenis_kendaraan']) ?>) - <?= rupiah($p['harga']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="ttanggal">Tanggal Kedatangan</label>
                    <input type="date" class="form-control" id="ttanggal" name="ttanggal" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['ttanggal'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tjam">Jam Kedatangan</label>
                    <input type="time" class="form-control" id="tjam" name="tjam" required value="<?= e($_POST['tjam'] ?? '') ?>">
                </div>
            </div>
            <p class="text-secondary small">Pembayaran dilakukan tunai di lokasi setelah kendaraan selesai dicuci.</p>
            <button type="submit" name="csimpan" class="btn btn-primary">Kirim Pemesanan</button>
            <a href="index.php?page=paket" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
