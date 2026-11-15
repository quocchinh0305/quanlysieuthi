<?php
require_once __DIR__ . '/../../config/product_images.php';
function giaTriQuanLySanPham($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page backoffice-page">
<main class="backoffice-main">
    <h1>Quản lý sản phẩm</h1>
    <nav class="backoffice-nav" aria-label="Điều hướng quản trị">
        <a href="ThongKeController.php">Dashboard</a>
        <a href="NhanSuController.php">Quản lý nhân sự</a>
        <a href="CaLamController.php">Quản lý ca làm</a>
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php">Quản lý kho</a>
    </nav>

    <?php if ($message !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= giaTriQuanLySanPham($message); ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= giaTriQuanLySanPham($error); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách sản phẩm</h2>
            <a class="backoffice-button admin-button-link" href="SanPhamController.php?action=add">Thêm sản phẩm</a>
        </div>
        <form class="admin-search-form admin-product-filters" method="GET" action="SanPhamController.php">
            <input type="hidden" name="action" value="list">
            <label>
                <span class="market-sr-only">Tìm kiếm sản phẩm</span>
                <input type="search" name="q" value="<?= giaTriQuanLySanPham($keyword); ?>" placeholder="Tìm tên, mã sản phẩm, mã vạch...">
            </label>
            <button class="backoffice-button" type="submit">Lọc</button>
        </form>

        <div class="backoffice-table-wrap">
            <table class="backoffice-table admin-product-table">
                <thead>
                    <tr><th>Sản phẩm</th><th>Mã vạch</th><th>Danh mục</th><th>Nhà cung cấp</th><th>Giá bán</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                <?php if ($productList->num_rows > 0): ?>
                    <?php while ($row = $productList->fetch_assoc()): ?>
                        <?php $imageUrl = getProductImageUrl($row['image'] ?? ''); ?>
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <?php if ($imageUrl !== ''): ?><img src="<?= giaTriQuanLySanPham($imageUrl); ?>" alt="" loading="lazy"><?php endif; ?>
                                    <span><strong><?= giaTriQuanLySanPham($row['tensp']); ?></strong><br><span class="market-muted"><?= giaTriQuanLySanPham($row['id']); ?></span></span>
                                </div>
                            </td>
                            <td><?= giaTriQuanLySanPham($row['mavach']); ?></td>
                            <td><?= giaTriQuanLySanPham($row['tendanhmuc']); ?></td>
                            <td><?= giaTriQuanLySanPham($row['tennhacungcap']); ?></td>
                            <td class="backoffice-price"><?= number_format((float) $row['giasp'], 0, ',', '.'); ?>đ / <?= giaTriQuanLySanPham($row['donvi']); ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="SanPhamController.php?action=edit&amp;id=<?= urlencode($row['id']); ?>">Sửa</a>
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
</body>
</html>
