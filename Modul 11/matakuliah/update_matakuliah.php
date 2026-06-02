<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_POST['submit'])) {
    $id     = $_POST['kodeMK'];
    $namaMK = $_POST['namaMK'];
    $sks    = $_POST['sks'];
    $jam    = $_POST['jam'];

    $query = "UPDATE t_matakuliah SET namaMK = '$namaMK', sks = '$sks', jam = '$jam' WHERE kodeMK = '$id'";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: viewmatakuliah.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: viewmatakuliah.php");
    exit;
}
?>