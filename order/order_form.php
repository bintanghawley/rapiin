<?php
session_start();
include '../crud/connection.php';

if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            window.location.href = '../home_page/home.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pesanan</title>
    <link rel="stylesheet" href="order_form.css">
</head>

<body>

    <form method="POST" action="order_process.php" enctype="multipart/form-data">

        <div id="layanan-wrapper">
            <?php
            $layanan = $conn->query("SELECT * FROM layanan");
            while ($row = $layanan->fetch_assoc()) {
                $id = $row['id_layanan'];
                $nama = htmlspecialchars($row['nama_layanan']);
                $harga = number_format($row['harga'], 0, ',', '.');

                echo "
        <div class='layanan-box'>
            <label for='layanan{$id}'>
                <input type='checkbox' name='layanan[]' value='{$id}' id='layanan{$id}'
                    data-harga='{$row['harga']}' onchange='toggleJumlah({$id})'>
                {$nama}
            </label>

            <div class='harga'>Rp {$harga}</div>

            <input type='number' name='jumlah[{$id}]' id='jumlah{$id}' min='1' value='1' disabled
                onchange='hitungTotal()'>
        </div>";
            }
            ?>
        </div>

        <div id="total-harga">Total: Rp 0</div>

        <label for="nomor_telepon">Nomor Telepon</label>
        <input type="text" name="nomor_telepon" id="nomor_telepon" required>

        <label for="jalan">Alamat Jalan</label>
        <input type="text" name="jalan" id="jalan" required>

        <label for="kecamatan">Kecamatan</label>
        <input type="text" name="kecamatan" id="kecamatan" required>

        <label for="id_kota">Pilih Kota</label>
        <select name="id_kota" id="id_kota" required>
            <option value="">Pilih Kota</option>
            <?php
            $kota = $conn->query("SELECT * FROM cabang_kota");
            while ($row = $kota->fetch_assoc()) {
                echo "<option value='{$row['id_kota']}'>{$row['nama_kota']}</option>";
            }
            ?>
        </select>

        <label for="kode_pos">Kode Pos</label>
        <input type="text" name="kode_pos" id="kode_pos" required>

        <label for="qr_code">QR Code</label>
        <img src="qr_code.png" alt="QR Code" class="qr-code">

        <label for="bukti_pembayaran">Upload Bukti Pembayaran</label>
        <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/*" required>

        <div class="button-group">
            <a href="../home_page/home.php" class="button-back">Kembali</a>
            <button type="submit" class="button-submit">Pesan Sekarang</button>
        </div>
    </form>

    <script src="count.js"></script>
</body>

</html>