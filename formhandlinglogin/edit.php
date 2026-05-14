<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit;
}

if ($_SESSION['nama'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");

if (mysqli_num_rows($query) == 0) {
    header("Location: dashboard.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET nama='$nama', password='$password' WHERE id='$id'");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h1>Edit Data Pengguna</h1>

<form method="POST">

    <label>Nama Pengguna:</label>
    <br>

    <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>

    <br><br>

    <label>Password Baru:</label>
    <br>

    <input type="password" name="password" placeholder="Masukkan password baru" required>

    <br><br>

    <button type="submit" name="update">Simpan Perubahan</button>

</form>

<br>

<a href="dashboard.php">
    <button>Batal</button>
</a>

</body>
</html>