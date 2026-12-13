
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('teknisi');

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengaduan</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">

    <div class="dashboard-card">

        <h3>Daftar Pengaduan Masuk</h3>
        <p>Daftar laporan dari seluruh pelapor.</p>

        <table class="tabel-data">
            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($query) > 0) {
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
                    <span class="status status-<?= strtolower($row['status']) ?>">
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>

                <td>
                    <a class="btn-detail"
                       href="detail_pengaduan.php?id=<?= $row['id_ticket'] ?>">
                        Detail
                    </a>
                </td>
            </tr>

            <?php
                }
            } else {
                echo "<tr><td colspan='7'>Belum ada pengaduan masuk.</td></tr>";
            }
            ?>

        </table>

        <br>

        <a href="dashboard_teknisi.php">Kembali ke Dashboard</a>

    </div>

</div>

</body>
</html>
