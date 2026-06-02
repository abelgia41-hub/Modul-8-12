<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Mahasiswa (OOP)</title>
</head>
<body>
    <h3>Form Tambah Data Mahasiswa Politeknik Negeri Madiun - Versi OOP</h3>
    <form action="simpan_mahasiswa.php" method="POST">
        <label>NPM:</label><br>
        <input type="text" name="npm" required><br><br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="namaMhs" required><br><br>

        <label>Program Studi (Prodi):</label><br>
        <input type="text" name="prodi" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <label>No. HP:</label><br>
        <input type="text" name="noHP" required><br><br>

        <button type="submit" name="submit">Simpan Data</button>
        <a href="viewmahasiswa.php">Batal</a>
    </form>
</body>
</html>