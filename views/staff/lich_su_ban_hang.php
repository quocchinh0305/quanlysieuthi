<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ten_nhan_vien = $_SESSION['user_name'] ?? 'bạn';
$la_admin = ($_SESSION['user_role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lịch sử bán hàng</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page pos-page">
<header class="market-header">
    <div class="pos-container pos-header">
        <a class="market-brand" href="/quanlysieuthi/controller/staff/BanHangController.php"><span class="market-brand-mark">V</span>VQC Market <span class="pos-header-label">· Nhân viên</span></a>
        <nav class="pos-nav" aria-label="Điều hướng lịch sử bán hàng">
            <?php if ($la_admin): ?>
                <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay về trang quản trị</a>
            <?php endif; ?>
            <a class="pos-back-link" href="/quanlysieuthi/controller/staff/BanHangController.php">&larr; Quay lại màn hình bán hàng</a>
        </nav>
    </div>
</header>
<main class="pos-container pos-main">
    <div class="pos-page-heading">
        <div>
            <div class="market-eyebrow">Báo cáo trong ngày</div>
            <h1 class="market-section-title">Lịch sử bán hàng<?= isset($_GET['ngay']) ? ' ngày ' . htmlspecialchars(date('d/m/Y', strtotime($ngayBaoCao)), ENT_QUOTES, 'UTF-8') : ''; ?></h1>
        </div>
    </div>
    <p class="pos-history-intro">
        Chào <?= htmlspecialchars($ten_nhan_vien, ENT_QUOTES, 'UTF-8'); ?>,
        <?= $la_admin ? 'đây là kết quả bán hàng toàn hệ thống' : 'đây là kết quả bán hàng của bạn'; ?>
        trong ngày <?= htmlspecialchars(date('d/m/Y', strtotime($ngayBaoCao)), ENT_QUOTES, 'UTF-8'); ?>.
    </p>
    <?php if ($la_admin): ?>
        <p class="pos-history-intro">Chỉ đơn admin tạo từ sau khi bật tính năng này mới có thể giao cho nhân viên; đơn cũ không xác định được người tạo sẽ không thể chuyển.</p>
    <?php endif; ?>
    <?php if ($thongBao !== ''): ?>
        <p class="pos-history-intro" role="status"><?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="pos-history-intro" role="alert"><?= htmlspecialchars($loi, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form class="pos-scan-form mb-3" action="/quanlysieuthi/controller/staff/BanHangController.php" method="GET">
        <input type="hidden" name="hanh_dong" value="lich_su">
        <label for="pos-ngay-lich-su">Ngày bán hàng</label>
        <div class="pos-scan-controls">
            <input id="pos-ngay-lich-su" type="date" name="ngay" value="<?= htmlspecialchars($ngayBaoCao, ENT_QUOTES, 'UTF-8'); ?>" required>
            <button class="pos-button pos-button-primary" type="submit">Xem lịch sử</button>
        </div>
    </form>

    <section class="pos-stat-grid">
        <div class="pos-stat-card">
            <span>Doanh thu trong ngày</span>
            <strong><?= number_format((float) ($thong_ke['tong_doanh_thu'] ?? 0), 0, ',', '.'); ?>đ</strong>
        </div>
        <div class="pos-stat-card">
            <span>Số đơn đã thanh toán</span>
            <strong><?= number_format((int) ($thong_ke['so_don'] ?? 0), 0, ',', '.'); ?></strong>
        </div>
        <div class="pos-stat-card">
            <span>Khách hàng trong ngày</span>
            <strong><?= number_format((int) ($thong_ke['so_khach_hang'] ?? 0), 0, ',', '.'); ?></strong>
        </div>
    </section>

    <section class="pos-panel pos-products">
        <div class="pos-panel-heading">
            <h2><?= $la_admin ? 'Các đơn hàng toàn hệ thống' : 'Các đơn hàng bạn đã xử lý'; ?></h2>
        </div>
        <div class="pos-table-wrap">
            <table class="pos-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Loại đơn</th>
                        <th>Thời gian</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Tổng tiền</th>
                        <th>Sản phẩm</th>
                        <th>Hóa đơn</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <?php if ($la_admin): ?>
                            <th>Nhân viên / giao đơn</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lich_su_ban_hang->num_rows > 0): ?>
                        <?php while ($don_hang = $lich_su_ban_hang->fetch_assoc()): ?>
                            <?php $chi_tiet_don = $chi_tiet_theo_don[$don_hang['id']] ?? []; ?>
                            <tr>
                                <td><?= htmlspecialchars($don_hang['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= $don_hang['loai_don'] === 'online' ? 'Đặt online' : 'Tại quầy'; ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($don_hang['thoigian_ban'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($don_hang['ten_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($don_hang['sdt_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= number_format((float) $don_hang['tongtien'], 0, ',', '.'); ?>đ</td>
                                <td>
                                    <details>
                                        <summary>Xem <?= number_format(count($chi_tiet_don), 0, ',', '.'); ?> mặt hàng</summary>
                                        <?php if ($chi_tiet_don): ?>
                                            <ul>
                                                <?php foreach ($chi_tiet_don as $san_pham): ?>
                                                    <li>
                                                        <?= htmlspecialchars($san_pham['tensp'] ?? 'Sản phẩm không còn trong danh mục', ENT_QUOTES, 'UTF-8'); ?>
                                                        — <?= number_format((int) $san_pham['soluong'], 0, ',', '.'); ?>
                                                        <?= htmlspecialchars($san_pham['donvi'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                                        × <?= number_format((float) $san_pham['gia'], 0, ',', '.'); ?>đ
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            <span>Đơn chưa có chi tiết sản phẩm.</span>
                                        <?php endif; ?>
                                    </details>
                                </td>
                                <td>
                                    <a href="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=in_hoa_don&amp;id=<?= urlencode($don_hang['id']); ?>" target="_blank" rel="noopener">
                                        Xem / in
                                    </a>
                                </td>
                                <td>
                                    <?php
                                    $phuong_thuc = [
                                        'tienmat' => 'Tiền mặt',
                                        'chuyenkhoan' => 'Chuyển khoản',
                                        'the' => 'Thẻ ngân hàng'
                                    ];
                                    echo htmlspecialchars($phuong_thuc[$don_hang['phuongthuc_thanhtoan']] ?? $don_hang['phuongthuc_thanhtoan'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                </td>
                                <td>
                                    <?php if ($don_hang['trangthai_donhang'] === 'dahuy'): ?>
                                        Đã hủy
                                    <?php elseif ($don_hang['trangthai_thanhtoan'] === 'dathanhtoan'): ?>
                                        Đã thanh toán
                                    <?php else: ?>
                                        Chưa thanh toán
                                    <?php endif; ?>
                                </td>
                                <?php if ($la_admin): ?>
                                    <td>
                                        <span><?= htmlspecialchars($don_hang['ten_nhanvien'] ?: $don_hang['id_nhanvien'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php if ((int) $don_hang['do_admin_tao'] === 1): ?>
                                            <small> · Đơn admin tạo</small>
                                            <?php if ($don_hang['trangthai_donhang'] !== 'dahuy' && $don_hang['trangthai_thanhtoan'] === 'dathanhtoan'): ?>
                                                <?php if (count($danhSachNhanVien) > 0): ?>
                                                    <form method="POST" action="BanHangController.php?hanh_dong=chuyen_don">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($maCSRF, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <input type="hidden" name="id_don_hang" value="<?= htmlspecialchars($don_hang['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <label>
                                                            <span class="visually-hidden">Giao đơn <?= htmlspecialchars($don_hang['id'], ENT_QUOTES, 'UTF-8'); ?> cho nhân viên</span>
                                                            <select name="id_nhanvien" required>
                                                                <?php foreach ($danhSachNhanVien as $nhanVienTuyChon): ?>
                                                                    <option value="<?= htmlspecialchars($nhanVienTuyChon['id'], ENT_QUOTES, 'UTF-8'); ?>"<?= $nhanVienTuyChon['id'] === $don_hang['id_nhanvien'] ? ' selected' : ''; ?>>
                                                                        <?= htmlspecialchars($nhanVienTuyChon['hoten'], ENT_QUOTES, 'UTF-8'); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </label>
                                                        <button type="submit">Giao đơn</button>
                                                    </form>
                                                <?php else: ?>
                                                    <small>Chưa có nhân viên đang hoạt động.</small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td class="pos-empty" colspan="<?= $la_admin ? '11' : '10'; ?>">Bạn chưa có đơn hàng nào được giao hoặc xử lý.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>