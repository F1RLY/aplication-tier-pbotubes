<?php
namespace Models;
use PDO;

class Dokter {
    private $conn;
    private $table_name = "dokter";

    public function __construct($db) { $this->conn = $db; }

    public function read() {
        $query = "SELECT id, nama, spesialisasi FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($nama, $spesialisasi) {
        $query = "INSERT INTO " . $this->table_name . " (nama, spesialisasi) VALUES (:nama, :spesialisasi)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":spesialisasi", $spesialisasi);
        return $stmt->execute();
    }

    public function update($id, $nama, $spesialisasi) {
        $query = "UPDATE " . $this->table_name . " SET nama = :nama, spesialisasi = :spesialisasi WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":spesialisasi", $spesialisasi);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}