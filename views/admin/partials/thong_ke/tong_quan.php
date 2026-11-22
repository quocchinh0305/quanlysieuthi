<section class="row g-3 g-xl-4 admin-dashboard-stats" aria-label="Chỉ số tổng quan">
    <div class="col-12 col-sm-6 col-xl">
        <article class="card admin-dashboard-stat admin-dashboard-stat-revenue h-100">
            <div class="card-body">
                <span class="admin-dashboard-stat-label">Doanh thu trong kỳ</span>
                <strong class="admin-dashboard-stat-value"><?= number_format((float) ($tongQuanDoanhThu['tong_doanhthu'] ?? 0), 0, ',', '.'); ?><small>đ</small></strong>
                <span class="admin-dashboard-stat-note">Tổng tiền đã thu</span>
            </div>
        </article>
    </div>
    <div class="col-12 col-sm-6 col-xl">
        <article class="card admin-dashboard-stat h-100">
            <div class="card-body">
                <span class="admin-dashboard-stat-label">Đơn đã thanh toán</span>
                <strong class="admin-dashboard-stat-value"><?= number_format((int) ($tongQuanDoanhThu['tong_donhang'] ?? 0), 0, ',', '.'); ?><small>đơn</small></strong>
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
