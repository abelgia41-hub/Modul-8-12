<?php
include 'koneksi.php';

$npm = $_GET['npm'];
$query = "DELETE FROM t_mahasiswa WHERE npm = '$npm'";
$hapus = mysqli_query($koneksi, $query);

if ($hapus) {
    header("Location: viewmahasiswa.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($con);
}
?>