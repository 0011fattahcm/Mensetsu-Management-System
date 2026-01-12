<?php
session_start(); // Mulai sesi

include 'db_connection.php'; // Koneksi ke database

// Ambil username dan password dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Query untuk mengambil hash password dari database berdasarkan username
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $hashedPassword = $user['password'];

    // Verifikasi password
    if (password_verify($password, $hashedPassword)) {
        // Password cocok, simpan informasi pengguna di sesi
        $_SESSION['username'] = $username;
        header("Location: index.php"); // Arahkan ke halaman index.php
        exit(); // Hentikan script
    } else {
        // Password tidak cocok
        echo "<script>alert('Password salah.'); window.location.href = 'login.php';</script>";
    }
} else {
    // Username tidak ditemukan
    echo "<script>alert('Username tidak ditemukan.'); window.location.href = 'login.php';</script>";
}
