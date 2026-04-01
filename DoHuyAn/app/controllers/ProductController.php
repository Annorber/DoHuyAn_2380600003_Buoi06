<?php
// Require SessionHelper and other necessary files
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');



require_once('app/models/CategoryModel.php');
class ProductController
{    private $productModel;    private $db;    public function __construct()    {        $this->db = (new Database())->getConnection();        $this->productModel = new ProductModel($this->db);    }
    public function index()
    {
        // Yêu cầu bài giảng 6.4: Bỏ chặn bằng PHP Session vì JS Fetch sẽ kiểm tra Token và load API.
        
        // Load active banners
        require_once('app/models/BannerModel.php');
        $bannerModel = new BannerModel($this->db);
        $mainBanners = $bannerModel->getActiveBanners('main');
        $subBanners = $bannerModel->getActiveBanners('sub');

        // Load categories for the icon grid
        $categories = (new CategoryModel($this->db))->getCategories();

        // Danh sách sản phẩm PHP GET đã được xóa, List.php sẽ dùng FETCH gọi API.

        include 'app/views/product/list.php';
    }    public function show($id)    {        $product = $this->productModel->getProductById($id);        if ($product) {            include 'app/views/product/show.php';        }
        else {            echo "Không thấy sản phẩm.";        }    }    public function add()    {        if (!isset($_SESSION['user_id'])) {            header('Location: /DoHuyAn/Auth/login');            exit();        }        $categories = (new CategoryModel($this->db))->getCategories();        include_once 'app/views/product/add.php';    }    public function save()    {        if (!isset($_SESSION['user_id'])) {            header('Location: /DoHuyAn/Auth/login');            exit();        }        if ($_SERVER['REQUEST_METHOD'] == 'POST') {            $name = $_POST['name'] ?? '';            $description = $_POST['description'] ?? '';            $price = $_POST['price'] ?? '';            $discount_percent = $_POST['discount_percent'] ?? 0;            $category_id = $_POST['category_id'] ?? null;            $image = $_POST['image'] ?? '';            $errors = [];
            if (empty($errors)) {                $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image, $discount_percent);            }
            else {                $result = $errors;            }
            if (is_array($result)) {                $errors = $result;                $categories = (new CategoryModel($this->db))->getCategories();                include 'app/views/product/add.php';            }
            else {                header('Location: /DoHuyAn/Product');            }        }    }    public function edit($id)    {        if (!isset($_SESSION['user_id'])) {            header('Location: /DoHuyAn/Auth/login');            exit();        }        $product = $this->productModel->getProductById($id);        $categories = (new CategoryModel($this->db))->getCategories();        if ($product) {            include 'app/views/product/edit.php';        }
        else {            echo "Không thấy sản phẩm.";        }    }    public function update()    {        if (!isset($_SESSION['user_id'])) {            header('Location: /DoHuyAn/Auth/login');            exit();        }        if ($_SERVER['REQUEST_METHOD'] === 'POST') {            $id = $_POST['id'];            $name = $_POST['name'];            $description = $_POST['description'];            $price = $_POST['price'];            $discount_percent = $_POST['discount_percent'] ?? 0;            $category_id = $_POST['category_id'];            $image = $_POST['image'] ?? '';            $errors = [];
            if (empty($errors)) {                $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image, $discount_percent);            }
            else {                $edit = false;            }
            if ($edit) {                header('Location: /DoHuyAn/Product');            }
            else {                $product = $this->productModel->getProductById($id);                $categories = (new CategoryModel($this->db))->getCategories();                include 'app/views/product/edit.php';            }        }    }    public function delete($id)    {        if (!isset($_SESSION['user_id'])) {            header('Location: /DoHuyAn/Auth/login');            exit();        }        if ($this->productModel->deleteProduct($id)) {            header('Location: /DoHuyAn/Product');        }
        else {            echo "Đã xảy ra lỗi khi xóa sản phẩm.";        }    }
    public function addToCart($id)    {        $product = $this->productModel->getProductById($id);        if (!$product) {            echo "Không tìm thấy sản phẩm.";            return;        }        if (!isset($_SESSION['cart'])) {            $_SESSION['cart'] = [];        }        if (isset($_SESSION['cart'][$id])) {            $_SESSION['cart'][$id]['quantity']++;        }
        else {            $_SESSION['cart'][$id] = [                'name' => $product->name,                'price' => $product->price,                'quantity' => 1,                'image' => $product->image            ];        }        header('Location: /DoHuyAn/Product/cart');    }

    public function buyNow($id)
    {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        }
        else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }
        header('Location: /DoHuyAn/Product/checkout');
    }

    public function cart()
    {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $voucher = isset($_SESSION['voucher']) ? $_SESSION['voucher'] : null;
        include 'app/views/cart/cart.php';
    }

    public function applyVoucher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['voucher_code'] ?? '';
            require_once('app/models/VoucherModel.php');
            $voucherModel = new VoucherModel($this->db);
            $voucher = $voucherModel->checkVoucher($code);

            if ($voucher) {
                $_SESSION['voucher'] = [
                    'code' => $voucher['code'],
                    'discount_amount' => $voucher['discount_amount']
                ];
                $_SESSION['cart_message'] = "Áp dụng mã giảm giá thành công!";
            }
            else {
                $_SESSION['cart_error'] = "Mã giảm giá không hợp lệ hoặc đã hết hạn.";
            }
        }
        header('Location: /DoHuyAn/Product/cart');
    }

    public function removeVoucher()
    {
        if (isset($_SESSION['voucher'])) {
            unset($_SESSION['voucher']);
        }
        header('Location: /DoHuyAn/Product/cart');
    }

    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $quantity = (int)$_POST['quantity'];
            if (isset($_SESSION['cart'][$id])) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$id]['quantity'] = $quantity;
                }
                else {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header('Location: /DoHuyAn/Product/cart');
    }

    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /DoHuyAn/Product/cart');
    }

    public function checkout()
    {
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header('Location: /DoHuyAn/Product/cart');
            exit();
        }

        $cart = $_SESSION['cart'];
        $voucher = isset($_SESSION['voucher']) ? $_SESSION['voucher'] : null;
        include 'app/views/cart/checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                header('Location: /DoHuyAn/Product');
                exit();
            }

            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $delivery_method = $_POST['delivery_method'] ?? 'ship';
            $payment_method = $_POST['payment_method'] ?? 'cod';
            $note = $_POST['note'] ?? '';

            if (empty($name) || empty($phone) || empty($address)) {
                echo "Vui lòng điền đầy đủ thông tin giao hàng.";
                return;
            }

            $cart = $_SESSION['cart'];
            $total_price = 0;
            foreach ($cart as $item) {
                $total_price += $item['price'] * $item['quantity'];
            }

            $voucherCode = null;
            $discountAmount = 0;
            if (isset($_SESSION['voucher'])) {
                $voucherCode = $_SESSION['voucher']['code'];
                $discountAmount = $_SESSION['voucher']['discount_amount'];
                $total_price -= $discountAmount;
                if ($total_price < 0)
                    $total_price = 0;
            }

            require_once('app/models/OrderModel.php');
            $orderModel = new OrderModel($this->db);
            $orderId = $orderModel->createOrder($name, $phone, $address, $cart, $total_price, $voucherCode, $discountAmount, $delivery_method, $payment_method, $note);

            if ($orderId) {
                // Determine user email
                $userId = $_SESSION['user_id'] ?? null;
                $userEmail = '';
                if ($userId) {
                    require_once('app/models/UserModel.php');
                    $userModel = new UserModel($this->db);
                    $stmt = $this->db->prepare("SELECT email FROM account WHERE id = :id");
                    $stmt->execute(['id' => $userId]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($user)
                        $userEmail = $user['email'];
                }

                if ($payment_method !== 'cod') {
                    // Redirect to VNPAY
                    // Store necessary info in session to process mail later
                    $_SESSION['pending_order'] = [
                        'order_id' => $orderId, 'total' => $total_price, 'cart' => $cart,
                        'name' => $name, 'email' => $userEmail
                    ];

                    $vnp_TmnCode = "CGXZLS0Z"; // Mã website thử nghiệm VNPAY
                    $vnp_HashSecret = "XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN"; // Chuỗi bí mật thử nghiệm VNPAY
                    $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
                    $vnp_Returnurl = "http://localhost:8036/DoHuyAn/Product/vnpayReturn";

                    $vnp_TxnRef = $orderId;
                    $vnp_OrderInfo = "Thanh toan don hang D0" . $orderId;
                    $vnp_OrderType = "billpayment";
                    $vnp_Amount = $total_price * 100;
                    $vnp_Locale = "vn";
                    $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

                    $inputData = array(
                        "vnp_Version" => "2.1.0",
                        "vnp_TmnCode" => $vnp_TmnCode,
                        "vnp_Amount" => $vnp_Amount,
                        "vnp_Command" => "pay",
                        "vnp_CreateDate" => date('YmdHis'),
                        "vnp_CurrCode" => "VND",
                        "vnp_IpAddr" => $vnp_IpAddr,
                        "vnp_Locale" => $vnp_Locale,
                        "vnp_OrderInfo" => $vnp_OrderInfo,
                        "vnp_OrderType" => $vnp_OrderType,
                        "vnp_ReturnUrl" => $vnp_Returnurl,
                        "vnp_TxnRef" => $vnp_TxnRef
                    );

                    ksort($inputData);
                    $query = "";
                    $i = 0;
                    $hashdata = "";
                    foreach ($inputData as $key => $value) {
                        if ($i == 1) {
                            $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                        }
                        else {
                            $hashdata .= urlencode($key) . "=" . urlencode($value);
                            $i = 1;
                        }
                        $query .= urlencode($key) . "=" . urlencode($value) . '&';
                    }

                    $vnp_Url = $vnp_Url . "?" . $query;
                    if (isset($vnp_HashSecret)) {
                        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
                    }

                    header('Location: ' . $vnp_Url);
                    exit();
                }
                else {
                    // Save for Excel
                    $_SESSION['last_order'] = [
                        'order_id' => $orderId, 'total' => $total_price, 'cart' => $cart,
                        'name' => $name, 'email' => $userEmail
                    ];
                    unset($_SESSION['cart']);
                    unset($_SESSION['voucher']);
                    include 'app/views/cart/success.php';
                }
            }
            else {
                echo "Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại sau.";
            }
        }
    }

    public function vnpayReturn()
    {
        if (isset($_GET['vnp_ResponseCode']) && $_GET['vnp_ResponseCode'] == '00') {
            // Thanh toán thành công
            if (isset($_SESSION['pending_order'])) {
                $order = $_SESSION['pending_order'];
                $_SESSION['last_order'] = $order;
                unset($_SESSION['pending_order']);
                unset($_SESSION['cart']);
                unset($_SESSION['voucher']);
            }
            include 'app/views/cart/success.php';
        }
        else {
            echo "Thanh toán không thành công hoặc bị hủy. <a href='/DoHuyAn/Product/cart'>Quay lại giỏ hàng</a>";
        }
    }

    public function exportExcel()
    {
        if (!isset($_SESSION['last_order'])) {
            die("Không tìm thấy dữ liệu đơn hàng để xuất!");
        }

        $order = $_SESSION['last_order'];

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"hoadon_" . $order['order_id'] . ".xls\"");
        echo "\xEF\xBB\xBF"; // UTF-8 BOM

        echo "<table border='1'>";
        echo "<tr><th colspan='4' style='font-size:20px; font-weight:bold; background-color:#ee4d2d; color:#fff;'>HOÁ ĐƠN ĐẶT HÀNG SHOPPING TH</th></tr>";
        echo "<tr><td>Mã đơn:</td><td colspan='3'><b>#" . $order['order_id'] . "</b></td></tr>";
        echo "<tr><td>Tên khách hàng:</td><td colspan='3'>" . $order['name'] . "</td></tr>";
        echo "<tr><td>Email:</td><td colspan='3'>" . $order['email'] . "</td></tr>";
        echo "<tr><td colspan='4'></td></tr>"; // Blank line

        echo "<tr style='background-color:#f5f5f5;'>";
        echo "<th>STT</th><th>Tên sản phẩm</th><th>Số lượng</th><th>Đơn giá (VND)</th>";
        echo "</tr>";

        $i = 1;
        foreach ($order['cart'] as $item) {
            echo "<tr>";
            echo "<td>" . $i++ . "</td>";
            echo "<td>" . $item['name'] . "</td>";
            echo "<td>" . $item['quantity'] . "</td>";
            echo "<td>" . number_format($item['price'] * $item['quantity'], 0, ',', '.') . " đ</td>";
            echo "</tr>";
        }

        echo "<tr><td colspan='4'></td></tr>"; // Blank line
        echo "<tr><td colspan='3' align='right'><b>Tổng tiền:</b></td><td><b>" . number_format($order['total'], 0, ',', '.') . " đ</b></td></tr>";
        echo "</table>";
    }

    public function api_list()
    {
        include 'app/views/product/api_list.php';
    }
}
?>