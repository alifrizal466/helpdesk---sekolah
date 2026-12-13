
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cekAkses($roleDiizinkan) {
    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SESSION['role'] !== $roleDiizinkan) {
        exit("Akses ditolak! Role tidak sesuai.");
    }
}
?>
