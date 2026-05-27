<?php
  //variabel koneksi dengan database mysql
  $host = "localhost";
  $user = "root";
  $pass = "";
  $db = "db_akademik";
  $port = 3306;

 $koneksi = mysqli_connect($host, $user, $pass, $db, $port);
 $link = $koneksi;

  //periksa koneksi, jika gagal akan menampilkan pesan error
  if(!$link) {
    die ("Koneksi dengan database gagal: ".mysqli_connect_errno().
    " - ".mysqli_connect_error());
  }
?>
