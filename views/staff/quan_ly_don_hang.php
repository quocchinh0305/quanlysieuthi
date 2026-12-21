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

    <form class="backoffice-panel p-3 mb-3 d-flex flex-wrap gap-2 align-items-end" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php" method="GET">
        <label class="d-grid gap-1">
            <span>Tìm đơn hàng</span>
            <input type="search" name="tu_khoa" value="<?= htmlspecialchars($tu_khoa_don ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Mã đơn, tên hoặc số điện thoại">
        </label>
        <label class="d-grid gap-1">
            <span>Trạng thái đơn</span>
            <select name="trang_thai">
                <option value="tat_ca" <?= ($trang_thai_loc ?? '') === '' || ($trang_thai_loc ?? '') === 'tat_ca' ? 'selected' : ''; ?>>Tất cả</option>
                <option value="choxacnhan" <?= ($trang_thai_loc ?? '') === 'choxacnhan' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                <option value="daxacnhan" <?= ($trang_thai_loc ?? '') === 'daxacnhan' ? 'selected' : ''; ?>>Đã xác nhận</option>
                <option value="danggiao" <?= ($trang_thai_loc ?? '') === 'danggiao' ? 'selected' : ''; ?>>Đang giao</option>
                <option value="dagiao" <?= ($trang_thai_loc ?? '') === 'dagiao' ? 'selected' : ''; ?>>Đã giao</option>
                <option value="dahuy" <?= ($trang_thai_loc ?? '') === 'dahuy' ? 'selected' : ''; ?>>Đã hủy</option>
            </select>
        </label>
        <button class="backoffice-button" type="submit">Lọc đơn hàng</button>
        <a class="backoffice-button backoffice-button-link" href="/quanlysieuthi/controller/staff/QuanLyDonHangController.php">Xóa lọc</a>
    </form>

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
                    <?php if (($row['hoan_tien_trang_thai'] ?? '') === 'cho_xu_ly'): ?>
                        <div class="mt-2 text-start"><strong>Chờ hoàn <?= number_format((float) $row['thucthu'], 0, ',', '.'); ?>đ</strong><br>
                            <?= htmlspecialchars($row['hoan_tien_ngan_hang'] ?? '', ENT_QUOTES, 'UTF-8'); ?><br>
                            STK: <?= htmlspecialchars($row['hoan_tien_so_tai_khoan'] ?? '', ENT_QUOTES, 'UTF-8'); ?><br>
                            Chủ TK: <?= htmlspecialchars($row['hoan_tien_chu_tai_khoan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <form class="mt-2" method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=xac_nhan_hoan_tien" onsubmit="return confirm('Chỉ xác nhận sau khi đã chuyển khoản hoàn tiền thành công. Tiếp tục?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button class="backoffice-button" type="submit">Đánh dấu đã hoàn</button>
                        </form>
                    <?php elseif (($row['hoan_tien_trang_thai'] ?? '') === 'da_hoan'): ?>
                        <div class="mt-2">Đã hoàn tiền</div>
                    <?php endif; ?>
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
                    <?php elseif ($row['trangthai_donhang'] === 'danggiao'): ?>
                        <form method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=cap_nhat_trang_thai" onsubmit="return confirm('Xác nhận đơn hàng đã giao hoàn tất?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="trangthai_donhang" value="dagiao">
                            <button class="backoffice-button" type="submit">Xác nhận đã giao</button>
                        </form>
                        <form class="admin-cancel-order-form" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=huy&amp;id=<?= urlencode($row['id']); ?>" method="POST" onsubmit="return confirm('Hủy đơn đang giao và hoàn lại tồn kho?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <label>Lý do hủy</label>
                            <textarea name="lydo_huy" maxlength="500" rows="2" required></textarea>
                            <button class="backoffice-button admin-button-danger" type="submit">Hủy và hoàn kho</button>
                        </form>
                    <?php elseif ($row['trangthai_donhang'] === 'daxacnhan'): ?>
                        <form method="POST" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=cap_nhat_trang_thai">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="trangthai_donhang" value="danggiao">
                            <button class="backoffice-button" type="submit">Bắt đầu giao</button>
                        </form>
                        <form class="admin-cancel-order-form" action="/quanlysieuthi/controller/staff/QuanLyDonHangController.php?hanh_dong=huy&amp;id=<?= urlencode($row['id']); ?>" method="POST" onsubmit="return confirm('Hủy đơn đã xác nhận và hoàn lại tồn kho?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <label>Lý do hủy</label>
                            <textarea name="lydo_huy" maxlength="500" rows="2" required></textarea>
                            <button class="backoffice-button admin-button-danger" type="submit">Hủy và hoàn kho</button>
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
