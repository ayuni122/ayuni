<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Laporan Transaksi Parkir</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
    </div>
</div>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form action="index.php" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="laporan">
            <div class="col-auto">
                <label for="mulai" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="mulai" name="mulai" value="<?= $mulai ?>">
            </div>
            <div class="col-auto">
                <label for="selesai" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="selesai" name="selesai" value="<?= $selesai ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Karcis</th>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Petugas</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($laporan as $row): 
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['kode_karcis'] ?></td>
                <td><?= $row['nomor_polisi'] ?></td>
                <td><?= $row['jenis_kendaraan'] ?></td>
                <td><?= $row['jam_masuk'] ?></td>
                <td><?= $row['jam_keluar'] ?></td>
                <td><?= $row['petugas'] ?></td>
                <td class="text-end">Rp. <?= number_format($row['biaya'], 0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="fw-bold table-active">
                <td colspan="7" class="text-center">Total Pendapatan</td>
                <td class="text-end">Rp. <?= number_format($total_pendapatan, 0,',','.') ?></td>
            </tr>
        </tbody>
    </table>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    .sidebar {
        display: none !important;
    }
    .content {
        margin-left: 0 !important;
    }
}
</style>

<?php include 'views/layouts/footer.php'; ?>
