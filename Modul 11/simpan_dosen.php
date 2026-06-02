<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if(isset($_POST['submit'])){
    $nama = $_POST['namaDosen'];
    $nohp = $_POST['noHP'];
    
    $query = "INSERT INTO t_dosen (namaDosen, noHP) VALUES ('$nama', '$nohp')";
    $hasil = mysqli_query($koneksi, $query);

    if($hasil){
        header("Location: viewdosen.php");
        exit;
    } else {
        echo "<br><b>Status:</b> Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    echo "Tombol submit belum ditekan, silakan isi form terlebih dahulu.";
}
?>