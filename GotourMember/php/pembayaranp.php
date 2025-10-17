<?php
include('db_connection.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? 0;
    $paket_id = $_GET['id'] ?? 0;

    // Data umum
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $metode = $_POST['metode_pembayaran'];

    // Inisialisasi kolom opsional
    $bank_name = $_POST['bank_name'] ?? null;
    $account_number = $_POST['account_number'] ?? null;
    $card_number = $_POST['card_number'] ?? null;
    $card_holder = $_POST['card_holder'] ?? null;
    $cvv = $_POST['cvv'] ?? null;
    $wallet_platform = $_POST['wallet_platform'] ?? null;
    $wallet_phone = $_POST['wallet_phone'] ?? null;
    $cash_amount = $_POST['cash_amount'] ?? null;

    $stmt = $conn->prepare("INSERT INTO pembayaran 
        (user_id, paket_id, nama, email, alamat, no_telp, metode_pembayaran, bank_name, account_number, card_number, card_holder, cvv, wallet_platform, wallet_phone, cash_amount)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "iisssssssssssss",
        $user_id, $paket_id, $nama, $email, $alamat, $no_telp, $metode,
        $bank_name, $account_number, $card_number, $card_holder, $cvv,
        $wallet_platform, $wallet_phone, $cash_amount
    );

    if ($stmt->execute()) {
        echo "<script>alert('Pembayaran berhasil!'); window.location.href='eticket.php';</script>";
    } else {
        echo "Gagal menyimpan pembayaran: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Akses tidak valid.";
}
?>
