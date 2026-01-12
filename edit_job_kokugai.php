<?php
// Koneksi database
include 'db_connection.php'; // Pastikan koneksi database terpisah dan di-include
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Ambil ID job dan TSK dari URL
$job_id = isset($_GET['job_id']) ? $_GET['job_id'] : null; // Tambahkan pemeriksaan untuk job_id
$tsk_id = isset($_GET['tsk_id']) ? $_GET['tsk_id'] : null; // Tambahkan pemeriksaan untuk tsk_id

if ($job_id === null || $tsk_id === null) {
    die("ID job atau TSK tidak valid.");
}

// Ambil data job dari database hanya untuk kategori kokunai
$stmt = $conn->prepare("SELECT * FROM informasi_job WHERE id = ? AND kategori = 'kokugai'");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    die("Job tidak ditemukan atau tidak sesuai dengan kategori 'kokugai'.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $job_description = $_POST['job_description'];
    $schedule = $_POST['schedule'];
    $interview_link = $_POST['interview_link'];
    $interview_time = $_POST['interview_time']; // Ambil waktu interview

    // Update data job hanya untuk kategori kokunai
    $stmt = $conn->prepare("UPDATE informasi_job SET job_description = ?, schedule = ?, interview_link = ?, interview_time = ? WHERE id = ? AND kategori = 'kokugai'");
    $stmt->bind_param("ssssi", $job_description, $schedule, $interview_link, $interview_time, $job_id);
    $stmt->execute();

    // Redirect ke halaman job
    header("Location: kokugai.php?tsk_id=$tsk_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>国外の仕事を編集する</title>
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
    <div class="w-64 bg-gray-800 text-white h-screen">
        <?php include 'sidebar.php'; // Include sidebar 
        ?>
    </div>

    <div class="p-4 flex-1">
        <h1 class="text-2xl font-bold mb-4">国外の仕事を編集する</h1>

        <form action="" method="POST">
            <div class="mb-4">
                <label for="job_description" class="block text-xl font-bold text-white">職務内容</label>
                <input type="text" name="job_description" id="job_description" value="<?php echo htmlspecialchars($job['job_description']); ?>" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>

            <div class="mb-4">
                <label for="schedule" class="block text-xl font-bold text-white">日付</label>
                <input type="date" name="schedule" id="schedule" value="<?php echo htmlspecialchars($job['schedule']); ?>" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>

            <div class="mb-4">
                <label for="interview_link" class="block text-xl font-bold text-white">面接リンク</label>
                <input type="url" name="interview_link" id="interview_link" value="<?php echo htmlspecialchars($job['interview_link']); ?>" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>

            <div class="mb-4">
                <label for="interview_time" class="block text-xl font-bold text-white">面接時間</label>
                <input type="time" name="interview_time" id="interview_time" value="<?php echo htmlspecialchars($job['interview_time']); ?>" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>

            <button type="submit" class="btn-danger btn-danger:hover shadow-lg px-4 py-2 rounded">アップデート</button>
        </form>
    </div>
</body>

</html>

<?php
$stmt->close();
$conn->close();
?>