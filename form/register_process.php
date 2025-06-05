<?php
include '../crud/connection.php';
session_start();

$nama = $_POST['nama_pengguna'];
$email = $_POST['email'];
$password = $_POST['password'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$cek = mysqli_query($conn, "SELECT * FROM pengguna WHERE email = '$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Email sudah digunakan. Silakan gunakan email lain!'); window.location.href='register.php';</script>";
    exit();
} else {
    $query = "INSERT INTO pengguna (nama_pengguna, email, password, jenis_kelamin) 
              VALUES ('$nama', '$email', '$password', '$jenis_kelamin')";

    if (mysqli_query($conn, $query)) {
        $result = mysqli_query($conn, "SELECT * FROM pengguna WHERE email='$email'");
        $user = mysqli_fetch_assoc($result);

        $_SESSION['email'] = $user['email'];
        $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
        $_SESSION['peran'] = $user['peran'];

        if ($user['peran'] == 'Admin') {
            header("location: ../crud/admin_panel.php");
            exit();
        } else if ($user['peran'] == 'Karyawan') {
            header("location: ../crud/staff_panel.php");
            exit();
        } else {
            header("location: ../home_page/home.php");
            exit();
        }

    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>