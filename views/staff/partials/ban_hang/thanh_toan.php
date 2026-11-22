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
        <input class="pos-input" id="sdt_khach" type="tel" name="sdt_khach" value="<?= htmlspecialchars($soDienThoai); ?>" required>
        <button class="pos-button pos-button-outline" type="submit" formaction="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=kiem_tra_khach" formnovalidate>Tra cứu khuyến mãi</button>
        <?php if ($loiThanhToan !== ''): ?>
            <p role="alert"><?= htmlspecialchars($loiThanhToan); ?></p>
        <?php endif; ?>
        <?php if ($traCuuKhach && !$khachHang): ?>
            <p role="status">Chưa tìm thấy khách hàng theo số điện thoại này.</p>
        <?php elseif ($khachHang && !$phieuKhaDung): ?>
            <p role="status">Hóa đơn hiện tại chưa có phiếu giảm giá phù hợp.</p>
        <?php endif; ?>

        <?php if ($giamTuDong): ?>
            <div id="pos-giam-tu-dong" data-so-tien="<?= (float) array_sum($giamTuDong); ?>">
                <?php foreach ($giamTuDong as $tenKhoanGiam => $soTienGiam): ?>
                    <p><?= htmlspecialchars($tenKhoanGiam); ?> −<?= number_format($soTienGiam, 0, ',', '.'); ?>đ</p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($phieuKhaDung): ?>
            <label class="pos-label" for="ma_giam_gia">Mã giảm giá</label>
            <select class="pos-input" id="ma_giam_gia" name="ma_giam_gia">
                <option value="" data-giam="0">Không áp dụng</option>
                <?php foreach ($phieuKhaDung as $phieu): ?>
                    <option value="<?= htmlspecialchars($phieu['ma']); ?>" data-giam="<?= (float) $phieu['phan_tram_giam']; ?>" <?= strtoupper($phieu['ma']) === $maGiamGia ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($phieu['ma']); ?> (giảm <?= (float) $phieu['phan_tram_giam']; ?>%)
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <label class="pos-label" for="ten_khach">Tên khách hàng</label>
        <input class="pos-input" id="ten_khach" type="text" name="ten_khach" value="<?= htmlspecialchars($tenKhach); ?>" required>

        <fieldset class="pos-payment-methods">
            <legend>Hình thức thanh toán</legend>
            <label><input type="radio" name="phuong_thuc_thanh_toan" value="tienmat" <?= $phuongThuc === 'tienmat' ? 'checked' : ''; ?>> Tiền mặt</label>
            <label><input type="radio" name="phuong_thuc_thanh_toan" value="chuyenkhoan" <?= $phuongThuc === 'chuyenkhoan' ? 'checked' : ''; ?>> Chuyển khoản</label>
            <label><input type="radio" name="phuong_thuc_thanh_toan" value="the" <?= $phuongThuc === 'the' ? 'checked' : ''; ?>> Thẻ ngân hàng</label>
        </fieldset>
        <div id="pos-tien-mat" <?= $phuongThuc !== 'tienmat' ? 'hidden' : ''; ?>>
            <label class="pos-label" for="tien_khach_tra">Tiền khách đưa</label>
            <input class="pos-input" id="tien_khach_tra" type="number" name="tien_khach_tra" min="0" step="0.01" value="<?= htmlspecialchars($tienDaNhap); ?>" <?= $phuongThuc !== 'tienmat' ? 'disabled' : ''; ?>>
        </div>
        <button class="pos-button pos-button-primary pos-pay-button" type="submit">Xác nhận thanh toán &amp; In hóa đơn</button>
    </form>
</section>
