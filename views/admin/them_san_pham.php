<?php
function giaTriSanPham($giaTri) {
    return htmlspecialchars((string) $giaTri, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới'; ?></title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page backoffice-page">
    <main class="backoffice-main">
    <h1><?= $isEdit ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới'; ?></h1>
    <p class="backoffice-nav">
        <a href="/quanlysieuthi/controller/admin/SanPhamController.php?action=list">Quản lý sản phẩm</a> |
        <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay lại trang thống kê</a> |
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=form_nhap">Lập phiếu nhập kho</a>
    </p>

    <?php if ($error !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><strong><?= giaTriSanPham($error); ?></strong></p>
    <?php endif; ?>

    <form class="backoffice-form backoffice-panel admin-wide-form" method="POST" action="/quanlysieuthi/controller/admin/SanPhamController.php">
        <input type="hidden" name="csrf_token" value="<?= giaTriSanPham($csrfToken); ?>">
        <input type="hidden" name="action" value="save">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= giaTriSanPham($productId); ?>"><?php endif; ?>

        <p>
            <label for="tensp">Tên sản phẩm:</label>
            <input id="tensp" name="tensp" maxlength="200" required value="<?= giaTriSanPham($product['tensp']); ?>">
        </p>

        <p>
            <label for="mavach">Mã vạch:</label>
            <input id="mavach" name="mavach" maxlength="50" required value="<?= giaTriSanPham($product['mavach']); ?>">
        </p>

        <p>
            <label for="id_danhmuc">Danh mục:</label>
            <select id="id_danhmuc" name="id_danhmuc" required>
                <option value="">-- Chọn danh mục --</option>
                <?php while ($row = $danhMuc->fetch_assoc()): ?>
                    <option value="<?= giaTriSanPham($row['id']); ?>" <?= $product['id_danhmuc'] === $row['id'] ? 'selected' : ''; ?>>
                        <?= giaTriSanPham($row['tendanhmuc']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>

        <p>
            <label for="id_nhacungcap">Nhà cung cấp:</label>
            <select id="id_nhacungcap" name="id_nhacungcap" required>
                <option value="">-- Chọn nhà cung cấp --</option>
                <?php while ($row = $nhaCungCap->fetch_assoc()): ?>
                    <option value="<?= giaTriSanPham($row['id']); ?>" <?= $product['id_nhacungcap'] === $row['id'] ? 'selected' : ''; ?>>
                        <?= giaTriSanPham($row['tennhacungcap']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>

        <p>
            <label for="giasp">Giá bán:</label>
            <input id="giasp" name="giasp" type="number" min="0" step="0.01" required value="<?= giaTriSanPham($product['giasp']); ?>">
        </p>

        <p>
            <label for="donvi">Đơn vị:</label>
            <input id="donvi" name="donvi" maxlength="30" required value="<?= giaTriSanPham($product['donvi']); ?>">
        </p>

        <p>
            <label for="image">Đường dẫn hình ảnh (không bắt buộc):</label>
            <input id="image" name="image" maxlength="255" placeholder="hinhanh/ten-anh.jpg" value="<?= giaTriSanPham($product['image']); ?>">
            <small class="market-muted">Nhập tên file trong thư mục hinhanh, ví dụ: hinhanh/ca-hoi.jpg</small>
        </p>

        <p>
            <label for="mota">Mô tả (không bắt buộc):</label>
            <textarea id="mota" name="mota" rows="4" cols="50"><?= giaTriSanPham($product['mota']); ?></textarea>
        </p>

        <button class="backoffice-button" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm sản phẩm'; ?></button>
        <?php if ($isEdit): ?><a href="/quanlysieuthi/controller/admin/SanPhamController.php?action=list">Hủy</a><?php endif; ?>
    </form>
    </main>
</body>
</html>
