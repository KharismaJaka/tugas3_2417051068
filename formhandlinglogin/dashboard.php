<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit;
}

if (isset($_GET['hapus']) && $_SESSION['nama'] == 'admin') {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h1>

<a href="logout.php">
    <button>Logout</button>
</a>

<hr>

<?php if ($_SESSION['nama'] == 'admin') { ?>

<h2>Menu Admin: Kelola Pengguna</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>

    <?php
    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

    while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?php echo $data['id']; ?></td>

        <td><?php echo $data['nama']; ?></td>

        <td>
            <a href="edit.php?id=<?php echo $data['id']; ?>" style="text-decoration: none;">
                <button type="button">Edit</button>
            </a>

            <a href="dashboard.php?hapus=<?php echo $data['id']; ?>" style="text-decoration: none;">
                <button type="button">Hapus</button>
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

<?php } ?>

</body>
</html>