<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $npm     = $_POST['npm'];
    $namaMhs = $_POST['namaMhs'];
    $prodi   = $_POST['prodi'];
    $alamat  = $_POST['alamat'];
    $noHP    = $_POST['noHP'];

    $stmt = $con->prepare("UPDATE t_mahasiswa SET namaMhs = ?, prodi = ?, alamat = ?, noHP = ? WHERE npm = ?");
    $stmt->bind_param("sssss", $namaMhs, $prodi, $alamat, $noHP, $npm);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diubah!'); window.location='viewmahasiswa.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . $con->error;
    }

    $stmt->close();
    $con->close();
} else {
    header("Location: viewmahasiswa.php");
}
?>