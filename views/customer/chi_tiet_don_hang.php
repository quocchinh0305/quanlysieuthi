<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/product_images.php";

$escapeOrderDetail = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$orderStatuses = [
    'choxacnhan' => 'Chờ xác nhận',
    'daxacnhan' => 'Đã xác nhận',
    'danggiao' => 'Đang giao',
    'dagiao' => 'Đã giao',
    'dahuy' => 'Đã hủy'
];
$paymentStatuses = [
    'chuathanhtoan' => 'Chưa thanh toán',
    'dathanhtoan' => 'Đã thanh toán',
    'dahuy' => 'Đã hủy'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $order ? 'Chi tiết đơn hàng ' . $escapeOrderDetail($order['id']) : 'Không tìm thấy đơn hàng'; ?> - VQC Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page">
    <header class="market-header">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
            <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
            <a class="market-link" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su">&larr; Lịch sử đơn hàng</a>
        </div>
    </header>

    <main class="container py-4 py-lg-5">
        <?php if (!$order): ?>
            <section class="market-panel p-4 p-md-5 text-center">
                <div class="market-eyebrow mb-2">Đơn hàng</div>
                <h1 class="market-section-title mb-3">Không tìm thấy đơn hàng</h1>
                <p class="market-muted">Đơn hàng không tồn tại hoặc bạn không có quyền xem đơn này.</p>
                <a class="btn market-btn-primary px-4" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su">Quay lại lịch sử đơn hàng</a>
            </section>
        <?php else: ?>
            <?php
            $orderStatus = $order['trangthai_donhang'] ?? '';
            $paymentStatus = $order['trangthai_thanhtoan'] ?? '';
            $paymentMethod = $order['phuongthuc_thanhtoan'] ?? '';
            ?>
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <div class="market-eyebrow mb-2">Thông tin mua hàng</div>
                    <h1 class="market-section-title mb-2">Chi tiết đơn hàng</h1>
                    <p class="market-muted mb-0">Mã đơn: <strong><?= $escapeOrderDetail($order['id']); ?></strong></p>
                </div>
                <span class="badge rounded-pill text-bg-<?= $orderStatus === 'dahuy' ? 'danger' : ($orderStatus === 'dagiao' ? 'success' : 'primary'); ?> px-3 py-2">
                    <?= $escapeOrderDetail($orderStatuses[$orderStatus] ?? $orderStatus); ?>
                </span>
            </div>

            <section class="market-panel p-3 p-md-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Thông tin giao hàng và thanh toán</h2>
                <div class="market-order-details">
                    <p><b>Ngày đặt:</b> <?= $escapeOrderDetail($order['created_at'] ?? ''); ?></p>
                    <p><b>Người nhận:</b> <?= $escapeOrderDetail($order['ten_nguoinhan'] ?? ''); ?></p>
                    <p><b>Số điện thoại:</b> <?= $escapeOrderDetail($order['sdt_nguoinhan'] ?? ''); ?></p>
                    <p><b>Địa chỉ:</b> <?= $escapeOrderDetail($order['diachi'] ?? ''); ?></p>
                    <p><b>Hình thức thanh toán:</b> <?= $paymentMethod === 'tienmat' ? 'Tiền mặt (COD)' : 'Chuyển khoản'; ?></p>
                    <p class="mb-0"><b>Trạng thái thanh toán:</b> <?= $escapeOrderDetail($paymentStatuses[$paymentStatus] ?? $paymentStatus); ?></p>
                </div>
                <?php if ($orderStatus === 'dahuy'): ?>
                    <div class="market-cancellation-reason mt-3">
                        <span>Lý do hủy:</span>
                        <?= $escapeOrderDetail($order['lydo_huy'] ?: 'Chưa có thông tin lý do hủy.'); ?>
                    </div>
                <?php endif; ?>
            </section>

            <section>
                <h2 class="h5 fw-bold mb-3">Sản phẩm trong đơn</h2>
                <div class="table-responsive market-panel overflow-hidden">
                    <table class="table market-cart-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Sản phẩm</th>
                                <th scope="col">Đơn vị</th>
                                <th scope="col">Số lượng</th>
                                <th scope="col">Đơn giá</th>
                                <th scope="col">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($orderItems && $orderItems->num_rows > 0): ?>
                                <?php while ($item = $orderItems->fetch_assoc()): ?>
                                    <?php $productImage = getProductImageUrl($item['image'] ?? ''); ?>
                                    <tr>
                                        <td>
                                            <div class="market-cart-product">
                                                <?php if ($productImage !== ''): ?>
                                                    <img src="<?= $escapeOrderDetail($productImage); ?>" alt="" loading="lazy">
                                                <?php endif; ?>
                                                <span><?= $escapeOrderDetail($item['tensp'] ?? 'Sản phẩm không còn kinh doanh'); ?></span>
                                            </div>
                                        </td>
                                        <td><?= $escapeOrderDetail($item['donvi'] ?? '-'); ?></td>
                                        <td><?= (int) $item['soluong']; ?></td>
                                        <td><?= number_format((float) $item['gia'], 0, ',', '.'); ?>đ</td>
                                        <td><?= number_format((float) $item['gia'] * (int) $item['soluong'], 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="text-center market-muted py-4" colspan="5">Không có sản phẩm trong đơn hàng.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $tienGiamCT = (float)($order['tiengiam'] ?? 0);
                $thucThuCT = (float)($order['thucthu'] ?? $order['tongtien']);
                ?>
                <div class="text-end mt-3">
                    <p class="mb-1">Tạm tính: <strong><?= number_format((float)$order['tongtien'], 0, ',', '.'); ?>đ</strong></p>
                    <?php if ($tienGiamCT > 0): ?>
                        <p class="mb-1 text-success">Giảm giá: <strong>-<?= number_format($tienGiamCT, 0, ',', '.'); ?>đ</strong></p>
                    <?php endif; ?>
                    <p class="h5 fw-bold">Thanh toán: <span class="market-product-price"><?= number_format($thucThuCT, 0, ',', '.'); ?>đ</span></p>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
