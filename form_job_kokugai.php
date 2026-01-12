<?php
include 'db_connection.php'; // Koneksi ke database
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Mendapatkan ID TSK dari query string
$tsk_id = isset($_GET['tsk_id']) ? intval($_GET['tsk_id']) : 0;

// Proses untuk menambahkan informasi job
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_description = $_POST['job_description'];
    $schedule_date = $_POST['schedule_date']; // Tanggal jadwal
    $schedule_time = $_POST['schedule_time']; // Jam jadwal
    $interview_link = $_POST['interview_link'];
    $kategori = 'kokugai'; // Set kategori secara otomatis menjadi 'kokugai'

    // Menggabungkan tanggal dan jam
    $schedule = $schedule_date . ' ' . $schedule_time;

    // Query untuk memasukkan data informasi job ke dalam tabel
    $stmt = $conn->prepare("INSERT INTO informasi_job (job_description, schedule, interview_link, tsk_id, kategori) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $job_description, $schedule, $interview_link, $tsk_id, $kategori);

    if ($stmt->execute()) {
        header("Location: kokugai.php?tsk_id=$tsk_id"); // Arahkan ke halaman kokugai setelah berhasil
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>仕事情報の入力</title>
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
            <h1 class="text-2xl font-bold mb-4">仕事情報の入力</h1>

            <form action="" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="job_description">職務内容</label>
                    <input type="text" name="job_description" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="schedule">日付</label>
                    <input type="date" name="schedule" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="interview_time">J面接時間</label>
                    <input type="time" name="interview_time" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" />
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="interview_link">面接リンク</label>
                    <input type="url" name="interview_link" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" />
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="btn btn:hover py-2 px-4 rounded">入力</button>
                </div>
            </form>

        </div>
    </div>
</body>

</html>