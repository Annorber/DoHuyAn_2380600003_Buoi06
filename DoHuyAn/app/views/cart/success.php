<?php include 'app/views/shares/header.php'; ?>

<style>
.success-card { max-width: 600px; margin: 40px auto; background: #fff; padding: 40px; text-align: center; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
.success-icon { display: inline-flex; width: 80px; height: 80px; background: #e8f5e9; color: #4caf50; border-radius: 50%; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 20px; }
.success-title { font-size: 1.5rem; color: #333; margin-bottom: 10px; font-weight: 700; }
.success-text { color: #555; font-size: 1rem; margin-bottom: 30px; line-height: 1.5; }
.btn-home { display: inline-block; padding: 12px 25px; background: #ee4d2d; color: #fff; text-decoration: none; font-weight: 600; border-radius: 4px; transition: background 0.2s; }
.btn-home:hover { background: #d63d1f; }
</style>

<div class="success-card">
    <div class="success-icon">
        <i class="fa-solid fa-check"></i>
    </div>
    <h2 class="success-title">Đặt hàng thành công!</h2>
    <p class="success-text">
        Cảm ơn bạn đã mua sắm tại cửa hàng của chúng tôi.<br>
        Mã đơn hàng của bạn là: <strong>#<?php echo htmlspecialchars($orderId); ?></strong><br>
        Chúng tôi sẽ liên hệ sớm nhất để xác nhận đơn hàng.
    </p>
    <div style="display:flex; justify-content:center; gap:15px; margin-bottom: 20px;">
        <a href="/DoHuyAn/Product/exportExcel" class="btn-home" style="background:#28a745;"><i class="fa-solid fa-file-excel"></i> Tải Biên lai (Excel)</a>
        <a href="/DoHuyAn/Product" class="btn-home"><i class="fa-solid fa-basket-shopping"></i> Tiếp tục mua sắm</a>
    </div>
</div>

<script>
    // Auto download the excel file
    setTimeout(function() {
        window.location.href = "/DoHuyAn/Product/exportExcel";
    }, 1500);
</script>

<?php include 'app/views/shares/footer.php'; ?>
