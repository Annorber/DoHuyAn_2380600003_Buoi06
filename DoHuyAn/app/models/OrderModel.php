<?php
require_once 'app/config/database.php';

class OrderModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createOrder($name, $phone, $address, $cart_items, $total_price, $voucherCode = null, $discountAmount = 0, $deliveryMethod = 'ship', $paymentMethod = 'cod', $note = '') {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare('INSERT INTO orders (name, phone, address, voucher_code, discount_amount, delivery_method, payment_method, note) VALUES (:name, :phone, :address, :voucher_code, :discount_amount, :delivery_method, :payment_method, :note)');
            $stmt->execute([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'delivery_method' => $deliveryMethod,
                'payment_method' => $paymentMethod,
                'note' => $note
            ]);
            $order_id = $this->db->lastInsertId();

            $stmt = $this->db->prepare('INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)');
            foreach ($cart_items as $product_id => $item) {
                $stmt->execute([
                    'order_id' => $order_id,
                    'product_id' => $product_id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }

            $this->db->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getOrderById($id) {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderItems($order_id) {
        $stmt = $this->db->prepare('SELECT oi.*, p.name FROM order_items oi JOIN product p ON oi.product_id = p.id WHERE oi.order_id = :order_id');
        $stmt->execute(['order_id' => $order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
