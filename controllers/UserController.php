<?php
checkAuthAdmin(); // Ensure only admin access

$action = $_GET['action'];

switch ($action) {
    case 'users':
        $users = query("SELECT * FROM users ORDER BY created_at DESC");
        include 'views/admin/users/index.php';
        break;
    
    case 'user_create':
        include 'views/admin/users/create.php';
        break;

    case 'user_store':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = mysqli_real_escape_string($koneksi, $_POST['username']);
            $password = md5($_POST['password']);
            $role = $_POST['role'];

            $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            
            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Menambah user baru: $username");
                setFlash('User berhasil ditambahkan', 'success');
                header("Location: index.php?action=users");
            } else {
                setFlash('Gagal menambah user: ' . mysqli_error($koneksi), 'danger');
                header("Location: index.php?action=user_create");
            }
        }
        break;

    case 'user_edit':
        $id = $_GET['id'];
        $user = query("SELECT * FROM users WHERE id = $id")[0];
        include 'views/admin/users/edit.php';
        break;

    case 'user_update':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $username = mysqli_real_escape_string($koneksi, $_POST['username']);
            $role = $_POST['role'];
            
            $query = "UPDATE users SET username = '$username', role = '$role' WHERE id = $id";
            
            if (!empty($_POST['password'])) {
                $password = md5($_POST['password']);
                $query = "UPDATE users SET username = '$username', password = '$password', role = '$role' WHERE id = $id";
            }

            if (mysqli_query($koneksi, $query)) {
                logActivity($_SESSION['user_id'], "Mengedit user id: $id");
                setFlash('User berhasil diupdate', 'success');
                header("Location: index.php?action=users");
            } else {
                setFlash('Gagal update user', 'danger');
                header("Location: index.php?action=user_edit&id=$id");
            }
        }
        break;

    case 'user_delete':
        $id = $_GET['id'];
        if ($id == $_SESSION['user_id']) {
            setFlash('Tidak bisa menghapus akun sendiri!', 'warning');
        } else {
            if (mysqli_query($koneksi, "DELETE FROM users WHERE id = $id")) {
                logActivity($_SESSION['user_id'], "Menghapus user id: $id");
                setFlash('User berhasil dihapus', 'success');
            } else {
                setFlash('Gagal menghapus user', 'danger');
            }
        }
        header("Location: index.php?action=users");
        break;
}

function checkAuthAdmin() {
    if ($_SESSION['role'] != 'admin') {
        echo "Akses Ditolak";
        exit;
    }
}
?>
