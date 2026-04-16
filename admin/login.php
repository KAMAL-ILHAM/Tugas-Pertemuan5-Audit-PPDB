<?php
// ============================================================
// 1. PHP LOGIC (SESSION & PESAN)
// ============================================================
session_start();

// Cek jika user SUDAH login, lempar ke admin.php
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

// --- MENANGKAP PESAN FLASHDATA ---

// 1. Pesan Error Login
$login_error_message = null;
if (isset($_SESSION['login_error'])) {
    $login_error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

// 2. Pesan Error Register
$register_error_message = null;
if (isset($_SESSION['register_error'])) {
    $register_error_message = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}

// 3. Pesan Sukses Register
$success_message = null;
if (isset($_SESSION['login_success'])) {
    $success_message = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPDB SD Cemerlang Bangsa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" href="../assets/img/AdminLogo.png" type="image/png">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body class="body-tengah">

    <div class="card login-card">
        <div class="card-body p-4 p-md-5">

            <div id="login-section" class="form-section">
                <div class="login-header">
                    <div class="mb-2"><i class="bi bi-shield-lock-fill fs-1"></i></div>
                    <h2 class="h4 mb-1 fw-bold">Admin Login</h2>
                    <p class="mb-0 opacity-75 small">PPDB SD Negeri 1 Lasusua</p>
                </div>

                <form action="cek_login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold small text-muted ms-1">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small text-muted ms-1">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                            <span class="input-group-text cursor-pointer" onclick="togglePassword('password', 'iconLogin')">
                                <i class="bi bi-eye-slash" id="iconLogin"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        Login Masuk <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-1 login-footer-text">Belum punya akun?</p>
                    <a href="#" onclick="toggleForms('register')" class="login-footer-link">
                        Buat Akun Baru <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div id="register-section" class="form-section d-none-custom">
                <div class="login-header">
                    <div class="mb-2"><i class="bi bi-person-plus-fill fs-1"></i></div>
                    <h2 class="h4 mb-1 fw-bold">Registrasi Admin</h2>
                    <p class="mb-0 opacity-75 small">Bergabung dengan Tim Admin</p>
                </div>

                <form action="proses_register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted ms-1">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" class="form-control" name="nama_lengkap" required placeholder="Contoh: Ilham">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted ms-1">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="username" required placeholder="Contoh: 2411102441015">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted ms-1">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="text" class="form-control" name="password" id="regPassword" required placeholder="Minimal 6 karakter">
                            <span class="input-group-text cursor-pointer" onclick="togglePassword('regPassword', 'iconReg')">
                                <i class="bi bi-eye-slash" id="iconReg"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn-success-custom shadow-sm">
                        Daftar Sekarang <i class="bi bi-check-circle-fill ms-2"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-1 login-footer-text">Sudah punya akun?</p>
                    <a href="#" onclick="toggleForms('login')" class="login-footer-link text-primary">
                        <i class="bi bi-arrow-left ms-1"></i> Kembali Login
                    </a>
                </div>
            </div>
            </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Fungsi Toggle Login/Register
        function toggleForms(target) {
            const loginSec = document.getElementById('login-section');
            const regSec = document.getElementById('register-section');

            // Reset form saat pindah agar bersih
            if (target === 'register') {
                document.querySelector('#register-section form').reset();
            } else {
                document.querySelector('#login-section form').reset();
            }

            if (target === 'register') {
                loginSec.classList.add('d-none-custom');
                regSec.classList.remove('d-none-custom');
            } else {
                regSec.classList.add('d-none-custom');
                loginSec.classList.remove('d-none-custom');
            }
        }

        // 2. Fungsi Toggle Password (Lihat/Sembunyi)
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>

    <?php if ($login_error_message): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal!',
                    text: '<?php echo $login_error_message; ?>',
                    confirmButtonColor: '#6184DB',
                    width: '400px'
                });
            });
        </script>
    <?php endif; ?>

    <?php if ($register_error_message): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                toggleForms('register'); // Otomatis pindah ke tab register jika gagal
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Daftar!',
                    text: '<?php echo $register_error_message; ?>',
                    confirmButtonColor: '#dc3545',
                    width: '400px'
                });
            });
        </script>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?php echo $success_message; ?>',
                    confirmButtonColor: '#9CEC5B',
                    confirmButtonText: '<span style="color: #533A71; font-weight:bold;">OK, Siap Login</span>',
                    width: '400px'
                });
            });
        </script>
    <?php endif; ?>

</body>

</html>