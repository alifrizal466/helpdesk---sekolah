<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("pelapor");

$id_pelapor = $_SESSION["id_user"];

$sql = "SELECT
            t.id_ticket,
            t.judul_pengaduan,
            t.deskripsi,
            t.lokasi,
            t.tanggal_pengaduan,
            t.status,
            k.nama_kategori
        FROM tickets t
        LEFT JOIN kategori_pengaduan k
        ON t.id_kategori = k.id_kategori
        WHERE t.id_pelapor = ?
        ORDER BY t.tanggal_pengaduan DESC";

$query = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($query, "i", $id_pelapor);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pengaduan</title>
</head>
<body>

<h2>Riwayat Pengaduan Saya</h2>

<table border="1" cellpadding="10">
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

    while ($data = mysqli_fetch_assoc($hasil)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data["judul_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["nama_kategori"] ?? "Tidak ada"); ?></td>
        <td><?= htmlspecialchars($data["lokasi"]); ?></td>
        <td><?= htmlspecialchars($data["tanggal_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["status"]); ?></td>
    </tr>

    <?php } ?>

</table>

<br>
<a href="dashboard_pelapor.php">Kembali ke Dashboard</a>

</body>
</html>