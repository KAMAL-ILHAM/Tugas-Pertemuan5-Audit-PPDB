<?php
session_start();
require_once 'koneksi.php'; // 1. DRY: Menggunakan file koneksi terpusat

// 4. Guard Clause: Tendang jika bukan method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// 2. Naming: Variabel lebih jelas, tidak disingkat
$namaLengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah username sudah ada di database
$stmtCekUsername = $koneksi->prepare("SELECT id FROM admin WHERE username = ?");
$stmtCekUsername->bind_param("s", $username);
$stmtCekUsername->execute();

if ($stmtCekUsername->get_result()->num_rows > 0) {
    $_SESSION['register_error'] = "Username sudah dipakai!";
    $stmtCekUsername->close(); // 5. Memory: Tutup statement sebelum exit
    header("Location: login.php");
    exit;
}
$stmtCekUsername->close(); // 5. Memory: Tutup statement

// 3. Comments: Komentar redundan (seperti // Hash Password) dihapus karena kodenya sudah jelas
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmtInsert = $koneksi->prepare("INSERT INTO admin (nama_lengkap, username, password) VALUES (?, ?, ?)");
$stmtInsert->bind_param("sss", $namaLengkap, $username, $hashedPassword);

if ($stmtInsert->execute()) {
    $_SESSION['login_success'] = "Akun berhasil dibuat! Silakan login.";
} else {
    $_SESSION['register_error'] = "Gagal mendaftar: " . $koneksi->error;
}

$stmtInsert->close(); // 5. Memory: Tutup statement
header("Location: login.php");
exit;
?>