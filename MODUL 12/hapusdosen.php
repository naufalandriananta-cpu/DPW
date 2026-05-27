<?php
  include("koneksi.php");

  if (isset($_GET["idDosen"])) {
    $id = $_GET["idDosen"];

    $stmt = mysqli_prepare($con, "DELETE FROM t_dosen WHERE idDosen = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
  }

  header("location:viewdosen.php?msg=Data dosen berhasil dihapus!");
?>
