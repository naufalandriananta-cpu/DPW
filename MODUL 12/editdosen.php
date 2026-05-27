<?php
  include 'koneksi.php';

  if (isset($_GET['idDosen'])) {
    $id = $_GET["idDosen"];

    $stmt = mysqli_prepare($con, "SELECT * FROM t_dosen WHERE idDosen = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        mysqli_stmt_close($stmt);
        header("location:viewdosen.php");
        exit;
    }
    mysqli_stmt_close($stmt);
  } else {
    header("location:viewdosen.php");
    exit;
  }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen (OOP) — SIA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="brand">SIA OOP <span>| Sistem Informasi Akademik</span></div>
        <ul class="nav-links">
            <li><a href="index.php"> Dashboard</a></li>
            <li><a href="viewdosen.php" class="active"> Dosen</a></li>
            <li><a href="viewmahasiswa.php"> Mahasiswa</a></li>
            <li><a href="viewmatakuliah.php"> Mata Kuliah</a></li>
        </ul>
    </nav>

    <div class="page-header fade-in">
        <h1>Edit Data Dosen (OOP)</h1>
        <p>Ubah informasi data dosen</p>
    </div>

    <div class="card form-card fade-in">
        <div class="form-title"> Edit Data Dosen</div>
        <form action="proses_editdosen.php" method="post">
            <input type="hidden" name="idDosen" value="<?php echo $data['idDosen']; ?>">
            <div class="form-group">
                <label for="namaDosen">Nama Dosen</label>
                <input type="text" name="namaDosen" id="namaDosen" value="<?php echo htmlspecialchars($data['namaDosen']); ?>" required>
            </div>
            <div class="form-group">
                <label for="noHP">No HP</label>
                <input type="tel" name="noHP" id="noHP" value="<?php echo htmlspecialchars($data['noHP']); ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" name="edit" class="btn btn-success"> Update Data</button>
                <a href="viewdosen.php" class="btn btn-danger">← Batal</a>
            </div>
        </form>
    </div>

    <div class="footer">
        &copy; <?php echo date('Y'); ?> Sistem Informasi Akademik
    </div>
</body>
</html>
