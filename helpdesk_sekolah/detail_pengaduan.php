
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('teknisi');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    exit("ID pengaduan tidak valid.");
}

$id = (int) $_GET['id'];

$query = mysqli_prepare($koneksi,
    "SELECT tickets.*, 
            users.nama AS nama_pelapor,
            kategori_pengaduan.nama_kategori
     FROM tickets
     JOIN users ON tickets.id_pelapor = users.id_user
     LEFT JOIN kategori_pengaduan
     ON tickets.id_kategori = kategori_pengaduan.id_kategori
     WHERE tickets.id_ticket = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    exit("Pengaduan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">
    <div class="dashboard-card">
        <h3>Detail Pengaduan</h3>

        <p><b>Nama Pelapor:</b>
            <?= htmlspecialchars($data['nama_pelapor']) ?></p>

        <p><b>Judul:</b>
            <?= htmlspecialchars($data['judul_pengaduan']) ?></p>

        <p><b>Kategori:</b>
            <?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></p>

        <p><b>Lokasi:</b>
            <?= htmlspecialchars($data['lokasi']) ?></p>

        <p><b>Tanggal:</b>
            <?= htmlspecialchars($data['tanggal_pengaduan']) ?></p>

        <p><b>Deskripsi:</b>
            <?= nl2br(htmlspecialchars($data['deskripsi'])) ?></p>

        <p><b>Status:</b>
            <?= htmlspecialchars($data['status']) ?></p>

        <br>

        <form action="ubah_status.php" method="POST">
            <input type="hidden" name="id_ticket"
                   value="<?= $data['id_ticket'] ?>">

            <label>Ubah Status Pengaduan</label>

            <select name="status" required>
                <option value="Menunggu"
                    <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>
                    Menunggu
                </option>

                <option value="Diproses"
                    <?= $data['status'] == 'Diproses' ? 'selected' : '' ?>>
                    Diproses
                </option>

                <option value="Selesai"
                    <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>
                    Selesai
                </option>
            </select>

            <br><br>
            <button type="submit">Simpan Status</button>
        </form>

        <br>
        <a href="daftar_pengaduan.php">Kembali</a>
    </div>
</div>

</body>
</html>
