/**
 * ========================================
 * DASHBOARD JAVASCRIPT
 * ========================================
 * File untuk fungsi-fungsi dashboard
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Charts
    initCharts();
    
    // Initialize Calendar
    initCalendar();
    
    // Start Digital Clock
    updateClock();
});

// ====================================
// CHART.JS CONFIGURATIONS
// ====================================

function initCharts() {
    // Monthly Borrowing Chart
    initMonthlyBorrowingChart();
    
    // Key Status Pie Chart
    initKeyStatusChart();
}

function initMonthlyBorrowingChart() {
    const ctx = document.getElementById('monthlyBorrowingChart');
    
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Peminjaman Bulanan',
                    data: [12, 19, 3, 5, 2, 3, 7, 15, 10, 8, 12, 18],
                    borderColor: '#14532D',
                    backgroundColor: 'rgba(20, 83, 45, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#14532D',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 12
                            },
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    filler: {
                        propagate: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 11
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    }
}

function initKeyStatusChart() {
    const ctx = document.getElementById('keyStatusChart');
    
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Tersedia', 'Dipinjam', 'Rusak'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: [
                        '#28A745',
                        '#FFC107',
                        '#DC3545'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'right',
                        labels: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 12
                            },
                            usePointStyle: true,
                            padding: 15
                        }
                    }
                }
            }
        });
    }
}

// ====================================
// CALENDAR FUNCTIONS
// ====================================

let currentDate = new Date();

function initCalendar() {
    renderCalendar();
}

function renderCalendar() {
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    const monthYearElement = document.querySelector('.calendar-month-year');
    if (monthYearElement) {
        monthYearElement.textContent = monthNames[currentDate.getMonth()] + ' ' + currentDate.getFullYear();
    }

    const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1).getDay();
    const lastDay = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0).getDate();
    const prevLastDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 0).getDate();

    const calendarDays = document.querySelector('.calendar-days');
    if (calendarDays) {
        calendarDays.innerHTML = '';

        // Previous month days
        for (let x = firstDay; x > 0; x--) {
            const dayDiv = document.createElement('div');
            dayDiv.textContent = prevLastDay - x + 1;
            dayDiv.classList.add('other-month');
            calendarDays.appendChild(dayDiv);
        }

        // Current month days
        for (let date = 1; date <= lastDay; date++) {
            const dayDiv = document.createElement('div');
            dayDiv.textContent = date;
            
            // Highlight today
            if (date === new Date().getDate() && 
                currentDate.getMonth() === new Date().getMonth() && 
                currentDate.getFullYear() === new Date().getFullYear()) {
                dayDiv.classList.add('today');
            }
            
            calendarDays.appendChild(dayDiv);
        }

        // Next month days
        const totalCells = calendarDays.children.length;
        const remainingCells = 42 - totalCells;
        for (let date = 1; date <= remainingCells; date++) {
            const dayDiv = document.createElement('div');
            dayDiv.textContent = date;
            dayDiv.classList.add('other-month');
            calendarDays.appendChild(dayDiv);
        }
    }
}

function prevMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
}

// ====================================
// DIGITAL CLOCK
// ====================================

function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    const clockElement = document.getElementById('digital-clock');
    if (clockElement) {
        clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        setTimeout(updateClock, 1000);
    }
}
