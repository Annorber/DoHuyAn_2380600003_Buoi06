<?php include 'layout_header.php'; ?>
    <div class="card">
        <div class="card-title">Cập nhật Danh mục: <?php echo htmlspecialchars($category->name); ?></div>
        
        <form method="POST" action="/DoHuyAn/Admin/updateCategory">
            <input type="hidden" name="id" value="<?php echo $category->id; ?>">
            
            <div class="form-group">
                <label class="form-label">Tên danh mục</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category->name); ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Mô tả danh mục</label>
                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($category->description); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Đường dẫn Icon Của Danh mục (URL Hình ảnh vuông)</label>
                <div style="margin-bottom:10px;">
                    <?php if (!empty($category->icon_url)): ?>
                        <img src="<?php echo htmlspecialchars($category->icon_url); ?>" style="width:60px; height:60px; object-fit:cover; border-radius:8px; border:1px solid #ddd;">
                    <?php endif; ?>
                </div>
                <input type="url" name="icon_url" class="form-control" value="<?php echo htmlspecialchars($category->icon_url); ?>" placeholder="Ví dụ: https://down-vn.img.susercontent.com/...">
                <small style="color:#666; display:block; margin-top:5px;">Khuyên dùng các URL icon trong suốt dạng .png hoặc .webp nhỏ (khoảng 100x100), thiết kế này rất đẹp trên giao diện dạng lưới tròn.</small>
            </div>
            
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Lưu Thay Đổi</button>
            <a href="/DoHuyAn/Admin/categories" class="btn btn-secondary" style="margin-left: 10px;">Hủy bỏ</a>
        </form>
    </div>
<?php include 'layout_footer.php'; ?>
