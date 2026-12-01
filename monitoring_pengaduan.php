
<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("kepala_sarpras");

$sql = "SELECT
            t.id_ticket,
            u.nama AS nama_pelapor,
            t.judul_pengaduan,
            t.deskripsi,
            t.lokasi,
            t.tanggal_pengaduan,
            t.status
        FROM tickets t
        JOIN users u ON t.id_pelapor = u.id_user
        ORDER BY t.tanggal_pengaduan DESC";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monitoring Pengaduan</title>
</head>
<body>

<h2>Monitoring Pengaduan Sekolah</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Pelapor</th>
        <th>Judul</th>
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
        <td><?= htmlspecialchars($data["nama_pelapor"]); ?></td>
        <td><?= htmlspecialchars($data["judul_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["lokasi"]); ?></td>
        <td><?= htmlspecialchars($data["tanggal_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["status"]); ?></td>
    </tr>
    <?php } ?>

</table>

<br>
<a href="dashboard_kepala_sarpras.php">Kembali ke Dashboard</a>

</body>
</html>
