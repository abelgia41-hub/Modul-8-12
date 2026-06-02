<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php';

$db = null;
if (isset($koneksi)) {
    $db = $koneksi;
} elseif (isset($link)) {
    $db = $link;
} elseif (isset($conn)) {
    $db = $conn;
}

if (!$db) {
    die("Sistem gagal mendeteksi variabel database.");
}

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $keyword = mysqli_real_escape_string($db, $_GET['keyword']);
    $query   = "SELECT * FROM t_matakuliah WHERE namaMK LIKE '%$keyword%'";
} else {
    $query   = "SELECT * FROM t_matakuliah";
}

$hasil_query = mysqli_query($db, $query);

if (!$hasil_query) {
    die("Gagal mengambil data dari database: " . mysqli_error($db));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Matakuliah</title>
</head>
<body>

    <h3>Daftar Data Matakuliah</h3>
    
    <a href="tambah_matakuliah.php">[+] Tambah Matakuliah Baru</a>
    <br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari nama matakuliah..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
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
        if (mysqli_num_rows($hasil_query) > 0) {
            while ($data = mysqli_fetch_assoc($hasil_query)) {
                echo "<tr>";
                echo "<td>" . $data['kodeMK'] . "</td>";
                echo "<td>" . $data['namaMK'] . "</td>";
                echo "<td>" . $data['sks'] . "</td>";
                echo "<td>" . $data['jam'] . "</td>";
                echo "<td>
                        <a href='edit_matakuliah.php?kodeMK=" . $data['kodeMK'] . "'>Edit</a> | 
                        <a href='hapus_matakuliah.php?kodeMK=" . $data['kodeMK'] . "' onclick='return confirm(\"Yakin mau hapus matakuliah ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' align='center'>Data matakuliah tidak ditemukan atau masih kosong.</td></tr>";
        }
        ?>
    </table>

</body>
</html>