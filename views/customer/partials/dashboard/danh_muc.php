<aside class="col-lg-3 market-category-sidebar">
    <div class="market-panel p-3 p-lg-4">
        <h2 class="h6 fw-bold mb-3">Danh mục sản phẩm</h2>
        <a class="market-category <?= $id_dm_chon === '' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>">Tất cả sản phẩm</a>
        <div class="market-category-group">
            <div class="market-category-heading">
                <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM01' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM01' ? 'Thu gọn' : 'Mở'; ?> danh mục Thịt, cá, trứng, hải sản" aria-expanded="<?= $danh_muc_dang_mo === 'DM01' ? 'true' : 'false'; ?>" aria-controls="category-DM01" data-category-toggle>
                    <span class="market-category-label-text">🥩 Thịt, cá, trứng, hải sản</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
            <div class="market-category-children" id="category-DM01" <?= $danh_muc_dang_mo === 'DM01' ? '' : 'hidden'; ?>>
                <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM01' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01">Xem tất cả thịt, cá, trứng, hải sản</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM01_1' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01_1">Thịt heo</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM01_2' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01_2">Thịt bò</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM01_3' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01_3">Thịt gà, vịt</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM01_4' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01_4">Cá, hải sản</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM01_5' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM01_5">Trứng</a>
            </div>
        </div>
        <div class="market-category-group">
            <div class="market-category-heading">
                <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM02' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM02' ? 'Thu gọn' : 'Mở'; ?> danh mục Rau, củ, nấm, trái cây" aria-expanded="<?= $danh_muc_dang_mo === 'DM02' ? 'true' : 'false'; ?>" aria-controls="category-DM02" data-category-toggle>
                    <span class="market-category-label-text">🥬 Rau, củ, nấm, trái cây</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
            <div class="market-category-children" id="category-DM02" <?= $danh_muc_dang_mo === 'DM02' ? '' : 'hidden'; ?>>
                <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM02' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM02">Xem tất cả rau, củ, nấm, trái cây</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM02_1' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM02_1">Rau xanh các loại</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM02_2' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM02_2">Củ và quả tươi</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM02_3' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM02_3">Nấm các loại</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM02_4' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM02_4">Trái cây tươi</a>
            </div>
        </div>
        <div class="market-category-group">
            <div class="market-category-heading">
                <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM03' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM03' ? 'Thu gọn' : 'Mở'; ?> danh mục Dầu ăn, gia vị, nước chấm" aria-expanded="<?= $danh_muc_dang_mo === 'DM03' ? 'true' : 'false'; ?>" aria-controls="category-DM03" data-category-toggle>
                    <span class="market-category-label-text">🫙 Dầu ăn, gia vị, nước chấm</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
            <div class="market-category-children" id="category-DM03" <?= $danh_muc_dang_mo === 'DM03' ? '' : 'hidden'; ?>>
                <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM03' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM03">Xem tất cả dầu ăn, gia vị</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM03_1' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM03_1">Dầu ăn các loại</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM03_2' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM03_2">Nước chấm &amp; nước mắm</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM03_3' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM03_3">Gia vị nêm nếm</a>
            </div>
        </div>
        <div class="market-category-group">
            <div class="market-category-heading">
                <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM04' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM04' ? 'Thu gọn' : 'Mở'; ?> danh mục Sữa các loại" aria-expanded="<?= $danh_muc_dang_mo === 'DM04' ? 'true' : 'false'; ?>" aria-controls="category-DM04" data-category-toggle>
                    <span class="market-category-label-text">🥛 Sữa các loại</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
            <div class="market-category-children" id="category-DM04" <?= $danh_muc_dang_mo === 'DM04' ? '' : 'hidden'; ?>>
                <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM04' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM04">Xem tất cả sữa các loại</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM04_1' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM04_1">Sữa tươi tiệt trùng</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM04_2' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM04_2">Sữa chua các loại</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM04_3' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM04_3">Sữa hạt &amp; dinh dưỡng</a>
            </div>
        </div>
        <div class="market-category-group">
            <div class="market-category-heading">
                <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM05' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM05' ? 'Thu gọn' : 'Mở'; ?> danh mục Mì, miến, cháo, phở" aria-expanded="<?= $danh_muc_dang_mo === 'DM05' ? 'true' : 'false'; ?>" aria-controls="category-DM05" data-category-toggle>
                    <span class="market-category-label-text">🍜 Mì, miến, cháo, phở</span>
                    <span aria-hidden="true">⌄</span>
                </button>
            </div>
            <div class="market-category-children" id="category-DM05" <?= $danh_muc_dang_mo === 'DM05' ? '' : 'hidden'; ?>>
                <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM05' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM05">Xem tất cả mì, miến, cháo, phở</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM05_1' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM05_1">Mì ăn liền</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM05_2' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM05_2">Miến, phở, hủ tiếu khô</a>
                <a class="market-category-sub <?= $id_dm_chon === 'DM05_3' ? 'active' : ''; ?>" href="<?= $dashboardUrl; ?>?danhmuc=DM05_3">Cháo ăn liền</a>
            </div>
        </div>
    </div>
</aside>
