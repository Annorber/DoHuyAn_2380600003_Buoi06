<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm API</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-delete { color: red; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Danh sách sản phẩm (Dùng AJAX)</h1>
    <button id="btnLoad">Làm mới danh sách</button>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody id="product-list">
            </tbody>
    </table>

    <script>
        // Code jQuery sẽ viết ở đây
    </script>
</body>
</html>