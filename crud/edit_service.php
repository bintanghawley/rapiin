<?php
include 'connection.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM layanan WHERE id_layanan = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $satuan = $_POST['satuan'];

    if ($_FILES['gambar']['name']) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $gambar);
        $conn->query("UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi', harga=$harga, satuan='$satuan', gambar='$gambar' WHERE id_layanan=$id");
    } else {
        $conn->query("UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi', harga=$harga, satuan='$satuan' WHERE id_layanan=$id");
    }

    header("Location: service_panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="service.css">
</head>

<body>
    <div class="main-content">
        <h1>Edit Layanan</h1>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Layanan</label><br>
            <input type="text" name="nama_layanan" value="<?= $data['nama_layanan'] ?>" required><br><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea><br><br>
            <label>Harga</label><br>
            <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br><br>
            <label>Satuan</label><br>
            <input type="text" name="satuan" value="<?= $data['satuan'] ?>" required><br><br>
            <label>Gambar</label><br>
            <input type="file" name="gambar"><br><br>
            <?php if ($data['gambar']): ?>
                <small>Gambar saat ini: <?= $data['gambar'] ?></small><br>
                <img src="uploads/<?= $data['gambar'] ?>" alt="Preview" width="150"><br><br>
            <?php endif; ?>
            <div class="button-group">
                <a class="button-back" href="service_panel.php">Kembali</a>
                <button type="submit" class="button-submit">Ubah</button>
            </div>
        </form>
    </div>
</body>

</html>