<?php
$thoigianSession = 604800;
session_set_cookie_params($thoigianSession);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - Quản lý Siêu thị</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page auth-page">
    <main class="auth-card">
        <a class="market-brand auth-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
        <div class="market-eyebrow">Chào mừng trở lại</div>
        <h1 class="auth-title">Đăng nhập hệ thống</h1>

    <?php if(isset($_SESSION['error'])): ?>
        <p><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></p>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['success'])): ?>
        <p><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <form class="auth-form" action="../../controller/XacThucController.php?action=login" method="POST">
        <label for="login-email">Địa chỉ Email</label>
        <input id="login-email" type="email" name="email" required placeholder="Nhập email...">
        <label for="login-password">Mật khẩu</label>
        <input id="login-password" type="password" name="matkhau" required placeholder="Nhập mật khẩu...">
        <button type="submit">Đăng nhập</button>
    </form>

    <p class="auth-switch">Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a></p>
    </main>

</body>
</html>