<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $kodeMK = $_POST['kodeMK'];
    $namaMK = $_POST['namaMK'];
    $sks    = $_POST['sks'];
    $jam    = $_POST['jam'];

    $stmt = $con->prepare("INSERT INTO t_matakuliah (kodeMK, namaMK, sks, jam) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isii", $kodeMK, $namaMK, $sks, $jam);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data matakuliah berhasil disimpan!');
                window.location.href = 'viewmatakuliah.php';
              </script>";
        exit;
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }
    $stmt->close();
}
$con->close();
?>