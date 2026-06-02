<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $npm     = $_POST['npm'];
    $namaMhs = $_POST['namaMhs'];
    $prodi   = $_POST['prodi'];
    $alamat  = $_POST['alamat'];
    $noHP    = $_POST['noHP'];

    $stmt = $con->prepare("INSERT INTO t_mahasiswa (npm, namaMhs, prodi, alamat, noHP) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $npm, $namaMhs, $prodi, $alamat, $noHP);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data berhasil disimpan!');
                window.location.href = 'viewmahasiswa.php';
              </script>";
        exit;
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }

    $stmt->close();
}
$con->close();
?>