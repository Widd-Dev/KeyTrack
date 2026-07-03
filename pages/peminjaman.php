<?php
/**
 * ========================================
 * PEMINJAMAN PAGE - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Peminjaman Kunci';

require_once('../includes/session.php');
require_once('../config/koneksi.php');

$available_keys = mysqli_query($conn, "SELECT k.*, r.nama_ruangan FROM kunci k JOIN ruangan r ON k.ruangan_id = r.ruangan_id WHERE k.status = 'Tersedia'");

$user_nim_nip = !empty($_SESSION['nim_nip']) ? $_SESSION['nim_nip'] : '';
if (empty($user_nim_nip)) {
    $user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nim_nip FROM users WHERE user_id = " . (int)$_SESSION['user_id']));
    $user_nim_nip = ($user_data && !empty($user_data['nim_nip'])) ? $user_data['nim_nip'] : '';
}

$key_count = mysqli_num_rows($available_keys);
$now_php   = date('Y-m-d\TH:i');

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
            <div class="page-header" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                <div>
                    <h1><i class="fas fa-key"></i> Form Peminjaman Kunci</h1>
                    <p style="margin:0; color:rgba(255,255,255,0.8);">Isi formulir peminjaman — denda Rp 10.000 berlaku jika terlambat kembali</p>
                </div>
                <div style="background:rgba(255,255,255,0.15); padding:10px 18px; border-radius:12px; text-align:center;">
                    <p style="margin:0; font-size:11px; opacity:0.8; text-transform:uppercase; letter-spacing:0.5px;">Kunci Tersedia</p>
                    <p style="margin:0; font-size:28px; font-weight:800;"><?php echo $key_count; ?></p>
                </div>
            </div>

            <?php if($key_count == 0): ?>
            <div style="background:#fef3c7; border:1px solid #f59e0b; border-left:5px solid #f59e0b; border-radius:12px; padding:20px 24px; margin-bottom:24px; display:flex; gap:14px; align-items:center;">
                <i class="fas fa-exclamation-triangle" style="color:#f59e0b; font-size:24px;"></i>
                <div>
                    <p style="font-weight:700; color:#92400e; margin:0 0 4px;">Tidak Ada Kunci Tersedia</p>
                    <p style="color:#78350f; font-size:13px; margin:0;">Semua kunci sedang dipinjam. Silakan cek halaman Pengembalian.</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="table-card">
                <div style="background: linear-gradient(135deg, var(--primary-dark), var(--primary)); padding: 20px 30px; color: white; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-clipboard-list" style="font-size: 20px;"></i>
                    <div>
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700;">Informasi Peminjaman</h3>
                        <p style="margin: 0; font-size: 12px; opacity: 0.8;">Tentukan durasi peminjaman — pastikan dikembalikan tepat waktu</p>
                    </div>
                </div>

                <form action="../api/peminjaman_action.php?act=add" method="POST" style="padding: 28px;">

                    <!-- Kunci Selection -->
                    <div class="form-group">
                        <label><i class="fas fa-key" style="color:var(--primary); margin-right:6px;"></i> Pilih Kunci</label>
                        <select name="kunci_id" class="form-control" required <?php echo $key_count == 0 ? 'disabled' : ''; ?>>
                            <option value="">-- Pilih Kunci Tersedia --</option>
                            <?php mysqli_data_seek($available_keys, 0); while($k = mysqli_fetch_assoc($available_keys)): ?>
                                <option value="<?php echo $k['kunci_id']; ?>">
                                    <?php echo $k['kode_kunci'] . ' — ' . $k['nama_kunci'] . ' (' . $k['nama_ruangan'] . ')'; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Peminjam Info (2 col) -->
                    <div class="form-2col">
                        <div class="form-group">
                            <label><i class="fas fa-user" style="color:var(--primary); margin-right:6px;"></i> Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" class="form-control"
                                   value="<?php echo htmlspecialchars($_SESSION['nama']); ?>"
                                   style="background:#f8fafc; cursor:not-allowed;" readonly required>
                            <small style="color:var(--text-muted); font-size:11px;">Otomatis dari akun Anda</small>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-id-card" style="color:var(--primary); margin-right:6px;"></i> NIP / NIM</label>
                            <input type="text" name="nim_nip" class="form-control"
                                   value="<?php echo htmlspecialchars($user_nim_nip); ?>"
                                   placeholder="Masukkan NIP atau NIM"
                                   <?php echo !empty($user_nim_nip) ? 'style="background:#f8fafc; cursor:not-allowed;" readonly' : 'required'; ?>>
                            <?php if(!empty($user_nim_nip)): ?>
                            <small style="color:var(--text-muted); font-size:11px;">Otomatis dari profil Anda</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- DURASI PEMINJAMAN dengan Quick-Select -->
                    <div class="form-group">
                        <label><i class="fas fa-stopwatch" style="color:var(--primary); margin-right:6px;"></i> Durasi Peminjaman</label>

                        <!-- Quick-select buttons -->
                        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;" id="durationBtns">
                            <button type="button" class="dur-btn" data-minutes="60"   onclick="setDuration(60)">   <i class="far fa-clock"></i> 1 Jam   </button>
                            <button type="button" class="dur-btn" data-minutes="120"  onclick="setDuration(120)">  <i class="far fa-clock"></i> 2 Jam   </button>
                            <button type="button" class="dur-btn" data-minutes="180"  onclick="setDuration(180)">  <i class="far fa-clock"></i> 3 Jam   </button>
                            <button type="button" class="dur-btn" data-minutes="360"  onclick="setDuration(360)">  <i class="far fa-clock"></i> 6 Jam   </button>
                            <button type="button" class="dur-btn" data-minutes="720"  onclick="setDuration(720)">  <i class="fas fa-sun"></i>   ½ Hari   </button>
                            <button type="button" class="dur-btn" data-minutes="1440" onclick="setDuration(1440)"> <i class="fas fa-moon"></i>  1 Hari   </button>
                            <button type="button" class="dur-btn" data-minutes="2880" onclick="setDuration(2880)"> <i class="fas fa-calendar-day"></i> 2 Hari </button>
                            <button type="button" class="dur-btn dur-custom-btn" onclick="toggleCustom()"><i class="fas fa-pen"></i> Tentukan Sendiri</button>
                        </div>

                        <!-- Custom datetime input -->
                        <div id="customDateWrapper" style="display:none;">
                            <input type="datetime-local" name="batas_pengembalian" id="batasInput"
                                   class="form-control" min="<?php echo $now_php; ?>">
                        </div>
                        <!-- Hidden input yang akan dikirim ke server -->
                        <input type="hidden" name="batas_pengembalian" id="batasHidden">

                        <!-- Countdown preview -->
                        <div id="durationPreview" style="display:none; margin-top:10px;">
                            <div style="background:#ecfdf5; border:1px solid rgba(22,163,74,0.3); border-radius:10px; padding:12px 16px; display:flex; align-items:center; gap:12px;">
                                <i class="fas fa-calendar-check" style="color:var(--primary); font-size:18px;"></i>
                                <div>
                                    <p style="margin:0; font-size:12px; color:var(--text-muted);">Batas Pengembalian</p>
                                    <p id="previewText" style="margin:0; font-weight:700; color:var(--primary); font-size:14px;">—</p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top:8px; padding:10px 14px; background:#fef3c7; border-radius:8px; display:flex; align-items:center; gap:8px;">
                            <i class="fas fa-exclamation-triangle" style="color:#d97706; font-size:13px;"></i>
                            <p style="margin:0; font-size:12px; color:#92400e; font-weight:500;">
                                Denda keterlambatan: <strong>Rp 10.000</strong> jika melewati batas waktu pengembalian
                            </p>
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div class="form-group">
                        <label><i class="fas fa-file-alt" style="color:var(--primary); margin-right:6px;"></i> Keperluan / Alasan</label>
                        <textarea name="keperluan" class="form-control" rows="3" placeholder="Contoh: Mengajar di Lab Komputer, Rapat Departemen, dll." required></textarea>
                    </div>

                    <!-- Peraturan Box -->
                    <div style="background:#ecfdf5; border:1px solid rgba(22,163,74,0.25); border-radius:12px; padding:16px 20px; margin-bottom:24px; display:flex; gap:14px; align-items:flex-start;">
                        <i class="fas fa-shield-alt" style="color:var(--primary); font-size:18px; margin-top:2px;"></i>
                        <div>
                            <p style="font-weight:700; color:var(--primary); margin:0 0 6px; font-size:13px;">Peraturan Peminjaman Kunci</p>
                            <ul style="color:#374151; font-size:12px; margin:0; padding-left:16px; line-height:1.8;">
                                <li>Peminjam bertanggung jawab penuh atas kunci yang dipinjam.</li>
                                <li>Kembalikan kunci dalam kondisi baik dan <strong>tepat waktu</strong>.</li>
                                <li>Kunci yang hilang wajib dilaporkan segera kepada petugas.</li>
                                <li>Denda <strong>Rp 10.000</strong> dikenakan jika terlambat mengembalikan.</li>
                                <li>Pembayaran denda dilakukan secara tunai kepada petugas.</li>
                            </ul>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary"
                            id="submitBtn"
                            style="width:100%; justify-content:center; height:52px; font-size:15px; border-radius:14px !important;"
                            <?php echo $key_count == 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-paper-plane"></i>
                        <?php echo $key_count == 0 ? 'Tidak Ada Kunci Tersedia' : 'Proses Peminjaman'; ?>
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>

<style>
.dur-btn {
    padding: 8px 16px;
    border-radius: 10px;
    border: 2px solid var(--border);
    background: white;
    color: var(--text-main);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.dur-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: #ecfdf5;
}
.dur-btn.active {
    border-color: var(--primary);
    background: var(--primary);
    color: white;
    box-shadow: 0 4px 12px rgba(22,163,74,0.25);
}
.dur-custom-btn {
    border-style: dashed;
    color: var(--text-muted);
}
.dur-custom-btn.active {
    background: #f8fafc;
    color: var(--primary);
    border-color: var(--primary);
    border-style: solid;
}
</style>

<script>
const nowMs = Date.now();
let customMode = false;

function pad(n) { return String(n).padStart(2,'0'); }

function setDuration(minutes) {
    customMode = false;
    document.getElementById('customDateWrapper').style.display = 'none';
    document.querySelectorAll('.dur-btn').forEach(b => b.classList.remove('active'));
    event.target.closest('.dur-btn').classList.add('active');

    const dt = new Date(nowMs + minutes * 60000);
    const iso = dt.getFullYear() + '-' + pad(dt.getMonth()+1) + '-' + pad(dt.getDate()) +
                'T' + pad(dt.getHours()) + ':' + pad(dt.getMinutes());

    document.getElementById('batasHidden').value = iso;
    document.getElementById('batasHidden').name   = 'batas_pengembalian';
    document.getElementById('batasInput').name     = 'ignored_batas';

    // Preview
    const opts = {weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit'};
    document.getElementById('previewText').textContent = dt.toLocaleString('id-ID', opts);
    document.getElementById('durationPreview').style.display = 'block';
}

function toggleCustom() {
    customMode = !customMode;
    const wrapper = document.getElementById('customDateWrapper');
    const btn = document.querySelector('.dur-custom-btn');
    wrapper.style.display = customMode ? 'block' : 'none';
    btn.classList.toggle('active', customMode);

    if (customMode) {
        document.querySelectorAll('.dur-btn:not(.dur-custom-btn)').forEach(b => b.classList.remove('active'));
        document.getElementById('batasInput').name   = 'batas_pengembalian';
        document.getElementById('batasHidden').name  = 'ignored_hidden';
        document.getElementById('durationPreview').style.display = 'none';
    }
}

// Update preview ketika custom datetime berubah
document.getElementById('batasInput').addEventListener('change', function() {
    const dt = new Date(this.value);
    if (!isNaN(dt)) {
        const opts = {weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit'};
        document.getElementById('previewText').textContent = dt.toLocaleString('id-ID', opts);
        document.getElementById('durationPreview').style.display = 'block';
    }
});

// Validasi sebelum submit
document.querySelector('form').addEventListener('submit', function(e) {
    const hidden = document.getElementById('batasHidden').value;
    const custom = document.getElementById('batasInput').value;
    const batas  = customMode ? custom : hidden;

    if (!batas) {
        e.preventDefault();
        alert('⚠️ Silakan pilih durasi peminjaman terlebih dahulu!');
        return;
    }
    // Pastikan batas > sekarang
    if (new Date(batas) <= new Date()) {
        e.preventDefault();
        alert('⚠️ Batas waktu pengembalian tidak boleh di masa lalu!');
        return;
    }
});
</script>

<?php include '../includes/footer.php'; ?>
