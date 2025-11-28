# Sistem Pengambilan Seragam Karyawan - PHP OOP Native

Website lengkap untuk sistem pengambilan seragam karyawan menggunakan **PHP OOP Native** dengan fitur barcode scanner (Html5Qrcode).

## 🚀 Fitur Utama

### ✅ Fitur Karyawan
- **Register & Login** - Pendaftaran akun karyawan baru
- **Scan Barcode** - Scan barcode menggunakan kamera HP/laptop (Html5Qrcode)
- **Tampilan Data** - Melihat data karyawan setelah scan berhasil
- **Ambil Seragam** - Tombol untuk mengambil seragam dengan auto-update status & stok
- **Halaman Sukses** - Konfirmasi pengambilan seragam

### ✅ Fitur Admin
- **Dashboard** - Statistik lengkap sistem
- **Manajemen Karyawan** - CRUD data karyawan
- **Manajemen Seragam** - CRUD data seragam & stok
- **Update Status Manual** - Mengubah status seragam karyawan
- **Riwayat Pengambilan** - Melihat history pengambilan seragam
- **Auto-Refresh** - Dashboard update otomatis setiap 5 detik

## 📦 Teknologi yang Digunakan

- **Backend:** PHP Native OOP
- **Database:** MySQL / PHPMyAdmin
- **Frontend:** Bootstrap 5
- **Barcode Scanner:** Html5Qrcode Library
- **Notifications:** SweetAlert2
- **Icons:** Font Awesome 6

## 🗄️ Struktur Database

Database: `db_seragam_karyawan`

**Tabel:**
1. `users` - Data akun (karyawan & admin)
2. `karyawan` - Data lengkap karyawan
3. `seragam` - Data seragam & stok
4. `ambil_seragam` - Riwayat pengambilan seragam

## 🔧 Instalasi

### 1. Import Database
```sql
-- Import file database.sql ke PHPMyAdmin
-- Database akan otomatis terbuat dengan nama: db_seragam_karyawan
```

### 2. Konfigurasi Database
Edit file `config/Database.php`:
```php
private $host = "localhost";
private $db_name = "db_seragam_karyawan";
private $username = "root";  // sesuaikan dengan username MySQL Anda
private $password = "";      // sesuaikan dengan password MySQL Anda
```

### 3. Jalankan Aplikasi
```bash
# Pastikan XAMPP/WAMP sudah running
# Akses di browser:
http://localhost/nama-folder-project/
```

## 👥 Default Account

**Admin:**
- Username: `admin`
- Password: `password`

**Karyawan Sample:**
- Username: `KRY001`
- Password: `password`
- Kode Barcode: `KRY001`

## 📱 Cara Menggunakan

### Untuk Karyawan:
1. **Register** - Daftar akun baru (akan mendapat kode karyawan otomatis)
2. **Login** - Login dengan username/email & password
3. **Scan Barcode** - Arahkan kamera ke barcode kode karyawan atau input manual
4. **Lihat Data** - Data karyawan akan muncul setelah scan berhasil
5. **Ambil Seragam** - Klik tombol "Ambil Seragam" jika status masih BELUM AMBIL
6. **Sukses** - Sistem akan mencatat pengambilan dan update stok

### Untuk Admin:
1. **Login** - Login sebagai admin
2. **Dashboard** - Lihat statistik (total karyawan, yang sudah/belum ambil, total stok)
3. **Data Karyawan** - CRUD karyawan, ubah status manual
4. **Data Seragam** - CRUD seragam, kelola stok
5. **Riwayat** - Lihat history pengambilan seragam real-time

## 📂 Struktur Folder

```
project/
├── config/
│   └── Database.php
├── models/
│   ├── User.php
│   ├── Karyawan.php
│   ├── Seragam.php
│   └── AmbilSeragam.php
├── controllers/
│   ├── AuthController.php
│   ├── KaryawanController.php
│   └── AdminController.php
├── api/
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── logout.php
│   ├── admin/
│   │   ├── karyawan.php
│   │   ├── seragam.php
│   │   ├── riwayat.php
│   │   └── stats.php
│   ├── scan_barcode.php
│   └── ambil_seragam.php
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── karyawan/
│   │   ├── scan.php
│   │   └── success.php
│   └── admin/
│       ├── dashboard.php
│       ├── karyawan.php
│       ├── seragam.php
│       └── riwayat.php
├── database.sql
├── index.php
├── .htaccess
└── README.md
```

## 🎯 Fitur Unggulan

✅ **Real-time Update** - Dashboard admin auto-refresh setiap 5 detik
✅ **Barcode Scanner** - Menggunakan kamera untuk scan barcode
✅ **Input Manual** - Alternatif jika kamera tidak tersedia
✅ **Transaction Safety** - Menggunakan database transaction untuk keamanan data
✅ **Responsive Design** - Mobile-friendly interface
✅ **Security** - Password hashing dengan bcrypt
✅ **Clean Code** - Menggunakan OOP design pattern (MVC-like)
✅ **Auto-Generated Code** - Kode karyawan otomatis (KRY001, KRY002, dst)

## 🔐 Security Features

- Password Hashing (BCrypt)
- Session Management
- SQL Injection Prevention (Prepared Statements)
- XSS Protection (Input Sanitization)
- Admin Authorization Check

## 📝 Notes

- Default password untuk semua akun baru yang dibuat admin: `password123`
- Kode karyawan otomatis generate dengan format: KRY001, KRY002, dst
- Stok seragam otomatis berkurang saat karyawan ambil seragam
- Status karyawan otomatis berubah menjadi "SUDAH AMBIL" setelah pengambilan
- Admin bisa mengubah status karyawan secara manual

## 🎨 Design & UI

- Modern gradient background
- Card-based layout
- Hover effects & animations
- Color-coded status badges
- Responsive sidebar navigation
- Clean and intuitive interface

## 📞 Support

Jika ada pertanyaan atau kendala, silakan hubungi:
- Email: admin@seragam.com
- Developer: AI vibe coded by Biela.dev

---

**Built with ❤️ using PHP OOP Native**

AI vibe coded development by [Biela.dev](https://biela.dev/), powered by [TeachMeCode® Institute](https://teachmecode.ae/)
