<?php
/**
 * Seragam Model
 * Handles uniform data operations
 */

class Seragam {
    private $conn;
    private $table_name = "seragam";

    public $id;
    public $nama_seragam;
    public $ukuran;
    public $stok;
    public $kode_barcode;
    public $deskripsi;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create new seragam
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nama_seragam, ukuran, stok, kode_barcode, deskripsi) 
                  VALUES (:nama_seragam, :ukuran, :stok, :kode_barcode, :deskripsi)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->nama_seragam = htmlspecialchars(strip_tags($this->nama_seragam));
        $this->ukuran = htmlspecialchars(strip_tags($this->ukuran));
        $this->stok = htmlspecialchars(strip_tags($this->stok));
        $this->kode_barcode = htmlspecialchars(strip_tags($this->kode_barcode ?? ''));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi ?? ''));

        // Bind parameters
        $stmt->bindParam(":nama_seragam", $this->nama_seragam);
        $stmt->bindParam(":ukuran", $this->ukuran);
        $stmt->bindParam(":stok", $this->stok);
        $stmt->bindParam(":kode_barcode", $this->kode_barcode);
        $stmt->bindParam(":deskripsi", $this->deskripsi);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get all seragam
     * @return PDOStatement
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Get seragam by ukuran
     * @return PDOStatement
     */
    public function getByUkuran() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE ukuran = :ukuran AND stok > 0 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $this->ukuran = htmlspecialchars(strip_tags($this->ukuran));
        $stmt->bindParam(":ukuran", $this->ukuran);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Get seragam by ID
     * @return bool
     */
    public function getById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->nama_seragam = $row['nama_seragam'];
            $this->ukuran = $row['ukuran'];
            $this->stok = $row['stok'];
            $this->kode_barcode = $row['kode_barcode'];
            $this->deskripsi = $row['deskripsi'];
            return true;
        }

        return false;
    }

    /**
     * Update seragam
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_seragam = :nama_seragam, ukuran = :ukuran, 
                      stok = :stok, kode_barcode = :kode_barcode, deskripsi = :deskripsi 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->nama_seragam = htmlspecialchars(strip_tags($this->nama_seragam));
        $this->ukuran = htmlspecialchars(strip_tags($this->ukuran));
        $this->stok = htmlspecialchars(strip_tags($this->stok));
        $this->kode_barcode = htmlspecialchars(strip_tags($this->kode_barcode ?? ''));
        $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi ?? ''));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind parameters
        $stmt->bindParam(":nama_seragam", $this->nama_seragam);
        $stmt->bindParam(":ukuran", $this->ukuran);
        $stmt->bindParam(":stok", $this->stok);
        $stmt->bindParam(":kode_barcode", $this->kode_barcode);
        $stmt->bindParam(":deskripsi", $this->deskripsi);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Update stok (decrease when taken)
     * @return bool
     */
    public function decreaseStok() {
        $query = "UPDATE " . $this->table_name . " 
                  SET stok = stok - 1 
                  WHERE id = :id AND stok > 0";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Delete seragam
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}
