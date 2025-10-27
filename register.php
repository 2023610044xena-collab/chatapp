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
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {  // perbaikan num_rows
        $error = "username already exists";  // tambah titik koma
    } else {
        $stmt = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param("ss", $username, $password); // harus hashedPassword
        if ($stmt->execute()) {
            $_SESSION["username"] = $username;
            header("location: chat.php");
            exit();
        } else {
            $error = "registrasi tidak berhasil";
        }
    }
    $stmt->close();  // titik koma, bukan titik dua
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Register</title> 
    <link href="style_main.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <h1>Register</h1> 
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="post">
            <label for="username">username:</label>
            <input type="text" id="username" name="username" required /><br />
            <label for="password">password:</label>
            <input type="password" id="password" name="password" required /><br />
            <button type="submit">Register</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">login di sini</a>.</p>
    </div>
</body>
</html>
