// =====================================================
// aJogjaPOS — Main JavaScript
// =====================================================

// ----- Sidebar Toggle -----
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.classList.toggle('open');
}

// Tutup sidebar jika klik di luar (mobile)
document.addEventListener('click', function (e) {
    const sidebar  = document.getElementById('sidebar');
    const toggle   = document.querySelector('.sidebar-toggle');
    if (!sidebar || !toggle) return;

    if (window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    }
});

// ----- Konfirmasi Hapus -----
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const msg = el.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
});

// ----- Auto-dismiss alert setelah 4 detik -----
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity    = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });
});

// ----- Format input angka menjadi Rupiah (real-time) -----
function formatInputRupiah(input) {
    let val = input.value.replace(/\D/g, '');
    input.value = val ? parseInt(val, 10).toLocaleString('id-ID') : '';
}

// ----- Format Rupiah (helper JS) -----
function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka, 10).toLocaleString('id-ID');
}

// ----- Print halaman -----
function cetakHalaman() {
    window.print();
}
