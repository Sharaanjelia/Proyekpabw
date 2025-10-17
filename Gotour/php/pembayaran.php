<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    // Jika pengguna belum login, tampilkan pesan notifikasi dan arahkan ke halaman login
    echo "<script>
            alert('Anda harus login terlebih dahulu untuk melanjutkan pembayaran.');
            window.location.href = 'Login.php'; // Ganti 'Login.php' dengan URL halaman login Anda
          </script>";
    exit(); // Menghentikan eksekusi kode lebih lanjut
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .notification-container {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .notification-container h2 {
            color: #e74c3c;
        }
        .notification-container p {
            color: #333;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <div class="notification-container">
        <h2>Perhatian!</h2>
        <p>Anda harus login terlebih dahulu untuk melanjutkan pembayaran.</p>
    </div>

</body>
</html>
