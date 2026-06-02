<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

// 1. Cek apakah tombol cari diklik atau ada keyword yang diketik
if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    // Query mencari nama dosen yang mirip dengan keyword
    $query = "SELECT * FROM t_dosen WHERE namaDosen LIKE '%$keyword%'";
} else {
    // Jika tidak ada pencarian, tampilkan semua data seperti biasa
    $query = "SELECT * FROM t_dosen";
}

$hasil_query = mysqli_query($koneksi, $query);

if (!$hasil_query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Dosen</title>
</head>
<body>

    <h3>Daftar Data Dosen</h3>
    
    <a href="tambah_dosen.php">[+] Tambah Dosen Baru</a>
    <br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari nama dosen..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
        <button type="submit">Cari</button>
        <?php if (isset($_GET['keyword'])): ?>
            <a href="viewdosen.php">Reset</a>
        <?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr bgcolor="#eee">
            <th>No</th>
            <th>Nama Dosen</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        // Cek apakah data ditemukan atau kosong
        if (mysqli_num_rows($hasil_query) > 0) {
            while ($data = mysqli_fetch_assoc($hasil_query)) {
                echo "<tr>";
                echo "<td>" . $no . "</td>";
                echo "<td>" . $data['namaDosen'] . "</td>";
                echo "<td>" . $data['noHP'] . "</td>";
                echo "<td>
                        <a href='edit_dosen.php?idDosen=" . $data['idDosen'] . "'>Edit</a> | 
                        <a href='hapusdosen.php?idDosen=" . $data['idDosen'] . "' onclick='return confirm(\"Yakin mau hapus data ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='4' align='center'>Data tidak ditemukan.</td></tr>";
        }
        ?>
    </table>

</body>
</html>