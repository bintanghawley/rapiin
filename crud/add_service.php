<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $satuan = $_POST['satuan'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $gambar);

    $conn->query("INSERT INTO layanan (nama_layanan, deskripsi, harga, satuan, gambar) VALUES ('$nama', '$deskripsi', $harga, '$satuan', '$gambar')");
    header("Location: service_panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapiin</title>
    <link rel="stylesheet" href="service.css">
</head>

<body>
    <div class="main-content">
        <h1>Tambah Layanan</h1>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Layanan</label><br>
            <input type="text" name="nama_layanan" required><br><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi" required></textarea><br><br>
            <label>Harga</label><br>
            <input type="number" name="harga" required><br><br>
            <label>Satuan</label><br>
            <input type="text" name="satuan" required><br><br>
            <label>Gambar</label><br>
            <input type="file" name="gambar" required><br><br>
            <div class="button-group">
                <a class="button-back" href="service_panel.php">Kembali</a>
                <button type="submit" class="button-submit">Tambah</button>
            </div>
        </form>
    </div>
</body>

</html>