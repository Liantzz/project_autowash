<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$idUser = (int)$_SESSION['id_user'];
$akun = $db->get('users', ['id_user' => $idUser]);
$error = '';

if (isset($_POST['csimpan'])) {
    $nama     = trim($_POST['tnama'] ?? '');
    $telepon  = trim($_POST['ttelepon'] ?? '');
    $lama     = $_POST['tlama'] ?? '';
    $baru     = $_POST['tbaru'] ?? '';
    $ulang    = $_POST['tulang'] ?? '';

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif ($telepon !== '' && !preg_match('/^[0-9+]{6,20}$/', $telepon)) {
        $error = 'No. telepon hanya berisi angka (6-20 digit).';
    } elseif ($baru !== '' && !password_verify($lama, $akun['password'])) {
        $error = 'Password lama salah.';
    } elseif ($baru !== '' && strlen($baru) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif ($baru !== $ulang) {
        $error = 'Konfirmasi password baru tidak sama.';
    } else {
        $data = ['nama' => $nama, 'no_telepon' => $telepon];
        if ($baru !== '') {
            $data['password'] = password_hash($baru, PASSWORD_DEFAULT);
        }
        $db->save('users', $data, ['id_user' => $idUser]);
        flash('success', 'Profil berhasil diperbarui.');
        header('Location: index.php?page=profil');
        exit;
    }
}

$v = [
    'nama'    => $_POST['tnama'] ?? $akun['nama'],
    'telepon' => $_POST['ttelepon'] ?? $akun['no_telepon'],
];
?>
<div class="card" style="max-width:640px">
    <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tusername">Username</label>
                <input type="text" class="form-control" id="tusername" value="<?= e($akun['username']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label" for="tnama">Nama</label>
                <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($v['nama']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="ttelepon">No. Telepon</label>
                <input type="text" class="form-control" id="ttelepon" name="ttelepon" maxlength="20" value="<?= e($v['telepon']) ?>">
            </div>
            <hr>
            <p class="text-secondary small">Isi bagian ini hanya jika ingin mengganti password.</p>
            <div class="mb-3">
                <label class="form-label" for="tlama">Password Lama</label>
                <input type="password" class="form-control" id="tlama" name="tlama" autocomplete="current-password">
            </div>
            <div class="mb-3">
                <label class="form-label" for="tbaru">Password Baru (minimal 8 karakter)</label>
                <input type="password" class="form-control" id="tbaru" name="tbaru" autocomplete="new-password">
            </div>
            <div class="mb-3">
                <label class="form-label" for="tulang">Ulangi Password Baru</label>
                <input type="password" class="form-control" id="tulang" name="tulang" autocomplete="new-password">
            </div>
            <button type="submit" name="csimpan" class="btn btn-primary">Simpan Profil</button>
        </form>
    </div>
</div>
