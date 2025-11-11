<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($q) == 1) {
        $_SESSION['user'] = $u;
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Username / Password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login LaundryCrafty</title>
</head>
<body>
<h2>Login</h2>
<form method="post">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="login">Login</button>
</form>
</body>
</html>