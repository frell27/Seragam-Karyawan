<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Karyawan.php';
require_once __DIR__ . '/../models/Seragam.php';
require_once __DIR__ . '/../models/AmbilSeragam.php';

/**
 * AdminController
 * Handles admin operations
 */

class AdminController {
    private $db;
    private $user;
    private $karyawan;
    private $seragam;
    private $ambilSeragam;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->karyawan = new Karyawan($this->db);
        $this->seragam = new Seragam($this->db);
        $this->ambilSeragam = new AmbilSeragam($this->db);
    }

    /**
     * Get all karyawan
     */
    public function getAllKaryawan() {
        try {
            $stmt = $this->karyawan->getAll();
            $karyawan_arr = [];

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $karyawan_arr[] = $row;
            }

            return [
                'success' => true,
                'data' => $karyawan_arr
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create new karyawan
     */
    public function createKaryawan($data) {
        try {
            $this->db->beginTransaction();

            // Create user account
            $this->user->username = $data['kode_karyawan'];
            $this->user->email = $data['email'];
            $this->user->password = 'password123';
            $this->user->role = 'karyawan';

            if(!$this->user->register()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal membuat akun karyawan!'
                ];
            }

            // Create karyawan record
            $this->karyawan->user_id = $this->user->id;
            $this->karyawan->kode_karyawan = $data['kode_karyawan'];
            $this->karyawan->nama = $data['nama'];
            $this->karyawan->nik = $data['nik'];
            $this->karyawan->divisi = $data['divisi'];
            $this->karyawan->ukuran_seragam = $data['ukuran_seragam'];
            $this->karyawan->status_seragam = 'BELUM AMBIL';

            if(!$this->karyawan->create()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal membuat data karyawan!'
                ];
            }

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Karyawan berhasil ditambahkan!'
            ];

        } catch(Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update karyawan
     */
    public function updateKaryawan($data) {
        try {
            $this->karyawan->id = $data['id'];
            $this->karyawan->nama = $data['nama'];
            $this->karyawan->nik = $data['nik'];
            $this->karyawan->divisi = $data['divisi'];
            $this->karyawan->ukuran_seragam = $data['ukuran_seragam'];
            $this->karyawan->status_seragam = $data['status_seragam'];

            if($this->karyawan->update()) {
                return [
                    'success' => true,
                    'message' => 'Data karyawan berhasil diupdate!'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal update data karyawan!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete karyawan
     */
    public function deleteKaryawan($id) {
        try {
            $this->karyawan->id = $id;
            if($this->karyawan->delete()) {
                return [
                    'success' => true,
                    'message' => 'Karyawan berhasil dihapus!'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menghapus karyawan!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get all seragam
     */
    public function getAllSeragam() {
        try {
            $stmt = $this->seragam->getAll();
            $seragam_arr = [];

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $seragam_arr[] = $row;
            }

            return [
                'success' => true,
                'data' => $seragam_arr
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create new seragam
     */
    public function createSeragam($data) {
        try {
            $this->seragam->nama_seragam = $data['nama_seragam'];
            $this->seragam->ukuran = $data['ukuran'];
            $this->seragam->stok = $data['stok'];
            $this->seragam->kode_barcode = $data['kode_barcode'] ?? '';
            $this->seragam->deskripsi = $data['deskripsi'] ?? '';

            if($this->seragam->create()) {
                return [
                    'success' => true,
                    'message' => 'Seragam berhasil ditambahkan!'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menambahkan seragam!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update seragam
     */
    public function updateSeragam($data) {
        try {
            $this->seragam->id = $data['id'];
            $this->seragam->nama_seragam = $data['nama_seragam'];
            $this->seragam->ukuran = $data['ukuran'];
            $this->seragam->stok = $data['stok'];
            $this->seragam->kode_barcode = $data['kode_barcode'] ?? '';
            $this->seragam->deskripsi = $data['deskripsi'] ?? '';

            if($this->seragam->update()) {
                return [
                    'success' => true,
                    'message' => 'Data seragam berhasil diupdate!'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal update data seragam!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete seragam
     */
    public function deleteSeragam($id) {
        try {
            $this->seragam->id = $id;
            if($this->seragam->delete()) {
                return [
                    'success' => true,
                    'message' => 'Seragam berhasil dihapus!'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menghapus seragam!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get all riwayat pengambilan
     */
    public function getRiwayatPengambilan() {
        try {
            $stmt = $this->ambilSeragam->getAll();
            $riwayat_arr = [];

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $riwayat_arr[] = $row;
            }

            return [
                'success' => true,
                'data' => $riwayat_arr
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get dashboard stats
     */
    public function getDashboardStats() {
        try {
            $stats = [];

            // Total karyawan
            $query = "SELECT COUNT(*) as total FROM karyawan";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_karyawan'] = $row['total'];

            // Karyawan sudah ambil
            $query = "SELECT COUNT(*) as total FROM karyawan WHERE status_seragam = 'SUDAH AMBIL'";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['sudah_ambil'] = $row['total'];

            // Karyawan belum ambil
            $query = "SELECT COUNT(*) as total FROM karyawan WHERE status_seragam = 'BELUM AMBIL'";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['belum_ambil'] = $row['total'];

            // Total seragam
            $query = "SELECT SUM(stok) as total FROM seragam";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_stok'] = $row['total'] ?? 0;

            return [
                'success' => true,
                'data' => $stats
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
