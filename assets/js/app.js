/**
 * ========================================
 * KEYTRACK UNUGHA - GLOBAL JAVASCRIPT
 * ========================================
 * File JavaScript untuk fungsi global
 */

// ==============================
// TOAST NOTIFICATION SYSTEM
// ==============================
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const icons = {
        success: 'fa-check-circle',
        error:   'fa-times-circle',
        warning: 'fa-exclamation-triangle',
        info:    'fa-info-circle'
    };

    const toast = document.createElement('div');
    toast.className = `toast-msg ${type}`;
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.info}"></i>
        <span>${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">&#x2715;</button>
    `;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.35s ease forwards';
        setTimeout(() => toast.remove(), 350);
    }, 3500);
}

// Auto-detect msg param from URL and show toast
document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    const msg = params.get('msg');
    const msgMap = {
        added:       ['Data baru berhasil ditambahkan!', 'success'],
        updated:     ['Data berhasil diperbarui!', 'success'],
        deleted:     ['Data berhasil dihapus!', 'success'],
        saved:       ['Perubahan telah disimpan!', 'success'],
        returned:    ['Kunci berhasil dikembalikan!', 'success'],
        borrowed:    ['Kunci sedang dipinjam, tidak bisa dihapus!', 'warning'],
        self:        ['Tidak dapat menghapus akun sendiri!', 'warning'],
        constrained: ['Ruangan masih memiliki kunci terkait!', 'warning'],
        error:       ['Terjadi kesalahan. Coba lagi.', 'error'],
        forbidden:   ['Akses ditolak! Hanya Admin yang bisa memproses pengembalian.', 'error'],
        not_found:   ['Data peminjaman tidak ditemukan.', 'error'],
        denda:       ['Transaksi denda berhasil dicatat!', 'success'],
        fine_paid:   ['Pembayaran denda berhasil dikonfirmasi (Lunas)!', 'success'],
        avatar:      ['Foto profil berhasil diperbarui!', 'success'],
        password:    ['Password berhasil diubah!', 'success'],
        success:     ['Aksi berhasil dilakukan!', 'success'],
    };
    if (msg) {
        if (msg === 'returned_fine') {
            showToast('Kunci berhasil dikembalikan. Denda keterlambatan: Rp 10.000', 'warning');
        } else if (msgMap[msg]) {
            showToast(msgMap[msg][0], msgMap[msg][1]);
        }
        
        // Bersihkan param dari URL tanpa reload
        const url = new URL(window.location);
        url.searchParams.delete('msg');
        url.searchParams.delete('fine');
        window.history.replaceState({}, '', url);
    }
});


// Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (sidebar) {
        sidebar.classList.toggle('show');
    }
    if (backdrop) {
        backdrop.classList.toggle('show');
    }
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const hamburger = document.querySelector('.navbar-hamburger');
    if (!sidebar) return;

    if (window.innerWidth <= 768 && sidebar.classList.contains('show')) {
        const clickedInside = sidebar.contains(e.target) || 
                              (hamburger && hamburger.contains(e.target)) ||
                              (e.target === backdrop);
        if (!clickedInside) {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
        }
    }
});

// User menu dropdown toggle
document.addEventListener('DOMContentLoaded', function() {
    const userMenu = document.querySelector('.user-menu');
    if (!userMenu) return;
    const btn = userMenu.querySelector('.user-btn');
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        userMenu.classList.toggle('open');
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
    });

    // Close when clicking outside
    document.addEventListener('click', function(){
        if (userMenu.classList.contains('open')) {
            userMenu.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
});

// Close Sidebar on Link Click (Mobile)
document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                const sidebar = document.querySelector('.sidebar');
                const backdrop = document.querySelector('.sidebar-backdrop');
                if (sidebar) {
                    sidebar.classList.remove('show');
                }
                if (backdrop) {
                    backdrop.classList.remove('show');
                }
            }
        });
    });
});

// Reset sidebar on screen resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const sidebar = document.querySelector('.sidebar');
        const backdrop = document.querySelector('.sidebar-backdrop');
        if (sidebar) sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
    }
});


// Format Rupiah
function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

// Format Date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

// Format Time
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}

// Show Alert
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';

    document.body.appendChild(alertDiv);

    setTimeout(() => {
        alertDiv.style.animation = 'slideUp 0.3s ease-in-out forwards';
        setTimeout(() => {
            alertDiv.remove();
        }, 300);
    }, 3000);
}

// Confirm Delete
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

// Search Table
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    input.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();

            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}

// Export Table to CSV
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    let csv = [];

    // Get headers
    const headers = table.querySelectorAll('thead th');
    let headerRow = [];
    headers.forEach(header => {
        headerRow.push(header.textContent.trim());
    });
    csv.push(headerRow.join(','));

    // Get rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let rowData = [];
        cells.forEach(cell => {
            rowData.push('"' + cell.textContent.trim() + '"');
        });
        csv.push(rowData.join(','));
    });

    // Download
    downloadCSV(csv.join('\n'), filename);
}

// Download CSV
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.download = filename + '.csv';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Export Table to PDF (print based HTML/CSS)
function exportTableToPDF(tableId, filename) {
    printTable(tableId);
}

// Print Table
function printTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    // Clone table to prevent original modifications
    const tableClone = table.cloneNode(true);
    
    // Remove action columns if they exist (usually the last column in tables)
    const actionHeaders = tableClone.querySelectorAll('thead th');
    if (actionHeaders.length > 0) {
        const lastHeader = actionHeaders[actionHeaders.length - 1];
        if (lastHeader && (lastHeader.textContent.toLowerCase().includes('aksi') || lastHeader.textContent.toLowerCase().includes('action'))) {
            tableClone.querySelectorAll('tr').forEach(row => {
                if (row.lastElementChild) {
                    row.removeChild(row.lastElementChild);
                }
            });
        }
    }

    const win = window.open('', '', 'height=700,width=1000');
    win.document.write('<html><head><title>KeyTrack UNUGHA - Laporan</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('<style>');
    win.document.write('body { font-family: "Inter", sans-serif; color: #1e293b; padding: 40px; background: white; }');
    win.document.write('.print-header { display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #16a34a; padding-bottom: 20px; margin-bottom: 30px; }');
    win.document.write('.print-header h2 { font-weight: 700; color: #16a34a; margin: 0; }');
    win.document.write('.print-header p { font-size: 13px; color: #64748b; margin: 0; }');
    win.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    win.document.write('th { background-color: #16a34a !important; color: white !important; font-weight: 600; padding: 12px; font-size: 13px; text-transform: uppercase; text-align: left; border: 1px solid #e2e8f0; }');
    win.document.write('td { padding: 12px; font-size: 13px; border: 1px solid #e2e8f0; }');
    win.document.write('tr:nth-child(even) { background-color: #f8fafc; }');
    win.document.write('.status-pill { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }');
    win.document.write('.status-success { background: rgba(16,185,129,0.12) !important; color: #10b981 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
    win.document.write('.status-danger  { background: rgba(239,68,68,0.12) !important;  color: #ef4444 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
    win.document.write('.status-warning { background: rgba(245,158,11,0.12) !important; color: #f59e0b !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
    win.document.write('.status-info    { background: rgba(59,130,246,0.12) !important; color: #3b82f6 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
    win.document.write('.print-footer { margin-top: 50px; text-align: right; font-size: 12px; color: #64748b; }');
    win.document.write('</style>');
    win.document.write('</head><body>');
    
    // Header report info
    win.document.write('<div class="print-header">');
    win.document.write('<div>');
    win.document.write('<h2>KEYTRACK UNUGHA</h2>');
    win.document.write('<p>Sistem Administrasi Peminjaman Kunci Ruangan</p>');
    win.document.write('</div>');
    win.document.write('<div style="text-align: right;">');
    win.document.write('<p><strong>Laporan Resmi Kerja</strong></p>');
    win.document.write('<p>Tanggal Cetak: ' + new Date().toLocaleDateString("id-ID") + '</p>');
    win.document.write('</div>');
    win.document.write('</div>');
    
    // Table markup
    win.document.write(tableClone.outerHTML);
    
    // Footer signature spaces
    win.document.write('<div class="print-footer">');
    win.document.write('<p>Petugas Administrasi KeyTrack UNUGHA</p>');
    win.document.write('<br><br><br>');
    win.document.write('<p>_________________________</p>');
    win.document.write('</div>');
    
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}

// Format Phone Number
function formatPhoneNumber(phoneNumber) {
    const cleaned = ('' + phoneNumber).replace(/\D/g, '');
    const match = cleaned.match(/^(\d{3})(\d{3})(\d{4})$/);
    if (match) {
        return '(' + match[1] + ') ' + match[2] + '-' + match[3];
    }
    return phoneNumber;
}

// Validate Email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Check if value is empty
function isEmpty(value) {
    return value === null || value === undefined || value.trim() === '';
}

// Digital Clock
function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    const clockElement = document.getElementById('digital-clock');
    if (clockElement) {
        clockElement.textContent = `${hours}:${minutes}:${seconds}`;
    }
}

// Start Digital Clock
setInterval(updateClock, 1000);
updateClock();

// Handle responsiveness
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.remove('show');
        }
    }
});
