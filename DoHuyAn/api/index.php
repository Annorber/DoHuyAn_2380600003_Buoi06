<?php
// Đổi thư mục làm việc (working directory) về thư mục gốc của dự án.
// Điều này giúp các lệnh require_once 'app/config/database.php' bên trong các Model cũ chạy mà không bị sai đường dẫn.
chdir(dirname(__DIR__));

// Thiết lập header mặc định
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 1. Kéo các thư viện & hệ thống kết nối Database gốc của Dự án
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/UserModel.php';
require_once __DIR__ . '/../app/models/ProductModel.php';

require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

// Khởi tạo kết nối CSDL và truyền vào Controller
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(["message" => "Lỗi Máy chủ: Không thể kết nối Cơ sở dữ liệu."]);
    exit;
}

// 2. Lấy tham số và Body Request
$controllerName = isset($_GET['controller']) ? strtolower($_GET['controller']) : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$method = $_SERVER['REQUEST_METHOD'];

// Kỹ thuật lấy Payload dạng JSON thô (Raw JSON từ Postman/Axios/Fetch)
$data = json_decode(file_get_contents("php://input"), true);
// Fallback nếu User gửi dữ liệu dạng form html thường
if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
    $data = $_POST;
}

// 3. Routing Login (KHÔNG BẢO VỆ)
if ($controllerName == 'auth') {
    $auth = new AuthController($db);
    if ($method == 'POST') {
        $auth->login($data); // Hứng dữ liệu truyền vào Login
    } else {
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
    }
    exit;
}

// 4. BẢO VỆ CÁC REST API CÒN LẠI BẰNG JWT MIDDLEWARE
$userData = AuthMiddleware::authenticate();

// 5. Điều phối Controller
if ($controllerName == 'product') {
    $controller = new ProductController($db, $userData);
} elseif ($controllerName == 'category') {
    $controller = new CategoryController(); // Tạm để mock nguyên bản nếu bạn chưa dựng bản CategoryModel PDO
} else {
    http_response_code(404);
    echo json_encode(["message" => "Controller '$controllerName' không tồn tại (404 Not Found)"]);
    exit;
}

// 6. Xử lý HTTP Methods theo REST chuẩn
switch ($method) {
    case 'GET':
        if ($id) {
            $controller->get($id);
        } else {
            // Truyền categoryId vào getAll để lọc (nếu user gõ ?category_id=...)
            $controller->getAll($categoryId);
        }
        break;
        
    case 'POST':
        if (empty($data)) {
            http_response_code(400); 
            echo json_encode(["message" => "Thiếu Body Json Data để thêm mới (400)"]);
            break;
        }
        $controller->create($data);       
        break;
        
    case 'PUT':
        if ($id) {
            $controller->update($id, $data); 
        } else {
            http_response_code(400); 
            echo json_encode(["message" => "Thiếu ID để cập nhật (400)"]);
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->delete($id); 
        } else {
            http_response_code(400); 
            echo json_encode(["message" => "Thiếu ID để xóa (400)"]);
        }
        break;
        
    default:
        http_response_code(405); 
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>
