<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page">
<header class="market-header">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
        <a class="market-link" href="/quanlysieuthi/controller/customer/CartController.php?action=index">&larr; Quay lại giỏ hàng</a>
    </div>
</header>
<main class="container py-4 py-lg-5">
    <div class="market-eyebrow mb-2">Hoàn tất đơn hàng</div>
    <h1 class="market-section-title mb-4">Thanh toán đơn hàng</h1>

    <form class="market-panel p-3 p-md-4" action="/quanlysieuthi/controller/customer/ThanhToanController.php?action=xu_ly" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">Thông tin người nhận hàng</h2>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="ten_nguoinhan">Tên người nhận:</label>
                <input class="form-control" type="text" id="ten_nguoinhan" name="ten_nguoinhan" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="sdt_nguoinhan">Số điện thoại:</label>
                <input class="form-control" type="text" id="sdt_nguoinhan" name="sdt_nguoinhan" value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div>
                <label class="form-label fw-semibold" for="diachi">Địa chỉ nhận hàng:</label>
                <textarea class="form-control" id="diachi" name="diachi" rows="3" required><?= htmlspecialchars($_SESSION['user_address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </section>

        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">Phương thức thanh toán</h2>
            <div class="market-payment-option mb-2">
                <label class="form-check-label d-flex align-items-center gap-2">
                    <input class="form-check-input mt-0" type="radio" name="phuongthuc_thanhtoan" value="tienmat" checked> Tiền mặt khi nhận hàng (COD)
                </label>
            </div>
            <div class="market-payment-option">
                <label class="form-check-label d-flex align-items-center gap-2">
                    <input class="form-check-input mt-0" type="radio" name="phuongthuc_thanhtoan" value="chuyenkhoan"> Chuyển khoản ngân hàng
                </label>
            </div>
        </section>

        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">Đơn hàng của bạn</h2>
            <div class="table-responsive market-panel overflow-hidden">
            <table class="table market-cart-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Sản phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Số lượng</th>
                        <th scope="col">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($gioHang)): ?>
                        <?php foreach ($gioHang as $idSanPham => $sanPham): ?>
                            <tr>
                                <td>
                                    <div class="market-cart-product">
                                        <?php if (!empty($sanPham['image'])): ?>
                                            <img src="<?= htmlspecialchars($sanPham['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($sanPham['tensp'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                </td>
                                <td><?= number_format((float)$sanPham['giasp'], 0, ',', '.'); ?>đ</td>
                                <td><?= (int)$sanPham['soluong']; ?></td>
                                <td><?= number_format((float)($sanPham['giasp'] * $sanPham['soluong']), 0, ',', '.'); ?>đ</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>Tổng thanh toán:</strong></td>
                        <td><strong><?= number_format((float)($tongTien ?? 0), 0, ',', '.'); ?>đ</strong></td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </section>

        <div class="text-end">
            <button class="btn market-btn-primary px-4 py-2" type="submit">Xác nhận đặt hàng</button>
        </div>
    </form>
</main>
</body>
</html>