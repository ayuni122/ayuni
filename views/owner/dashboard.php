<?php include 'views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h4>Selamat Datang, Owner!</h4>
            <p>Anda dapat melihat laporan transaksi parkir di menu Laporan.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Pendapatan (Semua Waktu)</div>
            <div class="card-body">
                <h3 class="card-title">
                    Rp. 
                    <?php 
                    $result = mysqli_query($koneksi, "SELECT SUM(biaya) as total FROM transaksi");
                    $data = mysqli_fetch_assoc($result);
                    echo number_format($data['total'] ?? 0, 0, ',', '.');
                    ?>
                </h3>
            </div>
        </div>
    </div>
     <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Transaksi</div>
            <div class="card-body">
                <h3 class="card-title">
                    <?php 
                    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi");
                    $data = mysqli_fetch_assoc($result);
                    echo number_format($data['total'] ?? 0, 0, ',', '.');
                    ?> Transaksi
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Grafik Pendapatan 7 Hari Terakhir</span>
                <a href="index.php?action=laporan" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
            <div class="card-body">
                <!-- Placeholder for Chart or Simple Table -->
                <p class="text-muted text-center">Silahkan buka menu Laporan untuk detail lebih lengkap.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
