<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../config/koneksi.php';


if (!isset($_GET['id'])) {
    die("ID reservasi tidak ditemukan.");
}

$id = $_GET['id'];


$query = mysqli_query($conn, "SELECT * FROM reservasi WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data reservasi tidak ditemukan!");
}


if (isset($_POST['update'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $pesan   = mysqli_real_escape_string($conn, $_POST['pesan']);

    $update = mysqli_query($conn, "UPDATE reservasi SET
        nama='$nama',
        telepon='$telepon',
        tanggal='$tanggal',
        pesan='$pesan'
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: data_reservasi.php?status=updated");
        exit();
    } else {
        echo "Gagal update data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Reservasi</title>
    <link rel="stylesheet" href="../assets/css/edit_reservasi.css">
</head>

<body>

    <div class="box">
        <h2>✏️ Edit Reservasi</h2>

        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

            <label>Telepon</label>
            <input type="text" name="telepon" value="<?= $data['telepon']; ?>" required>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>

            <label>Pesan</label>
            <textarea name="pesan"><?= $data['pesan']; ?></textarea>

            <button type="submit" name="update">Update Reservasi</button>
        </form>

        <a href="data_reservasi.php">← Kembali ke Daftar Reservasi</a>
    </div>

</body>

</html>