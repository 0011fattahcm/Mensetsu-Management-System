<?php
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Koneksi database
include 'db_connection.php'; // Pastikan koneksi database terpisah dan di-include

// Mendapatkan tanggal hari ini dan besok
$tanggal_hari_ini = date('Y-m-d');
$tanggal_besok = date('Y-m-d', strtotime('+1 day'));

// Query untuk mendapatkan job dan siswa yang akan interview hari ini, diurutkan dari yang paling pagi
$stmt_today = $conn->prepare("SELECT ij.*, p.nama_lengkap, tsk.nama_tsk 
FROM informasi_job ij 
JOIN peserta p ON ij.tsk_id = p.tsk_id 
JOIN tsk ON ij.tsk_id = tsk.id 
WHERE ij.schedule = ? ORDER BY ij.schedule, ij.interview_time ASC");
$stmt_today->bind_param("s", $tanggal_hari_ini);
$stmt_today->execute();
$result_today = $stmt_today->get_result();

// Query untuk mendapatkan job dan siswa yang akan interview besok, diurutkan dari yang paling pagi
$stmt_tomorrow = $conn->prepare("SELECT ij.*, p.nama_lengkap, tsk.nama_tsk 
FROM informasi_job ij 
JOIN peserta p ON ij.tsk_id = p.tsk_id 
JOIN tsk ON ij.tsk_id = tsk.id 
WHERE ij.schedule = ? ORDER BY ij.schedule, ij.interview_time ASC");
$stmt_tomorrow->bind_param("s", $tanggal_besok);
$stmt_tomorrow->execute();
$result_tomorrow = $stmt_tomorrow->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JECAグループ面接管理システムへようこそ</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(180deg, #00c6ff 0%, #0072ff 100%);
            /* Gradient latar belakang cerah */
        }

        .table-header {
            background-color: #00adb5;
            /* Warna header tabel */
            color: #ffffff;
            /* Warna teks header tabel */
        }

        .table-row {
            transition: background-color 0.3s;
        }

        .table-row:hover {
            background-color: rgba(255, 0, 255, 0.1);
            /* Efek hover baris tabel */
        }

        .btn-link {
            color: #ff2e63;
            /* Warna link */
            transition: color 0.3s;
        }

        .btn-link:hover {
            color: #ffd60a;
            /* Warna saat hover pada link */
        }

        .table-fixed {
            table-layout: fixed;
            width: 100%;
        }

        .break-words {
            word-wrap: break-word;
        }
    </style>
</head>

<body class="flex">
    <div class="w-64 bg-gray-900 text-white h-screen">
        <?php include 'sidebar.php'; ?>
    </div>

    <div class="p-8 flex-1">
        <h1 class="text-3xl font-bold mb-4 text-white">JECAグループ面接管理システムへようこそ</h1>

        <h2 class="text-2xl font-semibold mt-8 text-white">仕事のリストと今日の面接者 (<?php echo $tanggal_hari_ini; ?>)</h2>
        <table class="min-w-full bg-white border border-gray-300 mt-4 table-fixed">
            <thead>
                <tr class="table-header">
                    <th class="py-2 px-4 border-b w-42">登録支援機関名</th>
                    <th class="py-2 px-4 border-b">職務内容</th>
                    <th class="py-2 px-4 border-b">面接者</th>
                    <th class="py-2 px-4 border-b w-36">面接リンク</th>
                    <th class="py-2 px-4 border-b w-24">面接時間</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result_today->fetch_assoc()) : ?>
                    <tr class="table-row">
                        <td class="py-2 px-4 border-b text-gray-800 break-words w-42"><?php echo htmlspecialchars($row['nama_tsk']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words"><?php echo htmlspecialchars($row['job_description']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words w-36">
                            <a href="<?php echo htmlspecialchars($row['interview_link']); ?>" target="_blank" class="btn-link">面接リンク</a>
                        </td>
                        <td class="py-2 px-4 border-b text-gray-800 w-24"><?php echo htmlspecialchars($row['interview_time']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 class="text-2xl font-semibold mt-8 text-white">明日の仕事のリストと面接者 (<?php echo $tanggal_besok; ?>)</h2>
        <table class="min-w-full bg-white border border-gray-300 mt-4 table-fixed">
            <thead>
                <tr class="table-header">
                    <th class="py-2 px-4 border-b w-42">登録支援機関名</th>
                    <th class="py-2 px-4 border-b">職務内容</th>
                    <th class="py-2 px-4 border-b">面接者</th>
                    <th class="py-2 px-4 border-b w-36">面接リンク</th>
                    <th class="py-2 px-4 border-b w-24">面接時間</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result_tomorrow->fetch_assoc()) : ?>
                    <tr class="table-row">
                        <td class="py-2 px-4 border-b text-gray-800 break-words w-42"><?php echo htmlspecialchars($row['nama_tsk']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words"><?php echo htmlspecialchars($row['job_description']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td class="py-2 px-4 border-b text-gray-800 break-words w-36">
                            <a href="<?php echo htmlspecialchars($row['interview_link']); ?>" target="_blank" class="btn-link">Link Interview</a>
                        </td>
                        <td class="py-2 px-4 border-b text-gray-800 w-24"><?php echo htmlspecialchars($row['interview_time']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php
    $stmt_today->close();
    $stmt_tomorrow->close();
    $conn->close();
    ?>
</body>

</html>