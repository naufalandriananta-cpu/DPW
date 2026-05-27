<?php
session_start();

function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$loginMsg = "";

// Logout
if (isset($_SESSION["username"]) && isset($_GET["logout"])) {
    session_destroy();
    header("Location: session_login.php");
    exit();
}

// Proses login
if (!isset($_SESSION["username"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (empty($_POST["u"])) throw new Exception("Masukkan username!");
        if (empty($_POST["p"])) throw new Exception("Masukkan password!");

        $username = bersihkan_input($_POST["u"]);
        $password = bersihkan_input($_POST["p"]);

        if ($username == "admin" && $password == "admin") {
            $_SESSION["username"] = $username;
            header("Location: session_login.php");
            exit();
        } else {
            throw new Exception("Username atau password salah!");
        }
    } catch (Exception $e) {
        $loginMsg = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_SESSION["username"]) ? "Dashboard" : "Login Session"; ?> | Modul 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Modul <span>9</span></span>
    <nav>
        <a href="form_pendaftaran.html">Pendaftaran</a>
        <a href="login.php">Login</a>
        <a href="session_login.php" class="active">Session</a>
        <a href="cookies.php">Cookies</a>
        <a href="upload_gambar.php">Upload</a>
        <a href="galery.php">Galeri</a>
        <a href="json_data.php">JSON</a>
    </nav>
</nav>

<div class="container" style="max-width:500px;">

<?php if (isset($_SESSION["username"])): ?>

    <div class="page-header">
        <span class="badge">Logged In</span>
        <h1>Dashboard</h1>
        <p>Anda berhasil masuk menggunakan session</p>
    </div>

    <div class="card">
        <div class="alert alert-success">Selamat datang, <strong><?php echo $_SESSION["username"]; ?></strong>!</div>
        <ul class="info-list">
            <li><span class="key">Username</span>   <span class="value"><?php echo $_SESSION["username"]; ?></span></li>
            <li><span class="key">Session ID</span> <span class="value" style="font-size:.8rem;word-break:break-all;"><?php echo session_id(); ?></span></li>
            <li><span class="key">Waktu Login</span><span class="value"><?php echo date("d M Y, H:i:s"); ?></span></li>
        </ul>
        <hr>
        <a href="session_login.php?logout=1" class="btn btn-danger">Logout</a>
    </div>

<?php else: ?>

    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>Login Session</h1>
        <p>Autentikasi menggunakan PHP Session &amp; Exception Handling</p>
    </div>

    <div class="card">
        <?php if (!empty($loginMsg)): ?>
            <div class="alert alert-danger"><?php echo $loginMsg; ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="u" placeholder="Masukkan username" autocomplete="username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="p" placeholder="Masukkan password" autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
        </form>

        <hr>
        <div class="alert alert-info" style="margin-bottom:0">
            Gunakan: <strong>admin</strong> / <strong>admin</strong>
        </div>
    </div>

<?php endif; ?>
</div>

</body>
</html>
