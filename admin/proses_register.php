<?php
session_start();
$koneksi = new mysqli('localhost', 'root', '', 'uas');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama_lengkap'];
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // 1. Cek Username Kembar
    $cek = $koneksi->prepare("SELECT id FROM admin WHERE username = ?");
    $cek->bind_param("s", $user);
    $cek->execute();

    if ($cek->get_result()->num_rows > 0) {
        $_SESSION['register_error'] = "Username sudah dipakai!";
        header("Location: login.php"); // Kembali ke login.php
        exit;
    }

    // 2. Hash Password
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    // 3. Insert Data
    $stmt = $koneksi->prepare("INSERT INTO admin (nama_lengkap, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $user, $hash);

    if ($stmt->execute()) {
        $_SESSION['login_success'] = "Akun berhasil dibuat! Silakan login.";
        header("Location: login.php");
    } else {
        $_SESSION['register_error'] = "Gagal mendaftar: " . $koneksi->error;
        header("Location: login.php");
    }
}
?>