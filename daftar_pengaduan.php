<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("teknisi");

$sql = "SELECT
            t.id_ticket,
            u.nama AS nama_pelapor,
            k.nama_kategori,
            t.judul_pengaduan,
            t.lokasi,
            t.tanggal_pengaduan,
            t.status
        FROM tickets t
        JOIN users u ON t.id_pelapor = u.id_user
        LEFT JOIN kategori_pengaduan k
        ON t.id_kategori = k.id_kategori
        ORDER BY t.tanggal_pengaduan DESC";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pengaduan</title>
</head>
<body>

<h2>Daftar Pengaduan Masuk</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Pelapor</th>
        <th>Judul Pengaduan</th>
        <th>Kategori</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($hasil)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data["nama_pelapor"]); ?></td>
        <td><?= htmlspecialchars($data["judul_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["nama_kategori"] ?? "Tidak ada"); ?></td>
        <td><?= htmlspecialchars($data["lokasi"]); ?></td>
        <td><?= htmlspecialchars($data["tanggal_pengaduan"]); ?></td>
        <td><?= htmlspecialchars($data["status"]); ?></td>

        <td>
            <a href="detail_pengaduan.php?id=<?= $data['id_ticket']; ?>">
                Detail
            </a>

            <br><br>

            <form method="POST" action="ubah_status.php">
                <input type="hidden" name="id_ticket"
                       value="<?= $data['id_ticket']; ?>">

                <select name="status">
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                </select>

                <button type="submit">Ubah Status</button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

<br>
<a href="dashboard_teknisi.php">Kembali ke Dashboard</a>

</body>
</html>