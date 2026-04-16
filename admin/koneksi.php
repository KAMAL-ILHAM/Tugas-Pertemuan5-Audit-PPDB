<?php
// Deklarasi variabel koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'uas'; 

// Membuat koneksi ke database menggunakan MySQLi (Object-Oriented)
$koneksi = new mysqli($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil atau error
if ($koneksi->connect_error) {
    // Jika gagal, tampilkan pesan error dan hentikan eksekusi script
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>