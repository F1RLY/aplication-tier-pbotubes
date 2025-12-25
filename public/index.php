<?php
/**
 * PINTU UTAMA API (ROUTER)
 */

// 1. SET HEADER (Agar bisa diakses oleh aplikasi Java dan formatnya JSON)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. AUTOLOADER (Mencari class secara otomatis di folder 'app')
spl_autoload_register(function ($class) {
    // Mengubah namespace 'Controllers\PasienController' menjadi 'app/Controllers/PasienController.php'
    $path = __DIR__ . '/../app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

// 3. TANGKAP URL (Melihat apa yang diminta user, misal: /pasien)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);
$endpoint = end($uri); // Mengambil kata terakhir di URL

// 4. LOGIKA ROUTING (Mengarahkan ke Controller yang benar)
try {
    if ($endpoint == 'pasien') {
        $controller = new \Controllers\PasienController();
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST') {
            echo json_encode($controller->save());
        } else if ($method === 'PUT') {
            echo json_encode($controller->update());
        } else if ($method === 'DELETE') {
            echo json_encode($controller->delete());
        } else {
            echo json_encode($controller->getAll());
            }

    } else if ($endpoint == 'dokter') {

    $controller = new \Controllers\DoctorController();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {
        echo json_encode($controller->save());
    } else if ($method === 'PUT') {
        echo json_encode($controller->update());
    } else if ($method === 'DELETE') {
        echo json_encode($controller->delete());
    } else {
        echo json_encode($controller->getAll());
    }

    } else if (in_array('antrean', $uri)) {
        $controller = new \Controllers\AntreanController();
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        if ($method === 'POST') {
            // Cek apakah Java memanggil /antrean/next
            if (strpos($requestUri, '/next') !== false) {
                echo json_encode($controller->panggilBerikutnya());
            } else {
                echo json_encode($controller->save());
            }
        } else if ($method === 'GET') {
            // Cek apakah Java memanggil /antrean/current (untuk monitor)
            if (strpos($requestUri, '/current') !== false) {
                echo json_encode($controller->getSedangDipanggil());
            } else {
                echo json_encode(["message" => "Method GET antrean belum dibuat"]);
            }
        }
    }else {
        // Jika endpoint tidak terdaftar (404)
        http_response_code(404);
        echo json_encode([
            "success" => false, 
            "message" => "Endpoint '$endpoint' tidak ditemukan atau belum dibuat."
        ]);
    }
} catch (\Exception $e) {
    // Jika ada error koding di sisi PHP (500)
    http_response_code(500);
    echo json_encode([
        "success" => false, 
        "message" => "Terjadi kesalahan server: " . $e->getMessage()
    ]);
}