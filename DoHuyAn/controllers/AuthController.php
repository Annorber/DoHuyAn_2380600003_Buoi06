<?php
use Firebase\JWT\JWT;

class AuthController {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }

    // $data được truyền từ index.php với input json parsed từ stream "php://input"
    public function login($data) {
        $email = isset($data['email']) ? trim($data['email']) : '';
        $password = isset($data['password']) ? trim($data['password']) : '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(["message" => "Vui lòng truyền đúng JSON có 'email' và 'password'."]);
            exit;
        }

        // Truy vấn CSDL
        $userModel = new UserModel($this->db);
        $user = $userModel->findByEmail($email);

        $isValid = false;
        if ($user) {
            // Trường hợp 1: Nếu mật khẩu trong Database băm bằng hệ hàm password_hash của PHP (Chuẩn bảo mật)
            if (password_verify($password, $user['password'])) {
                $isValid = true;
            } 
            // Trường hợp 2: Nếu đồ án cũ bạn rải thẳng mật khẩu dạng Text thuần (Không khuyến khích)
            else if ($password === $user['password']) {
                $isValid = true;
            }
        }

        if ($isValid) {
            // Đăng nhập đúng, sinh Token chứa ID thực của account
            $secret_key = "my_secret_key";
            $issued_at = time();             
            $expiration_time = time() + 3600; // 1 Giờ

            $payload = array(
                "iss" => "http://localhost",
                "aud" => "http://localhost",
                "iat" => $issued_at,
                "exp" => $expiration_time,
                "data" => array(
                    "id"    => (int) $user['id'],
                    "name"  => $user['name'] ?? 'Guest User',
                    "email" => $user['email'],
                    "role"  => $user['role'] ?? 'user'  // Đưa role vào token để JS phân quyền
                )
            );

            // Mã hóa JWT
            $jwt = JWT::encode($payload, $secret_key, 'HS256');

            http_response_code(200);
            echo json_encode(array(
                "status"  => "success",
                "message" => "Đăng nhập MySQL thành công! Xin chào " . ($user['name'] ?? $user['email']),
                "token"   => $jwt
            ));
        } else {
            // Sai User hoặc Pass
            http_response_code(401);
            echo json_encode(["message" => "Đăng nhập thất bại. Tài khoản email hoặc mật khẩu không đúng."]);
        }
        exit;
    }
}
?>
