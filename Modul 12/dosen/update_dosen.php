<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $idDosen   = $_POST['idDosen'];
    $namaDosen = $_POST['namaDosen'];
    $noHP      = $_POST['noHP'];

    $stmt = $koneksi->prepare("UPDATE t_dosen SET namaDosen = ?, noHP = ? WHERE idDosen = ?");
    $stmt->bind_param("ssi", $namaDosen, $noHP, $idDosen);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data dosen berhasil diperbarui!');
                window.location.href = 'viewdosen.php';
              </script>";
        exit;
    } else {
        echo "Gagal mengupdate data: " . $stmt->error;
    }
    $stmt->close();
}
$koneksi->close();
?>