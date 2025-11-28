<?php
/**
 * Karyawan Model
 * Handles employee data operations
 */

class Karyawan {
    private $conn;
    private $table_name = "karyawan";

    public $id;
    public $user_id;
    public $kode_karyawan;
    public $nama;
    public $nik;
    public $divisi;
    public $ukuran_seragam;
    public $status_seragam;
    public $foto_profile;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create new karyawan
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, kode_karyawan, nama, nik, divisi, ukuran_seragam, status_seragam) 
                  VALUES (:user_id, :kode_karyawan, :nama, :nik, :divisi, :ukuran_seragam, :status_seragam)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->nik = htmlspecialchars(strip_tags($this->nik));
        $this->divisi = htmlspecialchars(strip_tags($this->divisi));
        $this->ukuran_seragam = htmlspecialchars(strip_tags($this->ukuran_seragam));
        $this->status_seragam = htmlspecialchars(strip_tags($this->status_seragam ?? 'BELUM AMBIL'));

        // Bind parameters
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":kode_karyawan", $this->kode_karyawan);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":nik", $this->nik);
        $stmt->bindParam(":divisi", $this->divisi);
        $stmt->bindParam(":ukuran_seragam", $this->ukuran_seragam);
        $stmt->bindParam(":status_seragam", $this->status_seragam);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get all karyawan
     * @return PDOStatement
     */
    public function getAll() {
        $query = "SELECT k.*, u.username, u.email 
                  FROM " . $this->table_name . " k 
                  LEFT JOIN users u ON k.user_id = u.id 
                  ORDER BY k.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Get karyawan by kode_karyawan (for barcode scan)
     * @return bool
     */
    public function getByKodeKaryawan() {
        $query = "SELECT k.*, u.username, u.email 
                  FROM " . $this->table_name . " k 
                  LEFT JOIN users u ON k.user_id = u.id 
                  WHERE k.kode_karyawan = :kode_karyawan 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $stmt->bindParam(":kode_karyawan", $this->kode_karyawan);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->nama = $row['nama'];
            $this->nik = $row['nik'];
            $this->divisi = $row['divisi'];
            $this->ukuran_seragam = $row['ukuran_seragam'];
            $this->status_seragam = $row['status_seragam'];
            $this->foto_profile = $row['foto_profile'];
            return true;
        }

        return false;
    }

    /**
     * Get karyawan by user_id
     * @return bool
     */
    public function getByUserId() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = :user_id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->kode_karyawan = $row['kode_karyawan'];
            $this->nama = $row['nama'];
            $this->nik = $row['nik'];
            $this->divisi = $row['divisi'];
            $this->ukuran_seragam = $row['ukuran_seragam'];
            $this->status_seragam = $row['status_seragam'];
            $this->foto_profile = $row['foto_profile'];
            return true;
        }

        return false;
    }

    /**
     * Get karyawan by ID
     * @return bool
     */
    public function getById() {
        $query = "SELECT k.*, u.username, u.email 
                  FROM " . $this->table_name . " k 
                  LEFT JOIN users u ON k.user_id = u.id 
                  WHERE k.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->user_id = $row['user_id'];
            $this->kode_karyawan = $row['kode_karyawan'];
            $this->nama = $row['nama'];
            $this->nik = $row['nik'];
            $this->divisi = $row['divisi'];
            $this->ukuran_seragam = $row['ukuran_seragam'];
            $this->status_seragam = $row['status_seragam'];
            $this->foto_profile = $row['foto_profile'];
            return true;
        }

        return false;
    }

    /**
     * Update karyawan
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama = :nama, nik = :nik, divisi = :divisi, 
                      ukuran_seragam = :ukuran_seragam, status_seragam = :status_seragam 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->nik = htmlspecialchars(strip_tags($this->nik));
        $this->divisi = htmlspecialchars(strip_tags($this->divisi));
        $this->ukuran_seragam = htmlspecialchars(strip_tags($this->ukuran_seragam));
        $this->status_seragam = htmlspecialchars(strip_tags($this->status_seragam));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind parameters
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":nik", $this->nik);
        $stmt->bindParam(":divisi", $this->divisi);
        $stmt->bindParam(":ukuran_seragam", $this->ukuran_seragam);
        $stmt->bindParam(":status_seragam", $this->status_seragam);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Update status seragam
     * @return bool
     */
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status_seragam = :status_seragam 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->status_seragam = htmlspecialchars(strip_tags($this->status_seragam));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":status_seragam", $this->status_seragam);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Delete karyawan
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Check if kode_karyawan exists
     * @return bool
     */
    public function kodeExists() {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE kode_karyawan = :kode_karyawan LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $stmt->bindParam(":kode_karyawan", $this->kode_karyawan);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
