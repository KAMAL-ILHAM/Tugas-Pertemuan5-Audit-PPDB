// ============================================================
// 1. INISIALISASI AOS (ANIMATE ON SCROLL)
// ============================================================
AOS.init({
    duration: 800,
    once: true,
    offset: 50
});

// ============================================================
// 2. FUNGSI UTILITAS: ANIMASI COUNTER ANGKA
// ============================================================
function animateValue(obj, start, end, duration) {
    let startTimestamp = null;

    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        
        // Update nilai angka pada elemen
        obj.innerHTML = Math.floor(progress * (end - start) + start);

        if (progress < 1) {
            window.requestAnimationFrame(step);
        } else {
            // Pastikan angka akhir tepat sesuai target
            obj.innerHTML = end;
        }
    };

    window.requestAnimationFrame(step);
}

// ============================================================
// 3. LOGIKA OBSERVER UNTUK STATS SECTION
// ============================================================
const statsSection = document.querySelector('.stats-section');
let hasAnimated = false;

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        // Jalankan animasi jika elemen terlihat dan belum pernah dijalankan
        if (entry.isIntersecting && !hasAnimated) {
            hasAnimated = true;

            const students = document.getElementById('studentsCount');
            const teachers = document.getElementById('teachersCount');
            const programs = document.getElementById('programsCount');

            // Menggunakan data statis (sesuai kode asli)
            animateValue(students, 0, 389, 2000);
            animateValue(teachers, 0, 28, 2000);
            
            // Untuk "A", kita tidak bisa menganimasikan angka, jadi kita set langsung
            programs.innerHTML = 'A';

            // Hentikan pengamatan agar animasi tidak berulang
            observer.unobserve(statsSection);
        }
    });
}, {
    threshold: 0.5
});

// Pastikan statsSection ada sebelum meng-observe untuk menghindari error
if (statsSection) {
    observer.observe(statsSection);
}