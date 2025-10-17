<?php
// Koneksi ke database
include('db_connection.php');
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
  <title>Destinasi Populer</title>
  <link rel="stylesheet" href="../css/destinasipopuler.css">
  <style>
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

  <div class="container">
    <header>
      <nav class="navbar">
        <div class="logo">
          <a href="../php/1.php"> 
            <img src="../../images/IMG_7079-removebg-preview.png" alt="GoTour Logo" style="height: 50px;">
          </a>
        </div>
        <ul class="nav-links">
          <li><a href="../php/TugasBesar.php">Beranda</a></li>
          <li><a href="../php/paketwisata.php">Paket Wisata</a></li>
          <li><a href="../php/kategori.php">Kategori</a></li>
          <li><a href="../php/destinasipopuler.php">Destinasi Populer</a></li>
          <li><a href="../php/layanan.php">Layanan</a></li>
          <li><a href="../php/testimoni.php">Testimoni</a></li>
          <li><a href="../php/blog1.php">Blog</a></li>
          <li><a href="../php/bantuankami.php" class="Bantuan Kami-btn">Bantuan Kami</a></li> 
        </ul>
        <div class="auth-buttons">
          <?php if (isset($username)) { ?>
            <div class="account-info">
              <span>Selamat datang, <?php echo $username; ?></span>
			  <a href="?logout=true" class="logout-btn">Logout</a> <!-- Logout button added here -->
            </div>
          <?php } else { ?>
            <a href="../php/Login.php" class="login-btn">Login</a>
            <a href="../php/daftarkhai.php" class="signup-btn">Daftar</a>
          <?php } ?>
        </div>
      </nav>
    </header>
    <br>

    <section id="destinasi-populer">
      <h1>Destinasi Populer</h1>
      <p>Temukan destinasi wisata terbaik yang paling populer untuk liburan Anda! Berikut adalah beberapa pilihan destinasi yang kami rekomendasikan:</p>
  
      <div class="destinasi">
        <div class="destinasi-item">
          <img src="../../images/barga.webp" alt="Jalan Braga">
          <h2>Jalan Braga</h2>
          <p>Jalan Braga adalah ikon kota Bandung yang memadukan nuansa kolonial dan modern. Nikmati keindahan arsitektur, kafe unik, dan suasana malam yang memikat.</p>
          <a href="../php/braga.php" class="btn-detail">Selengkapnya</a>
        </div>
  
        <div class="destinasi-item">
          <img src="../../images/Barusen Hills Ciwidey.jpg" alt="Ciwidey">
          <h2>Ciwidey</h2>
          <p>Ciwidey menawarkan keindahan alam pegunungan yang menakjubkan. Kunjungi perkebunan teh, Situ Patenggang, dan nikmati udara segar pegunungan.</p>
          <a href="../php/barusen hills ciwidey.php" class="btn-detail">Selengkapnya</a>
        </div>
  
        <div class="destinasi-item">
          <img src="../../images/lembang.jpeg" alt="Lembang">
          <h2>Lembang</h2>
          <p>Lembang adalah destinasi favorit untuk wisata keluarga. Jelajahi seluruh Floating Market, Farmhouse, atau nikmati pemandangan indah di The Lodge Maribaya.</p>
          <a href="../php/lembang.php" class="btn-detail">Selengkapnya</a>
        </div>
  
        <div class="destinasi-item">
          <img src="../../images/kawah putih ciwidey.webp" alt="Kawah Putih">
          <h2>Kawah Putih</h2>
          <p>Kawah Putih adalah danau vulkanik dengan air berwarna putih kehijauan yang eksotis. Lokasinya sejuk menjadikannya tempat yang sempurna untuk bersantai.</p>
          <a href="../php/kawahputihciwidey.php" class="btn-detail">Selengkapnya</a>
        </div>
  
        <div class="destinasi-item">
          <img src="../../images/kampung cai ranva upas.webp" alt="Kampung Cai Ranca Upas">
          <h2>Kampung Cai </h2>
          <p>Kampung Cai Ranca Upas adalah tempat berkemah dengan pemandangan indah. Nikmati interaksi dengan rusa dan berbagai aktivitas outdoor lainnya.</p>
          <a href="../php/kampung Cai Ranca Upas.php" class="btn-detail">Selengkapnya</a>
        </div>
      </div>
    </section>

    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-3">
            <h3>Informasi</h3>
            <ul>
              <li>Alamat: Jl. Telekomunikasi, Bandung, Jawa Barat, Indonesia</li>
              <li>Telepon: 0821-2937-9808</li>
              <li>Email: <a href="../php/mailto:tamafataya01@gmail.com">tamafataya01@gmail.com</a></li>
            </ul>
          </div>
          <div class="col-md-3">
            <h3>Media Sosial</h3>
            <ul>
              <li><a href="../php/#">Instagram</a></li>
              <li><a href="../php/#">Facebook</a></li>
              <li><a href="../php/#">Twitter</a></li>
            </ul>
          </div>
          <div class="col-md-3">
            <h3>Layanan</h3>
            <ul>
              <li>Paket Wisata</li>
              <li>Pemandu Wisata</li>
              <li>Transportasi</li>
              <li>Akomodasi</li>
              <li>Aktivitas Tambahan</li>
            </ul>
          </div>
          <div class="col-md-3">
            <h3>Bantuan</h3>
            <ul>
              <li><a href="../php/#">FAQ</a></li>
              <li><a href="../php/#">Syarat dan Ketentuan</a></li>
              <li><a href="../php/#">Kebijakan Privasi</a></li>
            </ul>
          </div>
        </div>
        <div class="copyright">
          <p>&copy; 2024 GoTour. Hak cipta dilindungi.</p>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>
