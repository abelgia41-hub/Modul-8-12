<?php
require 'koneksi.php';

if (isset($_GET['kodeMK'])) {
    $id = $_GET['kodeMK'];

    $stmt = $con->prepare("SELECT * FROM t_matakuliah WHERE kodeMK = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hasil_query = $stmt->get_result();
    $data = $hasil_query->fetch_assoc();

    if (!$data) {
        die("Data matakuliah tidak ditemukan!");
    }
    $stmt->close();
} else {
    header("Location: viewmatakuliah.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Matakuliah (OOP)</title>
</head>
<body>
    <h3>Form Edit Data Matakuliah - Versi OOP</h3>
    
    <form action="update_matakuliah.php" method="POST">
        <input type="hidden" name="kodeMK" value="<?php echo htmlspecialchars($data['kodeMK']); ?>">

        <label>Kode Mata Kuliah (Tidak dapat diubah):</label><br>
        <input type="number" value="<?php echo htmlspecialchars($data['kodeMK']); ?>" disabled><br><br>

        <label>Nama Mata Kuliah:</label><br>
        <input type="text" name="namaMK" value="<?php echo htmlspecialchars($data['namaMK']); ?>" required><br><br>

        <label>SKS:</label><br>
        <input type="number" name="sks" value="<?php echo htmlspecialchars($data['sks']); ?>" min="1" max="6" required><br><br>

        <label>Jam:</label><br>
        <input type="number" name="jam" value="<?php echo htmlspecialchars($data['jam']); ?>" min="1" required><br><br>

        <button type="submit" name="submit">Simpan Perubahan</button>
        <a href="viewmatakuliah.php">Batal</a>
    </form>
</body>
</html>