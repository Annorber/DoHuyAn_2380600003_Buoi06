<?php include 'layout_header.php'; ?>
    <div class="card">
        <div class="card-title">Quản lý Icon Danh mục</div>
        <p>Danh sách các danh mục sản phẩm và trạng thái hình ảnh Icon.</p>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Icon</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat->id; ?></td>
                    <td>
                        <?php if (!empty($cat->icon_url)): ?>
                            <img src="<?php echo htmlspecialchars($cat->icon_url); ?>" style="width: 40px; height: 40px; border-radius:50%; object-fit:cover;">
                        <?php else: ?>
                            <div style="width: 40px; height: 40px; background: #eee; border-radius:50%; text-align:center; line-height:40px; color:#999;"><i class="fa-solid fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($cat->name); ?></td>
                    <td><?php echo htmlspecialchars($cat->description); ?></td>
                    <td>
                        <a href="/DoHuyAn/Admin/editCategory/<?php echo $cat->id; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Cập nhật Icon</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php include 'layout_footer.php'; ?>
