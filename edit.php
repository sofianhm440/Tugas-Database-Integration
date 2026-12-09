<?php
$conn = new mysqli("localhost", "root", "", "belajar_mysql");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

//Mengambil ID dari URL
$id = $_GET["id"] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    die("ID produk tidak ditemukan!");
}

//Mengambil data produk berdasarkan ID
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    die("Produk tidak ditemukan!");
}

// Proses update produk
if (isset($_POST['update'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $harga = $_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $fotoLama = $produk["foto"] ?? null;
    $namaFoto = $fotoLama;
    $fotoBaru = null;

    // Validasi input
    if ($nama_produk === "" || $deskripsi === "") {
        die("Nama produk dan deskripsi wajib diisi!");
    } elseif (strlen($nama_produk) > 100 || strlen($deskripsi) > 2000) {
        die("Panjang nama atau deskripsi melebihi batas!");
    } elseif (!is_numeric($harga) || $harga <= 0) {
        die("Harga harus lebih dari 0!");
    } elseif (
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        $stok < 0
    ) {
        die("Stok tidak valid!");
    } elseif (!in_array($kategori, ["Clothing", "Accessories", "Shoes"])) {
        die("Kategori tidak valid!");
    } else {

        // Cek apakah user mengunggah foto baru
        if (
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $foto = $_FILES['foto'];

            // Cek error upload
            if ($foto['error'] !== UPLOAD_ERR_OK) {
                die("Upload foto gagal!");
            }

            // Maksimal ukuran 2 MB
            if ($foto['size'] > 2 * 1024 * 1024) {
                die("Ukuran foto maksimal 2 MB!");
            }

            // Validasi tipe gambar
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

            // Buat nama foto baru
            $namaFile = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
            $namaFoto = "uploads/" . $namaFile;

            $target = $namaFoto;

            if (!move_uploaded_file($foto['tmp_name'], $target)) {
                die("Gagal menyimpan foto!");
            }

            // Tandai bahwa ada foto baru yang disimpan
            $fotoBaru = $$target;
        }

        $sql = "UPDATE products
                SET nama_produk = ?,
                    harga = ?,
                    deskripsi = ?,
                    stok = ?,
                    kategori = ?,
                    foto = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sdsissi",
            $nama_produk,
            $harga,
            $deskripsi,
            $stok,
            $kategori,
            $namaFoto,
            $id
        );

        if ($stmt->execute()) {

            // Hapus foto lama jika ada foto baru
            if (
                !empty($fotoLama) &&
                $fotoLama !== $namaFoto &&
                strpos($fotoLama, 'uploads/') === 0
            ) {
                $pathFotoLama = __DIR__ . "/" . $fotoLama;

                if (is_file($pathFotoLama)) {
                    unlink($pathFotoLama);
                }
            }

            echo "<script>
                alert('Produk berhasil diperbarui!');   
                window.location='produk.php';
            </script>";
            exit;

        } else {

            // Hapus foto baru jika UPDATE database gagal
            if ($fotoBaru !== null) {

                $pathFotoBaru = __DIR__ . "/" . $fotoBaru;

                if (is_file($pathFotoBaru)) {
                    unlink($pathFotoBaru);
                }
            }

            echo "Gagal memperbarui produk: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Produk</title>

    <link rel="stylesheet" href="edit.css">
</head>

<body>

    <div class="edit-container">

        <header class="edit-header">
            <h1>Edit Produk</h1>
            <p>Perbarui informasi produk toko kamu.</p>
        </header>

        <form method="POST" class="edit-form" enctype="multipart/form-data">

            <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($produk['foto'] ?? '') ?>">

            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk"
                    value="<?= htmlspecialchars($produk['nama_produk']) ?>" placeholder="Masukkan nama produk" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($produk['harga']) ?>"
                    placeholder="Masukkan harga" min="1" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi produk..." maxlength="2000"
                    required><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" value="<?= htmlspecialchars($produk['stok']) ?>"
                    placeholder="Masukkan stok" min="0" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>

                    <option value="Clothing" <?= $produk['kategori'] == 'Clothing' ? 'selected' : '' ?>>
                        Clothing
                    </option>

                    <option value="Accessories" <?= $produk['kategori'] == 'Accessories' ? 'selected' : '' ?>>
                        Accessories
                    </option>

                    <option value="Shoes" <?= $produk['kategori'] == 'Shoes' ? 'selected' : '' ?>>
                        Shoes
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label for="foto">Foto Produk</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg, image/png, image/webp">
                <small>kosongkan jika tidak ingin mengganti foto</small>
            </div>

            <div class="form-actions">
                <a href="produk.php" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" name="update" class="btn-update">
                    Update Produk
                </button>
            </div>

        </form>

    </div>

</body>

</html>