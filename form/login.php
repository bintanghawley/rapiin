<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="background"></div>
    <form method="POST" action="login_process.php">
        <h1>Login Akun</h1>

        <div class="form">
            <label>Email</label>
            <input type="email" id="email" name="email" required placeholder="Masukan email">
        </div>

        <div class="form">
            <label>Password</label>
            <input type="password" id="password" name="password" required placeholder="Masukan password">
        </div>

        <div class="form">
            <input type="checkbox" onclick="showHide()"> Tampilkan Password
        </div>

        <button type="submit" id="button">Login</button>

        <div class="back-home">
            <a href="../home_page/home.php">← Kembali ke Beranda</a>
        </div>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </form>
    <script src="show_hide.js"></script>
</body>

</html>