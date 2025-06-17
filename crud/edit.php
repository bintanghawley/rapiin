<?php
include 'connection.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM pengguna WHERE id_pengguna = $id");
if ($result->num_rows === 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin_panel.php';</script>";
    exit();
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_pengguna'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $peran = $_POST['peran'];

    $cek_email = $conn->query("SELECT id_pengguna FROM pengguna WHERE email = '$email' AND id_pengguna != $id");

    if ($cek_email->num_rows > 0) {
        echo "<script>alert('Email sudah digunakan oleh pengguna lain!'); window.history.back();</script>";
        exit();
    }

    $sql = "UPDATE pengguna SET 
    nama_pengguna = '$nama',
    email = '$email',
    password = '$password',
    jenis_kelamin = '$jenis_kelamin',
    peran = '$peran'
    WHERE id_pengguna = $id";

    if ($conn->query($sql) === TRUE) {
        header('location: profile.php');
        exit();
    } else {
        echo "<script>alert('Terjadi kesalahan: " . $conn->error . "'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="data.css">
</head>

<body>
    <h1>Edit Data Pengguna</h1>

    <form method="POST">
        <div class="form">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_pengguna" required value="<?= $row['nama_pengguna']; ?>">

            <label>Email</label>
            <input type="email" name="email" required value="<?= $row['email']; ?>">

            <label>Password</label>
            <input type="text" name="password" required value="<?= $row['password']; ?>">

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= $row['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $row['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>

            <label>Peran</label>
            <select name="peran" required>
                <option value="Admin" <?= $row['peran'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="Karyawan" <?= $row['peran'] == 'Karyawan' ? 'selected' : ''; ?>>Karyawan</option>
                <option value="Pelanggan" <?= $row['peran'] == 'Pelanggan' ? 'selected' : ''; ?>>Pelanggan</option>
            </select>
        </div>
        <div class="button-group">
            <a class="button-back" href="admin_panel.php">Kembali</a>
            <button type="submit" class="button-submit">Ubah</button>
        </div>
    </form>
</body>

</html>