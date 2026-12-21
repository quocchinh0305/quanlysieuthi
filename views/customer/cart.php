<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ten_khachhang = $_SESSION['user_name'] ?? 'Bạn';
$cart = $cart ?? [];
$tong_tien = 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giỏ hàng - VQC Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261118" rel="stylesheet">
</head>
<body class="market-page">
    <div class="market-topline py-2">
        <div class="container d-flex justify-content-between">
            <span>Thực phẩm tươi ngon mỗi ngày</span>
            <span class="d-none d-sm-inline">Xin chào, <?= htmlspecialchars($ten_khachhang, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </div>
    <header class="market-header">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
            <a class="market-link" href="/quanlysieuthi/views/customer/dashboard.php">← Tiếp tục mua sắm</a>
        </div>
    </header>

    <main class="container py-4 py-lg-5">
        <div class="market-eyebrow mb-2">Đơn hàng của bạn</div>
        <h1 class="market-section-title mb-4">Giỏ hàng</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger market-alert" role="alert">
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success market-alert" role="status">
                <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($cart)): ?>
            <div class="row g-4 align-items-start">
                <section class="col-lg-8" aria-label="Sản phẩm trong giỏ">
                    <div class="market-panel overflow-hidden">
                            <div class="table-responsive">
                                <table class="table market-cart-table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Sản phẩm</th>
                                            <th scope="col">Đơn giá</th>
                                            <th scope="col">Số lượng</th>
                                            <th scope="col">Thành tiền</th>
                                            <th scope="col"><span class="visually-hidden">Thao tác</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart as $id => $item): ?>
                                            <?php
                                            $soluong = (int) $item['soluong'];
                                            $giasp = (float) $item['giasp'];
                                            $thanh_tien = $giasp * $soluong;
                                            $tong_tien += $thanh_tien;
                                            $safe_id = htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="market-cart-product">
                                                        <?php if (!empty($item['image'])): ?>
                                                            <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
                                                        <?php endif; ?>
                                                        <div>
                                                            <div class="fw-bold"><?= htmlspecialchars($item['tensp'], ENT_QUOTES, 'UTF-8'); ?></div>
                                                            <div class="small market-muted"><?= htmlspecialchars($item['donvi'], ENT_QUOTES, 'UTF-8'); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-nowrap"><?= number_format($giasp, 0, ',', '.'); ?>đ</td>
                                                <td>
                                                    <div class="market-quantity-stepper">
                                                        <form action="/quanlysieuthi/controller/customer/CartController.php?action=change_quantity" method="POST">
                                                            <input type="hidden" name="id" value="<?= $safe_id; ?>">
                                                            <input type="hidden" name="delta" value="-1">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                            <button type="submit"<?= $soluong <= 1 ? ' disabled' : ''; ?> aria-label="Giảm <?= htmlspecialchars($item['tensp'], ENT_QUOTES, 'UTF-8'); ?>">−</button>
                                                        </form>
                                                        <span class="market-quantity-stepper-value" aria-live="polite"><?= $soluong; ?></span>
                                                        <form action="/quanlysieuthi/controller/customer/CartController.php?action=change_quantity" method="POST">
                                                            <input type="hidden" name="id" value="<?= $safe_id; ?>">
                                                            <input type="hidden" name="delta" value="1">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                            <button type="submit" aria-label="Tăng <?= htmlspecialchars($item['tensp'], ENT_QUOTES, 'UTF-8'); ?>">+</button>
                                                        </form>
                                                    </div>
                                                </td>
                                                <td class="text-nowrap fw-semibold"><?= number_format($thanh_tien, 0, ',', '.'); ?>đ</td>
                                                <td>
                                                    <form action="/quanlysieuthi/controller/customer/CartController.php?action=delete" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                        <input type="hidden" name="id" value="<?= $safe_id; ?>">
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Xóa <?= htmlspecialchars($item['tensp'], ENT_QUOTES, 'UTF-8'); ?>">Xóa</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between gap-2 p-3 border-top">
                                <a class="btn btn-light" href="/quanlysieuthi/views/customer/dashboard.php">← Mua thêm sản phẩm</a>
                            </div>
                        </div>
                </section>

                <aside class="col-lg-4">
                    <div class="market-panel market-summary p-4">
                        <h2 class="h5 fw-bold mb-4">Tóm tắt đơn hàng</h2>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="market-muted">Tạm tính</span>
                            <span class="fw-semibold"><?= number_format($tong_tien, 0, ',', '.'); ?>đ</span>
                        </div>
                        <?php if (($giamHangGio ?? 0) > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Ưu đãi hạng <?= htmlspecialchars($tenHangGio, ENT_QUOTES, 'UTF-8'); ?> (<?= number_format($phanTramHangGio, 1, ',', '.'); ?>%)</span>
                                <span>-<?= number_format($giamHangGio, 0, ',', '.'); ?>đ</span>
                            </div>
                        <?php endif; ?>
                        <?php if (($giamChuongTrinhGio ?? 0) > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span><?= htmlspecialchars($tenChuongTrinhGio ?: 'Khuyến mãi', ENT_QUOTES, 'UTF-8'); ?> (<?= number_format($phanTramChuongTrinhGio, 1, ',', '.'); ?>%)</span>
                                <span>-<?= number_format($giamChuongTrinhGio, 0, ',', '.'); ?>đ</span>
                            </div>
                        <?php endif; ?>
                        <?php if (($tienGiamPhieuGio ?? 0) > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Mã giảm giá <?= htmlspecialchars($maPhieuGio, ENT_QUOTES, 'UTF-8'); ?></span>
                                <span>-<?= number_format($tienGiamPhieuGio, 0, ',', '.'); ?>đ</span>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="market-muted">Phí vận chuyển</span>
                            <span class="fw-semibold text-success">Miễn phí</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Tổng dự kiến</span>
                            <span class="fs-5 fw-bold text-success"><?= number_format($thucThuGio ?? $tong_tien, 0, ',', '.'); ?>đ</span>
                        </div>
                        <?php if (($tongGiamGio ?? 0) > 0): ?>
                            <p class="small text-muted">Ưu đãi được tính lại ở bước thanh toán nếu giỏ hàng hoặc điều kiện khuyến mãi thay đổi.</p>
                        <?php endif; ?>
                        <a class="btn market-btn-primary w-100 py-2" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=form_thanh_toan">Tiến hành đặt hàng</a>
                        <p class="small market-muted text-center mt-3 mb-0">Đơn hàng của bạn được bảo mật an toàn.</p>
                    </div>
                </aside>
            </div>
        <?php else: ?>
            <div class="market-empty">
                <div class="fs-1 mb-3" aria-hidden="true">🛒</div>
                <h2 class="h4 fw-bold">Giỏ hàng đang trống</h2>
                <p class="market-muted mb-4">Hãy khám phá các sản phẩm tươi ngon tại VQC Market.</p>
                <a class="btn market-btn-primary rounded-pill px-4" href="/quanlysieuthi/views/customer/dashboard.php">Bắt đầu mua sắm</a>
            </div>
        <?php endif; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
