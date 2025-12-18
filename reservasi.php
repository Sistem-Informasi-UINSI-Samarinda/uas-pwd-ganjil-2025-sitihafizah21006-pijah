<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM reservasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Reservasi</title>
</head>

<body>
    <h2>Data Reservasi Pelanggan</h2>

    <a href="logout.php">Logout</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Tanggal</th>
            <th>Pesan</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['telepon']; ?></td>
                <td><?= $row['tanggal']; ?></td>
                <td><?= $row['pesan']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>