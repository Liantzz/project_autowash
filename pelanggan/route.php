<?php
switch ($page) {
    case 'paket':
        $judul = 'Paket Layanan'; $menu = 'paket';
        include 'paket.php';
        break;
    case 'form-pemesanan':
        $judul = 'Buat Pemesanan'; $menu = 'form-pemesanan';
        include 'form-pemesanan.php';
        break;
    case 'riwayat':
        $judul = 'Status dan Riwayat Pemesanan'; $menu = 'riwayat';
        include 'riwayat.php';
        break;
    case 'detail-pemesanan':
        $judul = 'Detail Pemesanan'; $menu = 'riwayat';
        include 'detail-pemesanan.php';
        break;
    case 'profil':
        $judul = 'Profil Saya'; $menu = 'profil';
        include 'profil.php';
        break;
    default:
        $judul = 'Dashboard'; $menu = 'dashboard';
        include 'dashboard.php';
        break;
}
