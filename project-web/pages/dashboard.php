<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/koneksi.php";

$cari     = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
$kategori = isset($_GET["kategori"]) ? (int)$_GET["kategori"] : 0;

$sql = "SELECT b.*, k.nama_kategori
        FROM barang b
        JOIN kategori k ON b.id_kategori = k.id
        WHERE 1=1";

$params = [];
$tipe   = "";

if ($cari != "") {
    $sql .= " AND (b.nama_barang LIKE ? OR k.nama_kategori LIKE ?)";
    $keyword = "%" . $cari . "%";
    $params[] = $keyword;
    $params[] = $keyword;
    $tipe .= "ss";
}

if ($kategori > 0) {
    $sql .= " AND b.id_kategori = ?";
    $params[] = $kategori;
    $tipe .= "i";
}

$sql .= " ORDER BY b.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($tipe, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$list_kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Inventaris Barang</h1>
    <nav>
        <a href="dashboard.php">Beranda</a>
        <a href="tambah.php">Tambah Barang</a>
        <a href="../auth/logout.php">Keluar (<?php echo htmlspecialchars($_SESSION["username"]); ?>)</a>
    </nav>
</header>

<div class="container">

    <div class="card">
        <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="cari" placeholder="Cari nama barang..." value="<?php echo htmlspecialchars($cari); ?>" style="max-width: 280px;">

            <select name="kategori" style="max-width: 200px;">
                <option value="0">Semua Kategori</option>
                <?php while ($k = $list_kategori->fetch_assoc()) : ?>
                    <option value="<?php echo $k["id"]; ?>" <?php echo ($kategori == $k["id"]) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($k["nama_kategori"]); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit">Cari</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 10px;">Data Barang</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows == 0) : ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Data barang belum ada.</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; ?>
                    <?php while ($row = $result->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <?php if ($row["gambar"] != "") : ?>
                                    <img src="../assets/uploads/<?php echo htmlspecialchars($row["gambar"]); ?>" class="gambar-barang">
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row["nama_barang"]); ?></td>
                            <td><?php echo htmlspecialchars($row["nama_kategori"]); ?></td>
                            <td><?php echo $row["stok"]; ?></td>
                            <td>
                                <span class="<?php echo ($row["status"] == "Tersedia") ? "status-tersedia" : "status-habis"; ?>">
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn">Edit</a>
                                <a href="hapus.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>