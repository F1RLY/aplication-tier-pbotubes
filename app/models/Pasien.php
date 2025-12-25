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

    // Tambahkan di dalam class Pasien
public function create($nama, $nik) {
    $query = "INSERT INTO " . $this->table_name . " (nama, nik) VALUES (:nama, :nik)";
    $stmt = $this->conn->prepare($query);

    // Bersihkan data agar aman (Sanitize)
    $nama = htmlspecialchars(strip_tags($nama));
    $nik = htmlspecialchars(strip_tags($nik));

    // Bind data ke query
    $stmt->bindParam(":nama", $nama);
    $stmt->bindParam(":nik", $nik);

    if($stmt->execute()) {
        return true;
    }
    return false;
}

// Fungsi untuk Update
public function update($id, $nama, $nik) {
    $query = "UPDATE " . $this->table_name . " SET nama = :nama, nik = :nik WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":nama", $nama);
    $stmt->bindParam(":nik", $nik);
    $stmt->bindParam(":id", $id);
    return $stmt->execute();
}

// Fungsi untuk Delete
public function delete($id) {
    $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    return $stmt->execute();
}

}