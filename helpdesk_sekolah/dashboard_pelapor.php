
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('pelapor');

$id_pelapor = (int) $_SESSION['id_user'];

$queryStatistik = mysqli_query($koneksi, "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Menunggu') AS menunggu,
        SUM(status = 'Diproses') AS diproses,
        SUM(status = 'Selesai') AS selesai
    FROM tickets
    WHERE id_pelapor = $id_pelapor
");

$statistik = mysqli_fetch_assoc($queryStatistik);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelapor</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">

    <h2>Dashboard Pelapor</h2>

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

    <!-- MENU -->
    <div class="dashboard-card">

        <h3>Menu Pelapor</h3>

        <p>
            Silakan gunakan layanan pengaduan
            fasilitas sekolah.
        </p>

        <br>

        <a href="buat_pengaduan.php">
            Buat Pengaduan
        </a>

        <a href="riwayat_pengaduan.php">
            Riwayat Pengaduan
        </a>

    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>
