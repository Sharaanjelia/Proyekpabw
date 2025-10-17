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

// Query untuk mendapatkan semua layanan dari database
$query = "SELECT * FROM layanan";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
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

<?php
// Tutup koneksi
mysqli_close($conn);
?>
