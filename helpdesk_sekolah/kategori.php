
<?php
include "koneksi.php";
include "session_guard.php";

cekAkses('kepala_sarpras');

$pesan = "";

if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_kategori']);

    if ($nama !== "") {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO kategori_pengaduan (nama_kategori) VALUES (?)"
        );

        mysqli_stmt_bind_param($stmt, "s", $nama);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Kategori berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menambahkan kategori.";
        }
    }
}

$query = mysqli_query($koneksi,
    "SELECT * FROM kategori_pengaduan ORDER BY id_kategori DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-page">

<div class="navbar">
    <h2>HELPDESK SEKOLAH</h2>
</div>

<div class="dashboard-content">
    <div class="dashboard-card">
        <h3>Kelola Kategori Pengaduan</h3>

        <?php if ($pesan != "") { ?>
            <p><?= htmlspecialchars($pesan) ?></p>
        <?php } ?>

        <form method="POST">
            <label>Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   placeholder="Masukkan kategori baru"
                   required>

            <button type="submit" name="tambah">
                Tambah Kategori
            </button>
        </form>
    </div>

    <div class="dashboard-card">
        <h3>Daftar Kategori</h3>

        <table class="tabel-data">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                <td>
                    <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>">
                        Edit
                    </a>

                    |

                    <a href="hapus_kategori.php?id=<?= $row['id_kategori'] ?>"
                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="dashboard_kepala_sarpras.php">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
