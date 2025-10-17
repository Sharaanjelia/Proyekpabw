<?php
include('db_connection.php');
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT username FROM users WHERE user_id = $user_id";
    $result = $conn->query($sql);
    $username = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['username'] : "Pengguna Tidak Ditemukan";
} else {
    $username = "Tamu";
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Statistik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background-color: #f1f2f6; color: #2c3e50; }

    .sidebar {
      background-color: #2c3e50;
      color: white;
      width: 220px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      padding-top: 20px;
      box-shadow: 4px 0 8px rgba(0, 0, 0, 0.2);
      border-radius: 0 10px 10px 0;
    }

    .sidebar-header { text-align: center; padding: 10px 0; }
    .sidebar h2 { font-size: 1.2rem; font-weight: bold; }

    .sidebar-menu { list-style-type: none; padding: 0; margin-top: 20px; }
    .sidebar-menu li { margin-bottom: 10px; }
    .sidebar-menu li a {
      display: block; padding: 10px 20px; color: white;
      text-decoration: none; font-size: 0.9rem;
      border-radius: 5px; transition: background-color 0.3s;
    }
    .sidebar-menu li a:hover { background-color: #1abc9c; }

    .main-content { margin-left: 220px; padding: 30px; }
    .header {
      display: flex; justify-content: space-between;
      align-items: center; background: #ecf0f1;
      padding: 15px 25px; border-radius: 8px; margin-bottom: 25px;
    }

    .username { font-weight: bold; color: #2c3e50; }
    #searchInput {
      padding: 10px; width: 250px;
      border: 1px solid #ccc; border-radius: 5px;
    }

    .chart-title {
      font-size: 1rem; font-weight: 600; padding: 10px;
      color: white; border-radius: 5px;
      text-align: center; margin-bottom: 15px;
    }

    .green-bg { background-color: #28a745; }
    .blue-bg { background-color: #007bff; }

    .chart-container {
      background-color: #fff; padding: 20px; border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px;
    }

    .table { width: 100%; margin-top: 20px; border-collapse: collapse; background-color: white; }
    .table th, .table td {
      padding: 12px; border: 1px solid #ddd;
      font-size: 14px; text-align: left;
    }
    .table th { background-color: #3498db; color: white; }
    .table tr:nth-child(even) { background-color: #f4f4f4; }
    .table tr:hover { background-color: #e9ecef; }

    @media (max-width: 768px) {
      .sidebar { width: 100%; height: auto; position: relative; border-radius: 0; }
      .main-content { margin-left: 0; padding: 15px; }
      .header { flex-direction: column; align-items: flex-start; }
      #searchInput { width: 100%; margin-bottom: 10px; }
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <div class="sidebar-header"><h2>GOTOUR</h2></div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="admin_paket.php">Admin_paket</a></li>
      <li><a href="users.php">Users</a></li>
      
      <li><a href="testimoni.php">User Posts</a></li>
      <li><a href="discount.php">Discount</a></li>
      <li><a href="layanan_admin.php">Layanan Admin</a></li>
	   <li><a href="rekomendasigayafoto.php" class="active">Rekomendasi Foto</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header class="header d-flex justify-content-between align-items-center mb-4">
      <input type="text" class="form-control w-25" placeholder="Cari" id="searchInput" />
      <div class="user-info">
        <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
        <?php if ($username !== "Tamu"): ?>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-sm">Login</a>
        <?php endif; ?>
      </div>
    </header>

    <h1 class="mb-4">Statistik</h1>
    <div class="row mb-4">
      <div class="col-md-6">
        <h5 class="chart-title green-bg">Data Grafik Garis (Chart Garis)</h5>
        <div class="chart-container"><canvas id="lineChart"></canvas></div>
      </div>
      <div class="col-md-6">
        <h5 class="chart-title blue-bg">Data Grafik Batang (Chart Batang)</h5>
        <div class="chart-container"><canvas id="barChart"></canvas></div>
      </div>
    </div>

    <div class="data-table">
      <table class="table">
        <thead>
          <tr><th>Bulan</th><th>Pengunjung</th></tr>
        </thead>
        <tbody>
          <tr><td>Januari</td><td>7,200</td></tr>
          <tr><td>Februari</td><td>4,000</td></tr>
          <tr><td>Maret</td><td>5,500</td></tr>
          <tr><td>April</td><td>2,500</td></tr>
          <tr><td>Mei</td><td>9,500</td></tr>
          <tr><td>Juni</td><td>7,000</td></tr>
          <tr><td>Juli</td><td>3,800</td></tr>
          <tr><td>Agustus</td><td>12,300</td></tr>
          <tr><td>September</td><td>12,300</td></tr>
          <tr><td>Oktober</td><td>11,500</td></tr>
          <tr><td>November</td><td>19,300</td></tr>
          <tr><td>Desember</td><td>20,500</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
      type: 'line',
      data: {
        labels: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
        datasets: [{
          label: 'Jumlah Pengunjung',
          data: [7200, 4000, 5500, 2500, 9500, 7000, 3800, 12300, 12300, 11500, 19300, 20500],
          borderColor: '#28a745', fill: false
        }]
      },
      options: { responsive: true }
    });

    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
        datasets: [{
          label: 'Jumlah Pengunjung',
          data: [7200, 4000, 5500, 2500, 9500, 7000, 3800, 12300, 12300, 11500, 19300, 20500],
          backgroundColor: '#007bff'
        }]
      },
      options: { scales: { y: { beginAtZero: true } } }
    });
  </script>
</body>
</html>
