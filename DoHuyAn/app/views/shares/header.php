<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop Thanh Hoá - Quản lý sản phẩm</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Inter', sans-serif; background: #f5f5f5; color: #333; }

/* TOPBAR */
.topbar {
    background: linear-gradient(135deg, #ee4d2d 0%, #ff6533 100%);
    padding: 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 12px rgba(238,77,45,.35);
}
.topbar-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 12px 20px;
}
.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #fff;
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.5px;
    flex-shrink: 0;
}
.brand-icon { font-size: 1.6rem; }

.search-box {
    flex: 1;
    display: flex;
    background: #fff;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,.15);
}
.search-box input {
    flex: 1;
    border: none;
    outline: none;
    padding: 10px 14px;
    font-size: 0.9rem;
    font-family: 'Inter', sans-serif;
}
.search-box button {
    background: #ee4d2d;
    border: none;
    color: #fff;
    padding: 10px 20px;
    cursor: pointer;
    font-size: 1rem;
    transition: background .2s;
}
.search-box button:hover { background: #d63d1f; }

.nav-icons { display: flex; gap: 20px; align-items: center; }
.nav-icon-link {
    color: #fff;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 0.72rem;
    font-weight: 500;
    gap: 3px;
    position: relative;
    transition: opacity .2s;
}
.nav-icon-link:hover { opacity: 0.85; }
.nav-icon-link i { font-size: 1.3rem; }
.badge {
    position: absolute;
    top: -6px; right: -10px;
    background: #fff;
    color: #ee4d2d;
    border-radius: 10px;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 1px 5px;
    min-width: 18px;
    text-align: center;
}

/* SUBNAV */
.subnav {
    background: rgba(0,0,0,.08);
    border-top: 1px solid rgba(255,255,255,.15);
}
.subnav-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    gap: 0;
}
.subnav a {
    color: rgba(255,255,255,.95);
    text-decoration: none;
    padding: 9px 16px;
    font-size: 0.82rem;
    font-weight: 500;
    transition: background .2s;
    display: block;
}
.subnav a:hover { background: rgba(0,0,0,.12); }

/* HEADER ACTION BUTTONS (Login/Cart) */
.header-action-btn {
    color: #fff;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: opacity 0.2s;
}
.header-action-btn:hover {
    opacity: 0.85;
}
.user-greeting {
    color: rgba(255,255,255,0.9);
    font-size: 0.9rem;
    font-weight: 500;
}
.cart-badge {
    background: #fff;
    color: #ee4d2d;
    font-size: 0.75rem;
    font-weight: 800;
    padding: 2px 6px;
    border-radius: 12px;
}

/* PAGE WRAPPER */
.page-wrapper { max-width: 1200px; margin: 0 auto; padding: 24px 20px; }
</style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div style="display: flex; align-items: center; gap: 20px;">
            <a href="/DoHuyAn/Product/" class="brand">
                <span class="brand-icon"><i class="fa-solid fa-basket-shopping"></i></span>
                <span style="font-size:1.2rem; font-weight:800; letter-spacing:0.5px; text-transform:uppercase;">SHOPPING TH</span>
            </a>
            <?php
            $cartCount = 0;
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $item) {
                    $cartCount += $item['quantity'];
                }
            }
            ?>
            <a href="/DoHuyAn/Product/cart" class="header-action-btn">
                <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
            
            <!-- BÀI 6.4: Chuyển đổi trạng thái Đăng Nhập / Đăng Xuất bằng Javascript -->
            <!-- Các nút ban đầu sẽ ẩn đi, sau đó JS sẽ quyết định hiển thị nút nào -->
            <a class="header-action-btn" id="nav-login" href="/DoHuyAn/Auth/login" style="display: none;">
                <i class="fa-solid fa-user"></i> Đăng nhập
            </a>
            <a class="header-action-btn" id="nav-register" href="/DoHuyAn/Auth/register" style="display: none;">
                <i class="fa-solid fa-user-plus"></i> Đăng ký
            </a>
            
            <!-- Nút Admin: JS sẽ hiện nếu role trong JWT = 'admin' -->
            <a href="/DoHuyAn/Admin/dashboard" class="header-action-btn" id="nav-admin-js" style="display: none; color: #ff9800;">
                <i class="fa-solid fa-shield-halved"></i> Quản Trị
            </a>
            
            <a class="header-action-btn" href="#" id="nav-logout" onclick="logout()" style="display: none;">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
            </a>
        </div>
        <form class="search-box" action="/DoHuyAn/Product/" method="GET">
            <input type="text" name="keyword" placeholder="Tìm sản phẩm..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <nav class="nav-icons">
            <a class="nav-icon-link" href="/DoHuyAn/Product/cart">
                <i class="fa-solid fa-cart-shopping"></i>
                Giỏ hàng
            </a>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a class="nav-icon-link" href="/DoHuyAn/Product/add">
                <i class="fa-solid fa-plus"></i>
                Thêm SP
            </a>
            <?php endif; ?>
        </nav>
    </div>
    <div class="subnav">
        <div class="subnav-inner">
            <a href="/DoHuyAn/Product/"><i class="fa-solid fa-house" style="margin-right:5px"></i>Trang chủ</a>
            <a href="/DoHuyAn/Product/"><i class="fa-solid fa-list" style="margin-right:5px"></i>Danh sách sản phẩm</a>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="/DoHuyAn/Product/add"><i class="fa-solid fa-circle-plus" style="margin-right:5px"></i>Thêm sản phẩm</a>
            <?php endif; ?>
            <a href="/DoHuyAn/Product/cart"><i class="fa-solid fa-bag-shopping" style="margin-right:5px"></i>Giỏ hàng</a>
        </div>
    </div>
</header>
<script>
// Hàm đơn giản giải mã phần payload của JWT (không cần secret key vì chỉ đọc data)
function getJwtPayload(token) {
    try {
        const base64Url = token.split('.')[1];
        const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        return JSON.parse(window.atob(base64));
    } catch (e) {
        return null;
    }
}

function logout() {
    localStorage.removeItem('jwtToken');
    location.href = '/DoHuyAn/Auth/logout';
}

document.addEventListener("DOMContentLoaded", function() {
    const token = localStorage.getItem('jwtToken');
    if (token) {
        // Có Token → đã đăng nhập
        document.getElementById('nav-login').style.display = 'none';
        document.getElementById('nav-register').style.display = 'none';
        document.getElementById('nav-logout').style.display = 'flex';

        // Giải mã JWT để lấy thông tin role
        const payload = getJwtPayload(token);
        if (payload && payload.data) {
            // Hiển thị nút Admin nếu role = 'admin'
            if (payload.data.role === 'admin') {
                const adminBtn = document.getElementById('nav-admin-js');
                if (adminBtn) adminBtn.style.display = 'flex';
            }
        }
    } else {
        // Chưa đăng nhập
        document.getElementById('nav-login').style.display = 'flex';
        document.getElementById('nav-register').style.display = 'flex';
        document.getElementById('nav-logout').style.display = 'none';
    }
});
</script>
<div class="page-wrapper">