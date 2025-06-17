<?php
include 'connection.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM cabang_kota WHERE id_kota = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kota'];
    $conn->query("UPDATE cabang_kota SET nama_kota='$nama' WHERE id_kota=$id");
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
    <h1>Edit Kota</h1>
    <form method="POST">
        <label>Nama Kota</label><br>
        <input type="text" name="nama_kota" value="<?= $data['nama_kota'] ?>" required><br><br>
        <a href="city_panel.php" class="button">Kembali</a>
        <button type="submit" class="button">Update</button>
    </form>
</div>
</body>
</html>