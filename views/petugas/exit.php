<?php include 'views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Cari Kendaraan</h4>
            </div>
            <div class="card-body">
                <form action="index.php" method="GET">
                    <input type="hidden" name="action" value="exit_process">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Kode Karcis / No. Polisi" name="keyword" value="<?= $_GET['keyword'] ?? '' ?>" required>
                        <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <?php if(isset($transaksi) && $transaksi): 
            $jam_masuk = new DateTime($transaksi['jam_masuk']);
            $jam_keluar = new DateTime(); // Now
            $diff = $jam_masuk->diff($jam_keluar);
            
            $hours = $diff->h;
            if ($diff->i > 0 || $diff->s > 0 || $diff->d > 0) $hours++;
            if ($diff->d > 0) $hours += $diff->d * 24;
            if ($hours == 0) $hours = 1;

            // Get Tarif
            $jenis = $transaksi['jenis_kendaraan'];
            $tarifData = query("SELECT * FROM tarif_parkir WHERE jenis_kendaraan = '$jenis'");
            $tarifPerJam = isset($tarifData[0]) ? $tarifData[0]['tarif_per_jam'] : 2000;
            $total_bayar = $hours * $tarifPerJam;
        ?>
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detail Pembayaran</h4>
            </div>
            <div class="card-body">
                <form action="index.php?action=exit_store" method="POST">
                    <input type="hidden" name="id" value="<?= $transaksi['id'] ?>">
                    
                    <div class="row mb-3">
                        <div class="col-6 fw-bold">Kode Karcis</div>
                        <div class="col-6"><?= $transaksi['kode_karcis'] ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6 fw-bold">Nomor Polisi</div>
                        <div class="col-6"><?= $transaksi['nomor_polisi'] ?></div>
                    </div>
                     <div class="row mb-3">
                        <div class="col-6 fw-bold">Jam Masuk</div>
                        <div class="col-6"><?= $transaksi['jam_masuk'] ?></div>
                    </div>
                     <div class="row mb-3">
                        <div class="col-6 fw-bold">Jam Keluar</div>
                        <div class="col-6"><?= date('Y-m-d H:i:s') ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6 fw-bold">Durasi</div>
                        <div class="col-6"><?= $hours ?> Jam</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6 fw-bold">Total Bayar</div>
                        <div class="col-6 h4 text-danger">Rp. <?= number_format($total_bayar, 0,',','.') ?></div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">Proses Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
        <?php elseif(isset($_GET['keyword'])): ?>
            <div class="alert alert-warning">
                Data tidak ditemukan atau kendaraan sudah keluar.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
