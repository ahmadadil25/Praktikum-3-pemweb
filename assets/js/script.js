document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Stagger Animation untuk List Tugas (Muncul satu per satu)
    const cards = document.querySelectorAll('.animate-stagger');
    cards.forEach((card, index) => {
        // Berikan delay bertingkat berdasarkan urutan (misal: 0ms, 100ms, 200ms)
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // 2. Ripple Effect untuk Tombol
    const rippleButtons = document.querySelectorAll('.ripple-btn');
    rippleButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            // Kalkulasi posisi klik
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Buat elemen span untuk efek ripple
            const circle = document.createElement('span');
            circle.classList.add('ripple');
            circle.style.left = `${x}px`;
            circle.style.top = `${y}px`;

            // Tambahkan ke dalam tombol, lalu hapus setelah animasi selesai
            this.appendChild(circle);
            setTimeout(() => circle.remove(), 600);
        });
    });
});

// 3. Konfirmasi Hapus dengan Animasi Slide-Out
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus tugas ini?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fa-solid fa-trash-can mr-2"></i>Ya, hapus!',
        cancelButtonText: 'Batal',
        shape: 'rounded-xl',
        scrollbarPadding: false,
    }).then((result) => {
        if (result.isConfirmed) {
            // Ambil elemen card berdasarkan ID
            const cardElement = document.getElementById(`todo-card-${id}`);
            
            if (cardElement) {
                // Tambahkan class animasi hapus
                cardElement.classList.add('slide-out-right');
                
                // Tunggu 300ms (sesuai durasi animasi CSS) sebelum redirect ke PHP
                setTimeout(() => {
                    window.location.href = `delete.php?id=${id}`;
                }, 300);
            } else {
                // Fallback jika elemen tidak ditemukan
                window.location.href = `delete.php?id=${id}`;
            }
        }
    })
}