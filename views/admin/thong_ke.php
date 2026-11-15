<?php
if (!isset($tongQuan, $doanhThuNgay)) {
    header('Location: ../../controller/admin/ThongKeController.php');
    exit;
}

$escapeDashboard = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard quản trị | VQC Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page backoffice-page admin-dashboard">
    <main class="container-fluid backoffice-main">
        <header class="admin-dashboard-hero">
            <div>
                <span class="admin-dashboard-eyebrow">VQC MARKET · TRUNG TÂM ĐIỀU HÀNH</span>
                <h1>Xin chào, Quản trị viên</h1>
                <p>Theo dõi hoạt động kinh doanh và vận hành siêu thị của bạn.</p>
            </div>
            <a class="btn btn-light admin-dashboard-logout" href="/quanlysieuthi/controller/XacThucController.php?action=logout">Đăng xuất</a>
        </header>

        <nav class="admin-dashboard-nav" aria-label="Điều hướng quản trị">
            <a class="active" aria-current="page" href="/quanlysieuthi/controller/admin/ThongKeController.php">Tổng quan</a>
            <a href="/quanlysieuthi/controller/admin/NhanSuController.php">Nhân sự</a>
            <a href="/quanlysieuthi/controller/admin/CaLamController.php">Ca làm</a>
            <a href="/quanlysieuthi/controller/admin/SanPhamController.php?action=list">Sản phẩm</a>
            <a href="/quanlysieuthi/controller/staff/BanHangController.php">Bán hàng tại quầy</a>
            <a href="/quanlysieuthi/controller/staff/QuanLyDonHangController.php">Đơn hàng online</a>
            <a href="/quanlysieuthi/controller/inventory/KhoHangController.php">Quản lý kho</a>
            <a href="/quanlysieuthi/controller/DiemDanhController.php">Điểm danh</a>
        </nav>

        <section class="admin-dashboard-filter card border-0 shadow-sm" aria-labelledby="report-filter-title">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div>
                        <h2 id="report-filter-title" class="h5 mb-1">Báo cáo doanh thu</h2>
                        <p class="text-secondary mb-0">Chọn khoảng thời gian muốn xem.</p>
                    </div>
                    <form class="row g-2 align-items-end" method="GET" action="ThongKeController.php">
                        <div class="col-12 col-sm-auto">
                            <label class="form-label small fw-semibold mb-1" for="date-from">Từ ngày</label>
                            <input class="form-control" id="date-from" type="date" name="from" value="<?= $escapeDashboard($dateFrom); ?>" required>
                        </div>
                        <div class="col-12 col-sm-auto">
                            <label class="form-label small fw-semibold mb-1" for="date-to">Đến ngày</label>
                            <input class="form-control" id="date-to" type="date" name="to" value="<?= $escapeDashboard($dateTo); ?>" required>
                        </div>
                        <div class="col-12 col-sm-auto">
                            <button class="btn btn-success w-100" type="submit">Xem báo cáo</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <div class="admin-dashboard-period">
            Kỳ báo cáo:
            <strong><?= date('d/m/Y', strtotime($dateFrom)); ?> – <?= date('d/m/Y', strtotime($dateTo)); ?></strong>
        </div>

        <section class="row g-3 g-xl-4 admin-dashboard-stats" aria-label="Chỉ số tổng quan">
            <div class="col-12 col-sm-6 col-xl">
                <article class="card admin-dashboard-stat admin-dashboard-stat-revenue h-100">
                    <div class="card-body">
                        <span class="admin-dashboard-stat-label">Doanh thu trong kỳ</span>
                        <strong class="admin-dashboard-stat-value"><?= number_format((float) ($tongQuan['tong_doanhthu'] ?? 0), 0, ',', '.'); ?><small>đ</small></strong>
                        <span class="admin-dashboard-stat-note">Tổng tiền đã thu</span>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <article class="card admin-dashboard-stat h-100">
                    <div class="card-body">
                        <span class="admin-dashboard-stat-label">Đơn đã thanh toán</span>
                        <strong class="admin-dashboard-stat-value"><?= number_format((int) ($tongQuan['tong_donhang'] ?? 0), 0, ',', '.'); ?><small>đơn</small></strong>
                        <span class="admin-dashboard-stat-note">Trong khoảng thời gian đã chọn</span>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <article class="card admin-dashboard-stat h-100">
                    <div class="card-body">
                        <span class="admin-dashboard-stat-label">Nhân viên đang làm</span>
                        <strong class="admin-dashboard-stat-value"><?= number_format((int) ($chiSoVanHanh['nhanvien_danglam'] ?? 0), 0, ',', '.'); ?><small>người</small></strong>
                        <span class="admin-dashboard-stat-note">Nhân sự đang hoạt động</span>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <article class="card admin-dashboard-stat h-100">
                    <div class="card-body">
                        <span class="admin-dashboard-stat-label">Sản phẩm đang bán</span>
                        <strong class="admin-dashboard-stat-value"><?= number_format((int) ($chiSoVanHanh['sanpham_dangban'] ?? 0), 0, ',', '.'); ?><small>mặt hàng</small></strong>
                        <span class="admin-dashboard-stat-note">Có thể bán tại quầy và online</span>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <article class="card admin-dashboard-stat admin-dashboard-stat-pending h-100">
                    <div class="card-body">
                        <span class="admin-dashboard-stat-label">Đơn chờ xác nhận</span>
                        <strong class="admin-dashboard-stat-value"><?= number_format((int) ($chiSoVanHanh['don_cho_xacnhan'] ?? 0), 0, ',', '.'); ?><small>đơn</small></strong>
                        <a class="admin-dashboard-stat-link" href="/quanlysieuthi/controller/staff/QuanLyDonHangController.php">Mở quản lý đơn hàng →</a>
                    </div>
                </article>
            </div>
        </section>

        <div class="row g-3 g-xl-4">
            <div class="col-12 col-xl-7">
                <section class="card admin-dashboard-panel h-100" aria-labelledby="daily-revenue-title">
                    <div class="card-header">
                        <div>
                            <h2 id="daily-revenue-title" class="h5 mb-1">Doanh thu theo ngày</h2>
                            <p class="text-secondary small mb-0">Các đơn đã thanh toán trong kỳ báo cáo.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 backoffice-table">
                            <thead><tr><th>Ngày</th><th>Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
                            <tbody>
                            <?php if ($doanhThuNgay->num_rows > 0): ?>
                                <?php while ($row = $doanhThuNgay->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= date('d/m/Y', strtotime($row['ngay'])); ?></td>
                                        <td><?= number_format((int) $row['sodon'], 0, ',', '.'); ?></td>
                                        <td class="text-end backoffice-price"><?= number_format((float) $row['doanhthu'], 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td class="text-center text-secondary py-4" colspan="3">Chưa có doanh thu trong khoảng ngày này.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-5">
                <section class="card admin-dashboard-panel h-100" aria-labelledby="channel-revenue-title">
                    <div class="card-header">
                        <div>
                            <h2 id="channel-revenue-title" class="h5 mb-1">Hiệu quả theo kênh</h2>
                            <p class="text-secondary small mb-0">So sánh bán tại quầy và trực tuyến.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 backoffice-table">
                            <thead><tr><th>Kênh bán</th><th>Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
                            <tbody>
                            <?php if ($doanhThuLoaiDon->num_rows > 0): ?>
                                <?php while ($row = $doanhThuLoaiDon->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= $row['loai_don'] === 'tai_quay' ? 'Tại quầy' : 'Trực tuyến'; ?></td>
                                        <td><?= number_format((int) $row['sodon'], 0, ',', '.'); ?></td>
                                        <td class="text-end backoffice-price"><?= number_format((float) $row['doanhthu'], 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td class="text-center text-secondary py-4" colspan="3">Chưa có dữ liệu trong kỳ.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
