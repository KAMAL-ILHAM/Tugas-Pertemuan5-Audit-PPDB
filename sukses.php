<?php
// ============================================================
// 1. LOGIKA PENGAMBILAN DATA
// ============================================================

// Ambil ID dari URL, jika tidak ada, beri nilai 0
$id_pendaftar = $_GET['id'] ?? 0;

// Ubah ID menjadi format yang cantik (PPDB-000X)
// str_pad akan menambahkan '0' di depan. Contoh: 7 -> 0007
$nomor_pendaftaran = "PPDB-" . str_pad($id_pendaftar, 4, '0', STR_PAD_LEFT);

// ============================================================
// 2. KONFIGURASI WHATSAPP ADMIN
// ============================================================
$nomor_wa_admin = "082188669630"; 

// Logika membersihkan nomor HP agar kompatibel dengan link wa.me
// 1. Cek apakah depannya '0', jika ya ganti '62'. Jika tidak, biarkan.
$nomor_hp_format = (substr($nomor_wa_admin, 0, 1) == '0') ? '62' . substr($nomor_wa_admin, 1) : $nomor_wa_admin;

// 2. Hapus semua karakter selain angka
$nomor_hp_clean = preg_replace('/[^0-9]/', '', $nomor_hp_format);

// 3. Gabungkan menjadi link
$link_wa_admin = "https://wa.me/" . $nomor_hp_clean;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil!</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/img/UserLogo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="body-tengah">
    
    <div class="card success-card">
        <div class="card-body">
            
            <i class="bi bi-check-circle-fill success-icon mb-3"></i>
            <h1 class="h3 fw-bold">Pendaftaran Berhasil!</h1>
            
            <p class="lead text-muted">
                Terima kasih telah mendaftar. Silakan simpan Nomor Pendaftaran Anda di bawah ini untuk mengecek status.
            </p>
            
            <div class="my-4">
                <p class="mb-2">Nomor Pendaftaran Anda:</p>
                <div class="registration-number">
                    <?php echo htmlspecialchars($nomor_pendaftaran); ?>
                </div>
            </div>
            
            <p>
                Informasi selanjutnya akan kami kirimkan melalui Nomor WhatsApp yang telah Anda daftarkan.
            </p>

            <div class="border-top pt-3 mt-4">
                <p class="text-muted small">
                    Jika ada pertanyaan, silakan hubungi admin kami melalui WhatsApp:
                </p>
                <a href="<?php echo $link_wa_admin; ?>" target="_blank" class="btn btn-success">
                    <i class="bi bi-whatsapp me-2"></i> Hubungi Admin (<?php echo htmlspecialchars($nomor_wa_admin); ?>)
                </a>
            </div>
            
            <a href="index.html" class="btn btn-primary mt-4">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>

        </div>
    </div>

</body>
</html>