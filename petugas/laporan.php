<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$dari = $_GET['tdari'] ?? date('Y-m-01');
$ke   = $_GET['tke'] ?? date('Y-m-d');
if (!valid_format($dari, 'Y-m-d') || !valid_format($ke, 'Y-m-d') || $dari > $ke) {
    $dari = date('Y-m-01');
    $ke   = date('Y-m-d');
}
$batas = date('Y-m-d', strtotime($ke . ' +1 day'));
$rentang = [$dari, $batas];

$ringkas = $db->sql('SELECT COUNT(*) AS jml, COALESCE(SUM(jumlah), 0) AS total FROM pembayaran WHERE tanggal_bayar >= ? AND tanggal_bayar < ?', $rentang)[0];
$perHari = $db->sql('SELECT DATE(tanggal_bayar) AS hari, COUNT(*) AS jml, SUM(jumlah) AS total FROM pembayaran
                     WHERE tanggal_bayar >= ? AND tanggal_bayar < ? GROUP BY DATE(tanggal_bayar) ORDER BY hari DESC', $rentang);
$perPaket = $db->sql('SELECT p.nama_paket, COUNT(*) AS jml, SUM(b.jumlah) AS total FROM pembayaran b
                      JOIN pemesanan p ON p.id_pemesanan = b.pemesanan_id
                      WHERE b.tanggal_bayar >= ? AND b.tanggal_bayar < ? GROUP BY p.nama_paket ORDER BY total DESC', $rentang);
$rata = $ringkas['jml'] ? $ringkas['total'] / $ringkas['jml'] : 0;
?>
<div class="card">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="laporan">
            <div class="col-md-3"><label class="form-label" for="tdari">Dari Tanggal</label><input type="date" class="form-control" id="tdari" name="tdari" value="<?= e($dari) ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="tke">Sampai Tanggal</label><input type="date" class="form-control" id="tke" name="tke" value="<?= e($ke) ?>" required></div>
            <div class="col-md-2"><button type="submit" name="ctampil" class="btn btn-primary w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4"><div class="info-box"><div class="info-box-content"><span class="info-box-text">Total Pendapatan</span><span class="info-box-number"><?= rupiah($ringkas['total']) ?></span></div></div></div>
    <div class="col-md-4"><div class="info-box"><div class="info-box-content"><span class="info-box-text">Jumlah Transaksi</span><span class="info-box-number"><?= (int)$ringkas['jml'] ?></span></div></div></div>
    <div class="col-md-4"><div class="info-box"><div class="info-box-content"><span class="info-box-text">Rata-rata per Transaksi</span><span class="info-box-number"><?= rupiah($rata) ?></span></div></div></div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Pendapatan per Hari</h5></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($perHari as $r) { ?>
                        <tr><td><?= tgl($r['hari']) ?></td><td><?= (int)$r['jml'] ?></td><td class="text-end"><?= rupiah($r['total']) ?></td></tr>
                    <?php } ?>
                    <?php if (!$perHari) { ?><tr><td colspan="3" class="text-center text-secondary">Tidak ada transaksi pada rentang ini.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Pendapatan per Paket</h5></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Paket</th><th>Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($perPaket as $r) { ?>
                        <tr><td><?= e($r['nama_paket']) ?></td><td><?= (int)$r['jml'] ?></td><td class="text-end"><?= rupiah($r['total']) ?></td></tr>
                    <?php } ?>
                    <?php if (!$perPaket) { ?><tr><td colspan="3" class="text-center text-secondary">Tidak ada transaksi pada rentang ini.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
