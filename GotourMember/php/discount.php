<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "gotour");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data diskon
$query = "SELECT * FROM discount";
$result = $koneksi->query($query);
// Memulai sesi untuk mendapatkan ID pengguna yang login
session_start();

// Memeriksa apakah pengguna sudah login
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Mengambil data username dari database berdasarkan user_id
    $sql = "SELECT username FROM users WHERE user_id = $user_id";
    $result_user = $koneksi->query($sql);  // Perbaikan: gunakan $koneksi

    // Memeriksa apakah ada hasil
    if ($result_user->num_rows > 0) {
        // Mengambil data username
        $row = $result_user->fetch_assoc();
        $username = $row['username'];
    } else {
        $username = "Pengguna Tidak Ditemukan";
    }
} else {
    $username = "Tamu";
}

$koneksi->close();  // Pastikan menutup koneksi dengan benar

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
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Diskon - GoTour</title>
  <link rel="stylesheet" href="../css/Tugasbesar.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
  <style>
    .discount-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 40px 20px;
      background-color: #f9f9f9;
    }

    .discount-card {
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
      width: 300px;
      text-align: center;
    }

    .discount-card h2 {
      color: #009688;
      font-size: 1.4em;
    }

    .discount-card p {
      margin: 5px 0;
    }

    .discount-card .valid-until {
      font-size: 0.9em;
      color: #777;
    }

    .discount-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .section-title {
      text-align: center;
      font-size: 2em;
      margin-top: 100px;
      color: #333;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="container">
    <header>
      <nav class="navbar">
        <div class="logo">
          <a href="tentangkami.php"> 
            <img src="../../images/IMG_7079-removebg-preview.png" alt="GoTour Logo" style="height: 50px;" />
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
          <li><a href="bantuankami.php" class="Bantuan Kami-btn">Bantuan Kami</a></li> 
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
  </div>
  
  <!-- Konten Diskon -->
  <h1 class="section-title">Promo & Diskon Tersedia</h1>
  <div class="discount-container">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="discount-card">
          <?php if (!empty($row['image'])): ?>
            <!-- Menampilkan gambar diskon yang diupload -->
            <img src="../../uploads"<?= htmlspecialchars($row['image']) ?>" alt="Diskon <?= htmlspecialchars($row['title']) ?>" class="discount-img">
          <?php else: ?>
            <span>No Image Available</span>
          <?php endif; ?>
          <h2><?= htmlspecialchars($row['title']) ?></h2>
          <p><?= htmlspecialchars($row['description']) ?></p>
          <p><strong>Diskon:</strong> <?= htmlspecialchars($row['percentage']) ?>%</p>
          <p class="valid-until"><strong>Berlaku sampai:</strong> <?= htmlspecialchars($row['valid_until']) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align: center;">Belum ada promo aktif saat ini.</p>
    <?php endif; ?>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <h3>Informasi</h3>
          <ul>
            <li>Alamat: Jl. Telekomunikasi, Bandung, Jawa Barat, Indonesia</li>
            <li>Telepon: 0821-2937-9808</li>
            <li>Email: <a href="mailto:tamafataya01@gmail.com">tamafataya01@gmail.com</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h3>Media Sosial</h3>
          <ul>
            <li><a href="#">Instagram</a></li>
            <li><a href="#">Facebook</a></li>
            <li><a href="#">Twitter</a></li>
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

<?php $koneksi->close(); ?>
</body>
</html>