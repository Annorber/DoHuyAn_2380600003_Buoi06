<?php
class CategoryController {
    // Gọi phương thức này khi Method = GET
    public function getAll() {
        http_response_code(200); // 200 OK
        echo json_encode(array(
            "status" => "success",
            "message" => "Lấy danh sách danh mục thành công.",
            "data" => array(
                array("id" => 1, "name" => "Electronics"),
                array("id" => 2, "name" => "Books")
            )
        ));
    }

    public function get($id) {
        http_response_code(200); // 200 OK
        echo json_encode(array(
            "status" => "success",
            "message" => "Lấy chi tiết danh mục thành công.",
            "data" => array("id" => $id, "name" => "Category $id")
        ));
    }

    // Gọi phương thức này khi Method = POST
    public function create() {
        http_response_code(201); // 201 Created
        echo json_encode(array(
            "status" => "success",
            "message" => "Thêm danh mục thành công."
        ));
    }

    // Gọi phương thức này khi Method = PUT
    public function update($id) {
        http_response_code(200); // 200 OK
        echo json_encode(array(
            "status" => "success",
            "message" => "Cập nhật danh mục $id thành công."
        ));
    }

    // Gọi phương thức này khi Method = DELETE
    public function delete($id) {
        http_response_code(200); // 200 OK
        echo json_encode(array(
            "status" => "success",
            "message" => "Xóa danh mục $id thành công."
        ));
    }
}
?>
