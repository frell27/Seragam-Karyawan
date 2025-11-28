<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Karyawan.php';

/**
 * AuthController
 * Handles authentication operations
 */

class AuthController {
    private $db;
    private $user;
    private $karyawan;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->karyawan = new Karyawan($this->db);
    }

    /**
     * Register new karyawan
     */
    public function register($data) {
        try {
            // Validate input
            if(empty($data['username']) || empty($data['email']) || 
               empty($data['password']) || empty($data['confirm_password']) ||
               empty($data['nama']) || empty($data['nik']) || 
               empty($data['divisi']) || empty($data['ukuran_seragam'])) {
                return [
                    'success' => false,
                    'message' => 'Semua field harus diisi!'
                ];
            }

            // Validate password match
            if($data['password'] !== $data['confirm_password']) {
                return [
                    'success' => false,
                    'message' => 'Password dan konfirmasi password tidak cocok!'
                ];
            }

            // Check if username exists
            $this->user->username = $data['username'];
            if($this->user->usernameExists()) {
                return [
                    'success' => false,
                    'message' => 'Username sudah digunakan!'
                ];
            }

            // Check if email exists
            $this->user->email = $data['email'];
            if($this->user->emailExists()) {
                return [
                    'success' => false,
                    'message' => 'Email sudah digunakan!'
                ];
            }

            // Generate kode_karyawan
            $kode_karyawan = $this->generateKodeKaryawan();

            // Create user account
            $this->user->username = $data['username'];
            $this->user->email = $data['email'];
            $this->user->password = $data['password'];
            $this->user->role = 'karyawan';

            if($this->user->register()) {
                // Create karyawan record
                $this->karyawan->user_id = $this->user->id;
                $this->karyawan->kode_karyawan = $kode_karyawan;
                $this->karyawan->nama = $data['nama'];
                $this->karyawan->nik = $data['nik'];
                $this->karyawan->divisi = $data['divisi'];
                $this->karyawan->ukuran_seragam = $data['ukuran_seragam'];
                $this->karyawan->status_seragam = 'BELUM AMBIL';

                if($this->karyawan->create()) {
                    return [
                        'success' => true,
                        'message' => 'Registrasi berhasil! Kode Karyawan Anda: ' . $kode_karyawan,
                        'kode_karyawan' => $kode_karyawan
                    ];
                }
            }

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat registrasi!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Login user
     */
    public function login($data) {
        try {
            // Validate input
            if(empty($data['username']) || empty($data['password'])) {
                return [
                    'success' => false,
                    'message' => 'Username dan password harus diisi!'
                ];
            }

            $this->user->username = $data['username'];
            $this->user->password = $data['password'];

            if($this->user->login()) {
                // Set session
                session_start();
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['email'] = $this->user->email;
                $_SESSION['role'] = $this->user->role;

                // Get karyawan data if role is karyawan
                if($this->user->role === 'karyawan') {
                    $this->karyawan->user_id = $this->user->id;
                    if($this->karyawan->getByUserId()) {
                        $_SESSION['karyawan_id'] = $this->karyawan->id;
                        $_SESSION['kode_karyawan'] = $this->karyawan->kode_karyawan;
                    }
                }

                return [
                    'success' => true,
                    'message' => 'Login berhasil!',
                    'role' => $this->user->role
                ];
            }

            return [
                'success' => false,
                'message' => 'Username atau password salah!'
            ];

        } catch(Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        return [
            'success' => true,
            'message' => 'Logout berhasil!'
        ];
    }

    /**
     * Generate unique kode_karyawan
     */
    private function generateKodeKaryawan() {
        $prefix = 'KRY';
        $query = "SELECT COUNT(*) as total FROM karyawan";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $number = str_pad($row['total'] + 1, 3, '0', STR_PAD_LEFT);
        return $prefix . $number;
    }
}
