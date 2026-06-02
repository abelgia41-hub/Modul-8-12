<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET["npm"])) {
    $id = $_GET["npm"];
    
    $stmt = $con->prepare("DELETE FROM t_mahasiswa WHERE npm = ?");
    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
        header("location:viewmahasiswa.php");
        exit;
    } else {
        die("Gagal menghapus data: " . $stmt->error);
    }
} else {
    header("location:viewmahasiswa.php");
    exit;
}
?>