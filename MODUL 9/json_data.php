<?php
$data = [
    ["nama"=>"Naufa",  "umur"=>19], ["nama"=>"Heru",   "umur"=>21],
    ["nama"=>"Kevin",  "umur"=>19], ["nama"=>"Iqbal",   "umur"=>22],
    ["nama"=>"Arkan",  "umur"=>20], ["nama"=>"Hafiz",   "umur"=>23],
    ["nama"=>"Habibi", "umur"=>21], ["nama"=>"Retno",   "umur"=>24],
    ["nama"=>"Syahrul","umur"=>19], ["nama"=>"Luis",    "umur"=>22],
    ["nama"=>"Angga",  "umur"=>20], ["nama"=>"Ubaid",   "umur"=>21],
    ["nama"=>"Fauzan", "umur"=>23], ["nama"=>"Sean",    "umur"=>18],
    ["nama"=>"Ova",    "umur"=>25],
];
$json = json_encode($data, JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSON Data | Modul 9</title>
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
        <a href="galery.php">Galeri</a>
        <a href="json_data.php" class="active">JSON</a>
    </nav>
</nav>
<div class="container">
    <div class="page-header">
        <span class="badge">Modul 9</span>
        <h1>JSON Data</h1>
        <p>Konversi array PHP ke format JSON menggunakan <code style="color:var(--accent)">json_encode()</code></p>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <p class="section-title">Tabel Data (Array)</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Umur</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $i => $row): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($row["nama"]); ?></td>
                        <td><?php echo $row["umur"]; ?> tahun</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <p class="section-title">PHP print_r()</p>
        <pre><?php print_r($data); ?></pre>
    </div>

    <div class="card">
        <p class="section-title">JSON Output</p>
        <pre><?php echo htmlspecialchars($json); ?></pre>
    </div>
</div>
</body>
</html>
