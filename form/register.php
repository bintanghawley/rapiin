<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>
    <div class="background"></div>
    <form method="POST" action="register_process.php">
        <h1>Buat Akun Baru</h1>

        <div class="form">
            <label>Nama Lengkap</label>
            <input type="text" id="nama" name="nama_pengguna" required placeholder="Masukan nama lengkap">
        </div>

        <div class="form">
            <label>Email</label>
            <input type="email" id="email" name="email" required placeholder="Masukan email">
        </div>

        <div class="form">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="" disabled selected>Pilih jenis kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form">
            <label>Password</label>
            <input type="password" id="password" name="password" required placeholder="Masukan password">
        </div>

        <div class="form">
            <label>Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" required
                placeholder="Masukan ulang password">
        </div>

        <div class="form">
            <input type="checkbox" onclick="showHide()"> Tampilkan Password
        </div>

        <button type="submit" id="button">Daftar</button>

        <div class="back-home">
            <a href="../home_page/home.php">← Kembali ke Beranda</a>
        </div>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </form>
    <script src="password_match.js"></script>
    <script src="show_hide.js"></script>
</body>

</html>