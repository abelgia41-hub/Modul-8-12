<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("koneksi.php");

if (isset($_GET["kodeMK"])) {
    
    $id = $_GET["kodeMK"];
    
    $query = "DELETE FROM t_matakuliah WHERE kodeMK = '$id'";
    $hasil_query = mysqli_query($koneksi, $query);

    if (!$hasil_query) {
        die("Gagal menghapus data: " . mysqli_error($koneksi));
    }
    
    header("location:viewmatakuliah.php");
    exit;
} else {
    header("location:viewmatakuliah.php");
    exit;
}
?>