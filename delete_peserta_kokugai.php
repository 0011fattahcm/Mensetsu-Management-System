<?php
// Koneksi database
include 'db_connection.php'; // Pastikan koneksi database terpisah dan di-include

// Cek apakah ID peserta dan TSK ID ada di URL
if (isset($_GET['id']) && isset($_GET['tsk_id'])) {
    // Ambil ID peserta dan TSK ID dari URL
    $peserta_id = $_GET['id'];
    $tsk_id = $_GET['tsk_id'];

    // Hapus peserta dari database
    $stmt = $conn->prepare("DELETE FROM peserta WHERE id = ?");
    $stmt->bind_param("i", $peserta_id);

    if ($stmt->execute()) {
        // Redirect kembali ke halaman daftar peserta
        header("Location: kokugai.php?tsk_id=$tsk_id");
        exit;
    } else {
        // Jika ada kesalahan
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    // Jika ID peserta tidak ada
    echo "ID peserta tidak ditemukan.";
}

$conn->close();
