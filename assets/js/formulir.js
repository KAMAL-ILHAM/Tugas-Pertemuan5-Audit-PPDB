document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // 1. INISIALISASI VARIABEL & ELEMEN DOM
    // ============================================================
    const form            = document.getElementById('registrationForm');
    const steps           = Array.from(document.querySelectorAll('.form-step'));
    const stepperNavItems = Array.from(document.querySelectorAll('.step-item'));
    const nextButtons     = Array.from(document.querySelectorAll('.next-step'));
    const prevButtons     = Array.from(document.querySelectorAll('.prev-step'));
    
    let currentStep = 0;

    // ============================================================
    // 2. FUNGSI UTAMA: NAVIGASI & TAMPILAN LANGKAH
    // ============================================================
    
    function showStep(stepIndex) {
        // Tampilkan konten form yang sesuai
        steps.forEach((step, index) => {
            step.classList.toggle('active', index === stepIndex);
        });
        
        // Update indikator di bagian atas (Stepper Nav)
        stepperNavItems.forEach((item, index) => {
            const stepNumber = index + 1;
            
            if (stepNumber < stepIndex + 1) {
                // Langkah sebelumnya (selesai)
                item.classList.add('completed');
                item.classList.remove('active');
            } else if (stepNumber === stepIndex + 1) {
                // Langkah saat ini (aktif)
                item.classList.add('active');
                item.classList.remove('completed');
            } else {
                // Langkah masa depan (belum)
                item.classList.remove('active', 'completed');
            }
        });
        
        currentStep = stepIndex;
        window.scrollTo(0, 0); // Scroll ke atas setiap ganti langkah
    }

    // ============================================================
    // 3. FUNGSI VALIDASI INPUT
    // ============================================================

    function validateStep(stepIndex) {
        let isValid = true;
        
        // Cari semua input yang wajib diisi (required) pada langkah ini
        const currentStepFields = steps[stepIndex].querySelectorAll('input[required], select[required], textarea[required]');
        
        for (const field of currentStepFields) {
            if (!field.checkValidity()) {
                isValid = false;
                field.classList.add('is-invalid'); 
            } else {
                field.classList.remove('is-invalid');
            }
        }
        
        // Cari input opsional tapi memiliki pola tertentu (pattern), misal: format email/angka
        const optionalPatternFields = steps[stepIndex].querySelectorAll('input[pattern]:not([required])');
        
        for (const field of optionalPatternFields) {
            // Validasi hanya jika field tidak kosong
            if (field.value !== '' && !field.checkValidity()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        }

        steps[stepIndex].classList.add('was-validated');
        
        return isValid;
    }

    // ============================================================
    // 4. EVENT LISTENERS (TOMBOL & INPUT)
    // ============================================================

    // Tombol "Selanjutnya"
    nextButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                steps[currentStep].classList.remove('was-validated'); 
                
                if (currentStep < steps.length - 1) {
                    showStep(currentStep + 1);
                }
            }
        });
    });

    // Tombol "Kembali"
    prevButtons.forEach(button => {
        button.addEventListener('click', () => {
            steps[currentStep].classList.remove('was-validated'); 
            
            if (currentStep > 0) {
                showStep(currentStep - 1);
            }
        });
    });

    // Saat Form Disubmit (Langkah Terakhir)
    form.addEventListener('submit', event => {
        if (!validateStep(currentStep)) {
            event.preventDefault();
            event.stopPropagation();
        }
        // Jika valid, biarkan form terkirim ke kirim.php
    });
    
    // Validasi Real-time saat user mengetik
    form.querySelectorAll('input, select, textarea').forEach(field => {
        field.addEventListener('input', () => {
            if (field.checkValidity()) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            } else {
                field.classList.remove('is-valid');
            }
        });
    });

    // ============================================================
    // 5. EKSEKUSI AWAL
    // ============================================================
    
    // Tampilkan langkah pertama saat halaman dimuat
    showStep(0);
});