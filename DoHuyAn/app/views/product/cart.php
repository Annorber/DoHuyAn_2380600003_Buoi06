<?php include 'app/views/shares/header.php'; ?>

<style>
.cart-header-row {
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:20px; padding-bottom:16px;
    border-bottom:2px solid #ee4d2d;
}
.cart-header-row h2 { font-size:1.3rem; font-weight:700; color:#333; display:flex; align-items:center; gap:8px; }

.cart-table-wrap { background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.08); overflow:hidden; margin-bottom:20px; }
.cart-table { width:100%; border-collapse:collapse; }
.cart-table thead { background:linear-gradient(135deg,#ee4d2d,#ff6533); color:#fff; }
.cart-table th { padding:13px 16px; font-size:.82rem; font-weight:600; text-align:left; }
.cart-table td { padding:14px 16px; border-bottom:1px solid #f5f5f5; font-size:.88rem; vertical-align:middle; }
.cart-table tr:last-child td { border-bottom:none; }
.cart-table tr:hover td { background:#fff8f7; }

.cart-item-img {
    width:64px; height:64px; object-fit:cover; border-radius:4px;
    background:#f5f5f5; border:1px solid #eee;
}
.cart-item-name { font-weight:600; color:#333; }

.cart-summary {
    background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.08);
    padding:20px 24px; max-width:360px; margin-left:auto;
}
.cart-summary-row { display:flex; justify-content:space-between; margin-bottom:12px; font-size:.9rem; color:#666; }
.cart-summary-total {
    display:flex; justify-content:space-between; padding-top:14px;
    border-top:2px solid #ee4d2d; font-size:1.05rem; font-weight:700; color:#ee4d2d;
}

.cart-actions { display:flex; gap:12px; margin-top:20px; }
.btn-continue {
    background:linear-gradient(135deg,#ee4d2d,#ff6533); color:#fff; border:none;
    padding:11px 24px; border-radius:4px; font-weight:700; font-size:.9rem;
    cursor:pointer; text-decoration:none; display:flex; align-items:center; gap:7px;
    font-family:'Inter',sans-serif; transition:opacity .2s;
}
.btn-continue:hover { opacity:.88; }

.empty-cart { text-align:center; padding:60px; color:#aaa; background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
.empty-cart i { font-size:4rem; display:block; margin-bottom:16px; }
</style>

<div class="cart-header-row">
    <h2><i class="fa-solid fa-cart-shopping" style="color:#ee4d2d"></i> Giỏ hàng của bạn</h2>
</div>

<?php if (!empty($cart)): ?>
    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th colspan="2">Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php foreach ($cart as $id => $item): ?>
                    <?php $itemTotal = $item['price'] * $item['quantity']; $total += $itemTotal; ?>
                    <tr>
                        <td style="width:76px">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" class="cart-item-img"
                                     onerror="this.src=''; this.style.background='#eee';">
                            <?php else: ?>
                                <div class="cart-item-img" style="display:flex;align-items:center;justify-content:center;">
                                    <i class="fa-solid fa-image" style="color:#ccc"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span></td>
                        <td style="color:#ee4d2d;font-weight:600"><?php echo number_format($item['price'], 0, ',', '.'); ?> ₫</td>
                        <td>
                            <span style="background:#f5f5f5;padding:4px 14px;border-radius:3px;font-weight:600">
                                <?php echo $item['quantity']; ?>
                            </span>
                        </td>
                        <td style="color:#ee4d2d;font-weight:700"><?php echo number_format($itemTotal, 0, ',', '.'); ?> ₫</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary">
        <div class="cart-summary-row"><span>Tổng sản phẩm</span><span><?php echo count($cart); ?> loại</span></div>
        <div class="cart-summary-total"><span>Tổng cộng</span><span><?php echo number_format($total, 0, ',', '.'); ?> ₫</span></div>
        <div class="cart-actions">
            <a href="/DoHuyAn/Product" class="btn-continue" style="background:#fff; color:#666; border:1px solid #ddd;">
                <i class="fa-solid fa-arrow-left"></i> Mua tiếp
            </a>
            <a href="/DoHuyAn/Order/checkout" class="btn-continue">
                <i class="fa-solid fa-credit-card"></i> Thanh toán
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="empty-cart">
        <i class="fa-solid fa-cart-shopping"></i>
        <p style="font-size:1rem;margin-bottom:16px">Giỏ hàng của bạn đang trống.</p>
        <a href="/DoHuyAn/Product" class="btn-continue" style="display:inline-flex">
            <i class="fa-solid fa-store"></i> Tiếp tục mua sắm
        </a>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
