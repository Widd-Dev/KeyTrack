<?php
/**
 * ========================================
 * LOGIN PAGE - KEYTRACK UNUGHA (GREEN THEME)
 * ========================================
 */
session_start();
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
    <title>Login - KeyTrack UNUGHA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a6b3a;
            --bg: #f8fafc;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        
        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .logo { width: 80px; margin-bottom: 24px; }
        h1 { font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
        p.subtitle { color: #64748b; font-size: 14px; margin-bottom: 32px; }

        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: #334155; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        input { width: 100%; padding: 12px 16px 12px 48px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1); }

        .btn-login {
            background: var(--primary);
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover { background: #15803d; transform: translateY(-1px); }

        .demo-info {
            background: #dcfce7;
            padding: 16px;
            border-radius: 12px;
            margin-top: 32px;
            text-align: left;
        }
        .demo-info h4 { font-size: 13px; color: var(--primary); margin-bottom: 8px; }
        .demo-info p { font-size: 12px; color: #334155; line-height: 1.6; }

        .error-msg { background: #fef2f2; color: #ef4444; padding: 12px; border-radius: 8px; margin-bottom: 24px; font-size: 13px; display: none; }
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
                margin: 20px;
                border-radius: 12px;
            }
            h1 { font-size: 20px; }
            p.subtitle { margin-bottom: 24px; }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="assets/images/logo-unugha.png" alt="Logo" class="logo">
        <h1>Masuk ke KeyTrack</h1>
        <p class="subtitle">Sistem Peminjaman Kunci UNUGHA</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="error-msg" style="display: block;">
                <i class="fas fa-exclamation-circle"></i> Username atau password salah!
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
            <div class="error-msg" style="display: block; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;">
                <i class="fas fa-check-circle"></i> Pendaftaran berhasil! Silakan masuk dengan akun baru Anda.
            </div>
        <?php endif; ?>

        <form action="auth/cek_login.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Masukkan username Anda" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang</button>
        </form>

        <p style="margin-top: 20px; font-size: 14px; color: #64748b;">
            Belum punya akun? <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Daftar di sini</a>
        </p>

        <div class="demo-info">
            <p>Universitas Nahdlatul Ulama Al Ghazali Cilacap 2026</p>
        </div>
    </div>

</body>
</html>
