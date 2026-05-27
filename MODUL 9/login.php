<?php
function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$nameErr = $passErr = "";
$name = $pass = "";
$loginOk = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["u"])) {
        $nameErr = "Username tidak boleh kosong";
    } else {
        $name = bersihkan_input($_POST["u"]);
    }
    if (empty($_POST["p"])) {
        $passErr = "Password tidak boleh kosong";
    } else {
        $pass = bersihkan_input($_POST["p"]);
    }
    if (empty($nameErr) && empty($passErr)) {
        $loginOk = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Modul 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Modul <span>9</span></span>
    <nav>
        <a href="form_pendaftaran.html">Pendaftaran</a>
        <a href="login.php" class="active">Login</a>
        <a href="session_login.php">Session</a>
        <a href="cookies.php">Cookies</a>
        <a href="upload_gambar.php">Upload</a>
        <a href="galery.php">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>

<div class="container" style="max-width:460px;">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Login</h1>
        <p>Form login dengan validasi input PHP</p>
    </div>

    <div class="card">

        <?php if ($loginOk): ?>
            <div class="alert alert-success">Login berhasil! Selamat datang, <strong><?php echo $name; ?></strong></div>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="u" placeholder="Masukkan username"
                       value="<?php echo htmlspecialchars($name); ?>">
                <?php if ($nameErr): ?><div class="error"><?php echo $nameErr; ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="p" placeholder="Masukkan password">
                <?php if ($passErr): ?><div class="error"><?php echo $passErr; ?></div><?php endif; ?>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Login</button>
                <button type="reset"  class="btn btn-secondary">Reset</button>
            </div>
        </form>

    </div>
</div>

</body>
</html>
