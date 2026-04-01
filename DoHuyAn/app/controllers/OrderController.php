<?php
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';

class OrderController {
    private $db;
    private $orderModel;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /DoHuyAn/Auth/login');
            exit();
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /DoHuyAn/Product/cart');
            exit();
        }

        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        include 'app/views/order/checkout.php';
    }

    public function processCheckout() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /DoHuyAn/Auth/login');
            exit();
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /DoHuyAn/Product/cart');
            exit();
        }

        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        $order_id = $this->orderModel->createOrder($_SESSION['user_id'], $total_price, $cart);

        if ($order_id) {
            unset($_SESSION['cart']);
            header('Location: /DoHuyAn/Order/success/' . $order_id);
            exit();
        } else {
            echo "Đã có lỗi xảy ra trong quá trình thanh toán.";
        }
    }

    public function success($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /DoHuyAn/Auth/login');
            exit();
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            echo "Không tìm thấy đơn hàng.";
            return;
        }

        $items = $this->orderModel->getOrderItems($id);
        include 'app/views/order/success.php';
    }
}
?>
