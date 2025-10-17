<?php 
// Koneksi ke MySQL
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gotour";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
