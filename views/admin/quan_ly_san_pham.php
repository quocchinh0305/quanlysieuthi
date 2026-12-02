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
                    <tr><th>Sản phẩm</th><th>Mã vạch</th><th>Danh mục</th><th>Nhà cung cấp</th><th>Giá bán</th><th>Trạng thái</th><th>Thao tác</th></tr>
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
                            <td><?= $dong['trangthai'] === 'dangban' ? 'Đang bán' : 'Ngừng kinh doanh'; ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" style="color: #fff;" href="SanPhamController.php?hanh_dong=sua&amp;id=<?= urlencode($dong['id']); ?>">Sửa</a>
                                <?php
                                $dangBan = $dong['trangthai'] === 'dangban';
                                $hanhDongKinhDoanh = $dangBan ? 'ngung_kinh_doanh' : 'tiep_tuc_kinh_doanh';
                                $nhanNutKinhDoanh = $dangBan ? 'Ngừng kinh doanh' : 'Tiếp tục kinh doanh';
                                ?>
                                <form method="POST" action="SanPhamController.php" onsubmit="return confirm('<?= $dangBan ? 'Bạn có muốn ngừng kinh doanh sản phẩm này?' : 'Bạn có muốn mở bán lại sản phẩm này?'; ?>');">
                                    <input type="hidden" name="hanh_dong" value="<?= $hanhDongKinhDoanh; ?>">
                                    <input type="hidden" name="csrf_token" value="<?= thoatGiaTriDanhSachSanPham($maCSRF); ?>">
                                    <input type="hidden" name="id" value="<?= thoatGiaTriDanhSachSanPham($dong['id']); ?>">
                                    <button class="backoffice-button" type="submit"><?= $nhanNutKinhDoanh; ?></button>
                                </form>
                                <form method="POST" action="SanPhamController.php" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                    <input type="hidden" name="hanh_dong" value="xoa">
                                    <input type="hidden" name="csrf_token" value="<?= thoatGiaTriDanhSachSanPham($maCSRF); ?>">
                                    <input type="hidden" name="id" value="<?= thoatGiaTriDanhSachSanPham($dong['id']); ?>">
                                    <button class="backoffice-button admin-button-danger" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="7">Không tìm thấy sản phẩm.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
