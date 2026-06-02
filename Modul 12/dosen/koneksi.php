<?php
$host = "localhost";
$user = "root";          
$pass = "";              
$name = "db_modul11";

$koneksi = new mysqli($host, $user, $pass, $name);

if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

echo "Cihuyyyy Koneksi ke database db_modul11 BERHASIL! 😎";
?>