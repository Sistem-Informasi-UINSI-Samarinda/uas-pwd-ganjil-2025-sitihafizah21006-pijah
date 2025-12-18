<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

    <div class="box">
        <h2>Selamat Datang Admin!</h2>
        <p>Login berhasil ✔</p>

        <ul>
            <li>
                <a href="data_reservasi.php">📋 Daftar Reservasi</a>
            </li>
        </ul>

        <a href="logout.php" class="logout">Logout</a>
    </div>

</body>

</html>