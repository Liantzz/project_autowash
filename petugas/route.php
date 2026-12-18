<?php
switch ($page) {
    case 'paket':
        $judul = 'Paket Layanan'; $menu = 'paket';
        include 'paket.php';
        break;
    case 'form-paket':
        $judul = isset($_GET['id']) ? 'Ubah Paket' : 'Tambah Paket'; $menu = 'paket';
        include 'form-paket.php';
        break;
    case 'del-paket':
        $menu = 'paket';
        include 'del-paket.php';
        break;
    case 'pelanggan':
        $judul = 'Data Pelanggan'; $menu = 'pelanggan';
        include 'pelanggan.php';
        break;
    case 'form-pelanggan':
        $judul = isset($_GET['id']) ? 'Ubah Pelanggan' : 'Tambah Pelanggan'; $menu = 'pelanggan';
        include 'form-pelanggan.php';
        break;
    case 'del-pelanggan':
        $menu = 'pelanggan';
        include 'del-pelanggan.php';
        break;
    case 'pemesanan':
        $judul = 'Pemesanan'; $menu = 'pemesanan';
        include 'pemesanan.php';
        break;
    case 'form-pemesanan':
        $judul = isset($_GET['id']) ? 'Detail dan Status Pemesanan' : 'Pemesanan Langsung'; $menu = 'pemesanan';
        include 'form-pemesanan.php';
        break;
    case 'pembayaran':
        $judul = 'Pembayaran dan Riwayat Transaksi'; $menu = 'pembayaran';
        include 'pembayaran.php';
        break;
    case 'form-pembayaran':
        $judul = 'Pembayaran Tunai'; $menu = 'pembayaran';
        include 'form-pembayaran.php';
        break;
    case 'bukti-pembayaran':
        $judul = 'Bukti Pembayaran'; $menu = 'pembayaran';
        include 'bukti-pembayaran.php';
        break;
    case 'laporan':
        $judul = 'Laporan Pendapatan'; $menu = 'laporan';
        include 'laporan.php';
        break;
    default:
        $judul = 'Dashboard'; $menu = 'dashboard';
        include 'dashboard.php';
        break;
}
