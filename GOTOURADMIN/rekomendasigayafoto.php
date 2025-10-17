<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";
include 'db_connection.php';

$data = mysqli_query($conn, "SELECT * FROM foto_rekomendasi ORDER BY id DESC");
$fotoList = [];
while ($row = mysqli_fetch_assoc($data)) {
    $fotoList[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rekomendasi Gaya Foto - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .sidebar {
      background-color: #2c3e50;
      color: white;
      width: 220px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
      box-shadow: 4px 0 8px rgba(0, 0, 0, 0.2);
    }

    .sidebar-header {
      text-align: center;
      padding: 10px;
    }

    .sidebar h2 {
      font-size: 1.2rem;
      color: #ecf0f1;
    }

    .sidebar-menu {
      list-style: none;
      padding: 0;
      margin-top: 20px;
    }

    .sidebar-menu li {
      margin: 10px 0;
    }

    .sidebar-menu li a {
      text-decoration: none;
      color: white;
      display: block;
      padding: 10px 20px;
      transition: background-color 0.3s ease;
      border-radius: 5px;
    }

    .sidebar-menu li a:hover,
    .sidebar-menu li a.active {
      background-color: #1abc9c;
    }

    .main-content {
      margin-left: 220px;
      padding: 30px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #ecf0f1;
      padding: 15px 25px;
      border-radius: 8px;
      margin-bottom: 25px;
    }

    .username {
      font-weight: bold;
      font-size: 16px;
    }

    .container h2 {
      margin-bottom: 20px;
      color: #2c3e50;
      font-size: 24px;
      border-left: 5px solid #1abc9c;
      padding-left: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #3498db;
      color: white;
      font-size: 16px;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    img {
      border-radius: 6px;
      max-height: 100px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .btn-sm {
      padding: 5px 10px;
      font-size: 13px;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      table {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-header">
    <h2>GOTOUR</h2>
  </div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="admin_paket.php">Wisata</a></li>
    <li><a href="users.php">Users</a></li>
    
    <li><a href="testimoni.php">User Posts</a></li>
    <li><a href="discount.php">Discount</a></li>
    <li><a href="layanan_admin.php">Layanan</a></li>
    <li><a href="rekomendasigayafoto.php" class="active">Rekomendasi Foto</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <!-- Header -->
  <header class="header">
    <input type="text" class="form-control w-25" placeholder="Cari" id="searchInput" />
    <div class="user-info d-flex align-items-center">
      <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
      <?php if ($username != "Tamu"): ?>
        <a href="logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-primary btn-sm ms-3">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Content -->
  <div class="container">
    <h2>Data Rekomendasi Gaya Foto</h2>
    <a href="tambahgayafoto.php" class="btn btn-success mb-3">+ Tambah Foto</a>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Gambar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($fotoList) > 0): ?>
          <?php foreach ($fotoList as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($row['nama_foto']) ?></td>
              <td><?= htmlspecialchars($row['kategori']) ?></td>
              <td>
                <img src="../images/<?= htmlspecialchars($row['gambar']) ?>" alt="Foto" width="100">
              </td>
              <td>
                <a href="editgayafoto.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapusgayafoto.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus foto ini?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5">Belum ada data foto yang ditambahkan.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
