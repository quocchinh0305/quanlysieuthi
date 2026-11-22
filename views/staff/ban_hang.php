<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$tong_tien = 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bán Hàng Tại Quầy</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261118" rel="stylesheet">
</head>
<body class="market-page pos-page">
    <div class="market-topline py-2">
        <div class="pos-container">Hệ thống bán hàng tại quầy</div>
    </div>
    <header class="market-header">
        <div class="pos-container pos-header">
            <a class="market-brand" href="/quanlysieuthi/controller/staff/BanHangController.php"><span class="market-brand-mark">V</span>VQC Market <span class="pos-header-label">· Bán hàng</span></a>
            <nav class="pos-nav" aria-label="Điều hướng nhân viên">
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Trang quản trị</a>
                <?php endif; ?>
                <a href="/quanlysieuthi/controller/staff/QuanLyDonHangController.php">Quản lý đơn online</a>
                <a href="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=lich_su">Lịch sử bán hàng</a>
                <a href="/quanlysieuthi/controller/DiemDanhController.php">Điểm danh</a>
                <a class="pos-logout" href="/quanlysieuthi/controller/XacThucController.php?action=logout">Đăng xuất</a>
            </nav>
        </div>
    </header>

    <main class="pos-container pos-main">
        <div class="pos-page-heading">
            <div>
                <div class="market-eyebrow">Quầy thu ngân</div>
                <h1 class="market-section-title">Bán hàng tại quầy</h1>
            </div>
            <span class="pos-live"><span></span> Đang hoạt động</span>
        </div>

        <section class="pos-panel pos-scan-panel">
            <form class="pos-scan-form" action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=them" method="POST">
                <label for="ma_vach">Nhập mã vạch hoặc mã sản phẩm</label>
                <div class="pos-scan-controls">
                    <input id="ma_vach" type="text" name="ma_vach" placeholder="Ví dụ: SP201" autofocus required>
                    <button class="pos-button pos-button-primary" type="submit">+ Thêm vào hóa đơn</button>
                </div>
            </form>
        </section>

        <div class="pos-workspace">
            <?php require __DIR__ . '/partials/ban_hang/gio_hang.php'; ?>

            <?php require __DIR__ . '/partials/ban_hang/thanh_toan.php'; ?>
        </div>

        <?php require __DIR__ . '/partials/ban_hang/danh_sach_san_pham.php'; ?>
    </main>
    <?php require __DIR__ . '/partials/ban_hang/tuong_tac.php'; ?>
</body>
</html>