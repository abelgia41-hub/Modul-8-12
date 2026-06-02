<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_POST['submit'])) {
    $id    = $_POST['idDosen'];
    $nama  = $_POST['namaDosen'];
    $nohp  = $_POST['noHP'];

    $query = "UPDATE t_dosen SET namaDosen = '$nama', noHP = '$nohp' WHERE idDosen = '$id'";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: viewdosen.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: viewdosen.php");
    exit;
}
?>