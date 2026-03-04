<?php include 'views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card text-center mb-4">
            <div class="card-body">
                <h3 class="card-title"><i class="fas fa-car fa-3x text-primary mb-3"></i></h3>
                <h4>Kendaraan Masuk</h4>
                <p class="card-text">Input data kendaraan yang baru masuk parkir.</p>
                <a href="index.php?action=entry" class="btn btn-primary btn-lg">Input Masuk</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center mb-4">
            <div class="card-body">
                <h3 class="card-title"><i class="fas fa-receipt fa-3x text-success mb-3"></i></h3>
                <h4>Kendaraan Keluar</h4>
                <p class="card-text">Proses pembayaran dan kendaraan keluar.</p>
                <a href="index.php?action=exit" class="btn btn-success btn-lg">Proses Keluar</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">Kendaraan Parkir Saat Ini (Terbaru)</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Jam Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Only show active parking
                        $query = "SELECT * FROM transaksi WHERE status = 'masuk' ORDER BY jam_masuk DESC LIMIT 10";
                        $data = query($query);
                        if(empty($data)): ?>
                            <tr><td colspan="5" class="text-center">Belum ada kendaraan parkir.</td></tr>
                        <?php else: 
                            foreach($data as $row):
                        ?>
                        <tr>
                            <td><?= $row['kode_karcis'] ?></td>
                            <td><?= $row['nomor_polisi'] ?></td>
                            <td><?= $row['jenis_kendaraan'] ?></td>
                            <td><?= $row['jam_masuk'] ?></td>
                            <td><span class="badge bg-warning text-dark"><?= ucfirst($row['status']) ?></span></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
