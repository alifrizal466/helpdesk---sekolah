
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('pelapor');

$pesan = "";

if (isset($_POST['kirim'])) {
    $judul = trim($_POST['judul_pengaduan']);
    $kategori = $_POST['id_kategori'];
    $lokasi = trim($_POST['lokasi']);
    $deskripsi = trim($_POST['deskripsi']);

    $id_pelapor = $_SESSION['id_user'];

    $query = mysqli_prepare($koneksi,
        "INSERT INTO tickets
        (id_pelapor, id_kategori, judul_pengaduan,
        deskripsi, lokasi, tanggal_pengaduan)
        VALUES (?, ?, ?, ?, ?, NOW())"
    );

    mysqli_stmt_bind_param(
        $query,
        "iisss",
        $id_pelapor,
        $kategori,
        $judul,
        $deskripsi,
        $lokasi
    );

    if (mysqli_stmt_execute($query)) {
        $pesan = "Pengaduan berhasil dikirim!";
    } else {
        $pesan = "Pengaduan gagal dikirim.";
    }
}

$kategori = mysqli_query($koneksi,
    "SELECT * FROM kategori_pengaduan ORDER BY nama_kategori"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Pengaduan</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">
    <div class="dashboard-card">
        <h3>Buat Pengaduan</h3>
        <p>Laporkan kerusakan fasilitas sekolah.</p>

        <?php if ($pesan != "") { ?>
            <p><?= htmlspecialchars($pesan) ?></p>
        <?php } ?>

        <form method="POST">

            <label>Judul Pengaduan</label>
            <input type="text" name="judul_pengaduan"
                   placeholder="Contoh: Proyektor Rusak"
                   required>

            <br><br>

            <label>Kategori</label>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>

                <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                    <option value="<?= $row['id_kategori'] ?>">
                        <?= htmlspecialchars($row['nama_kategori']) ?>
                    </option>
                <?php } ?>
            </select>

            <br><br>

            <label>Lokasi</label>
            <input type="text" name="lokasi"
                   placeholder="Contoh: Lab Komputer"
                   required>

            <br><br>

            <label>Deskripsi Pengaduan</label>
            <textarea name="deskripsi"
                      placeholder="Jelaskan kerusakan fasilitas..."
                      required></textarea>

            <br><br>

            <button type="submit" name="kirim">
                Kirim Pengaduan
            </button>

        </form>

        <br>
        <a href="dashboard_pelapor.php">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
