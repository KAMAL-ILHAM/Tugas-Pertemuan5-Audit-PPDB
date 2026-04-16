<?php
// ============================================================
// 1. PANGGIL LIBRARY & KONFIGURASI DATABASE
// ============================================================
require('fpdf.php');

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'uas';

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// ============================================================
// 2. DEFINISI FUNGSI BANTUAN
// ============================================================

// Fungsi: Upload File
function prosesUpload($file_key, $folder_tujuan) {
    if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] == UPLOAD_ERR_OK) {
        $file_info = pathinfo(basename($_FILES[$file_key]['name']));
        $file_ext = $file_info['extension'];
        
        // Rename file agar aman (lowercase, spasi jadi dash)
        $nama_file_baru = strtolower(str_replace('_', '-', $file_key)) . '.' . $file_ext;
        $target_path = $folder_tujuan . $nama_file_baru;
        
        if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_path)) {
            return $target_path;
        } else {
            return "Error: Gagal memindahkan file " . $nama_file_baru;
        }
    }
    return "Error: Tidak ada file " . $file_key . " yang diunggah.";
}

// Fungsi: Membuat Baris di PDF
function BuatBaris($pdf, $label, $data) {
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(50, 7, $label, 0, 0); // Lebar label 50mm
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(140, 7, ': ' . $data, 0, 1); // Lebar data 140mm
}

// ============================================================
// 3. LOGIKA UTAMA (SAAT FORM DISUBMIT)
// ============================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- A. AMBIL DATA FORMULIR ---
    
    // Data Siswa
    $nama_siswa    = $_POST['Nama_Siswa'];
    $tempat_lahir  = $_POST['Tempat_Lahir'];
    $tgl_lahir     = $_POST['Tanggal_Lahir'];
    $jenis_kelamin = $_POST['Jenis_Kelamin'];
    $agama         = $_POST['Agama'];
    $alamat        = $_POST['Alamat'];

    // Data Ayah
    $nama_ayah      = $_POST['Nama_Ayah'];
    $pekerjaan_ayah = $_POST['Pekerjaan_Ayah'];
    $wa_ayah        = $_POST['WA_Ayah'];

    // Data Ibu
    $nama_ibu       = $_POST['Nama_Ibu'];
    $pekerjaan_ibu  = $_POST['Pekerjaan_Ibu'];
    $wa_ibu         = $_POST['WA_Ibu_(Opsional)'] ?? NULL;

    $id_orang_tua = null;

    // --- B. CEK / INSERT DATA ORANG TUA ---
    
    // Cek apakah orang tua sudah terdaftar (berdasarkan WA dan Nama Ayah)
    $stmt_cek_ortu = $koneksi->prepare("SELECT id_orang_tua FROM orang_tua WHERE wa_ayah = ? AND nama_ayah = ?");
    $stmt_cek_ortu->bind_param("ss", $wa_ayah, $nama_ayah);
    $stmt_cek_ortu->execute();
    $result_cek_ortu = $stmt_cek_ortu->get_result();

    if ($result_cek_ortu->num_rows > 0) {
        // JIKA ADA: Ambil ID lama
        $id_orang_tua = $result_cek_ortu->fetch_assoc()['id_orang_tua'];
    } else {
        // JIKA TIDAK ADA: Insert baru
        $sql_insert_ortu = "INSERT INTO orang_tua (nama_ayah, pekerjaan_ayah, wa_ayah, nama_ibu, pekerjaan_ibu, wa_ibu, alamat) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert_ortu = $koneksi->prepare($sql_insert_ortu);
        $stmt_insert_ortu->bind_param("sssssss", 
            $nama_ayah, $pekerjaan_ayah, $wa_ayah, $nama_ibu, $pekerjaan_ibu, $wa_ibu, $alamat
        );
        
        if ($stmt_insert_ortu->execute()) {
            $id_orang_tua = $koneksi->insert_id;
        } else {
            die("Error INSERT Orang Tua: " . $stmt_insert_ortu->error);
        }
        $stmt_insert_ortu->close();
    }
    $stmt_cek_ortu->close();


    // --- C. INSERT DATA SISWA (AWAL) ---
    
    // Insert data siswa dulu dengan file kosong
    $sql_insert_pendaftar = "INSERT INTO pendaftar (
                                id_orang_tua, nama_siswa, tempat_lahir, tanggal_lahir, jenis_kelamin, agama,
                                file_formulir, file_akta, file_kk, file_foto
                            ) VALUES (?, ?, ?, ?, ?, ?, '', '', '', '')";

    $stmt_insert_pendaftar = $koneksi->prepare($sql_insert_pendaftar);
    $stmt_insert_pendaftar->bind_param("isssss", 
        $id_orang_tua, $nama_siswa, $tempat_lahir, $tgl_lahir, $jenis_kelamin, $agama
    );

    if ($stmt_insert_pendaftar->execute()) {
        
        $last_id = $koneksi->insert_id; // Ambil ID Siswa baru
        
        // --- D. PERSIAPAN FOLDER & UPLOAD ---
        
        $nomor_pendaftaran = "PPDB-" . str_pad($last_id, 4, '0', STR_PAD_LEFT);
        $folder_tujuan = 'uploads/' . $nomor_pendaftaran . '/';

        // Buat folder jika belum ada
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0755, true);
        }

        // Proses Upload 3 File Utama
        $akta_path = prosesUpload('Akta_Kelahiran', $folder_tujuan);
        $kk_path   = prosesUpload('Kartu_Keluarga', $folder_tujuan);
        $foto_path = prosesUpload('Pas_Foto', $folder_tujuan);

        // Validasi Upload
        if (strpos($akta_path, 'Error:') !== false || strpos($kk_path, 'Error:') !== false || strpos($foto_path, 'Error:') !== false) {
            die("Terjadi kesalahan saat mengunggah file. <br>" . $akta_path . "<br>" . $kk_path . "<br>" . $foto_path);
        }

        // --- E. GENERATE PDF FORMULIR (FPDF) ---
        
        $nama_file_pdf = strtolower(str_replace(' ', '_', $nama_siswa)) . '_formulir.pdf';
        $pdf_path = $folder_tujuan . $nama_file_pdf;

        $pdf = new FPDF();
        $pdf->AddPage();
        
        // Header PDF
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190, 10, 'FORMULIR PENDAFTARAN SISWA BARU', 0, 1, 'C');
        $pdf->Cell(190, 7, 'SD NEGERI 1 LASUSUA', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(190, 7, 'Tahun Ajaran 2026/2027', 0, 1, 'C');
        $pdf->Ln(10);

        // Isi PDF: Data Siswa
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(190, 10, 'A. DATA CALON SISWA', 'B', 1);
        $pdf->Ln(5);
        
        BuatBaris($pdf, 'No. Pendaftaran', $nomor_pendaftaran);
        BuatBaris($pdf, 'Nama Lengkap', $nama_siswa);
        BuatBaris($pdf, 'Tempat Lahir', $tempat_lahir);
        BuatBaris($pdf, 'Tanggal Lahir', date('d M Y', strtotime($tgl_lahir)));
        BuatBaris($pdf, 'Jenis Kelamin', $jenis_kelamin);
        BuatBaris($pdf, 'Agama', $agama);
        BuatBaris($pdf, 'Alamat', $alamat);
        
        // Isi PDF: Data Orang Tua
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(190, 10, 'B. DATA ORANG TUA', 'B', 1);
        $pdf->Ln(5);
        
        BuatBaris($pdf, 'Nama Ayah', $nama_ayah);
        BuatBaris($pdf, 'Pekerjaan Ayah', $pekerjaan_ayah);
        BuatBaris($pdf, 'No. WA Ayah', $wa_ayah);
        $pdf->Ln(5);
        BuatBaris($pdf, 'Nama Ibu', $nama_ibu);
        BuatBaris($pdf, 'Pekerjaan Ibu', $pekerjaan_ibu);
        BuatBaris($pdf, 'No. WA Ibu', $wa_ibu ?? '-');
        
        // Simpan PDF ke Server
        $pdf->Output('F', $pdf_path);

        // --- F. UPDATE DATABASE (PATH FILE) ---
        
        $sql_update = "UPDATE pendaftar SET 
                            file_formulir = ?, 
                            file_akta = ?, 
                            file_kk = ?, 
                            file_foto = ? 
                       WHERE id = ?";
                        
        $stmt_update = $koneksi->prepare($sql_update);
        $stmt_update->bind_param("ssssi", $pdf_path, $akta_path, $kk_path, $foto_path, $last_id);
        
        if ($stmt_update->execute()) {
            // --- G. SELESAI -> REDIRECT KE HALAMAN SUKSES ---
            header("Location: sukses.php?id=" . $last_id);
            exit;
        } else {
            echo "Error (UPDATE Files): " . $stmt_update->error;
        }
        
        $stmt_update->close();

    } else {
        echo "Error (INSERT Pendaftar): " . $stmt_insert_pendaftar->error;
    }

    $stmt_insert_pendaftar->close();
    $koneksi->close();

} else {
    echo "Metode tidak diizinkan.";
}
?>