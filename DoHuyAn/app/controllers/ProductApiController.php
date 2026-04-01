<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

class ProductApiController {
    private $productModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        header('Content-Type: application/json; charset=UTF-8');
    }

    // GET: /api/product/index
    public function index() {
        $products = $this->productModel->getProducts();
        echo json_encode($products);
    }

    // GET: /api/product/show/{id}
    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy sản phẩm']);
        }
    }

    // POST: /api/product/store
    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        $result = $this->productModel->addProduct($data);

        if (is_array($result)) {
            http_response_code(400); // Lỗi dữ liệu đầu vào
            echo json_encode(['errors' => $result]);
        } else {
            http_response_code(201); // Created thành công
            echo json_encode(['message' => 'Thêm sản phẩm thành công']);
        }
    }

    // PUT: /api/product/update/{id}
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $result = $this->productModel->updateProduct($id, $data);

        if (is_array($result)) {
            http_response_code(400);
            echo json_encode(['errors' => $result]);
        } elseif ($result) {
            echo json_encode(['message' => 'Cập nhật thành công']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Cập nhật thất bại']);
        }
    }

    // DELETE: /api/product/destroy/{id}
    public function destroy($id) {
        if ($this->productModel->deleteProduct($id)) {
            echo json_encode(['message' => 'Xóa sản phẩm thành công']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Xóa thất bại']);
        }
    }
}
?>