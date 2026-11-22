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
        <strong id="pos-thuc-thu" data-tam-tinh="<?= (float) $tong_tien; ?>"><?= number_format($tong_tien - array_sum($giamTuDong), 0, ',', '.'); ?>đ</strong>
    </div>
    <?php if (!empty($gio_hang_pos)): ?>
        <form action="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=xoagio" method="POST" onsubmit="return confirm('Xóa toàn bộ sản phẩm trong hóa đơn hiện tại?');">
            <button class="pos-clear-link" type="submit">Xóa trắng hóa đơn này</button>
        </form>
    <?php endif; ?>
</section>
