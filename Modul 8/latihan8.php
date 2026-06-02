<?php

$array = array(
    "2A" => array("udin", "ismail", "Abelgis"),
    "2B" => array("lukman", "fajri", "mahmud")
);

echo "<b>Menampilkan data array:</b><br>";
echo "<pre>";
print_r($array);
echo "</pre>";
echo "<hr>";


echo "<b>Menampilkan kelas 2A:</b><br>";
echo "<pre>";
print_r($array['2A']);
echo "</pre>";
echo "<hr>";


echo "Siswa kelas 2A indeks 0: " . $array['2A'][0] . "<br>";


echo "Menampilkan Fajri: " . $array['2B'][1] . "<br>";


echo "Menampilkan Abelgis: " . $array['2A'][2] . "<br>";
echo "<hr>";

$array_simple = [
    "2A" => ["udin", "ismail", "adi"],
    "2B" => ["Lukman", "fajri", "mahmud"]
];

echo "<b>Menampilkan Array Simple (Modern):</b><br>";
echo "<pre>";
print_r($array_simple);
echo "</pre>";
?>