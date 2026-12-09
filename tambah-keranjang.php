<?php

session_start();

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak diizinkan!");
}

$id = $_POST['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    die("ID produk tidak valid!");
}

$sql = "SELECT id, nama_produk, harga, stok
        FROM products
        WHERE id = ? AND status_produk = 'aktif'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    die("Produk tidak ditemukan!");
}

if ($produk['stok'] <= 0) {
    die("Stok produk habis!");
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (isset($_SESSION['keranjang'][$id])) {

    if ($_SESSION['keranjang'][$id] >= $produk['stok']) {
        die("Jumlah melebihi stok tersedia!");
    }

    $_SESSION['keranjang'][$id]++;

} else {

    $_SESSION['keranjang'][$id] = 1;
}

header('Content-Type: application/json');

echo json_encode([
    "status" => "success",
    "pesan" => "Produk berhasil ditambahkan ke keranjang!",
    "jumlah" => array_sum($_SESSION['keranjang'])
]);

exit;
