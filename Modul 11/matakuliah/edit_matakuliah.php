<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET['kodeMK'])) {
    $id = $_GET['kodeMK'];

    $query = "SELECT * FROM t_matakuliah WHERE kodeMK = '$id'";
    $hasil_query = mysqli_query($koneksi, $query);
    
    $data = mysqli_fetch_assoc($hasil_query);

    if (!$data) {
        die("Data matakuliah tidak ditemukan!");
    }
} else {
    header("Location: viewmatakuliah.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Matakuliah</title>
</head>
<body>
    <h3>Form Edit Data Matakuliah</h3>
    
    <form action="update_matakuliah.php" method="POST">
        
        <input type="hidden" name="kodeMK" value="<?php echo $data['kodeMK']; ?>">

        <label>Kode Mata Kuliah (Tidak dapat diubah):</label><br>
        <input type="number" value="<?php echo $data['kodeMK']; ?>" disabled><br><br>

        <label>Nama Mata Kuliah:</label><br>
        <input type="text" name="namaMK" value="<?php echo $data['namaMK']; ?>" required><br><br>

        <label>SKS:</label><br>
        <input type="number" name="sks" value="<?php echo $data['sks']; ?>" min="1" max="6" required><br><br>

        <label>Jam:</label><br>
        <input type="number" name="jam" value="<?php echo $data['jam']; ?>" min="1" required><br><br>

        <button type="submit" name="submit">Simpan Perubahan</button>
        <a href="viewmatakuliah.php">Batal</a>
    </form>
</body>
</html>