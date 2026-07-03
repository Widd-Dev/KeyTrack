<?php
/**
 * ========================================
 * REGISTER PAGE - KEYTRACK UNUGHA
 * Tipe Pengguna: Mahasiswa, Dosen, Staf Karyawan
 * ========================================
 */
session_start();
// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - KeyTrack UNUGHA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:      #1a6b3a;
            --primary-dark: #14532D;
            --primary-light:#e6f4ea;
            --bg:           #f0f4f1;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }

        body {
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .register-wrap {
            width: 100%;
            max-width: 560px;
        }

        /* Card */
        .register-card {
            background: white;
            padding: 40px 40px 32px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(26,107,58,0.10), 0 4px 16px rgba(0,0,0,0.06);
        }

        /* Header */
        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .card-header img { width: 72px; margin-bottom: 16px; }
        .card-header h1 { font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
        .card-header p  { font-size: 13px; color: #64748b; }

        /* Role Selector */
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 28px;
        }
        .role-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 14px 8px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }
        .role-btn i { font-size: 22px; }
        .role-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
        .role-btn.active {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,107,58,0.15);
        }
        input[name="role"] { display: none; }

        /* Form */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 0; }
        .form-group.full { grid-column: span 2; }
        label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }

        .input-wrap { position: relative; }
        .input-wrap i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:14px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            outline: none;
            transition: all 0.2s ease;
            background: white;
        }
        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,107,58,0.12);
        }

        /* Conditional sections */
        .section-mahasiswa,
        .section-dosen,
        .section-staf { display: none; }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 24px 0 20px;
        }

        /* Submit */
        .btn-register {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-register:hover { background: var(--primary-dark); transform: translateY(-1px); }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

        /* Footer */
        .footer-text { text-align: center; margin-top: 24px; font-size: 13px; color: #64748b; }
        .footer-text a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .footer-text a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .register-card { padding: 24px 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: span 1; }
            .role-selector { grid-template-columns: 1fr; gap: 8px; }
        }
    </style>
</head>
<body>

<div class="register-wrap">
    <div class="register-card">

        <!-- Header -->
        <div class="card-header">
            <img src="assets/images/logo-unugha.png" alt="Logo UNUGHA">
            <h1>Daftar Akun KeyTrack</h1>
            <p>Sistem Peminjaman Kunci UNUGHA Cilacap</p>
        </div>

        <!-- Alert Messages -->
        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'exists'): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    Username atau email sudah terdaftar. Gunakan yang lain.
                </div>
            <?php elseif($_GET['msg'] == 'error'): ?>
                <div class="alert alert-error">
                    <i class="fas fa-times-circle"></i>
                    Terjadi kesalahan saat mendaftar. Silakan coba lagi.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Role Picker -->
        <div class="role-selector" id="rolePicker">
            <button type="button" class="role-btn" onclick="selectRole('Mahasiswa', this)">
                <i class="fas fa-user-graduate"></i>
                Mahasiswa
            </button>
            <button type="button" class="role-btn" onclick="selectRole('Dosen', this)">
                <i class="fas fa-chalkboard-teacher"></i>
                Dosen
            </button>
            <button type="button" class="role-btn" onclick="selectRole('Staf Karyawan', this)">
                <i class="fas fa-briefcase"></i>
                Staf / Karyawan
            </button>
        </div>

        <!-- Form -->
        <form action="api/register_action.php" method="POST" id="regForm">
            <input type="hidden" name="role" id="roleInput" value="Mahasiswa">

            <div class="form-grid">
                <!-- Nama -->
                <div class="form-group full">
                    <label>Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nama" placeholder="Nama sesuai identitas" required>
                    </div>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-at"></i>
                        <input type="text" name="username" placeholder="Untuk login" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="email@unugha.ac.id" required>
                    </div>
                </div>

                <!-- NIM / NIP (tampil sesuai role) -->
                <div class="form-group" id="nimNipGroup">
                    <label id="nimNipLabel">NIM</label>
                    <div class="input-wrap">
                        <i class="fas fa-id-card"></i>
                        <input type="text" name="nim_nip" id="nimNipInput" placeholder="Nomor Induk Mahasiswa" required>
                    </div>
                </div>

                <!-- Jurusan / Departemen -->
                <div class="form-group" id="jurusanGroup">
                    <label id="jurusanLabel">Program Studi</label>
                    <div class="input-wrap">
                        <i class="fas fa-book"></i>
                        <input type="text" name="jurusan" id="jurusanInput" placeholder="Jurusan / Departemen">
                    </div>
                </div>

                <!-- Semester (hanya Mahasiswa) -->
                <div class="form-group section-mahasiswa" id="semesterGroup">
                    <label>Semester</label>
                    <div class="input-wrap">
                        <i class="fas fa-layer-group"></i>
                        <input type="number" name="semester" placeholder="1 - 8" min="1" max="8">
                    </div>
                </div>

                <!-- No HP -->
                <div class="form-group">
                    <label>No. Telepon / WA</label>
                    <div class="input-wrap">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="phone" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <hr class="divider full" style="grid-column:span 2;">

                <!-- Password -->
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required minlength="6">
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirm" placeholder="Ulangi password" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Buat Akun Sekarang
            </button>
        </form>

        <p class="footer-text">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
function selectRole(role, btn) {
    // Update hidden input
    document.getElementById('roleInput').value = role;

    // Toggle active class
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const nimNipLabel  = document.getElementById('nimNipLabel');
    const nimNipInput  = document.getElementById('nimNipInput');
    const jurusanLabel = document.getElementById('jurusanLabel');
    const jurusanInput = document.getElementById('jurusanInput');
    const semesterGrp  = document.getElementById('semesterGroup');

    if (role === 'Mahasiswa') {
        nimNipLabel.textContent  = 'NIM';
        nimNipInput.placeholder  = 'Nomor Induk Mahasiswa';
        jurusanLabel.textContent = 'Program Studi';
        jurusanInput.placeholder = 'Contoh: Informatika';
        semesterGrp.style.display = '';
    } else if (role === 'Dosen') {
        nimNipLabel.textContent  = 'NIDN / NIP';
        nimNipInput.placeholder  = 'Nomor Induk Dosen';
        jurusanLabel.textContent = 'Departemen / Prodi';
        jurusanInput.placeholder = 'Contoh: Teknik Industri';
        semesterGrp.style.display = 'none';
    } else {
        nimNipLabel.textContent  = 'NIP / NIK';
        nimNipInput.placeholder  = 'Nomor Induk Pegawai';
        jurusanLabel.textContent = 'Divisi / Bagian';
        jurusanInput.placeholder = 'Contoh: Akademik, IT, Keuangan';
        semesterGrp.style.display = 'none';
    }
}

// Set default active on page load
document.addEventListener('DOMContentLoaded', function() {
    const firstBtn = document.querySelector('.role-btn');
    if (firstBtn) selectRole('Mahasiswa', firstBtn);
});

// Validate password match on submit
document.getElementById('regForm').addEventListener('submit', function(e) {
    const p1 = this.querySelector('[name="password"]').value;
    const p2 = this.querySelector('[name="password_confirm"]').value;
    if (p1 !== p2) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok!');
    }
});
</script>
</body>
</html>
