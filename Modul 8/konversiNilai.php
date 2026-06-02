<?php
$nilai_angka = 85; 

echo "<h3>Konversi Nilai Angka ke Huruf</h3>";
echo "Nilai Angka: " . $nilai_angka . "<br>";

if ($nilai_angka >= 90 && $nilai_angka <= 100) {
    echo "Huruf Nilai: A";
} elseif ($nilai_angka >= 80 && $nilai_angka <= 89) {
    echo "Huruf Nilai: AB";
} elseif ($nilai_angka >= 70 && $nilai_angka <= 79) {
    echo "Huruf Nilai: B";
} elseif ($nilai_angka >= 60 && $nilai_angka <= 69) {
    echo "Huruf Nilai: BC";
} elseif ($nilai_angka >= 0 && $nilai_angka <= 59) {
    echo "Huruf Nilai: C";
} else {
    echo "Nilai tidak valid!";
}
?>