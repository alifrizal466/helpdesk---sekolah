
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('pelapor');

$id_pelapor = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi,
    "SELECT tickets.*, kategori_pengaduan.nama_kategori
     FROM tickets
     LEFT JOIN kategori_pengaduan
     ON tickets.id_kategori = kategori_pengaduan.id_kategori
     WHERE tickets.id_pelapor = ?
     ORDER BY tickets.tanggal_pengaduan DESC"
);

mysqli_stmt_bind_param($query, "i", $id_pelapor);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengaduan</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">

    <div class="dashboard-card">

        <h3>Riwayat Pengaduan</h3>
        <p>Daftar pengaduan yang pernah kamu kirim.</p>

        <table class="tabel-data">

            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($hasil) > 0) {
                while ($row = mysqli_fetch_assoc($hasil)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>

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
                echo "<tr><td colspan='6'>Belum ada pengaduan.</td></tr>";
            }
            ?>

        </table>

        <br>

        <a href="dashboard_pelapor.php">
            Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>
