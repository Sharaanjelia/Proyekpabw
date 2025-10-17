
<?php
// Start the session to manage user login information
session_start();

// Check if the user is logged in and set the $username variable accordingly
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Tamu';  // Default to 'Tamu' if username is not set

include 'db_connection.php';

// CREATE
if (isset($_POST['add_discount'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $percentage = $_POST['percentage'];
  $valid_until = $_POST['valid_until'];

  $imageName = null;
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../../uploads/';
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0755, true);
    }
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $uploadFile = $uploadDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
      die("Upload gambar gagal!");
    }
  }

  $query = "INSERT INTO discount (title, description, percentage, valid_until, image) 
            VALUES ('$title', '$description', '$percentage', '$valid_until', '$imageName')";
  mysqli_query($conn, $query);
  header("Location: discount.php");
  exit;
}

// UPDATE
if (isset($_POST['update_discount'])) {
  $id = $_POST['id'];
  $title = $_POST['title'];
  $description = $_POST['description'];
  $percentage = $_POST['percentage'];
  $valid_until = $_POST['valid_until'];

  $imageName = null;
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../../uploads/';
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0755, true);
    }
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $uploadFile = $uploadDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
      die("Upload gambar gagal!");
    }

    $query = "UPDATE discount SET title='$title', description='$description', percentage='$percentage', 
              valid_until='$valid_until', image='$imageName' WHERE id=$id";
  } else {
    $query = "UPDATE discount SET title='$title', description='$description', percentage='$percentage', 
              valid_until='$valid_until' WHERE id=$id";
  }

  mysqli_query($conn, $query);
  header("Location: discount.php");
  exit;
}

// DELETE
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  // Optional: Hapus file gambarnya juga
  $imgRes = mysqli_query($conn, "SELECT image FROM discount WHERE id=$id");
  $imgData = mysqli_fetch_assoc($imgRes);
  if ($imgData && $imgData['image'] && file_exists('uploads/' . $imgData['image'])) {
    unlink('../../uploads/' . $imgData['image']);
  }

  $query = "DELETE FROM discount WHERE id=$id";
  mysqli_query($conn, $query);
  header("Location: discount.php");
  exit;
}

// READ
$discounts = mysqli_query($conn, "SELECT * FROM discount");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Discount - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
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
      color: #333;
    }
    h1 {
      font-size: 24px;
      color: #2c3e50;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }
    th {
      background-color: #3498db;
      color: white;
      font-weight: 600;
    }
    tr:hover {
      background-color: #f0f0f0;
    }
    img {
      max-width: 80px;
      border-radius: 6px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .btn {
      font-size: 13px;
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      color: white;
      margin: 3px;
      text-decoration: none;
      display: inline-block;
    }
    .btn-add {
      background-color:#0056b3;
    }
    .btn-add:hover {
      background-color: #3498db;
    }
    .btn-edit {
      background-color: #007bff;
    }
    .btn-edit:hover {
      background-color: #0056b3;
    }
    .btn-delete {
      background-color: #dc3545;
    }
    .btn-delete:hover {
      background-color: #c82333;
    }
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content {
      background-color: white;
      padding: 25px;
      border-radius: 10px;
      max-width: 500px;
      width: 90%;
    }
    .modal-content input,
    .modal-content textarea {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    label {
      font-weight: bold;
      margin-top: 10px;
      display: block;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-header"><h2>GOTOUR</h2></div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="admin_paket.php">Wisata</a></li>
    <li><a href="users.php">Users</a></li>
    <li><a href="testimoni.php">User Posts</a></li>
    <li><a href="discount.php" class="active">Discount</a></li>
    <li><a href="Layanan_admin.php">Layanan Admin</a></li>
	<li><a href="rekomendasigayafoto.php">rekomendasigayafoto</a></li>
  </ul>
</div>

<div class="main-content">
  <header class="header">
    <input type="text" class="form-control w-25" placeholder="Cari" id="searchInput">
    <div class="user-info">
      <span class="username">Halo, <?= htmlspecialchars($username); ?></span>
      <?php if ($username != "Tamu"): ?>
        <a href="logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-primary btn-sm ms-2">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <h1>Discount Management</h1>
  <button class="btn btn-add" onclick="openAddModal()">Add Discount</button>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Title</th>
        <th>Description</th>
        <th>Percentage</th>
        <th>Valid Until</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($discounts)) : ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td>
            <?php if (!empty($row['image'])): ?>
            <!-- Menampilkan gambar diskon yang diupload -->
            <img src="../../uploads/<?= htmlspecialchars($row['image']) ?>" alt="Diskon <?= htmlspecialchars($row['title']) ?>" class="discount-img">
          <?php else: ?>
            <span>No Image Available</span>
          <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['description']) ?></td>
          <td><?= $row['percentage'] ?>%</td>
          <td><?= $row['valid_until'] ?></td>
          <td>
            <button class="btn btn-edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($row)) ?>)">Edit</button>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Modal -->
<div class="modal" id="discountModal">
  <div class="modal-content">
    <h2 id="modalTitle">Add Discount</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="discountId">
      <input type="text" name="title" id="title" placeholder="Title" required>
      <textarea name="description" id="description" placeholder="Description" required></textarea>
      <input type="number" name="percentage" id="percentage" placeholder="Percentage (%)" required>
      <input type="date" name="valid_until" id="valid_until" required>
      <label for="image">Upload Image (Optional)</label>
      <input type="file" name="image" id="image" accept="image/*">
      <button type="submit" class="btn btn-add" name="add_discount" id="submitButton">Save</button>
      <button type="button" class="btn btn-delete" onclick="closeModal()">Cancel</button>
    </form>
  </div>
</div>

<script>
  function openAddModal() {
    document.getElementById('modalTitle').textContent = "Add Discount";
    document.getElementById('submitButton').name = "add_discount";
    document.getElementById('discountId').value = "";
    document.getElementById('title').value = "";
    document.getElementById('description').value = "";
    document.getElementById('percentage').value = "";
    document.getElementById('valid_until').value = "";
    document.getElementById('image').value = "";
    document.getElementById('discountModal').style.display = "flex";
  }

  function openEditModal(data) {
    document.getElementById('modalTitle').textContent = "Edit Discount";
    document.getElementById('submitButton').name = "update_discount";
    document.getElementById('discountId').value = data.id;
    document.getElementById('title').value = data.title;
    document.getElementById('description').value = data.description;
    document.getElementById('percentage').value = data.percentage;
    document.getElementById('valid_until').value = data.valid_until;
    document.getElementById('discountModal').style.display = "flex";
  }

  function closeModal() {
    document.getElementById('discountModal').style.display = "none";
  }
</script>

</body>
</html>
