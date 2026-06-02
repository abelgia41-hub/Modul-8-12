<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $namaDosen = $_POST['namaDosen'];
    $noHP      = $_POST['noHP'];

    $stmt = $koneksi->prepare("INSERT INTO t_dosen (namaDosen, noHP) VALUES (?, ?)");
    $stmt->bind_param("ss", $namaDosen, $noHP);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data dosen berhasil disimpan!');
                window.location.href = 'viewdosen.php';
              </script>";
        exit;
    } else {
        echo "Gagal menyimpan data: " . $koneksi->error;
    }
    $stmt->close();
}
$koneksi->close();
?>