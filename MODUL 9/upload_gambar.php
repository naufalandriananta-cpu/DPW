<?php
$target_dir = "gambar/";
$uploadOk   = 1;
$pesan      = "";
$pesanType  = "info";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["gambar"])) {
    $target_file   = $target_dir . basename($_FILES["gambar"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if ($check !== false) {
        $pesan .= "File adalah gambar (" . $check["mime"] . ").<br>";
    } else {
        $pesan .= "File bukan gambar.<br>";
        $uploadOk = 0;
    }

    if (file_exists($target_file)) {
        $pesan .= "File sudah ada di server.<br>";
        $uploadOk = 0;
    }

    if ($_FILES["gambar"]["size"] > 500000) {
        $pesan .= "Ukuran file terlalu besar (maks 500 KB).<br>";
        $uploadOk = 0;
    }

    if (!in_array($imageFileType, ["jpg","jpeg","png","gif"])) {
        $pesan .= "Format tidak didukung. Gunakan JPG, PNG, atau GIF.<br>";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $pesan .= "Upload gagal.";
        $pesanType = "danger";
    } else {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $pesan .= "File <strong>" . htmlspecialchars(basename($_FILES["gambar"]["name"])) . "</strong> berhasil diupload!";
            $pesanType = "success";
        } else {
            $pesan .= "Terjadi error saat upload.";
            $pesanType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar | Modul 9</title>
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
        <a href="upload_gambar.php" class="active">Upload</a>
        <a href="galery.php">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>

<div class="container" style="max-width:560px;">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Upload Gambar</h1>
        <p>Upload file gambar ke server menggunakan PHP</p>
    </div>

    <div class="card">

        <?php if (!empty($pesan)): ?>
            <div class="alert alert-<?php echo $pesanType; ?>"><?php echo $pesan; ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
              method="post" enctype="multipart/form-data">
            <div class="upload-zone">
                <div style="font-size:2.5rem;margin-bottom:8px;"></div>
                <p style="font-size:.9rem;">Pilih gambar untuk diupload</p>
                <p style="font-size:.78rem;color:var(--muted);margin-top:4px;">JPG, PNG, GIF – maks 500 KB</p>
                <input type="file" name="gambar" id="gambar" accept="image/*">
            </div>
            <div style="margin-top:20px;">
                <button type="submit" name="submit" class="btn btn-primary">Upload Sekarang</button>
                <a href="galery.php" class="btn btn-secondary">Lihat Galeri</a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
