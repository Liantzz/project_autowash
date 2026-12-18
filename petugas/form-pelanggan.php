<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$pelanggan = null;
if ($id) {
    $pelanggan = $db->get('users', ['id_user' => $id, 'role' => 'pelanggan']);
    if (!$pelanggan) {
        flash('danger', 'Pelanggan tidak ditemukan.');
        header('Location: index.php?page=pelanggan');
        exit;
    }
}

$error = '';
if (isset($_POST['csimpan'])) {
    $nama     = trim($_POST['tnama'] ?? '');
    $username = trim($_POST['tusername'] ?? '');
    $telepon  = trim($_POST['ttelepon'] ?? '');
    $password = $_POST['tpassword'] ?? '';
    $cek = $db->sql('SELECT id_user FROM users WHERE username = ? AND id_user <> ?', [$username, $id]);

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif (!preg_match('/^[A-Za-z0-9_.]{4,50}$/', $username)) {
        $error = 'Username 4-50 karakter: huruf, angka, titik, atau garis bawah.';
    } elseif ($cek) {
        $error = 'Username sudah digunakan.';
    } elseif ($telepon !== '' && !preg_match('/^[0-9+]{6,20}$/', $telepon)) {
        $error = 'No. telepon hanya berisi angka (6-20 digit).';
    } elseif (!$id && strlen($password) < 8) {
        $error = 'Password pelanggan baru minimal 8 karakter.';
    } elseif ($id && $password !== '' && strlen($password) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } else {
        $data = ['nama' => $nama, 'username' => $username, 'no_telepon' => $telepon];
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        if ($id) {
            $db->save('users', $data, ['id_user' => $id, 'role' => 'pelanggan']);
            flash('success', 'Data pelanggan berhasil diperbarui.');
        } else {
            $data['role'] = 'pelanggan';
            $db->insert('users', $data);
            flash('success', 'Pelanggan berhasil ditambahkan.');
        }
        header('Location: index.php?page=pelanggan');
        exit;
    }
}

$v = [
    'nama'     => $_POST['tnama'] ?? ($pelanggan['nama'] ?? ''),
    'username' => $_POST['tusername'] ?? ($pelanggan['username'] ?? ''),
    'telepon'  => $_POST['ttelepon'] ?? ($pelanggan['no_telepon'] ?? ''),
];
?>
<div class="card" style="max-width:720px">
    <div class="card-body">
        <?php if ($error) { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>
        <form method="post">
            <?= csrf_input() ?>
            <div class="mb-3">
                <label class="form-label" for="tnama">Nama</label>
                <input type="text" class="form-control" id="tnama" name="tnama" maxlength="100" required value="<?= e($v['nama']) ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="tusername">Username</label>
                    <input type="text" class="form-control" id="tusername" name="tusername" maxlength="50" required value="<?= e($v['username']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="ttelepon">No. Telepon</label>
                    <input type="text" class="form-control" id="ttelepon" name="ttelepon" maxlength="20" value="<?= e($v['telepon']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="tpassword"><?= $id ? 'Password Baru (kosongkan jika tidak diganti)' : 'Password (minimal 8 karakter)' ?></label>
                <input type="password" class="form-control" id="tpassword" name="tpassword" <?= $id ? '' : 'required' ?> autocomplete="new-password">
            </div>
            <button type="submit" name="csimpan" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=pelanggan" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
