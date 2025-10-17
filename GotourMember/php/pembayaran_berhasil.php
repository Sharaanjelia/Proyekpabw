<?php
include 'db_connection.php';
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php"); // Redirect ke halaman login jika belum login
    exit();
}

// Ambil informasi pemesanan terbaru
$user_id = $_SESSION['user_id'];
$query = "SELECT p.nama, p.email, p.alamat, p.no_telp, pw.nama AS paket_wisata, pw.harga 
          FROM pemesanan p
          JOIN paket_wisata pw ON p.paket_id = pw.id
          WHERE p.user_id = ? ORDER BY p.id DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$pemesanan = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - GoTour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #2c2c2c;
            padding: 10px 20px;
            color: white;
        }

        .detail-header {
            text-align: center;
            margin: 30px 0;
        }

        .success-message {
            text-align: center;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        .success-message h2 {
            color: #333;
        }

        .success-message p {
            color: #555;
        }

        footer {
            background-color: #222;
            color: white;
            padding: 30px 20px;
            margin-top: 50px;
        }

        footer .container {
            max-width: 1200px;
            margin: auto;
        }

        footer .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        footer h3 {
            border-bottom: 2px solid #555;
            padding-bottom: 5px;
        }

        footer ul {
            list-style: none;
            padding: 0;
        }

        footer ul li {
            margin: 8px 0;
        }

        footer ul li a {
            color: #bbb;
            text-decoration: none;
        }

        footer ul li a:hover {
            color: #fff;
        }

        footer .copyright {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <a href="TugasBesar.php">
                <img src="../images/IMG_7079-removebg-preview.png" alt="GoTour Logo">
            </a>  
        </div>
    </nav>

    <div class="detail-header">
        <h1>Pemesanan Anda Berhasil!</h1>
    </div>

    <div class="success-message">
        <h2>Terima Kasih atas Pemesanan Anda, <?= htmlspecialchars($pemesanan['nama']) ?>!</h2>
        <p>Detail Pemesanan Anda:</p>
        <p><strong>Nama:</strong> <?= htmlspecialchars($pemesanan['nama']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($pemesanan['email']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($pemesanan['alamat']) ?></p>
        <p><strong>No. Telepon:</strong> <?= htmlspecialchars($pemesanan['no_telp']) ?></p>
        <p><strong>Paket Wisata:</strong> <?= htmlspecialchars($pemesanan['paket_wisata']) ?></p>
        <p><strong>Harga:</strong> Rp<?= number_format($pemesanan['harga'], 0, ',', '.') ?></p>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div>
                    <h3>Informasi</h3>
                    <ul>
                        <li>Alamat: Jl. Telekomunikasi, Bandung, Jawa Barat, Indonesia</li>
                        <li>Telepon: 0821-2937-9808</li>
                        <li>Email: <a href="mailto:tamafataya01@gmail.com">tamafataya01@gmail.com</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Media Sosial</h3>
                    <ul>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Layanan</h3>
                    <ul>
                        <li>Paket Wisata</li>
                        <li>Pemandu Wisata</li>
                        <li>Transportasi</li>
                        <li>Akomodasi</li>
                        <li>Aktivitas Tambahan</li>
                    </ul>
                </div>
                <div>
                    <h3>Bantuan</h3>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Syarat dan Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 GoTour. Hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>
