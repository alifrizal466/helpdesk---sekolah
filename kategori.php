<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("kepala_sarpras");

// Pengaturan pagination
$batas = 5;
$halaman = isset($_GET["halaman"]) ? (int) $_GET["halaman"] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$total_query = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM kategori_pengaduan"
);

$total_data = mysqli_fetch_assoc($total_query)["total"];
$total_halaman = max(1, ceil($total_data / $batas));

if ($halaman > $total_halaman) {
    $halaman = $total_halaman;
}

$posisi = ($halaman - 1) * $batas;

$sql = "SELECT * FROM kategori_pengaduan
        ORDER BY id_kategori ASC
        LIMIT $posisi, $batas";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori Pengaduan</title>
</head>
<body>

<h2>Data Kategori Pengaduan</h2>

<a href="tambah_kategori.php">Tambah Kategori</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = $posisi + 1;

    while ($data = mysqli_fetch_assoc($hasil)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data["nama_kategori"]); ?></td>
        <td>
            <a href="edit_kategori.php?id=<?= $data['id_kategori']; ?>">
                Edit
            </a>
            |
            <a href="hapus_kategori.php?id=<?= $data['id_kategori']; ?>"
               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                Hapus
            </a>
        </td>
    </tr>

    <?php } ?>
</table>

<br>

<?php if ($halaman > 1) { ?>
    <a href="?halaman=<?= $halaman - 1; ?>">Sebelumnya</a>
<?php } ?>

Halaman <?= $halaman; ?> dari <?= $total_halaman; ?>

<?php if ($halaman < $total_halaman) { ?>
    <a href="?halaman=<?= $halaman + 1; ?>">Selanjutnya</a>
<?php } ?>

<br><br>

<a href="dashboard_kepala_sarpras.php">Kembali</a>

</body>
</html>