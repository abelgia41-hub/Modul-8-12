<?php
echo "<h3>Nomor 18: Data Nilai Akhir Kelas Kecil</h3>";


$kelas_kecil = array(
    1 => array("nama" => "Adi", "poin" => 75),
    2 => array("nama" => "Joni", "poin" => 80),
    3 => array("nama" => "Jihan", "poin" => 65),
    4 => array("nama" => "Aya", "poin" => 70),
    5 => array("nama" => "Ita", "poin" => 85),
    6 => array("nama" => "Budi", "poin" => 90),
    7 => array("nama" => "Tini", "poin" => 95),
    8 => array("nama" => "Sari", "poin" => 65)
);


echo "<b>a) Poin siswa dengan nomor urut 5:</b><br>";
echo "Nama: " . $kelas_kecil[5]['nama'] . " | Poin: " . $kelas_kecil[5]['poin'] . "<br><br>";


echo "<b>b) Nama siswa yang memiliki poin 90:</b><br>";
foreach ($kelas_kecil as $no => $siswa) {
    if ($siswa['poin'] == 90) {
        echo "- " . $siswa['nama'] . "<br>";
    }
}
echo "<br>";

echo "<b>c) Nama siswa yang memiliki poin 100:</b><br>";
$ketemu = false;
foreach ($kelas_kecil as $no => $siswa) {
    if ($siswa['poin'] == 100) {
        echo "- " . $siswa['nama'] . "<br>";
        $ketemu = true;
    }
}
if (!$ketemu) {
    echo "Hasil: tidak ada<br>"; 
}
?>