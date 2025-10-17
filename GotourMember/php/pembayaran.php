<?php
include('db_connection.php');
session_start();

$username = $email = $nama = $alamat = $No_Telp = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql_user = "SELECT username, email, nama, alamat, No_Telp FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql_user);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result_user = $stmt->get_result();
    if ($result_user->num_rows > 0) {
        $user = $result_user->fetch_assoc();
        $username = htmlspecialchars($user['username']);
        $email = $user['email'];
        $nama = $user['nama'];
        $alamat = $user['alamat'];
        $No_Telp = $user['No_Telp'];
    }
    $stmt->close();
}


$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id = $id");
$row = mysqli_fetch_assoc($result);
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pembayaran Paket Wisata - GoTour</title>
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
    .auth-buttons .login-btn, .auth-buttons .signup-btn {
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
    .payment-info {
      font-size: 16px;
      margin-top: 20px;
      text-align: left;
    }
    .payment-info label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #333;
    }
    .payment-info select, .payment-info input {
      padding: 10px;
      width: 100%;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 16px;
      box-sizing: border-box;
    }
    .payment-info input:focus, .payment-info select:focus {
      border-color: #888;
      outline: none;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }
    .form-section {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 6px;
      border: 1px solid #ddd;
      margin-top: 15px;
      display: none;
    }
    .form-section h3 {
      font-size: 18px;
      margin: 10px 0 15px;
      color: #444;
    }
    .payment-info button {
      background: black;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 20px;
      width: 100%;
    }
	footer {
  background-color: #222;
  color: white;
  padding: 40px 20px;
  font-size: 14px;
}

footer .container {
  max-width: 1200px;
  margin: auto;
}

footer .row {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 30px;
}

footer h3 {
  font-size: 16px;
  border-bottom: 2px solid #555;
  padding-bottom: 5px;
  margin-bottom: 10px;
}

footer ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

footer ul li {
  margin: 6px 0;
}

footer ul li a {
  color: #bbb;
  text-decoration: none;
  transition: color 0.3s ease;
}

footer ul li a:hover {
  color: #fff;
}

footer .copyright {
  text-align: center;
  margin-top: 30px;
  font-size: 13px;
  color: #aaa;
  border-top: 1px solid #444;
  padding-top: 15px;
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
    <div class="logo"><a href="TugasBesar.php"><img src="../../images/IMG_7079-removebg-preview.png" alt="GoTour Logo"></a></div>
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
      <?php if ($username) { ?>
        <span>Selamat datang, <?= $username; ?></span>
		<a href="?logout=true" class="logout-btn">Logout</a> <!-- Logout button added here -->
      <?php } else { ?>
        <a href="../php/Login.php" class="login-btn">Login</a>
        <a href="../php/daftarkhai.php" class="signup-btn">Daftar</a>
      <?php } ?>
    </div>
  </nav>

  <div class="detail-header">
    <h1>Pembayaran Paket Wisata – <?= $row['nama']; ?></h1>
  </div>

  <div class="detail-content">
    <div class="detail-card">
      <img src="../../images/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
      <h2><?= $row['nama']; ?></h2>
      <p><strong>Durasi:</strong> <?= $row['durasi']; ?></p>
      <p><strong>Deskripsi:</strong> <?= $row['deskripsi']; ?></p>
      <div class="price-info">
        <p><strong>Harga:</strong> Rp<?= number_format($row['harga']); ?></p>
        <p class="discount">Diskon: <?= $row['diskon']; ?>%</p>
      </div>

      <div class="payment-info">
        <p><strong>Masukkan Detail Pembayaran Anda:</strong></p>
        <form action="pembayaranp.php?id=<?= $row['id']; ?>" method="post">
          <input type="text" name="nama" placeholder="Nama Lengkap" value="<?= $nama; ?>" required>
          <input type="email" name="email" placeholder="Email" value="<?= $email; ?>" required>
          <input type="text" name="alamat" placeholder="Alamat Pembeli" value="<?= $alamat; ?>" required>
          <input type="number" name="no_telp" placeholder="Nomor Telepon" value="<?= $No_Telp; ?>" required>

          
          <select id="payment-method" name="metode_pembayaran" onchange="updatePaymentForm()" required>
            <option value="">--Pilih Metode Pembayaran--</option>
            <option value="transfer">Transfer Bank</option>
            <option value="credit-card">Kartu Kredit</option>
            <option value="digital-wallet">E-Wallet</option>
            <option value="cash">Uang Tunai</option>
          </select>

          <div id="transfer" class="form-section">
            <h3>Transfer Bank</h3>
            <label for="bank-name">Nama Bank:</label>
            <input type="text" id="bank-name" name="bank_name" placeholder="Contoh: BCA, BRI, Mandiri">
            <label for="account-number">Nomor Rekening:</label>
            <input type="text" id="account-number" name="account_number" placeholder="Contoh: 1234567890">
          </div>

          <div id="credit-card" class="form-section">
            <h3>Kartu Kredit</h3>
            <label for="card-number">Nomor Kartu:</label>
            <input type="text" id="card-number" name="card_number" placeholder="Contoh: 4111 1111 1111 1111">
            <label for="card-holder">Nama Pemilik Kartu:</label>
            <input type="text" id="card-holder" name="card_holder" placeholder="Contoh: John Doe">
            <label for="cvv">CVV:</label>
            <input type="password" id="cvv" name="cvv" placeholder="Contoh: 123">
          </div>

          <div id="digital-wallet" class="form-section">
            <h3>E-Wallet</h3>
            <label for="wallet-platform">Platform:</label>
            <input type="text" id="wallet-platform" name="wallet_platform" placeholder="Contoh: OVO">
            <label for="phone-wallet">Nomor Telepon:</label>
            <input type="text" id="phone-wallet" name="wallet_phone" placeholder="081234567890">
          </div>

          <div id="cash" class="form-section">
            <h3>Uang Tunai</h3>
            <label for="cash-amount">Nominal:</label>
            <input type="text" id="cash-amount" name="cash_amount" placeholder="Contoh: 1500000">
          </div>

          <button type="submit">Lanjutkan Pembayaran</button>
        </form>
      </div>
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

  <script>
    function updatePaymentForm() {
      const methods = ['transfer', 'credit-card', 'digital-wallet', 'cash'];
      methods.forEach(id => document.getElementById(id).style.display = 'none');
      const selected = document.getElementById('payment-method').value;
      if (selected) document.getElementById(selected).style.display = 'block';
    }
  </script>
  
</body>
</html>
