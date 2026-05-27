<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["simpan"])) {
    $nama  = $_POST["nama"];
    $email = $_POST["email"];
    $nim   = $_POST["nim"];
    setcookie("nama",  $nama,  time() + 86400, "/");
    setcookie("email", $email, time() + 86400, "/");
    setcookie("nim",   $nim,   time() + 86400, "/");
    header("Location: cookies.php");
    exit();
}

if (isset($_GET["hapus"])) {
    setcookie("nama",  "", time() - 3600, "/");
    setcookie("email", "", time() - 3600, "/");
    setcookie("nim",   "", time() - 3600, "/");
    header("Location: cookies.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies – Identitas | Modul 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Modul <span>9</span></span>
    <nav>
        <a href="form_pendaftaran.html">Pendaftaran</a>
        <a href="login.php">Login</a>
        <a href="session_login.php">Session</a>
        <a href="cookies.php" class="active">Cookies</a>
        <a href="upload_gambar.php">Upload</a>
        <a href="galery.php">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>

<div class="container">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Cookies</h1>
        <p>Menyimpan data identitas di browser menggunakan PHP Cookies</p>
    </div>

    <div class="card">
        <?php if (isset($_COOKIE["nama"]) && !empty($_COOKIE["nama"])): ?>

            <div class="alert alert-success">Cookies ditemukan – data berhasil dimuat dari browser.</div>

            <p class="section-title">Data dari Cookies</p>
            <ul class="info-list">
                <li><span class="key">Nama</span>  <span class="value"><?php echo htmlspecialchars($_COOKIE["nama"]); ?></span></li>
                <li><span class="key">Email</span> <span class="value"><?php echo htmlspecialchars($_COOKIE["email"]); ?></span></li>
                <li><span class="key">NIM</span>   <span class="value"><?php echo htmlspecialchars($_COOKIE["nim"]); ?></span></li>
            </ul>

            <hr>
            <a href="cookies.php?hapus=1" class="btn btn-danger">Hapus Cookies</a>

        <?php else: ?>

            <div class="alert alert-info">Belum ada cookies. Silakan isi data di bawah ini.</div>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" placeholder="Nomor Induk Mahasiswa" required>
                </div>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan ke Cookies</button>
            </form>

        <?php endif; ?>
    </div>
</div>

</body>
</html>
