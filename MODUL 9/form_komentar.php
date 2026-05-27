<?php
function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$name = $email = $comment = "";
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = bersihkan_input($_POST["name"]);
    $email   = bersihkan_input($_POST["email"]);
    $comment = bersihkan_input($_POST["comment"]);
    $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Komentar | Modul 9</title>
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
        <h1>Form Komentar</h1>
        <p>Kirim komentar dengan sanitasi input PHP</p>
    </div>

    <div class="card">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" placeholder="Nama lengkap Anda"
                       value="<?php echo htmlspecialchars($name); ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="text" name="email" placeholder="contoh@email.com"
                       value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <div class="form-group">
                <label>Komentar</label>
                <textarea name="comment" placeholder="Tulis komentar Anda di sini..."><?php echo htmlspecialchars($comment); ?></textarea>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                <button type="reset"  class="btn btn-secondary">Bersihkan</button>
            </div>
        </form>

        <?php if ($submitted): ?>
            <hr>
            <p class="section-title">Hasil Komentar</p>
            <ul class="info-list">
                <li><span class="key">Nama</span>     <span class="value"><?php echo $name; ?></span></li>
                <li><span class="key">Email</span>    <span class="value"><?php echo $email; ?></span></li>
                <li><span class="key">Komentar</span> <span class="value"><?php echo $comment; ?></span></li>
            </ul>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
