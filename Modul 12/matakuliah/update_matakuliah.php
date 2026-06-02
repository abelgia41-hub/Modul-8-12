<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $kodeMK = $_POST['kodeMK'];
    $namaMK = $_POST['namaMK'];
    $sks    = $_POST['sks'];
    $jam    = $_POST['jam'];

    $stmt = $con->prepare("UPDATE t_matakuliah SET namaMK = ?, sks = ?, jam = ? WHERE kodeMK = ?");
    $stmt->bind_param("siii", $namaMK, $sks, $jam, $kodeMK);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data matakuliah berhasil diperbarui!');
                window.location.href = 'viewmatakuliah.php';
              </script>";
        exit;
    } else {
        echo "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}
$con->close();
?>