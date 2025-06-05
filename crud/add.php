<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_pengguna'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $peran = $_POST['peran'];

    $cek = $conn->query("SELECT * FROM pengguna WHERE email = '$email'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Email sudah digunakan. Silakan gunakan email lain!'); window.history.back();</script>";
        exit();
    }

    $sql = "INSERT INTO pengguna (nama_pengguna, email, password, jenis_kelamin, peran) VALUES ('$nama', '$email', '$password', '$jenis_kelamin', '$peran')";

    if ($conn->query($sql) === TRUE) {
        header('location: admin_panel.php');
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
    <title>Tambah Data</title>
    <link rel="stylesheet" href="data.css">
</head>
<body>
    <h1>Tambah Data Pengguna</h1>

        <form method="POST">
            <div class="form">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_pengguna" required placeholder="Masukkan nama lengkap">

                <label>Email</label>
                <input type="email" name="email" required placeholder="Masukkan email">

                <label>Password</label>
                <input type="text" name="password" required placeholder="Masukkan password">

                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="" disabled selected>Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label>Peran</label>
                <select name="peran" required>
                    <option value="" disabled selected>Pilih peran</option>
                    <option value="Admin">Admin</option>
                    <option value="Karyawan">Karyawan</option>
                    <option value="Pelanggan">Pelanggan</option>
                </select>
            </div>

            <a class="button" href="admin_panel.php">Kembali</a>
            <button type="submit" id="button">Tambah</button>
        </form>
</body>
</html>