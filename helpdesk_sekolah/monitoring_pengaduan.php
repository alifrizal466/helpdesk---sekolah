
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('kepala_sarpras');

$query = mysqli_query($koneksi,
    "SELECT tickets.*,
            users.nama AS nama_pelapor,
            kategori_pengaduan.nama_kategori
     FROM tickets
     JOIN users ON tickets.id_pelapor = users.id_user
     LEFT JOIN kategori_pengaduan
     ON tickets.id_kategori = kategori_pengaduan.id_kategori
     ORDER BY tickets.tanggal_pengaduan DESC"
);

$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring Pengaduan</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">

    <h2>Monitoring Pengaduan</h2>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['nama']) ?>!
    </p>

    <div class="dashboard-card">
        <h3>Total Pengaduan</h3>
        <h2><?= $total ?></h2>
    </div>

    <div class="dashboard-card">

        <h3>Seluruh Data Pengaduan</h3>
        <p>Daftar seluruh laporan fasilitas sekolah.</p>

        <table class="tabel-data">

            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;

            if ($total > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($row['nama_pelapor']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['judul_pengaduan']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['nama_kategori'] ?? '-') ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['lokasi']) ?>
                </td>

                <td>
                    <?= date('d-m-Y H:i', strtotime($row['tanggal_pengaduan'])) ?>
                </td>

                <td>
                    <span class="status status-<?= strtolower($row['status']) ?>">
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>
            </tr>

            <?php
                }
            } else {
                echo "<tr><td colspan='7'>Belum ada pengaduan.</td></tr>";
            }
            ?>

        </table>

        <br>

        <a href="dashboard_kepala_sarpras.php">
            Kembali ke Dashboard
        </a>

    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>
