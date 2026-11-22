<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/product_images.php';
require_once __DIR__ . '/../../config/product_search.php';
require_once __DIR__ . '/../../models/customer/ProductModel.php';

$modelSanPham = new ProductModel($conn);

// 1. Xem chi tiết sản phẩm
if (($_GET['action'] ?? '') === 'chi_tiet') {
    $maSanPham = trim($_GET['id'] ?? '');
    $sanPham =$maSanPham !== '' ? $modelSanPham->getChiTietSanPham($maSanPham) : null;
    if (!$sanPham) {
        http_response_code(404);
    }
    require __DIR__ . '/../../views/customer/chi_tiet_san_pham.php';
    exit;
}

// 2. API gợi ý tìm kiếm sản phẩm (AJAX)
if (($_GET['ajax'] ?? '') === 'product_suggestions') {
    header('Content-Type: application/json; charset=utf-8');
    $tu_khoa_goi_y = trim($_GET['keyword'] ?? '');
    echo json_encode(
        $modelSanPham->getGoiYSanPham($tu_khoa_goi_y),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// 3. Lấy dữ liệu hiển thị trang Dashboard
$danh_sach_danh_muc =$modelSanPham->getDanhMucAll();
$id_dm_chon = trim($_GET['danhmuc'] ?? '');
$tu_khoa = trim($_GET['keyword'] ?? '');

$duLieuTrang = $modelSanPham->getDanhSachSanPhamPhanTrang($_GET, 12);
$danhSachSanPhamTrang =$duLieuTrang['items'];
$tongSanPham          =$duLieuTrang['tongSanPham'];
$tongTrang            =$duLieuTrang['tongTrang'];
$trangHienTai         =$duLieuTrang['trangHienTai'];
$gia_tu               =$duLieuTrang['giaTu'];
$gia_den              =$duLieuTrang['giaDen'];
$chi_con_hang         =$duLieuTrang['chiConHang'];
$sap_xep              =$duLieuTrang['sapXep'];

$tong_so_mat_hang_gio = 0;
foreach ($_SESSION['cart'] ?? [] as$mat_hang) {
    $tong_so_mat_hang_gio +=$mat_hang['soluong'];
}

$ten_khachhang =$_SESSION['user_name'] ?? 'Anh chính';
$bieu_tuong_danh_muc = [
    'DM01' => '🥩',
    'DM02' => '🥬',
    'DM03' => '🫙',
    'DM04' => '🥛',
    'DM05' => '🍜'
];
$danh_muc_dang_mo = '';
foreach (array_keys($bieu_tuong_danh_muc) as$ma_danh_muc) {
    if (strpos($id_dm_chon,$ma_danh_muc) === 0) {
        $danh_muc_dang_mo =$ma_danh_muc;
        break;
    }
}

require __DIR__ . '/../../views/customer/dashboard.php';