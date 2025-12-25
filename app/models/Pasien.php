<?php
namespace Models;

use PDO;

class Pasien {
    private $conn;
    private $table_name = "pasien";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Fungsi untuk mengambil semua data pasien
    public function read() {
        $query = "SELECT id, nama, nik FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}