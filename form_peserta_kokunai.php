<?php
include 'db_connection.php'; // Koneksi ke database
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Mendapatkan ID TSK dari query string
$tsk_id = isset($_GET['tsk_id']) ? intval($_GET['tsk_id']) : 0;

// Pastikan bahwa kategori ini adalah kokunai (jika tsk_id mengacu pada kokunai)
$kategori = 'kokunai'; // Bisa ditambahkan logika lebih lanjut jika ada cek khusus untuk kokunai

// Proses untuk menambahkan peserta
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomor_peserta = $_POST['nomor_peserta'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $status = $_POST['status'];
    $hasil = $_POST['hasil'];
    $pembayaran = $_POST['pembayaran'];
    $catatan = $_POST['catatan'];

    // Upload CV
    $target_dir = "uploads/"; // Pastikan folder ini ada dan dapat ditulisi
    $cv_file = $target_dir . basename($_FILES["cv"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($cv_file, PATHINFO_EXTENSION));

    // Cek apakah file adalah PDF atau Excel
    $allowed_extensions = ['pdf', 'xls', 'xlsx']; // Tambahkan ekstensi yang diperbolehkan
    if (!in_array($fileType, $allowed_extensions)) {
        echo "Hanya file PDF dan Excel yang diizinkan.";
        $uploadOk = 0;
    }

    // Jika tidak ada kesalahan, lakukan upload
    if ($uploadOk == 1) {
        // Pastikan folder uploads ada
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true); // Membuat folder jika tidak ada
        }

        if (move_uploaded_file($_FILES["cv"]["tmp_name"], $cv_file)) {
            // Query untuk memasukkan data peserta ke dalam tabel
            $stmt = $conn->prepare("INSERT INTO peserta (nomor_peserta, nama_lengkap, cv, status, hasil, pembayaran, catatan, tsk_id, kategori) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssssis", $nomor_peserta, $nama_lengkap, $cv_file, $status, $hasil, $pembayaran, $catatan, $tsk_id, $kategori);

            if ($stmt->execute()) {
                header("Location: kokunai.php?tsk_id=$tsk_id"); // Arahkan ke halaman kokugai setelah berhasil
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Maaf, ada masalah saat meng-upload file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>参加者を追加する(国内)</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(180deg, #00c6ff 0%, #0072ff 100%);
            color: #ffffff;
        }

        .table-header {
            background: rgba(255, 0, 150, 0.2);
            backdrop-filter: blur(10px);
        }

        .table-row {
            transition: background 0.3s ease;
        }

        .table-row:hover {
            background: rgba(255, 0, 150, 0.3);
        }

        .modal {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .btn {
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
        }

        .btn:hover {
            background: linear-gradient(90deg, #0072ff, #00c6ff);
        }

        .btn-danger {
            background: rgba(255, 0, 150, 0.8);
        }

        .btn-danger:hover {
            background: rgba(255, 0, 150, 1);
        }
    </style>

</head>

<body>
    <div class="flex">
        <?php include 'sidebar.php'; ?> <!-- Menyertakan sidebar -->

        <div class="flex-1 p-4">
            <h1 class="text-2xl font-bold mb-4">参加者を追加する(国内)</h1> <!-- Menegaskan Kategori Kokunai -->
            <form action="" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
                <div class="mb-4">
                    <label for="nomor_peserta" class="block font-bold text-gray-700">番号:</label>
                    <input type="number" name="nomor_peserta" required class="border text-gray-900 border-gray-300 rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label for="nama_lengkap" class="block font-bold text-gray-700">名前:</label>
                    <input type="text" name="nama_lengkap" required class="border text-gray-900 border-gray-300 rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label for="status" class="block font-bold text-gray-700">状況:</label>
                    <select name="status" class="border text-gray-900 border-gray-300 rounded w-full p-2">
                        <option value="面談">面談</option>
                        <option value="面接">面接</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="hasil" class="block font-bold text-gray-700">結果:</label>
                    <select name="hasil" class="border text-gray-900 border-gray-300 rounded w-full p-2">
                        <option value="O">O</option>
                        <option value="X">X</option>
                        <option value="V">V</option>
                        <option value="M">M</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="pembayaran" class="block font-bold text-gray-700">支払:</label>
                    <select name="pembayaran" class="border text-gray-900 border-gray-300 rounded w-full p-2">
                        <option value="O">O</option>
                        <option value="X">X</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="catatan" class="block font-bold text-gray-700">記録:</label>
                    <textarea name="catatan" rows="3" class="border text-gray-900 border-gray-300 rounded w-full p-2"></textarea>
                </div>
                <div class="mb-4">
                    <label for="cv" class="block font-bold text-gray-700">履歴書 (PDF/EXCEL):</label>
                    <input type="file" name="cv" accept=".pdf, .xls, .xlsx" required class="border text-gray-900 border-gray-300 rounded w-full p-2">
                </div>
                <button type="submit" class="btn btn:hover px-4 py-2 rounded">入力</button>
            </form>
        </div>
    </div>
</body>

</html>