<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Silakan login terlebih dahulu.";
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pembayaran terakhir user ini
$sql = "
SELECT p.id AS pembayaran_id, p.tanggal_pembayaran, p.metode_pembayaran,
       p.nama, p.email, p.alamat, p.no_telp,
       w.nama AS nama_paket, w.durasi, w.harga
FROM pembayaran p
JOIN paket_wisata w ON p.paket_id = w.id
WHERE p.user_id = ?
ORDER BY p.tanggal_pembayaran DESC
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Belum ada data pembayaran ditemukan.";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Tiket Anda - GoTour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        .ticket {
            max-width: 600px;
            background: white;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-top: 0;
        }
        p {
            margin: 8px 0;
        }
        .info strong {
            display: inline-block;
            width: 150px;
            color: #333;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: gray;
        }
    </style>
</head>
<body>

<div class="ticket">
    <h2>E-Tiket Perjalanan Anda</h2>
    <div class="info">
        <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
        <p><strong>Telepon:</strong> <?= htmlspecialchars($data['no_telp']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
        <hr>
        <p><strong>Nama Paket:</strong> <?= htmlspecialchars($data['nama_paket']) ?></p>
        <p><strong>Durasi:</strong> <?= $data['durasi'] ?></p>
        <p><strong>Harga:</strong> Rp<?= number_format($data['harga']) ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= ucwords($data['metode_pembayaran']) ?></p>
        <p><strong>Tanggal Pembayaran:</strong> <?= $data['tanggal_pembayaran'] ?></p>
    </div>
    <div class="footer">
        Tunjukkan e-tiket ini saat keberangkatan. Terima kasih telah menggunakan GoTour.
    </div>
	</div>
      <button><a href="http://localhost/TubesWebpro/GotourMember/php/testimoni.php?id=<?= $row['id'] ?>" style="color:black;">testimoni</a></button>
	</div>
</div>

</body>
</html>
