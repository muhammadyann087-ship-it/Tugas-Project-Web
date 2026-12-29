<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/koneksi.php";

$list_kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kategori = (int)$_POST["id_kategori"];
    $nama_barang = trim($_POST["nama_barang"]);
    $stok        = (int)$_POST["stok"];
    $status      = ($stok > 0) ? "Tersedia" : "Habis";
    $nama_gambar = "";

    if ($id_kategori <= 0 || $nama_barang == "") {
        $pesan_error = "Kategori dan nama barang harus diisi.";
    }

    // Proses upload gambar jika ada
    if ($pesan_error == "" && isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == 0) {
        $file_name = $_FILES["gambar"]["name"];
        $file_size = $_FILES["gambar"]["size"];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ["jpg", "jpeg", "png", "webp"];

        if (!in_array($ext, $allowed)) {
            $pesan_error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $pesan_error = "Ukuran gambar maksimal 2 MB.";
        } else {
            $nama_gambar = "brg_" . time() . "." . $ext;
            $target = "../assets/uploads/" . $nama_gambar;

            if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target)) {
                $pesan_error = "Gagal upload gambar.";
                $nama_gambar = "";
            }
        }
    }

    if ($pesan_error == "") {
        $stmt = $conn->prepare("INSERT INTO barang (id_kategori, nama_barang, stok, status, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isiss", $id_kategori, $nama_barang, $stok, $status, $nama_gambar);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan_error = "Gagal menyimpan data ke database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Inventaris Barang</h1>
    <nav>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </nav>
</header>

<div class="container">
    <div class="card" style="max-width: 550px; margin: 0 auto;">
        <h2 style="margin-bottom: 15px;">Tambah Barang Baru</h2>

        <?php if ($pesan_error != "") : ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($k = $list_kategori->fetch_assoc()) : ?>
                        <option value="<?php echo $k["id"]; ?>"><?php echo htmlspecialchars($k["nama_kategori"]); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" required>
            </div>

            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" min="0" value="1" required>
            </div>

            <div class="form-group">
                <label>Foto Barang (Opsional)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit">Simpan Barang</button>
            <a href="dashboard.php" class="btn" style="background-color: #6b7280;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>