<?php
session_start();
include 'db_connection.php';

// Mendapatkan ID layanan dari URL
$id = $_GET['id'];

// Query untuk menghapus layanan
$sql = "DELETE FROM layanan WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
    $_SESSION['message'] = "Layanan berhasil dihapus!";
    header("Location: Layanan_admin.php");  // Redirect ke halaman layanan
    exit();
} else {
    $_SESSION['message'] = "Error: " . $conn->error;
}
?>
