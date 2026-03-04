<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manajemen Area Parkir</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?action=area_create" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-plus"></i> Tambah Area
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Area</th>
                <th>Kapasitas</th>
                <th>Terisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($area as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= $a['nama_area'] ?></td>
                <td><?= $a['kapasitas'] ?></td>
                <td><?= $a['terisi'] ?></td>
                <td>
                    <a href="index.php?action=area_edit&id=<?= $a['id'] ?>" class="btn btn-sm btn-info text-white">Edit</a>
                    <a href="index.php?action=area_delete&id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus area ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'views/layouts/footer.php'; ?>
