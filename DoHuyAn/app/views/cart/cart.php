<?php include 'app/views/shares/header.php'; ?>

<style>
.cart-page { max-width: 1000px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
.cart-header { background: linear-gradient(135deg, #ee4d2d, #ff6533); color: #fff; padding: 18px 24px; font-size: 1.2rem; font-weight: 600; }
.cart-body { padding: 24px; }
.table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
.table th { background: #f9f9f9; padding: 12px; text-align: left; font-weight: 600; color: #555; border-bottom: 2px solid #eee; }
.table td { padding: 16px 12px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
.cart-product { display: flex; align-items: center; gap: 15px; }
.cart-product img { width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
.cart-product-name { font-weight: 500; color: #333; }
.qty-input { width: 60px; padding: 6px; text-align: center; border: 1px solid #ddd; border-radius: 4px; }
.btn-sm { padding: 6px 12px; font-size: 0.85rem; border-radius: 4px; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-danger { background: #fdf2f2; color: #ee4d2d; border: 1px solid #fbd9d9; }
.btn-danger:hover { background: #fce4e4; }
.btn-update { background: #f5f5f5; color: #555; border: 1px solid #ddd; }
.btn-update:hover { background: #eee; }

.cart-summary { display: flex; justify-content: space-between; align-items: flex-start; margin-top: 30px; gap: 40px; }
.voucher-form { flex: 1; background: #fafafa; padding: 20px; border-radius: 8px; border: 1px dashed #dcdcdc; }
.voucher-input-group { display: flex; gap: 10px; margin-top: 10px; }
.voucher-input-group input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; outline: none; }
.btn-apply { background: #555; color: #fff; border: none; padding: 0 20px; border-radius: 4px; cursor: pointer; }
.btn-apply:hover { background: #444; }

.total-box { flex: 1; background: #fffaf5; padding: 24px; border-radius: 8px; border: 1px solid #ffe8d6; text-align: right; }
.summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; color: #555; }
.summary-total { font-size: 1.3rem; font-weight: 700; color: #ee4d2d; border-top: 1px solid #ffe8d6; padding-top: 15px; margin-top: 5px; }
.btn-checkout { display: block; width: 100%; background: #ee4d2d; color: #fff; padding: 14px; text-align: center; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 1.1rem; margin-top: 20px; transition: background 0.2s; }
.btn-checkout:hover { background: #d63d1f; }
.empty-cart { text-align: center; padding: 50px 20px; color: #777; }
.empty-cart i { font-size: 3rem; color: #ddd; margin-bottom: 15px; }

.alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9rem; }
.alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
.alert-error { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
.voucher-badge { display: inline-flex; align-items: center; gap: 8px; background: #e8f5e9; color: #2e7d32; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; margin-top: 10px; }
.voucher-badge a { color: #c62828; text-decoration: none; font-weight: bold; }
</style>

<div class="cart-page">
    <div class="cart-header">
        <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng của bạn
    </div>
    <div class="cart-body">

        <?php if (isset($_SESSION['cart_message'])): ?>
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?php echo $_SESSION['cart_message']; unset($_SESSION['cart_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['cart_error'])): ?>
            <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $_SESSION['cart_error']; unset($_SESSION['cart_error']); ?></div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
            <div class="empty-cart">
                <i class="fa-solid fa-basket-shopping"></i>
                <h3>Giỏ hàng đang trống!</h3>
                <p>Hãy dạo một vòng và mua sắm vài món đồ nhé.</p>
                <a href="/DoHuyAn/Product" class="btn-sm btn-update" style="margin-top:20px; padding: 10px 20px;">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th style="text-align:center">Số lượng</th>
                        <th style="text-align:right">Tạm tính</th>
                        <th style="text-align:center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $subtotal = 0;
                    foreach ($cart as $id => $item): 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $subtotal += $itemTotal;
                    ?>
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="img">
                                    <?php else: ?>
                                        <div style="width:70px; height:70px; background:#eee; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#ccc;">No img</div>
                                    <?php endif; ?>
                                    <span class="cart-product-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                            </td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                            <td style="text-align:center">
                                <form method="POST" action="/DoHuyAn/Product/updateCart" style="display:inline-flex; gap:5px; align-items:center;">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <input type="number" name="quantity" class="qty-input" value="<?php echo $item['quantity']; ?>" min="1">
                                    <button type="submit" class="btn-sm btn-update" title="Cập nhật"><i class="fa-solid fa-rotate"></i></button>
                                </form>
                            </td>
                            <td style="text-align:right; font-weight:500; color:#ee4d2d;">
                                <?php echo number_format($itemTotal, 0, ',', '.'); ?>đ
                            </td>
                            <td style="text-align:center">
                                <a href="/DoHuyAn/Product/removeFromCart/<?php echo $id; ?>" class="btn-sm btn-danger" onclick="return confirm('Bạn có chắc xoá khỏi giỏ?');">
                                    <i class="fa-regular fa-trash-can"></i> Xoá
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <div class="voucher-form">
                    <strong><i class="fa-solid fa-ticket"></i> Khuyến mãi & Voucher</strong>
                    <?php if ($voucher): ?>
                        <div style="margin-top:10px;">
                            <span class="voucher-badge">
                                <i class="fa-solid fa-tags"></i> Đã áp dụng mã: <?php echo htmlspecialchars($voucher['code']); ?>
                                <a href="/DoHuyAn/Product/removeVoucher" title="Gỡ mã giảm giá">&times;</a>
                            </span>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="/DoHuyAn/Product/applyVoucher" class="voucher-input-group">
                            <input type="text" name="voucher_code" placeholder="Nhập mã giảm giá..." required>
                            <button type="submit" class="btn-apply">Áp dụng</button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="total-box">
                    <div class="summary-row">
                        <span>Tổng tiền hàng:</span>
                        <span><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                    </div>
                    <?php if ($voucher): ?>
                        <div class="summary-row" style="color: #2e7d32;">
                            <span>Voucher giảm giá:</span>
                            <span>-<?php echo number_format($voucher['discount_amount'], 0, ',', '.'); ?>đ</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php 
                        $finalTotal = $subtotal;
                        if ($voucher) {
                            $finalTotal -= $voucher['discount_amount'];
                            if ($finalTotal < 0) $finalTotal = 0;
                        }
                    ?>
                    
                    <div class="summary-row summary-total">
                        <span>Thanh toán:</span>
                        <span><?php echo number_format($finalTotal, 0, ',', '.'); ?>đ</span>
                    </div>

                    <a href="/DoHuyAn/Product/checkout" class="btn-checkout">Tiến hành Đặt hàng</a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
