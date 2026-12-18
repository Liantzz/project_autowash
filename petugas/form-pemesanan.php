<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$alur = [
    'Menunggu'     => ['Dikonfirmasi', 'Dibatalkan'],
    'Dikonfirmasi' => ['Diproses', 'Dibatalkan'],
    'Diproses'     => ['Selesai'],
    'Selesai'      => [],
    'Dibatalkan'   => [],
];
$idPetugas = (int)$_SESSION['id_user'];
$id = (int)($_GET['id'] ?? 0);
$error = '';

if ($id) {
    $pesan = $db->get('pemesanan', ['id_pemesanan' => $id]);
    if (!$pesan) {
        flash('danger', 'Pemesanan tidak ditemukan.');
        header('Location: index.php?page=pemesanan');
        exit;
    }

    if (isset($_POST['cstatus'])) {
        $baru   = $_POST['tstatus'] ?? '';
        $alasan = trim($_POST['talasan'] ?? '');
        try {
            $db->begin();
            $kini = $db->sql('SELECT status_pemesanan FROM pemesanan WHERE id_pemesanan = ? FOR UPDATE', [$id])[0];
            if (!in_array($baru, $alur[$kini['status_pemesanan']], true)) {
                $error = 'Perubahan status tidak diizinkan dari status saat ini.';
                $db->rollback();
            } elseif ($baru === 'Dibatalkan' && ($alasan === '' || strlen($alasan) > 255)) {
                $error = 'Alasan pembatalan wajib diisi (maksimal 255 karakter).';
                $db->rollback();
            } else {
                $db->save('pemesanan', [
                    'status_pemesanan'  => $baru,
                    'petugas_id'        => $idPetugas,
                    'alasan_pembatalan' => $baru === 'Dibatalkan' ? $alasan : null,
                ], ['id_pemesanan' => $id]);
                $db->commit();
                flash('success', 'Status pemesanan diubah menjadi ' . $baru . '.' . ($baru === 'Selesai' ? ' Lanjutkan dengan mencatat pembayaran tunai.' : ''));
                header('Location: index.php?page=form-pemesanan&id=' . $id);
                exit;
            }
        } catch (Exception $ex) {
            $db->rollback();
            $error = 'Status gagal diubah. Coba lagi.';
        }
        $pesan = $db->get('pemesanan', ['id_pemesanan' => $id]);
    }

    $petugas = $pesan['petugas_id'] ? $db->get('users', ['id_user' => $pesan['petugas_id']]) : null;
    $bayar = $db->get('pembayaran', ['pemesanan_id' => $id]);
    $pilihan = $alur[$pesan['status_pemesanan']];
    ?>
    <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0"><?= e($pesan['kode_pemesanan']) ?></h5></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Jenis Pemesanan</dt><dd class="col-sm-8"><?= e($pesan['jenis_pemesanan']) ?></dd>
                        <dt class="col-sm-4">Pelanggan</dt><dd class="col-sm-8"><?= e($pesan['nama_pelanggan']) ?> (<?= e($pesan['no_telepon'] ?: '-') ?>)</dd>
                        <dt class="col-sm-4">Kendaraan</dt><dd class="col-sm-8"><?= e($pesan['jenis_kendaraan']) ?> - <?= e($pesan['no_polisi']) ?></dd>
                        <dt class="col-sm-4">Paket</dt><dd class="col-sm-8"><?= e($pesan['nama_paket']) ?></dd>
                        <dt class="col-sm-4">Harga</dt><dd class="col-sm-8"><?= rupiah($pesan['harga']) ?></dd>
                        <dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8"><?= tgl($pesan['tanggal_kedatangan']) ?> <?= e(substr($pesan['jam_kedatangan'], 0, 5)) ?></dd>
                        <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><?= badge($pesan['status_pemesanan']) ?></dd>
                        <dt class="col-sm-4">Pembayaran</dt>
                        <dd class="col-sm-8"><?= badge($pesan['status_pembayaran']) ?>
                            <?php if ($bayar) { ?><small class="text-secondary"> Tunai, <?= e(date('d/m/Y H:i', strtotime($bayar['tanggal_bayar']))) ?></small><?php } ?>
                        </dd>
                        <?php if ($pesan['alasan_pembatalan']) { ?>
                            <dt class="col-sm-4">Alasan Batal</dt><dd class="col-sm-8"><?= e($pesan['alasan_pembatalan']) ?></dd>
                        <?php } ?>
                        <dt class="col-sm-4">Petugas Terakhir</dt><dd class="col-sm-8"><?= e($petugas['nama'] ?? '-') ?></dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Ubah Status Pencucian</h5></div>
                <div class="card-body">
                    <?php if ($pilihan) { ?>
                        <form method="post">
                            <?= csrf_input() ?>
                            <div class="mb-3">
                                <label class="form-label" for="tstatus">Status Baru</label>
                                <select class="form-select" id="tstatus" name="tstatus" required>
                                    <option value="">Pilih status</option>
                                    <?php foreach ($pilihan as $s) { ?><option value="<?= e($s) ?>"><?= e($s) ?></option><?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="talasan">Alasan (wajib jika dibatalkan)</label>
                                <input type="text" class="form-control" id="talasan" name="talasan" maxlength="255">
                            </div>
                            <button type="submit" name="cstatus" class="btn btn-primary">Simpan Status</button>
                        </form>
                    <?php } else { ?>
                        <p class="mb-0 text-secondary">Status sudah final, tidak dapat diubah lagi.</p>
                    <?php } ?>
                    <?php if ($bayar) { ?>
                        <a href="index.php?page=bukti-pembayaran&id=<?= $id ?>" class="btn btn-outline-info mt-3">Lihat Bukti Pembayaran</a>
                    <?php } ?>
                    <?php if ($pesan['status_pemesanan'] === 'Selesai' && $pesan['status_pembayaran'] === 'Belum Bayar') { ?>
                        <a href="index.php?page=form-pembayaran&id=<?= $id ?>" class="btn btn-success mt-3">Catat Pembayaran Tunai</a>
                    <?php } ?>
                </div>
            </div>
            <a href="index.php?page=pemesanan" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
    <?php
} else {
    $paketAktif = $db->sql('SELECT * FROM paket_layanan WHERE aktif = 1 ORDER BY jenis_kendaraan, harga');

    if (isset($_POST['csimpan'])) {
        $nama    = trim($_POST['tnama'] ?? '');
        $telepon = trim($_POST['ttelepon'] ?? '');
        $plat    = strtoupper(trim($_POST['tnopolisi'] ?? ''));
        $paket   = $db->get('paket_layanan', ['id_paket' => (int)($_POST['tpaket'] ?? 0), 'aktif' => 1]);
        $tanggal = $_POST['ttanggal'] ?? '';
        $jam     = $_POST['tjam'] ?? '';

        if ($nama === '' || strlen($nama) > 100) {
            $error = 'Nama pelanggan wajib diisi (maksimal 100 karakter).';
        } elseif ($telepon !== '' && !preg_match('/^[0-9+]{6,20}$/', $telepon)) {
            $error = 'No. telepon hanya berisi angka (6-20 digit).';
        } elseif (!preg_match('/^[A-Z0-9 ]{3,15}$/', $plat)) {
            $error = 'No. polisi tidak valid (3-15 huruf/angka).';
        } elseif (!$paket) {
            $error = 'Pilih paket layanan yang aktif.';
        } elseif (!valid_format($tanggal, 'Y-m-d') || $tanggal < date('Y-m-d')) {
            $error = 'Tanggal tidak valid atau sudah lewat.';
        } elseif (!valid_format($jam, 'H:i')) {
            $error = 'Jam tidak valid.';
        } else {
            $db->insert('pemesanan', [
                'kode_pemesanan'     => kode_pemesanan($db),
                'user_id'            => null,
                'petugas_id'         => $idPetugas,
                'jenis_pemesanan'    => 'Langsung',
                'nama_pelanggan'     => $nama,
                'no_telepon'         => $telepon,
                'jenis_kendaraan'    => $paket['jenis_kendaraan'],
                'no_polisi'          => $plat,
                'paket_id'           => $paket['id_paket'],
                'nama_paket'         => $paket['nama_paket'],
                'harga'              => $paket['harga'],
                'tanggal_kedatangan' => $tanggal,
                'jam_kedatangan'     => $jam,
                'status_pemesanan'   => 'Dikonfirmasi',
                'status_pembayaran'  => 'Belum Bayar',
            ]);
            flash('success', 'Pemesanan langsung berhasil dicatat dengan status Dikonfirmasi.');
            header('Location: index.php?page=pemesanan');
            exit;
        }
    }
    ?>
    <div class="card" style="max-width:720px">
        <div class="card-body">
            <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
            <form method="post">
                <?= csrf_input() ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tnama">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($_POST['tnama'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="ttelepon">No. Telepon</label>
                        <input type="text" class="form-control" id="ttelepon" name="ttelepon" maxlength="20" value="<?= e($_POST['ttelepon'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tnopolisi">No. Polisi</label>
                        <input type="text" class="form-control" id="tnopolisi" name="tnopolisi" maxlength="15" required placeholder="Contoh: R 1234 AB" value="<?= e($_POST['tnopolisi'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tpaket">Paket</label>
                        <select class="form-select" id="tpaket" name="tpaket" required>
                            <option value="">Pilih paket</option>
                            <?php foreach ($paketAktif as $p) { ?>
                                <option value="<?= (int)$p['id_paket'] ?>" <?= (int)($_POST['tpaket'] ?? 0) === (int)$p['id_paket'] ? 'selected' : '' ?>>
                                    <?= e($p['nama_paket']) ?> - <?= rupiah($p['harga']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="ttanggal">Tanggal</label>
                        <input type="date" class="form-control" id="ttanggal" name="ttanggal" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['ttanggal'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tjam">Jam</label>
                        <input type="time" class="form-control" id="tjam" name="tjam" required value="<?= e($_POST['tjam'] ?? date('H:i')) ?>">
                    </div>
                </div>
                <button type="submit" name="csimpan" class="btn btn-primary">Simpan Pemesanan</button>
                <a href="index.php?page=pemesanan" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
    <?php
}
