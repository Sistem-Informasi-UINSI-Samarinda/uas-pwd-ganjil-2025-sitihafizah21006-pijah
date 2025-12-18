<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $tanggal = $_POST['tanggal'];
    $pesan = $_POST['pesan'];

    mysqli_query($conn, "INSERT INTO reservasi(nama, telepon, tanggal, pesan) VALUES('$nama','$telepon','$tanggal','$pesan')");

    echo "<script>alert('Reservasi berhasil dikirim!');</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SALON QUEEN</title>

    <link rel="stylesheet" href="assets/css/kontak.css" />
    <link rel="stylesheet" href="assets/css/menu.css" />
    <link rel="stylesheet" href="assets/css/footer.css" />
</head>

<body>

    <nav id="menu">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="hal2.php">Treatment Kami</a></li>
            <li><a href="hal3.php">Tentang Kami</a></li>
            <li><a href="hal4.php">Reservasi</a></li>
        </ul>
    </nav>


    <div class="kontak">
        <p><strong>📍 Alamat:</strong> Jl. Mawar No. 21, Samarinda</p>
        <p><strong>📞 Telepon:</strong> 0812-3456-7890</p>
        <p><strong>🕐 Jam Buka:</strong> Senin - Sabtu, 09.00 - 18.00 WIB</p>
        <p><strong>📧 Email:</strong> queensalon@gmail.com</p>

        <hr class="pemisah" />

        <h2 class="judul">Reservasi Online:</h2>

        <form method="POST" class="reservasi-form">
            <label>Nama:</label>
            <input type="text" name="nama" placeholder="Masukkan nama Anda" required />

            <label>No. Telepon:</label>
            <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" required />

            <label>Tanggal Reservasi:</label>
            <input type="date" name="tanggal" required />

            <label>Pesan Tambahan:</label>
            <textarea name="pesan" rows="3" placeholder="Contoh: potong rambut + creambath"></textarea>

            <button type="submit" name="submit">Kirim Reservasi</button>
        </form>
    </div>

    <footer class="footer">
        <p>© 2025 Salon Queen. All rights reserved.</p>
        <div class="social-icons">
            <a href="#"><img src="assets/img/instagram.jpg"></a>
            <span>@salonqueen._</span>
            <a href="#"><img src="assets/img/tiktok.jpg"></a>
            <span>@salonqueen</span>
            <a href="#"><img src="assets/img/X.jpg"></a>
            <span>@salonqueen</span>
        </div>
    </footer>

</body>

</html>