<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$tong_tien = 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bán Hàng Tại Quầy</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261118" rel="stylesheet">
</head>
<body class="market-page pos-page">
    <div class="market-topline py-2">
        <div class="pos-container">Hệ thống bán hàng tại quầy</div>
    </div>
    <header class="market-header">
        <div class="pos-container pos-header">
            <a class="market-brand" href="/quanlysieuthi/controller/staff/BanHangController.php"><span class="market-brand-mark">V</span>VQC Market <span class="pos-header-label">· Bán hàng</span></a>
            <nav class="pos-nav" aria-label="Điều hướng nhân viên">
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Trang quản trị</a>
                <?php endif; ?>
                <a href="/quanlysieuthi/controller/staff/QuanLyDonHangController.php">Quản lý đơn online</a>
                <a href="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=lich_su">Lịch sử bán hàng</a>
                <a href="/quanlysieuthi/controller/DiemDanhController.php">Điểm danh</a>
                <a class="pos-logout" href="/quanlysieuthi/controller/XacThucController.php?action=logout">Đăng xuất</a>
            </nav>
        </div>
    </header>

    <main class="pos-container pos-main">
        <div class="pos-page-heading">
            <div>
                <div class="market-eyebrow">Quầy thu ngân</div>
                <h1 class="market-section-title">Bán hàng tại quầy</h1>
            </div>
            <span class="pos-live"><span></span> Đang hoạt động</span>
        </div>

        <section class="pos-panel pos-scan-panel">
            <form class="pos-scan-form" action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=them" method="POST">
                <label for="ma_vach">Nhập mã vạch hoặc mã sản phẩm</label>
                <div class="pos-scan-controls">
                    <input id="ma_vach" type="text" name="ma_vach" placeholder="Ví dụ: SP201" autofocus required>
                    <button class="pos-button pos-button-primary" type="submit">+ Thêm vào hóa đơn</button>
                </div>
            </form>
        </section>

        <div class="pos-workspace">
            <section class="pos-panel pos-receipt">
                <div class="pos-panel-heading">
                    <div>
                        <div class="market-eyebrow">Giao dịch hiện tại</div>
                        <h2>Hóa đơn tạm tính</h2>
                    </div>
                    <span class="pos-item-count"><?= count($gio_hang_pos ?? []); ?> sản phẩm</span>
                </div>
                <div class="pos-table-wrap">
                    <table class="pos-table">
                        <thead>
                            <tr>
                                <th scope="col">Tên sản phẩm</th>
                                <th scope="col">Đơn giá</th>
                                <th scope="col">SL</th>
                                <th scope="col">Thành tiền</th>
                                <th scope="col">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($gio_hang_pos)): ?>
                                <?php foreach ($gio_hang_pos as $item):
                                    $thanh_tien = $item['gia_sp'] * $item['so_luong'];
                                    $tong_tien += $thanh_tien;
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['ten_sp']); ?></td>
                                        <td><?= number_format($item['gia_sp'], 0, ',', '.'); ?>đ</td>
                                        <td>
                                            <div class="market-quantity-stepper">
                                                <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=thay_doi_so_luong" method="POST">
                                                    <input type="hidden" name="id_sp" value="<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="thay_doi" value="-1">
                                                    <button type="submit"<?= (int) $item['so_luong'] <= 1 ? ' disabled' : ''; ?> aria-label="Giảm <?= htmlspecialchars($item['ten_sp'], ENT_QUOTES, 'UTF-8'); ?>">−</button>
                                                </form>
                                                <span class="market-quantity-stepper-value" aria-live="polite"><?= (int) $item['so_luong']; ?></span>
                                                <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=thay_doi_so_luong" method="POST">
                                                    <input type="hidden" name="id_sp" value="<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input type="hidden" name="thay_doi" value="1">
                                                    <button type="submit" aria-label="Tăng <?= htmlspecialchars($item['ten_sp'], ENT_QUOTES, 'UTF-8'); ?>">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="pos-price"><?= number_format($thanh_tien, 0, ',', '.'); ?>đ</td>
                                        <td>
                                            <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=xoa_san_pham_gio_hang" method="POST">
                                                <input type="hidden" name="id_sp" value="<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <button class="pos-button pos-button-outline" type="submit" aria-label="Xóa <?= htmlspecialchars($item['ten_sp'], ENT_QUOTES, 'UTF-8'); ?> khỏi hóa đơn">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td class="pos-empty" colspan="5">Chưa có sản phẩm nào trong hóa đơn.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pos-total">
                    <span>Tổng tiền cần thanh toán</span>
                    <strong><?= number_format($tong_tien, 0, ',', '.'); ?>đ</strong>
                </div>
                <?php if (!empty($gio_hang_pos)): ?>
                    <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=xoagio" method="POST" onsubmit="return confirm('Xóa toàn bộ sản phẩm trong hóa đơn hiện tại?');">
                        <button class="pos-clear-link" type="submit">Xóa trắng hóa đơn này</button>
                    </form>
                <?php endif; ?>
            </section>

            <section class="pos-panel pos-payment">
                <div class="pos-panel-heading">
                    <div>
                        <div class="market-eyebrow">Hoàn tất giao dịch</div>
                        <h2>Thanh toán</h2>
                    </div>
                    <span class="pos-payment-icon" aria-hidden="true">$</span>
                </div>
                <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=thanhtoan" method="POST">
                    <label class="pos-label" for="sdt_khach">Số điện thoại khách</label>
                    <input class="pos-input" id="sdt_khach" type="text" name="sdt_khach" value="0933999888" required>

                    <label class="pos-label" for="ten_khach">Tên khách hàng</label>
                    <input class="pos-input" id="ten_khach" type="text" name="ten_khach" value="Khách vãng lai" required>

                    <fieldset class="pos-payment-methods">
                        <legend>Hình thức thanh toán</legend>
                        <label><input type="radio" name="phuong_thuc_thanh_toan" value="tienmat" checked> Tiền mặt</label>
                        <label><input type="radio" name="phuong_thuc_thanh_toan" value="chuyenkhoan"> Chuyển khoản</label>
                        <label><input type="radio" name="phuong_thuc_thanh_toan" value="the"> Thẻ ngân hàng</label>
                    </fieldset>
                    <label class="pos-label" for="tien_khach_tra">Tiền khách đưa (áp dụng khi thanh toán tiền mặt)</label>
                    <input class="pos-input" id="tien_khach_tra" type="number" name="tien_khach_tra" min="0" step="1000" value="0">
                    <button class="pos-button pos-button-primary pos-pay-button" type="submit">Xác nhận thanh toán &amp; In hóa đơn</button>
                </form>
            </section>
        </div>

        <section class="pos-panel pos-products">
            <div class="pos-panel-heading">
                <div>
                    <div class="market-eyebrow">Danh mục hàng hóa</div>
                    <h2>Danh sách sản phẩm trong siêu thị</h2>
                </div>
            </div>
            <form class="pos-scan-form mb-3" action="/quanlysieuthi/controller/staff/BanHangController.php" method="GET">
                <label for="tu_khoa_pos">Tìm trong danh sách sản phẩm</label>
                <div class="pos-scan-controls">
                    <input id="tu_khoa_pos" type="search" name="tu_khoa" value="<?= htmlspecialchars($tu_khoa_pos ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tên, mã sản phẩm hoặc mã vạch">
                    <button class="pos-button pos-button-primary" type="submit">Tìm kiếm</button>
                </div>
            </form>
            <div class="pos-table-wrap">
                <table class="pos-table">
                    <thead>
                        <tr>
                            <th scope="col">Ảnh</th>
                            <th scope="col">Mã SP</th>
                            <th scope="col">Tên sản phẩm</th>
                            <th scope="col">Giá bán</th>
                            <th scope="col">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($ket_qua) && $ket_qua->num_rows > 0): ?>
                            <?php while ($sp = $ket_qua->fetch_assoc()): ?>
                                <?php $product_image = getProductImageUrl($sp['image'] ?? ''); ?>
                                <tr>
                                    <td>
                                        <?php if ($product_image !== ''): ?>
                                            <img class="pos-product-thumb" src="<?= htmlspecialchars($product_image, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="pos-product-code"><?= htmlspecialchars($sp['id']); ?></span></td>
                                    <td class="pos-product-name"><?= htmlspecialchars($sp['tensp']); ?></td>
                                    <td class="pos-price"><?= number_format($sp['giasp'], 0, ',', '.'); ?>đ</td>
                                    <td>
                                        <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=them" method="POST">
                                            <input type="hidden" name="ma_vach" value="<?= htmlspecialchars($sp['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <button class="pos-button pos-button-outline" type="submit">Chọn mua</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td class="pos-empty" colspan="5">Chưa có sản phẩm nào trong cơ sở dữ liệu!</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>