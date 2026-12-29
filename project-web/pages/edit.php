<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/koneksi.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$ambil = $conn->prepare("SELECT * FROM barang WHERE id = ?");
$ambil->bind_param("i", $id);
$ambil->execute();
$data = $ambil->get_result()->fetch_assoc();

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

$list_kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kategori = (int)$_POST["id_kategori"];
    $nama_barang = trim($_POST["nama_barang"]);
    $stok        = (int)$_POST["stok"];
    $status      = ($stok > 0) ? "Tersedia" : "Habis";
    $nama_gambar = $data["gambar"];

    if ($id_kategori <= 0 || $nama_barang == "") {
        $pesan_error = "Kategori dan nama barang wajib diisi.";
    }

    if ($pesan_error == "" && isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == 0) {
        $file_name = $_FILES["gambar"]["name"];
        $file_size = $_FILES["gambar"]["size"];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ["jpg", "jpeg", "png", "webp"];

        if (!in_array($ext, $allowed)) {
            $pesan_error = "Format gambar tidak didukung.";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $pesan_error = "Ukuran gambar maksimal 2 MB.";
        } else {
            $gambar_baru = "brg_" . time() . "." . $ext;
            $target = "../assets/uploads/" . $gambar_baru;

            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target)) {
                // Hapus gambar lama jika ada
                if ($nama_gambar != "" && file_exists("../assets/uploads/" . $nama_gambar)) {
                    unlink("../assets/uploads/" . $nama_gambar);
                }
                $nama_gambar = $gambar_baru;
            } else {
                $pesan_error = "Gagal mengunggah gambar baru.";
            }
        }
    }

    if ($pesan_error == "") {
        $update = $conn->prepare("UPDATE barang SET id_kategori = ?, nama_barang = ?, stok = ?, status = ?, gambar = ? WHERE id = ?");
        $update->bind_param("isissi", $id_kategori, $nama_barang, $stok, $status, $nama_gambar, $id);

        if ($update->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan_error = "Gagal mengupdate data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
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
        <h2 style="margin-bottom: 15px;">Edit Data Barang</h2>

        <?php if ($pesan_error != "") : ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php while ($k = $list_kategori->fetch_assoc()) : ?>
                        <option value="<?php echo $k["id"]; ?>" <?php echo ($data["id_kategori"] == $k["id"]) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($k["nama_kategori"]); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($data["nama_barang"]); ?>" required>
            </div>

            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" min="0" value="<?php echo $data["stok"]; ?>" required>
            </div>

            <div class="form-group">
                <label>Gambar Sekarang</label>
                <?php if ($data["gambar"] != "") : ?>
                    <img src="../assets/uploads/<?php echo htmlspecialchars($data["gambar"]); ?>" class="gambar-barang" style="display: block; margin-bottom: 8px;">
                <?php else : ?>
                    <p style="font-size: 13px; color: #666;">Belum ada gambar</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit">Update Data</button>
            <a href="dashboard.php" class="btn" style="background-color: #6b7280;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>