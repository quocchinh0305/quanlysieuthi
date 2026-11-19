<?php
function thoatGiaTriNhaCungCap($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = 'Quản lý nhà cung cấp';
$moTaTrangQuanTri = 'Thêm và cập nhật thông tin các nhà cung cấp hàng hóa.';
$mucDieuHuongDangChon = 'suppliers';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriNhaCungCap($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriNhaCungCap($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $dangChinhSua ? 'Cập nhật nhà cung cấp ' . thoatGiaTriNhaCungCap($maNhaCungCap) : 'Thêm nhà cung cấp'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="NhaCungCapController.php">
            <input type="hidden" name="csrf_token" value="<?= thoatGiaTriNhaCungCap($maCSRF); ?>">
            <?php if ($dangChinhSua): ?>
                <input type="hidden" name="id" value="<?= thoatGiaTriNhaCungCap($maNhaCungCap); ?>">
            <?php endif; ?>
            <div class="admin-form-grid">
                <p>
                    <label for="tennhacungcap">Tên nhà cung cấp</label>
                    <input id="tennhacungcap" name="tennhacungcap" maxlength="150" required value="<?= thoatGiaTriNhaCungCap($nhaCungCap['tennhacungcap']); ?>">
                </p>
                <p>
                    <label for="sodienthoai">Số điện thoại</label>
                    <input id="sodienthoai" name="sodienthoai" maxlength="15" value="<?= thoatGiaTriNhaCungCap($nhaCungCap['sodienthoai']); ?>" placeholder="Ví dụ: 0901234567">
                </p>
                <p>
                    <label for="diachi">Địa chỉ</label>
                    <input id="diachi" name="diachi" value="<?= thoatGiaTriNhaCungCap($nhaCungCap['diachi']); ?>">
                </p>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $dangChinhSua ? 'Lưu thay đổi' : 'Thêm nhà cung cấp'; ?></button>
                <?php if ($dangChinhSua): ?>
                    <a href="NhaCungCapController.php">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách nhà cung cấp</h2>
            <form class="admin-search-form" method="GET" action="NhaCungCapController.php">
                <input type="search" name="q" value="<?= thoatGiaTriNhaCungCap($tuKhoa); ?>" placeholder="Tìm mã, tên, số điện thoại...">
                <button class="backoffice-button" type="submit">Tìm</button>
            </form>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead>
                    <tr><th>Mã</th><th>Tên nhà cung cấp</th><th>Số điện thoại</th><th>Địa chỉ</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                <?php if ($danhSachNhaCungCap->num_rows > 0): ?>
                    <?php while ($dong = $danhSachNhaCungCap->fetch_assoc()): ?>
                        <tr>
                            <td><?= thoatGiaTriNhaCungCap($dong['id']); ?></td>
                            <td><strong><?= thoatGiaTriNhaCungCap($dong['tennhacungcap']); ?></strong></td>
                            <td><?= thoatGiaTriNhaCungCap($dong['sodienthoai']); ?></td>
                            <td><?= thoatGiaTriNhaCungCap($dong['diachi']); ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="NhaCungCapController.php?id=<?= urlencode($dong['id']); ?>">Sửa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="5">Chưa có nhà cung cấp phù hợp.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
