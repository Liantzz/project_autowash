<?php
if (!isset($page)) { header('Location: index.php'); exit; }

if (isset($_POST['chapus'])) {
    $id = (int)($_POST['id'] ?? 0);
    $pelanggan = $db->get('users', ['id_user' => $id, 'role' => 'pelanggan']);
    if (!$pelanggan) {
        flash('danger', 'Pelanggan tidak ditemukan.');
    } elseif ($db->get('pemesanan', ['user_id' => $id])) {
        flash('danger', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat pemesanan.');
    } else {
        $db->del('users', ['id_user' => $id, 'role' => 'pelanggan']);
        flash('success', 'Pelanggan berhasil dihapus.');
    }
}
header('Location: index.php?page=pelanggan');
exit;
