<?php
require 'koneksi.php';

if (isset($_GET["idDosen"])) {
    $id = $_GET["idDosen"];
    
    $stmt = $koneksi->prepare("DELETE FROM t_dosen WHERE idDosen = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $koneksi->close();
        header("location:viewdosen.php");
        exit;
    } else {
        die("Gagal menghapus data: " . $stmt->error);
    }
} else {
    header("location:viewdosen.php");
    exit;
}
?>