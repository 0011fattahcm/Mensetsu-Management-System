<?php
include 'db_connection.php'; // Koneksi ke database
session_start(); // Memulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Mendapatkan ID bidang kerja dari query string
$bidang_kerja_id = isset($_GET['bidang']) ? intval($_GET['bidang']) : 0;

// Query untuk mengambil nama bidang kerja berdasarkan ID
$stmt_bidang = $conn->prepare("SELECT nama_bidang FROM bidang_kerja WHERE id = ?");
$stmt_bidang->bind_param("i", $bidang_kerja_id);
$stmt_bidang->execute();
$result_bidang = $stmt_bidang->get_result();
$row_bidang = $result_bidang->fetch_assoc();
$nama_bidang = $row_bidang['nama_bidang'] ?? 'Tidak Ditemukan'; // Nama bidang kerja

// Penanganan form untuk menambahkan TSK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tsk = $_POST['nama_tsk'];
    $kota = $_POST['kota'];

    // Query untuk menambahkan TSK
    $stmt = $conn->prepare("INSERT INTO tsk (nama_tsk, kota, bidang_kerja_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nama_tsk, $kota, $bidang_kerja_id);

    if ($stmt->execute()) {
        // Notifikasi menggunakan modal TailwindCSS
        echo "
    <script>
        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
            window.location.href = 'bidang_kerja.php?bidang=$bidang_kerja_id';
        }
    </script>";
    } else {
        // Tampilkan pesan error SQL
        echo "Error: " . $stmt->error;
    }
}

// Query untuk mengambil data TSK berdasarkan bidang kerja
$stmt = $conn->prepare("SELECT * FROM tsk WHERE bidang_kerja_id = ?");
$stmt->bind_param("i", $bidang_kerja_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録支援機関一覧・ <?php echo htmlspecialchars($nama_bidang); ?></title>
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
            overflow-wrap: break-word;
        }
    </style>
</head>

<body>
    <div class="flex">
        <?php include 'sidebar.php'; ?> <!-- Menyertakan sidebar -->

        <div class="flex-1 p-4">
            <h1 class="text-2xl font-bold mb-4">登録支援機関一覧・ <?php echo htmlspecialchars($nama_bidang); ?></h1>

            <!-- Form Input TSK -->
            <form method="POST" class="mb-4 p-4 text-gray-900 border border-gray-600 rounded bg-white">
                <h2 class="text-xl font-semibold mb-2">登録支援機関を追加する</h2>
                <input type="hidden" name="bidang_kerja_id" value="<?php echo $bidang_kerja_id; ?>">

                <div class="mb-4">
                    <label class="block mb-1" for="nama_tsk">登録支援団体名:</label>
                    <input type="text" name="nama_tsk" id="nama_tsk" required class="w-full border border-gray-600 rounded p-2 bg-white" placeholder="登録支援機関名を入力">
                </div>

                <div class="mb-4">
                    <label class="block mb-1" for="kota">勤務地:</label>
                    <input type="text" name="kota" id="kota" required class="w-full border border-gray-600 rounded p-2 bg-white" placeholder="勤務地を入力">
                </div>

                <button type="submit" class="btn px-4 py-2 rounded">入力</button>
            </form>

            <!-- Tabel TSK -->
            <table class="min-w-full bg-gray-800 border border-gray-600 table-fixed">
                <thead>
                    <tr class="table-header">
                        <th class="border px-4 py-2 w-16">番号</th>
                        <th class="border px-4 py-2">登録支援団体名</th>
                        <th class="border px-4 py-2">勤務地</th>
                        <th class="border px-4 py-2">カテゴリ</th>
                        <th class="border px-4 py-2">アクション</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch_assoc()): ?>
                        <tr class="table-row">
                            <td class="border px-4 py-2 w-16"><?php echo $no++; ?></td>
                            <td class="border px-4 py-2 break-words"><?php echo htmlspecialchars($row['nama_tsk']); ?></td>
                            <td class="border px-4 py-2 break-words"><?php echo htmlspecialchars($row['kota']); ?></td>
                            <td class="border text-center px-2 py-2 break-words">
                                <a href="kokunai.php?tsk_id=<?php echo $row['id']; ?>" class="btn px-2 py-1 rounded">国内</a>
                                <a href="kokugai.php?tsk_id=<?php echo $row['id']; ?>" class="btn btn-danger px-2 py-1 rounded hover:text-red-700">国外</a>
                            </td>
                            <td class="border text-center px-4 py-2 break-words">
                                <a href="edit_tsk.php?id=<?php echo $row['id']; ?>" class="btn px-2 py-1 rounded">編集する</a>
                                <button onclick="openModal('<?php echo $row['nama_tsk']; ?>', '<?php echo $row['id']; ?>', '<?php echo $bidang_kerja_id; ?>')" class="btn btn-danger px-2 py-1 rounded hover:text-red-700">削除する</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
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

    <!-- JavaScript -->
    <script>
        function openModal(namaTSK, idTSK, bidangKerjaId) {
            document.getElementById('modalMessage').innerText = `この登録支援団体を削除してもよろしいですか: ${namaTSK}?`;
            document.getElementById('confirmDeleteBtn').onclick = function() {
                window.location.href = `delete_tsk.php?id=${idTSK}&bidang_kerja_id=${bidangKerjaId}`;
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
$stmt->close();
$stmt_bidang->close();
$conn->close();
?>