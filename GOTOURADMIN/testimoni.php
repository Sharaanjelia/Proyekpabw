<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";

include 'db_connection.php';

$sql = "SELECT name, description, photo FROM testimonials";
$result = $conn->query($sql);

$testimonials = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Testimoni - Admin</title>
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
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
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
  
    <li><a href="testimoni.php" class="active">User Posts</a></li>
    <li><a href="discount.php">Discount</a></li>
    <li><a href="Layanan_admin.php">Layanan Admin</a></li>
	 <li><a href="rekomendasigayafoto.php" >Rekomendasi Foto</a></li>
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
    <h2>Daftar Testimoni Pengguna</h2>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Pengguna</th>
          <th>Deskripsi</th>
          <th>Foto</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($testimonials) > 0): ?>
          <?php foreach ($testimonials as $index => $testimoni): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td><?= htmlspecialchars($testimoni['name']) ?></td>
              <td><?= htmlspecialchars($testimoni['description']) ?></td>
              <td>
                <?php if ($testimoni['photo']): ?>
                  <img src="../images/testimonials/<?= htmlspecialchars($testimoni['photo']) ?>" alt="Testimoni" width="100">
                <?php else: ?>
                  No photo
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4">Tidak ada testimoni yang tersedia.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

<?php
$conn->close();
?>
