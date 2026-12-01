<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cekAkses($roleDiizinkan) {
    if (!isset($_SESSION["id_user"])) {
        header("Location: login.php");
        exit;
    }

    if ($_SESSION["role"] !== $roleDiizinkan) {
        http_response_code(403);
        exit("Akses ditolak! Role tidak sesuai.");
    }
}
?>