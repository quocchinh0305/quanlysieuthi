<?php
function thoatGiaTriSanPham($giaTri) {
    return htmlspecialchars((string) $giaTri, ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = $dangChinhSua ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới';
$moTaTrangQuanTri = 'Cập nhật thông tin hàng hóa trong danh mục sản phẩm.';
$mucDieuHuongDangChon = 'products';
require __DIR__ . '/partials/header.php';
?>
    <main class="backoffice-main">
    <p class="admin-context-links">
        <a href="/quanlysieuthi/controller/admin/SanPhamController.php?hanh_dong=danh_sach">Quản lý sản phẩm</a> |
        <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay lại trang thống kê</a> |
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=form_nhap">Lập phiếu nhập kho</a>
    </p>

    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><strong><?= thoatGiaTriSanPham($loi); ?></strong></p>
    <?php endif; ?>

    <form class="backoffice-form backoffice-panel admin-wide-form" method="POST" action="/quanlysieuthi/controller/admin/SanPhamController.php">
        <input type="hidden" name="csrf_token" value="<?= thoatGiaTriSanPham($maCSRF); ?>">
        <input type="hidden" name="hanh_dong" value="luu">
        <?php if ($dangChinhSua): ?><input type="hidden" name="id" value="<?= thoatGiaTriSanPham($maSanPham); ?>"><?php endif; ?>

        <p>
            <label for="tensp">Tên sản phẩm:</label>
            <input id="tensp" name="tensp" maxlength="200" required value="<?= thoatGiaTriSanPham($sanPham['tensp']); ?>">
        </p>

        <p>
            <label for="mavach">Mã vạch:</label>
            <input id="mavach" name="mavach" maxlength="50" required value="<?= thoatGiaTriSanPham($sanPham['mavach']); ?>">
        </p>

        <p>
            <label for="id_danhmuc">Danh mục:</label>
            <select id="id_danhmuc" name="id_danhmuc" required>
                <option value="">-- Chọn danh mục --</option>
                <?php while ($dong = $danhSachDanhMuc->fetch_assoc()): ?>
                    <option value="<?= thoatGiaTriSanPham($dong['id']); ?>" <?= $sanPham['id_danhmuc'] === $dong['id'] ? 'selected' : ''; ?>>
                        <?= thoatGiaTriSanPham($dong['tendanhmuc']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>

        <p>
            <label for="id_nhacungcap">Nhà cung cấp:</label>
            <select id="id_nhacungcap" name="id_nhacungcap" required>
                <option value="">-- Chọn nhà cung cấp --</option>
                <?php while ($dong = $danhSachNhaCungCap->fetch_assoc()): ?>
                    <option value="<?= thoatGiaTriSanPham($dong['id']); ?>" <?= $sanPham['id_nhacungcap'] === $dong['id'] ? 'selected' : ''; ?>>
                        <?= thoatGiaTriSanPham($dong['tennhacungcap']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>

        <p>
            <label for="giasp">Giá bán:</label>
            <input id="giasp" name="giasp" type="number" min="0" step="0.01" required value="<?= thoatGiaTriSanPham($sanPham['giasp']); ?>">
        </p>

        <p>
            <label for="donvi">Đơn vị:</label>
            <input id="donvi" name="donvi" maxlength="30" required value="<?= thoatGiaTriSanPham($sanPham['donvi']); ?>">
        </p>

        <p>
            <label for="image">Đường dẫn hình ảnh (không bắt buộc):</label>
            <input id="image" name="image" maxlength="255" placeholder="hinhanh/ten-anh.jpg" value="<?= thoatGiaTriSanPham($sanPham['image']); ?>">
            <small class="market-muted">Nhập tên file trong thư mục hinhanh, ví dụ: hinhanh/ca-hoi.jpg</small>
        </p>

        <p>
            <label for="mota">Mô tả (không bắt buộc):</label>
            <textarea id="mota" name="mota" rows="4" cols="50"><?= thoatGiaTriSanPham($sanPham['mota']); ?></textarea>
        </p>

        <button class="backoffice-button" type="submit"><?= $dangChinhSua ? 'Lưu thay đổi' : 'Thêm sản phẩm'; ?></button>
        <?php if ($dangChinhSua): ?><a href="/quanlysieuthi/controller/admin/SanPhamController.php?hanh_dong=danh_sach">Hủy</a><?php endif; ?>
    </form>
    </main>
<?php require __DIR__ . '/partials/footer.php'; ?>
