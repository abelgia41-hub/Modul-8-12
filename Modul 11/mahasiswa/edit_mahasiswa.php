<?php
include 'koneksi.php';

$npm = $_GET['npm'];
$query = mysqli_query($koneksi, "SELECT * FROM t_mahasiswa WHERE npm = '$npm'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Data Mahasiswa</title>
</head>
<body>
    <h2>Form Edit Data Mahasiswa</h2>
    <form action="update_mahasiswa.php" method="POST">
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
            <textarea name="alamat" required cols="32" rows="3"><?php echo htmlspecialchars($data['alamat']); ?></textarea>
        </p>
        <p>
            <label>No. HP:</label><br>
            <input type="text" name="noHP" value="<?php echo htmlspecialchars($data['noHP']); ?>" required size="30">
        </p>
        <p>
            <input type="submit" value="Simpan Perubahan">
            <a href="viewmahasiswa.php">Batal</a>
        </p>
    </form>
</body>
</html>