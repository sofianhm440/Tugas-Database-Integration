<?php

session_start();

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data keranjang dari session
$keranjang = $_SESSION['keranjang'] ?? [];

$total = 0;
$items = [];

// Ambil detail produk dari database
foreach ($keranjang as $id => $jumlah) {

    $sql = "SELECT id, nama_produk, harga, stok
            FROM products
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $produk = $result->fetch_assoc();

    if ($produk) {

        $subtotal = $produk['harga'] * $jumlah;

        $items[] = [
            'id' => $produk['id'],
            'nama_produk' => $produk['nama_produk'],
            'harga' => $produk['harga'],
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];

        $total += $subtotal;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="keranjang.css">
</head>

<body>

    <div class="cart-container">

        <header class="cart-header">
            <h1>Keranjang Belanja</h1>
            <p>Periksa kembali produk pilihanmu.</p>
        </header>

        <div class="cart-content">

            <div class="cart-items">

                <?php if (empty($items)) : ?>

                <div class="cart-empty">
                    <h2>Keranjang masih kosong</h2>
                    <p>Yuk, pilih produk yang ingin kamu beli.</p>

                    <a href="produk.php" class="btn-back">
                        Kembali ke Produk
                    </a>
                </div>

                <?php else : ?>

                <?php foreach ($items as $item) : ?>

                <div class="cart-item">

                    <div class="cart-item-info">
                        <h3 class="cart-item-name">
                            <?= htmlspecialchars($item['nama_produk']) ?>
                        </h3>

                        <p class="cart-item-price">
                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                        </p>

                        <p class="cart-item-quantity">
                        <div class="cart-item-quantity">

                            <form action="update-keranjang.php" method="POST">

                                <input type="hidden" name="id" value="<?= $item['id'] ?>">

                                <button type="submit" name="aksi" value="kurang"
                                    onclick="<?= $item["jumlah"] == 1 ? "return confirm('Yakin hapus produk ini dari keranjang?')" : 'return true' ?>">
                                    -
                                </button>

                                <span><?= $item['jumlah'] ?></span>

                                <button type="submit" name="aksi" value="tambah">
                                    +
                                </button>

                            </form>

                        </div>
                        </p>
                    </div>

                    <div class="cart-item-subtotal">
                        <span>Subtotal</span>

                        <strong>
                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                        </strong>
                    </div>

                </div>

                <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <?php if (!empty($items)) : ?>

            <div class="cart-summary">
                <h2>Ringkasan Belanja</h2>

                <div class="summary-total">
                    <span>Total Harga</span>

                    <strong>
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </strong>
                </div>

                <a href="produk.php" class="btn-back">
                    Lanjut Belanja
                </a>
            </div>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>