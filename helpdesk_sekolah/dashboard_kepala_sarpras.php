
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('kepala_sarpras');

$queryStatistik = mysqli_query($koneksi, "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Menunggu') AS menunggu,
        SUM(status = 'Diproses') AS diproses,
        SUM(status = 'Selesai') AS selesai
    FROM tickets
");

$statistik = mysqli_fetch_assoc($queryStatistik);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kepala Sarpras</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">

    <h2>Dashboard Kepala Sarpras</h2>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['nama']) ?>!
    </p>

    <!-- STATISTIK -->
    <div class="stat-container">

        <div class="stat-box">
            <h3>Total Pengaduan</h3>
            <p><?= $statistik['total'] ?? 0 ?></p>
        </div>

        <div class="stat-box">
            <h3>Menunggu</h3>
            <p><?= $statistik['menunggu'] ?? 0 ?></p>
        </div>

        <div class="stat-box">
            <h3>Diproses</h3>
            <p><?= $statistik['diproses'] ?? 0 ?></p>
        </div>

        <div class="stat-box">
            <h3>Selesai</h3>
            <p><?= $statistik['selesai'] ?? 0 ?></p>
        </div>

    </div>

    <!-- MENU MONITORING -->
    <div class="dashboard-card">

        <h3>Menu Monitoring</h3>

        <p>Pantau seluruh pengaduan fasilitas sekolah.</p>

        <br>

        <a href="monitoring_pengaduan.php">
            Lihat Monitoring Pengaduan
        </a>

        <a href="kategori.php">
            Kelola Kategori Pengaduan
        </a>

    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>
