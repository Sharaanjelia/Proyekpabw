<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";

include('db_connection.php');
$query = "SELECT * FROM reviews";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar Review Restoran</title>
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

    .review-container {
      max-width: 900px;
      margin: auto;
    }

    .review-container h1 {
      font-size: 28px;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .review-card {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s ease;
    }

    .review-card:hover {
      transform: scale(1.02);
    }

    .review-card h3 {
      font-size: 18px;
      margin-bottom: 8px;
      color: #34495e;
    }

    .review-card p {
      font-size: 15px;
      color: #555;
      margin-bottom: 8px;
    }

    .rating {
      font-size: 18px;
      color: #f1c40f;
    }

    .user-name {
      font-size: 14px;
      color: #7f8c8d;
    }

    .username {
      font-weight: bold;
      font-size: 16px;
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
      <li><a href="review.php" class="active">Review</a></li>
      <li><a href="testimoni.php">User Posts</a></li>
      <li><a href="discount.php">Discount</a></li>
      <li><a href="Layanan_admin.php">Layanan Admin</a></li>
	   <li><a href="rekomendasigayafoto.php">Rekomendasi Foto</a></li>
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

    <!-- Review Cards -->
    <div class="review-container">
      <h1>Daftar Review Restoran</h1>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <div class="review-card">
          <h3>Review dari: <?= htmlspecialchars($row['user_name']); ?></h3>
          <p class="rating">Rating: <?= str_repeat("★", (int)$row['rating']); ?></p>
          <p><?= htmlspecialchars($row['comment']); ?></p>
          <p class="user-name">Dikirim pada: <?= htmlspecialchars($row['created_at']); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
