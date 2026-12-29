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

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if ($data && password_verify($password, $data["password"])) {
        $_SESSION["user_id"]  = $data["id"];
        $_SESSION["username"] = $data["username"];
        header("Location: ../pages/dashboard.php");
        exit;
    } else {
        $pesan_error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width: 420px; margin-top: 60px;">
    <div class="card">
        <h2 style="margin-bottom: 15px;">Login</h2>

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
            <button type="submit">Masuk</button>
        </form>

        <p style="margin-top: 15px; font-size: 14px;">
            Belum punya akun? <a href="register.php">Daftar dulu</a>
        </p>
    </div>
</div>

</body>
</html>