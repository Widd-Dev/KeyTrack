<?php
/**
 * ========================================
 * HALAMAN PENGEMBALIAN - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Pengembalian';

require_once('../includes/session.php');
require_once('../config/koneksi.php');

$is_admin = ($_SESSION['role'] === 'Admin');

// Ambil data peminjaman yang masih AKTIF
$active_borrows = mysqli_query($conn, "SELECT p.*, k.kode_kunci, k.nama_kunci, r.nama_ruangan 
                                      FROM peminjaman p 
                                      JOIN kunci k ON p.kunci_id = k.kunci_id 
                                      JOIN ruangan r ON p.ruangan_id = r.ruangan_id 
                                      WHERE p.status = 'Aktif' 
                                      ORDER BY p.batas_pengembalian ASC");

$total_active = mysqli_num_rows($active_borrows);
$total_late   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Aktif' AND batas_pengembalian < NOW()"))['total'];

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-undo"></i> Pengembalian Kunci</h1>
                <p>Daftar kunci yang sedang aktif dipinjam.
                <?php if($is_admin): ?>
                    Klik "Kembalikan" untuk memproses pengembalian.
                <?php else: ?>
                    Hubungi Admin atau Petugas untuk memproses pengembalian.
                <?php endif; ?>
                </p>
            </div>

            <!-- Info Banner untuk Non-Admin -->
            <?php if(!$is_admin): ?>
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-left: 5px solid #3b82f6; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; gap: 14px; align-items: center;">
                <i class="fas fa-info-circle" style="color: #3b82f6; font-size: 22px; flex-shrink: 0;"></i>
                <div>
                    <p style="font-weight: 700; color: #1e40af; margin: 0 0 4px; font-size: 14px;">Informasi</p>
                    <p style="color: #1e3a8a; font-size: 13px; margin: 0; line-height: 1.6;">
                        Proses konfirmasi pengembalian kunci hanya dapat dilakukan oleh <strong>Admin / Petugas</strong>.
                        Silakan serahkan kunci kepada petugas piket yang berwenang untuk diproses.
                        <br>Denda keterlambatan: <strong>Rp 10.000</strong> per transaksi terlambat.
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Summary Cards -->
            <div class="stat-grid grid-3" style="margin-bottom: 24px; gap: 16px;">
                <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; background: #fff7ed; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #f59e0b; font-size: 20px;">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: var(--text-muted); margin: 0;">Total Dipinjam</p>
                        <h3 style="font-size: 24px; font-weight: 800; margin: 0;"><?php echo $total_active; ?></h3>
                    </div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #ef4444; font-size: 20px;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: var(--text-muted); margin: 0;">Terlambat</p>
                        <h3 style="font-size: 24px; font-weight: 800; margin: 0; color: <?php echo $total_late > 0 ? '#ef4444' : 'inherit'; ?>;"><?php echo $total_late; ?></h3>
                    </div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #ef4444; font-size: 20px;">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: var(--text-muted); margin: 0;">Denda Keterlambatan</p>
                        <h3 style="font-size: 18px; font-weight: 800; margin: 0; color: #ef4444;">Rp 10.000 / transaksi</h3>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <div>
                        <h3>Daftar Peminjaman Aktif</h3>
                        <p style="font-size: 13px; color: var(--text-muted); margin: 0;"><?php echo $total_active; ?> kunci sedang dipinjam</p>
                    </div>
                    <?php if($is_admin): ?>
                    <span style="background: #ecfdf5; color: #16a34a; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                        <i class="fas fa-shield-alt"></i> Mode Admin — Konfirmasi Aktif
                    </span>
                    <?php else: ?>
                    <span style="background: #eff6ff; color: #3b82f6; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                        <i class="fas fa-eye"></i> Mode Lihat Saja
                    </span>
                    <?php endif; ?>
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
                                <th style="text-align: right;">
                                    <?php echo $is_admin ? 'Aksi Pengembalian' : 'Keterangan'; ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($total_active > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($active_borrows)): 
                                    $is_late = strtotime($row['batas_pengembalian']) < time();
                                    // Denda flat Rp 10.000 jika terlambat
                                    $denda = $is_late ? 10000 : 0;
                                ?>
                                <tr style="<?php echo $is_late ? 'background: #fff5f5;' : ''; ?>">
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nama_peminjam']); ?></strong><br>
                                        <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['nim_nip']); ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['kode_kunci']); ?></strong><br>
                                        <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['nama_kunci']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nama_ruangan']); ?></td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?><br>
                                        <small style="color: var(--text-muted);"><?php echo date('H:i', strtotime($row['tanggal_pinjam'])); ?></small>
                                    </td>
                                    <td style="color: <?php echo $is_late ? '#ef4444' : 'inherit'; ?>; font-weight: <?php echo $is_late ? '600' : '400'; ?>;">
                                        <?php echo date('d M Y, H:i', strtotime($row['batas_pengembalian'])); ?>
                                        <?php if($is_late): ?>
                                        <br><small style="font-weight: 700; color: #ef4444;">
                                            <i class="fas fa-exclamation-circle"></i> TERLAMBAT — Denda Rp <?php echo number_format($denda, 0, ',', '.'); ?>
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-pill <?php echo $is_late ? 'status-danger' : 'status-warning'; ?>">
                                            <?php echo $is_late ? 'Terlambat' : 'Dipinjam'; ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <?php if($is_admin): ?>
                                            <!-- ADMIN: Tombol Konfirmasi Pengembalian -->
                                            <button class="btn-primary" 
                                                style="padding: 7px 16px; font-size: 13px; border-radius: 10px !important;" 
                                                onclick="confirmReturn(
                                                    <?php echo $row['peminjaman_id']; ?>, 
                                                    '<?php echo addslashes(htmlspecialchars($row['nama_peminjam'])); ?>', 
                                                    '<?php echo addslashes($row['kode_kunci']); ?>',
                                                    <?php echo $is_late ? 1 : 0; ?>,
                                                    <?php echo $denda; ?>)">
                                                <i class="fas fa-check-circle"></i> Kembalikan
                                            </button>
                                        <?php else: ?>
                                            <!-- NON-ADMIN: Pesan info -->
                                            <span style="font-size: 12px; color: var(--text-muted); display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fas fa-lock" style="color: #94a3b8;"></i>
                                                Hanya Admin
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                    <i class="fas fa-check-circle" style="font-size: 40px; display: block; margin-bottom: 12px; color: #10b981; opacity: 0.6;"></i>
                                    <strong style="display: block; margin-bottom: 6px; font-size: 16px;">Semua Kunci Telah Dikembalikan</strong>
                                    Tidak ada kunci yang sedang dipinjam saat ini.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Confirm Return Modal — hanya dipakai Admin -->
<?php if($is_admin): ?>
<div id="confirmModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); backdrop-filter:blur(6px); z-index:3000; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:20px; width:90%; max-width:440px; box-shadow:0 25px 60px rgba(0,0,0,0.2); overflow:hidden; animation: popIn 0.3s ease;">
        <div style="background: linear-gradient(135deg, var(--primary-dark), var(--primary)); padding: 24px; color: white; text-align: center;">
            <div style="width:60px; height:60px; background:rgba(255,255,255,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:24px;">
                <i class="fas fa-undo"></i>
            </div>
            <h3 style="margin:0; font-size:18px;">Konfirmasi Pengembalian</h3>
            <p style="margin:6px 0 0; font-size:12px; opacity:0.8;">Tindakan ini hanya dapat dilakukan oleh Admin</p>
        </div>
        <div style="padding:24px;" id="modalBody">
            <!-- Dynamic content filled by JS -->
        </div>
        <div style="padding:16px 24px; border-top:1px solid var(--border); display:flex; gap:12px; justify-content:flex-end; background:#f8fafc;">
            <button onclick="document.getElementById('confirmModal').style.display='none'" 
                    style="padding:10px 20px; border-radius:10px; border:1.5px solid var(--border); background:white; font-size:14px; font-weight:600; cursor:pointer; color:var(--text-main);">
                <i class="fas fa-times"></i> Batal
            </button>
            <button id="confirmBtn" onclick="executeReturn()" 
                    class="btn-primary" style="padding:10px 24px; border-radius:10px !important;">
                <i class="fas fa-check"></i> Ya, Konfirmasi Kembali
            </button>
        </div>
    </div>
</div>

<script>
let returnId = null;

function confirmReturn(id, nama, kunci, isLate, denda) {
    returnId = id;
    const modal = document.getElementById('confirmModal');
    const body  = document.getElementById('modalBody');
    
    let lateHtml = '';
    if (isLate) {
        const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        lateHtml = `
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:14px; margin-bottom:16px;">
                <p style="color:#ef4444; font-weight:700; margin:0 0 4px; font-size:14px;">
                    <i class="fas fa-exclamation-triangle"></i> Pengembalian Terlambat!
                </p>
                <p style="color:#7f1d1d; font-size:13px; margin:0;">
                    Denda keterlambatan yang dikenakan: <strong>${fmt.format(denda)}</strong>
                </p>
            </div>`;
    }
    
    body.innerHTML = `
        <p style="margin:0 0 16px; color:var(--text-muted); font-size:14px;">Anda akan memproses pengembalian kunci berikut:</p>
        <div style="background:#f8fafc; border-radius:10px; padding:16px; margin-bottom:16px;">
            <div style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
                <i class="fas fa-user" style="color:var(--primary); width:16px;"></i>
                <span style="font-size:14px;">Peminjam: <strong>${nama}</strong></span>
            </div>
            <div style="display:flex; gap:10px; align-items:center;">
                <i class="fas fa-key" style="color:var(--primary); width:16px;"></i>
                <span style="font-size:14px;">Kunci: <strong>${kunci}</strong></span>
            </div>
        </div>
        ${lateHtml}
        <p style="color:var(--text-muted); font-size:13px; margin:0;">Apakah Anda yakin ingin mengonfirmasi pengembalian ini?</p>`;
    
    modal.style.display = 'flex';
}

function executeReturn() {
    if (returnId) {
        window.location.href = '../api/pengembalian_action.php?act=return&id=' + returnId;
    }
}

// Close modal on backdrop click
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
