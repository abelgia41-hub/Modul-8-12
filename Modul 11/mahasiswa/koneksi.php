<?php
$host     = "localhost";
$username = "root";
$password = ""; 
$database = "db_modul11"; 

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
echo "Cihuyyyy Koneksi ke database db_modul11 BERHASIL! 😎";
?>