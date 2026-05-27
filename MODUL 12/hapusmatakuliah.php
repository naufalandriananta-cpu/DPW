<?php
  include("koneksi.php");

  if (isset($_GET["kodeMK"])) {
    $kodeMK = $_GET["kodeMK"];

    $stmt = mysqli_prepare($con, "DELETE FROM t_matakuliah WHERE kodeMK = ?");
    mysqli_stmt_bind_param($stmt, "i", $kodeMK);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
  }

  header("location:viewmatakuliah.php?msg=Data mata kuliah berhasil dihapus!");
?>
