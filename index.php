<?php
    $nama_produk ="";
    $harga = "";
    $deskripsi = "";

    $errors = [];
    $success ="";

    if (isset($_POST["submit"])) {
        $nama_produk = trim($_POST["nama_produk"]);
        $harga = $_POST["harga"];
        $deskripsi = trim($_POST["deskripsi"]);

        //Validasi Nama Produk
        if ($nama_produk == "") {
            $errors[] = "Nama produk wajib diisi!";
        }

        //Validasi Harga
        if ($harga = "" || !is_numeric($harga) || $harga < 0) {
            $errors[] = "Harga harus berupa angka dan tidak boleh negatif";
        }

        //Validasi Deskripsi
        if ($deskripsi == "") {
            $errors[] = "Deskripsi wajib diisi!";
        }
    }

    if (empty($errors)) {
        $conn = new mysqli(
            "localhost",
            "root",
            "",
            "belajar_mysql"
        );

        if ($conn->connect_error) {
            die("Koneksi gagal:" . $conn->connect_error);
        }
        
        $sql = "INSERT INTO products (nama_produk, harga, deskripsi) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sds",
            $nama_produk,
            $harga,
            $deskripsi
        );

        if ($stmt->execute()) {
            $success = "Produk berhasil ditambahkan!";
            $nama_produk = "";
            $harga = "";
            $deskripsi = "";
        } else {
            $errors[] = "Gagal menyimpan produk!";
        }

        $stmt->close();
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Tambah Produk</h1>
            <p>Masukkan informasi produk baru ke toko kamu.</p>
        </div>

        <?php if (!empty($errors)) : ?>
        <div class="error">
            <?php foreach ($errors as $error) : ?>
            <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>

        <?php if ($success != "") : ?>

        <div class=success>
            <?= htmlspecialchars($success) ?>
        </div>

        <?php endif; ?>

        <form action="" method="POST">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" placeholder="Contoh: Hoodie Premium">
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" placeholder="Contoh: 150000">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi produk..."></textarea>
            </div>

            <button type="submit" name="submit">
                Simpan Produk
            </button>

        </form>

    </div>

</body>

</html>