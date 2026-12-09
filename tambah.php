<?php

$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

if (isset($_POST['tambah'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $harga = $_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $error = "";

    // Validasi input
    if ($nama_produk === "") {
        $error = "Nama produk wajib diisi!";
    } elseif ($deskripsi === "") {
        $error = "Deskripsi produk wajib diisi!";
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = "Harga harus lebih dari 0!";
    } elseif (
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        $stok < 0
    ) {
        $error = "Stok harus berupa bilangan bulat dan tidak boleh negatif!";
    } elseif (!in_array($kategori, ["Clothing", "Accessories", "Shoes"])) {
        $error = "Kategori tidak valid!";
    } elseif (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = "Foto wajib diunggah!";
    }

    if ($error !== "") {
        echo "<script>alert('$error');</script>";
    } else {

        // Ambil informasi foto
        $foto = $_FILES['foto'];

        // Validasi ukuran foto maksimal 2 MB
        if ($foto['size'] > 2 * 1024 * 1024) {
            die("Ukuran foto maksimal 2 MB!");
        }

        // Validasi tipe file
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($foto['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            die("Format foto harus JPG, PNG, atau WEBP!");
        }

        // Buat nama file unik
        $namaFile = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
        $namaFoto = "uploads/" . $namaFile;


        // Lokasi penyimpanan
        $target = $namaFoto;

        if (move_uploaded_file($foto['tmp_name'], $target)) {

            // Simpan data ke database
            $sql = "INSERT INTO products
                    (nama_produk, harga, deskripsi, stok, kategori, foto)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sdsiss",
                $nama_produk,
                $harga,
                $deskripsi,
                $stok,
                $kategori,
                $namaFoto
            );

            if ($stmt->execute()) {
                echo "<script>
                    alert('Produk berhasil ditambahkan!');
                    window.location='tambah.php';
                </script>";
                exit;
            } else {
                echo "Gagal menyimpan produk: " . $stmt->error;
                unlink($target);
            }

        } else {
            echo "Upload foto gagal. Periksa folder uploads.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah.css">
    <title>Tambah Produk</title>
</head>


<body>

    <div class="form-container">

        <div class="form-header">
            <span class="subtitle">PRODUCT MANAGEMENT</span>
            <h1>Tambah Produk</h1>
            <p>Tambahkan produk baru ke katalog toko kamu!</p>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" placeholder="Contoh: Basic T-Shirt" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" placeholder="150000" min="0" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="10" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Shoes">Shoes</option>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" placeholder="Tuliskan deskripsi produk..."></textarea>
            </div>

            <div class="form-group">
                <label>Foto Produk</label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
                <small>Format JPG, PNG, atau WEBP.</small>
            </div>

            <button type="submit" name="tambah">
                Simpan Produk
            </button>

            <a href="produk.php" class="back-link">
                Kembali ke katalog
            </a>

        </form>

    </div>

</body>

</html>