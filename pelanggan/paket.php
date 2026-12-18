<?php
if (!isset($page)) { header('Location: index.php'); exit; }

$paket = $db->sql('SELECT * FROM paket_layanan WHERE aktif = 1 ORDER BY jenis_kendaraan, harga');
?>
<div class="row g-3">
    <?php foreach ($paket as $p) { ?>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-secondary align-self-start mb-2"><?= e($p['jenis_kendaraan']) ?></span>
                    <h5><?= e($p['nama_paket']) ?></h5>
                    <p class="text-secondary small flex-grow-1"><?= e($p['deskripsi']) ?></p>
                    <h4 class="text-info"><?= rupiah($p['harga']) ?></h4>
                    <a href="index.php?page=form-pemesanan&paket=<?= (int)$p['id_paket'] ?>" class="btn btn-primary">Pesan Paket Ini</a>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php if (!$paket) { ?><div class="col-12"><div class="alert alert-info">Belum ada paket layanan aktif.</div></div><?php } ?>
</div>
