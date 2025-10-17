<?php include 'db_connection.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Rekomendasi Foto</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #ecf0f1;
            padding: 40px;
        }

        .form-container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            margin-top: 5px;
        }

        input[type="submit"] {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #2980b9;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Rekomendasi Foto</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="nama">Nama Gaya:</label>
        <input type="text" name="nama" id="nama" required>

        <label for="kategori">Kategori:</label>
        <input type="text" name="kategori" id="kategori" required>

        <label for="gambar">Gambar:</label>
        <input type="file" name="gambar" id="gambar" required>

        <input type="submit" name="submit" value="Tambah">
    </form>

    <a class="back-link" href="index.php">← Kembali ke Admin</a>
</div>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $gambar = 'images/' . basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../$gambar");

    mysqli_query($conn, "INSERT INTO foto_rekomendasi (nama_foto, kategori, gambar) VALUES ('$nama', '$kategori', '$gambar')");
    header("Location: rekomendasigayafoto.php");
}
?>

</body>
</html>
