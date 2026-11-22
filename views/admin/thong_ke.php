<?php
if (!isset($tongQuanDoanhThu, $doanhThuHangNgay)) {
    header('Location: ../../controller/admin/ThongKeController.php');
    exit;
}

$thoatDuLieuThongKe = static function ($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
};

// Chuẩn bị dữ liệu biểu đồ theo ngày
$duLieuNgay_nhan = [];
$duLieuNgay_ngayGoc = []; // ngày gốc Y-m-d để tạo link
$duLieuNgay_doanhthu = [];
$duLieuNgay_sodon = [];
if ($doanhThuHangNgay->num_rows > 0) {
    $tatCaDong = [];
    while ($dong = $doanhThuHangNgay->fetch_assoc()) {
        $tatCaDong[] = $dong;
    }
    $tatCaDong = array_reverse($tatCaDong);
    foreach ($tatCaDong as $dong) {
        $duLieuNgay_nhan[] = date('d/m', strtotime($dong['ngay']));
        $duLieuNgay_ngayGoc[] = $dong['ngay']; // Y-m-d
        $duLieuNgay_doanhthu[] = (float) $dong['doanhthu'];
        $duLieuNgay_sodon[] = (int) $dong['sodon'];
    }
}

// Chuẩn bị dữ liệu biểu đồ theo tháng
$duLieuThang_nhan = [];
$duLieuThang_thangGoc = []; // tháng gốc Y-m để tạo link
$duLieuThang_doanhthu = [];
$duLieuThang_sodon = [];
if (isset($doanhThuTheoThang) && $doanhThuTheoThang->num_rows > 0) {
    while ($dong = $doanhThuTheoThang->fetch_assoc()) {
        $duLieuThang_nhan[] = 'T' . (int) date('m', strtotime($dong['thang'] . '-01')) . '/' . date('Y', strtotime($dong['thang'] . '-01'));
        $duLieuThang_thangGoc[] = $dong['thang']; // Y-m
        $duLieuThang_doanhthu[] = (float) $dong['doanhthu'];
        $duLieuThang_sodon[] = (int) $dong['sodon'];
    }
}

$tieuDeTrangQuanTri = 'Tổng quan quản trị';
$moTaTrangQuanTri = 'Theo dõi doanh thu và hoạt động vận hành của siêu thị.';
$mucDieuHuongDangChon = 'dashboard';
$coDungBootstrap = true;
require __DIR__ . '/partials/header.php';
?>
    <main class="admin-content admin-dashboard container-fluid">
        <?php require __DIR__ . '/partials/thong_ke/bo_loc.php'; ?>

        <?php require __DIR__ . '/partials/thong_ke/tong_quan.php'; ?>

        <?php require __DIR__ . '/partials/thong_ke/bieu_do.php'; ?>
    </main>

    <?php require __DIR__ . '/partials/thong_ke/du_lieu_bieu_do.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
