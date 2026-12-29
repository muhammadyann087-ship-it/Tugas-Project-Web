<?php
session_start();
require_once "../config/koneksi.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username == "" || $password == "") {
        $pesan_error = "Username dan password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan_error = "Password minimal 6 karakter.";
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            $pesan_error = "Username sudah digunakan, coba yang lain.";
        } else {
            $hash_pass = password_hash($password, PASSWORD_DEFAULT);
            $simpan = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $simpan->bind_param("ss", $username, $hash_pass);

            if ($simpan->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $pesan_error = "Terjadi kesalahan saat mendaftar.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width: 420px; margin-top: 60px;">
    <div class="card">
        <h2 style="margin-bottom: 15px;">Daftar Akun</h2>

        <?php if ($pesan_error != "") : ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Daftar</button>
        </form>

        <p style="margin-top: 15px; font-size: 14px;">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</div>

</body>
</html>