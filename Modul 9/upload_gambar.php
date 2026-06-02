<?php
$pesan_upload = "";

if (isset($_POST["submit"])) {
    
    $target_dir = "gambar/";
    
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    $uploadOk = 1;
    
    $tipeGambar = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if($check !== false) {
        $pesan_upload .= "File berupa citra/gambar - " . $check["mime"] . ".<br>";
        $uploadOk = 1;
    } else {
        $pesan_upload .= "File bukan gambar.<br>";
        $uploadOk = 0;
    }

    if (file_exists($target_file)) {
        $pesan_upload .= "Sorry, file already exists.<br>";
        $uploadOk = 0;
    }

    if ($_FILES["gambar"]["size"] > 500000) {
        $pesan_upload .= "Sorry, file anda terlalu besar.<br>";
        $uploadOk = 0;
    }

    if($tipeGambar != "jpg" && $tipeGambar != "png" && $tipeGambar != "jpeg" && $tipeGambar != "gif") {
        $pesan_upload .= "Sorry, hanya file JPG, JPEG, PNG & GIF.<br>";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $pesan_upload .= "Sorry, File anda gagal upload.<br>";
    } else {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $pesan_upload .= "File <b>". htmlspecialchars(basename($_FILES["gambar"]["name"])). "</b> berhasil Upload.<br>";
        } else {
            $pesan_upload .= "Sorry, Ada error saat upload.<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload File</title>
</head>
<body>

    <h2>Upload Gambar</h2>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <p>
            <label>Pilih Gambar yang akan di upload: </label><br><br>
            <input type="file" name="gambar" id="gambar1" required>
        </p>
        <input type="submit" value="Upload Image" name="submit">
    </form>

    <?php if (!empty($pesan_upload)) : ?>
        <hr>
        <h3>Status Upload:</h3>
        <p><?php echo $pesan_upload; ?></p>
    <?php endif; ?>

</body>
</html>