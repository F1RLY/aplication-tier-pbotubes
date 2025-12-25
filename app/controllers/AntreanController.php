<?php
namespace Controllers;
use Config\Database;
use Models\Antrean;

class AntreanController {
    private $db;
    private $antrean;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->antrean = new Antrean($this->db);
    }

    // FUNGSI UTAMA: Mengubah status 'MENUNGGU' -> 'DIPANGGIL'
    public function panggilBerikutnya() {
        try {
            // 1. Selesaikan antrean yang statusnya masih 'DIPANGGIL' sebelumnya
            $this->db->exec("UPDATE antrean SET status = 'SELESAI' WHERE status = 'DIPANGGIL'");

            // 2. Cari 1 antrean paling lama (ID terkecil) yang masih 'MENUNGGU'
            $query = "SELECT id FROM antrean WHERE status = 'MENUNGGU' ORDER BY id ASC LIMIT 1";
            $stmt = $this->db->query($query);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($row) {
                // 3. Update status menjadi 'DIPANGGIL'
                $id = $row['id'];
                $update = $this->db->prepare("UPDATE antrean SET status = 'DIPANGGIL' WHERE id = :id");
                $update->execute(['id' => $id]);

                return ["success" => true, "message" => "Berhasil memanggil antrean ID: $id"];
            }

            return ["success" => false, "message" => "Antrean kosong atau sudah terlayani semua"];
        } catch (\Exception $e) {
            return ["success" => false, "message" => $e->getMessage()];
        }
    }

    public function getSedangDipanggil() {
        $data = $this->antrean->getCalling();
        return $data ? $data : ["nomor" => null, "p_nama" => "Kosong"];
    }

    // Fungsi simpan (yang dipanggil saat klik daftar di Java)
    public function save() {
        $data = json_decode(file_get_contents("php://input"));
        // Logika generate nomor antrean (misal: A-001) bisa ditaruh di sini
        $nomor = "A-" . rand(100, 999); 
        if($this->antrean->save($data->pasien_id, $data->dokter_id, $nomor)) {
            return ["success" => true];
        }
        return ["success" => false];
    }
}