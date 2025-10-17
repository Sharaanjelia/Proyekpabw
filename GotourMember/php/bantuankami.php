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
  <title>Bantuan kami- GoTour Bandung</title>
  <link rel="stylesheet" href="../css/bantuankami.css">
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
  <nav class="navbar">
    <div class="logo">
      <a href="../php/../php/1.php"> 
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
  <br><br>

  <main>
    <section class="help-section">
      <h1>Bantuan Kami</h1>
      <p>Jika Anda memiliki pertanyaan atau membutuhkan bantuan, jangan ragu untuk menghubungi kami melalui salah satu metode berikut:</p>

      <div class="help-options">
        <div class="option">
          <h2>Email</h2>
          <p>Kirimkan email ke <strong>tamafataya01@gmail.com</strong></p>
        </div>

        <div class="option">
          <h2>Telepon</h2>
          <p>Hubungi kami di <strong>+62 821-2937-9808</strong></p>
        </div>

        <div class="option">
          <h2>Chat Langsung</h2>
          <p>Klik tombol di bawah untuk memulai chat langsung dengan tim kami.</p>
          <button>Mulai Chat</button>
        </div>
      </div>

      <h2>FAQ</h2>
      <p>Kami telah menyusun daftar pertanyaan yang sering diajukan untuk membantu Anda menemukan jawaban dengan cepat.</p>
      <ul class="faq-list">
        <li><strong>Bagaimana cara memesan paket wisata?</strong> Anda dapat memesan melalui halaman <a href="../php/paketwisata.php">Paket Wisata</a>.</li>
        <li><strong>Apakah saya bisa membatalkan pesanan?</strong> Ya, pembatalan dapat dilakukan melalui akun Anda atau dengan menghubungi kami.</li>
        <li><strong>Bagaimana cara mendapatkan promo?</strong> Promo tersedia di halaman <a href="../php/halaman diskon.php">Promo</a>.</li>
      </ul>
    </section>
  </main>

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
