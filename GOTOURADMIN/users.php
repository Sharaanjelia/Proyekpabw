<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f1f2f6;
      color: #2c3e50;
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
      border-radius: 0 10px 10px 0;
    }
    .sidebar-header {
      text-align: center;
      padding: 10px;
    }
    .sidebar h2 {
      font-size: 1.2rem;
      font-weight: bold;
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
      font-size: 0.9rem;
      display: block;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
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
    }

    .table {
      background-color: white;
      border-collapse: collapse;
      width: 100%;
      margin-top: 20px;
      font-size: 0.95rem;
    }

    .table th, .table td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }

    .table th {
      background-color: #3498db;
      color: white;
    }

    .table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .table tr:hover {
      background-color: #f1f1f1;
    }

    .btn-edit,
    .btn-delete {
      padding: 6px 12px;
      font-size: 0.85rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn-edit {
      background-color: #f39c12;
      color: white;
    }

    .btn-edit:hover {
      background-color: #d35400;
    }

    .btn-delete {
      background-color: #e74c3c;
      color: white;
    }

    .btn-delete:hover {
      background-color: #c0392b;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        border-radius: 0;
      }
      .main-content {
        margin-left: 0;
        padding: 15px;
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
  <div class="sidebar">
    <div class="sidebar-header">
      <h2>GOTOUR</h2>
    </div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="admin_paket.php">Wisata</a></li>
      <li><a href="users.php" class="active">Users</a></li>

      <li><a href="testimoni.php">User Posts</a></li>
      <li><a href="discount.php">Discount</a></li>
      <li><a href="Layanan_admin.php">Layanan Admin</a></li>
	   <li><a href="rekomendasigayafoto.php" >Rekomendasi Foto</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header class="header">
      <input type="text" class="form-control w-25" placeholder="Cari" id="searchInput">
      <div class="user-info">
        <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
      </div>
    </header>

    <h2>Daftar Pengguna</h2>
    <table class="table">
      <thead>
        <tr>
          <th>User ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['username'] ?? 'Tidak Diketahui' ?></td>
            <td><?= $row['email'] ?? 'Tidak Diketahui' ?></td>
            <td><?= $row['role'] ?? 'Tidak Diketahui' ?></td>
            <td>
              <button class="btn-edit" onclick="editUser(<?= $row['user_id'] ?>)">Edit</button>
              <button class="btn-delete" onclick="deleteUser(<?= $row['user_id'] ?>)">Hapus</button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    function editUser(id) {
      alert("Edit user dengan ID: " + id);
    }
    function deleteUser(id) {
      if (confirm('Yakin ingin menghapus user ini?')) {
        alert("User dengan ID " + id + " dihapus (dummy)");
        // window.location.href = "delete_user.php?id=" + id;
      }
    }
  </script>
</body>
</html>
