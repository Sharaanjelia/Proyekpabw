<?php
include 'db_connection.php';
$id = $_GET['id'];
$query = "DELETE FROM paket_wisata WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='admin_paket.php';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>
