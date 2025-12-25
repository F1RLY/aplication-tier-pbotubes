<?php
namespace Controllers;

use Config\Database;
use Models\Pasien;

class PasienController {
    public function getAll() {
        $database = new Database();
        $db = $database->getConnection();
        $pasien = new Pasien($db);

        $stmt = $pasien->read();
        $num = $stmt->rowCount();

        if($num > 0) {
            $pasien_arr = array();
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                extract($row);
                $pasien_item = array(
                    "id" => (int)$id,
                    "nama" => $nama,
                    "nik" => $nik
                );
                array_push($pasien_arr, $pasien_item);
            }
            return ["success" => true, "data" => $pasien_arr];
        } else {
            return ["success" => true, "data" => [], "message" => "Data kosong"];
        }
    }

    // Tambahkan di dalam class PasienController
    public function save() {
        // Ambil data JSON yang dikirim oleh Java
        $data = json_decode(file_get_contents("php://input"));

        if(!empty($data->nama) && !empty($data->nik)) {
            $database = new Database();
            $db = $database->getConnection();
            $pasien = new \Models\Pasien($db);

            if($pasien->create($data->nama, $data->nik)) {
                return ["success" => true, "message" => "Pasien berhasil ditambahkan"];
            }
        }
        return ["success" => false, "message" => "Gagal menambahkan pasien. Data tidak lengkap."];
    }

    public function update() {
    $data = json_decode(file_get_contents("php://input"));
    if(!empty($data->id) && !empty($data->nama) && !empty($data->nik)) {
        $database = new \Config\Database();
        $db = $database->getConnection();
        $pasien = new \Models\Pasien($db);
        if($pasien->update($data->id, $data->nama, $data->nik)) {
            return ["success" => true, "message" => "Pasien diperbarui"];
        }
    }
    return ["success" => false, "message" => "Gagal update pasien"];
    }

    public function delete() {
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id)) {
            $database = new \Config\Database();
            $db = $database->getConnection();
            $pasien = new \Models\Pasien($db);
            if($pasien->delete($data->id)) {
                return ["success" => true, "message" => "Pasien dihapus"];
            }
        }
        return ["success" => false, "message" => "Gagal hapus pasien"];
    }
}