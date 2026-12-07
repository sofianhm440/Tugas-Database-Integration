<?php
$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: ". $conn->connect_error);
}

// Mengambil kategori dari URL
$kategori = $_GET['kategori'] ?? '';

if ($kategori != '') {
    $sql = "SELECT * FROM products WHERE kategori = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Produk</title>

    <link rel="stylesheet" href="produk.css">
</head>

<body>

    <div class="container">

        <header>
            <h1>Our Products</h1>
            <p>Temukan produk terbaik dari toko kami.</p>
        </header>

        <form method="GET" class="filter-form">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Clothing" <?= $kategori == "Clothing" ? "selected" : "" ?>>
                    Clothing
                </option>
                <option value="Accessories" <?= $kategori == "Accessories" ? "selected" : "" ?>>
                    Accessories
                </option>
                <option value="Shoes" <?= $kategori == "Shoes" ? "selected" : "" ?>>
                    Shoes
                </option>
            </select>

            <button type="submit">Filter</button>
        </form>

        <div class="product-list">

            <?php while ($row = $result->fetch_assoc()) : ?>

            <div class="product-card">

                <?php
        $gambar = [
            'Basic T-Shirt' => 'basic-tshirt.jpg',
            'Hoodie Premium' => 'hoodie-premium.jpg',
            'Sling Bag' => 'sling-bag.jpg',
            'Sneakers' => 'sneakers.jpg'
        ];

        $nama = $row['nama_produk'];
        $fileGambar = $gambar[$nama] ?? 'default.jpg';
    ?>

                <img src="images/<?= htmlspecialchars($fileGambar) ?>" alt="<?= htmlspecialchars($nama) ?>"
                    class="product-image">

                <h2><?= htmlspecialchars($nama) ?></h2>

                <h3>
                    Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                </h3>

                <p>
                    <?= htmlspecialchars($row['deskripsi']) ?>
                </p>

                <span>
                    Stok: <?= htmlspecialchars($row['stok']) ?>
                </span>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</body>

</html>

<?php
$conn->close();
?>