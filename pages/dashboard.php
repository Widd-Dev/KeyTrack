<?php
/**
 * ========================================
 * DASHBOARD PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Dashboard';

require_once('../includes/session.php');
require_once('../config/koneksi.php');

// Fetch Live Stats
$total_kunci = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kunci"))['total'];
$dipinjam    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kunci WHERE status = 'Dipinjam'"))['total'];
$tersedia    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kunci WHERE status = 'Tersedia'"))['total'];
$terlambat   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Aktif' AND batas_pengembalian < NOW()"))['total'];

// Recent Activity (7 transaksi terbaru)
$recent = mysqli_query($conn, "SELECT p.*, k.kode_kunci, k.nama_kunci, r.nama_ruangan 
                                FROM peminjaman p 
                                JOIN kunci k ON p.kunci_id = k.kunci_id 
                                JOIN ruangan r ON p.ruangan_id = r.ruangan_id 
                                ORDER BY p.tanggal_pinjam DESC LIMIT 7");

// Today's summary
$today_borrow  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE DATE(tanggal_pinjam) = CURDATE()"))['total'];
$today_return  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengembalian WHERE DATE(tanggal_pengembalian) = CURDATE()"))['total'];

// Denda Cash Balances for Admin
$denda_lunas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as total FROM pengembalian WHERE status_denda = 'Lunas'"))['total'] ?? 0;
$denda_belum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as total FROM pengembalian WHERE status_denda = 'Belum Lunas'"))['total'] ?? 0;

// ALL 12 Months for chart (Januari - Desember of current year)
$current_year = date('Y');
$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$counts = [];
for ($m = 1; $m <= 12; $m++) {
    $m_padded = str_pad($m, 2, '0', STR_PAD_LEFT);
    $counts[] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE MONTH(tanggal_pinjam) = '$m_padded' AND YEAR(tanggal_pinjam) = '$current_year'"))['total'];
}

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <!-- Cool Premium Welcome Glass-Header -->
            <div class="page-header" style="background: linear-gradient(135deg, var(--primary-dark), #15803d); padding: 32px 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(22, 163, 74, 0.15); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-bottom: 24px; position: relative; overflow: hidden;">
                <!-- Decorative background elements -->
                <div style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; right: -50px; top: -50px; pointer-events: none;"></div>
                <div style="position: absolute; width: 150px; height: 150px; background: rgba(255,255,255,0.03); border-radius: 50%; right: 150px; bottom: -30px; pointer-events: none;"></div>
                
                <div style="z-index: 1;">
                    <span style="background: rgba(255,255,255,0.2); color: white; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 12px; backdrop-filter: blur(4px);">
                        Dashboard Sistem
                    </span>
                    <h1 style="margin: 0 0 6px; font-size: 26px; font-weight: 800; color: white;">
                        Selamat <?php 
                            $hour = (int)date('H');
                            echo $hour < 12 ? 'Pagi' : ($hour < 15 ? 'Siang' : ($hour < 18 ? 'Sore' : 'Malam'));
                        ?>, <?php echo htmlspecialchars(explode(' ', $_SESSION['nama'])[0]); ?>!
                    </h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.85); font-size: 13px; font-weight: 500;">
                        <i class="far fa-calendar-alt"></i> Hari ini: <?php echo formatDate(date('Y-m-d')); ?>
                    </p>
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap; z-index: 1;">
                    <div style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.15); padding: 12px 20px; border-radius: 14px; text-align: center; backdrop-filter: blur(4px);">
                        <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.75); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Pinjam Hari Ini</p>
                        <p style="margin: 4px 0 0; font-size: 22px; font-weight: 800; color: white;"><?php echo $today_borrow; ?></p>
                    </div>
                    <div style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.15); padding: 12px 20px; border-radius: 14px; text-align: center; backdrop-filter: blur(4px);">
                        <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.75); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Kembali Hari Ini</p>
                        <p style="margin: 4px 0 0; font-size: 22px; font-weight: 800; color: white;"><?php echo $today_return; ?></p>
                    </div>
                </div>
            </div>

            <!-- Admin Cash Wallet Bar -->
            <?php if ($_SESSION['role'] === 'Admin'): ?>
            <div style="background: white; padding: 22px 26px; border-radius: 16px; margin-bottom: 24px; box-shadow: var(--shadow); border-left: 5px solid #10b981; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 52px; height: 52px; background: #ecfdf5; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 24px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-main);">Kelola Kas Denda (Penerimaan Tunai)</h4>
                        <p style="margin: 2px 0 0; font-size: 12px; color: var(--text-muted);">Pembayaran denda tunai (cash) manual tercatat di sistem admin.</p>
                    </div>
                </div>
                <div style="display: flex; gap: 24px; align-items: center; flex-wrap: wrap;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; letter-spacing: 0.5px;">Kas Tunai (Lunas)</span>
                        <strong style="font-size: 18px; color: #10b981; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-coins"></i> Rp <?php echo number_format($denda_lunas, 0, ',', '.'); ?>
                        </strong>
                    </div>
                    <div style="border-left: 1.5px solid var(--border); height: 35px;"></div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; letter-spacing: 0.5px;">Belum Terbayar</span>
                        <strong style="font-size: 18px; color: #ef4444; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-hand-holding-usd"></i> Rp <?php echo number_format($denda_belum, 0, ',', '.'); ?>
                        </strong>
                    </div>
                    <a href="laporan.php?report_type=denda" class="btn-primary" style="padding: 10px 18px; font-size: 12px; font-weight: 700; border-radius: 10px !important;">
                        <i class="fas fa-receipt"></i> Detail Denda
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stats Grid -->
            <div class="stat-grid">
                <div class="stat-card">
                    <div>
                        <p class="title">Total Kunci</p>
                        <h2 class="value"><?php echo $total_kunci; ?></h2>
                        <p class="trend" style="color: var(--text-muted);"><i class="fas fa-database"></i> Terdaftar</p>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-key"></i></div>
                </div>

                <div class="stat-card">
                    <div>
                        <p class="title">Tersedia</p>
                        <h2 class="value"><?php echo $tersedia; ?></h2>
                        <p class="trend trend-up"><i class="fas fa-check-circle"></i> Bisa Dipinjam</p>
                    </div>
                    <div class="stat-icon-wrapper" style="background: #ecfdf5; color: #10b981;"><i class="fas fa-check-circle"></i></div>
                </div>

                <div class="stat-card featured">
                    <div>
                        <p class="title">Sedang Dipinjam</p>
                        <h2 class="value"><?php echo $dipinjam; ?></h2>
                        <p class="trend" style="color: rgba(255,255,255,0.75);"><i class="far fa-clock"></i> Aktif</p>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-user-clock"></i></div>
                </div>

                <div class="stat-card">
                    <div>
                        <p class="title">Terlambat</p>
                        <h2 class="value" style="<?php echo $terlambat > 0 ? 'color: #ef4444;' : ''; ?>"><?php echo $terlambat; ?></h2>
                        <p class="trend" style="color: <?php echo $terlambat > 0 ? '#ef4444' : 'var(--text-muted)'; ?>;">
                            <i class="fas fa-<?php echo $terlambat > 0 ? 'exclamation-triangle' : 'check'; ?>"></i>
                            <?php echo $terlambat > 0 ? 'Perlu Tindakan' : 'Semua Tepat Waktu'; ?>
                        </p>
                    </div>
                    <div class="stat-icon-wrapper" style="background: <?php echo $terlambat > 0 ? '#fef2f2; color:#ef4444' : 'var(--primary-light); color: var(--primary)'; ?>;">
                        <i class="fas fa-<?php echo $terlambat > 0 ? 'exclamation-circle' : 'shield-alt'; ?>"></i>
                    </div>
                </div>
            </div>

            <!-- Charts + Recent Activity Layout -->
            <div class="dashboard-grid">
                <!-- Bar Chart (All 12 Months) -->
                <div class="chart-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div>
                            <h3 style="margin: 0; font-size: 16px; font-weight: 700;">Statistik Peminjaman (12 Bulan)</h3>
                            <p style="margin: 2px 0 0; font-size: 11px; color: var(--text-muted);">Tahun <?php echo $current_year; ?></p>
                        </div>
                        <span style="font-size: 11px; background: #f0fdf4; color: var(--primary); padding: 4px 10px; border-radius: 8px; font-weight: 700;">Jan - Des</span>
                    </div>
                    <div style="height: 300px; position: relative; width: 100%; min-width: 0; overflow: hidden;">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div class="chart-card">
                    <h3 style="margin: 0 0 16px; font-size: 16px; font-weight: 700;">Distribusi Status</h3>
                    <div style="height: 200px; position: relative; margin-bottom: 16px; width: 100%; min-width: 0; overflow: hidden;">
                        <canvas id="donutChart"></canvas>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                                <span style="width: 10px; height: 10px; background: #16a34a; border-radius: 50%; display: inline-block;"></span> Tersedia
                            </span>
                            <strong style="font-size: 14px;"><?php echo $tersedia; ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                                <span style="width: 10px; height: 10px; background: #f59e0b; border-radius: 50%; display: inline-block;"></span> Dipinjam
                            </span>
                            <strong style="font-size: 14px;"><?php echo $dipinjam; ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                                <span style="width: 10px; height: 10px; background: #ef4444; border-radius: 50%; display: inline-block;"></span> Terlambat
                            </span>
                            <strong style="font-size: 14px;"><?php echo $terlambat; ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="table-card">
                <div class="table-header">
                    <div>
                        <h3>Aktivitas Terbaru</h3>
                        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">7 transaksi peminjaman terakhir</p>
                    </div>
                    <a href="riwayat.php" class="btn-icon" title="Lihat Semua" style="width: auto; padding: 0 16px; font-size: 13px; gap: 6px; border-radius: 10px;">
                        <i class="fas fa-list"></i> Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Kunci</th>
                                <th>Ruangan</th>
                                <th>Tgl Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($recent) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($recent)): 
                                    $is_late = $row['status'] == 'Aktif' && strtotime($row['batas_pengembalian']) < time();
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nama_peminjam']); ?></strong><br>
                                        <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['nim_nip']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['kode_kunci']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_ruangan']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?><br>
                                        <small style="color: var(--text-muted);"><?php echo date('H:i', strtotime($row['tanggal_pinjam'])); ?></small>
                                    </td>
                                    <td style="color: <?php echo $is_late ? '#ef4444' : 'inherit'; ?>;">
                                        <?php echo date('d M Y, H:i', strtotime($row['batas_pengembalian'])); ?>
                                        <?php if($is_late): ?><br><small style="font-weight:700; color: #ef4444;"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT!</small><?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-pill <?php 
                                            echo $row['status'] == 'Dikembalikan' ? 'status-success' : ($is_late ? 'status-danger' : 'status-warning'); 
                                        ?>">
                                            <?php echo $row['status'] == 'Aktif' && $is_late ? 'Terlambat' : $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                    <i class="fas fa-inbox" style="font-size: 32px; display: block; margin-bottom: 10px; opacity: 0.4;"></i>
                                    Belum ada aktivitas peminjaman.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- content-wrapper -->
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bar Chart - 12 Months
    const ctx = document.getElementById('mainChart').getContext('2d');
    
    // Create soft gradient for premium look
    const greenGradient = ctx.createLinearGradient(0, 0, 0, 300);
    greenGradient.addColorStop(0, 'rgba(22, 163, 74, 0.9)');
    greenGradient.addColorStop(1, 'rgba(34, 197, 94, 0.3)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Peminjaman Kunci',
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: greenGradient,
                borderColor: '#16a34a',
                borderWidth: 1.5,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    padding: 10,
                    callbacks: {
                        label: (ctx) => ` ${ctx.dataset.label}: ${ctx.raw} Kali`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { color: '#64748b', font: { size: 10, weight: '600' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 9, weight: '700' } }
                }
            }
        }
    });

    // Donut Chart
    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Dipinjam', 'Terlambat'],
            datasets: [{
                data: [<?php echo $tersedia; ?>, <?php echo $dipinjam; ?>, <?php echo $terlambat; ?>],
                backgroundColor: ['#16a34a', '#f59e0b', '#ef4444'],
                borderWidth: 0,
                cutout: '80%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.raw} Kunci`
                    }
                }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
