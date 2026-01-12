<?php
include 'db_connection.php'; // Koneksi ke database

// Mendapatkan ID TSK dari query string
$tsk_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query untuk menghapus data TSK
$stmt = $conn->prepare("DELETE FROM tsk WHERE id = ?");
$stmt->bind_param("i", $tsk_id);

if ($stmt->execute()) {
    // Redirect kembali ke halaman bidang kerja
    $bidang_kerja_id = $_GET['bidang_kerja_id']; // Pastikan Anda mengirimkan ID bidang kerja dalam query string
    header("Location: bidang_kerja.php?bidang=" . $bidang_kerja_id);
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
