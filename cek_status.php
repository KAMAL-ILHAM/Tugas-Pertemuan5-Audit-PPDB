<?php
// ============================================================
// 1. KONFIGURASI DATABASE
// ============================================================
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'uas'; // Pastikan ini nama DB Anda

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// Inisialisasi variabel
$hasil_pencarian = null;
$error_pencarian = null;

// ============================================================
// 2. LOGIKA PENCARIAN (SAAT TOMBOL DI-KLIK)
// ============================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nomor_input = $_POST['nomor_pendaftaran'];
    
    // A. Bersihkan input
    // Ambil hanya angkanya saja. Contoh: "PPDB-0007" menjadi 7
    $id_pendaftar = (int) preg_replace('/[^0-9]/', '', $nomor_input);
    
    if ($id_pendaftar > 0) {
        
        // B. Siapkan query pencarian
        $sql = "SELECT nama_siswa, status_pendaftaran, tanggal_daftar FROM pendaftar WHERE id = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("i", $id_pendaftar);
        $stmt->execute();
        $result = $stmt->get_result();

        // C. Cek hasil
        if ($result->num_rows > 0) {
            $hasil_pencarian = $result->fetch_assoc();
        } else {
            $error_pencarian = "Nomor pendaftaran tidak ditemukan. Pastikan Anda memasukkannya dengan benar.";
        }
        
        $stmt->close();
        
    } else {
        $error_pencarian = "Format nomor pendaftaran tidak valid.";
    }
}

// Tutup koneksi di sini karena data sudah diambil
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran - PPDB SD Negeri 1 Lasusua</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="assets/img/UserLogo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.html">
                <i class="bi bi-mortarboard-fill"></i> SD Negeri 1 Lasusua
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#tentang">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#program">Program</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Info Lainnya
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.html#alur">Alur Pendaftaran</a></li>
                            <li><a class="dropdown-item" href="index.html#testimoni">Testimoni</a></li>
                            <li><a class="dropdown-item" href="index.html#faq">FAQ</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="index.html#kontak">Kontak</a></li>
                </ul>
                <a href="cek_status.php" class="btn btn-outline-primary ms-lg-2 active">Cek Status</a>
                <a href="formulir.html" class="btn btn-primary ms-lg-2">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <div class="container content-wrapper my-5">
        <div class="card check-card">
            <div class="card-body p-4 p-md-5">
                
                <h2 class="text-center fw-bold">Cek Status Pendaftaran</h2>
                <p class="text-center text-muted mb-4">
                    Masukkan nomor pendaftaran yang Anda dapatkan setelah mendaftar di website sebelumnya.
                </p>
                
                <form action="cek_status.php" method="POST">
                    <div class="mb-3">
                        <label for="nomor_pendaftaran" class="form-label">Nomor Pendaftaran</label>
                        <input type="text" class="form-control" id="nomor_pendaftaran" name="nomor_pendaftaran" placeholder="Contoh: PPDB-0001" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cek Sekarang
                    </button>
                </form>

                <?php if ($hasil_pencarian): ?>
                    <?php
                    // Logika penentuan warna badge berdasarkan status
                    $status = $hasil_pencarian['status_pendaftaran'];
                    $badge_color = '';
                    
                    if ($status == 'Pending') {
                        $badge_color = 'bg-warning text-dark';
                    } elseif ($status == 'Disetujui') {
                        $badge_color = 'bg-success';
                    } elseif ($status == 'Ditolak') {
                        $badge_color = 'bg-danger';
                    }
                    ?>
                    
                    <hr class="my-4">
                    <h3 class="h5 fw-bold">Hasil Pencarian:</h3>
                    
                    <div class="alert alert-light border">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Nama Siswa</dt>
                            <dd class="col-sm-8">: <?php echo htmlspecialchars($hasil_pencarian['nama_siswa']); ?></dd>
                            
                            <dt class="col-sm-4">Tgl. Daftar</dt>
                            <dd class="col-sm-8">: <?php echo date('d M Y', strtotime($hasil_pencarian['tanggal_daftar'])); ?></dd>

                            <dt class="col-sm-4">Status</dt>
                            <dd class="col-sm-8">: 
                                <span class="badge <?php echo $badge_color; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </dd>
                        </dl>
                    </div>
                    
                    <?php if ($status == 'Disetujui'): ?>
                        <div class="alert alert-success">
                            <strong>Selamat!</strong> Pendaftaran Anda telah disetujui. Silakan tunggu informasi selanjutnya via WhatsApp untuk jadwal daftar ulang.
                        </div>
                    <?php elseif ($status == 'Ditolak'): ?>
                        <div class="alert alert-danger">
                            <strong>Mohon maaf,</strong> setelah peninjauan, pendaftaran Anda belum dapat kami setujui. Silakan hubungi admin untuk info lebih lanjut.
                        </div>
                    <?php elseif ($status == 'Pending'): ?>
                        <div class="alert alert-info">
                            <strong>Harap Menunggu.</strong> Pendaftaran Anda sedang dalam proses peninjauan oleh tim admin kami.
                        </div>
                    <?php endif; ?>

                <?php elseif ($error_pencarian): ?>
                    <hr class="my-4">
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error_pencarian); ?>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
    
    <footer id="kontak" class="pt-5 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold"><i class="bi bi-mortarboard-fill"></i> SD Negeri 1 Lasusua</h5>
                    <p>Jl. Trans Sulawesi, Desa Lasusua, Kec. Lasusua, Kab. Kolaka Utara, Sulawesi Tenggara 93911</p>
                    <p>
                        <a href="https://wa.me/628582389510" target="_blank" style="text-decoration: none; color: inherit;">
                            <i class="bi bi-whatsapp"></i> 08582389510
                        </a>
                        <br>
                        <a href="mailto:sdnsatulasusua@gmail.com" style="text-decoration: none; color: inherit;">
                            <i class="bi bi-envelope-fill"></i> sdnsatulasusua@gmail.com
                        </a>
                    </p>
                </div>
                
                <div class="col-md-2 offset-md-1 mb-4">
                    <h5 class="fw-bold">Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.html">Beranda</a></li>
                        <li><a href="index.html#tentang">Tentang</a></li>
                        <li><a href="index.html#program">Program</a></li>
                        <li><a href="index.html#kontak">Kontak</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 offset-md-1 mb-4">
                    <h5 class="fw-bold">Terhubung Dengan Kami</h5>
                    <p>Dapatkan informasi terbaru dari media sosial kami.</p>
                    <a href="#" class="fs-4 me-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="fs-4 me-3"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="fs-4 me-3"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="fs-4"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            
            <hr class="my-3">
            <div class="text-center">
                <p>© 2025 SD Negeri 1 Lasusua.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>