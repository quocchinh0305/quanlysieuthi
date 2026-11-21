<?php
$tieuDeTrangQuanTri = $tieuDeTrangQuanTri ?? 'Quản trị';
$moTaTrangQuanTri = $moTaTrangQuanTri ?? 'Quản lý hoạt động siêu thị.';
$mucDieuHuongDangChon = $mucDieuHuongDangChon ?? '';
$coDungBootstrap = $coDungBootstrap ?? false;
$danhSachDieuHuongQuanTri = [
    'dashboard' => ['Tổng quan', '/quanlysieuthi/controller/admin/ThongKeController.php'],
    'staff' => ['Nhân sự', '/quanlysieuthi/controller/admin/NhanSuController.php'],
    'shifts' => ['Ca làm', '/quanlysieuthi/controller/admin/CaLamController.php'],
    'products' => ['Sản phẩm', '/quanlysieuthi/controller/admin/SanPhamController.php?hanh_dong=danh_sach'],
    'suppliers' => ['Nhà cung cấp', '/quanlysieuthi/controller/admin/NhaCungCapController.php'],
    'customers' => ['Khách hàng', '/quanlysieuthi/controller/admin/KhachHangController.php'],
    'promotions' => ['Khuyến mãi', '/quanlysieuthi/controller/admin/KhuyenMaiController.php'],
    'sales' => ['Bán hàng tại quầy', '/quanlysieuthi/controller/staff/BanHangController.php'],
    'orders' => ['Đơn hàng online', '/quanlysieuthi/controller/staff/QuanLyDonHangController.php'],
    'inventory' => ['Quản lý kho', '/quanlysieuthi/controller/inventory/KhoHangController.php'],
    'attendance' => ['Điểm danh', '/quanlysieuthi/controller/DiemDanhController.php'],
    'audit' => ['Nhật ký', '/quanlysieuthi/controller/admin/ThongKeController.php?hanh_dong=nhat_ky']
];
$thoatDuLieuBoCucQuanTri = static function ($giaTri) {
    return htmlspecialchars((string) $giaTri, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $thoatDuLieuBoCucQuanTri($tieuDeTrangQuanTri); ?> | VQC Market</title>
    <?php if ($coDungBootstrap): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="admin-page backoffice-page">
    <header class="admin-header">
        <div class="admin-topline">
            <div>Trung tâm điều hành quản trị</div>
        </div>
        <div class="admin-header-content">
            <a class="admin-brand" href="/quanlysieuthi/controller/admin/ThongKeController.php" aria-label="VQC Market - Tổng quan quản trị">
                <span class="admin-brand-mark" aria-hidden="true">V</span>
                <span><strong>VQC Market</strong><small>TRUNG TÂM ĐIỀU HÀNH</small></span>
            </a>
            <div class="admin-page-heading">
                <h1><?= $thoatDuLieuBoCucQuanTri($tieuDeTrangQuanTri); ?></h1>
                <p><?= $thoatDuLieuBoCucQuanTri($moTaTrangQuanTri); ?></p>
            </div>
            <a class="admin-logout" href="/quanlysieuthi/controller/XacThucController.php?action=logout">Đăng xuất</a>
        </div>
        <nav class="admin-nav" aria-label="Điều hướng quản trị">
            <?php foreach ($danhSachDieuHuongQuanTri as $khoa => $phanTu): ?>
                <a href="<?= $thoatDuLieuBoCucQuanTri($phanTu[1]); ?>"<?= $mucDieuHuongDangChon === $khoa ? ' class="is-active" aria-current="page"' : ''; ?>>
                    <?= $thoatDuLieuBoCucQuanTri($phanTu[0]); ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>
