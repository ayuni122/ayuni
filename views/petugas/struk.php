<?php
checkAuthPetugas();
$id = $_GET['id'];
$transaksi = query("SELECT * FROM transaksi WHERE id = $id")[0];
$petugas = query("SELECT username FROM users WHERE id = {$transaksi['petugas_id']}")[0]['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
        }
        .header, .footer {
            text-align: center;
        }
        .content {
            margin-top: 10px;
            margin-bottom: 10px;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="header">
    <h3>E-PARKING UKK</h3>
    <p>Jl. Pendidikan No. 1</p>
</div>

<div class="content">
    <div class="row">
        <span>Kode:</span>
        <span><?= $transaksi['kode_karcis'] ?></span>
    </div>
    <div class="row">
        <span>Plat:</span>
        <span><?= $transaksi['nomor_polisi'] ?></span>
    </div>
    <div class="row">
        <span>Masuk:</span>
        <span><?= $transaksi['jam_masuk'] ?></span>
    </div>
    <div class="row">
        <span>Keluar:</span>
        <span><?= $transaksi['jam_keluar'] ?></span>
    </div>
    <div class="row">
        <span>Biaya:</span>
        <span>Rp. <?= number_format($transaksi['biaya'], 0,',','.') ?></span>
    </div>
</div>

<div class="footer">
    <p>Petugas: <?= ucfirst($petugas) ?></p>
    <p>Terima Kasih</p>
</div>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <a href="index.php?action=entry">Kembali ke Input</a>
</div>

</body>
</html>
