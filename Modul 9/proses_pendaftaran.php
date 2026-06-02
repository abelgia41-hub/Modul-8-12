<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim     = isset($_POST["nim"]) ? $_POST["nim"] : "-";
    $nama    = isset($_POST["nama"]) ? $_POST["nama"] : "-";
    $email   = isset($_POST["email"]) ? $_POST["email"] : "-";
    $tempat  = isset($_POST["tempat"]) ? $_POST["tempat"] : "-";
    $tanggal = isset($_POST["tanggal"]) ? $_POST["tanggal"] : "-";
    $alamat  = isset($_POST["alamat"]) ? $_POST["alamat"] : "-";
    $gender  = isset($_POST["gender"]) ? $_POST["gender"] : "-";
} else {
    echo "<h3>Silakan isi form pendaftaran terlebih dahulu!</h3>";
    echo "<a href='form_pendaftaran.html'>Kembali ke Form</a>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>
</head>
<body>
    <h2>Hasil Pendaftaran Berhasil!</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <td><b>Nama Lengkap</b></td>
            <td><?php echo htmlspecialchars($nama); ?></td>
        </tr>
        <tr>
            <td><b>NIM</b></td>
            <td><?php echo htmlspecialchars($nim); ?></td>
        </tr>
        <tr>
            <td><b>Email</b></td>
            <td><?php echo htmlspecialchars($email); ?></td>
        </tr>
        <tr>
            <td><b>Tempat, Tanggal Lahir</b></td>
            <td><?php echo htmlspecialchars($tempat) . ", " . htmlspecialchars($tanggal); ?></td>
        </tr>
        <tr>
            <td><b>Alamat</b></td>
            <td><?php echo htmlspecialchars($alamat); ?></td>
        </tr>
        <tr>
            <td><b>Jenis Kelamin</b></td>
            <td><?php echo htmlspecialchars($gender); ?></td>
        </tr>
    </table>
    <br>
    <a href="form_pendaftaran.html"><< Kembali ke Form</a>
</body>
</html>