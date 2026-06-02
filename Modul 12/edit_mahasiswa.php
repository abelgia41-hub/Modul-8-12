<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (!isset($_GET['npm']) || $_GET['npm'] == '') {
    header("Location: viewmahasiswa.php");
    exit;
}

$npm = $_GET['npm'];

$stmt = $con->prepare("SELECT * FROM t_mahasiswa WHERE npm = ?");
$stmt->bind_param("s", $npm); 
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Data mahasiswa tidak ditemukan.");
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Data Mahasiswa</title>
</head>
<body>

    <h3>Form Edit Data Mahasiswa Politeknik Negeri Madiun- Versi OOP</h3>

    <form action="proses_edit_mahasiswa.php" method="POST">
        
        <p>
            <label>NPM (Mohon maaf tapi NPM tidak dapat diubah):</label><br>
            <input type="text" value="<?php echo htmlspecialchars($data['npm']); ?>" disabled size="30">
            <input type="hidden" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>">
        </p>

        <p>
            <label>Nama Mahasiswa:</label><br>
            <input type="text" name="namaMhs" value="<?php echo htmlspecialchars($data['namaMhs']); ?>" required size="30">
        </p>

        <p>
            <label>Program Studi (Prodi):</label><br>
            <input type="text" name="prodi" value="<?php echo htmlspecialchars($data['prodi']); ?>" required size="30">
        </p>

        <p>
            <label>Alamat:</label><br>
            <textarea name="alamat" rows="3" cols="33" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
        </p>

        <p>
            <label>No. HP:</label><br>
            <input type="text" name="noHP" value="<?php echo htmlspecialchars($data['noHP']); ?>" required size="30">
        </p>

        <p>
            <button type="submit" name="simpan">Simpan Perubahan</button>
            <a href="viewmahasiswa.php">Batal</a>
        </p>
    </form>

</body>
</html>