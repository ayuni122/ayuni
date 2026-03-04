<?php
session_start();
require_once 'config/database.php';

// Route Handler
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'dashboard':
        checkAuth();
        includeDashboard();
        break;
    // Admin Routes
    case 'users':
    case 'user_create':
    case 'user_store':
    case 'user_edit':
    case 'user_update':
    case 'user_delete':
        include 'controllers/UserController.php';
        break;
    case 'tarif':
    case 'tarif_create':
    case 'tarif_store':
    case 'tarif_edit':
    case 'tarif_update':
    case 'tarif_delete':
        include 'controllers/TarifController.php';
        break;
    case 'area':
    case 'area_create':
    case 'area_store':
    case 'area_edit':
    case 'area_update':
    case 'area_delete':
        include 'controllers/AreaController.php';
        break;
     case 'log':
        include 'views/admin/log.php';
        break;
    // Petugas Routes
    case 'entry':
    case 'entry_store':
        include 'controllers/ParkirController.php';
        break;
    case 'exit':
    case 'exit_process':
    case 'exit_store':
        include 'controllers/ParkirController.php';
        break;
    case 'struk':
        include 'views/petugas/struk.php'; // Or controller if needed
        break;
    // Owner Routes
    case 'laporan':
        include 'controllers/LaporanController.php';
        break;
    default:
        checkAuth(); // Default protect
        includeDashboard(); // Fallback
        break;
}

function handleLogin() {
    global $koneksi;
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = md5($_POST['password']); 

        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Log aktivitas
            logActivity($user['id'], 'Login ke sistem');

            header("Location: index.php?action=dashboard");
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Username atau Password salah!'];
            header("Location: views/auth/login.php");
            exit;
        }
    } else {
        header("Location: views/auth/login.php");
    }
}

function handleLogout() {
    if(isset($_SESSION['user_id'])) {
        logActivity($_SESSION['user_id'], 'Logout dari sistem');
    }
    session_destroy();
    header("Location: views/auth/login.php");
    exit;
}

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: views/auth/login.php");
        exit;
    }
}

function includeDashboard() {
    global $koneksi;
    $role = $_SESSION['role'];
    switch ($role) {
        case 'admin':
            // header("Location: views/admin/dashboard.php"); // Or include directly
            include 'views/admin/dashboard.php';
            break;
        case 'petugas':
            include 'views/petugas/dashboard.php';
            break;
        case 'owner':
            include 'views/owner/dashboard.php';
            break;
        default:
            echo "Role tidak dikenali";
            break;
    }
}

function logActivity($user_id, $activity) {
    global $koneksi;
    $user_id = (int)$user_id;
    $activity = mysqli_real_escape_string($koneksi, $activity);
    $query = "INSERT INTO log_aktivitas (user_id, aktivitas) VALUES ($user_id, '$activity')";
    mysqli_query($koneksi, $query);
}

function checkAuthPetugas() {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'petugas'])) {
        echo "Akses Ditolak";
        exit;
    }
}
?>
