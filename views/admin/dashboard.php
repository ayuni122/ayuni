<?php include 'views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total User</div>
            <div class="card-body">
                <h5 class="card-title">
                    <?php 
                    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
                    $data = mysqli_fetch_assoc($result);
                    echo $data['total'];
                    ?> User
                </h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Parkir Aktif</div>
            <div class="card-body">
                <h5 class="card-title">
                    <?php 
                    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status = 'masuk'");
                    $data = mysqli_fetch_assoc($result);
                    echo $data['total'];
                    ?> Kendaraan
                </h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Total Transaksi Hari Ini</div>
            <div class="card-body">
                <h5 class="card-title">
                    <?php 
                    $today = date('Y-m-d');
                    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(waktu_masuk) = '$today'"); // Fix column name if needed
                    // Checking schema: jam_masuk. Logic needs consistency.
                    // Schema: 'transaksi' has 'jam_masuk'. Updating query.
                    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(jam_masuk) = '$today'");
                    $data = mysqli_fetch_assoc($result);
                    echo $data['total'];
                    ?> Transaksi
                </h5>
            </div>
        </div>
    </div>
     <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Pendapatan Hari Ini</div>
            <div class="card-body">
                <h5 class="card-title">
                    Rp. 
                    <?php 
                    $result = mysqli_query($koneksi, "SELECT SUM(biaya) as total FROM transaksi WHERE DATE(jam_keluar) = '$today'");
                    $data = mysqli_fetch_assoc($result);
                    echo number_format($data['total'] ?? 0, 0, ',', '.');
                    ?>
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">Log Aktivitas Terbaru</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT l.*, u.username FROM log_aktivitas l JOIN users u ON l.user_id = u.id ORDER BY l.waktu DESC LIMIT 5";
                        $logs = query($query);
                        foreach($logs as $log):
                        ?>
                        <tr>
                            <td><?= $log['waktu'] ?></td>
                            <td><?= $log['username'] ?></td>
                            <td><?= $log['aktivitas'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
