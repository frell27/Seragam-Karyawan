<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Karyawan.php';
require_once __DIR__ . '/../models/Seragam.php';
require_once __DIR__ . '/../models/AmbilSeragam.php';

/**
 * KaryawanController
 * Handles karyawan-related operations
 */

class KaryawanController {
    private $db;
    private $karyawan;
    private $seragam;
    private $ambilSeragam;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->karyawan = new Karyawan($this->db);
        $this->seragam = new Seragam($this->db);
        $this->ambilSeragam = new AmbilSeragam($this->db);
    }

    /**
     * Scan barcode and get karyawan data
     */
    public function scanBarcode($kode_karyawan) {
        try {
            $this->karyawan->kode_karyawan = $kode_karyawan;
            if($this->karyawan->getByKodeKaryawan()) {
                return [
                    'success' => true,
                    'data' => [
                        'id' => $this->karyawan->id,
                        'kode_karyawan' => $this->karyawan->kode_karyawan,
                        'nama' => $this->karyawan->nama,
                        'nik' => $this->karyawan->nik,
                        'divisi' => $this->karyawan->divisi,
                        'ukuran_seragam' => $this->karyawan->ukuran_seragam,
                        'status_seragam' => $this->karyawan->status_seragam
                    ]
                ];
            }

            return [
                'success' => false,
                'message' => 'Karyawan dengan kode ' . $kode_karyawan . ' tidak ditemukan!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process uniform pickup
     */
    public function ambilSeragam($karyawan_id) {
        try {
            $this->db->beginTransaction();

            // Get karyawan data
            $this->karyawan->id = $karyawan_id;
            if(!$this->karyawan->getById()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data karyawan tidak ditemukan!'
                ];
            }

            // Check if already taken
            if($this->karyawan->status_seragam === 'SUDAH AMBIL') {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Anda sudah mengambil seragam!'
                ];
            }

            // Get available seragam by size
            $this->seragam->ukuran = $this->karyawan->ukuran_seragam;
            $stmt = $this->seragam->getByUkuran();
            if($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Maaf, stok seragam ukuran ' . $this->karyawan->ukuran_seragam . ' habis!'
                ];
            }

            $seragam_data = $stmt->fetch(PDO::FETCH_ASSOC);

            // Update karyawan status
            $this->karyawan->status_seragam = 'SUDAH AMBIL';
            if(!$this->karyawan->updateStatus()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal update status karyawan!'
                ];
            }

            // Decrease seragam stock
            $this->seragam->id = $seragam_data['id'];
            if(!$this->seragam->decreaseStok()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal update stok seragam!'
                ];
            }

            // Insert to ambil_seragam table
            $this->ambilSeragam->karyawan_id = $karyawan_id;
            $this->ambilSeragam->seragam_id = $seragam_data['id'];
            $this->ambilSeragam->keterangan = 'Pengambilan seragam via scan barcode';

            if(!$this->ambilSeragam->create()) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal mencatat pengambilan seragam!'
                ];
            }

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Seragam berhasil diambil!',
                'data' => [
                    'nama_seragam' => $seragam_data['nama_seragam'],
                    'ukuran' => $seragam_data['ukuran']
                ]
            ];

        } catch(Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
