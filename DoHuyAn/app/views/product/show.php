<?php include 'app/views/shares/header.php'; ?>

<style>
/* product detail */
.detail-card {
    background:#fff; border-radius:8px;
    box-shadow:0 2px 14px rgba(0,0,0,.09);
    overflow:hidden; display:flex; flex-wrap:wrap;
}
.detail-img {
    width:360px; flex-shrink:0; background:#f5f5f5;
    display:flex; align-items:center; justify-content:center;
    min-height:360px;
}
.detail-img img { width:100%; height:360px; object-fit:cover; }
.no-img-large { font-size:5rem; color:#ddd; }

.detail-info { flex:1; padding:32px; }
.detail-info h1 { font-size:1.4rem; font-weight:700; color:#333; margin-bottom:10px; line-height:1.4; }
.detail-cat { font-size:.82rem; color:#999; margin-bottom:20px; }
.detail-cat i { color:#ee4d2d; margin-right:4px; }
.detail-price { font-size:2rem; font-weight:800; color:#ee4d2d; margin-bottom:24px; }

.detail-desc { color:#555; font-size:.9rem; line-height:1.8; margin-bottom:30px; }
.detail-desc strong { display:block; color:#333; font-size:.92rem; margin-bottom:6px; }

.detail-actions { display:flex; gap:12px; flex-wrap:wrap; }
.btn-cart-main {
    background:linear-gradient(135deg,#ee4d2d,#ff6533); color:#fff;
    border:none; padding:13px 28px; border-radius:4px; font-weight:700;
    font-size:.95rem; cursor:pointer; display:flex; align-items:center; gap:8px;
    text-decoration:none; transition:opacity .2s;
    font-family:'Inter',sans-serif;
}
.btn-cart-main:hover { opacity:.88; }
.btn-back-main {
    background:#fff; color:#555; border:1.5px solid #ddd;
    padding:13px 24px; border-radius:4px; font-weight:600; font-size:.9rem;
    text-decoration:none; display:flex; align-items:center; gap:8px;
    transition:border-color .2s, color .2s;
}
.btn-back-main:hover { border-color:#ee4d2d; color:#ee4d2d; }
.btn-edit-main {
    background:#fff; color:#ffa31f; border:1.5px solid #ffa31f;
    padding:13px 24px; border-radius:4px; font-weight:600; font-size:.9rem;
    text-decoration:none; display:flex; align-items:center; gap:8px;
    transition:background .2s;
}
.btn-edit-main:hover { background:#fff9ef; }
</style>

<div class="detail-card">
    <?php if ($product): ?>
        <div class="detail-img">
            <?php if (!empty($product->image)): ?>
                <img src="<?php echo htmlspecialchars($product->image); ?>"
                     alt="<?php echo htmlspecialchars($product->name); ?>"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="no-img-large" style="display:none; width:100%;height:100%;align-items:center;justify-content:center;">
                    <i class="fa-solid fa-image"></i>
                </div>
            <?php else: ?>
                <div class="no-img-large"><i class="fa-solid fa-image"></i></div>
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <h1><?php echo htmlspecialchars($product->name); ?></h1>
            <p class="detail-cat" style="margin-bottom:10px;">
                <i class="fa-solid fa-tag"></i>
                <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại'); ?>
            </p>
            
            <?php if (!empty($product->discount_percent) && $product->discount_percent > 0): ?>
                <div style="display:inline-block; background:#ee4d2d; color:#fff; font-size:0.75rem; font-weight:700; padding:3px 8px; border-radius:3px; margin-bottom:15px; text-transform:uppercase;">
                    Giảm <?php echo $product->discount_percent; ?>%
                </div>
                <div class="detail-price" style="display:flex; align-items:baseline; gap:12px; margin-bottom:24px;">
                    <?php $discountedPrice = $product->price * (1 - $product->discount_percent / 100); ?>
                    <span style="text-decoration:line-through; color:#999; font-size:1.2rem; font-weight:normal;">
                        <?php echo number_format($product->price, 0, ',', '.'); ?> ₫
                    </span>
                    <span><?php echo number_format($discountedPrice, 0, ',', '.'); ?> ₫</span>
                </div>
            <?php else: ?>
                <div class="detail-price"><?php echo number_format($product->price, 0, ',', '.'); ?> ₫</div>
            <?php endif; ?>
            
            <div class="detail-desc">
                <strong>Mô tả sản phẩm:</strong>
                <?php echo nl2br(htmlspecialchars($product->description)); ?>
            </div>
            <div class="detail-actions">
                <a href="/DoHuyAn/Product/buyNow/<?php echo $product->id; ?>" class="btn-cart-main" style="flex:1; justify-content:center;">
                    Mua ngay
                </a>
                <a href="/DoHuyAn/Product/addToCart/<?php echo $product->id; ?>" class="btn-back-main" title="Thêm vào giỏ" style="padding: 13px 18px;">
                    <i class="fa-solid fa-cart-plus" style="margin:0;"></i>
                </a>
                <a href="/DoHuyAn/Product/edit/<?php echo $product->id; ?>" class="btn-edit-main">
                    <i class="fa-solid fa-pen"></i> Sửa
                </a>
                <a href="/DoHuyAn/Product" class="btn-back-main">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    <?php else: ?>
        <div style="padding:60px;text-align:center;color:#aaa;width:100%">
            <i class="fa-solid fa-box-open" style="font-size:4rem;display:block;margin-bottom:16px"></i>
            <p>Không tìm thấy sản phẩm.</p>
            <a href="/DoHuyAn/Product" style="color:#ee4d2d;font-weight:600;text-decoration:none;margin-top:12px;display:inline-block">← Quay lại danh sách</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>
