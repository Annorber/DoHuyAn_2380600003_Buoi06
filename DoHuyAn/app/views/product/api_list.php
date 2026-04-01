<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm bằng API</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; background-color: #f8f9fa; color: #333; }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
        .container { max-width: 1100px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #3498db; color: white; font-weight: 600; text-transform: uppercase; font-size: 14px; }
        tr:hover { background-color: #f1f7fd; transition: 0.3s; }
        
        .btn { padding: 10px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; transition: 0.3s; }
        .btn-delete { background-color: #e74c3c; color: white; }
        .btn-delete:hover { background-color: #c0392b; }
        .btn-edit { background-color: #f1c40f; color: #2c3e50; margin-right: 8px; }
        .btn-edit:hover { background-color: #d4ac0d; }
        .btn-add { background-color: #2ecc71; color: white; margin-bottom: 25px; }
        .btn-add:hover { background-color: #27ae60; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #555; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        input:focus, textarea:focus { outline: none; border-color: #3498db; box-shadow: 0 0 5px rgba(52, 152, 219, 0.3); }
        
        /* Modal Styles */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px); }
        .modal-content { background-color: #fff; margin: 5% auto; padding: 30px; border-radius: 12px; width: 500px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); position: relative; animation: slideDown 0.4s ease-out; }
        @keyframes slideDown { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .close { position: absolute; right: 20px; top: 15px; font-size: 28px; font-weight: bold; cursor: pointer; color: #aaa; }
        .close:hover { color: #333; }
        
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .action-btns { white-space: nowrap; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-box"></i> QUẢN LÝ SẢN PHẨM (RESTFUL API)</h1>
    
    <button class="btn btn-add" id="btn-open-add">+ Thêm sản phẩm mới</button>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">ID</th>
                <th style="width: 80px;">Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Giảm giá</th>
                <th style="width: 180px;">Thao tác</th>
            </tr>
        </thead>
        <tbody id="product-list">
            <!-- Dữ liệu sẽ đổ vào đây bằng AJAX -->
        </tbody>
    </table>
</div>

<!-- Modal Thêm/Sửa Sản Phẩm -->
<div id="product-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modal-title" style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 15px;">Thêm sản phẩm</h2>
        <form id="product-form" style="margin-top: 20px;">
            <input type="hidden" id="product-id">
            <div class="form-group">
                <label>Tên sản phẩm:</label>
                <input type="text" id="name" placeholder="Nhập tên sản phẩm..." required>
            </div>
            <div class="form-group">
                <label>Mô tả:</label>
                <textarea id="description" rows="3" placeholder="Mô tả ngắn về sản phẩm..." required></textarea>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Giá (VND):</label>
                    <input type="number" id="price" required min="0">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Giảm giá (%):</label>
                    <input type="number" id="discount_percent" value="0" min="0" max="100">
                </div>
            </div>
            <div class="form-group">
                <label>Link ảnh:</label>
                <input type="text" id="image" placeholder="https://example.com/image.jpg">
            </div>
            <div class="form-group">
                <label>Vị trí Danh mục (ID):</label>
                <input type="number" id="category_id" value="1">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" class="btn" style="background: #95a5a6; color: white; margin-right: 10px;" id="btn-cancel">Hủy</button>
                <button type="submit" class="btn btn-add" id="btn-save" style="margin-bottom: 0;">Lưu sản phẩm</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // URL gốc của API. Cấu trúc: /Tên_Thư_Mục/api/product/
    const API_URL = '/DoHuyAn/api/product/';

    // 1. Lấy danh sách sản phẩm (GET)
    function loadProducts() {
        $.ajax({
            url: API_URL + 'index',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let rows = '';
                $.each(data, function(i, p) {
                    rows += `<tr id="row-${p.id}">
                        <td>#${p.id}</td>
                        <td><img src="${p.image || 'https://via.placeholder.com/60'}" class="product-img" alt="${p.name}"></td>
                        <td style="font-weight: 600;">${p.name}</td>
                        <td style="color: #e74c3c; font-weight: bold;">${parseFloat(p.price).toLocaleString()} đ</td>
                        <td><span style="background: #e8f5e9; color: #2e7d32; padding: 4px 8px; border-radius: 4px; font-size: 13px;">-${p.discount_percent}%</span></td>
                        <td class="action-btns">
                            <button class="btn btn-edit" data-id="${p.id}"><i class="fas fa-edit"></i> Sửa</button>
                            <button class="btn btn-delete" data-id="${p.id}"><i class="fas fa-trash"></i> Xóa</button>
                        </td>
                    </tr>`;
                });
                $('#product-list').html(rows);
            },
            error: function(xhr) {
                console.error("Error loading products:", xhr);
                alert('Không thể tải danh sách sản phẩm. Kiểm tra lại API Routing!');
            }
        });
    }

    loadProducts();

    // Mở modal thêm mới
    $('#btn-open-add').click(function() {
        $('#modal-title').text('Thêm sản phẩm mới');
        $('#product-form')[0].reset();
        $('#product-id').val('');
        $('#product-modal').fadeIn();
    });

    // Đóng modal
    $('.close, #btn-cancel').click(function() {
        $('#product-modal').fadeOut();
    });

    // 2. Xử lý Form Thêm/Sửa (POST / PUT)
    $('#product-form').submit(function(e) {
        e.preventDefault();
        
        let id = $('#product-id').val();
        let productData = {
            name: $('#name').val(),
            description: $('#description').val(),
            price: $('#price').val(),
            discount_percent: $('#discount_percent').val(),
            image: $('#image').val(),
            category_id: $('#category_id').val()
        };

        let method = id ? 'PUT' : 'POST';
        let url = id ? API_URL + 'update/' + id : API_URL + 'store';

        $.ajax({
            url: url,
            method: method, 
            data: JSON.stringify(productData),
            contentType: 'application/json',
            success: function(response) {
                // Hiển thị thông báo thành công (có thể dùng Toastr cho đẹp)
                alert(response.message);
                $('#product-modal').fadeOut();
                loadProducts();
            },
            error: function(xhr) {
                try {
                    let res = JSON.parse(xhr.responseText);
                    alert('Lỗi: ' + (res.message || JSON.stringify(res.errors)));
                } catch(e) {
                    alert('Đã xảy ra lỗi không xác định!');
                }
            }
        });
    });

    // 3. Xóa sản phẩm (DELETE)
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        if (confirm(`Bạn có chắc chắn muốn xóa sản phẩm #${id}?`)) {
            $.ajax({
                url: API_URL + 'destroy/' + id,
                method: 'DELETE',
                success: function(response) {
                    $(`#row-${id}`).fadeOut(600, function() {
                        $(this).remove();
                    });
                },
                error: function() {
                    alert('Xóa thất bại. Vui lòng kiểm tra lại!');
                }
            });
        }
    });

    // 4. Lấy thông tin sản phẩm để sửa (GET by ID)
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        // Disable nút tạm thời để tránh bấm nhiều lần
        $(this).prop('disabled', true);
        
        $.ajax({
            url: API_URL + 'show/' + id,
            method: 'GET',
            success: (p) => {
                $(this).prop('disabled', false);
                $('#modal-title').text('Cập nhật sản phẩm #' + p.id);
                $('#product-id').val(p.id);
                $('#name').val(p.name);
                $('#description').val(p.description);
                $('#price').val(p.price);
                $('#discount_percent').val(p.discount_percent);
                $('#image').val(p.image);
                $('#category_id').val(p.category_id);
                $('#product-modal').fadeIn();
            },
            error: () => {
                $(this).prop('disabled', false);
                alert('Không thể lấy thông tin sản phẩm!');
            }
        });
    });
});
</script>

<!-- Thêm FontAwesome cho icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</body>
</html>