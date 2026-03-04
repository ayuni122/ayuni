<?php include 'views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Input Kendaraan Masuk</h4>
            </div>
            <div class="card-body">
                
                <?php if(isset($_SESSION['last_karcis'])): ?>
                    <div class="alert alert-success">
                        <h5>Berhasil!</h5>
                        <p>Kode Karcis: <strong><?= $_SESSION['last_karcis'] ?></strong></p>
                        <a href="#" class="btn btn-sm btn-outline-success" onclick="window.print()">Cetak Karcis</a>
                    </div>
                    <?php unset($_SESSION['last_karcis']); ?>
                <?php endif; ?>

                <form action="index.php?action=entry_store" method="POST">
                    <div class="mb-3">
                        <label for="nomor_polisi" class="form-label">Nomor Polisi</label>
                        <input type="text" class="form-control form-control-lg" id="nomor_polisi" name="nomor_polisi" placeholder="Contoh: B 1234 AB" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                        <select class="form-select form-select-lg" id="jenis_kendaraan" name="jenis_kendaraan" required>
                            <?php foreach ($tarif as $t): ?>
                                <option value="<?= $t['jenis_kendaraan'] ?>"><?= $t['jenis_kendaraan'] ?> (Rp. <?= number_format($t['tarif_per_jam'], 0,',','.') ?>/jam)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Simpan & Cetak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
