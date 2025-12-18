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


$result = mysqli_query($conn, "DELETE FROM reservasi WHERE id='$id'");

if ($result) {

    header("Location: data_reservasi.php?status=deleted");
    exit();
} else {
    die("Hapus gagal: " . mysqli_error($conn));
}
?>