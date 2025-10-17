<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";

include('db_connection.php');
$query = "SELECT * FROM layanan";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Halaman Admin - Layanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-color: #f4f4f4;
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
      box-shadow: 4px 0 8px rgba(0, 0, 0, 0.2);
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
      margin: 15px 0;
    }

    .sidebar-menu li a {
      color: white;
      text-decoration: none;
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
      margin-left: 260px;
      padding: 30px;
    }

    .header {
      background-color: #ecf0f1;
      padding: 15px 25px;
      border-radius: 10px;
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .username {
      font-weight: bold;
      color: #2c3e50;
    }

    .btn {
      padding: 8px 14px;
      font-size: 14px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      margin: 3px;
      display: inline-block;
      color: white;
    }

    .btn-primary { background-color: #3498db; }
    .btn-primary:hover { background-color: #2980b9; }

    .btn-warning { background-color: #f39c12; }
    .btn-warning:hover { background-color: #d35400; }

    .btn-danger { background-color: #e74c3c; }
    .btn-danger:hover { background-color: #c0392b; }

    h1 {
      color: #2c3e50;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 14px;
      vertical-align: top;
    }

    th {
      background-color: #3498db;
      color: white;
      font-weight: 600;
    }

    tr:hover {
      background-color: #f0f8ff;
    }

    img {
      max-width: 100px;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .action-buttons {
      display: flex;
      gap: 10px;
    }

    @media screen and (max-width: 768px) {
      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .sidebar {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-header">GOTOUR</div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="admin_paket.php">Wisata</a></li>
    <li><a href="users.php">Users</a></li>
    
    <li><a href="testimoni.php">User Posts</a></li>
    <li><a href="discount.php">Discount</a></li>
    <li><a href="Layanan_admin.php" class="active">Layanan Admin</a></li>
	 <li><a href="rekomendasigayafoto.php" >Rekomendasi Foto</a></li>
  </ul>
</div>

<div class="main-content">
  <header class="header">
    <input type="text" class="form-control w-25" placeholder="Cari..." />
    <div class="user-info">
      <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
      <?php if ($username !== "Tamu"): ?>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <h1>Daftar Layanan</h1>
  <a href="Tambah_Layanan.php" class="btn btn-primary">+ Tambah Layanan</a>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>";
          echo "<td>{$no}</td>";
          echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
          echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
          echo "<td><img src='../images/" . htmlspecialchars($row['gambar']) . "' alt=''></td>";
          echo "<td class='action-buttons'>
                  <a href='edit_Layanan.php?id={$row['id']}' class='btn btn-warning'>Edit</a>
                  <a href='hapus_layanan.php?id={$row['id']}' class='btn btn-danger' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                </td>";
          echo "</tr>";
          $no++;
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
