<?php
include('db_connection.php');  // Pastikan untuk menghubungkan ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $No_Telp = $_POST['No_Telp'];
    $alamat = $_POST['alamat'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $role = $_POST['role'];  // Menambahkan role

    // Mengecek apakah email sudah terdaftar
    $sql_check_email = "SELECT * FROM users WHERE email = ?";
    $stmt_check_email = $conn->prepare($sql_check_email);
    $stmt_check_email->bind_param("s", $email);
    $stmt_check_email->execute();
    $result_check_email = $stmt_check_email->get_result();

    // Mengecek apakah username sudah terdaftar
    $sql_check_username = "SELECT * FROM users WHERE username = ?";
    $stmt_check_username = $conn->prepare($sql_check_username);
    $stmt_check_username->bind_param("s", $username);
    $stmt_check_username->execute();
    $result_check_username = $stmt_check_username->get_result();

    // Mengecek apakah No_Telp sudah terdaftar
    $sql_check_no_telp = "SELECT * FROM users WHERE No_Telp = ?";
    $stmt_check_no_telp = $conn->prepare($sql_check_no_telp);
    $stmt_check_no_telp->bind_param("s", $No_Telp);
    $stmt_check_no_telp->execute();
    $result_check_no_telp = $stmt_check_no_telp->get_result();

    // Mengecek apakah alamat sudah terdaftar
    $sql_check_alamat = "SELECT * FROM users WHERE alamat = ?";
    $stmt_check_alamat = $conn->prepare($sql_check_alamat);
    $stmt_check_alamat->bind_param("s", $alamat);
    $stmt_check_alamat->execute();
    $result_check_alamat = $stmt_check_alamat->get_result();

    if ($result_check_email->num_rows > 0) {
        // Jika email sudah terdaftar
        $error_message = "Email sudah terdaftar.";
    } elseif ($result_check_username->num_rows > 0) {
        // Jika username sudah terdaftar
        $error_message = "Username sudah terdaftar.";
    } elseif ($result_check_no_telp->num_rows > 0) {
        // Jika No_Telp sudah terdaftar
        $error_message = "Nomor telepon sudah terdaftar.";
    } elseif ($result_check_alamat->num_rows > 0) {
        // Jika alamat sudah terdaftar
        $error_message = "Alamat sudah terdaftar.";
    } else {
        // Jika tidak ada masalah, masukkan data pengguna baru
        $sql = "INSERT INTO users (username, email, nama, alamat, No_Telp, password, role) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $username, $email, $nama, $alamat, $No_Telp, $password, $role);

        if ($stmt->execute()) {
            // Pendaftaran berhasil, redirect ke login.php
            header("Location: login.php");  // Pengalihan ke halaman login setelah pendaftaran berhasil
            exit();  // Pastikan script berhenti di sini setelah pengalihan
        } else {
            $error_message = "Gagal mendaftar: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke file CSS terpisah -->
    <link href="../css/login.css" rel="stylesheet">
</head>
<body>

    <!-- Header Section -->
    <header>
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
    </header>

    <!-- Main Content: Register Form -->
    <div class="auth-container">
        <div class="auth-box">
            <h2>Daftar Akun</h2>
            <?php if (isset($error_message)) { ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php } ?>
            <form action="daftarkhai.php" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="No_Telp" name="No_Telp" placeholder="No Telepon" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat Lengkap" required>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
            </form>
            <div class="auth-footer">
                <span>Sudah punya akun? </span> <a href="../php/Login.php">Login sekarang</a>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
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

    <!-- Bootstrap JS & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
