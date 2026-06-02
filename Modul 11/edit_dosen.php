<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET['idDosen'])) {
    $id = $_GET['idDosen'];

    $query = "SELECT * FROM t_dosen WHERE idDosen = '$id'";
    $hasil_query = mysqli_query($koneksi, $query);
    
    $data = mysqli_fetch_assoc($hasil_query);

    if (!$data) {
        die("Data dosen tidak ditemukan!");
    }
} else {
    header("Location: viewdosen.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Dosen</title>
</head>
<body>
    <h3>Form Edit Data Dosen</h3>
    
    <form action="update_dosen.php" method="POST">
        
        <input type="hidden" name="idDosen" value="<?php echo $data['idDosen']; ?>">

        <label>Nama Dosen:</label><br>
        <input type="text" name="namaDosen" value="<?php echo $data['namaDosen']; ?>" required><br><br>

        <label>No HP:</label><br>
        <input type="text" name="noHP" value="<?php echo $data['noHP']; ?>" required><br><br>

        <button type="submit" name="submit">Simpan Perubahan</button>
        <a href="viewdosen.php">Batal</a>
    </form>
</body>
</html>