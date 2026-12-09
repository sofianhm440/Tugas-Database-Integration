<?php

session_start();

$pesanKeranjang = $_SESSION['pesan_keranjang'] ?? null;
unset($_SESSION['pesan_keranjang']);

$jumlahKeranjang = array_sum($_SESSION['keranjang'] ?? []);

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: ". $conn->connect_error);
}

// Mengambil kategori dari URL
$kategori = $_GET['kategori'] ?? '';

if ($kategori != '') {
    $sql = "SELECT * FROM products WHERE kategori = ? AND status_produk = 'aktif'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products
            WHERE status_produk = 'aktif'";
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
            <div class="cart-top">

                <a href="keranjang.php" class="btn-cart">

                    <span class="cart-icon">🛒</span>

                    <span>Keranjang</span>

                    <span class="cart-count">
                        <?= $jumlahKeranjang ?>
                    </span>

                </a>

            </div>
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
                    $nama = $row['nama_produk'];

                $gambarLama = [
                    'Basic T-Shirt' => 'basic-tshirt.jpg',
                    'Hoodie Premium' => 'hoodie-premium.jpg',
                    'Sneakers' => 'sneakers.jpg'
                ];

                if (!empty($row['foto'])) {
                    $foto = $row['foto'];
                } else {
                    $foto = 'uploads/default.jpg';
                }
                ?>

                <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($nama) ?>" class="product-image">


                <h2><?= htmlspecialchars($row['nama_produk']) ?></h2>

                <h3>
                    Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                </h3>

                <p>
                    <?= htmlspecialchars($row['deskripsi']) ?>
                </p>

                <span>
                    Stok: <?= htmlspecialchars($row['stok']) ?>
                </span>

                <form action="tambah-keranjang.php" method="POST" class="add-cart-form">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                    <button class="btn-add-cart" type="submit" <?= $row["stok"] <= 0 ? "disabled" : '' ?>>
                        <?= $row['stok'] <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
                    </button>
                </form>

                <div class="product-actions">

                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">
                        Edit Produk
                    </a>

                    <form action="hapus.php" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <button type="submit" class="btn-delete">
                            Hapus Produk
                        </button>

                    </form>

                </div>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</body>

<script>
document.querySelectorAll('.add-cart-form').forEach(form => {

    form.addEventListener('submit', function(e) {

        // Mencegah halaman refresh
        e.preventDefault();

        const formData = new FormData(this);

        fetch('tambah-keranjang.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {

                if (data.status === 'success') {

                    // Tampilkan alert
                    alert(data.pesan);

                    // Update jumlah keranjang
                    document.querySelector('.cart-count').textContent = data.jumlah;

                } else {
                    alert(data.pesan);
                }

            })
            .catch(error => {
                console.error(error);
                alert('Terjadi kesalahan!');
            });

    });

});
</script>

</html>

<?php
        $conn->close();
?>