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
        <?php if (!empty($_SESSION['order_notice'])): ?><div class="alert alert-success"><?= htmlspecialchars($_SESSION['order_notice'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['order_notice']); ?></div><?php endif; ?>
        <?php if (!empty($_SESSION['order_error'])): ?><div class="alert alert-danger"><?= htmlspecialchars($_SESSION['order_error'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['order_error']); ?></div><?php endif; ?>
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
                                            <?php if (($row['hoan_tien_trang_thai'] ?? '') === 'cho_xu_ly'): ?>
                                                <div class="text-warning">Đang chờ hoàn tiền</div>
                                            <?php elseif (($row['hoan_tien_trang_thai'] ?? '') === 'da_hoan'): ?>
                                                <div class="text-success">Đã hoàn tiền</div>
                                            <?php endif; ?>
                                            <?php if ($row['phuongthuc_thanhtoan'] === 'chuyenkhoan' && empty($row['hoan_tien_trang_thai'])): ?>
                                                <button type="button" class="btn btn-sm btn-outline-success mt-2 js-refund-modal"
                                                    data-bs-toggle="modal" data-bs-target="#refundInfoModal" data-mode="request"
                                                    data-order="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    data-amount="<?= number_format((float)($row['thucthu'] ?? $row['tongtien']), 0, ',', '.'); ?>đ"
                                                    data-reason="<?= htmlspecialchars($row['lydo_huy'] ?: 'Chưa có thông tin lý do hủy.', ENT_QUOTES, 'UTF-8'); ?>">Nhập thông tin hoàn tiền</button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-success mb-1" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=chi_tiet&amp;id=<?= urlencode($row['id']); ?>">Chi tiết</a>
                                        <?php if ($row['trangthai_donhang'] == 'choxacnhan'): ?>
                                            <?php if ($row['phuongthuc_thanhtoan'] === 'chuyenkhoan' && $row['trangthai_thanhtoan'] === 'dathanhtoan'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger js-refund-modal" data-bs-toggle="modal" data-bs-target="#refundInfoModal"
                                                    data-mode="cancel" data-order="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    data-amount="<?= number_format((float)($row['thucthu'] ?? $row['tongtien']), 0, ',', '.'); ?>đ"
                                                    data-reason="Khách hàng chủ động hủy đơn hàng.">Hủy đơn &amp; nhập tài khoản hoàn</button>
                                            <?php else: ?>
                                                <form class="mt-1" action="/quanlysieuthi/controller/customer/ThanhToanController.php?action=huy_don" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button class="btn btn-sm btn-danger" type="submit">Hủy đơn</button>
                                                </form>
                                            <?php endif; ?>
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
    <div class="modal fade" id="refundInfoModal" tabindex="-1" aria-labelledby="refundInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <form id="refundInfoForm" method="POST" action="/quanlysieuthi/controller/customer/ThanhToanController.php?action=yeu_cau_hoan_tien">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="refundInfoModalLabel">Thông tin hoàn tiền</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="id" id="refundOrderId">
                    <p class="mb-2">Mã đơn: <strong id="refundOrderLabel"></strong></p>
                    <p class="mb-2">Số tiền dự kiến hoàn: <strong id="refundAmount"></strong></p>
                    <p class="mb-3">Lý do hủy: <span id="refundReason"></span></p>
                    <div class="mb-3"><label for="refundBank" class="form-label">Ngân hàng</label><input class="form-control" id="refundBank" name="hoan_tien_ngan_hang" maxlength="100" required placeholder="Ví dụ: Vietcombank"></div>
                    <div class="mb-3"><label for="refundAccount" class="form-label">Số tài khoản</label><input class="form-control" id="refundAccount" name="hoan_tien_so_tai_khoan" inputmode="numeric" pattern="[0-9]{6,30}" maxlength="30" required></div>
                    <div class="mb-2"><label for="refundHolder" class="form-label">Tên chủ tài khoản</label><input class="form-control" id="refundHolder" name="hoan_tien_chu_tai_khoan" maxlength="150" required></div>
                    <small class="text-muted">Chỉ gửi nếu bạn đã chuyển khoản. Nhân viên sẽ kiểm tra giao dịch trước khi hoàn tiền.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success" id="refundSubmitButton">Gửi thông tin nhận hoàn</button>
                </div>
            </form>
        </div></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.js-refund-modal').forEach(function (button) {
        button.addEventListener('click', function () {
            var mode = button.dataset.mode;
            var orderId = button.dataset.order;
            document.getElementById('refundOrderId').value = orderId;
            document.getElementById('refundOrderLabel').textContent = '#' + orderId;
            document.getElementById('refundInfoModalLabel').textContent = 'Thông tin hoàn tiền - #' + orderId;
            document.getElementById('refundAmount').textContent = button.dataset.amount;
            document.getElementById('refundReason').textContent = button.dataset.reason;
            document.getElementById('refundInfoForm').action = '/quanlysieuthi/controller/customer/ThanhToanController.php?action=' + (mode === 'cancel' ? 'huy_don' : 'yeu_cau_hoan_tien');
            document.getElementById('refundSubmitButton').textContent = mode === 'cancel' ? 'Hủy đơn & gửi thông tin hoàn' : 'Gửi thông tin nhận hoàn';
        });
    });
    </script>
</body>
</html>
