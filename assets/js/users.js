/**
 * ========================================
 * DATA TABLES JAVASCRIPT
 * ========================================
 * File untuk fungsi-fungsi tabel data
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize table functions
    initTableFunctions();
});

function initTableFunctions() {
    // Search functionality
    const searchInputs = document.querySelectorAll('[data-search]');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const tableId = this.getAttribute('data-search');
            filterTable(tableId, this.value);
        });
    });

    // Modal functionality
    initModals();
}

// ====================================
// TABLE FILTERING
// ====================================

function filterTable(tableId, searchTerm) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    const term = searchTerm.toLowerCase();

    for (let i = 0; i < rows.length; i++) {
        const text = rows[i].textContent.toLowerCase();
        rows[i].style.display = text.includes(term) ? '' : 'none';
    }
}

// ====================================
// MODAL FUNCTIONS
// ====================================

function initModals() {
    const modals = document.querySelectorAll('[data-modal]');
    const closeButtons = document.querySelectorAll('[data-modal-close]');

    closeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('[data-modal]');
            closeModal(modal);
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target.hasAttribute('data-modal')) {
            closeModal(event.target);
        }
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        modal.style.display = 'flex';
    }
}

function closeModal(modal) {
    if (modal) {
        modal.classList.remove('show');
        modal.style.display = 'none';
    }
}

// ====================================
// FORM FUNCTIONS
// ====================================

function saveData(formId, action = 'add') {
    const form = document.getElementById(formId);
    if (!form) return;

    // Validate form
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    // Get form data
    const formData = new FormData(form);
    formData.append('action', action);

    // Determine API endpoint based on form
    let endpoint = '../api/handle_users.php';
    if (formId.includes('ruangan')) {
        endpoint = '../api/handle_ruangan.php';
    } else if (formId.includes('kunci')) {
        endpoint = '../api/handle_kunci.php';
    }

    // Send to server
    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert('success', '<i class="fas fa-check-circle"></i> ' + data.message);
            
            // Close modal
            const modal = form.closest('[data-modal]');
            if (modal) {
                closeModal(modal);
            }
            
            // Reload page after 1 second
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('danger', '<i class="fas fa-exclamation-circle"></i> ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan saat menyimpan data');
    });
}

function deleteData(id, name = 'data', type = 'user') {
    if (!confirm(`Apakah Anda yakin ingin menghapus ${name} ini?`)) {
        return;
    }

    // Determine API endpoint
    let endpoint = '../api/handle_users.php';
    let param = 'user_id';
    
    if (type === 'ruangan') {
        endpoint = '../api/handle_ruangan.php';
        param = 'ruangan_id';
    } else if (type === 'kunci') {
        endpoint = '../api/handle_kunci.php';
        param = 'kunci_id';
    }

    // Send delete request
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append(param, id);

    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert('success', '<i class="fas fa-check-circle"></i> ' + data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('danger', '<i class="fas fa-exclamation-circle"></i> ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan saat menghapus data');
    });
}

// ====================================
// EXPORT FUNCTIONS
// ====================================

function exportToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];

    // Get headers
    const headers = table.querySelectorAll('thead th');
    let headerRow = [];
    headers.forEach(header => {
        headerRow.push('"' + header.textContent.trim() + '"');
    });
    csv.push(headerRow.join(','));

    // Get rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let rowData = [];
        cells.forEach((cell, index) => {
            // Skip action column
            if (index < cells.length - 1) {
                rowData.push('"' + cell.textContent.trim() + '"');
            }
        });
        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    // Download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function printTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const win = window.open('', '', 'height=600,width=1200');
    win.document.write('<html><head><title>Print</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('<style>');
    win.document.write('body { font-family: Arial, sans-serif; padding: 20px; }');
    win.document.write('table { border-collapse: collapse; width: 100%; }');
    win.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    win.document.write('th { background-color: #14532D; color: white; }');
    win.document.write('</style>');
    win.document.write('</head><body>');
    win.document.write(table.outerHTML);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}

// ====================================
// PAGINATION
// ====================================

function goToPage(page, totalPages) {
    if (page > 0 && page <= totalPages) {
        console.log('Going to page:', page);
        // Here you would load the page
    }
}
