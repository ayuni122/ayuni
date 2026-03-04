<?php
require_once 'config/database.php';

$query = "SELECT * FROM users";
$result = mysqli_query($koneksi, $query);

echo "Users in database:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . " | Username: " . $row['username'] . " | Role: " . $row['role'] . " | Password (MD5): " . $row['password'] . "\n";
}

// Verify petugas password
$test_pass = 'petugas123';
$test_md5 = md5($test_pass);
echo "\nTest password '$test_pass' MD5: $test_md5\n";
?>
