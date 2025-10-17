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
    <title>Kategori Wisata</title>
    <link rel="stylesheet" href="../css/kategori.css">  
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
      <br>
      <br>
    </header>

    <div class="container2">
      <section>
          <h1>Paket Wisata Terbanyak Di Kunjungi Berdasarkan Per Kategori<br>
          Berikut Merupakan Data Pengunjung Per Bulan Di Setiap Paket Wisata Berdasarkan Kategorinya</h1>
      </section>
    </div>

    <div class="container2">
        <div class="categories">
            <div class="category-card">
                <img src="../../images/pantai.jpeg" alt="Wisata Pantai">
                <h3>Pantai</h3>
                <p>Nikmati keindahan pasir putih dan ombak yang menenangkan di berbagai pantai terbaik.</p>
                <div class="statistics">
                    <h2>Statistik Pengunjung - Pantai</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Pengunjung</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Januari</td><td>7,200</td></tr>
                            <tr><td>Februari</td><td>4,000</td></tr>
                            <tr><td>Maret</td><td>5,500</td></tr>
                            <tr><td>April</td><td>2,500</td></tr>
                            <tr><td>Mei</td><td>9,500</td></tr>
                            <tr><td>Juni</td><td>7,000</td></tr>
                            <tr><td>Juli</td><td>3,800</td></tr>
                            <tr><td>Agustus</td><td>12,300</td></tr>
                            <tr><td>September</td><td>12,300</td></tr>
                            <tr><td>Oktober</td><td>11,500</td></tr>
                            <tr><td>November</td><td>19,300</td></tr>
                            <tr><td>Desember</td><td>20,500</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="category-card">
                <img src="../../images/gunung1.jpeg" alt="Wisata Gunung">
                <h3>Gunung</h3>
                <p>Rasakan petualangan mendaki gunung dan pemandangan yang memukau dari puncaknya.</p>
                <div class="statistics">
                    <h2>Statistik Pengunjung - Gunung</h2>
                    <table>
                        <thead>
                            <tr><th>Bulan</th><th>Pengunjung</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Januari</td><td>1,200</td></tr>
                            <tr><td>Februari</td><td>1,000</td></tr>
                            <tr><td>Maret</td><td>2,500</td></tr>
                            <tr><td>April</td><td>1,500</td></tr>
                            <tr><td>Mei</td><td>3,500</td></tr>
                            <tr><td>Juni</td><td>5,000</td></tr>
                            <tr><td>Juli</td><td>4,800</td></tr>
                            <tr><td>Agustus</td><td>9,300</td></tr>
                            <tr><td>September</td><td>7,300</td></tr>
                            <tr><td>Oktober</td><td>6,500</td></tr>
                            <tr><td>November</td><td>6,300</td></tr>
                            <tr><td>Desember</td><td>9,500</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="category-card">
                <img src="../../images/kota.jpeg" alt="Wisata Kota">
                <h3>Kota</h3>
                <p>Jelajahi gemerlap kota dan nikmati pengalaman budaya, kuliner, serta belanja.</p>
                <div class="statistics">
                    <h2>Statistik Pengunjung - Kota</h2>
                    <table>
                        <thead>
                            <tr><th>Bulan</th><th>Pengunjung</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Januari</td><td>12,200</td></tr>
                            <tr><td>Februari</td><td>14,000</td></tr>
                            <tr><td>Maret</td><td>11,500</td></tr>
                            <tr><td>April</td><td>12,500</td></tr>
                            <tr><td>Mei</td><td>13,500</td></tr>
                            <tr><td>Juni</td><td>24,000</td></tr>
                            <tr><td>Juli</td><td>15,800</td></tr>
                            <tr><td>Agustus</td><td>22,300</td></tr>
                            <tr><td>September</td><td>21,300</td></tr>
                            <tr><td>Oktober</td><td>21,500</td></tr>
                            <tr><td>November</td><td>22,300</td></tr>
                            <tr><td>Desember</td><td>31,500</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="result">
        <button class="carii"><a href="../php/statistik.php"> lihat statistics <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
          <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
        </svg></a></button>
    </div>
    <br>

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
</body>
</html>
