<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pendaftaran | Modul 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Modul <span>9</span></span>
    <nav>
        <a href="form_pendaftaran.html" class="active">Pendaftaran</a>
        <a href="login.php">Login</a>
        <a href="session_login.php">Session</a>
        <a href="cookies.php">Cookies</a>
        <a href="upload_gambar.php">Upload</a>
        <a href="galery.php">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>

<div class="container" style="max-width:600px;">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Hasil Pendaftaran</h1>
        <p>Data yang dikirimkan melalui form pendaftaran</p>
    </div>

    <div class="card">
        <div class="alert alert-success">Pendaftaran berhasil! Selamat datang, <strong><?php echo htmlspecialchars($_POST["nama"] ?? ""); ?></strong></div>

        <p class="section-title">Data Mahasiswa</p>
        <ul class="info-list">
            <li><span class="key">NIM</span>               <span class="value"><?php echo htmlspecialchars($_POST["nim"] ?? ""); ?></span></li>
            <li><span class="key">Nama</span>              <span class="value"><?php echo htmlspecialchars($_POST["nama"] ?? ""); ?></span></li>
            <li><span class="key">Email</span>             <span class="value"><?php echo htmlspecialchars($_POST["email"] ?? ""); ?></span></li>
            <li><span class="key">Tempat Lahir</span>     <span class="value"><?php echo htmlspecialchars($_POST["tempat"] ?? ""); ?></span></li>
            <li><span class="key">Tanggal Lahir</span>    <span class="value"><?php echo htmlspecialchars($_POST["ttl"] ?? ""); ?></span></li>
            <li><span class="key">Alamat</span>           <span class="value"><?php echo htmlspecialchars($_POST["alamat"] ?? ""); ?></span></li>
            <li><span class="key">Jenis Kelamin</span>    <span class="value"><?php echo htmlspecialchars($_POST["gender"] ?? ""); ?></span></li>
        </ul>

        <hr>

        <p class="section-title">Debug – Data POST</p>
        <pre><?php print_r($_POST); ?></pre>

        <hr>
        <a href="form_pendaftaran.html" class="btn btn-secondary">Kembali ke Form</a>
    </div>
</div>

</body>
</html>
