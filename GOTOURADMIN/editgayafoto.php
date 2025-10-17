<?php
include 'db_connection.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM foto_rekomendasi WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Rekomendasi Foto</h2>
<form method="POST" enctype="multipart/form-data">
    Nama Foto: <input type="text" name="nama" value="<?= $row['nama_foto'] ?>"><br>
    Kategori: <input type="text" name="kategori" value="<?= $row['kategori'] ?>"><br>
    Gambar Lama: <img src="../<?= $row['gambar'] ?>" width="100"><br>
    Ganti Gambar: <input type="file" name="gambar"><br>
    <input type="submit" name="submit" value="Update">
</form>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = 'images/' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../$gambar");
        mysqli_query($conn, "UPDATE foto_rekomendasi SET nama_foto='$nama', kategori='$kategori', gambar='$gambar' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE foto_rekomendasi SET nama_foto='$nama', kategori='$kategori' WHERE id=$id");
    }
    header("Location: index.php");
}
?>
