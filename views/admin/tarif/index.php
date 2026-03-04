<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manajemen Tarif Parkir</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?action=tarif_create" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-plus"></i> Tambah Tarif
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Jenis Kendaraan</th>
                <th>Tarif Per Jam (Rp)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tarif as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= $t['jenis_kendaraan'] ?></td>
                <td>Rp. <?= number_format($t['tarif_per_jam'], 0, ',', '.') ?></td>
                <td>
                    <a href="index.php?action=tarif_edit&id=<?= $t['id'] ?>" class="btn btn-sm btn-info text-white">Edit</a>
                    <a href="index.php?action=tarif_delete&id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tarif ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'views/layouts/footer.php'; ?>
