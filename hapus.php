<?php

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

//Pastikan request menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak diizinkan!");
}

//Ambil ID dari Produk
$id = $_POST['id'] ?? null;

//validasi ID
if (!$id || !ctype_digit((string)$id)) {
    die("ID produk tidak valid!");
}

//Query Hapus Produk
$sql = "UPDATE products SET status_produk = 'nonaktif' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: produk.php");
    exit;
} else {
    echo "Gagal menghapus produk!";
}
