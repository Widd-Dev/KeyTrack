# KeyTrack UNUGHA - Sistem Administrasi Peminjaman Kunci Ruangan

## Deskripsi Proyek

**KeyTrack UNUGHA** adalah aplikasi web modern dan responsif untuk mengelola peminjaman dan pengembalian kunci ruangan di Universitas Nahdlatul Ulama Al Ghazali Cilacap (UNUGHA). Sistem ini dirancang untuk memudahkan administrasi peminjaman kunci, tracking kunci, dan pelaporan kegiatan peminjaman.

## Fitur Utama

### 1. **Dashboard**
- Statistik real-time: Total Pengguna, Ruangan, Kunci, Status Kunci
- Grafik peminjaman bulanan dengan Chart.js
- Pie chart status kunci (Tersedia/Dipinjam/Rusak)
- Kalender interaktif dengan bulan berjalan
- Jam digital real-time
- Activity log terbaru

### 2. **Manajemen Data**
- **Data Pengguna**: CRUD, Search, Pagination, Role Management
- **Data Ruangan**: Kelola ruangan per gedung dan lantai
- **Data Kunci**: Manajemen kunci dengan QR Code, status tracking

### 3. **Peminjaman & Pengembalian**
- Form peminjaman dengan validasi data
- Tracking status peminjaman
- Sistem denda otomatis untuk keterlambatan
- Form pengembalian dengan perhitungan denda

### 4. **Riwayat & Laporan**
- Riwayat lengkap peminjaman dan pengembalian
- Filter berdasarkan tanggal dan status
- Export ke CSV dan PDF
- Laporan peminjaman bulanan
- Laporan denda dan kerusakan

### 5. **Manajemen Akun**
- Profile user dengan avatar
- Edit profil dan informasi akun
- Ubah password dengan validasi
- Sistem autentikasi yang aman

## Teknologi yang Digunakan

### Frontend
- **HTML5**: Struktur markup semantik
- **CSS3**: Styling modern dengan custom properties
- **JavaScript Vanilla**: Interaktivitas tanpa framework
- **Bootstrap 5**: Responsive design framework
- **Chart.js**: Visualisasi data dan grafik
- **Font Awesome 6**: Icon library

### Backend (Siap Diintegrasikan)
- **PHP Native**: Server-side processing
- **MySQL**: Database management
- **XAMPP**: Local development server

## Struktur Project

```
keytrack-unugha1/
│
├── assets/
│   ├── css/
│   │   ├── style.css              # Global styles
│   │   ├── login.css              # Login page styles
│   │   ├── dashboard.css          # Dashboard styles
│   │   ├── users.css              # Data table styles
│   │   ├── ruangan.css            # Room page styles
│   │   ├── kunci.css              # Key page styles
│   │   ├── peminjaman.css         # Borrowing page styles
│   │   └── laporan.css            # Report page styles
│   │
│   ├── js/
│   │   ├── app.js                 # Global JavaScript functions
│   │   ├── dashboard.js           # Dashboard functionality
│   │   ├── users.js               # Data table functions
│   │   ├── peminjaman.js          # Borrowing form handler
│   │   ├── laporan.js             # Report functions
│   │   ├── ruangan.js             # Room functions
│   │   └── kunci.js               # Key functions
│   │
│   ├── images/                    # Image storage
│   ├── icons/                     # Custom icons
│   └── fonts/                     # Custom fonts
│
├── auth/
│   ├── login.php                  # Login page template
│   ├── cek_login.php              # Login validation processor
│   └── logout.php                 # Logout handler
│
├── config/
│   └── koneksi.php                # Database connection & utilities
│
├── database/
│   └── keytrack_unugha.sql        # Complete database schema
│
├── includes/
│   ├── header.php                 # HTML header & meta tags
│   ├── navbar.php                 # Top navigation bar
│   ├── sidebar.php                # Left sidebar menu
│   ├── footer.php                 # Footer & scripts
│   └── session.php                # Session handler
│
├── pages/
│   ├── dashboard.php              # Main dashboard
│   ├── users.php                  # User management
│   ├── ruangan.php                # Room management
│   ├── kunci.php                  # Key management
│   ├── peminjaman.php             # Borrowing form & list
│   ├── pengembalian.php           # Return process
│   ├── riwayat.php                # History/Activity log
│   ├── laporan.php                # Reports
│   └── profile.php                # User profile
│
├── index.php                      # Main entry point
├── login.php                      # Login page
└── README.md                      # This file
```

## Panduan Instalasi

### 1. **Persiapan**
- Pastikan XAMPP sudah terinstall
- Aktifkan Apache dan MySQL di XAMPP Control Panel

### 2. **Download/Copy Project**
```bash
cd c:\xampp\htdocs
# Copy folder keytrack-unugha1 ke direktori ini
```

### 3. **Setup Database**
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru atau import file `database/keytrack_unugha.sql`
3. Jalankan script SQL untuk membuat tabel

### 4. **Konfigurasi Database**
- Edit file `config/koneksi.php`
- Sesuaikan kredensial database jika diperlukan:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'root');
  define('DB_PASS', '');
  define('DB_NAME', 'keytrack_unugha');
  ```

### 5. **Akses Aplikasi**
- Buka browser dan navigasi ke: `http://localhost/keytrack-unugha1`
- Akan diarahkan ke halaman login

## Login Demo

**Username**: `admin`  
**Password**: `admin123`

## Panduan Penggunaan

### Login
1. Masukkan username dan password
2. Centang "Ingat saya" untuk menyimpan preferensi (opsional)
3. Klik tombol "Masuk"

### Dashboard
- Lihat statistik real-time di stat cards
- Monitor grafik peminjaman bulanan
- Pantau status kunci dengan pie chart
- Check aktivitas terbaru di activity log

### Manajemen Data
1. Pilih menu di sidebar (Data Pengguna, Data Ruangan, Data Kunci)
2. Gunakan search bar untuk mencari data
3. Klik tombol "Tambah" untuk menambah data baru
4. Gunakan action buttons (Edit/Hapus) untuk modifikasi
5. Export data ke CSV dengan tombol "Export"

### Peminjaman Kunci
1. Navigasi ke menu "Peminjaman"
2. Isi form dengan data peminjam
3. Pilih ruangan dan kunci yang akan dipinjam
4. Set tanggal dan waktu peminjaman
5. Tentukan batas pengembalian
6. Klik "Catat Peminjaman"

### Pengembalian Kunci
1. Navigasi ke menu "Pengembalian"
2. Lihat daftar kunci yang masih dipinjam
3. Klik tombol "Kembalikan"
4. Input tanggal pengembalian dan kondisi kunci
5. Sistem otomatis menghitung denda jika terlambat
6. Klik "Proses Pengembalian"

### Laporan
1. Navigasi ke menu "Laporan"
2. Set filter tanggal dan tipe laporan
3. Klik "Generate Laporan"
4. Export ke CSV atau Print laporan

## Integrasi PHP & MySQL (Instruksi Lanjutan)

### Struktur Query yang Siap Diintegrasikan

Setiap halaman sudah disiapkan dengan:
- **ID unik** untuk setiap elemen form
- **Nama atribut** yang konsisten untuk query binding
- **Data dummy** yang mudah diganti dengan query MySQL

### Contoh Integrasi (Halaman Users):

```php
// Dapatkan data dari database
$query = "SELECT * FROM users LIMIT 10";
$result = $conn->query($query);

// Replace loop di tbody
while($row = $result->fetch_assoc()) {
    ?>
    <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['username']; ?></td>
        <!-- ... dst -->
    </tr>
    <?php
}
```

## Konvensi Kode

### Naming Conventions
- **Variables**: `$snake_case` (PHP), `camelCase` (JavaScript)
- **Functions**: `functionName()` (lowercase untuk utilities)
- **Classes**: `ClassName` (PascalCase)
- **Database**: `table_name_lowercase`

### Struktur Form
- Setiap input memiliki `name` attribute untuk binding
- Validasi client-side dengan HTML5 attributes
- Validasi server-side saat diintegrasikan PHP

### Error Handling
- Alert messages untuk sukses/error sudah built-in
- Gunakan fungsi `showAlert(type, message)` dari app.js
- Validasi form sebelum submit

## Fitur Keamanan (Siap Ditingkatkan)

Untuk meningkatkan keamanan saat production:
1. **Password Hashing**: Gunakan `password_hash()` bukan MD5
2. **SQL Injection**: Gunakan prepared statements
3. **CSRF Protection**: Tambahkan token validation
4. **Session Security**: Set cookie options yang ketat
5. **Input Validation**: Validasi server-side untuk semua input

## Troubleshooting

### Halaman Blank
- Check file path dan nama file
- Pastikan PHP syntax benar
- Lihat error log di console browser (F12)

### Database Connection Error
- Pastikan MySQL service aktif
- Verify credentials di `config/koneksi.php`
- Check database name dan table names

### Chart Tidak Muncul
- Pastikan Chart.js CDN accessible
- Check browser console untuk errors
- Verify canvas element ID sesuai dengan JavaScript

### Responsive Issue
- Gunakan Firefox DevTools atau Chrome DevTools untuk testing
- Test di berbagai ukuran layar
- Check CSS media queries di style.css

## Support & Contact

Untuk pertanyaan dan dukungan:
- Dokumentasi: Baca README.md ini
- Code Comments: Setiap file sudah diberi komentar jelas
- Best Practices: Ikuti struktur yang sudah ada

## Lisensi

Project ini dibuat untuk keperluan akademik di Universitas Nahdlatul Ulama Al Ghazali Cilacap.

---

**Terakhir Diupdate**: 25 Juni 2024  
**Versi**: 1.0.0  
**Status**: Development
