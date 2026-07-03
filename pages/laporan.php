<?php
/**
 * ========================================
 * LAPORAN PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Laporan';
$page_css = 'laporan.css';
$page_js = 'laporan.js';

require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

// Parse filter dates
$start_date = isset($_GET['start_date']) ? escape($_GET['start_date'], $conn) : '2024-01-01';
$end_date = isset($_GET['end_date']) ? escape($_GET['end_date'], $conn) : date('Y-m-d');
$report_type = isset($_GET['report_type']) ? escape($_GET['report_type'], $conn) : 'peminjaman';

// 1. Total Transaksi
$q_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'");
$total_transaksi = mysqli_fetch_assoc($q_transaksi)['total'];

// 2. Dikembalikan Tepat Waktu
$q_tepat = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM peminjaman p 
    JOIN pengembalian pg ON p.peminjaman_id = pg.peminjaman_id 
    WHERE p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59' 
      AND pg.tanggal_pengembalian <= p.batas_pengembalian
");
$dikembalikan_tepat = mysqli_fetch_assoc($q_tepat)['total'];

// 3. Terlambat
$q_lambat = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM peminjaman p 
    LEFT JOIN pengembalian pg ON p.peminjaman_id = pg.peminjaman_id 
    WHERE p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59' 
      AND (
        p.status = 'Terlambat' 
        OR (p.status = 'Aktif' AND p.batas_pengembalian < NOW())
        OR (p.status = 'Dikembalikan' AND pg.tanggal_pengembalian > p.batas_pengembalian)
      )
");
$total_terlambat = mysqli_fetch_assoc($q_lambat)['total'];

// 4. Total Denda
$q_denda = mysqli_query($conn, "
    SELECT SUM(pg.denda) as total FROM pengembalian pg 
    JOIN peminjaman p ON pg.peminjaman_id = p.peminjaman_id 
    WHERE p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
");
$total_denda_val = mysqli_fetch_assoc($q_denda)['total'];
$total_denda = $total_denda_val ? $total_denda_val : 0;

// Total Denda Lunas
$q_denda_lunas = mysqli_query($conn, "
    SELECT SUM(pg.denda) as total FROM pengembalian pg 
    JOIN peminjaman p ON pg.peminjaman_id = p.peminjaman_id 
    WHERE pg.status_denda = 'Lunas' AND p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
");
$total_denda_lunas_val = mysqli_fetch_assoc($q_denda_lunas)['total'];
$total_denda_lunas = $total_denda_lunas_val ? $total_denda_lunas_val : 0;

// Total Denda Belum Lunas
$q_denda_belum = mysqli_query($conn, "
    SELECT SUM(pg.denda) as total FROM pengembalian pg 
    JOIN peminjaman p ON pg.peminjaman_id = p.peminjaman_id 
    WHERE pg.status_denda = 'Belum Lunas' AND p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
");
$total_denda_belum_val = mysqli_fetch_assoc($q_denda_belum)['total'];
$total_denda_belum = $total_denda_belum_val ? $total_denda_belum_val : 0;

// Query dynamic table data berdasarkan tipe laporan
if ($report_type == 'pengembalian') {
    $query_laporan = "
        SELECT p.nama_peminjam, p.nim_nip, p.tanggal_pinjam, pg.*, k.kode_kunci, k.nama_kunci 
        FROM pengembalian pg 
        JOIN peminjaman p ON pg.peminjaman_id = p.peminjaman_id 
        JOIN kunci k ON pg.kunci_id = k.kunci_id 
        WHERE pg.tanggal_pengembalian BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59' 
        ORDER BY pg.tanggal_pengembalian DESC
    ";
} elseif ($report_type == 'denda') {
    $query_laporan = "
        SELECT p.nama_peminjam, p.nim_nip, p.batas_pengembalian, pg.*, k.kode_kunci 
        FROM pengembalian pg 
        JOIN peminjaman p ON pg.peminjaman_id = p.peminjaman_id 
        JOIN kunci k ON pg.kunci_id = k.kunci_id 
        WHERE pg.denda > 0 AND pg.tanggal_pengembalian BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59' 
        ORDER BY pg.tanggal_pengembalian DESC
    ";
} elseif ($report_type == 'kerusakan') {
    $query_laporan = "
        SELECT k.*, r.nama_ruangan 
        FROM kunci k 
        JOIN ruangan r ON k.ruangan_id = r.ruangan_id 
        WHERE k.status = 'Rusak' OR k.kondisi = 'Rusak'
        ORDER BY k.updated_at DESC
    ";
} else { // default: peminjaman
    $query_laporan = "
        SELECT p.*, k.kode_kunci, k.nama_kunci, r.nama_ruangan 
        FROM peminjaman p 
        JOIN kunci k ON p.kunci_id = k.kunci_id 
        JOIN ruangan r ON p.ruangan_id = r.ruangan_id 
        WHERE p.tanggal_pinjam BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59' 
        ORDER BY p.tanggal_pinjam DESC
    ";
}
$result_laporan = mysqli_query($conn, $query_laporan);

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-file-pdf"></i> Laporan</h1>
                <p>Buat dan lihat laporan peminjaman kunci</p>
            </div>

            <!-- Report Summary -->
            <div class="report-summary">
                <?php if ($report_type == 'denda'): ?>
                    <div class="summary-box" style="border-left: 4px solid var(--primary);">
                        <h6><i class="fas fa-money-bill-wave" style="color: var(--primary);"></i> Total Akumulasi Denda</h6>
                        <div class="summary-value">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></div>
                    </div>
                    <div class="summary-box" style="border-left: 4px solid #10b981;">
                        <h6><i class="fas fa-coins" style="color: #10b981;"></i> Denda Lunas (Cash)</h6>
                        <div class="summary-value" style="color:#10b981;">Rp <?php echo number_format($total_denda_lunas, 0, ',', '.'); ?></div>
                    </div>
                    <div class="summary-box" style="border-left: 4px solid #ef4444;">
                        <h6><i class="fas fa-hand-holding-usd" style="color: #ef4444;"></i> Denda Belum Lunas</h6>
                        <div class="summary-value" style="color:#ef4444;">Rp <?php echo number_format($total_denda_belum, 0, ',', '.'); ?></div>
                    </div>
                    <div class="summary-box">
                        <h6><i class="fas fa-exclamation-triangle"></i> Kasus Terlambat</h6>
                        <div class="summary-value"><?php echo number_format($total_terlambat); ?></div>
                    </div>
                <?php else: ?>
                    <div class="summary-box">
                        <h6><i class="fas fa-exchange-alt"></i> Total Transaksi</h6>
                        <div class="summary-value"><?php echo number_format($total_transaksi); ?></div>
                    </div>
                    <div class="summary-box">
                        <h6><i class="fas fa-check-circle"></i> Dikembalikan Tepat Waktu</h6>
                        <div class="summary-value"><?php echo number_format($dikembalikan_tepat); ?></div>
                    </div>
                    <div class="summary-box">
                        <h6><i class="fas fa-exclamation-circle"></i> Terlambat / Berjalan</h6>
                        <div class="summary-value"><?php echo number_format($total_terlambat); ?></div>
                    </div>
                    <div class="summary-box">
                        <h6><i class="fas fa-money-bill"></i> Total Denda</h6>
                        <div class="summary-value">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form id="filterForm" method="GET" action="" class="filter-grid">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" value="<?php echo $start_date; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="end_date" value="<?php echo $end_date; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tipe Laporan</label>
                        <select class="form-select" name="report_type">
                            <option value="peminjaman" <?php echo $report_type == 'peminjaman' ? 'selected' : ''; ?>>Peminjaman</option>
                            <option value="pengembalian" <?php echo $report_type == 'pengembalian' ? 'selected' : ''; ?>>Pengembalian</option>
                            <option value="denda" <?php echo $report_type == 'denda' ? 'selected' : ''; ?>>Denda</option>
                            <option value="kerusakan" <?php echo $report_type == 'kerusakan' ? 'selected' : ''; ?>>Kerusakan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Generate Laporan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Export Options -->
            <div class="export-buttons" style="margin-bottom: 25px;">
                <button class="btn btn-info btn-sm text-white" onclick="exportTableToCSV('laporanTable', 'laporan-peminjaman-<?php echo $start_date; ?>-to-<?php echo $end_date; ?>')">
                    <i class="fas fa-file-csv"></i> Export CSV
                </button>
                <button class="btn btn-secondary btn-sm" onclick="printTable('laporanTable')">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-secondary btn-sm" onclick="exportTableToPDF('laporanTable', 'laporan-peminjaman')">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
            </div>

            <!-- Data Table -->
            <div class="data-table">
                <div class="data-table-content">
                    <table id="laporanTable">
                        <thead>
                            <?php if ($report_type == 'pengembalian'): ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Kunci</th>
                                    <th>Peminjam</th>
                                    <th>Kondisi</th>
                                    <th>Catatan</th>
                                </tr>
                            <?php elseif ($report_type == 'denda'): ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Tgl Kembali</th>
                                    <th>Kode Kunci</th>
                                    <th>Peminjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Denda</th>
                                    <th>Status Pembayaran</th>
                                    <th class="no-print">Aksi</th>
                                </tr>
                            <?php elseif ($report_type == 'kerusakan'): ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Kunci</th>
                                    <th>Nama Kunci</th>
                                    <th>Ruangan</th>
                                    <th>Status Kunci</th>
                                </tr>
                            <?php else: // peminjaman ?>
                                <tr>
                                    <th>No.</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Kode Kunci</th>
                                    <th>Nama Kunci</th>
                                    <th>Peminjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result_laporan) > 0):
                                $no = 1;
                                while($row = mysqli_fetch_assoc($result_laporan)): 
                            ?>
                                <?php if ($report_type == 'pengembalian'): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pengembalian'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['kode_kunci'] . ' - ' . $row['nama_kunci']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_peminjam'] . ' (' . $row['nim_nip'] . ')'); ?></td>
                                        <td>
                                            <span class="status-pill <?php echo $row['kondisi'] == 'Baik' ? 'status-success' : 'status-danger'; ?>">
                                                <?php echo $row['kondisi']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['catatan'] ? $row['catatan'] : '-'); ?></td>
                                    </tr>
                                <?php elseif ($report_type == 'denda'): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pengembalian'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['kode_kunci']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_peminjam'] . ' (' . $row['nim_nip'] . ')'); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['batas_pengembalian'])); ?></td>
                                        <td style="color: #ef4444; font-weight: 600;">Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="status-pill <?php echo $row['status_denda'] == 'Lunas' ? 'status-success' : 'status-danger'; ?>" style="font-size: 11px; padding: 4px 10px; font-weight: 700;">
                                                <?php echo htmlspecialchars($row['status_denda']); ?>
                                            </span>
                                        </td>
                                        <td class="no-print">
                                            <?php if ($_SESSION['role'] === 'Admin' && $row['status_denda'] === 'Belum Lunas'): ?>
                                                <button class="btn btn-sm btn-success" 
                                                        style="background: #10b981; color: white; border: none; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;"
                                                        onclick="confirmPayFine(<?php echo $row['pengembalian_id']; ?>, '<?php echo addslashes(htmlspecialchars($row['nama_peminjam'])); ?>', '<?php echo number_format($row['denda'], 0, ',', '.'); ?>')">
                                                    <i class="fas fa-money-bill-wave"></i> Bayar Cash
                                                </button>
                                            <?php elseif ($row['status_denda'] === 'Lunas'): ?>
                                                <span style="color: #10b981; font-size: 12px; font-weight: 700;"><i class="fas fa-check-double"></i> Terbayar (Cash)</span>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted); font-size: 11px;">Menunggu Pembayaran</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php elseif ($report_type == 'kerusakan'): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['kode_kunci']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama_kunci']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_ruangan']); ?></td>
                                        <td>
                                            <span class="status-pill status-danger">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php else: // peminjaman ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['kode_kunci']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama_kunci']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_peminjam'] . ' (' . $row['nim_nip'] . ')'); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['batas_pengembalian'])); ?></td>
                                        <td>
                                            <span class="status-pill <?php 
                                                echo $row['status'] == 'Dikembalikan' ? 'status-success' : ($row['status'] == 'Aktif' ? 'status-warning' : 'status-danger'); 
                                            ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                                <tr>
                                    <td colspan="<?php echo $report_type == 'kerusakan' ? 5 : ($report_type == 'denda' ? 8 : 7); ?>" class="text-center py-4 text-muted">Tidak ada transaksi ditemukan untuk filter ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function confirmPayFine(id, nama, denda) {
    if (confirm(`Apakah Anda yakin ingin memverifikasi pembayaran denda sebesar Rp ${denda} secara TUNAI (Cash) untuk peminjam "${nama}"?`)) {
        window.location.href = `../api/pengembalian_action.php?act=pay_fine&id=${id}`;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
