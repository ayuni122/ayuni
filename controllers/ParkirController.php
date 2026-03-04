<?php
checkAuthPetugas();

$action = $_GET['action'];

switch ($action) {
    case 'entry':
        $tarif = query("SELECT * FROM tarif_parkir");
        include 'views/petugas/entry.php';
        break;

    case 'entry_store':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nomor_polisi = strtoupper(mysqli_real_escape_string($koneksi, $_POST['nomor_polisi']));
            $jenis_kendaraan = mysqli_real_escape_string($koneksi, $_POST['jenis_kendaraan']);
            $petugas_id = $_SESSION['user_id'];
            
            // Generate Kode Karcis (Format: TICK-YYYYMMDD-RAND)
            $kode_karcis = "TICK-" . date('Ymd') . "-" . strtoupper(substr(md5(uniqid()), 0, 5));
            $jam_masuk = date('Y-m-d H:i:s');
            
            $query = "INSERT INTO transaksi (kode_karcis, nomor_polisi, jenis_kendaraan, petugas_id, jam_masuk, status) 
                      VALUES ('$kode_karcis', '$nomor_polisi', '$jenis_kendaraan', $petugas_id, '$jam_masuk', 'masuk')";
            
            if (mysqli_query($koneksi, $query)) {
                
                // Update Area Parkir Capacity (Optional Logic if we track specific area) 
                // For now just logging
                
                // Add to kendaraan Log if not exists (Optional based on requirement)
                // $checkKendaraan = query("SELECT * FROM kendaraan WHERE nomor_polisi = '$nomor_polisi'");
                // if (empty($checkKendaraan)) { ... }

                setFlash("Kendaraan $nomor_polisi berhasil masuk. Kode: $kode_karcis", 'success');
                // Redirect to print page or dashboard
                 header("Location: index.php?action=entry");
                 // In real app, might want to open print dialog. 
                 // We can pass the kode_karcis to views to show a "Print" button.
                 $_SESSION['last_karcis'] = $kode_karcis;
            } else {
                setFlash('Gagal input kendaraan: ' . mysqli_error($koneksi), 'danger');
                header("Location: index.php?action=entry");
            }
        }
        break;

    case 'exit':
        include 'views/petugas/exit.php';
        break;

    case 'exit_process':
        $keyword = $_GET['keyword'] ?? '';
        $transaksi = null;
        if($keyword) {
             $keyword = mysqli_real_escape_string($koneksi, $keyword);
             $query = "SELECT * FROM transaksi WHERE (kode_karcis = '$keyword' OR nomor_polisi = '$keyword') AND status = 'masuk'";
             $result = query($query);
             $transaksi = $result[0] ?? null;
        }
        include 'views/petugas/exit.php';
        break;

    case 'exit_store':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $jam_keluar = date('Y-m-d H:i:s');
            
            // Recalculate cost to be safe
            $transaksi = query("SELECT * FROM transaksi WHERE id = $id")[0];
            $jam_masuk = new DateTime($transaksi['jam_masuk']);
            $keluar = new DateTime($jam_keluar);
            $diff = $jam_masuk->diff($keluar);
            $hours = $diff->h;
            if ($diff->i > 0 || $diff->s > 0 || $diff->d > 0) $hours++; // Round up
            if ($diff->d > 0) $hours += $diff->d * 24;
            if ($hours == 0) $hours = 1; // Minimum 1 hour

            // Get Tarif
            $jenis = $transaksi['jenis_kendaraan'];
            $tarifData = query("SELECT * FROM tarif_parkir WHERE jenis_kendaraan = '$jenis'");
            $tarifPerJam = isset($tarifData[0]) ? $tarifData[0]['tarif_per_jam'] : 2000;
            
            $total_bayar = $hours * $tarifPerJam;
            
            $query = "UPDATE transaksi SET jam_keluar = '$jam_keluar', biaya = $total_bayar, status = 'keluar' WHERE id = $id";
            
            if (mysqli_query($koneksi, $query)) {
                $_SESSION['last_transaksi_id'] = $id; // For receipt
                setFlash("Transaksi Selesai. Total Bayar: Rp. " . number_format($total_bayar, 0,',','.'), 'success');
                header("Location: index.php?action=struk&id=$id");
            } else {
                setFlash('Gagal proses keluar', 'danger');
                header("Location: index.php?action=exit");
            }
        }
        break;
}

?>
