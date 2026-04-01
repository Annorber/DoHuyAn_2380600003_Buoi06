<?php include 'layout_header.php'; ?>
    <div class="card">
        <div class="card-title">Dashboard Tổng Quan</div>
        <p>Chào mừng bạn đến với hệ thống quản trị của trang web.</p>
        <div style="display: flex; gap: 20px; margin-top: 30px;">
            <div style="flex:1; background:#17a2b8; color:white; padding:20px; border-radius:8px;">
                <h3><i class="fa-solid fa-layer-group"></i> Quản lý Danh mục</h3>
                <p>Cập nhật iCon hình ảnh cho các danh mục hiển thị ngoài trang chủ.</p>
                <a href="/DoHuyAn/Admin/categories" class="btn btn-secondary" style="background:rgba(255,255,255,0.2); border:none; color:white;">Đi tới Danh mục <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div style="flex:1; background:#28a745; color:white; padding:20px; border-radius:8px;">
                <h3><i class="fa-solid fa-images"></i> Quản lý Banner</h3>
                <p>Thêm và kích hoạt các dải Quảng cáo hiển thị dạng Slider.</p>
                <a href="/DoHuyAn/Admin/banners" class="btn btn-secondary" style="background:rgba(255,255,255,0.2); border:none; color:white;">Đi tới Banners <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <style>
    .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .admin-table th, .admin-table td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
    .admin-table th { background: #f8f9fa; color: #333; font-weight: 600; font-size: 0.95rem; }
    .admin-table tr:hover { background: #fbfbfb; }
    .rank-badge { display:inline-block; width:24px; height:24px; line-height:24px; text-align:center; border-radius:50%; font-weight:bold; color:#fff; }
    .rank-1 { background:#ffd700; }
    .rank-2 { background:#c0c0c0; }
    .rank-3 { background:#cd7f32; }
    .rank-other { background:#eee; color:#666; }
    </style>

    <div class="card" style="margin-top: 30px;">
        <h2 style="margin-bottom:20px; display:flex; justify-content:center; align-items:center; width:100%; font-size: 1.4rem; font-weight: 700; color: #333; margin-top:10px;">
            <i class="fa-solid fa-ranking-star" style="color:#ee4d2d; margin-right:10px;"></i> Top 5 Sản Phẩm Bán Chạy Nhất
        </h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align:center;">Hạng</th>
                    <th style="width: 70px;">Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th style="text-align:center;">Đã bán</th>
                    <th style="text-align:right;">Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1; foreach($topProducts as $tp): ?>
                <tr>
                    <td style="text-align:center;">
                        <span class="rank-badge <?php echo $rank <= 3 ? 'rank-'.$rank : 'rank-other'; ?>">
                            <?php echo $rank; ?>
                        </span>
                    </td>
                    <td>
                        <img src="<?php echo $tp['image']; ?>" style="width:50px; height:50px; object-fit:cover; border-radius:6px; background:#fff; border:1px solid #eee;">
                    </td>
                    <td style="font-weight:500; font-size:0.95rem;"><?php echo $tp['name']; ?></td>
                    <td style="text-align:center; font-weight:bold; color:#28a745;"><?php echo number_format($tp['sold'], 0, ',', '.'); ?></td>
                    <td style="text-align:right; color:#ee4d2d; font-weight:600;"><?php echo number_format($tp['revenue'], 0, ',', '.'); ?>đ</td>
                </tr>
                <?php $rank++; endforeach; ?>
            </tbody>
        </table>
    </div>
<?php include 'layout_footer.php'; ?>
