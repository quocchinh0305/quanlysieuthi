<form class="market-product-filters mb-4" action="<?= $dashboardUrl; ?>" method="GET">
    <?php if ($id_dm_chon !== ''): ?>
        <input type="hidden" name="danhmuc" value="<?= htmlspecialchars($id_dm_chon, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if ($tu_khoa !== ''): ?>
        <input type="hidden" name="keyword" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <label>
        <span>Giá từ</span>
        <input type="number" name="gia_tu" min="0" step="1000" value="<?= $gia_tu !== false ? (int) $gia_tu : ''; ?>" placeholder="0đ">
    </label>
    <label>
        <span>Giá đến</span>
        <input type="number" name="gia_den" min="0" step="1000" value="<?= $gia_den !== false ? (int) $gia_den : ''; ?>" placeholder="Không giới hạn">
    </label>
    <label>
        <span>Sắp xếp</span>
        <select name="sap_xep">
            <option value="mac_dinh" <?= $sap_xep === 'mac_dinh' ? 'selected' : ''; ?>>Mặc định</option>
            <option value="gia_tang" <?= $sap_xep === 'gia_tang' ? 'selected' : ''; ?>>Giá thấp đến cao</option>
            <option value="gia_giam" <?= $sap_xep === 'gia_giam' ? 'selected' : ''; ?>>Giá cao đến thấp</option>
            <option value="ten_a_z" <?= $sap_xep === 'ten_a_z' ? 'selected' : ''; ?>>Tên A-Z</option>
            <option value="ten_z_a" <?= $sap_xep === 'ten_z_a' ? 'selected' : ''; ?>>Tên Z-A</option>
        </select>
    </label>
    <label class="market-filter-checkbox">
        <input type="checkbox" name="chi_con_hang" value="1" <?= $chi_con_hang ? 'checked' : ''; ?>>
        <span>Chỉ xem còn hàng</span>
    </label>
    <button class="btn market-btn-primary" type="submit" aria-label="L&#7885;c s&#7843;n ph&#7849;m" title="L&#7885;c s&#7843;n ph&#7849;m"><span aria-hidden="true">&#10003;</span></button>
    <a class="btn btn-light" href="<?= $dashboardUrl; ?><?= $id_dm_chon !== '' ? '?danhmuc=' . urlencode($id_dm_chon) : ''; ?>">Xóa bộ lọc</a>
</form>
