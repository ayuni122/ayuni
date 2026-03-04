<?php
checkAuthAdmin(); 

$action = $_GET['action'];

switch ($action) {
    case 'tarif':
        $tarif = query("SELECT * FROM tarif_parkir");
        include 'views/admin/tarif/index.php';
        break;
    
    case 'tarif_create':
        include 'views/admin/tarif/create.php';
        break;

    case 'tarif_store':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jenis_kendaraan = mysqli_real_escape_string($koneksi, $_POST['jenis_kendaraan']);
            $tarif = (int)$_POST['tarif_per_jam'];

            $query = "INSERT INTO tarif_parkir (jenis_kendaraan, tarif_per_jam) VALUES ('$jenis_kendaraan', $tarif)";
            
            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Menambah tarif: $jenis_kendaraan");
                setFlash('Tarif berhasil ditambahkan', 'success');
                header("Location: index.php?action=tarif");
            } else {
                setFlash('Gagal menambah tarif: ' . mysqli_error($koneksi), 'danger');
                header("Location: index.php?action=tarif_create");
            }
        }
        break;

    case 'tarif_edit':
        $id = $_GET['id'];
        $data = query("SELECT * FROM tarif_parkir WHERE id = $id")[0];
        include 'views/admin/tarif/edit.php';
        break;

    case 'tarif_update':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $jenis_kendaraan = mysqli_real_escape_string($koneksi, $_POST['jenis_kendaraan']);
            $tarif = (int)$_POST['tarif_per_jam'];
            
            $query = "UPDATE tarif_parkir SET jenis_kendaraan = '$jenis_kendaraan', tarif_per_jam = $tarif WHERE id = $id";
            
            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Update tarif id: $id");
                setFlash('Tarif berhasil diupdate', 'success');
                header("Location: index.php?action=tarif");
            } else {
                setFlash('Gagal update tarif', 'danger');
                header("Location: index.php?action=tarif_edit&id=$id");
            }
        }
        break;

    case 'tarif_delete':
        $id = $_GET['id'];
        if (mysqli_query($koneksi, "DELETE FROM tarif_parkir WHERE id = $id")) {
            logActivity($_SESSION['user_id'], "Menghapus tarif id: $id");
            setFlash('Tarif berhasil dihapus', 'success');
        } else {
            setFlash('Gagal menghapus tarif', 'danger');
        }
        header("Location: index.php?action=tarif");
        break;
}

function checkAuthAdmin() {
    if ($_SESSION['role'] != 'admin') {
        echo "Akses Ditolak";
        exit;
    }
}
?>
