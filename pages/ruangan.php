<?php
/**
 * ========================================
 * DATA RUANGAN PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Data Ruangan';

require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

// Filter dari URL
$filter_gedung = $_GET['gedung'] ?? '';
$filter_lantai = $_GET['lantai'] ?? '';

// Query dengan filter
$where = "WHERE 1=1";
$params = [];
if ($filter_gedung) $where .= " AND gedung = '" . mysqli_real_escape_string($conn, $filter_gedung) . "'";
if ($filter_lantai) $where .= " AND lantai = " . (int)$filter_lantai;

$rooms = mysqli_query($conn, "SELECT * FROM ruangan $where ORDER BY gedung ASC, lantai ASC, nama_ruangan ASC");

// Hitung stats per gedung
$stats_gh  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM ruangan WHERE gedung='Gedung Hijau'"))['total'];
$stats_gp  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM ruangan WHERE gedung='Gedung Putih'"))['total'];
$stats_fki = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM ruangan WHERE gedung='Gedung FKI'"))['total'];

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
                <h1><i class="fas fa-building"></i> Manajemen Ruangan</h1>
                <p>Kelola seluruh data ruangan &mdash; Gedung Hijau, Gedung Putih, dan Gedung FKI</p>
            </div>

            <!-- Gedung Summary Cards -->
            <div class="stat-grid grid-3" style="margin-bottom: 24px;">
                <a href="?gedung=Gedung+Hijau" style="text-decoration:none;">
                    <div class="stat-card" style="border-left: 4px solid #16a34a; cursor:pointer; <?php echo $filter_gedung=='Gedung Hijau' ? 'background:var(--primary-light);' : ''; ?>">
                        <div class="title"><i class="fas fa-building" style="color:#16a34a;"></i> &nbsp;Gedung Hijau</div>
                        <div class="value" style="color:#16a34a;"><?php echo $stats_gh; ?></div>
                        <div class="trend">Ruangan &middot; 3 Lantai</div>
                    </div>
                </a>
                <a href="?gedung=Gedung+Putih" style="text-decoration:none;">
                    <div class="stat-card" style="border-left: 4px solid #64748b; cursor:pointer; <?php echo $filter_gedung=='Gedung Putih' ? 'background:#f1f5f9;' : ''; ?>">
                        <div class="title"><i class="fas fa-building" style="color:#64748b;"></i> &nbsp;Gedung Putih</div>
                        <div class="value" style="color:#64748b;"><?php echo $stats_gp; ?></div>
                        <div class="trend">Ruangan &middot; 3 Lantai</div>
                    </div>
                </a>
                <a href="?gedung=Gedung+FKI" style="text-decoration:none;">
                    <div class="stat-card" style="border-left: 4px solid #f59e0b; cursor:pointer; <?php echo $filter_gedung=='Gedung FKI' ? 'background:#fffbeb;' : ''; ?>">
                        <div class="title"><i class="fas fa-building" style="color:#f59e0b;"></i> &nbsp;Gedung FKI</div>
                        <div class="value" style="color:#f59e0b;"><?php echo $stats_fki; ?></div>
                        <div class="trend">Ruangan &middot; 1 Lantai</div>
                    </div>
                </a>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="table-header" style="flex-wrap:wrap; gap:12px;">
                    <!-- Filter Bar -->
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <h3 style="margin:0;">
                            <?php if($filter_gedung): ?>
                                <?php echo htmlspecialchars($filter_gedung); ?>
                                <?php if($filter_lantai): ?> &mdash; Lantai <?php echo $filter_lantai; ?><?php endif; ?>
                            <?php else: ?>
                                Semua Ruangan
                            <?php endif; ?>
                        </h3>
                        <!-- Lantai filter (hanya muncul jika sudah pilih gedung) -->
                        <?php if($filter_gedung && $filter_gedung !== 'Gedung FKI'): ?>
                        <div style="display:flex; gap:6px;">
                            <?php for($l=1; $l<=3; $l++): ?>
                            <a href="?gedung=<?php echo urlencode($filter_gedung); ?>&lantai=<?php echo $l; ?>"
                               style="padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; text-decoration:none;
                               background: <?php echo $filter_lantai==$l ? 'var(--primary)' : '#f1f5f9'; ?>;
                               color: <?php echo $filter_lantai==$l ? 'white' : '#64748b'; ?>;">
                               Lantai <?php echo $l; ?>
                            </a>
                            <?php endfor; ?>
                            <a href="?gedung=<?php echo urlencode($filter_gedung); ?>"
                               style="padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; text-decoration:none;
                               background: <?php echo !$filter_lantai ? 'var(--primary)' : '#f1f5f9'; ?>;
                               color: <?php echo !$filter_lantai ? 'white' : '#64748b'; ?>;">
                               Semua
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php if($filter_gedung): ?>
                        <a href="ruangan.php" style="font-size:12px; color:var(--text-muted); text-decoration:none;"><i class="fas fa-times-circle"></i> Reset</a>
                        <?php endif; ?>
                    </div>
                    <button class="btn-primary" onclick="openModal('addRoomModal')">
                        <i class="fas fa-plus"></i> Tambah Ruangan
                    </button>
                </div>

                <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Ruangan</th>
                            <th>Gedung</th>
                            <th>Lantai</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $prev_gedung = '';
                        $count = 0;
                        while($row = mysqli_fetch_assoc($rooms)):
                            $count++;
                        ?>
                        <tr>
                            <td><code style="background:#f1f5f9; padding:3px 8px; border-radius:6px; font-size:12px;"><?php echo htmlspecialchars($row['kode_ruangan']); ?></code></td>
                            <td><strong><?php echo htmlspecialchars($row['nama_ruangan']); ?></strong></td>
                            <td>
                                <?php
                                $gColors = ['Gedung Hijau'=>'#16a34a','Gedung Putih'=>'#64748b','Gedung FKI'=>'#f59e0b'];
                                $gc = $gColors[$row['gedung']] ?? '#64748b';
                                ?>
                                <span style="display:inline-flex;align-items:center;gap:6px;font-size:13px;">
                                    <i class="fas fa-circle" style="font-size:8px;color:<?php echo $gc; ?>;"></i>
                                    <?php echo htmlspecialchars($row['gedung']); ?>
                                </span>
                            </td>
                            <td>
                                <span style="background:#f1f5f9; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600;">
                                    Lantai <?php echo $row['lantai']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-pill <?php echo $row['status']=='Aktif' ? 'status-success' : 'status-danger'; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; justify-content:flex-end; gap:8px;">
                                    <button class="btn-icon" style="color:var(--primary);" onclick='editRoom(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)'><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon" style="color:#ef4444;" onclick="deleteRoom(<?php echo $row['ruangan_id']; ?>)"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($count === 0): ?>
                        <tr><td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;">
                            <i class="fas fa-search" style="font-size:24px; margin-bottom:10px;"></i><br>
                            Tidak ada ruangan ditemukan.
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
                <div style="padding:14px 20px; font-size:13px; color:var(--text-muted); border-top:1px solid var(--border);">
                    Menampilkan <strong><?php echo $count; ?></strong> ruangan
                </div>
            </div><!-- end table-card -->
        </div><!-- end content-wrapper -->
    </main>
</div><!-- end sidebar-layout -->

<!-- Add Room Modal -->
<div id="addRoomModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Tambah Ruangan Baru</h3>
            <button onclick="closeModal('addRoomModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/ruangan_action.php?act=add" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label>Kode Ruangan</label>
                    <input type="text" name="kode_ruangan" class="form-control" placeholder="Contoh: GH-A7" required>
                </div>
                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: Ruang A7" required>
                </div>
                <div class="form-group">
                    <label>Gedung</label>
                    <select name="gedung" class="form-control" required>
                        <option value="">-- Pilih Gedung --</option>
                        <option value="Gedung Hijau">Gedung Hijau</option>
                        <option value="Gedung Putih">Gedung Putih</option>
                        <option value="Gedung FKI">Gedung FKI</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lantai</label>
                    <select name="lantai" class="form-control" required>
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                        <option value="3">Lantai 3</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('addRoomModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Room Modal -->
<div id="editRoomModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Ruangan</h3>
            <button onclick="closeModal('editRoomModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/ruangan_action.php?act=edit" method="POST">
            <div class="modal-body">
                <input type="hidden" name="ruangan_id" id="edit_room_id">
                <div class="form-group">
                    <label>Kode Ruangan</label>
                    <input type="text" name="kode_ruangan" id="edit_room_kode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" id="edit_room_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Gedung</label>
                    <select name="gedung" id="edit_room_gedung" class="form-control" required>
                        <option value="Gedung Hijau">Gedung Hijau</option>
                        <option value="Gedung Putih">Gedung Putih</option>
                        <option value="Gedung FKI">Gedung FKI</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lantai</label>
                    <select name="lantai" id="edit_room_lantai" class="form-control" required>
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                        <option value="3">Lantai 3</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_room_status" class="form-control" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('editRoomModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
function deleteRoom(id) {
    if(confirm('Hapus ruangan ini? Pastikan tidak ada kunci yang masih terkait.'))
        window.location.href = '../api/ruangan_action.php?act=delete&id=' + id;
}
function editRoom(room) {
    document.getElementById('edit_room_id').value     = room.ruangan_id;
    document.getElementById('edit_room_kode').value   = room.kode_ruangan;
    document.getElementById('edit_room_nama').value   = room.nama_ruangan;
    document.getElementById('edit_room_gedung').value = room.gedung;
    document.getElementById('edit_room_lantai').value = room.lantai;
    document.getElementById('edit_room_status').value = room.status;
    openModal('editRoomModal');
}
</script>

<?php include '../includes/footer.php'; ?>
