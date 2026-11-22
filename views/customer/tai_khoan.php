<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ của tôi - VQC</title>
    <link rel="stylesheet" href="/quanlysieuthi/assets/css/supermarket.css?v=20261117">
</head>
<body class="account-page">
    <header class="account-header">
        <a class="account-brand" href="/quanlysieuthi/views/customer/dashboard.php">
            <span class="account-brand-mark">V</span> VQC Market
        </a>
        <nav class="account-nav" aria-label="Điều hướng tài khoản">
            <a href="/quanlysieuthi/views/customer/dashboard.php">Trang chủ</a>
            <a href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su">Đơn hàng</a>
            <a href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=index">Giỏ hàng</a>
            <a class="account-logout" href="/quanlysieuthi/controller/XacThucController.php?action=logout">Đăng xuất</a>
        </nav>
    </header>

    <main class="account-main">
        <div class="account-heading">
            <p class="account-eyebrow">TÀI KHOẢN CỦA BẠN</p>
            <h1>Hồ sơ của tôi</h1>
            <p>Quản lý thông tin cá nhân và bảo mật tài khoản.</p>
        </div>

        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="account-notice account-notice-success" role="status">
                <?= htmlspecialchars($_SESSION['success_msg'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['success_msg']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="account-notice account-notice-error" role="alert">
                <?= htmlspecialchars($_SESSION['error_msg'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['error_msg']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($khachhang) && $khachhang): ?>
            <div class="account-grid">
                <section class="account-card">
                    <div class="account-card-heading">
                        <span class="account-icon" aria-hidden="true">01</span>
                        <div>
                            <h2>Thông tin cá nhân</h2>
                            <p>Cập nhật thông tin liên hệ của bạn.</p>
                        </div>
                    </div>

                    <form class="account-form" action="/quanlysieuthi/controller/customer/KhachHangController.php?action=updateTaiKhoan" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="account-field">
                            <label for="hoten">Họ và tên</label>
                            <input id="hoten" type="text" name="hoten" value="<?= htmlspecialchars($khachhang['hoten'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="name" required>
                        </div>

                        <div class="account-field">
                            <label for="email">Email</label>
                            <input id="email" type="email" value="<?= htmlspecialchars($khachhang['email'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                            <small>Email được dùng để đăng nhập và không thể thay đổi tại đây.</small>
                        </div>

                        <div class="account-field">
                            <label for="sodienthoai">Số điện thoại</label>
                            <input id="sodienthoai" type="tel" name="sodienthoai" value="<?= htmlspecialchars($khachhang['sodienthoai'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="tel">
                        </div>

                        <div class="account-field">
                            <label for="diachi">Địa chỉ</label>
                            <input id="diachi" type="text" name="diachi" value="<?= htmlspecialchars($khachhang['diachi'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="street-address">
                        </div>

                        <div class="account-member">
                            <span>Hạng thành viên</span>
                            <strong><?= htmlspecialchars($khachhang['hangthanhvien'] ?? 'Thường', ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>

                        <div class="account-member">
                            <span>Điểm tích lũy</span>
                            <strong><?= number_format((int) ($khachhang['diemtichluy'] ?? 0), 0, ',', '.'); ?> điểm</strong>
                        </div>

                        <button class="account-button" type="submit">Lưu thay đổi</button>
                    </form>
                </section>

                <div class="account-side">
                    <section class="account-card">
                        <div class="account-card-heading">
                            <span class="account-icon account-icon-security" aria-hidden="true">02</span>
                            <div>
                                <h2>Đổi mật khẩu</h2>
                                <p>Dùng mật khẩu mạnh để bảo vệ tài khoản.</p>
                            </div>
                        </div>

                        <form class="account-form" action="/quanlysieuthi/controller/customer/KhachHangController.php?action=doiMatKhau" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="account-field">
                                <label for="matkhau-hien-tai">Mật khẩu hiện tại</label>
                                <input id="matkhau-hien-tai" type="password" name="matkhau_hien_tai" autocomplete="current-password" required>
                            </div>
                            <div class="account-field">
                                <label for="matkhau-moi">Mật khẩu mới</label>
                                <input id="matkhau-moi" type="password" name="matkhau_moi" minlength="8" autocomplete="new-password" required>
                                <small>Mật khẩu cần có ít nhất 8 ký tự.</small>
                            </div>
                            <div class="account-field">
                                <label for="xac-nhan-matkhau">Xác nhận mật khẩu mới</label>
                                <input id="xac-nhan-matkhau" type="password" name="xac_nhan_matkhau" minlength="8" autocomplete="new-password" required>
                            </div>
                            <button class="account-button account-button-secondary" type="submit">Cập nhật mật khẩu</button>
                        </form>
                    </section>

                    <section class="account-danger">
                        <h2>Xóa tài khoản</h2>
                        <p>Thao tác này sẽ xóa vĩnh viễn tài khoản và không thể hoàn tác.</p>
                        <form action="/quanlysieuthi/controller/customer/KhachHangController.php?action=deleteTaiKhoan" method="POST" onsubmit="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa vĩnh viễn tài khoản này không? Mọi dữ liệu sẽ mất hoàn toàn!');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="account-button account-button-secondary">Xóa tài khoản vĩnh viễn</button>
                        </form>
                    </section>
                </div>
            </div>
        <?php else: ?>
            <div class="account-notice account-notice-error" role="alert">Không tìm thấy thông tin tài khoản.</div>
        <?php endif; ?>
    </main>
</body>
</html>