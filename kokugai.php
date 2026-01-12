<?php
include 'db_connection.php'; // Koneksi ke database
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Mendapatkan ID TSK dari query string
$tsk_id = isset($_GET['tsk_id']) ? intval($_GET['tsk_id']) : 0;

// Query untuk mengambil data bidang kerja dan nama TSK berdasarkan tsk_id
$stmt_tsk = $conn->prepare("SELECT tsk.nama_tsk, bidang_kerja.nama_bidang FROM tsk JOIN bidang_kerja ON tsk.bidang_kerja_id = bidang_kerja.id WHERE tsk.id = ?");
$stmt_tsk->bind_param("i", $tsk_id);
$stmt_tsk->execute();
$result_tsk = $stmt_tsk->get_result();
$tsk_data = $result_tsk->fetch_assoc();

if (!$tsk_data) {
    die("Error: TSK tidak ditemukan. Pastikan TSK dengan ID tersebut ada.");
}

$nama_tsk = $tsk_data['nama_tsk'];
$nama_bidang = $tsk_data['nama_bidang'];

// Query untuk mengambil data informasi job berdasarkan TSK dan kategori 'kokugai'
$stmt_job = $conn->prepare("SELECT * FROM informasi_job WHERE tsk_id = ? AND kategori = 'kokugai'");
$stmt_job->bind_param("i", $tsk_id);
$stmt_job->execute();
$result_job = $stmt_job->get_result();

// Query untuk mengambil data peserta berdasarkan TSK dan kategori 'kokugai'
$stmt_peserta = $conn->prepare("SELECT * FROM peserta WHERE tsk_id = ? AND kategori = 'kokugai'");
$stmt_peserta->bind_param("i", $tsk_id);
$stmt_peserta->execute();
$result_peserta = $stmt_peserta->get_result();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>国外 - <?php echo htmlspecialchars($nama_bidang) . ' - ' . htmlspecialchars($nama_tsk); ?></title>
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

        .table-fixed {
            table-layout: fixed;
            width: 100%;
        }

        .break-words {
            word-wrap: break-word;
        }
    </style>
</head>

<body>
    <div class="flex">
        <?php include 'sidebar.php'; ?> <!-- Menyertakan sidebar -->

        <div class="flex-1 p-4">
            <div class="flex flex-wrap justify-between">
                <h1 class="text-2xl font-bold mb-4">国外ページ - <?php echo htmlspecialchars($nama_bidang) . ' - ' . htmlspecialchars($nama_tsk); ?></h1>
                <a href="javascript:history.back()" class="bg-gray-500 font-bold text-white px-4 py-4 rounded"> <- 戻る</a>
            </div>

            <!-- Tampilkan Informasi Job -->
            <h2 class="text-xl font-semibold mb-2">求人情報</h2>
            <div class="mb-4">
                <a href="form_job_kokugai.php?tsk_id=<?php echo $tsk_id; ?>" class="bg-gradient-to-r from-green-400 to-green-600 text-white font-bold py-2 px-4 rounded">仕事情報の入力</a>
            </div>
            <?php if ($result_job->num_rows > 0): ?>
                <table class="min-w-full bg-gray-800 border border-gray-600 mb-4 table-fixed">
                    <thead>
                        <tr class="table-header">
                            <th class="border px-4 py-2">職務内容</th>
                            <th class="border px-4 py-2 w-36">日付 </th>
                            <th class="border px-4 py-2 w-32">面接時間</th>
                            <th class="border px-4 py-2">面接リンク</th>
                            <th class="border px-4 py-2 w-32">アクション</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row_job = $result_job->fetch_assoc()): ?>
                            <tr class="table-row">
                                <td class="border px-4 py-2 break-words"><?php echo htmlspecialchars($row_job['job_description']); ?></td>
                                <td class="border px-4 py-2 break-words w-36"><?php echo htmlspecialchars($row_job['schedule']); ?></td>
                                <td class="border px-4 py-2 break-words w-32"><?php echo htmlspecialchars($row_job['interview_time']); ?></td> <!-- Menampilkan waktu wawancara -->
                                <td class="border px-4 py-2 break-words">
                                    <a href="<?php echo htmlspecialchars($row_job['interview_link']); ?>" target="_blank" class="text-blue-500 hover:underline">
                                        <?php echo htmlspecialchars($row_job['interview_link']); ?>
                                    </a>
                                </td>
                                <td class="border text-center px-4 py-2 w-32">
                                    <a href="edit_job_kokugai.php?job_id=<?php echo $row_job['id']; ?>&tsk_id=<?php echo $tsk_id; ?>" class="btn btn-danger px-2 py-1 rounded hover:text-red-700">編集する</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>仕事の情報はありません</p>
            <?php endif; ?>

            <!-- Tampilkan Peserta -->
            <h2 class="text-xl mt-5 font-semibold mb-2">参加者リスト</h2>
            <div class="mb-4">
                <a href="form_peserta_kokugai.php?tsk_id=<?php echo $tsk_id; ?>" class="bg-gradient-to-r from-green-400 to-green-600 text-white font-bold py-2 px-4 rounded">参加者入力</a>
            </div>
            <table class="min-w-full bg-gray-800 border border-gray-600 table-fixed">
                <thead>
                    <tr class="table-header">
                        <th class="border px-4 py-2 w-14">番号</th>
                        <th class="border px-4 py-2">名前</th>
                        <th class="border px-4 py-2 w-24">履歴書</th>
                        <th class="border px-4 py-2 w-16">状況</th>
                        <th class="border px-4 py-2 w-16">結果</th>
                        <th class="border px-4 py-2 w-16">支払</th>
                        <th class="border px-4 py-2">記録</th>
                        <th class="border px-4 py-2">アクション</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row_peserta = $result_peserta->fetch_assoc()): ?>
                        <tr class="table-row">
                            <td class="border px-4 py-2 w-14"><?php echo $no++; ?></td>
                            <td class="border px-4 py-2 break-words"><?php echo htmlspecialchars($row_peserta['nama_lengkap']); ?></td>
                            <td class="border px-4 py-2 w-24"><a href="<?php echo htmlspecialchars($row_peserta['cv']); ?>" target="_blank" class="text-blue-500">履歴書を見る</a></td>
                            <td class="border px-4 py-2 w-16
    <?php
                        $status = htmlspecialchars($row_peserta['status']); // Pastikan data aman untuk output HTML
                        if ($status == '面談') {
                            echo 'bg-yellow-500';
                        } elseif ($status == '面接') {
                            echo 'bg-green-500';
                        }
    ?> text-white text-center">
                                <?php echo $status; ?>
                            </td>

                            <td class="border text-center px-4 py-2 w-16 <?php
                                                                            echo $row_peserta['hasil'] == 'X' ? 'bg-red-500 text-white' : ($row_peserta['hasil'] == 'O' ? 'bg-green-500 text-white' : ($row_peserta['hasil'] == 'V' ? 'bg-yellow-500 text-white' : ($row_peserta['hasil'] == 'M' ? 'bg-white text-black' : ''))); ?>">
                                <?php echo htmlspecialchars($row_peserta['hasil']); ?>
                            </td>
                            <td class="border text-center px-4 py-2 w-16 <?php echo $row_peserta['pembayaran'] == 'X' ? 'bg-red-500' : 'bg-green-500'; ?> text-white">
                                <?php echo htmlspecialchars($row_peserta['pembayaran']); ?>
                            </td>
                            <td class="border px-4 py-2 break-words"><?php echo htmlspecialchars($row_peserta['catatan']); ?></td>
                            <td class="border px-4 py-2 text-center">
                                <a href="edit_peserta_kokugai.php?peserta_id=<?php echo $row_peserta['id']; ?>&tsk_id=<?php echo $tsk_id; ?>" class="btn btn:hover px-2 py-1 rounded">編集する</a>

                                <button onclick="openModal('<?php echo htmlspecialchars($row_peserta['nama_lengkap']); ?>', <?php echo $row_peserta['id']; ?>, <?php echo $tsk_id; ?>)" class="btn btn-danger px-2 py-1 rounded hover:text-red-700">削除する</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- Modal Konfirmasi Penghapusan Peserta -->
    <div id="confirmationModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 hidden flex items-center justify-center min-h-screen">
        <div class="bg-gray-900 p-6 rounded-lg shadow-lg w-96 modal">
            <h2 class="text-xl font-bold mb-4">削除の確認</h2>
            <p id="modalMessage" class="mb-4">この登録支援団体を削除してもよろしいですか</p>
            <div class="flex justify-end">
                <button onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">キャンセル</button>
                <button id="confirmDeleteBtn" class="btn-danger px-4 py-2 rounded">削除する</button>
            </div>
        </div>
    </div>

    <script>
        function openModal(namaPeserta, pesertaId, tskId) {
            document.getElementById('modalMessage').innerText = `この登録支援団体を削除してもよろしいですか: ${namaPeserta}?`;
            document.getElementById('confirmDeleteBtn').onclick = function() {
                window.location.href = `delete_peserta_kokugai.php?id=${pesertaId}&tsk_id=${tskId}`;
            };
            document.getElementById('confirmationModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('confirmationModal').classList.add('hidden');
        }
    </script>


</body>

</html>

<?php
$stmt_job->close();
$stmt_peserta->close();
$stmt_tsk->close();
$conn->close();
?>