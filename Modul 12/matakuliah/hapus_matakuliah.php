<?php
require 'koneksi.php';

if (isset($_GET["kodeMK"])) {
    $id = $_GET["kodeMK"];
    
    $stmt = $con->prepare("DELETE FROM t_matakuliah WHERE kodeMK = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $stmt->close();
        $con->close();
        header("location:viewmatakuliah.php");
        exit;
    } else {
        die("Gagal menghapus data: " . $stmt->error);
    }
} else {
    header("location:viewmatakuliah.php");
    exit;
}
?>