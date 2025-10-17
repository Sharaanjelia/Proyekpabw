<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Tambah paket wisata
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'] ?? 0;

    $gambar = null;
    if ($_FILES['gambar']['error'] === 0) {
        $uploadDir = '../images/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        $uploadFile = $uploadDir . $gambar;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadFile);
    }

    $query = "INSERT INTO paket_wisata (nama, durasi, harga, diskon, gambar) VALUES 
              ('$nama', '$durasi', '$harga', '$diskon', '$gambar')";
    mysqli_query($conn, $query);
    header("Location: admin_paket.php");
    exit();
}

$query = "SELECT * FROM paket_wisata";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin - Paket Wisata</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
    }

    .sidebar {
      background-color: #2c3e50;
      color: white;
      width: 250px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
    }

    .sidebar-header {
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .sidebar-menu {
      list-style: none;
      padding: 0;
    }

    .sidebar-menu li {
      margin: 10px 0;
    }

    .sidebar-menu li a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }

    .sidebar-menu li a:hover {
      background-color: #1abc9c;
      border-radius: 0 25px 25px 0;
    }

    .main-content {
      margin-left: 260px;
      padding: 30px;
    }

    .header {
      background-color: #ecf0f1;
      padding: 15px 25px;
      border-radius: 8px;
      margin-bottom: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .username {
      font-weight: bold;
      color: #2c3e50;
    }

    .btn {
      padding: 10px 18px;
      font-size: 14px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin: 3px;
      text-decoration: none;
    }

    .btn-primary { background-color: #3498db; color: white; }
    .btn-primary:hover { background-color: #2980b9; }

    .btn-warning { background-color: #f39c12; color: white; }
    .btn-warning:hover { background-color: #d35400; }

    .btn-danger { background-color: #e74c3c; color: white; }
    .btn-danger:hover { background-color: #c0392b; }

    h2 {
      color: #2c3e50;
    }

    form.form-paket {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      max-width: 500px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 30px;
    }

    form.form-paket label {
      font-weight: 600;
      margin-bottom: 4px;
    }

    form.form-paket input[type="text"],
    form.form-paket input[type="number"],
    form.form-paket input[type="file"] {
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    form.form-paket button {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 5px;
      cursor: pointer;
    }

    form.form-paket button:hover {
      background-color: #2980b9;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
      margin-top: 10px;
    }

    th, td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #3498db;
      color: #fff;
      font-weight: 600;
    }

    img {
      width: 100px;
      border-radius: 8px;
      object-fit: cover;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-header">GOTOUR</div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="admin_paket.php" class="active">Wisata</a></li>
    <li><a href="users.php">Users</a></li>
    
    <li><a href="testimoni.php">User Posts</a></li>
    <li><a href="discount.php">Discount</a></li>
    <li><a href="Layanan_admin.php">Layanan Admin</a></li>
	 <li><a href="rekomendasigayafoto.php" class="active">Rekomendasi Foto</a></li>
  </ul>
</div>

<div class="main-content">
  <div class="header">
    <input type="text" class="form-control w-25" placeholder="Cari..." />
    <div class="user-info">
      <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <h2>Tambah Paket Wisata</h2>
  <form method="POST" enctype="multipart/form-data" class="form-paket">
    <div>
      <label>Nama Paket</label>
      <input type="text" name="nama" required>
    </div>
    <div>
      <label>Durasi</label>
      <input type="text" name="durasi" required>
    </div>
    <div>
      <label>Harga</label>
      <input type="number" name="harga" required>
    </div>
    <div>
      <label>Diskon (%)</label>
      <input type="number" name="diskon">
    </div>
    <div>
      <label>Gambar</label>
      <input type="file" name="gambar" required>
    </div>
    <button type="submit" name="submit">Tambah</button>
  </form>

  <h2>Daftar Paket Wisata</h2>
  <table>
    <thead>
      <tr>
        <th>Nama</th>
        <th>Durasi</th>
        <th>Harga</th>
        <th>Diskon</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['durasi']) ?></td>
          <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td><?= htmlspecialchars($row['diskon']) ?>%</td>
          <td><img src="../images/<?= htmlspecialchars($row['gambar']) ?>" alt="Gambar Paket"></td>
          <td>
            <a href="edit_paket.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus_paket.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
