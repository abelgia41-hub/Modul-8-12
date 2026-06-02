<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Matakuliah (OOP)</title>
</head>
<body>
    <h3>Form Tambah Data Matakuliah - Versi OOP</h3>
    
    <form action="simpan_matakuliah.php" method="POST">
        <label>Kode Mata Kuliah:</label><br>
        <input type="number" name="kodeMK" required><br><br>

        <label>Nama Mata Kuliah:</label><br>
        <input type="text" name="namaMK" required><br><br>

        <label>SKS:</label><br>
        <input type="number" name="sks" min="1" max="6" required><br><br>

        <label>Jam:</label><br>
        <input type="number" name="jam" min="1" required><br><br>

        <button type="submit" name="submit">Simpan Data</button>
        <a href="viewmatakuliah.php">Batal</a>
    </form>
</body>
</html>