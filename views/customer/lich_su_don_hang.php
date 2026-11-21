<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lịch Sử Mua Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page">
    <header class="market-header">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
            <a class="market-link" href="/quanlysieuthi/views/customer/dashboard.php">&larr; Tiếp tục mua sắm</a>
        </div>
    </header>

    <main class="container py-4 py-lg-5">
        <div class="market-eyebrow mb-2">Tài khoản của bạn</div>
        <h1 class="market-section-title mb-4">Lịch sử đơn hàng</h1>
        <div class="market-panel overflow-hidden">
            <div class="table-responsive">
                <table class="table market-cart-table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Mã đơn hàng</th>
                            <th scope="col">Ngày đặt</th>
                            <th scope="col">Người nhận</th>
                            <th scope="col">Số điện thoại</th>
                            <th scope="col">Địa chỉ</th>
                            <th scope="col">Tổng tiền</th>
                            <th scope="col">Giảm giá</th>
                            <th scope="col">Thực thu</th>
                            <th scope="col">Hình thức TT</th>
                            <th scope="col">Thanh toán</th>
                            <th scope="col">Trạng thái đơn</th>
                            <th scope="col">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($cacDonHang) && $cacDonHang->num_rows > 0): ?>
                            <?php while ($row = $cacDonHang->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($row['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($row['ten_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($row['sdt_nguoinhan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($row['diachi'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= number_format($row['tongtien'], 0, ',', '.'); ?>đ</td>
                                    <td>
                                        <?php if ((float)($row['tiengiam'] ?? 0) > 0): ?>
                                            <span class="text-success">-<?= number_format((float)$row['tiengiam'], 0, ',', '.'); ?>đ</span>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= number_format((float)($row['thucthu'] ?? $row['tongtien']), 0, ',', '.'); ?>đ</strong></td>
                                    <td><?= ($row['phuongthuc_thanhtoan'] == 'tienmat') ? 'Tiền mặt (COD)' : 'Chuyển khoản'; ?></td>
                                    <td><?= $row['trangthai_thanhtoan'] === 'dathanhtoan' ? 'Đã thanh toán' : ($row['trangthai_thanhtoan'] === 'dahuy' ? 'Đã hủy' : 'Chưa thanh toán'); ?></td>
                                    <td>
                                        <?php
                                        $orderStatuses = [
                                            'choxacnhan' => 'Chờ xác nhận',
                                            'daxacnhan' => 'Đã xác nhận',
                                            'danggiao' => 'Đang giao',
                                            'dagiao' => 'Đã giao',
                                            'dahuy' => 'Đã hủy'
                                        ];
                                        ?>
                                        <strong><?= htmlspecialchars($orderStatuses[$row['trangthai_donhang']] ?? $row['trangthai_donhang'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <?php if ($row['trangthai_donhang'] === 'dahuy'): ?>
                                            <div class="market-cancellation-reason">
                                                <span>Lý do hủy:</span>
                                                <?= htmlspecialchars($row['lydo_huy'] ?: 'Chưa có thông tin lý do hủy.', ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-success mb-1" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=chi_tiet&amp;id=<?= urlencode($row['id']); ?>">Chi tiết</a>
                                        <?php if ($row['trangthai_donhang'] == 'choxacnhan'): ?>
                                            <form action="/quanlysieuthi/controller/customer/ThanhToanController.php?action=huy_don" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Hủy đơn</button>
                                            </form>
                                        <?php else: ?>
                                            <a class="btn btn-sm market-btn-primary" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=mua_lai&amp;id=<?= urlencode($row['id']); ?>">Mua lại</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td class="text-center market-muted py-5" colspan="12">Bạn chưa có đơn hàng nào cả!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>