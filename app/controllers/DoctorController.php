<?php
namespace Controllers;
use Config\Database;
use Models\Dokter;

class DoctorController {
    private $db;
    private $dokter;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->dokter = new Dokter($this->db);
    }

    public function getAll() {
        $stmt = $this->dokter->read();
        $data_arr = array();
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $data_arr[] = [
                "id" => (int)$row['id'],
                "nama" => $row['nama'],
                "spesialisasi" => $row['spesialisasi']
            ];
        }
        return ["success" => true, "data" => $data_arr];
    }

    public function save() {
        $data = json_decode(file_get_contents("php://input"));
        if($this->dokter->create($data->nama, $data->spesialisasi)) {
            return ["success" => true, "message" => "Dokter berhasil ditambah"];
        }
        return ["success" => false];
    }

    public function update() {
        $data = json_decode(file_get_contents("php://input"));
        if($this->dokter->update($data->id, $data->nama, $data->spesialisasi)) {
            return ["success" => true, "message" => "Dokter berhasil diupdate"];
        }
        return ["success" => false];
    }

    public function delete() {
        $data = json_decode(file_get_contents("php://input"));
        if($this->dokter->delete($data->id)) {
            return ["success" => true, "message" => "Dokter berhasil dihapus"];
        }
        return ["success" => false];
    }
}