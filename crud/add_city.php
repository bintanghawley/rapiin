<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kota'];
    $conn->query("INSERT INTO cabang_kota (nama_kota) VALUES ('$nama')");
    header("Location: city_panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="city.css">
</head>
<body>
<div class="main-content">
    <h1>Tambah Kota</h1>
    <form method="POST">
        <label>Nama Kota</label>
        <input type="text" name="nama_kota" required>
        <div class="button-group">
            <a href="city_panel.php" class="button-back">Kembali</a>
            <button type="submit" class="button-submit">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>