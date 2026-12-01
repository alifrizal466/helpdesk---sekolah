
<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION["id_user"])) {
    $halaman = [
        "pelapor" => "dashboard_pelapor.php",
        "teknisi" => "dashboard_teknisi.php",
        "kepala_sarpras" => "dashboard_kepala_sarpras.php"
    ];

    if (isset($halaman[$_SESSION["role"]])) {
        header("Location: " . $halaman[$_SESSION["role"]]);
        exit;
    }
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);

        $_SESSION["id_user"] = $user["id_user"];
        $_SESSION["nama"] = $user["nama"];
        $_SESSION["role"] = $user["role"];

        $halaman = [
            "pelapor" => "dashboard_pelapor.php",
            "teknisi" => "dashboard_teknisi.php",
            "kepala_sarpras" => "dashboard_kepala_sarpras.php"
        ];

        if (isset($halaman[$user["role"]])) {
            header("Location: " . $halaman[$user["role"]]);
            exit;
        } else {
            $pesan = "Role akun tidak valid!";
        }
    } else {
        $pesan = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Helpdesk Sekolah</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eaf0f8;
        }

        .login-box {
            width: 350px;
            max-width: 90%;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000015;
        }

        h2 {
            text-align: center;
            color: #1d4ed8;
            margin-top: 0;
        }

        .deskripsi {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        input:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .pesan {
            color: #dc2626;
            text-align: center;
            margin-bottom: 15px;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 22px;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>Helpdesk Sekolah</h2>

        <p class="deskripsi">
            Sistem Pengaduan Fasilitas Sekolah
        </p>

        <?php if ($pesan !== ""): ?>
            <p class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>
        </form>

        <p class="footer">
            Helpdesk Pengaduan & Layanan Servis Fasilitas Sekolah
        </p>
    </div>

</body>
</html>
