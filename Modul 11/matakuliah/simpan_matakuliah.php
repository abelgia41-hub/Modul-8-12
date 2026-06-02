<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

$db = null;
if (isset($koneksi)) {
    $db = $koneksi;
} elseif (isset($link)) {
    $db = $link;
} elseif (isset($conn)) {
    $db = $conn;
}

if (!$db) {
    die("<span style='color:red;'><b>Error:</b> Sistem gagal mendeteksi variabel database.</span>");
}

if (isset($_POST['submit'])) {
    $kodeMK = mysqli_real_escape_string($db, $_POST['kodeMK']);
    $namaMK = mysqli_real_escape_string($db, $_POST['namaMK']);
    $sks    = mysqli_real_escape_string($db, $_POST['sks']);
    $jam    = mysqli_real_escape_string($db, $_POST['jam']);
    
    $query = "INSERT INTO t_matakuliah (kodeMK, namaMK, sks, jam) VALUES ('$kodeMK', '$namaMK', '$sks', '$jam')";
    $hasil = mysqli_query($db, $query);

    if ($hasil) {
        header("Location: viewmatakuliah.php");
        exit;
    } else {
        echo "<h3 style='color:red;'>Gagal Menyimpan Data Matakuliah!</h3>";
        echo "<b>Pesan Error dari MySQL:</b> " . mysqli_error($db) . "<br><br>";
        echo "<a href='tambah_matakuliah.php'>Kembali ke Form</a>";
    }
} else {
    header("Location: tambah_matakuliah.php");
    exit;
}
?>