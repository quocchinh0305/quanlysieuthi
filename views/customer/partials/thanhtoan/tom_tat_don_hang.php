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
