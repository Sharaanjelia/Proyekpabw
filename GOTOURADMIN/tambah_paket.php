<?php
include 'db_connection.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp_name, "../images/" . $gambar);

    $query = "INSERT INTO paket_wisata (nama, durasi, harga, diskon, gambar, deskripsi)
              VALUES ('$nama', '$durasi', '$harga', '$diskon', '$gambar', '$deskripsi')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Paket wisata berhasil ditambahkan!'); window.location='admin_paket.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<h2>Tambah Paket Wisata</h2>
<form method="post" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" required><br>
    Durasi: <input type="text" name="durasi" required><br>
    Harga: <input type="number" name="harga" required><br>
    Diskon: <input type="number" name="diskon"><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br>
    Gambar: <input type="file" name="gambar" required><br>
    <button type="submit" name="submit">Tambah</button>
</form>
