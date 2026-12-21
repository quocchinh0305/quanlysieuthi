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
require_once __DIR__ . '/../../models/KhuyenMaiThanhToanModel.php';

$modelSanPham = new ProductModel($conn);
$modelKhuyenMaiDashboard = new KhuyenMaiThanhToanModel($conn);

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

if (($_GET['ajax'] ?? '') === 'product_chat') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $message = $_POST['message'] ?? '';
    $token = $_POST['csrf_token'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($token)
        || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        echo '{}';
        exit;
    }

    if (!is_string($message) || !mb_check_encoding($message, 'UTF-8')
        || mb_strlen(trim($message)) < 2 || mb_strlen($message) > 300) {
        http_response_code(400);
        echo '{}';
        exit;
    }

    require_once __DIR__ . '/../../models/customer/CustomerChatData.php';
    $thongTin = (new CustomerChatData($conn, $modelSanPham))->traCuu($message, $_SESSION);
    if ($thongTin !== null) {
        echo json_encode(['reply' => $thongTin, 'products' => [], 'private' => true], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    $apiKey = trim((string) getenv('GEMINI_API_KEY'));
    require_once __DIR__ . '/../../models/customer/GeminiProductChat.php';
    $chat = new GeminiProductChat($modelSanPham, $apiKey);
    if ($apiKey === '' || !function_exists('curl_init')) {
        http_response_code(503);
        echo '{}';
        exit;
    }

    $chuPhienChat = hash('sha256', json_encode([
        $_SESSION['csrf_token'], $_SESSION['user_id'] ?? null, $_SESSION['user_role'] ?? null,
    ], JSON_THROW_ON_ERROR));
    $lichSu = ($_SESSION['product_chat_owner'] ?? '') === $chuPhienChat
        ? ($_SESSION['product_chat_history'] ?? []) : [];

    $requestTime = time();
    if ($requestTime - ($_SESSION['product_chat_last_request'] ?? 0) < 5) {
        http_response_code(429);
        echo '{}';
        exit;
    }
    $_SESSION['product_chat_last_request'] = $requestTime;
    session_write_close();

    try {
        $ketQuaChat = $chat->traLoiHoiThoai(trim($message), $lichSu);
        session_start();
        $chuPhienHienTai = hash('sha256', json_encode([
            $_SESSION['csrf_token'] ?? null, $_SESSION['user_id'] ?? null, $_SESSION['user_role'] ?? null,
        ], JSON_THROW_ON_ERROR));
        if (($_SESSION['product_chat_last_request'] ?? null) === $requestTime && $chuPhienHienTai === $chuPhienChat) {
            $lichSu[] = ['khach' => trim($message), 'tro_ly' => mb_substr($ketQuaChat['reply'], 0, 2400),
                'ma_san_pham' => array_column($ketQuaChat['products'], 'id')];
            $_SESSION['product_chat_owner'] = $chuPhienChat;
            $_SESSION['product_chat_history'] = array_slice($lichSu, -6);
        }
        session_write_close();
        echo json_encode($ketQuaChat, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (Throwable $error) {
        error_log('Product chat: ' . $error->getMessage());
        http_response_code(503);
        echo '{}';
    }
    exit;
}

// 2. API gợi ý tìm kiếm sản phẩm (AJAX)
if (($_GET['ajax'] ?? '') === 'product_suggestions') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $tu_khoa_goi_y = is_string($_GET['keyword'] ?? null) ? trim($_GET['keyword']) : '';
    $danhMucGoiY = ($_GET['danhmuc'] ?? '') === 'DM01_1' ? 'DM01_1' : '';
    if (isset($_GET['danhMucChat'])) {
        $danhMucChat = $_GET['danhMucChat'];
        if (!in_array($danhMucChat, array_column($modelSanPham->getDanhMucAll(), 'id'), true)) {
            http_response_code(400);
            echo '[]';
            exit;
        }
        $danhMucGoiY = $danhMucChat;
    }
    echo json_encode(
        $modelSanPham->getGoiYSanPham($tu_khoa_goi_y, 8, $danhMucGoiY, ($_GET['chat'] ?? '') === '1'),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// 3. Lấy dữ liệu hiển thị trang Dashboard
$danh_sach_danh_muc =$modelSanPham->getDanhMucAll();
$maKhachHangDashboard = (($_SESSION['user_role'] ?? '') === 'customer') ? (string) ($_SESSION['customer_id'] ?? '') : '';
$danhSachChuongTrinhDashboard = $maKhachHangDashboard !== ''
    ? $modelKhuyenMaiDashboard->layTatCaChuongTrinhKhuyenMai($maKhachHangDashboard)
    : $modelKhuyenMaiDashboard->layChuongTrinhCongKhaiDangHoatDong();
$danhSachMaGiamDashboard = $maKhachHangDashboard !== ''
    ? $modelKhuyenMaiDashboard->layDanhSachPhieuKhaDung($maKhachHangDashboard)
    : $modelKhuyenMaiDashboard->layMaGiamGiaCongKhaiDangHoatDong();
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
