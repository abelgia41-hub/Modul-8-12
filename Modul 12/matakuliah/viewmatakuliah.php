<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $keyword = "%" . $_GET['keyword'] . "%";
    $stmt = $con->prepare("SELECT * FROM t_matakuliah WHERE namaMK LIKE ?");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $hasil_query = $stmt->get_result();
} else {
    $hasil_query = $con->query("SELECT * FROM t_matakuliah ORDER BY kodeMK ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Matakuliah (OOP)</title>
</head>
<body>

    <h3>Daftar Data Mata Kuliah - Versi OOP</h3>
    <a href="tambah_matakuliah.php">[+] Tambah Matakuliah Baru</a>
    <br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari nama matakuliah..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit">Cari</button>
        <?php if (isset($_GET['keyword']) && $_GET['keyword'] != ''): ?>
            <a href="viewmatakuliah.php"><button type="button">Reset</button></a>
        <?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr bgcolor="#eee">
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($hasil_query->num_rows > 0) {
            while ($data = $hasil_query->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($data['kodeMK']) . "</td>";
                echo "<td>" . htmlspecialchars($data['namaMK']) . "</td>";
                echo "<td>" . htmlspecialchars($data['sks']) . "</td>";
                echo "<td>" . htmlspecialchars($data['jam']) . "</td>";
                echo "<td>
                        <a href='edit_matakuliah.php?kodeMK=" . urlencode($data['kodeMK']) . "'>Edit</a> | 
                        <a href='hapus_matakuliah.php?kodeMK=" . urlencode($data['kodeMK']) . "' onclick='return confirm(\"Yakin mau hapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' align='center'>Data kosong / tidak ditemukan.</td></tr>";
        }
        ?>
    </table>

</body>
</html>