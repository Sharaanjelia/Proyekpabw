<?php
// Proses form jika disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];

    // Upload file
    $uploadDir = "../uploads/"; // Direktori upload
    $uploadFile = $uploadDir . basename($_FILES["photo"]["name"]); // Path lengkap file
    $uploadPathInDB = "uploads/" . basename($_FILES["photo"]["name"]); // Path untuk disimpan di database

    // Cek apakah file sudah diupload dengan sukses
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $uploadFile)) {
        // Simpan ke database
        $conn = new mysqli("localhost", "root", "", "gotour");
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        // Siapkan query untuk menyimpan data
        $stmt = $conn->prepare("INSERT INTO testimonials (name, description, photo) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $description, $uploadPathInDB); // Mengikat parameter
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Testimoni berhasil ditambahkan!'); window.location.href='testimoni.php';</script>";
            exit;
        } else {
            echo "Gagal menyimpan testimoni.";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Upload file gagal.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Tambah Testimoni</title>
    <style>
        /* Reset dasar */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f9f9f9;
            padding: 30px;
            display: block;
            text-align: center;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Form styling */
        form {
            background: white;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            margin: 0 auto; /* Ensures the form is centered horizontally */
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1.5px solid #ddd;
            border-radius: 5px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: #3f51b5;
            box-shadow: 0 0 5px rgba(63,81,181,0.5);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            background-color: #3f51b5;
            color: white;
            padding: 12px 0;
            border: none;
            border-radius: 6px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #303f9f;
        }

        /* Responsive */
        @media screen and (max-width: 500px) {
            form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <h2>Form Tambah Testimoni</h2>
    <form action="submit_testimoni.php" method="POST" enctype="multipart/form-data">
        <label>Nama:</label><br>
        <input type="text" name="name" required /><br />

        <label>Deskripsi:</label><br>
        <textarea name="description" rows="5" required></textarea><br />

        <label>Foto:</label><br>
        <input type="file" name="photo" accept="image/*" required /><br />

        <button type="submit">Kirim Testimoni</button>
    </form>
</body>
</html>
