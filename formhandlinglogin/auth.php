<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (nama, password) VALUES ('$nama', '$password')");
}

if (isset($_POST['login'])) {
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE nama='$nama'");

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['nama'] = $user['nama'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "Password salah";
        }
    } else {
        echo "User tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>

<hr>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="register">Register</button>
</form>

</body>
</html>