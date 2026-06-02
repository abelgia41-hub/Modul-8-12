<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Data Mahasiswa Politeknik Negeri Madiun</title>
</head>
<body>
    <h2>Form Tambah Data Mahasiswa Politeknik Negeri Madiun</h2>
    <form action="simpan_mahasiswa.php" method="POST">
        <p>
            <label>NPM:</label><br>
            <input type="text" name="npm" required size="30">
        </p>
        <p>
            <label>Nama Mahasiswa:</label><br>
            <input type="text" name="namaMhs" required size="30">
        </p>
        <p>
            <label>Program Studi (Prodi):</label><br>
            <input type="text" name="prodi" required size="30">
        </p>
        <p>
            <label>Alamat:</label><br>
            <textarea name="alamat" required cols="32" rows="3"></textarea>
        </p>
        <p>
            <label>No. HP:</label><br>
            <input type="text" name="noHP" required size="30">
        </p>
        <p>
            <input type="submit" value="Simpan Data">
            <a href="viewmahasiswa.php">Batal</a>
        </p>
    </form>
</body>
</html>