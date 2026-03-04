<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Log Aktivitas</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Pagination logic could be added here, but for simplicity limiting to 50
            $query = "SELECT l.*, u.username FROM log_aktivitas l JOIN users u ON l.user_id = u.id ORDER BY l.waktu DESC LIMIT 50";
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

<?php include 'views/layouts/footer.php'; ?>
