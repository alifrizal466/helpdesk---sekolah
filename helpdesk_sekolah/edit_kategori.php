
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('kepala_sarpras');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID kategori tidak valid.");
}

$stmt = mysqli_prepare($koneksi,
    "SELECT * FROM kategori_pengaduan WHERE id_kategori = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    exit("Kategori tidak ditemukan.");
}

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_kategori']);

    if ($nama !== "") {
        $update = mysqli_prepare($koneksi,
            "UPDATE kategori_pengaduan
             SET nama_kategori = ?
             WHERE id_kategori = ?"
        );

        mysqli_stmt_bind_param($update, "si", $nama, $id);

        if (mysqli_stmt_execute($update)) {
            header("Location: kategori.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">
    <div class="dashboard-card">
        <h3>Edit Kategori</h3>

        <form method="POST">
            <label>Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   value="<?= htmlspecialchars($data['nama_kategori']) ?>"
                   required>

            <button type="submit" name="simpan">
                Simpan Perubahan
            </button>
        </form>

        <br>
        <a href="kategori.php">Kembali</a>
    </div>
</div>

</body>
</html>
