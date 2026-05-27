<?php
require_once('kelas/Manusia.php');

$naufal = new Manusia();
$naufal->setNama("Naufal ");
$naufal->setUmur(20);

$agus = new Manusia();
$agus->setNama("Agus Kopling");
$agus->setUmur(19);

echo "Identitas Naufal:<br>";
echo "Nama: " . $naufal->getNama() . "<br>";

echo "<br>Identitas Agus Kopling:<br>";
echo "Nama: " . $agus->getNama() . "<br>";
echo "Umur: " . $agus->getUmur() . " tahun<br>";
echo "NIK: " . $agus->getNIK() . "<br>";
?>