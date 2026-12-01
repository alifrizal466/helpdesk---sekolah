<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("kepala_sarpras");

if (!isset($_GET["id"])) {
    die("ID kategori tidak ditemukan!");
}

$id = (int) $_GET["id"];

$query = mysqli_prepare(
    $koneksi,
    "DELETE FROM kategori_pengaduan WHERE id_kategori = ?"
);

mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {
    header("Location: kategori.php");
    exit;
} else {
    echo "Gagal menghapus kategori: " . mysqli_error($koneksi);
}
?>