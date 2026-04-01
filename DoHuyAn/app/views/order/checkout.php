<?php include 'app/views/shares/header.php'; ?>

<style>
.checkout-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 14px rgba(0,0,0,.09);
    padding: 32px;
    max-width: 600px;
    margin: 0 auto;
}
.checkout-header {
    border-bottom: 2px solid #ee4d2d;
    padding-bottom: 16px;
    margin-bottom: 24px;
    font-size: 1.3rem;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}
.order-summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 0.95rem;
    color: #555;
}
.order-total {
    border-top: 1px solid #eee;
    padding-top: 16px;
    margin-top: 16px;
    display: flex;
    justify-content: space-between;
    font-size: 1.2rem;
    font-weight: 700;
    color: #ee4d2d;
}
.btn-process {
    background: linear-gradient(135deg, #ee4d2d, #ff6533);
    color: #fff;
    border: none;
    padding: 14px;
    border-radius: 4px;
    width: 100%;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 24px;
    transition: opacity 0.2s;
    font-family: 'Inter', sans-serif;
}
.btn-process:hover { opacity: 0.88; }
</style>

<div class="checkout-card">
    <div class="checkout-header">
        <i class="fa-solid fa-credit-card" style="color:#ee4d2d"></i> Xác nhận thanh toán
    </div>
    
    <div class="order-summary">
        <h3 style="margin-bottom:16px; font-size:1rem;">Tóm tắt đơn hàng</h3>
        <?php foreach ($cart as $item): ?>
            <div class="order-summary-item">
                <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                <span><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> ₫</span>
            </div>
        <?php endforeach; ?>
        
        <div class="order-total">
            <span>Tổng cộng</span>
            <span><?php echo number_format($total_price, 0, ',', '.'); ?> ₫</span>
        </div>
    </div>

    <form action="/DoHuyAn/Order/processCheckout" method="POST">
        <button type="submit" class="btn-process">Xác nhận thanh toán (COD)</button>
    </form>
    
    <p style="text-align:center; margin-top:16px; font-size:0.85rem; color:#999;">
        Hiện tại chúng tôi chỉ hỗ trợ Thanh toán khi nhận hàng (COD).
    </p>
</div>

<?php include 'app/views/shares/footer.php'; ?>
