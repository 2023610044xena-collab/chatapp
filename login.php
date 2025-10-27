<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db.php');

if (isset($_SESSION['username'])) {
    header("location: chat.php");
    exit();
}
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM user WHERE username = '$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("location: chat.php");
        exit();
    } else {
        $error = "username atau password salah";
    }
     }
     $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Login</title> 
    <link href="style_main.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <h1>Login</h1> 
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="post">
            <label for="username">username:</label>
            <input type="text" id="username" name="username" required /><br />
            <label for="password">password:</label>
            <input type="password" id="password" name="password" required /><br />
            <button type="submit">Login</button>
        </form>
        <p>akun baru? <a href="register.php">register di sini</a>.</p>
    </div>
</body>
</html>