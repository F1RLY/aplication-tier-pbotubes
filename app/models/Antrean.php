<?php
namespace Models;

class Antrean {
    private $conn;
    private $table = "antrean";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Mengambil antrean yang sedang dipanggil untuk ditampilkan di Monitor
    public function getCalling() {
        $query = "SELECT a.nomor, p.nama as p_nama, d.nama as d_nama 
                  FROM " . $this->table . " a
                  JOIN pasien p ON a.pasien_id = p.id
                  JOIN dokter d ON a.dokter_id = d.id
                  WHERE a.status = 'DIPANGGIL' 
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Simpan antrean baru (Status default: MENUNGGU)
    public function save($pasien_id, $dokter_id, $nomor) {
        $query = "INSERT INTO " . $this->table . " (pasien_id, dokter_id, nomor, status) 
                  VALUES (:p_id, :d_id, :no, 'MENUNGGU')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'p_id' => $pasien_id,
            'd_id' => $dokter_id,
            'no'   => $nomor
        ]);
    }
}