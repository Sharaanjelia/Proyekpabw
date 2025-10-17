<?php
include 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekomendasi Foto</title>
  <link rel="stylesheet" href="../css/rekomendasifoto.css">
</head>
<body>
<header>
  <nav class="navbar">
    <div class="logo">
      <a href="../php/1.php">
        <img src="../images/IMG_7079-removebg-preview.png" alt="GoTour Logo" style="height: 50px;">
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
      <a href="Login.php" class="login-btn">Login</a>
      <a href="daftarkhai.php" class="signup-btn">Daftar</a>
    </div>
  </nav>
</header>

<header>
  <br>
  <br>
  <h1>Rekomendasi Foto</h1>
  <p>Temukan inspirasi dari koleksi foto terbaik</p>
</header>

<div class="container">
<?php
$query = "SELECT * FROM foto_rekomendasi ORDER BY id DESC";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
  echo "<div class='photo-card'>";
  echo "<img src='../../images/" . htmlspecialchars($row['gambar']) . "' alt='Foto'>";
  echo "<h3>" . htmlspecialchars($row['nama_foto']) . "</h3>";
  echo "<p>Kategori: " . htmlspecialchars($row['kategori']) . "</p>";
  echo "</div>";
}

?>
</div>

<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImage" alt="Foto yang diklik">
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

<script>
const modal = document.getElementById("myModal");
const modalImage = document.getElementById("modalImage");
const images = document.querySelectorAll(".photo-card img");
const closeBtn = document.querySelector(".close");

document.querySelectorAll(".photo-card img").forEach(image => {
  image.addEventListener("click", () => {
    modal.style.display = "block";
    modalImage.src = image.src;
  });
});

closeBtn.addEventListener("click", () => {
  modal.style.display = "none";
});

window.addEventListener("click", function (event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
});
</script>
</body>
</html>
