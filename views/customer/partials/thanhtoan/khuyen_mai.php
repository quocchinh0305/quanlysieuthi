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
