<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $keyword = "%" . $_GET['keyword'] . "%";
    $stmt = $con->prepare("SELECT * FROM t_mahasiswa WHERE namaMhs LIKE ? ORDER BY npm ASC");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $hasil_query = $stmt->get_result();
} else {
    $hasil_query = $con->query("SELECT * FROM t_mahasiswa ORDER BY npm ASC");
}

if (!$hasil_query) {
    die("Gagal mengambil data: " . $con->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa Politeknik Negeri Madiun</title>
</head>
<body>

    <h3>Daftar Data Mahasiswa Politeknik Negeri Madiun - Versi OOP</h3>
    
    <a href="tambah_mahasiswa.php">[+] Tambah Mahasiswa Baru</a>
    <br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari nama mahasiswa..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit">Cari</button>
        <?php if (isset($_GET['keyword']) && $_GET['keyword'] != ''): ?>
            <a href="viewmahasiswa.php"><button type="button">Reset</button></a>
        <?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr bgcolor="#eee">
            <th>NPM</th>
            <th>Nama Mahasiswa</th>
            <th>Prodi</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($hasil_query->num_rows > 0) {
            while ($data = $hasil_query->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($data['npm']) . "</td>";
                echo "<td>" . htmlspecialchars($data['namaMhs']) . "</td>";
                echo "<td>" . htmlspecialchars($data['prodi']) . "</td>";
                
                $alamat_mhs = isset($data['alamat']) ? $data['alamat'] : '';
                $no_hp_mhs  = isset($data['noHP']) ? $data['noHP'] : (isset($data['nohp']) ? $data['nohp'] : (isset($data['no_hp']) ? $data['no_hp'] : ''));

                echo "<td>" . htmlspecialchars($alamat_mhs) . "</td>";
                echo "<td>" . htmlspecialchars($no_hp_mhs) . "</td>";
                echo "<td>
                        <a href='edit_mahasiswa.php?npm=" . urlencode($data['npm']) . "'>Edit</a> | 
                        <a href='hapus_mahasiswa.php?npm=" . urlencode($data['npm']) . "' onclick='return confirm(\"Yakin mau hapus data ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' align='center'>Data tidak ditemukan atau masih kosong.</td></tr>";
        }
        ?>
    </table>

</body>
</html>