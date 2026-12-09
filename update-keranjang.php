<?php

session_start();

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak diizinkan!");
}

// Ambil data dari form
$id = $_POST['id'] ?? null;
$aksi = $_POST['aksi'] ?? null;

// Validasi ID
if (!$id || !ctype_digit((string)$id)) {
    die("ID produk tidak valid!");
}

// Pastikan produk ada di keranjang
if (!isset($_SESSION['keranjang'][$id])) {
    die("Produk tidak ada di keranjang!");
}

// Ambil stok produk
$sql = "SELECT stok FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    unset($_SESSION['keranjang'][$id]);
    header("Location: keranjang.php");
    exit;
}

// Tambah jumlah
if ($aksi === "tambah") {

    if ($_SESSION['keranjang'][$id] < $produk['stok']) {
        $_SESSION['keranjang'][$id]++;
    }

    // Kurangi jumlah
} elseif ($aksi === "kurang") {

    $_SESSION['keranjang'][$id]--;

    // Hapus jika jumlah menjadi 0
    if ($_SESSION['keranjang'][$id] <= 0) {
        unset($_SESSION['keranjang'][$id]);
    }


} else {
    die("Aksi tidak valid!");
}

// Kembali ke keranjang
header("Location: keranjang.php");
exit;
