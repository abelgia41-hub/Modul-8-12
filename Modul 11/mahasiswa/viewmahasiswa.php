<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Data Mahasiswa Politeknik Negeri Madiun</title>
</head>
<body>
    <h2>Daftar Data Mahasiswa Politeknik Negeri Madiun</h2>
    <a href="tambah_mahasiswa.php">[+] Tambah Mahasiswa Baru</a><br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr bgcolor="#ddd">
            <th>NPM</th>
            <th>Nama Mahasiswa</th>
            <th>Prodi</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM t_mahasiswa");
        while ($data = mysqli_fetch_assoc($query)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($data['npm']) . "</td>";
            echo "<td>" . htmlspecialchars($data['namaMhs']) . "</td>";
            echo "<td>" . htmlspecialchars($data['prodi']) . "</td>";
            echo "<td>" . htmlspecialchars($data['alamat']) . "</td>";
            echo "<td>" . htmlspecialchars($data['noHP']) . "</td>";
            echo "<td>
                    <a href='edit_mahasiswa.php?npm=" . $data['npm'] . "'>Edit</a> | 
                    <a href='hapus_mahasiswa.php?npm=" . $data['npm'] . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>