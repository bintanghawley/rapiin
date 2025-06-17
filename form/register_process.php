<?php
session_start();
include '../crud/connection.php';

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

        $_SESSION['id_pengguna'] = $user['id_pengguna'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
        $_SESSION['peran'] = $user['peran'];

        echo "<script>
            alert('Akun berhasil dibuat!');
        ";

        if ($user['peran'] == 'Admin') {
            echo "window.location.href = '../crud/admin_panel.php';";
        } else if ($user['peran'] == 'Karyawan') {
            echo "window.location.href = '../crud/staff_panel.php';";
        } else {
            echo "window.location.href = '../home_page/home.php';";
        }

        echo "</script>";
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>