<?php
session_start();

// Koneksi ke database
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gotour";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data testimoni
$sql = "SELECT name, description, photo FROM testimonials";
$result = $conn->query($sql);

$testimonials = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Testimoni - GoTour Bandung</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/Tugasbesar.css">
  <style>
    /* Tambahkan styling tombol biar tetap cakep */
	#testimoni {
  background-color: #f9f9f9;
  padding: 60px 20px;
  text-align: center;
}

#testimoni h2 {
  font-size: 2.5rem;
  color: #2c3e50;
  margin-bottom: 40px;
}

.testimonial-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}

.testimonial-card {
  background-color: #ffffff;
  border-radius: 10px;
  padding: 25px;
  width: 280px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-5px);
}

.testimonial-photo {
  width: 100%;
  max-width: 200px;
  height: 200px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 15px;
  border: 3px solid #4CAF50;
}

.testimonial-card p {
  font-size: 1rem;
  font-style: italic;
  color: #555;
  margin: 10px 0;
}

.testimonial-card h4 {
  font-size: 1.2rem;
  color: #4CAF50;
  margin-top: 10px;
}

.add-testimoni-btn {
  display: inline-block;
  background-color: #4CAF50;
  color: white;
  padding: 12px 20px;
  font-size: 1rem;
  text-decoration: none;
  border-radius: 6px;
  transition: background-color 0.3s ease;
}

.add-testimoni-btn:hover {
  background-color: #388e3c;
}

    .add-testimoni-btn {
      background-color: #3498db;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
    }
    .add-testimoni-btn:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="logo">
    <a href="../php/1.php"><img src="../images/IMG_7079-removebg-preview.png" alt="GoTour Logo" style="height: 50px;"></a>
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
    <a href="Login.php" class="login-btn">Login</a>
    <a href="daftarkhai.php" class="signup-btn">Daftar</a>
  </div>
</nav>

<br><br>

<section id="testimoni">
  <section class="testimonials">
    <h2>Testimoni Pelanggan</h2>
    <div class="testimonial-cards">
      <?php foreach ($testimonials as $testimoni): ?>
        <div class="testimonial-card">
          <img src="../<?php echo htmlspecialchars($testimoni['photo']); ?>" alt="foto_<?php echo htmlspecialchars($testimoni['name']); ?>" class="testimoni-photo" width="250px" height="250px">
          <p><?php echo htmlspecialchars($testimoni['description']); ?></p>
          <h4>- <?php echo htmlspecialchars($testimoni['name']); ?></h4>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</section>

<br>

  <button class="add-testimoni-btn" onclick="alert('Silakan login terlebih dahulu untuk menambahkan testimoni!')">Tambah Testimoni</button>


<br><br>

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

</body>
</html>
