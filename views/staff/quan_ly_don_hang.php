<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản Lý Đơn Hàng Trực Tuyến</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page backoffice-page online-orders-page">

    <main class="backoffice-main">
    <h1>Quản lý đơn hàng trực tuyến</h1>
    <p class="backoffice-nav">
        <a href="/quanlysieuthi/controller/staff/BanHangController.php">Quay lại màn hình bán hàng POS</a>
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            | <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay về trang quản trị</a>
        <?php endif; ?>
    </p>
    <?php if ($notice !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
    <div class="backoffice-table-wrap">
    <table class="backoffice-table">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Tên người nhận</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ giao</th>
                <th>Tổng tiền</th>
                <th>Sản phẩm</th>
                <th>Thanh toán</th>
                <th>Trạng thái thanh toán</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $danh_sach_don->fetch_assoc()): ?>
            <?php $chi_tiet_don = $danh_sach_chi_tiet_don[$row['id']] ?? []; ?>
            <tr>
                <td><b><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></b></td>
                <td><?= htmlspecialchars($row['ten_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($row['sdt_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($row['diachi'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="backoffice-price"><?= number_format((float) $row['thucthu'], 0, ',', '.'); ?>đ</td>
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
                <td><?= $row['phuongthuc_thanhtoan'] === 'chuyenkhoan' ? 'Chuyển khoản' : 'Tiền mặt (COD)'; ?></td>
                <td>
                    <form action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=cap_nhat_thanh_toan" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <select class="backoffice-select" name="trangthai_thanhtoan" aria-label="Trạng thái thanh toán đơn <?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <option value="chuathanhtoan" <?= $row['trangthai_thanhtoan'] === 'chuathanhtoan' ? 'selected' : ''; ?>>Chưa thanh toán</option>
                            <option value="dathanhtoan" <?= $row['trangthai_thanhtoan'] === 'dathanhtoan' ? 'selected' : ''; ?>>Đã thanh toán</option>
                        </select>
                        <button class="backoffice-button" type="submit">Cập nhật</button>
                    </form>
                </td>
                <td>
                    <span class="admin-status admin-status-<?= $row['trangthai_donhang'] === 'choxacnhan' ? 'tamnghi' : ($row['trangthai_donhang'] === 'dahuy' ? 'danghiviec' : 'danglam'); ?>">
                        <?= ['choxacnhan' => 'Chờ xác nhận', 'daxacnhan' => 'Đã xác nhận', 'danggiao' => 'Đang giao', 'dagiao' => 'Đã giao', 'dahuy' => 'Đã hủy'][$row['trangthai_donhang']] ?? 'Không xác định'; ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['trangthai_donhang'] === 'choxacnhan'): ?>
                        <div class="admin-order-actions">
                            <form method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=duyet">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button class="backoffice-button" type="submit">Duyệt đơn</button>
                            </form>
                            <form class="admin-cancel-order-form" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=huy&amp;id=<?= urlencode($row['id']); ?>" method="POST" onsubmit="return confirm('Xác nhận hủy đơn? Lý do sẽ được gửi cho khách hàng.');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <label for="reason-<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">Lý do hủy (khách hàng sẽ thấy)</label>
                                <textarea id="reason-<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>" name="lydo_huy" maxlength="500" rows="2" required placeholder="Ví dụ: Sản phẩm hiện không còn đủ số lượng..."></textarea>
                                <button class="backoffice-button admin-button-danger" type="submit">Hủy đơn</button>
                            </form>
                        </div>
                    <?php elseif ($row['trangthai_donhang'] === 'daxacnhan'): ?>
                        <form method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=cap_nhat_trang_thai">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="trangthai_donhang" value="danggiao">
                            <button class="backoffice-button" type="submit">Bắt đầu giao</button>
                        </form>
                    <?php elseif ($row['trangthai_donhang'] === 'danggiao'): ?>
                        <form method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=cap_nhat_trang_thai" onsubmit="return confirm('Xác nhận đơn hàng đã giao hoàn tất?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="trangthai_donhang" value="dagiao">
                            <button class="backoffice-button" type="submit">Xác nhận đã giao</button>
                        </form>
                    <?php elseif ($row['trangthai_donhang'] === 'dagiao'): ?>
                        <span class="market-muted">Đơn hàng đã giao hoàn thành</span>
                    <?php else: ?>
                        <span>Đã xử lý xong</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    </section>
    </main>

</body>
</html>