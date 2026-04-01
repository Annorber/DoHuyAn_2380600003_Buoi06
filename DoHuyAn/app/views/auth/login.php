<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Shop Thanh Hoá</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{font-family:'Inter',sans-serif;background:#f5f5f5;display:flex;justify-content:center;align-items:center;height:100vh;}
        .login-box{background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,.1);width:320px;}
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
<div class="login-box">
    <h2>Đăng nhập</h2>
    <?php if (!empty($error)): ?>
        <div class="msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form id="login-form">
        <div class="form-group">
            <label for="email">Email</label>
            <!-- Trong slide của bạn dùng username nhưng CSDL đang dùng email nên tôi vẫn giữ email -->
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button class="btn" type="submit">Đăng nhập</button>
    </form>
    <p style="margin-top:10px;">Chưa có tài khoản? <a href="/DoHuyAn/Auth/register">Đăng ký</a></p>
</div>

<script>
document.getElementById('login-form').addEventListener('submit', function(event) {
    event.preventDefault();
    const formData = new FormData(this);
    const jsonData = {};
    formData.forEach((value, key) => {
        jsonData[key] = value;
    });
    
    // Gọi phương thức Login từ API
    fetch('/DoHuyAn/api/index.php?controller=auth', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(jsonData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.token) {
            // Lưu token như mục 6.4 yêu cầu
            localStorage.setItem('jwtToken', data.token);
            location.href = '/DoHuyAn/Product';
        } else {
            alert(data.message || 'Đăng nhập thất bại');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra trong quá trình hệ thống.');
    });
});
</script>

</body>
</html>
