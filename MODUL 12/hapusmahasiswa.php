<?php
  include("koneksi.php");

  if (isset($_GET["npm"])) {
    $npm = $_GET["npm"];

    $stmt = mysqli_prepare($con, "DELETE FROM t_mahasiswa WHERE npm = ?");
    mysqli_stmt_bind_param($stmt, "i", $npm);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
  }

  header("location:viewmahasiswa.php?msg=Data mahasiswa berhasil dihapus!");
?>
