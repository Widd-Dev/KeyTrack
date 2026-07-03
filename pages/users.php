<?php
/**
 * ========================================
 * DATA PENGGUNA PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Data Pengguna';

require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

// Fetch Live Data
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id DESC");

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">

            <div class="page-header" style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h1><i class="fas fa-users"></i> Data Pengguna</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.8);">Manajemen akun dan hak akses pengguna sistem</p>
                </div>
            </div>

        <div class="table-card">
            <div class="table-header">
                <h3>Manajemen Pengguna</h3>
                <button class="btn-primary" onclick="openModal('addUserModal')">
                    <i class="fas fa-plus"></i> Tambah Pengguna Baru
                </button>
            </div>

            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['avatar'])): ?>
                                <img src="<?php echo $base_url; ?>assets/images/avatars/<?php echo htmlspecialchars($row['avatar']); ?>" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;">
                            <?php else: ?>
                                <div class="avatar-initial" style="width: 32px; height: 32px; font-size: 12px;">
                                    <?php echo substr($row['nama'], 0, 2); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo $row['nama']; ?></strong></td>
                        <td><?php echo $row['username']; ?></td>
                        <td>
                            <?php
                                $roleColors = ['Admin'=>'status-danger','Mahasiswa'=>'status-info','Dosen'=>'status-success','Staf Karyawan'=>'status-warning'];
                                $rc = $roleColors[$row['role']] ?? 'status-info';
                            ?>
                            <span class="status-pill <?php echo $rc; ?>"><?php echo $row['role']; ?></span>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $row['status'] == 'Aktif' ? 'status-success' : 'status-danger'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display:flex; justify-content:flex-end; gap:8px;">
                                <button class="btn-icon" style="color:var(--primary);" onclick="editUser(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)"><i class="fas fa-edit"></i></button>
                                <button class="btn-icon" style="color:#ef4444;" onclick="deleteUser(<?php echo $row['user_id']; ?>)"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        </div><!-- end table-card -->
        </div><!-- end content-wrapper -->
    </main>
</div><!-- end sidebar-layout -->

<!-- Add User Modal -->
<div id="addUserModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Tambah Pengguna Baru</h3>
            <button onclick="closeModal('addUserModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/users_action.php?act=add" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Role / Tipe Pengguna</label>
                    <select name="role" class="form-control" required>
                        <option value="Admin">Admin</option>
                        <option value="Mahasiswa">Mahasiswa</option>
                        <option value="Dosen">Dosen</option>
                        <option value="Staf Karyawan">Staf Karyawan</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('addUserModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Pengguna</h3>
            <button onclick="closeModal('editUserModal')" style="background:none; border:none; cursor:pointer;"><i class="fas fa-times"></i></button>
        </div>
        <form action="../api/users_action.php?act=edit" method="POST">
            <div class="modal-body">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="edit_user_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="edit_user_username" class="form-control" disabled style="background:#f1f5f9;">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_user_email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control" placeholder="******">
                </div>
                <div class="form-group">
                    <label>Role / Tipe Pengguna</label>
                    <select name="role" id="edit_user_role" class="form-control" required>
                        <option value="Admin">Admin</option>
                        <option value="Mahasiswa">Mahasiswa</option>
                        <option value="Dosen">Dosen</option>
                        <option value="Staf Karyawan">Staf Karyawan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_user_status" class="form-control" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-icon" onclick="closeModal('editUserModal')" style="width:auto; padding:0 20px; border:none; background:none;">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
function deleteUser(id) { if(confirm('Hapus pengguna ini?')) window.location.href='../api/users_action.php?act=delete&id='+id; }
function editUser(user) {
    document.getElementById('edit_user_id').value = user.user_id;
    document.getElementById('edit_user_nama').value = user.nama;
    document.getElementById('edit_user_username').value = user.username;
    document.getElementById('edit_user_email').value = user.email;
    document.getElementById('edit_user_role').value = user.role;
    document.getElementById('edit_user_status').value = user.status;
    openModal('editUserModal');
}
</script>

<?php include '../includes/footer.php'; ?>

