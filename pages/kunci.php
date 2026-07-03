<?php
/**
 * ========================================
 * DATA KUNCI PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Data Kunci';

require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

// Filter
$filter_gedung = $_GET['gedung'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Build WHERE
$where = "WHERE 1=1";
if ($filter_gedung) $where .= " AND r.gedung = '" . mysqli_real_escape_string($conn, $filter_gedung) . "'";
if ($filter_status) $where .= " AND k.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";

$keys = mysqli_query($conn, "SELECT k.*, r.nama_ruangan, r.kode_ruangan as room_code, r.gedung, r.lantai
                              FROM kunci k
                              JOIN ruangan r ON k.ruangan_id = r.ruangan_id
                              $where
                              ORDER BY r.gedung ASC, r.lantai ASC, r.nama_ruangan ASC");

// Fetch rooms for dropdowns (grouped by gedung)
$rooms_all = mysqli_query($conn, "SELECT * FROM ruangan WHERE status='Aktif' ORDER BY gedung ASC, lantai ASC, nama_ruangan ASC");
$rooms_grouped = [];
while($r = mysqli_fetch_assoc($rooms_all)) {
    $rooms_grouped[$r['gedung']][] = $r;
}

// Stats
$stat_tersedia = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM kunci WHERE status='Tersedia'"))['t'];
$stat_dipinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM kunci WHERE status='Dipinjam'"))['t'];
$stat_rusak    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM kunci WHERE status='Rusak'"))['t'];

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <!-- Page Header -->
            <div class="page-header">
                <h1><i class="fas fa-key"></i> Manajemen Kunci</h1>
                <p>Kelola seluruh kunci ruangan &mdash; 38 kunci tersebar di 3 gedung</p>
            </div>

            <!-- Status Summary Cards -->
            <div class="stat-grid grid-3" style="margin-bottom: 24px;">
                <a href="?status=Tersedia" style="text-decoration:none;">
                    <div class="stat-card" style="border-left:4px solid #10b981; <?php echo $filter_status=='Tersedia'?'background:#f0fdf4;':'' ?>">
                        <div class="title" style="color:#10b981;"><i class="fas fa-check-circle"></i> &nbsp;Tersedia</div>
                        <div class="value" style="color:#10b981;"><?php echo $stat_tersedia; ?></div>
                        <div class="trend">Kunci siap dipinjam</div>
                    </div>
                </a>
                <a href="?status=Dipinjam" style="text-decoration:none;">
                    <div class="stat-card" style="border-left:4px solid #f59e0b; <?php echo $filter_status=='Dipinjam'?'background:#fffbeb;':'' ?>">
                        <div class="title" style="color:#f59e0b;"><i class="fas fa-hand-holding"></i> &nbsp;Dipinjam</div>
                        <div class="value" style="color:#f59e0b;"><?php echo $stat_dipinjam; ?></div>
                        <div class="trend">Sedang digunakan</div>
                    </div>
                </a>
                <a href="?status=Rusak" style="text-decoration:none;">
                    <div class="stat-card" style="border-left:4px solid #ef4444; <?php echo $filter_status=='Rusak'?'background:#fef2f2;':'' ?>">
                        <div class="title" style="color:#ef4444;"><i class="fas fa-wrench"></i> &nbsp;Rusak</div>
                        <div class="value" style="color:#ef4444;"><?php echo $stat_rusak; ?></div>
                        <div class="trend">Perlu perbaikan</div>
                    </div>
                </a>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="table-header" style="flex-wrap:wrap; gap:12px;">
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <h3 style="margin:0;">Daftar Kunci</h3>
                        <!-- Filter gedung pills -->
                        <?php
                        $gedungs = ['Gedung Hijau','Gedung Putih','Gedung FKI'];
                        foreach($gedungs as $gd):
                            $isActive = ($filter_gedung === $gd);
                            $gColors = ['Gedung Hijau'=>'#16a34a','Gedung Putih'=>'#64748b','Gedung FKI'=>'#f59e0b'];
                            $gc = $gColors[$gd] ?? '#64748b';
                        ?>
                        <a href="?gedung=<?php echo urlencode($gd); ?><?php echo $filter_status?'&status='.urlencode($filter_status):''; ?>"
                           style="padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; text-decoration:none; border: 2px solid <?php echo $gc; ?>;
                           background: <?php echo $isActive ? $gc : 'white'; ?>;
                           color: <?php echo $isActive ? 'white' : $gc; ?>;">
                           <?php echo $gd; ?>
                        </a>
                        <?php endforeach; ?>
                        <?php if($filter_gedung || $filter_status): ?>
                        <a href="kunci.php" style="font-size:12px; color:var(--text-muted); text-decoration:none;"><i class="fas fa-times-circle"></i> Reset</a>
                        <?php endif; ?>
                    </div>
                    <button class="btn-primary" onclick="openModal('addKeyModal')">
                        <i class="fas fa-plus"></i> Tambah Kunci
                    </button>
                </div>

                <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Kunci</th>
                            <th>Nama Kunci</th>
                            <th>Ruangan</th>
                            <th>Gedung / Lantai</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 0;
                        while($row = mysqli_fetch_assoc($keys)):
                            $count++;
                            $statusClass = ['Tersedia'=>'status-success','Dipinjam'=>'status-warning','Rusak'=>'status-danger'][$row['status']] ?? 'status-info';
                            $gColors2 = ['Gedung Hijau'=>'#16a34a','Gedung Putih'=>'#64748b','Gedung FKI'=>'#f59e0b'];
                            $gc2 = $gColors2[$row['gedung']] ?? '#64748b';
                        ?>
                        <tr>
                            <td><code style="background:#f1f5f9; padding:3px 8px; border-radius:6px; font-size:12px;"><?php echo htmlspecialchars($row['kode_kunci']); ?></code></td>
                            <td><strong><?php echo htmlspecialchars($row['nama_kunci']); ?></strong></td>
                            <td>
                                <span style="font-size:13px;"><?php echo htmlspecialchars($row['room_code']); ?></span><br>
                                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($row['nama_ruangan']); ?></small>
                            </td>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;color:<?php echo $gc2; ?>">
                                    <i class="fas fa-circle" style="font-size:7px;"></i>
                                    <?php echo htmlspecialchars($row['gedung']); ?>
                                </span><br>
                                <small style="color:var(--text-muted);">Lantai <?php echo $row['lantai']; ?></small>
                            </td>
                            <td>
                                <span class="status-pill <?php echo $statusClass; ?>"><?php echo $row['status']; ?></span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; justify-content:flex-end; gap:8px;">
                                    <button class="btn-icon" style="color:var(--primary);" onclick='editKey(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)'><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon" style="color:#ef4444;" onclick="deleteKey(<?php echo $row['kunci_id']; ?>)"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($count === 0): ?>
                        <tr><td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;">
                            <i class="fas fa-key" style="font-size:24px; margin-bottom:10px;"></i><br>
                            Tidak ada kunci ditemukan.
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
                <div style="padding:14px 20px; font-size:13px; color:var(--text-muted); border-top:1px solid var(--border);">
                    Menampilkan <strong><?php echo $count; ?></strong> kunci
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Key Modal -->
<div id="addKeyModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Tambah Kunci Baru</h3>
            <button onclick="closeModal('addKeyModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/kunci_action.php?act=add" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label>Kode Kunci</label>
                    <input type="text" name="kode_kunci" class="form-control" placeholder="Contoh: KNC-GHA7" required>
                </div>
                <div class="form-group">
                    <label>Nama Kunci</label>
                    <input type="text" name="nama_kunci" class="form-control" placeholder="Contoh: Kunci Ruang A7" required>
                </div>
                <div class="form-group">
                    <label>Penempatan Ruangan</label>
                    <select name="ruangan_id" class="form-control" required>
                        <option value="">-- Pilih Ruangan --</option>
                        <?php foreach($rooms_grouped as $gname => $grooms): ?>
                        <optgroup label="<?php echo htmlspecialchars($gname); ?>">
                            <?php foreach($grooms as $r): ?>
                            <option value="<?php echo $r['ruangan_id']; ?>">
                                [Lantai <?php echo $r['lantai']; ?>] <?php echo htmlspecialchars($r['kode_ruangan']); ?> - <?php echo htmlspecialchars($r['nama_ruangan']); ?>
                            </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Awal</label>
                    <select name="status" class="form-control">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('addKeyModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Kunci</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Key Modal -->
<div id="editKeyModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Kunci</h3>
            <button onclick="closeModal('editKeyModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/kunci_action.php?act=edit" method="POST">
            <div class="modal-body">
                <input type="hidden" name="kunci_id" id="edit_key_id">
                <div class="form-group">
                    <label>Kode Kunci</label>
                    <input type="text" name="kode_kunci" id="edit_key_kode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nama Kunci</label>
                    <input type="text" name="nama_kunci" id="edit_key_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Penempatan Ruangan</label>
                    <select name="ruangan_id" id="edit_key_ruangan" class="form-control" required>
                        <?php foreach($rooms_grouped as $gname => $grooms): ?>
                        <optgroup label="<?php echo htmlspecialchars($gname); ?>">
                            <?php foreach($grooms as $r): ?>
                            <option value="<?php echo $r['ruangan_id']; ?>">
                                [Lantai <?php echo $r['lantai']; ?>] <?php echo htmlspecialchars($r['kode_ruangan']); ?> - <?php echo htmlspecialchars($r['nama_ruangan']); ?>
                            </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_key_status" class="form-control" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('editKeyModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
function deleteKey(id) {
    if(confirm('Hapus kunci ini?'))
        window.location.href = '../api/kunci_action.php?act=delete&id=' + id;
}
function editKey(key) {
    document.getElementById('edit_key_id').value      = key.kunci_id;
    document.getElementById('edit_key_kode').value    = key.kode_kunci;
    document.getElementById('edit_key_nama').value    = key.nama_kunci;
    document.getElementById('edit_key_ruangan').value = key.ruangan_id;
    document.getElementById('edit_key_status').value  = key.status;
    openModal('editKeyModal');
}
</script>

<?php include '../includes/footer.php'; ?>
