<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/BannerModel.php';

class AdminController {
    private $db;
    
    public function __construct() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            die("Bạn không có quyền truy cập trang quản trị này.");
        }
        $this->db = (new Database())->getConnection();
    }

    public function dashboard() {
        // Fetch real products but mock the sold count
        $productModel = new ProductModel($this->db);
        $allProducts = $productModel->getProducts();
        
        $topProducts = [];
        // Assign fake sold count and calculate revenue
        foreach($allProducts as $p) {
            $sold = rand(50, 500);
            $topProducts[] = [
                'name' => htmlspecialchars($p->name),
                'price' => $p->price,
                'image' => htmlspecialchars($p->image),
                'sold' => $sold,
                'revenue' => $sold * $p->price
            ];
        }
        
        // Sort by sold descending
        usort($topProducts, function($a, $b) {
            return $b['sold'] <=> $a['sold'];
        });
        
        // Take top 5
        $topProducts = array_slice($topProducts, 0, 5);

        include 'app/views/admin/dashboard.php';
    }

    public function banners() {
        $bannerModel = new BannerModel($this->db);
        $banners = $bannerModel->getAllBanners();
        include 'app/views/admin/banners.php';
    }

    public function addBanner() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image_url = $_POST['image_url'] ?? '';
            $link = $_POST['link'] ?? '#';
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            if (!empty($image_url)) {
                $bannerModel = new BannerModel($this->db);
                $bannerModel->addBanner($image_url, $link, $is_active);
            }
            header('Location: /DoHuyAn/Admin/banners');
        }
    }

    public function toggleBanner($id) {
        $status = $_GET['status'] ?? 0;
        $bannerModel = new BannerModel($this->db);
        $bannerModel->toggleBanner($id, $status);
        header('Location: /DoHuyAn/Admin/banners');
    }

    public function deleteBanner($id) {
        $bannerModel = new BannerModel($this->db);
        $bannerModel->deleteBanner($id);
        header('Location: /DoHuyAn/Admin/banners');
    }

    public function categories() {
        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getCategories();
        include 'app/views/admin/categories.php';
    }

    public function editCategory($id) {
        $categoryModel = new CategoryModel($this->db);
        $category = $categoryModel->getCategoryById($id);
        include 'app/views/admin/edit_category.php';
    }

    public function updateCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $icon_url = $_POST['icon_url'];
            
            $categoryModel = new CategoryModel($this->db);
            $categoryModel->updateCategory($id, $name, $description, $icon_url);
            
            header('Location: /DoHuyAn/Admin/categories');
        }
    }
}
?>
