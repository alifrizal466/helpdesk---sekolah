
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('teknisi');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: daftar_pengaduan.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id_ticket', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

$status_valid = ['Menunggu', 'Diproses', 'Selesai'];

if (!$id || !in_array($status, $status_valid, true)) {
    exit("Data tidak valid.");
}

$query = mysqli_prepare($koneksi,
    "UPDATE tickets SET status = ? WHERE id_ticket = ?"
);

mysqli_stmt_bind_param($query, "si", $status, $id);

if (mysqli_stmt_execute($query)) {
    header("Location: detail_pengaduan.php?id=" . $id);
    exit;
}

echo "Gagal mengubah status pengaduan.";
?>
