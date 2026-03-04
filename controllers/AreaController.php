<?php
checkAuthAdmin(); 

$action = $_GET['action'];

switch ($action) {
    case 'area':
        $area = query("SELECT * FROM area_parkir");
        include 'views/admin/area/index.php';
        break;
    
    case 'area_create':
        include 'views/admin/area/create.php';
        break;

    case 'area_store':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_area = mysqli_real_escape_string($koneksi, $_POST['nama_area']);
            $kapasitas = (int)$_POST['kapasitas'];

            $query = "INSERT INTO area_parkir (nama_area, kapasitas) VALUES ('$nama_area', $kapasitas)";
            
            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Menambah area: $nama_area");
                setFlash('Area berhasil ditambahkan', 'success');
                header("Location: index.php?action=area");
            } else {
                setFlash('Gagal menambah area: ' . mysqli_error($koneksi), 'danger');
                header("Location: index.php?action=area_create");
            }
        }
        break;

    case 'area_edit':
        $id = $_GET['id'];
        $data = query("SELECT * FROM area_parkir WHERE id = $id")[0];
        include 'views/admin/area/edit.php';
        break;

    case 'area_update':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $nama_area = mysqli_real_escape_string($koneksi, $_POST['nama_area']);
            $kapasitas = (int)$_POST['kapasitas'];
            
            $query = "UPDATE area_parkir SET nama_area = '$nama_area', kapasitas = $kapasitas WHERE id = $id";
            
            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Update area id: $id");
                setFlash('Area berhasil diupdate', 'success');
                header("Location: index.php?action=area");
            } else {
                setFlash('Gagal update area', 'danger');
                header("Location: index.php?action=area_edit&id=$id");
            }
        }
        break;

    case 'area_delete':
        $id = $_GET['id'];
        if (mysqli_query($koneksi, "DELETE FROM area_parkir WHERE id = $id")) {
            logActivity($_SESSION['user_id'], "Menghapus area id: $id");
            setFlash('Area berhasil dihapus', 'success');
        } else {
            setFlash('Gagal menghapus area', 'danger');
        }
        header("Location: index.php?action=area");
        break;
}

function checkAuthAdmin() {
    if ($_SESSION['role'] != 'admin') {
        echo "Akses Ditolak";
        exit;
    }
}
?>
