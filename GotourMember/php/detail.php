<?php
include 'db_connection.php';
session_start();

// Cek apakah pengguna sudah login
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql_user = "SELECT username FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql_user);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result_user = $stmt->get_result();

    if ($result_user->num_rows > 0) {
        $user = $result_user->fetch_assoc();
        $username = htmlspecialchars($user['username']);
    }
    $stmt->close();
}

// Cek jika logout diminta
if (isset($_GET['logout'])) {
    // Hapus sesi dan redirect ke halaman utama setelah logout
    session_destroy();
    echo "<script>
            alert('Logout Berhasil!');
            window.location.href = 'http://localhost/TubesWebpro/Gotour/php/TugasBesar.php';
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket Wisata - GoTour</title>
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

        .navbar .logo img {
            height: 50px;
        }

        .nav-links, .auth-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-links li {
            list-style: none;
        }

        .nav-links a, .auth-buttons a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .auth-buttons .login-btn,
        .auth-buttons .signup-btn {
            background: #ff9800;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
        }

        .detail-header {
            text-align: center;
            margin: 30px 0;
        }

        .detail-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin: 20px;
        }

        .detail-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
            padding: 20px;
        }

        .detail-card img {
            border-radius: 10px;
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .detail-card h2 {
            margin: 15px 0;
            color: #333;
        }

        .detail-card p {
            color: #555;
            margin: 10px 0;
        }

        .price-info {
            font-size: 18px;
            margin-top: 15px;
        }

        .price-info .discount {
            color: red;
            font-weight: bold;
        }

        .detail-card button {
            background-color: black;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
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
		
  .logout-btn {
  background-color: #f44336; /* Red background */
  color: white;
  padding: 10px 20px;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
  margin-left: 20px; /* Adds space between the username and logout button */
}

.logout-btn:hover {
  background-color: #d32f2f; /* Darker red on hover */
}

  
    </style>
</head>
<body>
  <nav class="navbar">
    <div class="logo">
      <a href="TugasBesar.php">
        <img src="../../images/IMG_7079-removebg-preview.png" alt="GoTour Logo">
      </a>  
    </div>
    <ul class="nav-links">
      <li><a href="TugasBesar.php">Beranda</a></li>
      <li><a href="paketwisata.php">Paket Wisata</a></li>
      <li><a href="kategori.php">Kategori</a></li>
      <li><a href="destinasipopuler.php">Destinasi Populer</a></li>
      <li><a href="layanan.php">Layanan</a></li>
      <li><a href="testimoni.php">Testimoni</a></li>
      <li><a href="blog1.php">Blog</a></li>
      <li><a href="bantuankami.php">Bantuan Kami</a></li> 
    </ul>
    <div class="auth-buttons">
      <?php if (isset($username)) { ?>
        <div class="account-info">
          <span>Selamat datang, <?php echo $username; ?></span>
		  <a href="?logout=true" class="logout-btn">Logout</a> <!-- Logout button added here -->
        </div>
      <?php } else { ?>
        <a href="Login.php" class="login-btn">Login</a>
        <a href="daftarkhai.php" class="signup-btn">Daftar</a>
      <?php } ?>
    </div>
  </nav>

  <?php
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
  ?>

  <div class="detail-header">
    <h1>Detail Paket Wisata - <?= $row['nama'] ?></h1>
  </div>

  <div class="detail-content">
    <div class="detail-card">
      <img src="../../images/<?= $row['gambar'] ?>" alt="<?= $row['nama'] ?>">
      <h2><?= $row['nama'] ?></h2>
      <p><strong>Durasi:</strong> <?= $row['durasi'] ?></p>
      <p><strong>Deskripsi:</strong> <?= $row['deskripsi'] ?></p>
      <div class="price-info">
        <p><strong>Harga:</strong> Rp<?= number_format($row['harga']) ?></p>
        <p class="discount">Diskon: <?= $row['diskon'] ?>%</p>
      </div>
      <button><a href="pembayaran.php?id=<?= $row['id'] ?>" style="color:white;">Pesan Sekarang</a></button>
      <button><a href="discount.php?id=<?= $row['id'] ?>" style="color:white;">Lihat Diskon</a></button>
      <button><a href="rekomendasigayafoto.php?id=<?= $row['id'] ?>" style="color:white;">Rekomendasi Foto</a></button>
    </div>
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
