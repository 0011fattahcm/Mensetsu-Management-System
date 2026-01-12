<?php
include 'db_connection.php'; // Koneksi ke database
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Mendapatkan ID TSK dari query string
$tsk_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query untuk mengambil data TSK yang akan diedit
$stmt = $conn->prepare("SELECT * FROM tsk WHERE id = ?");
$stmt->bind_param("i", $tsk_id);
$stmt->execute();
$result = $stmt->get_result();
$tsk_row = $result->fetch_assoc();

if (!$tsk_row) {
    echo "Data tidak ditemukan!";
    exit;
}

// Proses edit data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_tsk = $_POST['nama_tsk'];
    $kota = $_POST['kota'];

    // Query untuk memperbarui data TSK
    $update_stmt = $conn->prepare("UPDATE tsk SET nama_tsk = ?, kota = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $nama_tsk, $kota, $tsk_id);

    if ($update_stmt->execute()) {
        header("Location: bidang_kerja.php?bidang=" . $tsk_row['bidang_kerja_id']);
        exit;
    } else {
        echo "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録支援団体編集する</title>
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

    <body>
        <div class="flex">
            <!-- Sidebar dengan lebar tetap -->
            <div class="min-h-screen">
                <?php include 'sidebar.php'; ?> <!-- Menyertakan sidebar -->
            </div>

            <!-- Konten utama -->
            <div class="flex-1 container mx-auto p-4">
                <div class="flex flex-wrap justify-between">
                    <h2 class="text-2xl font-bold mb-4">登録支援団体編集する</h2>
                    <a href="javascript:history.back()" class="bg-gray-500 font-bold text-white px-4 py-2 rounded"><- 戻る</a>
                </div>

                <form action="" method="POST" class="mb-4">
                    <div class="mb-2">
                        <label for="nama_tsk" class="block text-xl font-bold">登録支援団体名</label>
                        <input type="text" name="nama_tsk" required class="border text-gray-900 rounded p-2 w-full" value="<?php echo htmlspecialchars($tsk_row['nama_tsk']); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="kota" class="block text-xl font-bold">勤務地</label>
                        <input type="text" name="kota" required class="border text-gray-900 rounded p-2 w-full" value="<?php echo htmlspecialchars($tsk_row['kota']); ?>">
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="btn-danger btn-danger:hover p-2 rounded shadow-lg">アップデート</button>
                    </div>
                </form>
            </div>
        </div>
    </body>

</html>

<?php
$stmt->close();
$conn->close();
?>