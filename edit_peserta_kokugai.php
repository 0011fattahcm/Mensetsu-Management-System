<?php
// Koneksi database
include 'db_connection.php'; // Pastikan koneksi database terpisah dan di-include
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Ambil ID peserta dan TSK dari URL
$peserta_id = $_GET['peserta_id'];
$tsk_id = $_GET['tsk_id'];

// Ambil data peserta dari database
$stmt = $conn->prepare("SELECT * FROM peserta WHERE id = ?");
$stmt->bind_param("i", $peserta_id);
$stmt->execute();
$result = $stmt->get_result();
$peserta = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama_lengkap = $_POST['nama_lengkap'];
    $status = $_POST['status'];
    $hasil = $_POST['hasil'];
    $pembayaran = $_POST['pembayaran'];
    $catatan = $_POST['catatan'];

    // Upload file CV jika ada
    $cv = $peserta['cv']; // Default ke CV lama
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/'; // Pastikan folder ini sudah ada
        $cv_file = $_FILES['cv']['name'];
        $cv_path = $upload_dir . basename($cv_file);
        if (move_uploaded_file($_FILES['cv']['tmp_name'], $cv_path)) {
            $cv = $cv_path; // Update path CV dengan yang baru
        }
    }

    // Update data peserta
    $stmt = $conn->prepare("UPDATE peserta SET nama_lengkap = ?, cv = ?, status = ?, hasil = ?, pembayaran = ?, catatan = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $nama_lengkap, $cv, $status, $hasil, $pembayaran, $catatan, $peserta_id);
    $stmt->execute();

    // Redirect ke halaman peserta
    header("Location: kokugai.php?tsk_id=$tsk_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>参加者編集</title>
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

<body class="flex">
    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 text-white h-screen">
        <?php include 'sidebar.php'; // Include sidebar 
        ?>
    </div>

    <div class="p-4 flex-1">
        <h1 class="text-2xl font-bold mb-4">参加者編集</h1>

        <?php if ($peserta): ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="nama_lengkap" class="block text-lg font-bold text-white">名前</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?php echo htmlspecialchars($peserta['nama_lengkap']); ?>" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label for="cv" class="block text-lg font-bold text-white">履歴書 (履歴書をアップロードする)</label>
                    <input type="file" name="cv" id="cv" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <p class="mt-1 text-sm text-white">変更する必要がない場合は、空欄にしてください</p>
                </div>

                <div class="mb-4">
                    <label for="status" class="block text-lg font-bold text-white">状況</label>
                    <select name="status" id="status" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                        <option value="面談" <?php echo $peserta['status'] == '面談' ? 'selected' : ''; ?>>面談</option>
                        <option value="面接" <?php echo $peserta['status'] == '面接' ? 'selected' : ''; ?>>面接</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="hasil" class="block text-lg font-bold text-white">結果</label>
                    <select name="hasil" id="hasil" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                        <option value="O" <?php echo $peserta['hasil'] == 'O' ? 'selected' : ''; ?>>O</option>
                        <option value="X" <?php echo $peserta['hasil'] == 'X' ? 'selected' : ''; ?>>X</option>
                        <option value="V" <?php echo $peserta['hasil'] == 'V' ? 'selected' : ''; ?>>V</option>
                        <option value="M" <?php echo $peserta['hasil'] == 'M' ? 'selected' : ''; ?>>M</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="pembayaran" class="block text-lg font-bold text-white">支払</label>
                    <select name="pembayaran" id="pembayaran" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                        <option value="O" <?php echo $peserta['pembayaran'] == 'O' ? 'selected' : ''; ?>>O</option>
                        <option value="X" <?php echo $peserta['pembayaran'] == 'X' ? 'selected' : ''; ?>>X</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="catatan" class="block text-lg font-bold text-white">記録</label>
                    <textarea name="catatan" id="catatan" rows="4" class="mt-1 text-gray-900 block w-full border border-gray-300 rounded-md shadow-sm p-2" required><?php echo htmlspecialchars($peserta['catatan']); ?></textarea>
                </div>

                <button type="submit" class="btn-danger btn-danger:hover shadow-lg px-4 py-2 rounded">アップデート</button>
            </form>
        <?php else: ?>
            <p>Peserta tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</body>

</html>

<?php
$stmt->close();
$conn->close();
?>