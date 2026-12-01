<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("teknisi");

if (!isset($_GET["id"])) {
    die("ID pengaduan tidak ditemukan!");
}

$id = (int) $_GET["id"];

$sql = "SELECT
            t.*,
            u.nama AS nama_pelapor,
            k.nama_kategori
        FROM tickets t
        JOIN users u ON t.id_pelapor = u.id_user
        LEFT JOIN kategori_pengaduan k
        ON t.id_kategori = k.id_kategori
        WHERE t.id_ticket = ?";

$query = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Pengaduan tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengaduan</title>
</head>
<body>

<h2>Detail Pengaduan</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>Nama Pelapor</th>
        <td><?= htmlspecialchars($data["nama_pelapor"]); ?></td>
    </tr>

    <tr>
        <th>Judul Pengaduan</th>
        <td><?= htmlspecialchars($data["judul_pengaduan"]); ?></td>
    </tr>

    <tr>
        <th>Kategori</th>
        <td><?= htmlspecialchars($data["nama_kategori"] ?? "Tidak ada"); ?></td>
    </tr>

    <tr>
        <th>Deskripsi</th>
        <td><?= nl2br(htmlspecialchars($data["deskripsi"])); ?></td>
    </tr>

    <tr>
        <th>Lokasi</th>
        <td><?= htmlspecialchars($data["lokasi"]); ?></td>
    </tr>

    <tr>
        <th>Tanggal Pengaduan</th>
        <td><?= htmlspecialchars($data["tanggal_pengaduan"]); ?></td>
    </tr>

    <tr>
        <th>Status</th>
        <td><?= htmlspecialchars($data["status"]); ?></td>
    </tr>

</table>

<br>
<a href="daftar_pengaduan.php">Kembali ke Daftar Pengaduan</a>

</body>
</html>