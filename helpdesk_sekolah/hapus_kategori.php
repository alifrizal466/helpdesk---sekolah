
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('kepala_sarpras');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID kategori tidak valid.");
}

$stmt = mysqli_prepare($koneksi,
    "DELETE FROM kategori_pengaduan WHERE id_kategori = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: kategori.php");
exit;
?>
