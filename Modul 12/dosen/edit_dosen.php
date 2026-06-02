<?php
require 'koneksi.php';

if (isset($_GET['idDosen'])) {
    $id = $_GET['idDosen'];

    $stmt = $koneksi->prepare("SELECT * FROM t_dosen WHERE idDosen = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hasil_query = $stmt->get_result();
    $data = $hasil_query->fetch_assoc();

    if (!$data) {
        die("Data dosen tidak ditemukan!");
    }
    $stmt->close();
} else {
    header("Location: viewdosen.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Dosen (OOP)</title>
</head>
<body>
    <h3>Form Edit Data Dosen Politeknik Negeri Madin</h3>
    
    <form action="update_dosen.php" method="POST">
        <input type="hidden" name="idDosen" value="<?php echo htmlspecialchars($data['idDosen']); ?>">

        <label>ID Dosen (Mohon maaf tapi ID dosen tidak dapat diubah):</label><br>
        <input type="number" value="<?php echo htmlspecialchars($data['idDosen']); ?>" disabled><br><br>

        <label>Nama Dosen:</label><br>
        <input type="text" name="namaDosen" value="<?php echo htmlspecialchars($data['namaDosen']); ?>" required><br><br>

        <label>No. HP:</label><br>
        <input type="text" name="noHP" value="<?php echo htmlspecialchars($data['noHP']); ?>" required><br><br>

        <button type="submit" name="submit">Simpan Perubahan</button>
        <a href="viewdosen.php">Batal</a>
    </form>
</body>
</html>