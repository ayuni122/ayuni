<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Parkir</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background-color: #343a40;
            color: white;
            padding-top: 20px;
            position: fixed;
            width: 250px;
        }
        .sidebar a {
            color: #cfd8dc;
            padding: 15px 25px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center mb-4">E-Parking UKK</h4>
    <?php $role = $_SESSION['role']; ?>
    
    <a href="index.php?action=dashboard" class="<?= !isset($_GET['page']) ? 'active' : '' ?>">
        <i class="fas fa-home me-2"></i> Dashboard
    </a>

    <?php if ($role == 'admin'): ?>
        <a href="index.php?action=users" class="<?= isset($_GET['page']) && $_GET['page'] == 'users' ? 'active' : '' ?>">
            <i class="fas fa-users me-2"></i> Kelola User
        </a>
        <a href="index.php?action=tarif" class="<?= isset($_GET['page']) && $_GET['page'] == 'tarif' ? 'active' : '' ?>">
            <i class="fas fa-money-bill-wave me-2"></i> Tarif Parkir
        </a>
        <a href="index.php?action=area" class="<?= isset($_GET['page']) && $_GET['page'] == 'area' ? 'active' : '' ?>">
            <i class="fas fa-parking me-2"></i> Area Parkir
        </a>
        <a href="index.php?action=log" class="<?= isset($_GET['page']) && $_GET['page'] == 'log' ? 'active' : '' ?>">
            <i class="fas fa-history me-2"></i> Log Aktivitas
        </a>
    <?php endif; ?>

    <?php if ($role == 'petugas'): ?>
        <a href="index.php?action=entry" class="<?= isset($_GET['page']) && $_GET['page'] == 'entry' ? 'active' : '' ?>">
            <i class="fas fa-sign-in-alt me-2"></i> Kendaraan Masuk
        </a>
        <a href="index.php?action=exit" class="<?= isset($_GET['page']) && $_GET['page'] == 'exit' ? 'active' : '' ?>">
            <i class="fas fa-sign-out-alt me-2"></i> Kendaraan Keluar
        </a>
    <?php endif; ?>

    <?php if ($role == 'owner'): ?>
        <a href="index.php?action=laporan" class="<?= isset($_GET['page']) && $_GET['page'] == 'laporan' ? 'active' : '' ?>">
            <i class="fas fa-chart-line me-2"></i> Laporan
        </a>
    <?php endif; ?>

    <a href="index.php?action=logout" class="mt-5 text-danger">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
</div>

<div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Selamat Datang, <strong><?= ucfirst($_SESSION['username']) ?></strong> (<?= ucfirst($role) ?>)</span>
        </div>
    </nav>

    <?php if(isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash']['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="container-fluid">
