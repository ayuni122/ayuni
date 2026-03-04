<?php
checkAuthOwner();

$mulai = $_GET['mulai'] ?? date('Y-m-d');
$selesai = $_GET['selesai'] ?? date('Y-m-d');

// Build Query
$query = "SELECT t.*, u.username as petugas FROM transaksi t 
          JOIN users u ON t.petugas_id = u.id 
          WHERE DATE(t.jam_masuk) BETWEEN '$mulai' AND '$selesai'";

// Execute
$laporan = query($query);

// Calc Total
$total_pendapatan = 0;
foreach($laporan as $l) {
    if($l['status'] == 'keluar') {
        $total_pendapatan += $l['biaya'];
    }
}

// Include View
include 'views/owner/laporan.php';

function checkAuthOwner() {
    if (!in_array($_SESSION['role'], ['admin', 'owner'])) {
        echo "Akses Ditolak";
        exit;
    }
}
?>
