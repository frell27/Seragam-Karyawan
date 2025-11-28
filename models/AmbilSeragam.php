<?php
/**
 * AmbilSeragam Model
 * Handles uniform pickup history
 */

class AmbilSeragam {
    private $conn;
    private $table_name = "ambil_seragam";

    public $id;
    public $karyawan_id;
    public $seragam_id;
    public $tanggal_ambil;
    public $keterangan;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create new record
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (karyawan_id, seragam_id, keterangan) 
                  VALUES (:karyawan_id, :seragam_id, :keterangan)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->karyawan_id = htmlspecialchars(strip_tags($this->karyawan_id));
        $this->seragam_id = htmlspecialchars(strip_tags($this->seragam_id));
        $this->keterangan = htmlspecialchars(strip_tags($this->keterangan ?? ''));

        // Bind parameters
        $stmt->bindParam(":karyawan_id", $this->karyawan_id);
        $stmt->bindParam(":seragam_id", $this->seragam_id);
        $stmt->bindParam(":keterangan", $this->keterangan);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get all records
     * @return PDOStatement
     */
    public function getAll() {
        $query = "SELECT a.*, k.nama, k.kode_karyawan, k.divisi, 
                  s.nama_seragam, s.ukuran 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN karyawan k ON a.karyawan_id = k.id 
                  LEFT JOIN seragam s ON a.seragam_id = s.id 
                  ORDER BY a.tanggal_ambil DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Get records by karyawan_id
     * @return PDOStatement
     */
    public function getByKaryawan() {
        $query = "SELECT a.*, s.nama_seragam, s.ukuran 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN seragam s ON a.seragam_id = s.id 
                  WHERE a.karyawan_id = :karyawan_id 
                  ORDER BY a.tanggal_ambil DESC";

        $stmt = $this->conn->prepare($query);
        $this->karyawan_id = htmlspecialchars(strip_tags($this->karyawan_id));
        $stmt->bindParam(":karyawan_id", $this->karyawan_id);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Get total count
     * @return int
     */
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total'] ?? 0;
    }
}
    