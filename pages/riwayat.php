<?php
/**
 * ========================================
 * HALAMAN RIWAYAT - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Riwayat';

require_once('../includes/session.php');
require_once('../config/koneksi.php');

// Filter parameters
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$filter_date_to   = isset($_GET['date_to'])   ? $_GET['date_to']   : '';

// Build query
$where = [];
if ($filter_status)    $where[] = "p.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
if ($filter_date_from) $where[] = "DATE(p.tanggal_pinjam) >= '" . mysqli_real_escape_string($conn, $filter_date_from) . "'";
if ($filter_date_to)   $where[] = "DATE(p.tanggal_pinjam) <= '" . mysqli_real_escape_string($conn, $filter_date_to) . "'";
$where_sql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$history = mysqli_query($conn, "SELECT p.*, k.kode_kunci, k.nama_kunci, r.nama_ruangan, pg.tanggal_pengembalian 
                                FROM peminjaman p 
                                JOIN kunci k ON p.kunci_id = k.kunci_id 
                                JOIN ruangan r ON p.ruangan_id = r.ruangan_id 
                                LEFT JOIN pengembalian pg ON p.peminjaman_id = pg.peminjaman_id
                                $where_sql
                                ORDER BY p.tanggal_pinjam DESC");

$total_rows = mysqli_num_rows($history);

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-history"></i> Riwayat Peminjaman</h1>
                <p>Catatan lengkap semua transaksi peminjaman dan pengembalian kunci</p>
            </div>

            <!-- Filter Card -->
            <div class="table-card" style="margin-bottom: 20px;">
                <form method="GET" style="padding: 20px 24px;">
                    <div class="filter-grid-row">
                        <div class="form-group" style="margin: 0;">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Semua Status --</option>
                                <option value="Aktif"        <?php echo $filter_status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Dikembalikan" <?php echo $filter_status == 'Dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
                                <option value="Terlambat"    <?php echo $filter_status == 'Terlambat' ? 'selected' : ''; ?>>Terlambat</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label>Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control" value="<?php echo $filter_date_from; ?>">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label>Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control" value="<?php echo $filter_date_to; ?>">
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-primary" style="width: auto; padding: 10px 20px; height: 42px;">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="riwayat.php" class="btn-icon" title="Reset Filter" style="height: 42px; width: 42px; border-radius: 10px;">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <div>
                        <h3>Riwayat Peminjaman &amp; Pengembalian</h3>
                        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
                            Menampilkan <?php echo $total_rows; ?> transaksi
                            <?php if($filter_status || $filter_date_from || $filter_date_to): ?>
                                <span style="color: var(--primary); font-weight: 600;">(Difilter)</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button class="btn-icon" title="Print Laporan" onclick="window.print()">
                            <i class="fas fa-print"></i>
                        </button>
                        <button class="btn-icon" title="Export CSV" onclick="exportExcel()">
                            <i class="fas fa-file-excel"></i>
                        </button>
                    </div>
                </div>

                <!-- Search bar within table -->
                <div style="padding: 14px 24px; border-bottom: 1px solid var(--border);">
                    <input type="text" id="riwayatSearch" class="form-control" 
                           placeholder="🔍 Cari nama peminjam, kunci, atau ruangan..."
                           onkeyup="filterRiwayat()"
                           style="max-width: 400px;">
                </div>

                <div class="table-responsive">
                    <table id="riwayatTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tgl Pinjam</th>
                                <th>Peminjam</th>
                                <th>Kunci / Ruangan</th>
                                <th>Batas Kembali</th>
                                <th>Tgl Dikembalikan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="riwayattbody">
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($history)): 
                                $is_late = $row['status'] == 'Aktif' && strtotime($row['batas_pengembalian']) < time();
                            ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 12px;"><?php echo $no++; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?><br>
                                    <small style="color: var(--text-muted);"><?php echo date('H:i', strtotime($row['tanggal_pinjam'])); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nama_peminjam']); ?></strong><br>
                                    <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['nim_nip']); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['kode_kunci']); ?></strong><br>
                                    <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['nama_ruangan']); ?></small>
                                </td>
                                <td style="color: <?php echo $is_late ? '#ef4444' : 'inherit'; ?>;">
                                    <?php echo date('d/m/Y H:i', strtotime($row['batas_pengembalian'])); ?>
                                    <?php if($is_late): ?><br><small style="font-weight:700; color:#ef4444;">TERLAMBAT</small><?php endif; ?>
                                </td>
                                <td>
                                    <?php echo ($row['tanggal_pengembalian']) ? date('d/m/Y H:i', strtotime($row['tanggal_pengembalian'])) : '<span style="color: var(--text-muted);">—</span>'; ?>
                                </td>
                                <td>
                                    <span class="status-pill <?php 
                                        echo $row['status'] == 'Dikembalikan' ? 'status-success' : ($is_late ? 'status-danger' : 'status-warning'); 
                                    ?>">
                                        <?php echo $row['status'] == 'Aktif' && $is_late ? 'Terlambat' : htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($total_rows == 0): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                    <i class="fas fa-inbox" style="font-size: 36px; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                    Tidak ada riwayat transaksi<?php echo ($filter_status || $filter_date_from) ? ' untuk filter yang dipilih' : ''; ?>.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- end content-wrapper -->
    </main>
</div><!-- end sidebar-layout -->

<script>
function exportExcel() {
    exportTableToCSV('riwayatTable', 'riwayat-peminjaman-' + new Date().toISOString().slice(0,10));
}

function filterRiwayat() {
    const input = document.getElementById('riwayatSearch').value.toLowerCase();
    const rows  = document.querySelectorAll('#riwayattbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>

<?php include '../includes/footer.php'; ?>
