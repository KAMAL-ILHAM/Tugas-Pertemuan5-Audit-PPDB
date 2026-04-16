<?php
// ============================================================
// 1. MULAI SESSION & KONFIGURASI
// ============================================================
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 3. Hubungkan ke Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'uas';

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// 4. Ambil data Admin dari Session
$nama_admin = $_SESSION['admin_nama'];

// 5. Logika untuk Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// ============================================================
// 6. QUERY STATISTIK (DASHBOARD)
// ============================================================
$result_total = $koneksi->query("SELECT COUNT(*) as total FROM pendaftar");
$total_pendaftar = $result_total->fetch_assoc()['total'];

$result_pending_count = $koneksi->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pendaftaran = 'Pending'");
$total_pending = $result_pending_count->fetch_assoc()['total'];

$result_disetujui_count = $koneksi->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pendaftaran = 'Disetujui'");
$total_disetujui = $result_disetujui_count->fetch_assoc()['total'];

$result_hari_ini = $koneksi->query("SELECT COUNT(*) as total FROM pendaftar WHERE DATE(tanggal_daftar) = CURDATE()");
$total_hari_ini = $result_hari_ini->fetch_assoc()['total'];


// ============================================================
// 7. QUERY DATA TABEL (JOIN)
// ============================================================
$join_query = "
    SELECT p.*, ot.nama_ayah, ot.wa_ayah
    FROM pendaftar p 
    JOIN orang_tua ot ON p.id_orang_tua = ot.id_orang_tua
";

// Query 1: Ambil data PENDING
$sql_pending = $join_query . " WHERE p.status_pendaftaran = 'Pending' ORDER BY p.tanggal_daftar ASC";
$result_pending = $koneksi->query($sql_pending);

// Query 2: Ambil data DISETUJUI
$sql_disetujui = $join_query . " WHERE p.status_pendaftaran = 'Disetujui' ORDER BY p.tanggal_daftar DESC";
$result_disetujui = $koneksi->query($sql_disetujui);

// Query 3: Ambil data DITOLAK
$sql_ditolak = $join_query . " WHERE p.status_pendaftaran = 'Ditolak' ORDER BY p.tanggal_daftar DESC";
$result_ditolak = $koneksi->query($sql_ditolak);
$total_ditolak = $result_ditolak->num_rows;

// ============================================================
// 8. FUNGSI BANTUAN (WHATSAPP)
// ============================================================
function buatLinkWA($nomor_hp, $pesan) {
    if (substr($nomor_hp, 0, 1) == '0') {
        $nomor_hp_valid = '62' . substr($nomor_hp, 1);
    } else {
        $nomor_hp_valid = $nomor_hp;
    }
    $nomor_hp_valid = preg_replace('/[^0-9]/', '', $nomor_hp_valid);
    $pesan_url = urlencode($pesan);
    return "https://wa.me/{$nomor_hp_valid}?text={$pesan_url}";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../assets/img/AdminLogo.png" type="image/png">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="admin.php">
                <i class="bi bi-shield-lock-fill"></i> Admin PPDB
            </a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    Halo, <?php echo htmlspecialchars($nama_admin); ?>
                </span>
                <a href="admin.php?logout=1" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
    
        <h1 class="h3 fw-bold mb-4">Dashboard Ringkasan</h1>
        
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div>
                            <div class="stat-number"><?php echo $total_pendaftar; ?></div>
                            <div class="text-muted">Total Pendaftar</div>
                        </div>
                        <i class="bi bi-people-fill stat-icon text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div>
                            <div class="stat-number"><?php echo $total_pending; ?></div>
                            <div class="text-muted">Menunggu Persetujuan</div>
                        </div>
                        <i class="bi bi-hourglass-split stat-icon text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div>
                            <div class="stat-number"><?php echo $total_disetujui; ?></div>
                            <div class="text-muted">Pendaftar Diterima</div>
                        </div>
                        <i class="bi bi-check-circle-fill stat-icon text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div>
                            <div class="stat-number"><?php echo $total_hari_ini; ?></div>
                            <div class="text-muted">Pendaftar Hari Ini</div>
                        </div>
                        <i class="bi bi-calendar-event-fill stat-icon text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <h1 class="h3 fw-bold mb-4">Kelola Data Pendaftar</h1>
        
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white p-0">
                <ul class="nav nav-tabs nav-tabs-custom" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-tab-pane" type="button" role="tab" aria-controls="pending-tab-pane" aria-selected="true">
                            Pendaftar Baru 
                            <span class="badge badge-pending"><?php echo $total_pending; ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="disetujui-tab" data-bs-toggle="tab" data-bs-target="#disetujui-tab-pane" type="button" role="tab" aria-controls="disetujui-tab-pane" aria-selected="false">
                            Disetujui 
                            <span class="badge badge-approved"><?php echo $total_disetujui; ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="ditolak-tab" data-bs-toggle="tab" data-bs-target="#ditolak-tab-pane" type="button" role="tab" aria-controls="ditolak-tab-pane" aria-selected="false">
                            Ditolak 
                            <span class="badge badge-rejected"><?php echo $total_ditolak; ?></span>
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0">
                <div class="tab-content" id="myTabContent">
                    
                    <div class="tab-pane fade show active" id="pending-tab-pane" role="tabpanel" aria-labelledby="pending-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama Siswa</th>
                                        <th>Tgl. Daftar</th>
                                        <th>Kontak (Ayah)</th>
                                        <th>Berkas</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result_pending->num_rows > 0) {
                                        $no = 1; 
                                        while($row = $result_pending->fetch_assoc()) {
                                            $id_pendaftar = $row['id'];
                                            $nomor_pendaftaran = "PPDB-" . str_pad($id_pendaftar, 4, '0', STR_PAD_LEFT);
                                            $wa_ayah = $row['wa_ayah'];
                                            $wa_ayah_link = 'https://wa.me/' . preg_replace('/[^0-9]/', '', (substr($wa_ayah, 0, 1) == '0') ? '62' . substr($wa_ayah, 1) : $wa_ayah);
                                    ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo $no++; ?>.</td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($nomor_pendaftaran); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                            <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                                            <td>
                                                <a href="<?php echo $wa_ayah_link; ?>" target="_blank" class="text-decoration-none">
                                                    <i class="bi bi-whatsapp"></i> <?php echo htmlspecialchars($row['wa_ayah']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="../<?php echo htmlspecialchars($row['file_formulir']); ?>" target="_blank" class="btn btn-sm btn-primary">Formulir</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_akta']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Akta</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_kk']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">KK</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Foto</a>
                                            </td>
                                            <td class="text-center">
                                                <form action="update_status.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="status" value="Disetujui">
                                                    <button type="submit" class="btn btn-sm btn-approve" onclick="return confirm('Yakin ingin MENYETUJUI pendaftar ini?')">
                                                        <i class="bi bi-check-lg"></i> Setujui
                                                    </button>
                                                </form>
                                                <form action="update_status.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="status" value="Ditolak">
                                                    <button type="submit" class="btn btn-sm btn-reject ms-1" onclick="return confirm('Yakin ingin MENOLAK pendaftar ini?')">
                                                        <i class="bi bi-x-lg"></i> Tolak
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        } 
                                    } else {
                                        echo '<tr><td colspan="7" class="text-center p-4">Tidak ada pendaftar baru yang menunggu.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="disetujui-tab-pane" role="tabpanel" aria-labelledby="disetujui-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama Siswa</th>
                                        <th>Berkas</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result_disetujui->num_rows > 0) {
                                        $no = 1; 
                                        while($row = $result_disetujui->fetch_assoc()) {
                                            $id_pendaftar = $row['id'];
                                            $nomor_pendaftaran = "PPDB-" . str_pad($id_pendaftar, 4, '0', STR_PAD_LEFT);
                                            
                                            // --- PESAN OTOMATIS ---
                                            $pesan_diterima = "*PENGUMUMAN PPDB SD NEGERI 1 LASUSUA*\n\n" .
                                                              "Yth. Bapak/Ibu Wali dari:\n\n" .
                                                              "*Nama Siswa:* " . $row['nama_siswa'] . "\n" .
                                                              "*No. Pendaftaran:* " . $nomor_pendaftaran . "\n\n" .
                                                              "Dengan hormat kami sampaikan bahwa pendaftaran anak Anda telah kami tinjau dan dinyatakan *DISETUJUI*.\n\n" .
                                                              "Informasi selanjutnya mengenai jadwal daftar ulang dan pengukuran seragam akan kami sampaikan melalui WhatsApp.\n\n" .
                                                              "Terima kasih atas kepercayaan Anda.\n\n" .
                                                              "Hormat kami,\n" .
                                                              "*Admin PPDB SDN 1 Lasusua*";
                                            
                                            $link_wa_diterima = buatLinkWA($row['wa_ayah'], $pesan_diterima);
                                    ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo $no++; ?>.</td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($nomor_pendaftaran); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                            <td>
                                                <a href="../<?php echo htmlspecialchars($row['file_formulir']); ?>" target="_blank" class="btn btn-sm btn-primary">Formulir</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_akta']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Akta</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_kk']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">KK</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Foto</a>
                                            </td>
                                            <td><span class="badge badge-approved">Disetujui</span></td>
                                            <td class="text-center">
                                                <a href="<?php echo $link_wa_diterima; ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                                    <i class="bi bi-whatsapp"></i> Kirim Notifikasi
                                                </a>
                                                <form action="update_status.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="status" value="Pending">
                                                    <button type="submit" class="btn btn-sm btn-warning ms-1" onclick="return confirm('Kembalikan ke Pending?')">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        } 
                                    } else {
                                        echo '<tr><td colspan="6" class="text-center p-4">Belum ada pendaftar yang disetujui.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="ditolak-tab-pane" role="tabpanel" aria-labelledby="ditolak-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama Siswa</th>
                                        <th>Berkas</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result_ditolak->num_rows > 0) {
                                        $no = 1; 
                                        while($row = $result_ditolak->fetch_assoc()) {
                                            $id_pendaftar = $row['id'];
                                            $nomor_pendaftaran = "PPDB-" . str_pad($id_pendaftar, 4, '0', STR_PAD_LEFT);

                                            // --- PESAN OTOMATIS ---
                                            $pesan_ditolak = "*PENGUMUMAN PPDB SD NEGERI 1 LASUSUA*\n\n" .
                                                             "Yth. Bapak/Ibu Wali dari:\n\n" .
                                                             "*Nama Siswa:* " . $row['nama_siswa'] . "\n" .
                                                             "*No. Pendaftaran:* " . $nomor_pendaftaran . "\n\n" .
                                                             "Dengan hormat kami sampaikan bahwa setelah proses peninjauan, pendaftaran anak Anda dinyatakan *DITOLAK*.\n\n" .
                                                             "Kami mohon maaf atas keputusan ini dan terima kasih atas partisipasi Anda dalam PPDB SD Negeri 1 Lasusua.\n\n" .
                                                             "Hormat kami,\n" .
                                                             "Admin PPDB SDN 1 Lasusua";
                                            
                                            $link_wa_ditolak = buatLinkWA($row['wa_ayah'], $pesan_ditolak);
                                    ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo $no++; ?>.</td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($nomor_pendaftaran); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                            <td>
                                                <a href="../<?php echo htmlspecialchars($row['file_formulir']); ?>" target="_blank" class="btn btn-sm btn-primary">Formulir</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_akta']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Akta</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_kk']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">KK</a>
                                                <a href="../<?php echo htmlspecialchars($row['file_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Foto</a>
                                            </td>
                                            <td><span class="badge badge-rejected">Ditolak</span></td>
                                            <td class="text-center">
                                                <a href="<?php echo $link_wa_ditolak; ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                                    <i class="bi bi-whatsapp"></i> Kirim Notifikasi
                                                </a>
                                                <form action="update_status.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="status" value="Pending">
                                                    <button type="submit" class="btn btn-sm btn-warning ms-1" onclick="return confirm('Kembalikan ke Pending?')">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                </form>
                                                <form action="update_status.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="aksi" value="hapus">
                                                    <button type="submit" class="btn btn-sm btn-danger ms-1" onclick="return confirm('PERINGATAN: Data dan file akan dihapus permanen. Lanjutkan?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        } 
                                    } else {
                                        echo '<tr><td colspan="6" class="text-center p-4">Belum ada pendaftar yang ditolak.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div> 
            </div>
            
            <div class="card-footer text-muted p-3">
                Total <?php echo $total_pendaftar; ?> pendaftar di sistem.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// TUTUP SEMUA KONEKSI
$result_total->close();
$result_pending_count->close();
$result_disetujui_count->close();
$result_hari_ini->close();
$result_pending->close();
$result_disetujui->close();
$result_ditolak->close();
$koneksi->close();
?>