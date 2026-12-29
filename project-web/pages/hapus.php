<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/koneksi.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$cek = $conn->prepare("SELECT gambar FROM barang WHERE id = ?");
$cek->bind_param("i", $id);
$cek->execute();
$data = $cek->get_result()->fetch_assoc();

if ($data) {
    if ($data["gambar"] != "" && file_exists("../assets/uploads/" . $data["gambar"])) {
        unlink("../assets/uploads/" . $data["gambar"]);
    }

    $hapus = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $hapus->bind_param("i", $id);
    $hapus->execute();
}

header("Location: dashboard.php");
exit;
?>