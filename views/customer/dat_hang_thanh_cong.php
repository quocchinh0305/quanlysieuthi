<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../../config/payment.php";
require_once __DIR__ . "/../../config/product_images.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hóa Đơn Thành Công</title>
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
        <div class="market-order-success market-panel p-3 p-md-4">
            <div class="market-eyebrow mb-2">Cảm ơn bạn đã mua sắm</div>
            <h1 class="market-section-title mb-4">Đặt hàng thành công!</h1>

    <?php if ($order): ?>
        <h2 class="h5 fw-bold mb-3">Thông tin đơn hàng</h2>
        <div class="market-order-details mb-4">
            <p><b>Mã đơn hàng:</b> <?= htmlspecialchars($order['id']); ?></p>
            <p><b>Họ tên người nhận:</b> <?= htmlspecialchars($order['ten_nguoinhan']); ?></p>
            <p><b>Số điện thoại:</b> <?= htmlspecialchars($order['sdt_nguoinhan']); ?></p>
            <p><b>Địa chỉ nhận:</b> <?= htmlspecialchars($order['diachi']); ?></p>
            <p><b>Hình thức thanh toán:</b> <?= ($order['phuongthuc_thanhtoan'] == 'tienmat') ? 'Tiền mặt (COD)' : 'Chuyển khoản'; ?></p>
            <p class="mb-0"><b>Trạng thái thanh toán:</b> <?= $order['trangthai_thanhtoan'] === 'dathanhtoan' ? 'Đã thanh toán' : 'Chưa thanh toán'; ?></p>
        </div>

        <?php if ($order['phuongthuc_thanhtoan'] === 'chuyenkhoan' && $order['trangthai_thanhtoan'] === 'chuathanhtoan'): ?>
            <?php
            $noi_dung_chuyen_khoan = 'Thanh toan ' . $order['id'];
            $qr_url = 'https://img.vietqr.io/image/'
                . rawurlencode($thong_tin_nhan_chuyen_khoan['ma_ngan_hang'])
                . '-' . rawurlencode($thong_tin_nhan_chuyen_khoan['so_tai_khoan'])
                . '-compact2.png?amount=' . rawurlencode((string) (int) ($order['thucthu'] ?? $order['tongtien']))
                . '&addInfo=' . rawurlencode($noi_dung_chuyen_khoan)
                . '&accountName=' . rawurlencode($thong_tin_nhan_chuyen_khoan['chu_tai_khoan']);
            ?>
            <div class="market-panel p-3 p-md-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Quét mã QR để chuyển khoản</h2>
                <p>Ngân hàng: <?= htmlspecialchars($thong_tin_nhan_chuyen_khoan['ten_ngan_hang']); ?></p>
                <p>Số tài khoản: <?= htmlspecialchars($thong_tin_nhan_chuyen_khoan['so_tai_khoan']); ?></p>
                <p>Chủ tài khoản: <?= htmlspecialchars($thong_tin_nhan_chuyen_khoan['chu_tai_khoan']); ?></p>
                <p>Số tiền: <b><?= number_format((float)($order['thucthu'] ?? $order['tongtien']), 0, ',', '.'); ?>đ</b></p>
                <p>Nội dung chuyển khoản: <b><?= htmlspecialchars($noi_dung_chuyen_khoan); ?></b></p>
                <img class="img-fluid market-qr-code mb-3" src="<?= htmlspecialchars($qr_url, ENT_QUOTES, 'UTF-8'); ?>" alt="Mã QR chuyển khoản" width="260" height="260">
                <p class="market-muted mb-0">Đơn hàng sẽ được cập nhật đã thanh toán sau khi nhân viên xác nhận đã nhận tiền.</p>
            </div>
        <?php elseif ($order['phuongthuc_thanhtoan'] === 'tienmat'): ?>
            <p class="alert alert-success market-alert">Vui lòng thanh toán khi nhận hàng. Nhân viên sẽ cập nhật trạng thái sau khi nhận tiền.</p>
        <?php endif; ?>

        <h2 class="h5 fw-bold mb-3">Chi tiết sản phẩm</h2>
        <div class="table-responsive market-panel overflow-hidden mb-3">
        <table class="table market-cart-table mb-0">
            <thead>
                <tr>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col">Đơn vị</th>
                    <th scope="col">Số lượng</th>
                    <th scope="col">Đơn giá</th>
                    <th scope="col">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $order_items->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="market-cart-product">
                                <?php $product_image = getProductImageUrl($item['image'] ?? ''); ?>
                                <?php if ($product_image !== ''): ?>
                                    <img src="<?= htmlspecialchars($product_image, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
                                <?php endif; ?>
                                <span><?= htmlspecialchars($item['tensp'] ?? 'Sản phẩm không còn kinh doanh', ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($item['donvi'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= $item['soluong']; ?></td>
                        <td><?= number_format($item['gia'], 0, ',', '.'); ?>đ</td>
                        <td><?= number_format($item['gia'] * $item['soluong'], 0, ',', '.'); ?>đ</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>

        <?php
        $tienGiamDH = (float)($order['tiengiam'] ?? 0);
        $thucThuDH = (float)($order['thucthu'] ?? $order['tongtien']);
        ?>
        <div class="text-end mt-3">
            <p class="mb-1">Tạm tính: <strong><?= number_format((float)$order['tongtien'], 0, ',', '.'); ?>đ</strong></p>
            <?php if ($tienGiamDH > 0): ?>
                <p class="mb-1 text-success">Giảm giá: <strong>-<?= number_format($tienGiamDH, 0, ',', '.'); ?>đ</strong></p>
            <?php endif; ?>
            <p class="h5 fw-bold">Thanh toán: <span class="market-product-price"><?= number_format($thucThuDH, 0, ',', '.'); ?>đ</span></p>
        </div>
    <?php endif; ?>

        <a class="btn market-btn-primary px-4" href="/quanlysieuthi/views/customer/dashboard.php">Quay lại mua sắm</a>
        </div>
    </main>
</body>
</html>