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

        <?php if (!empty($tienGiamHang) && $tienGiamHang > 0): ?>
        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">🏅 Ưu đãi thành viên hạng <?= htmlspecialchars($tenHangHienTai ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="alert alert-info mb-0 d-flex align-items-center gap-2">
                <span>Bạn được giảm <strong><?= number_format($phanTramGiamHang, 1, ',', '.'); ?>%</strong> theo hạng thành viên <strong><?= htmlspecialchars($tenHangHienTai ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                    → Tiết kiệm <strong><?= number_format($tienGiamHang, 0, ',', '.'); ?>đ</strong></span>
            </div>
        </section>
        <?php elseif (!empty($tenHangHienTai)): ?>
        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">🏅 Hạng thành viên: <?= htmlspecialchars($tenHangHienTai ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="alert alert-secondary mb-0 small">
                Hạng hiện tại chưa có ưu đãi giảm giá. Mua sắm thêm để nâng hạng và nhận ưu đãi!
            </div>
        </section>
        <?php endif; ?>

        <?php if (!empty($danhSachChuongTrinhKM)): ?>
        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">🎉 Chương trình khuyến mãi</h2>
            <?php foreach ($danhSachChuongTrinhKM as $ct): ?>
                <?php
                $ctDuDieuKien = (float)$tongTien >= (float)$ct['dontoithieu'];
                $laCTDuocChon = $chuongTrinhKM && (int)$chuongTrinhKM['id'] === (int)$ct['id'];
                ?>
                <div class="alert <?= $laCTDuocChon ? 'alert-success' : ($ctDuDieuKien ? 'alert-light border' : 'alert-light border opacity-50'); ?> mb-2 py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($ct['tenchuongtrinh'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span class="badge bg-danger ms-1">-<?= number_format((float)$ct['phan_tram_giam'], 0, ',', '.'); ?>%</span>
                            <?php if ($laCTDuocChon): ?>
                                <span class="badge bg-success ms-1">Đang áp dụng</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">HSD: <?= date('d/m/Y', strtotime($ct['ketthuc'])); ?></small>
                    </div>
                    <small class="text-muted">
                        Đơn tối thiểu <?= number_format((float)$ct['dontoithieu'], 0, ',', '.'); ?>đ
                        <?php if (!$ctDuDieuKien): ?>
                            · <span class="text-danger">Chưa đủ điều kiện</span>
                        <?php endif; ?>
                    </small>
                </div>
            <?php endforeach; ?>
            <?php if (!empty($tienGiamKM) && $tienGiamKM > 0): ?>
                <div class="small text-success fw-semibold mt-1">
                    ✓ Áp dụng "<?= htmlspecialchars($tenChuongTrinh ?? '', ENT_QUOTES, 'UTF-8'); ?>": giảm <?= number_format($phanTramGiamKM, 0, ',', '.'); ?>% (-<?= number_format($tienGiamKM, 0, ',', '.'); ?>đ)
                </div>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <section class="market-form-section mb-4">
            <h2 class="h5 fw-bold mb-3">🎟️ Mã giảm giá</h2>
            <?php if (!empty($danhSachPhieuKhaDung)): ?>
                <p class="small text-muted mb-2">Mã khả dụng cho bạn:</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php foreach ($danhSachPhieuKhaDung as $phieu): ?>
                        <button type="button" class="btn btn-outline-success btn-sm coupon-tag <?= ($maGiamGiaDaChon ?? '') === $phieu['ma'] ? 'active' : ''; ?>"
                                data-ma="<?= htmlspecialchars($phieu['ma'], ENT_QUOTES, 'UTF-8'); ?>"
                                title="Giảm <?= number_format((float)$phieu['phan_tram_giam'], 0, ',', '.'); ?>% · Đơn tối thiểu <?= number_format((float)$phieu['dontoithieu'], 0, ',', '.'); ?>đ · HSD: <?= date('d/m/Y', strtotime($phieu['ketthuc'])); ?>">
                            <?= htmlspecialchars($phieu['ma'], ENT_QUOTES, 'UTF-8'); ?>
                            <span class="badge bg-success ms-1">-<?= number_format((float)$phieu['phan_tram_giam'], 0, ',', '.'); ?>%</span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="input-group">
                <input class="form-control" type="text" id="ma_giam_gia" name="ma_giam_gia"
                       value="<?= htmlspecialchars($maGiamGiaDaChon ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="Nhập mã giảm giá tại đây..." maxlength="30" autocomplete="off"
                       style="text-transform: uppercase;">
                <button class="btn market-btn-primary" type="button" id="btn-ap-dung-ma">Áp dụng</button>
            </div>
            <?php if (!empty($thongBaoPhieu)): ?>
                <div class="mt-2 small <?= ($phieuHopLe ?? false) ? 'text-success fw-semibold' : 'text-danger'; ?>">
                    <?= htmlspecialchars($thongBaoPhieu, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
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
                        <td colspan="3" style="text-align: right;">Tạm tính:</td>
                        <td><?= number_format((float)($tongTien ?? 0), 0, ',', '.'); ?>đ</td>
                    </tr>
                    <?php if (!empty($tienGiamHang) && $tienGiamHang > 0): ?>
                    <tr class="text-info">
                        <td colspan="3" style="text-align: right;">Giảm hạng <?= htmlspecialchars($tenHangHienTai ?? '', ENT_QUOTES, 'UTF-8'); ?> (<?= number_format($phanTramGiamHang, 1, ',', '.'); ?>%):</td>
                        <td>-<?= number_format((float)$tienGiamHang, 0, ',', '.'); ?>đ</td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($tienGiamKM) && $tienGiamKM > 0): ?>
                    <tr class="text-danger">
                        <td colspan="3" style="text-align: right;">KM "<?= htmlspecialchars($tenChuongTrinh ?? '', ENT_QUOTES, 'UTF-8'); ?>" (<?= number_format($phanTramGiamKM, 0, ',', '.'); ?>%):</td>
                        <td>-<?= number_format((float)$tienGiamKM, 0, ',', '.'); ?>đ</td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($tienGiamPhieu) && $tienGiamPhieu > 0): ?>
                    <tr class="text-success">
                        <td colspan="3" style="text-align: right;">Mã giảm giá (<?= htmlspecialchars($maGiamGiaDaChon ?? '', ENT_QUOTES, 'UTF-8'); ?>):</td>
                        <td>-<?= number_format((float)$tienGiamPhieu, 0, ',', '.'); ?>đ</td>
                    </tr>
                    <?php endif; ?>
                    <?php if (($tongGiam ?? 0) > 0): ?>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>Tổng tiết kiệm:</strong></td>
                        <td><strong class="text-success">-<?= number_format((float)($tongGiam ?? 0), 0, ',', '.'); ?>đ</strong></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="font-size: 1.1em;">
                        <td colspan="3" style="text-align: right;"><strong>Tổng thanh toán:</strong></td>
                        <td><strong><?= number_format((float)($thucThu ?? $tongTien ?? 0), 0, ',', '.'); ?>đ</strong></td>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.coupon-tag').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('ma_giam_gia').value = this.dataset.ma;
            document.querySelectorAll('.coupon-tag').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
        });
    });

    var btnApDung = document.getElementById('btn-ap-dung-ma');
    if (btnApDung) {
        btnApDung.addEventListener('click', function() {
            var maInput = document.getElementById('ma_giam_gia');
            var ma = maInput.value.trim().toUpperCase();
            if (ma === '') {
                alert('Vui lòng nhập mã giảm giá.');
                maInput.focus();
                return;
            }
            window.location.href = '/quanlysieuthi/controller/customer/ThanhToanController.php?action=form_thanh_toan&ma_giam_gia=' + encodeURIComponent(ma);
        });
    }

    var maInput = document.getElementById('ma_giam_gia');
    if (maInput) {
        maInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnApDung.click();
            }
        });
    }
});
</script>
</body>
</html>