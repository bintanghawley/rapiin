<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            window.location.href = 'review.php';
          </script>";
    exit;
}
$id_pengguna = $_SESSION['id_pengguna'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <h1>Berikan Ulasan</h1>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="review_form.css">
</head>

<body>
    <form action="review_process.php" method="POST">

        <label for="rating">Rating (1-5):</label>
        <input type="number" name="rating" min="1" max="5" required><br>

        <label for="komentar">Komentar:</label><br>
        <textarea name="komentar" rows="4" required></textarea><br>

        <button type="submit">Kirim Ulasan</button>
    </form>
</body>
</html>