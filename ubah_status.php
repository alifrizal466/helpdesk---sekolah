
<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("teknisi");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: daftar_pengaduan.php");
    exit;
}

$id_ticket = (int) $_POST["id_ticket"];
$status = $_POST["status"];

$status_valid = ["Menunggu", "Diproses", "Selesai"];

if (!in_array($status, $status_valid, true)) {
    die("Status tidak valid!");
}

$query = mysqli_prepare(
    $koneksi,
    "UPDATE tickets SET status = ? WHERE id_ticket = ?"
);

mysqli_stmt_bind_param($query, "si", $status, $id_ticket);

if (mysqli_stmt_execute($query)) {
    header("Location: daftar_pengaduan.php");
    exit;
} else {
    echo "Gagal mengubah status pengaduan.";
}

mysqli_stmt_close($query);
?>
