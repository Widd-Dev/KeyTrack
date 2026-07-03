/**
 * ========================================
 * PEMINJAMAN JAVASCRIPT
 * ========================================
 */

document.addEventListener('DOMContentLoaded', function() {
    initPeminjamanForm();
});

function initPeminjamanForm() {
    // Trigger fine calculation when date changes
    const returnDateInput = document.getElementById('batas_pengembalian');
    if (returnDateInput) {
        returnDateInput.addEventListener('change', function() {
            // Calculate and show fine here
        });
    }

    // Form submission
    const form = document.getElementById('peminjamanForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSubmit(this);
        });
    }
}

function handleSubmit(form) {
    const formData = new FormData(form);
    // Send to server
    console.log('Form submitted:', Object.fromEntries(formData));
    showAlert('success', 'Peminjaman berhasil dicatat!');
    form.reset();
}

function calculateFine(returnDate, actualReturnDate) {
    const return_date = new Date(returnDate);
    const actual_date = new Date(actualReturnDate);
    
    if (actual_date > return_date) {
        const timeDiff = actual_date - return_date;
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
        const finePerDay = 50000; // Rp 50.000 per hari
        return daysDiff * finePerDay;
    }
    return 0;
}
