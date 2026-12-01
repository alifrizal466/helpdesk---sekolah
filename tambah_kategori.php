<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("kepala_sarpras");

if (isset($_POST["simpan"])) {
    $nama = trim($_POST["nama_kategori"]);

    if ($nama !== "") {
        $query = mysqli_prepare(
            $koneksi,
            "INSERT INTO kategori_pengaduan (nama_kategori) VALUES (?)"
        );

        mysqli_stmt_bind_param($query, "s", $nama);
        mysqli_stmt_execute($query);

        header("Location: kategori.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>

<h2>Tambah Kategori Pengaduan</h2>

<form method="POST">
    <label>Nama Kategori:</label>
    <input type="text" name="nama_kategori" required>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="kategori.php">Kembali</a>

</body>
</html>