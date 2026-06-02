<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$username = $password = "";
$nameErr = $emailErr = "";

function bersihkan_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    try {
        
        if (empty($_POST["u"])) {
            $nameErr = "* Masukkan username anda";
        } else {
            $username = bersihkan_input($_POST["u"]);
            
            if (strlen($username) < 4) {
                throw new Exception("* Username terlalu pendek! Minimal 4 karakter.");
            }
        }

        if (empty($_POST["p"])) {
            $emailErr = "* Masukkan password anda";
        } else {
            $password = bersihkan_input($_POST["p"]);
        }

        if (!empty($username) && !empty($password) && empty($nameErr)) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        }

    } catch (Exception $e) {

        $nameErr = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Login - Exception Handling</title>
    <style>
        .error { color: red; font-size: 12px; font-weight: bold; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        form { background: white; padding: 20px; max-width: 300px; margin: 0 auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <h2>Halaman Login</h2>
    Username: <br>
    <input type="text" name="u" value="<?php echo $username; ?>">
    <span class="error"> <?php echo $nameErr; ?></span>
    <br><br>
    Password: <br>
    <input type="password" name="p">
    <span class="error"> <?php echo $emailErr; ?></span>
    <br><br>
    <input type="submit" value="Login">
</form>

</body>
</html>