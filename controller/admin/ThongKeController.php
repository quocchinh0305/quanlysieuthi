<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/ThongKeModel.php';

requireAdminRole();
$model = new ThongKeModel($conn);
$dateFrom = trim($_GET['from'] ?? date('Y-m-d', strtotime('-6 days')));
$dateTo = trim($_GET['to'] ?? date('Y-m-d'));
$validDate = static function ($value) {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
};

if (!$validDate($dateFrom) || !$validDate($dateTo) || $dateFrom > $dateTo) {
    http_response_code(400);
    exit('Khoảng ngày thống kê không hợp lệ.');
}

$tongQuan = $model->getTongQuanDoanhThu($dateFrom, $dateTo);
$chiSoVanHanh = $model->getChiSoVanHanh();
$doanhThuNgay = $model->getDoanhThuTheoNgay($dateFrom, $dateTo);
$doanhThuLoaiDon = $model->getDoanhThuTheoLoaiDon($dateFrom, $dateTo);
require_once __DIR__ . '/../../views/admin/thong_ke.php';
