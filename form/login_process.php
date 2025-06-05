<?php
include '../crud/connection.php';
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM pengguna WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    $_SESSION['email'] = $user['email'];
    $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
    $_SESSION['peran'] = $user['peran'];
    $_SESSION['id_pengguna'] = $user['id_pengguna'];

    if ($user['peran'] == 'Admin') {
        header("location: ../crud/admin_panel.php");
        exit();
    } else if ($user['peran'] == 'Karyawan') {
        header("location: ../crud/staff_panel.php");
        exit();
    } else if ($user['peran'] == 'Pelanggan') {
        header("location: ../home_page/home.php");
        exit();
    }

} else {
    echo "<script>alert('Email atau password salah!'); window.location.href='login.php';</script>";
    exit();
}
?>