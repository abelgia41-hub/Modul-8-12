<?php
echo "<h3>Nomor 16: Menghitung Gaji Bersih Obi</h3>";

$gaji_pokok = 3250000;
$tunjangan = 1200000;  

$gaji_kotor = $gaji_pokok + $tunjangan;
$pajak = 0.10 * $gaji_kotor;
$gaji_bersih = $gaji_kotor - $pajak;

echo "Gaji Pokok: Rp " . number_format($gaji_pokok, 0, ',', '.') . "<br>";
echo "Tunjangan Jabatan: Rp " . number_format($tunjangan, 0, ',', '.') . "<br>";
echo "Gaji Kotor: Rp " . number_format($gaji_kotor, 0, ',', '.') . "<br>";
echo "Pajak Penghasilan (10%): Rp " . number_format($pajak, 0, ',', '.') . "<br>";
echo "<b>Gaji Bersih yang Diterima: Rp " . number_format($gaji_bersih, 0, ',', '.') . "</b><br>";
?>