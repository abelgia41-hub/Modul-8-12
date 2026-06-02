<?php

$namaBuah = array("Nanas", "Mangga", "jeruk", "Apel", "Melon", "Manggis");


echo "saya suka " . $namaBuah[0] . ", " . $namaBuah[1] . " dan " . $namaBuah[2] . ".<br>";


echo "saya suka " . $namaBuah[1] . "<br>"; 
echo "saya suka " . $namaBuah[2] . "<br>"; 
echo "saya suka " . $namaBuah[3] . "<br>"; 
echo "saya suka " . $namaBuah[4] . "<br>"; 

echo "<hr>";


$umur = array("andi" => "35 Tahun", "Ben" => "37 Tahun", "Joe" => "40 Tahun");


$umur['ahmad'] = "50 Tahun"; 


echo "Umur andi adalah " . $umur['andi'] . "<br><br>";


echo "<b>Tampilkan Semua Umur:</b><br>";
foreach ($umur as $nama => $nilai_umur) {
    echo "Umur " . ucfirst($nama) . " adalah " . $nilai_umur . "<br>";
}
?>