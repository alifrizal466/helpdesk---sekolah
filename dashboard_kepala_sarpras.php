<?php
require_once "session_guard.php";
cekAkses("kepala_sarpras");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kepala Sarpras</title>
</head>
<body>

    <h1>Dashboard Kepala Sarpras</h1>

    <h3>
        Selamat datang,
        <?= htmlspecialchars($_SESSION["nama"]) ?>!
    </h3>

    <p>Selamat datang di Sistem Helpdesk Sekolah.</p>

    <hr>

    <h3>Menu Kepala Sarpras</h3>

    <ul>
        <li><a href="#">Semua Pengaduan</a></li>
        <li><a href="#">Penugasan Teknisi</a></li>
        <li><a href="#">Laporan Perbaikan</a></li>
    </ul>

    <a href="logout.php">Logout</a>
    <br>
    <a href="monitoring_pengaduan.php">
    Monitoring Pengaduan
    <br>
    <br>
<a href="kategori.php">Data Kategori Pengaduan</a>
</a>

</body>
</html>