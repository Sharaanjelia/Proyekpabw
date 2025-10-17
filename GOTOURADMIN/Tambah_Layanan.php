<?php
include('db_connection.php');
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";

// Proses simpan data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $uploads = '../uploads/';

    // Pindahkan file gambar
    if (!file_exists($uploads)) {
        mkdir($uploads, 0777, true);
    }

    move_uploaded_file($tmp, $uploads . $gambar);

    // Simpan ke database
    $query = "INSERT INTO layanan (judul, gambar, deskripsi) VALUES ('$judul', '$gambar', '$deskripsi')";
    mysqli_query($conn, $query);
    header("Location: layanan_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Layanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 30px;
    }

    .container {
      max-width: 600px;
      margin: auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
      margin-bottom: 6px;
      color: #34495e;
    }

    input[type="text"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    textarea {
      resize: vertical;
      height: 120px;
    }

    input[type="submit"] {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      margin-top: 20px;
      cursor: pointer;
      font-size: 15px;
      width: 100%;
    }

    input[type="submit"]:hover {
      background-color: #2980b9;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      text-align: center;
      width: 100%;
    }

    .back-link a {
      color: #3498db;
      text-decoration: none;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Tambah Layanan</h2>
  <form method="POST" enctype="multipart/form-data">
    <label for="judul">Nama Layanan</label>
    <input type="text" name="judul" id="judul" required>

    <label for="gambar">Upload Gambar</label>
    <input type="file" name="gambar" id="gambar" required>

    <label for="deskripsi">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" required></textarea>

    <input type="submit" value="Simpan">
  </form>

  <div class="back-link">
    <a href="layanan_admin.php">← Kembali ke Layanan Admin</a>
  </div>
</div>

</body>
</html>
