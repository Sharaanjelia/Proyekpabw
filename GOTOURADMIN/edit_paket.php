<?php
include 'db_connection.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['gambar']['name']) {
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp_name, "../images/" . $gambar);
    } else {
        $gambar = $data['gambar'];
    }

    $query = "UPDATE paket_wisata SET
                nama='$nama',
                durasi='$durasi',
                harga='$harga',
                diskon='$diskon',
                gambar='$gambar',
                deskripsi='$deskripsi'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin_paket.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Paket Wisata</h2>
<form method="post" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br>
    Durasi: <input type="text" name="durasi" value="<?= $data['durasi'] ?>" required><br>
    Harga: <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br>
    Diskon: <input type="number" name="diskon" value="<?= $data['diskon'] ?>"><br>
    Gambar: <input type="file" name="gambar"><br>
    <img src="../images/<?= $data['gambar'] ?>" width="150"><br>
    <button type="submit" name="update">Update</button>
</form>
