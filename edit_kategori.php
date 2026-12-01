<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("kepala_sarpras");

$id = (int) $_GET["id"];

$query = mysqli_prepare(
    $koneksi,
    "SELECT * FROM kategori_pengaduan WHERE id_kategori = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Kategori tidak ditemukan!");
}

if (isset($_POST["simpan"])) {
    $nama = trim($_POST["nama_kategori"]);

    if ($nama !== "") {
        $update = mysqli_prepare(
            $koneksi,
            "UPDATE kategori_pengaduan
             SET nama_kategori = ?
             WHERE id_kategori = ?"
        );

        mysqli_stmt_bind_param($update, "si", $nama, $id);
        mysqli_stmt_execute($update);

        header("Location: kategori.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
</head>
<body>

<h2>Edit Kategori Pengaduan</h2>

<form method="POST">
    <label>Nama Kategori:</label>

    <input
        type="text"
        name="nama_kategori"
        value="<?= htmlspecialchars($data['nama_kategori']); ?>"
        required
    >

    <button type="submit" name="simpan">Simpan Perubahan</button>
</form>

<br>
<a href="kategori.php">Kembali</a>

</body>
</html>