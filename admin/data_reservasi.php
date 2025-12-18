<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../config/koneksi.php';


$data = mysqli_query($conn, "SELECT * FROM reservasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Reservasi</title>
    <link rel="stylesheet" href="../assets/css/reservasi.css">
</head>

<body>

    <h2>📋 Data Reservasi Masuk</h2>

    <table>
        <tr>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Tanggal</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>

        <?php while ($d = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $d['nama']; ?></td>
                <td><?= $d['telepon']; ?></td>
                <td><?= $d['tanggal']; ?></td>
                <td><?= $d['pesan']; ?></td>
                <td>
                    <a class="btn edit" href="edit_reservasi.php?id=<?= $d['id']; ?>">Edit</a>
                    <a class="btn hapus" href="hapus_reservasi.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <a class="back" href="dashboard.php">← Kembali</a>

</body>

</html>