<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware {
    public static function authenticate() {
        $secret_key = "my_secret_key";
        $headers = getallheaders();

        if (isset($headers['Authorization'])) {
            $authorizationHeader = $headers['Authorization'];
            // Dùng str_replace theo yêu cầu đề bài
            $jwt = str_replace('Bearer ', '', $authorizationHeader);

            try {
                // Giải mã Token
                $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
                return $decoded->data; 
            } catch (Exception $e) {
                // Lỗi khi giải mã Token
                http_response_code(401);
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode(array(
                    "message" => "Token không hợp lệ"
                ));
                exit; // Dừng tiến trình
            }
        } else {
            // Không có Header
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(array(
                "message" => "Không tìm thấy token xác thực (Authorization header missing)"
            ));
            exit;
        }
    }
}
?>
