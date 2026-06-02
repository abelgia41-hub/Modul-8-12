<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $keyword = "%" . $_GET['keyword'] . "%";
    $stmt = $koneksi->prepare("SELECT * FROM t_dosen WHERE namaDosen LIKE ?");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $hasil_query = $stmt->get_result();
} else {
    $hasil_query = $koneksi->query("SELECT * FROM t_dosen ORDER BY idDosen ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Dosen (OOP)</title>
</head>
<body>

    <h3>Daftar Data Dosen Politeknik Negeri Madiun</h3>
    <a href="tambah_dosen.php">[+] Tambah Dosen Baru</a>
    <br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari nama dosen..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit">Cari</button>
        <?php if (isset($_GET['keyword']) && $_GET['keyword'] != ''): ?>
            <a href="viewdosen.php"><button type="button">Reset</button></a>
        <?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr bgcolor="#eee">
            <th>ID Dosen</th>
            <th>Nama Dosen</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($hasil_query && $hasil_query->num_rows > 0) {
            while ($data = $hasil_query->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($data['idDosen']) . "</td>";
                echo "<td>" . htmlspecialchars($data['namaDosen']) . "</td>";
                echo "<td>" . htmlspecialchars($data['noHP']) . "</td>";
                echo "<td>
                        <a href='edit_dosen.php?idDosen=" . urlencode($data['idDosen']) . "'>Edit</a> | 
                        <a href='hapus_dosen.php?idDosen=" . urlencode($data['idDosen']) . "' onclick='return confirm(\"Yakin mau hapus data dosen ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4' align='center'>Data kosong / tidak ditemukan.</td></tr>";
        }
        ?>
    </table>

</body>
</html>