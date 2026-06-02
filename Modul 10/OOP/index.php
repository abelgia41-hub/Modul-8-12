<?php
require_once 'kelas/Manusia.php';

$andi = new Manusia();
$andi->setNama("Andi Pratama");
echo "Nama Andi: " . $andi->getNama() . "<br>";

$budi = new Manusia();
$budi->setNama("Budi Santoso");
echo "Nama Budi: " . $budi->getNama() . "<br>";

echo "<hr>";

$saya = new Manusia();
$saya->setNama("Abelgis"); 
$saya->setUmur(18);                

echo "Identitas Saya:<br>";
echo "Nama: " . $saya->getNama() . "<br>";
echo "Umur: " . $saya->getUmur() . " tahun<br>";

echo $saya->tampilkanNIK() . "<br>";

echo "<hr>";

/* ================================================================
KESIMPULAN UJICOBA (Sesuai instruksi soal nomor 2):
1. Properti/Method berstatus 'public' bisa diakses langsung dari luar kelas (seperti setNama, getNama).
2. Properti/Method berstatus 'protected' atau 'private' (seperti variabel $nik atau fungsi getNIK) 
   TIDAK BISA diakses langsung menggunakan `$budi->nik` atau `$budi->getNIK()`. 
   Jika dipaksa akan memicu error. Solusinya harus menggunakan bantuan fungsi perantara berstatus 'public'.
================================================================
*/