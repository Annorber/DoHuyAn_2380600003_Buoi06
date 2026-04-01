<?php include 'app/views/shares/header.php'; ?>

<style>
.checkout-wrap { display: flex; gap: 28px; max-width: 1100px; margin: 0 auto; align-items: flex-start; }
.checkout-form { flex: 2; display: flex; flex-direction: column; gap: 20px; }
.checkout-summary { flex: 1; position: sticky; top: 80px; }

/* Cards */
.card { background: #fff; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.07); padding: 24px; }
.card-title { font-size: 1rem; font-weight: 700; color: #333; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
.card-title i { color: #ee4d2d; }

/* Delivery toggle */
.delivery-tabs { display: flex; gap: 0; border: 1.5px solid #ee4d2d; border-radius: 6px; overflow: hidden; margin-bottom: 20px; }
.delivery-tab { flex: 1; padding: 12px 16px; text-align: center; cursor: pointer; border: none; background: #fff; color: #ee4d2d; font-family: 'Inter',sans-serif; font-size: .88rem; font-weight: 600; transition: all .2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
.delivery-tab:first-child { border-right: 1.5px solid #ee4d2d; }
.delivery-tab.active { background: #ee4d2d; color: #fff; }
.delivery-tab:hover:not(.active) { background: #fff5f3; }

/* Address section */
#address-section { display: block; }
#pickup-section { display: none; }

.pickup-info { background: #fff8f6; border: 1.5px solid #ffd0c5; border-radius: 8px; padding: 16px; font-size: .88rem; color: #555; line-height: 1.8; }
.pickup-info strong { color: #ee4d2d; }

/* Form */
.form-group { margin-bottom: 14px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: .85rem; color: #555; }
.form-group input, .form-group textarea, .form-group select {
    width: 100%; padding: 11px 14px; border: 1.5px solid #e0e0e0;
    border-radius: 6px; font-family: 'Inter', sans-serif; font-size: .9rem;
    outline: none; transition: border-color .2s; background: #fafafa;
}
.form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #ee4d2d; background: #fff; }

/* Payment Methods */
.payment-options { display: flex; flex-direction: column; gap: 10px; }
.payment-option { display: flex; align-items: center; gap: 14px; padding: 13px 16px; border: 1.5px solid #e0e0e0; border-radius: 8px; cursor: pointer; transition: all .2s; }
.payment-option:hover { border-color: #ee4d2d; background: #fff8f6; }
.payment-option.selected { border-color: #ee4d2d; background: #fff3ef; }
.payment-option input[type=radio] { accent-color: #ee4d2d; width:18px; height:18px; flex-shrink:0; cursor:pointer; }
.payment-logo { width: 36px; height: 24px; object-fit: contain; border-radius: 3px; }
.payment-label { font-size: .88rem; font-weight: 500; color: #333; }
.payment-sub { font-size: .76rem; color: #999; margin-top: 2px; }
.payment-badge { margin-left: auto; background: #ee4d2d; color: #fff; font-size: .65rem; padding: 2px 7px; border-radius: 20px; font-weight: 700; white-space: nowrap; }

/* Summary */
.summary-row { display: flex; justify-content: space-between; font-size: .88rem; color: #666; padding: 7px 0; border-bottom: 1px dashed #eee; }
.summary-row:last-of-type { border-bottom: none; }
.sum-item-name { flex: 2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 8px; }
.sum-item-qty { flex: .8; text-align: center; }
.sum-item-price { flex: 1.2; text-align: right; font-weight: 500; }
.summary-total { display: flex; justify-content: space-between; padding-top: 16px; margin-top: 12px; border-top: 2px solid #ee4d2d; font-size: 1.2rem; font-weight: 800; color: #ee4d2d; }

.btn-confirm { width: 100%; padding: 15px; background: linear-gradient(135deg,#ee4d2d,#ff6533); color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-weight: 700; cursor: pointer; margin-top: 16px; transition: opacity .2s; font-family: 'Inter',sans-serif; display: flex; align-items: center; justify-content: center; gap: 8px; }
.btn-confirm:hover { opacity: .9; }
</style>

<div class="checkout-wrap">
    <!-- LEFT: Form -->
    <div class="checkout-form">

        <!-- 1. Hình thức nhận hàng -->
        <div class="card">
            <div class="card-title"><i class="fa-solid fa-truck"></i> Hình thức nhận hàng</div>

            <div class="delivery-tabs">
                <button class="delivery-tab active" id="tab-ship" type="button" onclick="switchDelivery('ship')">
                    <i class="fa-solid fa-truck-fast"></i> Giao hàng tận nơi
                </button>
                <button class="delivery-tab" id="tab-pickup" type="button" onclick="switchDelivery('pickup')">
                    <i class="fa-solid fa-store"></i> Nhận tại cửa hàng
                </button>
            </div>

            <div id="address-section">
                <div class="form-group">
                    <label>Tỉnh / Thành phố</label>
                    <select name="province">
                        <option value="TP. Hồ Chí Minh">TP. Hồ Chí Minh</option>
                        <option value="Hà Nội">Hà Nội</option>
                        <option value="Đà Nẵng">Đà Nẵng</option>
                        <option value="Cần Thơ">Cần Thơ</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Địa chỉ chi tiết <span style="color:#ee4d2d">*</span></label>
                    <textarea id="address-input" name="address" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện..."></textarea>
                </div>
                <div class="form-group">
                    <label>Ghi chú thêm (tuỳ chọn)</label>
                    <input type="text" name="note" placeholder="Ví dụ: Gọi tôi khi hàng đến, giao giờ hành chính...">
                </div>
            </div>

            <div id="pickup-section">
                <div class="pickup-info">
                    <strong><i class="fa-solid fa-location-dot"></i> Địa chỉ cửa hàng SHOPPING TH</strong><br>
                    300 Mai Bá Hương, Huyện Bình Chánh, TP. Hồ Chí Minh<br>
                    <strong><i class="fa-solid fa-phone"></i> Hotline:</strong> <a href="tel:0368567902" style="color:#ee4d2d;">0368 567 902</a><br>
                    <strong><i class="fa-solid fa-clock"></i> Giờ mở cửa:</strong> 8:00 – 22:00 (Tất cả các ngày)<br><br>
                    <span style="color:#e67e22;"><i class="fa-solid fa-triangle-exclamation"></i> Đơn hàng sẽ sẵn sàng sau 30 phút — nhân viên sẽ gọi xác nhận trước khi bạn đến lấy.</span>
                </div>
            </div>
        </div>

        <!-- 2. Thông tin người nhận -->
        <form method="POST" action="/DoHuyAn/Product/processCheckout" id="checkoutForm">
            <input type="hidden" name="delivery_method" id="delivery_method_input" value="ship">
            <input type="hidden" name="payment_method" id="payment_method_input" value="cod">
            <input type="hidden" name="address" id="address_hidden">

            <div class="card">
                <div class="card-title"><i class="fa-solid fa-user"></i> Thông tin người nhận</div>
                <div class="form-group">
                    <label>Họ và tên <span style="color:#ee4d2d">*</span></label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" placeholder="Nhập họ và tên...">
                </div>
                <div class="form-group">
                    <label>Số điện thoại <span style="color:#ee4d2d">*</span></label>
                    <input type="tel" name="phone" required placeholder="Nhập số điện thoại...">
                </div>
            </div>

            <!-- 3. Phương thức thanh toán -->
            <div class="card">
                <div class="card-title"><i class="fa-solid fa-credit-card"></i> Phương thức thanh toán</div>
                <div class="payment-options">
                    <label class="payment-option selected" onclick="selectPayment(this,'cod')">
                        <input type="radio" name="pay_display" value="cod" checked>
                        <i class="fa-solid fa-money-bill-wave" style="color:#2e7d32; font-size:1.4rem; width:36px; text-align:center;"></i>
                        <div>
                            <div class="payment-label">Thanh toán khi nhận hàng (COD)</div>
                            <div class="payment-sub">Trả tiền mặt khi nhận hàng</div>
                        </div>
                    </label>
                    <label class="payment-option" onclick="selectPayment(this,'bank')">
                        <input type="radio" name="pay_display" value="bank">
                        <i class="fa-solid fa-building-columns" style="color:#1565c0; font-size:1.4rem; width:36px; text-align:center;"></i>
                        <div>
                            <div class="payment-label">Chuyển khoản ngân hàng (QR Code)</div>
                            <div class="payment-sub">Quét mã VietQR – xác nhận tức thì</div>
                        </div>
                    </label>
                    <label class="payment-option" onclick="selectPayment(this,'momo')">
                        <input type="radio" name="pay_display" value="momo">
                        <span style="background:#d62027; border-radius:8px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.65rem; font-weight:800; flex-shrink:0;">MoMo</span>
                        <div>
                            <div class="payment-label">Ví điện tử MoMo</div>
                            <div class="payment-sub">Thanh toán qua ứng dụng MoMo</div>
                        </div>
                        <span class="payment-badge">Phổ biến</span>
                    </label>
                    <label class="payment-option" onclick="selectPayment(this,'zalopay')">
                        <input type="radio" name="pay_display" value="zalopay">
                        <span style="background:#0071bc; border-radius:8px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.6rem; font-weight:800; flex-shrink:0;">Zalo</span>
                        <div>
                            <div class="payment-label">Ví ZaloPay</div>
                            <div class="payment-sub">Thanh toán qua ZaloPay</div>
                        </div>
                    </label>
                    <label class="payment-option" onclick="selectPayment(this,'vnpay')">
                        <input type="radio" name="pay_display" value="vnpay">
                        <span style="background:#f76b1c; border-radius:8px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.6rem; font-weight:800; flex-shrink:0;">VN</span>
                        <div>
                            <div class="payment-label">Thẻ ATM nội địa / VNPAY</div>
                            <div class="payment-sub">Hỗ trợ tất cả ngân hàng nội địa</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- (hidden submit) -->
        </form>

        <!-- Action buttons outside the inner form sections -->
        <div style="display:flex; gap:12px; align-items:center;">
            <a href="/DoHuyAn/Product/cart" style="color:#ee4d2d; text-decoration:none; font-size:.9rem; white-space:nowrap;"><i class="fa-solid fa-arrow-left"></i> Quay lại giỏ</a>
            <button class="btn-confirm" onclick="submitCheckout()">
                <i class="fa-solid fa-check"></i> Đặt hàng ngay
            </button>
        </div>
    </div>

    <!-- RIGHT: Summary -->
    <div class="checkout-summary">
        <div class="card">
            <div class="card-title" style="margin-bottom:14px;"><i class="fa-solid fa-receipt"></i> Đơn hàng của bạn</div>
            <?php
            $subtotal = 0;
            foreach ($cart as $item):
                $subtotal += $item['price'] * $item['quantity'];
            ?>
                <div class="summary-row">
                    <span class="sum-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                    <span class="sum-item-qty">x<?php echo $item['quantity']; ?></span>
                    <span class="sum-item-price"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</span>
                </div>
            <?php endforeach; ?>

            <div class="summary-row" style="margin-top:10px;">
                <span>Tạm tính</span>
                <span><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
            </div>
            <div class="summary-row">
                <span>Phí vận chuyển</span>
                <span style="color:#2e7d32; font-weight:600;">Miễn phí</span>
            </div>
            <?php if ($voucher): ?>
            <div class="summary-row" style="color:#2e7d32;">
                <span>Voucher (<?php echo htmlspecialchars($voucher['code']); ?>)</span>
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
            <div class="summary-total">
                <span>Cần thanh toán</span>
                <span><?php echo number_format($finalTotal, 0, ',', '.'); ?>đ</span>
            </div>
        </div>
    </div>
</div>

<script>
function switchDelivery(type) {
    document.getElementById('tab-ship').classList.toggle('active', type === 'ship');
    document.getElementById('tab-pickup').classList.toggle('active', type === 'pickup');
    document.getElementById('address-section').style.display = type === 'ship' ? 'block' : 'none';
    document.getElementById('pickup-section').style.display = type === 'pickup' ? 'block' : 'none';
    document.getElementById('delivery_method_input').value = type;
}

function selectPayment(el, method) {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('payment_method_input').value = method;
}

function submitCheckout() {
    const deliveryMethod = document.getElementById('delivery_method_input').value;
    const addressInput = document.getElementById('address-input');
    const addressHidden = document.getElementById('address_hidden');

    if (deliveryMethod === 'ship') {
        if (!addressInput.value.trim()) {
            addressInput.focus();
            addressInput.style.borderColor = '#e00';
            alert('Vui lòng nhập địa chỉ giao hàng!');
            return;
        }
        addressHidden.value = addressInput.value;
    } else {
        addressHidden.value = '300 Mai Bá Hương, Huyện Bình Chánh, TP. Hồ Chí Minh (Nhận tại cửa hàng)';
    }

    document.getElementById('checkoutForm').submit();
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
