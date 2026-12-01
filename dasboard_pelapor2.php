<?php
require_once "koneksi.php";

$nama = "Pelapor Kedua";
$username = "pelapor2";
$password = password_hash("123456", PASSWORD_DEFAULT);
$role = "pelapor";

$query = mysqli_prepare(
    $koneksi,
    "INSERT INTO users (nama, username, password, role)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $query,
    "ssss",
    $nama,
    $username,
    $password,
    $role
);

if (mysqli_stmt_execute($query)) {
    echo "Akun kedua berhasil dibuat!";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>