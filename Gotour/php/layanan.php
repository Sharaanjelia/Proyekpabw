<?php
// Koneksi ke database
include('db_connection.php');

// Query untuk mendapatkan semua layanan dari database
$query = "SELECT * FROM layanan";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - GoTour Bandung</title>
    <link rel="stylesheet" href="../css/Tugasbesar.css">
</head>

<body>
  <nav class="navbar">
    <div class="logo">
      <a href="../php/1.php"> 
        <img src="../images/IMG_7079-removebg-preview.png" alt="GoTour Logo" style="height: 50px;">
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
      <a href="../php/Login.php" class="login-btn">Login</a>
      <a href="../php/daftarkhai.php" class="signup-btn">Daftar</a>
    </div>
  </nav>
  <br>

  <section id="layanan">
    <section class="services">
      <h2>Layanan Kami</h2>
      <div class="service-cards">
        <?php
        // Menampilkan layanan dari database
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='service-card'>";
            echo "<h3>" . $row['judul'] . "</h3>";
            echo "<img src='../../images/" . $row['gambar'] . "' alt='" . $row['judul'] . "' width='100' height='100'>";
            echo "<p>" . $row['deskripsi'] . "</p>";
            echo "</div>";
        }
        ?>
      </div>
    </section>
  </section>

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

<?php
// Tutup koneksi
mysqli_close($conn);
?>
