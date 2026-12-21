<?php
if (!isset($danhSachSanPhamTrang)) {
    header('Location: /quanlysieuthi/controller/customer/DashboardController.php');
    exit;
}
$dashboardUrl = '/quanlysieuthi/controller/customer/DashboardController.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VQC Market - Đi chợ thật dễ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
    <link rel="stylesheet" href="/quanlysieuthi/assets/css/market-chat.css?v=10">
</head>
<body class="market-page">
    <div class="market-topline py-2">
        <div class="container d-flex justify-content-between">
            <span>Thực phẩm tươi ngon mỗi ngày</span>
            <span class="d-none d-sm-inline">Giao hàng nhanh · Thanh toán tiện lợi</span>
        </div>
    </div>
    <header class="market-header">
        <div class="container py-3">
            <div class="row align-items-center g-3">
                <div class="col-7 col-lg-3">
                    <a class="market-brand" href="<?= $dashboardUrl; ?>"><span class="market-brand-mark">V</span>VQC Market</a>
                </div>
                <div class="col-12 col-lg-5 order-3 order-lg-2">
                    <div class="market-search-wrap">
                        <form class="market-search input-group" action="<?= $dashboardUrl; ?>" method="GET" role="search">
                            <input class="form-control" id="product-search" type="search" name="keyword" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm rau củ, thịt cá, đồ gia dụng..." aria-label="Tìm kiếm sản phẩm" aria-autocomplete="list" aria-controls="product-suggestions" aria-expanded="false" autocomplete="off">
                            <button class="btn market-btn-primary px-4" type="submit">Tìm kiếm</button>
                        </form>
                        <ul class="market-suggestions" id="product-suggestions" role="listbox" aria-label="Gợi ý sản phẩm" hidden></ul>
                    </div>
                </div>
                <div class="col-5 col-lg-4 order-2 order-lg-3 d-flex align-items-center justify-content-end gap-3">
                    <a class="market-link d-none d-md-inline" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su">Đơn hàng</a>
                    <a class="market-link d-none d-md-inline" href="/quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan"><?= htmlspecialchars($ten_khachhang, ENT_QUOTES, 'UTF-8'); ?></a>
                    <a class="market-link market-cart-link" href="/quanlysieuthi/controller/customer/CartController.php?action=index" aria-label="Giỏ hàng, <?= (int) $tong_so_mat_hang_gio; ?> sản phẩm">
                        <span aria-hidden="true">🛒</span><span class="d-none d-sm-inline">Giỏ hàng</span><span class="market-cart-count"><?= (int) $tong_so_mat_hang_gio; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-4 py-lg-5">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger market-alert" role="alert"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success market-alert" role="status"><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="row g-4">
            <?php require __DIR__ . '/partials/dashboard/danh_muc.php'; ?>

            <section class="col-lg-9" id="san-pham">
                <section class="market-hero p-4 p-md-5 mb-4">
                    <div class="market-hero-content">
                        <div class="market-eyebrow mb-3">Chợ online VQC</div>
                        <h1 class="mb-3">Tươi ngon mỗi ngày,<br>mua sắm thật thảnh thơi.</h1>
                        <p class="mb-4">Chọn thực phẩm yêu thích, đặt hàng nhanh chóng và để VQC chăm sóc bữa ăn của gia đình bạn.</p>
                        <a class="btn market-btn-primary rounded-pill px-4 py-2" href="#san-pham-list">Khám phá sản phẩm</a>
                    </div>
                </section>

                <?php if (!empty($danhSachChuongTrinhDashboard) || !empty($danhSachMaGiamDashboard)): ?>
                    <section class="market-panel p-4 mb-4" aria-labelledby="dashboard-promotions-title">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="market-eyebrow mb-1">Ưu đãi dành cho bạn</div>
                                <h2 class="h4 fw-bold mb-0" id="dashboard-promotions-title">Khuyến mãi &amp; mã giảm giá</h2>
                            </div>
                            <a class="btn btn-sm btn-outline-success" href="/quanlysieuthi/controller/customer/CartController.php?action=index">Xem giỏ hàng</a>
                        </div>
                        <div class="row g-3">
                            <?php foreach ($danhSachChuongTrinhDashboard as $chuongTrinh): ?>
                                <div class="col-12 col-md-6">
                                    <article class="h-100 rounded-3 border p-3 bg-light">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <h3 class="h6 fw-bold mb-2"><?= htmlspecialchars($chuongTrinh['tenchuongtrinh'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                            <span class="badge text-bg-danger">-<?= number_format((float)$chuongTrinh['phan_tram_giam'], 0, ',', '.'); ?>%</span>
                                        </div>
                                        <p class="small mb-1">Đơn tối thiểu <?= number_format((float)$chuongTrinh['dontoithieu'], 0, ',', '.'); ?>đ</p>
                                        <p class="small text-muted mb-0">Áp dụng đến <?= date('d/m/Y', strtotime($chuongTrinh['ketthuc'])); ?> · <?= ($chuongTrinh['hangthanhvien'] ?? 'TatCa') === 'TatCa' ? 'Mọi khách hàng' : 'Thành viên hạng ' . htmlspecialchars($chuongTrinh['hangthanhvien'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                            <?php foreach ($danhSachMaGiamDashboard as $maGiam): ?>
                                <div class="col-12 col-md-6">
                                    <article class="h-100 rounded-3 border border-success-subtle p-3">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <h3 class="h6 fw-bold mb-2">Mã <span class="text-success"><?= htmlspecialchars($maGiam['ma'], ENT_QUOTES, 'UTF-8'); ?></span></h3>
                                            <span class="badge text-bg-success">-<?= number_format((float)$maGiam['phan_tram_giam'], 0, ',', '.'); ?>%</span>
                                        </div>
                                        <p class="small mb-1">Nhập mã ở bước thanh toán · Đơn tối thiểu <?= number_format((float)$maGiam['dontoithieu'], 0, ',', '.'); ?>đ</p>
                                        <p class="small text-muted mb-0">Dùng đến <?= date('d/m/Y', strtotime($maGiam['ketthuc'])); ?><?= ($maGiam['hangthanhvien'] ?? 'TatCa') === 'TatCa' ? ' · Mọi khách hàng' : ' · Hạng ' . htmlspecialchars($maGiam['hangthanhvien'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                    <div>
                        <div class="market-eyebrow mb-1">Mua sắm cùng VQC</div>
                        <h2 class="market-section-title mb-0"><?= $tu_khoa !== '' ? 'Kết quả tìm kiếm' : 'Sản phẩm thiết yếu'; ?></h2>
                    </div>
                    <span class="market-muted small">Chất lượng tươi ngon, giá hợp lý</span>
                </div>

                <?php require __DIR__ . '/partials/dashboard/bo_loc.php'; ?>

                <?php require __DIR__ . '/partials/dashboard/danh_sach_san_pham.php'; ?>
            </section>
        </div>
        <footer class="text-center small market-muted py-5">© <?= date('Y'); ?> VQC Market · Luôn tươi ngon cho gia đình bạn</footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/quanlysieuthi/assets/js/market-dashboard.js?v=20261121"></script>
    <?php require __DIR__ . '/partials/dashboard/chat.php'; ?>
    <script src="/quanlysieuthi/assets/js/market-chat.js?v=11" defer></script>
</body>
</html>
