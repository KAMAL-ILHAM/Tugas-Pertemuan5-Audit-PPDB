<?php
session_start();

// 1. CEK KEAMANAN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Akses dilarang.");
}

// 2. KONEKSI
$koneksi = new mysqli('localhost', 'root', '', 'uas');

// Pastikan request datang dari metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ============================================================
    // LOGIKA A: HAPUS DATA (DELETE)
    // ============================================================
    // Cek apakah ada kiriman ID dan 'aksi' bernilai 'hapus'
    if (isset($_POST['id']) && isset($_POST['aksi']) && $_POST['aksi'] == 'hapus') {
        
        $id = (int) $_POST['id'];

        // Ambil ID Ortu untuk pengecekan nanti
        $cek = $koneksi->query("SELECT id_orang_tua FROM pendaftar WHERE id = $id");
        $data = $cek->fetch_assoc();

        if ($data) {
            $id_ortu = $data['id_orang_tua'];
            
            // Hapus File & Folder
            $folder = "../uploads/PPDB-" . str_pad($id, 4, '0', STR_PAD_LEFT);
            if (is_dir($folder)) {
                array_map('unlink', glob("$folder/*.*"));
                rmdir($folder);
            }

            // Hapus Data Siswa
            $koneksi->query("DELETE FROM pendaftar WHERE id = $id");

            // Hapus Data Orang Tua (Jika tidak punya anak lain)
            $cek_anak = $koneksi->query("SELECT count(*) as total FROM pendaftar WHERE id_orang_tua = $id_ortu");
            if ($cek_anak->fetch_assoc()['total'] == 0) {
                $koneksi->query("DELETE FROM orang_tua WHERE id_orang_tua = $id_ortu");
            }
        }
        
        header("Location: admin.php");
        exit;
    }

    // ============================================================
    // LOGIKA B: UPDATE STATUS (Setujui / Tolak / Pending)
    // ============================================================
    // Cek apakah ada kiriman ID dan 'status'
    elseif (isset($_POST['id']) && isset($_POST['status'])) {
        
        $id = (int) $_POST['id'];
        $status_baru = $_POST['status'];
        
        // Validasi status
        if (in_array($status_baru, ['Disetujui', 'Ditolak', 'Pending'])) {
            $stmt = $koneksi->prepare("UPDATE pendaftar SET status_pendaftaran = ? WHERE id = ?");
            $stmt->bind_param("si", $status_baru, $id);
            $stmt->execute();
        }

        header("Location: admin.php");
        exit;
    }
}

// JIKA BUKAN POST ATAU DATA TIDAK LENGKAP
header("Location: admin.php");
exit;
?>