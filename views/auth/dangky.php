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
    <title>Đăng ký - Quản lý Siêu thị</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page auth-page">
    <main class="auth-card">
        <a class="market-brand auth-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
        <div class="market-eyebrow">Bắt đầu mua sắm dễ dàng</div>
        <h1 class="auth-title">Tạo tài khoản khách hàng</h1>

    <?php if(isset($_SESSION['register_error'])): ?>
        <p><?= htmlspecialchars($_SESSION['register_error']); unset($_SESSION['register_error']); ?></p>
    <?php endif; ?>

    <form class="auth-form" action="../../controller/XacThucController.php?action=register" method="POST">
        <label for="register-name">Họ và tên</label>
        <input id="register-name" type="text" name="hoten" required placeholder="Ví dụ: Nguyễn Văn A">

        <label for="register-email">Email đăng nhập</label>
        <input id="register-email" type="email" name="email" required placeholder="email@gmail.com">

        <label for="register-password">Mật khẩu</label>
        <input id="register-password" type="password" name="matkhau" required placeholder="Mật khẩu tài khoản">

        <label for="register-phone">Số điện thoại</label>
        <input id="register-phone" type="text" name="sodienthoai" required placeholder="0912345678">

        <label for="register-address">Địa chỉ giao hàng</label>
        <textarea id="register-address" name="diachi" placeholder="Số nhà, tên đường..."></textarea>

        <button type="submit">Hoàn tất đăng ký</button>
    </form>

    <p class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
    </main>

</body>
</html>