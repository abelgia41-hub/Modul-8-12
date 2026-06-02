<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("koneksi.php");

if (isset($_GET["idDosen"])) {
    
    $id = $_GET["idDosen"];
    
    $query = "DELETE FROM t_dosen WHERE idDosen = '$id'";
    $hasil_query = mysqli_query($koneksi, $query);

    if (!$hasil_query) {
        die("Gagal menghapus data: " . mysqli_error($koneksi));
    }
    
    header("location:viewdosen.php");
    exit;
} else {
    header("location:viewdosen.php");
    exit;
}
?>