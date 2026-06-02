<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $npm     = $_POST['npm'];
    $namaMhs = $_POST['namaMhs'];
    $prodi   = $_POST['prodi'];
    $alamat  = $_POST['alamat'];
    $noHP    = $_POST['noHP'];

    $stmt = $con->prepare("UPDATE t_mahasiswa SET namaMhs = ?, prodi = ?, alamat = ?, noHP = ? WHERE npm = ?");
    
    $stmt->bind_param("sssss", $namaMhs, $prodi, $alamat, $noHP, $npm);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data mahasiswa berhasil diperbarui!');
                window.location.href = 'viewmahasiswa.php';
              </script>";
        exit;
    } else {
        echo "Gagal mengupdate data: " . $stmt->error;
    }
    
    $stmt->close();
}
$con->close();
?>