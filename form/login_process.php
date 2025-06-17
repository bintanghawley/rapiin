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

    echo "<script>
        alert('Anda berhasil login!');
    ";

    if ($user['peran'] == 'Admin') {
        echo "window.location.href = '../crud/admin_panel.php';";
    } else if ($user['peran'] == 'Karyawan') {
        echo "window.location.href = '../crud/staff_panel.php';";
    } else if ($user['peran'] == 'Pelanggan') {
        echo "window.location.href = '../home_page/home.php';";
    }

    echo "</script>";
    exit();
} else {
    echo "<script>alert('Email atau password salah!'); window.location.href='login.php';</script>";
    exit();
}
?>