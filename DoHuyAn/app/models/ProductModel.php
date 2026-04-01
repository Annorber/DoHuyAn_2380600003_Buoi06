<?php
class ProductModel {
    private $conn;
    private $table_name = "product";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Hàm kiểm tra dữ liệu đầu vào (Dùng chung cho Thêm và Sửa)
    private function validate($data) {
        $errors = [];
        if (empty($data['name'])) $errors['name'] = 'Tên sản phẩm không được để trống';
        if (empty($data['description'])) $errors['description'] = 'Mô tả không được để trống';
        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }
        if (isset($data['discount_percent']) && ($data['discount_percent'] < 0 || $data['discount_percent'] > 100)) {
            $errors['discount_percent'] = 'Giảm giá phải từ 0 - 100%';
        }
        return $errors;
    }

    // Lấy danh sách sản phẩm (có lọc theo category nếu cần)
    public function getProducts($category_id = null) {
        $query = "SELECT p.*, c.name as category_name FROM " . $this->table_name . " p 
                  LEFT JOIN category c ON p.category_id = c.id";
        if ($category_id !== null) $query .= " WHERE p.category_id = :category_id";
        
        $stmt = $this->conn->prepare($query);
        if ($category_id !== null) $stmt->bindParam(':category_id', $category_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy 1 sản phẩm theo ID
    public function getProductById($id) {
        $query = "SELECT p.*, c.name as category_name FROM " . $this->table_name . " p 
                  LEFT JOIN category c ON p.category_id = c.id WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Thêm sản phẩm mới
    public function addProduct($data) {
        $errors = $this->validate($data);
        if (count($errors) > 0) return $errors;

        $query = "INSERT INTO " . $this->table_name . " (name, description, price, discount_percent, category_id, image) 
                  VALUES (:name, :description, :price, :discount_percent, :category_id, :image)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':name' => htmlspecialchars(strip_tags($data['name'])),
            ':description' => htmlspecialchars(strip_tags($data['description'])),
            ':price' => (float)$data['price'],
            ':discount_percent' => (int)($data['discount_percent'] ?? 0),
            ':category_id' => $data['category_id'] ?? null,
            ':image' => $data['image'] ?? null
        ]);
        return true;
    }

    // Cập nhật sản phẩm
    public function updateProduct($id, $data) {
        $errors = $this->validate($data);
        if (count($errors) > 0) return $errors;

        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, 
                      discount_percent=:discount_percent, category_id=:category_id, image=:image 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        try {
            return $stmt->execute([
                ':id' => $id,
                ':name' => htmlspecialchars(strip_tags($data['name'])),
                ':description' => htmlspecialchars(strip_tags($data['description'])),
                ':price' => (float)$data['price'],
                ':discount_percent' => (int)($data['discount_percent'] ?? 0),
                ':category_id' => $data['category_id'] ?? null,
                ':image' => $data['image'] ?? null
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Xóa sản phẩm
    public function deleteProduct($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
?>