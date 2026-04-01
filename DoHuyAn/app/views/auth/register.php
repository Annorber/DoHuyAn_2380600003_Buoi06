<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Shop Thanh Hoá</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{font-family:'Inter',sans-serif;background:#f5f5f5;display:flex;justify-content:center;align-items:center;height:100vh;}
        .register-box{background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,.1);width:340px;}
        h2{margin-bottom:20px;color:#ee4d2d;}
        .form-group{margin-bottom:15px;}
        .form-group label{display:block;margin-bottom:5px;font-weight:500;}
        .form-group input{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}
        .btn{background:#ee4d2d;color:#fff;padding:10px 0;border:none;border-radius:4px;width:100%;cursor:pointer;transition:background .2s;}
        .btn:hover{background:#d63d1f;}
        .msg{margin-bottom:15px;color:#d00;}
    </style>
</head>
<body>
<div class="register-box">
    <h2>Đăng ký</h2>
    <?php if (!empty($error)): ?>
        <div class="msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" action="/DoHuyAn/Auth/doRegister">
        <div class="form-group">
            <label for="name">Họ và tên</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button class="btn" type="submit">Đăng ký</button>
    </form>
    <p style="margin-top:10px;">Đã có tài khoản? <a href="/DoHuyAn/Auth/login">Đăng nhập</a></p>
</div>
</body>
</html>
