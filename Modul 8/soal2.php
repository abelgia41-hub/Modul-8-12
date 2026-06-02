<?php
echo "<h3>Nomor 17: Analisis Pecahan Uang Ani</h3>";

$uang_tarik = 1387500; 
echo "Total Uang yang Diambil: Rp " . number_format($uang_tarik, 0, ',', '.') . "<br><br>";
echo "<b>Banyaknya pecahan uang:</b><br>";

$pecahan = array(100000, 50000, 20000, 10000, 5000, 2000, 500);

foreach ($pecahan as $nilai) {
    $jumlah_lembar = floor($uang_tarik / $nilai);
    
    $uang_tarik = $uang_tarik % $nilai;
    
    if ($jumlah_lembar > 0) {
        if ($nilai >= 2000) {
            echo "Pecahan Rp " . number_format($nilai, 0, ',', '.') . " : " . $jumlah_lembar . " lembar<br>";
        } else {
            echo "Pecahan Rp " . number_format($nilai, 0, ',', '.') . " : " . $jumlah_lembar . " koin<br>";
        }
    }
}
?>