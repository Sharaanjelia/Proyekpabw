<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <?php
  session_start();
  // Define username
  $username = isset($_SESSION['username']) ? $_SESSION['username'] : "Tamu";
  ?>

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
      <li><a href="discount.php">discount</a></li>
      <li><a href="Layanan_admin.php">Layanan_admin</a></li>
	   <li><a href="rekomendasigayafoto.php" class="active">Rekomendasi Foto</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Header -->
    <header class="header d-flex justify-content-between align-items-center mb-4">
      <!-- Search Bar -->
      <input type="text" class="form-control w-25" placeholder="Cari" id="searchInput">

      <!-- Informasi Pengguna -->
      <div class="user-info">
        <span class="username">Halo, <?php echo htmlspecialchars($username); ?></span>
        <?php if ($username != "Tamu"): ?>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-sm">Login</a>
        <?php endif; ?>
      </div>
    </header>

    <!-- Statistik -->
    <h1 class="mb-4">Statistik</h1>
    <div class="row mb-4">
      <!-- Grafik Garis -->
      <div class="col-md-6">
        <h5 class="chart-title green-bg">Data Grafik Garis (Chart Garis)</h5>
        <div class="chart-container">
          <canvas id="lineChart"></canvas>
        </div>
      </div>
      <!-- Grafik Batang -->
      <div class="col-md-6">
        <h5 class="chart-title blue-bg">Data Grafik Batang (Chart Batang)</h5>
        <div class="chart-container">
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Tabel Statistik Pengunjung -->
    <div class="row">
      <div class="col-12">
        <div class="data-table">
          <table class="table">
            <thead>
              <tr>
                <th>Bulan</th>
                <th>Pengunjung</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Januari</td>
                <td>7,200</td>
              </tr>
              <!-- Other rows go here -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Chart.js code for line and bar charts
  </script>
</body>

</html>
