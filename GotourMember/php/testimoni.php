<?php
// Koneksi database dan sesi
session_start();
include('db_connection.php');

// Cek apakah user sudah login
$username = "Tamu";
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT username FROM users WHERE user_id = $user_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $username = $row['username'];
    }
}

// Ambil testimoni dari database
$sqlTestimoni = "SELECT name, description, photo FROM testimonials";
$resultTestimoni = $conn->query($sqlTestimoni);

$testimonials = [];
if ($resultTestimoni && $resultTestimoni->num_rows > 0) {
    while ($row = $resultTestimoni->fetch_assoc()) {
        $testimonials[] = $row;
    }
}

// Cek jika logout diminta
if (isset($_GET['logout'])) {
    // Hapus sesi dan redirect ke halaman utama setelah logout
    session_destroy();
    echo "<script>
            alert('Logout Berhasil!');
            window.location.href = 'TugasBesar.php';
          </script>";
    exit();
}

// Cek jika logout diminta
// Perbaikan di sini, komentar menggunakan // dan bukan /
if (isset($_GET['logout'])) {
    // Hapus sesi dan redirect ke halaman utama setelah logout
    session_destroy();
    echo "<script>
            alert('Logout Berhasil!');
            window.location.href = 'http://localhost/TubesWebpro/Gotour/php/TugasBesar.php';
          </script>";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bantuan Kami - GoTour Bandung</title>
  <link rel="stylesheet" href="../css/TugasBesar.css">
  <style>
    h2 {
      text-align: center;
      margin-top: 30px;
      color: #2c3e50;
    }

    .testimonial-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }
    .testimonial-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 300px;
    }
    .testimonial-card img {
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .testimonial-card h4 {
      color: #555;
    }

    .testimonial-card p {
      font-style: italic;
      color: #444;
    }

    .add-testimoni-btn {
      display: inline-block;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #2c3e50;
      color: white;
      border-radius: 5px;
      text-decoration: none;
      text-align: center;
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

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">
    <a href="../php/1.php">
      <img src="../../images/IMG_7079-removebg-preview.png" alt="Logo" style="height: 50px;">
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
    <?php if ($username !== "Tamu") : ?>
      <div class="account-info">Selamat datang, <?= htmlspecialchars($username); ?></div>
      <a href="?logout=true" class="logout-btn">Logout</a>
    <?php else: ?>
      <a href="Login.php">Login</a>
      <a href="daftarkhai.php">Daftar</a>
    <?php endif; ?>
  </div>
</nav>

<!-- Konten Testimoni -->
<section id="testimoni">
  <h2>Testimoni Pelanggan</h2>
  <div class="testimonial-cards">
    <?php foreach ($testimonials as $testimoni): ?>
      <div class="testimonial-card">
        <img src="../<?= htmlspecialchars($testimoni['photo']) ?>" alt="Foto <?= htmlspecialchars($testimoni['name']) ?>" width="200px" height="200px">
        <p>"<?= htmlspecialchars($testimoni['description']) ?>"</p>
        <h4>- <?= htmlspecialchars($testimoni['name']) ?></h4>
      </div>
    <?php endforeach; ?>
  </div>
  <a href="submit_testimoni.php" class="add-testimoni-btn">+ Tambah Testimoni</a>
</section>

<!-- Footer -->
<footer>
  <div class="row">
    <div>
      <h3>Informasi</h3>
      <ul>
        <li>Alamat: Jl. Telekomunikasi, Bandung</li>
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
    <p>&copy; <?= date("Y") ?> GoTour. Hak cipta dilindungi.</p>
  </div>
</footer>

</body>
</html>
