<?php
session_start();
require_once 'koneksi.php'; // Perbaikan DRY: Koneksi dipisah

// Perbaikan Nesting: Gunakan Guard Clause untuk method selain POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password']; // Perbaikan Comments: Komentar redundan dihapus

$stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

// Perbaikan Naming: Menggunakan nama yang spesifik
$adminResult = $stmt->get_result();

// Guard Clause: Jika username tidak ditemukan
if ($adminResult->num_rows === 0) {
    $_SESSION['login_error'] = "Username tidak ditemukan!";
    $stmt->close(); // 2. Perbaikan Dead Code: diletakkan sebelum exit
    header("Location: login.php");
    exit;
}

$adminData = $adminResult->fetch_assoc();

// Guard Clause: Jika password salah
if (!password_verify($password, $adminData['password'])) {
    $_SESSION['login_error'] = "Password salah!";
    $stmt->close();
    header("Location: login.php");
    exit;
}

// Jika lolos semua pengecekan di atas, berarti Login Berhasil
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id'] = $adminData['id'];
$_SESSION['admin_username'] = $adminData['username'];
$_SESSION['admin_nama'] = $adminData['nama_lengkap'];

$stmt->close();
header("Location: admin.php");
exit;

?>