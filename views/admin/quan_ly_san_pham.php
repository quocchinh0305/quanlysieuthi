<?php
require_once __DIR__ . '/../../config/product_images.php';
function thoatGiaTriDanhSachSanPham($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = 'Quản lý sản phẩm';
$moTaTrangQuanTri = 'Theo dõi danh mục hàng hóa, giá bán và thông tin sản phẩm.';
$mucDieuHuongDangChon = 'products';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriDanhSachSanPham($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriDanhSachSanPham($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách sản phẩm</h2>
            <a class="backoffice-button admin-button-link" href="SanPhamController.php?hanh_dong=them">Thêm sản phẩm</a>
        </div>
        <form class="admin-search-form admin-product-filters" method="GET" action="SanPhamController.php">
            <input type="hidden" name="hanh_dong" value="danh_sach">
            <label>
                <span class="market-sr-only">Tìm kiếm sản phẩm</span>
                <input type="search" name="q" value="<?= thoatGiaTriDanhSachSanPham($tuKhoa); ?>" placeholder="Tìm tên, mã sản phẩm, mã vạch...">
            </label>
            <button class="backoffice-button" type="submit">Lọc</button>
        </form>

        <div class="backoffice-table-wrap">
            <table class="backoffice-table admin-product-table">
                <thead>
                    <tr><th>Sản phẩm</th><th>Mã vạch</th><th>Danh mục</th><th>Nhà cung cấp</th><th>Giá bán</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                <?php if ($danhSachSanPham->num_rows > 0): ?>
                    <?php while ($dong = $danhSachSanPham->fetch_assoc()): ?>
                        <?php $duongDanAnh = getProductImageUrl($dong['image'] ?? ''); ?>
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <?php if ($duongDanAnh !== ''): ?><img src="<?= thoatGiaTriDanhSachSanPham($duongDanAnh); ?>" alt="" loading="lazy"><?php endif; ?>
                                    <span><strong><?= thoatGiaTriDanhSachSanPham($dong['tensp']); ?></strong><br><span class="market-muted"><?= thoatGiaTriDanhSachSanPham($dong['id']); ?></span></span>
                                </div>
                            </td>
                            <td><?= thoatGiaTriDanhSachSanPham($dong['mavach']); ?></td>
                            <td><?= thoatGiaTriDanhSachSanPham($dong['tendanhmuc']); ?></td>
                            <td><?= thoatGiaTriDanhSachSanPham($dong['tennhacungcap']); ?></td>
                            <td class="backoffice-price"><?= number_format((float) $dong['giasp'], 0, ',', '.'); ?>đ / <?= thoatGiaTriDanhSachSanPham($dong['donvi']); ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="SanPhamController.php?hanh_dong=sua&amp;id=<?= urlencode($dong['id']); ?>">Sửa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="6">Không tìm thấy sản phẩm.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
