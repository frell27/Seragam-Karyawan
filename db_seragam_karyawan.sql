-- Sistem Pengambilan Seragam Karyawan
-- Database Schema

-- Database Creation
CREATE DATABASE IF NOT EXISTS db_seragam_karyawan;
USE db_seragam_karyawan;

-- Tabel Users (untuk login karyawan dan admin)
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  role ENUM('karyawan', 'admin') DEFAULT 'karyawan',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_username (username),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Karyawan (data lengkap karyawan)
CREATE TABLE IF NOT EXISTS karyawan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  kode_karyawan VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(200) NOT NULL,
  nik VARCHAR(50) NOT NULL UNIQUE,
  divisi VARCHAR(100) NOT NULL,
  ukuran_seragam ENUM('S', 'M', 'L', 'XL', 'XXL', 'XXXL') NOT NULL,
  status_seragam ENUM('BELUM AMBIL', 'SUDAH AMBIL') DEFAULT 'BELUM AMBIL',
  foto_profile VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_kode_karyawan (kode_karyawan),
  INDEX idx_nik (nik),
  INDEX idx_status (status_seragam)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Seragam (data seragam dan stok)
CREATE TABLE IF NOT EXISTS seragam (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_seragam VARCHAR(200) NOT NULL,
  ukuran ENUM('S', 'M', 'L', 'XL', 'XXL', 'XXXL') NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  kode_barcode VARCHAR(100) DEFAULT NULL,
  deskripsi TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_ukuran (ukuran),
  INDEX idx_kode_barcode (kode_barcode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Ambil Seragam (riwayat pengambilan)
CREATE TABLE IF NOT EXISTS ambil_seragam (
  id INT PRIMARY KEY AUTO_INCREMENT,
  karyawan_id INT NOT NULL,
  seragam_id INT NOT NULL,
  tanggal_ambil TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  keterangan TEXT DEFAULT NULL,
  FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE,
  FOREIGN KEY (seragam_id) REFERENCES seragam(id) ON DELETE CASCADE,
  INDEX idx_karyawan_id (karyawan_id),
  INDEX idx_seragam_id (seragam_id),
  INDEX idx_tanggal_ambil (tanggal_ambil)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Admin Account
INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@seragam.com', 'admin');
-- Password default: password

-- Insert Sample Data Seragam
INSERT INTO seragam (nama_seragam, ukuran, stok, kode_barcode, deskripsi) VALUES
('Seragam Kerja Formal', 'S', 50, 'SRG-S-001', 'Seragam kerja formal ukuran S'),
('Seragam Kerja Formal', 'M', 100, 'SRG-M-001', 'Seragam kerja formal ukuran M'),
('Seragam Kerja Formal', 'L', 100, 'SRG-L-001', 'Seragam kerja formal ukuran L'),
('Seragam Kerja Formal', 'XL', 80, 'SRG-XL-001', 'Seragam kerja formal ukuran XL'),
('Seragam Kerja Formal', 'XXL', 50, 'SRG-XXL-001', 'Seragam kerja formal ukuran XXL'),
('Seragam Kerja Formal', 'XXXL', 30, 'SRG-XXXL-001', 'Seragam kerja formal ukuran XXXL');

-- Insert Sample Karyawan (for testing)
INSERT INTO users (username, password, email, role) VALUES
('KRY001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'karyawan001@seragam.com', 'karyawan');

INSERT INTO karyawan (user_id, kode_karyawan, nama, nik, divisi, ukuran_seragam, status_seragam) VALUES
(2, 'KRY001', 'John Doe', '3201234567890001', 'IT Department', 'L', 'BELUM AMBIL');
