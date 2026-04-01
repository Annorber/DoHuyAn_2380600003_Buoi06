<?php
class MailHelper {
    public static function sendOrderEmail($email, $name, $orderId, $total, $cart) {
        $subject = "Xac nhan don hang #$orderId - Shopping TH";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Shopping TH <no-reply@shoppingth.vn>\r\n";
        
        $message = "<h2>Cảm ơn $name đã đặt hàng!</h2>";
        $message .= "<p>Mã đơn hàng: <strong>#$orderId</strong></p>";
        $message .= "<p>Tổng tiền thanh toán: <strong>" . number_format($total, 0, ',', '.') . "đ</strong></p>";
        $message .= "<h3>Chi tiết sản phẩm:</h3><ul>";
        foreach ($cart as $item) {
            $message .= "<li>" . $item['name'] . " x " . $item['quantity'] . " - " . number_format($item['price'] * $item['quantity'], 0, ',', '.') . "đ</li>";
        }
        $message .= "</ul>";
        $message .= "<p>Chúng tôi sẽ giao hàng trong thời gian sớm nhất.</p>";
        
        return mail($email, $subject, $message, $headers);
    }
}
?>
