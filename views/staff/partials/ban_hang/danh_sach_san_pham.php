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
