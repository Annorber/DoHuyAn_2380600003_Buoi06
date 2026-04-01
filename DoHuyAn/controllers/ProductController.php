<?php
class ProductController {
    private $db;
    private $productModel;
    private $userData; // Data từ JWT lấy được của người sửa, có thể dùng sau này (như phân quyền Admin)

    public function __construct($db, $userData = null) {
        $this->db = $db;
        $this->productModel = new ProductModel($this->db);
        $this->userData = $userData;
    }

    public function getAll($categoryId = null) {
        $products = $this->productModel->getProducts($categoryId);
        
        http_response_code(200); 
        echo json_encode(array(
            "status" => "success",
            "message" => "Lấy danh sách sản phẩm thành công.",
            "data" => $products
        ));
    }

    public function get($id) {
        $product = $this->productModel->getProductById($id);
        
        if ($product) {
            http_response_code(200);
            echo json_encode(array(
                "status" => "success",
                "data" => $product
            ));
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Sản phẩm không tồn tại trong Database."));
        }
    }

    public function create($data) {
        $result = $this->productModel->addProduct($data);
        
        if ($result === true) {
            http_response_code(201); // 201 Created
            echo json_encode(array(
                "status" => "success",
                "message" => "Thêm sản phẩm thành công vào MySQL."
            ));
        } else {
            http_response_code(400);
            echo json_encode(array(
                "status" => "error",
                "message" => "Thêm sản phẩm thất bại do lỗi dữ liệu.",
                "errors" => is_array($result) ? $result : "Lỗi CSDL không xác định."
            ));
        }
    }

    public function update($id, $data) {
        // Kiểm tra xem sản phẩm có tồn tại trước khi cập nhật
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(array("message" => "Sản phẩm mã #$id không tồn tại."));
            return;
        }

        $result = $this->productModel->updateProduct($id, $data);
        if ($result === true) {
            http_response_code(200); 
            echo json_encode(array(
                "status" => "success",
                "message" => "Cập nhật thành công sản phẩm mã #$id."
            ));
        } else {
            http_response_code(400);
            echo json_encode(array(
                "status" => "error",
                "message" => "Cập nhật sản phẩm thất bại do lỗi dữ liệu.",
                "errors" => is_array($result) ? $result : "Lỗi CSDL không xác định."
            ));
        }
    }

    public function delete($id) {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(array("message" => "Sản phẩm mã #$id không tồn tại để xóa."));
            return;
        }

        if ($this->productModel->deleteProduct($id)) {
            http_response_code(200); 
            echo json_encode(array(
                "status" => "success",
                "message" => "Đã xóa sản phẩm mã #$id khỏi MySQL vĩnh viễn."
            ));
        } else {
            http_response_code(500); 
            echo json_encode(array("message" => "Lỗi server khi xóa dữ liệu."));
        }
    }
}
?>
