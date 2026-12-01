<?php
require_once "session_guard.php";
cekAkses("teknisi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Teknisi</title>
</head>
<body>

    <h1>Dashboard Teknisi</h1>

    <h3>
        Selamat datang,
        <?= htmlspecialchars($_SESSION["nama"]) ?>!
    </h3>

    <p>Selamat datang di Sistem Helpdesk Sekolah.</p>

    <hr>

    <h3>Menu Teknisi</h3>

    <ul>
        <li><a href="#">Daftar Tugas Perbaikan</a></li>
        <li><a href="#">Update Status Perbaikan</a></li>
        <li><a href="#">Riwayat Pekerjaan</a></li>
    </ul>

    <a href="logout.php">Logout</a>
    <br>
    

<a href="daftar_pengaduan.php">
    Lihat Pengaduan Masuk
</a>

</body>
</html>