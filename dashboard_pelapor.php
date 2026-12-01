<?php
require_once "session_guard.php";
cekAkses("pelapor");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
</head>
<body>

    <h1>Dashboard Siswa</h1>

    <h3>
        Selamat datang,
        <?= htmlspecialchars($_SESSION["nama"]) ?>!
    </h3>

    <p>Selamat datang di Sistem Helpdesk Pengaduan Sekolah.</p>

    <hr>

    <h3>Menu Siswa</h3>

    <ul>
        <li><a href="#">Buat Pengaduan</a></li>
        <li><a href="#">Lihat Status Pengaduan</a></li>
        <li><a href="#">Profil Saya</a></li>
    </ul>

    <a href="logout.php">Logout</a>
  
    <a href="buat_pengaduan.php">Buat Pengaduan</a>

    <a href="riwayat_pengaduan.php">Riwayat Pengaduan</a>
</body>
</html>