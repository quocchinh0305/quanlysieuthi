<?php if (!empty($danhSachSanPhamTrang)): ?>
    <div class="row row-cols-2 row-cols-md-3 g-3" id="san-pham-list">
        <?php foreach ($danhSachSanPhamTrang as $san_pham): ?>
            <?php
            $ma_danh_muc_goc = substr((string) $san_pham['id_danhmuc'], 0, 4);
            $bieu_tuong_san_pham = $bieu_tuong_danh_muc[$ma_danh_muc_goc] ?? '🛍️';
            $so_luong_ton = (int) $san_pham['so_luong_ton'];
            $anh_san_pham = getProductImageUrl($san_pham['image'] ?? '');
            ?>
            <div class="col">
                <article class="card market-product-card">
                    <div class="market-product-art">
                        <?php if ($anh_san_pham !== ''): ?>
                            <a href="<?= $dashboardUrl; ?>?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>">
                                <img src="<?= htmlspecialchars($anh_san_pham, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($san_pham['tensp'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            </a>
                        <?php else: ?>
                            <a href="<?= $dashboardUrl; ?>?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>"><span aria-hidden="true"><?= $bieu_tuong_san_pham; ?></span></a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <span class="small market-muted mb-2"><?= htmlspecialchars($san_pham['tendanhmuc'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <h3 class="market-product-name"><a href="<?= $dashboardUrl; ?>?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>"><?= htmlspecialchars($san_pham['tensp'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                        <p class="small market-muted mb-2"><?= htmlspecialchars($san_pham['mota'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="market-product-price mb-1"><?= number_format((float) $san_pham['giasp'], 0, ',', '.'); ?>đ <span class="small fw-normal">/ <?= htmlspecialchars($san_pham['donvi'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                        <div class="small <?= $so_luong_ton > 0 ? 'text-success' : 'text-secondary'; ?> mb-3"><?= $so_luong_ton > 0 ? 'Còn hàng' : 'Tạm hết hàng'; ?></div>
                        <?php if ($so_luong_ton > 0): ?>
                            <form action="/quanlysieuthi/controller/customer/CartController.php?action=add" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $san_pham['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button class="btn market-btn-primary w-100 mt-auto" type="submit">+ Thêm vào giỏ</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-light w-100 mt-auto" type="button" disabled>Tạm hết hàng</button>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if ($tongTrang > 1): ?>
        <?php
        $thamSoPhanTrang = $_GET;
        unset($thamSoPhanTrang['trang']);
        ?>
        <nav class="market-pagination mt-4" aria-label="Phân trang sản phẩm">
            <?php if ($trangHienTai > 1): ?>
                <?php $thamSoPhanTrang['trang'] = $trangHienTai - 1; ?>
                <a href="<?= $dashboardUrl; ?>?<?= htmlspecialchars(http_build_query($thamSoPhanTrang), ENT_QUOTES, 'UTF-8'); ?>">&larr; Trang trước</a>
            <?php endif; ?>
            <span>Trang <?= $trangHienTai ?> / <?= $tongTrang ?> · <?= $tongSanPham ?> sản phẩm</span>
            <?php if ($trangHienTai < $tongTrang): ?>
                <?php $thamSoPhanTrang['trang'] = $trangHienTai + 1; ?>
                <a href="<?= $dashboardUrl; ?>?<?= htmlspecialchars(http_build_query($thamSoPhanTrang), ENT_QUOTES, 'UTF-8'); ?>">Trang tiếp &rarr;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php else: ?>
    <div class="market-empty" id="san-pham-list">
        <div class="fs-1 mb-2" aria-hidden="true">🛍️</div>
        <h3 class="h5 fw-bold">Chưa tìm thấy sản phẩm</h3>
        <p class="market-muted mb-3">Thử từ khóa khác hoặc xem tất cả sản phẩm nhé.</p>
        <a class="btn market-btn-primary rounded-pill px-4" href="<?= $dashboardUrl; ?>">Xem tất cả</a>
    </div>
<?php endif; ?>
