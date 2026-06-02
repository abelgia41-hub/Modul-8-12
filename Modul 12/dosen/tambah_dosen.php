<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Dosen (OOP)</title>
</head>
<body>
    <h3>Form Tambah Data Dosen Politeknik Negeri Madiun</h3>
    
    <form action="simpan_dosen.php" method="POST">
        <label>Nama Dosen:</label><br>
        <input type="text" name="namaDosen" required><br><br>

        <label>No. HP:</label><br>
        <input type="text" name="noHP" required><br><br>

        <button type="submit" name="submit">Simpan Data</button>
        <a href="viewdosen.php">Batal</a>
    </form>
</body>
</html>