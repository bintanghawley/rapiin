<?php
session_start();
include '../crud/connection.php';

$id_pengguna = $_SESSION['id_pengguna'];
$nomor_telepon = $_POST['nomor_telepon'];
$jalan = $_POST['jalan'];
$kecamatan = $_POST['kecamatan'];
$id_kota = $_POST['id_kota'];
$kode_pos = $_POST['kode_pos'];
$layanan = $_POST['layanan'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

$total_harga = 0;

foreach ($layanan as $id_layanan) {
    $qty = (int)($jumlah[$id_layanan] ?? 1);
    $result = $conn->query("SELECT harga FROM layanan WHERE id_layanan = '$id_layanan'");
    $data = $result->fetch_assoc();
    $harga = $data['harga'];
    $total_harga += $harga * $qty;
}

$upload_dir = 'uploads/';
$bukti_name = uniqid() . "_" . basename($_FILES['bukti_pembayaran']['name']);
$upload_file = $upload_dir . $bukti_name;

if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $upload_file)) {
    $sql = "INSERT INTO pesanan (id_pengguna, nomor_telepon, jalan, kecamatan, id_kota, kode_pos, bukti_pembayaran, total_harga)
            VALUES ('$id_pengguna', '$nomor_telepon', '$jalan', '$kecamatan', '$id_kota', '$kode_pos', '$bukti_name', '$total_harga')";

    if ($conn->query($sql) === TRUE) {
        $id_pesanan = $conn->insert_id;

        foreach ($layanan as $id_layanan) {
            $qty = (int)($jumlah[$id_layanan] ?? 1);
            $conn->query("INSERT INTO pesanan_layanan (id_pesanan, id_layanan, jumlah) VALUES ('$id_pesanan', '$id_layanan', '$qty')");
        }

        echo "<script>
                alert('Pesanan berhasil dikirim!');
                window.location.href = '../home_page/home.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menyimpan pesanan: " . addslashes($conn->error) . "'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Gagal upload bukti pembayaran'); window.history.back();</script>";
}
?>