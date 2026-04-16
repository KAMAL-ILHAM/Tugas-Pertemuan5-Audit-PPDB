<?php

session_start();

// 1. Koneksi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'uas'; 

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// 2. Proses Login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password']; // Password inputan user

    // Cari data user berdasarkan username
    $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika username ditemukan
    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();
        
        if (password_verify($password, $data['password'])) {
            
            // Login Berhasil
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['admin_username'] = $data['username'];
            $_SESSION['admin_nama'] = $data['nama_lengkap'];

            header("Location: admin.php");
            exit;

        } else {
            // Password Salah
            $_SESSION['login_error'] = "Password salah!";
            header("Location: login.php");
            exit;
        }

    } else {
        // Username Tidak Ditemukan
        $_SESSION['login_error'] = "Username tidak ditemukan!";
        header("Location: login.php");
        exit;
    }

    $stmt->close();
    $koneksi->close();

} else {
    header("Location: login.php");
    exit;
}
?>