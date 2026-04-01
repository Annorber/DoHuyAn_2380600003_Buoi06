<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f4f6f9; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 250px; background: #343a40; color: #fff; height: 100vh; position: fixed; left: 0; top: 0; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid #4b545c; font-size: 1.25rem; font-weight: bold; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; flex: 1; overflow-y: auto; }
        .sidebar-menu li a { display: block; padding: 15px 20px; color: #c2c7d0; text-decoration: none; border-left: 3px solid transparent; transition: 0.2s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: #495057; color: #fff; border-left-color: #ee4d2d; }
        .sidebar-menu li a i { width: 25px; text-align: center; margin-right: 10px; }
        
        .main-content { margin-left: 250px; flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { background: #fff; padding: 15px 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; z-index: 10; }
        .topbar-right a { color: #555; text-decoration: none; font-weight: 500; margin-left: 15px; }
        .topbar-right a:hover { color: #ee4d2d; }
        
        .content { padding: 25px; flex: 1; overflow-y: auto; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .card-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 20px; color: #333; display: flex; justify-content: space-between; align-items: center; }
        
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        .table th { background: #f8f9fa; color: #495057; font-weight: 600; }
        
        .btn { padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-block; cursor: pointer; font-size: 0.9rem; border: none; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-family: 'Inter'; box-sizing: border-box; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; margin-bottom: 5px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-store"></i> HuyAn Admin
        </div>
        <ul class="sidebar-menu">
            <li><a href="/DoHuyAn/Admin/dashboard" <?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'class="active"' : ''; ?>><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
            <li><a href="/DoHuyAn/Admin/categories" <?php echo strpos($_SERVER['REQUEST_URI'], '/categories') !== false ? 'class="active"' : ''; ?>><i class="fa-solid fa-layer-group"></i> Danh mục</a></li>
            <li><a href="/DoHuyAn/Admin/banners" <?php echo strpos($_SERVER['REQUEST_URI'], '/banners') !== false ? 'class="active"' : ''; ?>><i class="fa-solid fa-images"></i> Banners QC</a></li>
            <li><a href="/DoHuyAn/Product/index"><i class="fa-solid fa-box-open"></i> Sản phẩm</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="topbar">
            <strong>Trang Quản Trị</strong>
            <div class="topbar-right">
                <span>Xin chào, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>!</span>
                <a href="/DoHuyAn/"><i class="fa-solid fa-house"></i> Xem trang chủ</a>
                <a href="/DoHuyAn/Auth/logout"><i class="fa-solid fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
        <div class="content">
