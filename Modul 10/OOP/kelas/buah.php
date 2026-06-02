<?php
class buah
{
    public $nama;
    public $warna;
    public $berat;
}

$mango = new buah();
$mango->nama = 'Mango';
$mango->warna = 'Yellow'; 
$mango->berat = '300';

echo "<h3>Hasil buah.php (Sudah Diperbaiki)</h3>";
echo "Nama Buah: " . $mango->nama . "<br>";
echo "Warna: " . $mango->warna . "<br>";
echo "Berat: " . $mango->berat . " gram<br>";