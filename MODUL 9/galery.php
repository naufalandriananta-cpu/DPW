<?php
$images = array_filter((array)glob('gambar/*'), 'is_file');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Gambar | Modul 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <span class="brand">Modul <span>9</span></span>
    <nav>
        <a href="form_pendaftaran.html">Pendaftaran</a>
        <a href="login.php">Login</a>
        <a href="session_login.php">Session</a>
        <a href="cookies.php">Cookies</a>
        <a href="upload_gambar.php">Upload</a>
        <a href="galery.php" class="active">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>
<div class="container">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Galeri Gambar</h1>
        <p>Menampilkan gambar dari folder <code style="color:var(--accent)">gambar/</code></p>
    </div>
    <div class="card">
        <?php if (empty($images)): ?>
            <div class="alert alert-warning" style="text-align:center">
                Belum ada gambar. <a href="upload_gambar.php" style="color:var(--accent)">Upload sekarang</a>
            </div>
        <?php else: ?>
            <p class="section-title"><?php echo count($images); ?> Gambar</p>
            <div class="gallery-grid">
                <?php foreach ($images as $f): ?>
                    <div class="gallery-item">
                        <img src="<?php echo htmlspecialchars($f); ?>" alt="<?php echo htmlspecialchars(basename($f)); ?>">
                        <small><?php echo htmlspecialchars(basename($f)); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <a href="upload_gambar.php" class="btn btn-primary">Upload Gambar Baru</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
