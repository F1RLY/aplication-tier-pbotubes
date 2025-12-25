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
}