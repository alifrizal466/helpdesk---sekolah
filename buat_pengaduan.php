<?php
require_once "koneksi.php";
require_once "session_guard.php";

cekAkses("pelapor");

// Mengambil data kategori
$sql = "SELECT * FROM kategori_pengaduan ORDER BY nama_kategori ASC";
$kategori = mysqli_query($koneksi, $sql);

$pesan = "";

if (isset($_POST["kirim"])) {
    $id_pelapor = $_SESSION["id_user"];
    $id_kategori = (int) $_POST["id_kategori"];
    $judul = trim($_POST["judul_pengaduan"]);
    $deskripsi = trim($_POST["deskripsi"]);
    $lokasi = trim($_POST["lokasi"]);

    if ($id_kategori > 0 && $judul !== "" && $deskripsi !== "" && $lokasi !== "") {

        $query = mysqli_prepare(
            $koneksi,
            "INSERT INTO tickets
            (id_pelapor, id_kategori, judul_pengaduan, deskripsi, lokasi, tanggal_pengaduan)
            VALUES (?, ?, ?, ?, ?, NOW())"
        );

        mysqli_stmt_bind_param(
            $query,
            "iisss",
            $id_pelapor,
            $id_kategori,
            $judul,
            $deskripsi,
            $lokasi
        );

        if (mysqli_stmt_execute($query)) {
            header("Location: riwayat_pengaduan.php");
            exit;
        } else {
            $pesan = "Gagal mengirim pengaduan.";
        }

    } else {
        $pesan = "Semua kolom wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buat Pengaduan</title>
</head>
<body>

<h2>Form Pengaduan</h2>

<p><?= htmlspecialchars($pesan); ?></p>

<form method="POST">

    <label>Kategori Pengaduan:</label><br>

    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>

        <?php while ($data = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $data['id_kategori']; ?>">
                <?= htmlspecialchars($data['nama_kategori']); ?>
            </option>
        <?php } ?>

    </select>

    <br><br>

    <label>Judul Pengaduan:</label><br>
    <input type="text" name="judul_pengaduan" required>

    <br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" required></textarea>

    <br><br>

    <label>Lokasi:</label><br>
    <input type="text" name="lokasi" required>

    <br><br>

    <button type="submit" name="kirim">Kirim Pengaduan</button>

</form>

<br>
<a href="dashboard_pelapor.php">Kembali ke Dashboard</a>

</body>
</html>