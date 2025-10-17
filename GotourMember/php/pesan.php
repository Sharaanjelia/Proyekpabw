<?php
include 'db_connection.php';

// Cek apakah pengguna sudah login
session_start();
if (!isset($_SESSION['user_id'])) {
    // Jika pengguna belum login, arahkan ke halaman login
    header("Location: Login.php");
    exit();
}

// Mengambil id paket dari URL
$id = $_GET['id'];

// Mengambil data paket wisata dari database
$result = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id = $id");
$row = mysqli_fetch_assoc($result);

// Jika form sudah disubmit
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $package_id = $_GET['id'];
    $booking_date = date('Y-m-d H:i:s');

    // Menyimpan informasi pemesanan ke dalam database
    $query = "INSERT INTO bookings (user_id, package_id, booking_date) VALUES ('$user_id', '$package_id', '$booking_date')";

    if (mysqli_query($conn, $query)) {
        // Jika pemesanan berhasil, arahkan ke halaman utama
        header("Location: TugasBesar.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Paket Wisata - GoTour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        label {
            display: block;
            margin: 10px 0;
        }
        input[type="submit"] {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Pesan Paket Wisata</h1>
        <p><strong>Nama Paket:</strong> <?= $row['nama'] ?></p>
        <p><strong>Durasi:</strong> <?= $row['durasi'] ?></p>
        <p><strong>Harga:</strong> Rp<?= number_format($row['harga']) ?></p>

        <!-- Form untuk melakukan pemesanan -->
        <form method="POST" action="">
            <label for="user_id">ID Pengguna:</label>
            <input type="text" id="user_id" name="user_id" value="<?= $_SESSION['user_id'] ?>" readonly>

            <label for="package_id">ID Paket:</label>
            <input type="text" id="package_id" name="package_id" value="<?= $row['id'] ?>" readonly>

            <input type="submit" name="submit" value="Pesan Sekarang">
        </form>
    </div>
</body>
</html>
