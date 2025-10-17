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
    <title>Tentang GoTour</title>
    <link rel="stylesheet" href="../css/1.css">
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
                  <a href="../php/../php/tentangkami.php"> 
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
        <br><br>
    
        <div class="container2">
            <section>
                <h2>Visi dan Misi</h2>
                <p>Visi kami adalah menjadi platform terbaik untuk membantu pengguna menjelajahi dunia dengan cara yang mudah dan menyenangkan. Misi kami adalah menyediakan layanan berkualitas tinggi yang mengutamakan kebutuhan pelanggan, serta memberikan pengalaman tak terlupakan dalam setiap perjalanan Anda.</p>
            </section>

            <section>
                <h2>Siapa Kami?</h2>
                <p>Kami adalah tim yang berdedikasi dalam menciptakan aplikasi perjalanan yang memudahkan pengguna untuk menemukan, merencanakan, dan menikmati destinasi impian mereka. Dengan pengalaman bertahun-tahun di industri pariwisata, kami berkomitmen untuk memberikan layanan terbaik kepada Anda.</p>
            </section>

            <section>
                <h2>Tim Kami</h2>
                <div class="team">
                    <div class="team-member">
                        <img src="../../images/WhatsApp Image 2025-01-07 at 00.01.22_e7d1f783.jpg" alt="Anggota Tim 1">
                        <h3>Fataya Pratama</h3>
                        <p>CEO & Pendiri</p>
                    </div>
                    <div class="team-member">
                        <img src="../../images/WhatsApp Image 2025-01-06 at 13.06.05_12d1f625.jpg" alt="Anggota Tim 2">
                        <h3>Shara Anjelia</h3>
                        <p>Kepala Operasi</p>
                    </div>
                    <div class="team-member">
                        <img src="../../images/WhatsApp Image 2025-01-06 at 13.08.27_98d90837.jpg" alt="Anggota Tim 3">
                        <h3>Khairunnisa Nur Aqila</h3>
                        <p>Desainer UI/UX</p>
                    </div>
                </div>
            </section>

            <section>
                <h2>Hubungi Kami</h2>
                <p>Jika Anda memiliki pertanyaan atau butuh bantuan, jangan ragu untuk menghubungi kami melalui layanan kami atau melalui media sosial kami.</p>
            </section>
        </div>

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
    </div>
</body>
</html>
