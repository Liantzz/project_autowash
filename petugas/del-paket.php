<?php
if (!isset($page)) { header('Location: index.php'); exit; }

if (isset($_POST['chapus'])) {
    $id = (int)($_POST['id'] ?? 0);
    $paket = $db->get('paket_layanan', ['id_paket' => $id]);
    if (!$paket) {
        flash('danger', 'Paket tidak ditemukan.');
    } elseif ($db->get('pemesanan', ['paket_id' => $id])) {
        $db->save('paket_layanan', ['aktif' => 0], ['id_paket' => $id]);
        flash('warning', 'Paket sudah dipakai pemesanan, sehingga hanya dinonaktifkan.');
    } else {
        $db->del('paket_layanan', ['id_paket' => $id]);
        flash('success', 'Paket berhasil dihapus.');
    }
}
header('Location: index.php?page=paket');
exit;
