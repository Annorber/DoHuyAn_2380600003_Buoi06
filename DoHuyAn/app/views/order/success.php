<?php include 'app/views/shares/header.php'; ?>

<style>
.success-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 14px rgba(0,0,0,.09);
    padding: 40px;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}
.icon-success {
    font-size: 4rem;
    color: #2ecc71;
    margin-bottom: 24px;
}
.success-card h2 { color: #333; margin-bottom: 12px; }
.order-details {
    background: #f9f9f9;
    border-radius: 6px;
    padding: 20px;
    margin: 24px 0;
    text-align: left;
}
.item-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; }
.btn-home {
    background: #ee4d2d;
    color: #fff;
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
}
</style>

<div class="success-card">
    <div class="icon-success"><i class="fa-solid fa-circle-check"></i></div>
    <h2>Đặt hàng thành công!</h2>
    <p>Cảm ơn bạn đã mua sắm tại <strong>Shop Thanh Hoá</strong>.</p>
    <p>Mã đơn hàng của bạn là: <strong>#<?php echo $order['id']; ?></strong></p>

    <div class="order-details">
        <h3 style="font-size:1rem; margin-bottom:12px;">Chi tiết đơn hàng</h3>
        <?php foreach ($items as $item): ?>
            <div class="item-row">
                <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                <span><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> ₫</span>
            </div>
        <?php endforeach; ?>
        <div class="item-row" style="border-top:1px solid #ddd; padding-top:8px; margin-top:8px; font-weight:700; color:#ee4d2d;">
            <span>Tổng số tiền</span>
            <span><?php echo number_format($order['total_price'], 0, ',', '.'); ?> ₫</span>
        </div>
    </div>

    <a href="/DoHuyAn/Product/" class="btn-home">Tiếp tục mua sắm</a>
</div>

<?php include 'app/views/shares/footer.php'; ?>
