<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_COOKIE['user_identitas'])) {
    setcookie("user_identitas", $_SESSION['username'], time() + 3600, "/");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Utama</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background-color: #f4f4f4; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; text-align: center; }
        .btn { display: inline-block; padding: 10px 20px; background-color: red; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>

    <div class="box">
        <h2>Selamat Datang di Halaman Utama Dashboard</h2>
        <p>Halo, <b><?php echo $_SESSION['username']; ?></b> (Data diambil dari <b>Session Server</b>)</p>
        
        <p style="color: blue;">
            Identitas Terdeteksi: <b><?php echo isset($_COOKIE['user_identitas']) ? $_COOKIE['user_identitas'] : $_SESSION['username']; ?></b> 
            <br><small>(Data ini berhasil disimpan & dibaca dari <b>Cookies Browser</b> kamu!)</small>
        </p>
        
        <a href="logout.php" class="btn">Log Out / Keluar</a>
    </div>

</body>
</html>