
<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_prepare(
        $koneksi,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'pelapor') {
            header("Location: dashboard_pelapor.php");
        } elseif ($user['role'] == 'teknisi') {
            header("Location: dashboard_teknisi.php");
        } else {
            header("Location: dashboard_kepala_sarpras.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Helpdesk</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .password-container {
            position: relative;
            width: 100%;
        }

        .password-container input {
            width: 100%;
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            width: 22px;
            height: 22px;
            color: #64748b;
        }

        .toggle-password svg {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>HELPDESK SEKOLAH</h2>
    <p>Silakan login ke akun Anda</p>

    <?php if ($error != "") { ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php } ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>

        <div class="password-container">
            <input type="password" name="password" id="password" required>

            <span class="toggle-password"
                  id="togglePassword"
                  onclick="togglePasswordVisibility()">

                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">

                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>

                </svg>

            </span>
        </div>

        <button type="submit" name="login">Login</button>
    </form>
</div>

<script>
function togglePasswordVisibility() {
    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";

        eyeIcon.innerHTML = `
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3 3.8"/>
            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
        `;
    } else {
        password.type = "password";

        eyeIcon.innerHTML = `
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/>
        `;
    }
}
</script>

</body>
</html>
