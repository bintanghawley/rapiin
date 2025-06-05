<?php
include 'connection.php';

if (isset($_GET['id_pengguna'])) {
    $id = $_GET['id_pengguna'];
    $sql = "DELETE FROM pengguna WHERE id_pengguna=$id";
    if ($conn->query($sql) === TRUE) {
        header('location: admin_panel.php');
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>