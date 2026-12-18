# project_autowash
Berkas tugas akhir matakuliah pemrograman web

AUTOWASH - Sistem Pemesanan Layanan Cuci Kendaraan

AKUN
- Petugas
username : petugas1
password : petugas123

- Pelanggan
username : pelanggan1
password : pelanggan123

ALUR PENGGUNAAN
1. Pelanggan login (atau daftar), buka Paket Layanan, lalu Buat Pemesanan:
   isi no. polisi, paket, tanggal dan jam kedatangan. Status awal: Menunggu.
2. Petugas membuka menu Pemesanan, klik Kelola, ubah status:
   Menunggu -> Dikonfirmasi -> Diproses -> Selesai.
   Pembatalan hanya boleh sebelum status Diproses dan wajib memakai alasan.
   Pelanggan juga dapat membatalkan sendiri pesanan berstatus Menunggu atau Dikonfirmasi.
3. Setelah status Selesai, petugas membuka menu Pembayaran dan klik Catat Pembayaran.
   Isi uang yang diterima; sistem menghitung kembalian, mencatat pembayaran Tunai, lalu
   menampilkan Bukti Pembayaran (bisa dicetak). Satu pemesanan hanya bisa dibayar satu kali.
4. Pelanggan melihat status Selesai dan Lunas pada menu Status dan Riwayat. Klik kode
   pemesanan untuk melihat detailnya.
5. Petugas melihat Riwayat Transaksi di menu Pembayaran dan Laporan Pendapatan
   (ringkasan, per hari, per paket) di menu Laporan Pendapatan.
Pelanggan yang datang langsung dicatat petugas lewat tombol Pemesanan Langsung.
