<?php
include('db_connection.php');
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../images/$gambar");
        $query = "UPDATE layanan SET judul='$nama', gambar='$gambar', deskripsi='$deskripsi' WHERE id=$id";
    } else {
        $query = "UPDATE layanan SET judul='$nama', deskripsi='$deskripsi' WHERE id=$id";
    }

    mysqli_query($conn, $query);
    header("Location: admin_layanan.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM layanan WHERE id=$id"));
?>

<h2>Edit Layanan</h2>
<form method="POST" enctype="multipart/form-data">
  judul: <input type="text" name="judul" value="<?= $data['judul'] ?>" required><br><br>
  Gambar: <input type="file" name="gambar"><br><br>
  Deskripsi: <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea><br><br>
  <input type="submit" value="Update">
</form>
