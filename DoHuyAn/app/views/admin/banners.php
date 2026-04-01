<?php include 'layout_header.php'; ?>
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-title">Thêm Banner Quảng Cáo</div>
        <form method="POST" action="/DoHuyAn/Admin/addBanner">
            <div class="form-group">
                <label class="form-label">Đường dẫn Hình ảnh (URL)</label>
                <input type="url" name="image_url" class="form-control" placeholder="https://..." required>
            </div>
            <div class="form-group">
                <label class="form-label">Đường dẫn khi click (Tùy chọn)</label>
                <input type="text" name="link" class="form-control" placeholder="Để trống hoặc #">
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" checked> Hiển thị ngay
                </label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm Banner</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Danh sách Banner</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Đường dẫn click</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $b): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($b['image_url']); ?>" style="height: 60px; border-radius:4px;"></td>
                    <td><?php echo htmlspecialchars($b['link']); ?></td>
                    <td>
                        <?php if ($b['is_active']): ?>
                            <span style="color:#28a745; font-weight:600;">Đang hiện</span>
                        <?php else: ?>
                            <span style="color:#dc3545; font-weight:600;">Đã ẩn</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($b['is_active']): ?>
                            <a href="/DoHuyAn/Admin/toggleBanner/<?php echo $b['id']; ?>?status=0" class="btn btn-warning" title="Ẩn Banner"><i class="fa-solid fa-eye-slash"></i></a>
                        <?php else: ?>
                            <a href="/DoHuyAn/Admin/toggleBanner/<?php echo $b['id']; ?>?status=1" class="btn btn-success" title="Hiện Banner"><i class="fa-solid fa-eye"></i></a>
                        <?php endif; ?>
                        <a href="/DoHuyAn/Admin/deleteBanner/<?php echo $b['id']; ?>" class="btn btn-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa thẻ này?');"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($banners)): ?>
                    <tr><td colspan="4" style="text-align:center;">Chưa có quảng cáo nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php include 'layout_footer.php'; ?>
