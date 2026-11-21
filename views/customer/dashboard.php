<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once "../../config/database.php";
require_once __DIR__ . "/../../config/product_images.php";
require_once __DIR__ . "/../../config/product_search.php";
require_once __DIR__ . "/../../models/customer/ProductModel.php";

$modelSanPham = new ProductModel($conn);

if (($_GET['action'] ?? '') === 'chi_tiet') {
    $maSanPham = trim($_GET['id'] ?? '');
    $sanPham = $maSanPham !== '' ? $modelSanPham->getChiTietSanPham($maSanPham) : null;
    if (!$sanPham) {
        http_response_code(404);
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    require __DIR__ . '/chi_tiet_san_pham.php';
    exit;
}

if (($_GET['ajax'] ?? '') === 'product_suggestions') {
    header('Content-Type: application/json; charset=utf-8');
    $tu_khoa_goi_y = trim($_GET['keyword'] ?? '');

    if (mb_strlen($tu_khoa_goi_y, 'UTF-8') < 2) {
        echo json_encode([], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ket_qua_goi_y = $conn->query("
        SELECT id, tensp, giasp, donvi, image
        FROM sanpham
        WHERE trangthai = 'dangban'
        ORDER BY tensp
    ");
    $danh_sach_san_pham = filterProductsBySearch($ket_qua_goi_y->fetch_all(MYSQLI_ASSOC), $tu_khoa_goi_y);
    $danh_sach_goi_y = [];
    foreach (array_slice($danh_sach_san_pham, 0, 8) as $san_pham) {
        $danh_sach_goi_y[] = [
            'id' => $san_pham['id'],
            'name' => $san_pham['tensp'],
            'price' => number_format((float) $san_pham['giasp'], 0, ',', '.') . 'đ',
            'unit' => $san_pham['donvi'],
            'image' => getProductImageUrl($san_pham['image'] ?? '')
        ];
    }

    echo json_encode($danh_sach_goi_y, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$cau_truy_van_danh_muc = "SELECT * FROM danhmucsanpham";
$ket_qua_danh_muc = $conn->query($cau_truy_van_danh_muc);

$danh_sach_danh_muc = [];
if ($ket_qua_danh_muc) {
    while ($dong_du_lieu = $ket_qua_danh_muc->fetch_assoc()) {
        $danh_sach_danh_muc[] = $dong_du_lieu;
    }
}

$id_dm_chon = isset($_GET['danhmuc']) ? trim($_GET['danhmuc']) : '';
$tu_khoa = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$cau_noi_ton_kho = "
    LEFT JOIN (
        SELECT id_sp, SUM(GREATEST(sl_quay, 0) + GREATEST(sl_kho, 0)) AS so_luong_ton
        FROM kho_hang
        GROUP BY id_sp
    ) ton ON ton.id_sp = sp.id
";

if (!empty($id_dm_chon)) {
    if (in_array($id_dm_chon, ['DM01', 'DM02', 'DM03', 'DM04', 'DM05'])) {
        $cau_lenh = $conn->prepare("SELECT sp.*, dm.tendanhmuc, COALESCE(ton.so_luong_ton, 0) AS so_luong_ton FROM sanpham sp JOIN danhmucsanpham dm ON sp.id_danhmuc = dm.id $cau_noi_ton_kho WHERE sp.trangthai = 'dangban' AND sp.id_danhmuc LIKE ?");
        $mau_danh_muc = $id_dm_chon . "%";
        $cau_lenh->bind_param("s", $mau_danh_muc);
    } else {
        $cau_lenh = $conn->prepare("SELECT sp.*, dm.tendanhmuc, COALESCE(ton.so_luong_ton, 0) AS so_luong_ton FROM sanpham sp JOIN danhmucsanpham dm ON sp.id_danhmuc = dm.id $cau_noi_ton_kho WHERE sp.trangthai = 'dangban' AND sp.id_danhmuc = ?");
        $cau_lenh->bind_param("s", $id_dm_chon);
    }
    $cau_lenh->execute();
    $ket_qua_san_pham = $cau_lenh->get_result();
} else {
    $cau_truy_van_san_pham = "SELECT sp.*, dm.tendanhmuc, COALESCE(ton.so_luong_ton, 0) AS so_luong_ton FROM sanpham sp JOIN danhmucsanpham dm ON sp.id_danhmuc = dm.id $cau_noi_ton_kho WHERE sp.trangthai = 'dangban'";
    $ket_qua_san_pham = $conn->query($cau_truy_van_san_pham);
}

$danh_sach_san_pham = $ket_qua_san_pham ? $ket_qua_san_pham->fetch_all(MYSQLI_ASSOC) : [];
$danh_sach_san_pham = filterProductsBySearch($danh_sach_san_pham, $tu_khoa);

$gia_tu = filter_var($_GET['gia_tu'] ?? '', FILTER_VALIDATE_FLOAT);
$gia_den = filter_var($_GET['gia_den'] ?? '', FILTER_VALIDATE_FLOAT);
$chi_con_hang = ($_GET['chi_con_hang'] ?? '') === '1';
$sap_xep = in_array($_GET['sap_xep'] ?? '', ['gia_tang', 'gia_giam', 'ten_a_z', 'ten_z_a'], true)
    ? $_GET['sap_xep']
    : 'mac_dinh';

if ($gia_tu !== false) {
    $gia_tu = max(0, (float) $gia_tu);
    $danh_sach_san_pham = array_values(array_filter(
        $danh_sach_san_pham,
        static fn ($sanPham) => (float) $sanPham['giasp'] >= $gia_tu
    ));
}
if ($gia_den !== false) {
    $gia_den = max(0, (float) $gia_den);
    $danh_sach_san_pham = array_values(array_filter(
        $danh_sach_san_pham,
        static fn ($sanPham) => (float) $sanPham['giasp'] <= $gia_den
    ));
}
if ($chi_con_hang) {
    $danh_sach_san_pham = array_values(array_filter(
        $danh_sach_san_pham,
        static fn ($sanPham) => (int) $sanPham['so_luong_ton'] > 0
    ));
}

usort($danh_sach_san_pham, static function ($a, $b) use ($sap_xep) {
    switch ($sap_xep) {
        case 'gia_tang':
            return (float) $a['giasp'] <=> (float) $b['giasp'];
        case 'gia_giam':
            return (float) $b['giasp'] <=> (float) $a['giasp'];
        case 'ten_a_z':
            return mb_strtolower($a['tensp'], 'UTF-8') <=> mb_strtolower($b['tensp'], 'UTF-8');
        case 'ten_z_a':
            return mb_strtolower($b['tensp'], 'UTF-8') <=> mb_strtolower($a['tensp'], 'UTF-8');
        default:
            return strcmp((string) $a['id'], (string) $b['id']);
    }
});

$soSanPhamMoiTrang = 12;
$tongSanPham = count($danh_sach_san_pham);
$tongTrang = max(1, (int) ceil($tongSanPham / $soSanPhamMoiTrang));
$trangHienTai = filter_var($_GET['trang'] ?? 1, FILTER_VALIDATE_INT);
$trangHienTai = $trangHienTai === false ? 1 : max(1, min($tongTrang, $trangHienTai));
$danhSachSanPhamTrang = array_slice(
    $danh_sach_san_pham,
    ($trangHienTai - 1) * $soSanPhamMoiTrang,
    $soSanPhamMoiTrang
);

$tong_so_mat_hang_gio = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $mat_hang) {
        $tong_so_mat_hang_gio += $mat_hang['soluong'];
    }
}

$ten_khachhang = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Anh chính';
$bieu_tuong_danh_muc = [
    'DM01' => '🥩',
    'DM02' => '🥬',
    'DM03' => '🫙',
    'DM04' => '🥛',
    'DM05' => '🍜'
];
$danh_muc_dang_mo = '';
foreach (array_keys($bieu_tuong_danh_muc) as $ma_danh_muc) {
    if (strpos($id_dm_chon, $ma_danh_muc) === 0) {
        $danh_muc_dang_mo = $ma_danh_muc;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VQC Market - Đi chợ thật dễ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page">
    <div class="market-topline py-2">
        <div class="container d-flex justify-content-between">
            <span>Thực phẩm tươi ngon mỗi ngày</span>
            <span class="d-none d-sm-inline">Giao hàng nhanh · Thanh toán tiện lợi</span>
        </div>
    </div>
    <header class="market-header">
        <div class="container py-3">
            <div class="row align-items-center g-3">
                <div class="col-7 col-lg-3">
                    <a class="market-brand" href="dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
                </div>
                <div class="col-12 col-lg-5 order-3 order-lg-2">
                    <div class="market-search-wrap">
                        <form class="market-search input-group" action="dashboard.php" method="GET" role="search">
                            <input class="form-control" id="product-search" type="search" name="keyword" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm rau củ, thịt cá, đồ gia dụng..." aria-label="Tìm kiếm sản phẩm" aria-autocomplete="list" aria-controls="product-suggestions" aria-expanded="false" autocomplete="off">
                            <button class="btn market-btn-primary px-4" type="submit">Tìm kiếm</button>
                        </form>
                        <ul class="market-suggestions" id="product-suggestions" role="listbox" aria-label="Gợi ý sản phẩm" hidden></ul>
                    </div>
                </div>
                <div class="col-5 col-lg-4 order-2 order-lg-3 d-flex align-items-center justify-content-end gap-3">
                    <a class="market-link d-none d-md-inline" href="/quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su">Đơn hàng</a>
                    <a class="market-link d-none d-md-inline" href="/quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan"><?= htmlspecialchars($ten_khachhang, ENT_QUOTES, 'UTF-8'); ?></a>
                    <a class="market-link market-cart-link" href="../../controller/customer/CartController.php?action=index" aria-label="Giỏ hàng, <?= (int) $tong_so_mat_hang_gio; ?> sản phẩm">
                        <span aria-hidden="true">🛒</span><span class="d-none d-sm-inline">Giỏ hàng</span><span class="market-cart-count"><?= (int) $tong_so_mat_hang_gio; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-4 py-lg-5">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger market-alert" role="alert"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success market-alert" role="status"><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="row g-4">
            <aside class="col-lg-3 market-category-sidebar">
                <div class="market-panel p-3 p-lg-4">
                    <h2 class="h6 fw-bold mb-3">Danh mục sản phẩm</h2>
                    <a class="market-category <?= $id_dm_chon === '' ? 'active' : ''; ?>" href="dashboard.php">Tất cả sản phẩm</a>
                    <div class="market-category-group">
                        <div class="market-category-heading">
                            <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM01' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM01' ? 'Thu gọn' : 'Mở'; ?> danh mục Thịt, cá, trứng, hải sản" aria-expanded="<?= $danh_muc_dang_mo === 'DM01' ? 'true' : 'false'; ?>" aria-controls="category-DM01" data-category-toggle>
                                <span class="market-category-label-text">🥩 Thịt, cá, trứng, hải sản</span>
                                <span aria-hidden="true">⌄</span>
                            </button>
                        </div>
                        <div class="market-category-children" id="category-DM01" <?= $danh_muc_dang_mo === 'DM01' ? '' : 'hidden'; ?>>
                            <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM01' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01">Xem tất cả thịt, cá, trứng, hải sản</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM01_1' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01_1">Thịt heo</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM01_2' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01_2">Thịt bò</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM01_3' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01_3">Thịt gà, vịt</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM01_4' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01_4">Cá, hải sản</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM01_5' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM01_5">Trứng</a>
                        </div>
                    </div>
                    <div class="market-category-group">
                        <div class="market-category-heading">
                            <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM02' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM02' ? 'Thu gọn' : 'Mở'; ?> danh mục Rau, củ, nấm, trái cây" aria-expanded="<?= $danh_muc_dang_mo === 'DM02' ? 'true' : 'false'; ?>" aria-controls="category-DM02" data-category-toggle>
                                <span class="market-category-label-text">🥬 Rau, củ, nấm, trái cây</span>
                                <span aria-hidden="true">⌄</span>
                            </button>
                        </div>
                        <div class="market-category-children" id="category-DM02" <?= $danh_muc_dang_mo === 'DM02' ? '' : 'hidden'; ?>>
                            <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM02' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM02">Xem tất cả rau, củ, nấm, trái cây</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM02_1' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM02_1">Rau xanh các loại</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM02_2' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM02_2">Củ và quả tươi</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM02_3' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM02_3">Nấm các loại</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM02_4' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM02_4">Trái cây tươi</a>
                        </div>
                    </div>
                    <div class="market-category-group">
                        <div class="market-category-heading">
                            <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM03' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM03' ? 'Thu gọn' : 'Mở'; ?> danh mục Dầu ăn, gia vị, nước chấm" aria-expanded="<?= $danh_muc_dang_mo === 'DM03' ? 'true' : 'false'; ?>" aria-controls="category-DM03" data-category-toggle>
                                <span class="market-category-label-text">🫙 Dầu ăn, gia vị, nước chấm</span>
                                <span aria-hidden="true">⌄</span>
                            </button>
                        </div>
                        <div class="market-category-children" id="category-DM03" <?= $danh_muc_dang_mo === 'DM03' ? '' : 'hidden'; ?>>
                            <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM03' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM03">Xem tất cả dầu ăn, gia vị</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM03_1' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM03_1">Dầu ăn các loại</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM03_2' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM03_2">Nước chấm &amp; nước mắm</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM03_3' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM03_3">Gia vị nêm nếm</a>
                        </div>
                    </div>
                    <div class="market-category-group">
                        <div class="market-category-heading">
                            <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM04' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM04' ? 'Thu gọn' : 'Mở'; ?> danh mục Sữa các loại" aria-expanded="<?= $danh_muc_dang_mo === 'DM04' ? 'true' : 'false'; ?>" aria-controls="category-DM04" data-category-toggle>
                                <span class="market-category-label-text">🥛 Sữa các loại</span>
                                <span aria-hidden="true">⌄</span>
                            </button>
                        </div>
                        <div class="market-category-children" id="category-DM04" <?= $danh_muc_dang_mo === 'DM04' ? '' : 'hidden'; ?>>
                            <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM04' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM04">Xem tất cả sữa các loại</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM04_1' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM04_1">Sữa tươi tiệt trùng</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM04_2' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM04_2">Sữa chua các loại</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM04_3' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM04_3">Sữa hạt &amp; dinh dưỡng</a>
                        </div>
                    </div>
                    <div class="market-category-group">
                        <div class="market-category-heading">
                            <button class="market-category market-category-label <?= $danh_muc_dang_mo === 'DM05' ? 'active' : ''; ?>" type="button" aria-label="<?= $danh_muc_dang_mo === 'DM05' ? 'Thu gọn' : 'Mở'; ?> danh mục Mì, miến, cháo, phở" aria-expanded="<?= $danh_muc_dang_mo === 'DM05' ? 'true' : 'false'; ?>" aria-controls="category-DM05" data-category-toggle>
                                <span class="market-category-label-text">🍜 Mì, miến, cháo, phở</span>
                                <span aria-hidden="true">⌄</span>
                            </button>
                        </div>
                        <div class="market-category-children" id="category-DM05" <?= $danh_muc_dang_mo === 'DM05' ? '' : 'hidden'; ?>>
                            <a class="market-category-sub market-category-all <?= $id_dm_chon === 'DM05' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM05">Xem tất cả mì, miến, cháo, phở</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM05_1' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM05_1">Mì ăn liền</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM05_2' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM05_2">Miến, phở, hủ tiếu khô</a>
                            <a class="market-category-sub <?= $id_dm_chon === 'DM05_3' ? 'active' : ''; ?>" href="dashboard.php?danhmuc=DM05_3">Cháo ăn liền</a>
                        </div>
                    </div>
                </div>
            </aside>

            <section class="col-lg-9" id="san-pham">
                <section class="market-hero p-4 p-md-5 mb-4">
                    <div class="market-hero-content">
                        <div class="market-eyebrow mb-3">Chợ online VQC</div>
                        <h1 class="mb-3">Tươi ngon mỗi ngày,<br>mua sắm thật thảnh thơi.</h1>
                        <p class="mb-4">Chọn thực phẩm yêu thích, đặt hàng nhanh chóng và để VQC chăm sóc bữa ăn của gia đình bạn.</p>
                        <a class="btn market-btn-primary rounded-pill px-4 py-2" href="#san-pham-list">Khám phá sản phẩm</a>
                    </div>
                </section>

                <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                    <div>
                        <div class="market-eyebrow mb-1">Mua sắm cùng VQC</div>
                        <h2 class="market-section-title mb-0"><?= $tu_khoa !== '' ? 'Kết quả tìm kiếm' : 'Sản phẩm thiết yếu'; ?></h2>
                    </div>
                    <span class="market-muted small">Chất lượng tươi ngon, giá hợp lý</span>
                </div>

                <form class="market-product-filters mb-4" action="dashboard.php" method="GET">
                    <?php if ($id_dm_chon !== ''): ?>
                        <input type="hidden" name="danhmuc" value="<?= htmlspecialchars($id_dm_chon, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <?php if ($tu_khoa !== ''): ?>
                        <input type="hidden" name="keyword" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <label>
                        <span>Giá từ</span>
                        <input type="number" name="gia_tu" min="0" step="1000" value="<?= $gia_tu !== false ? (int) $gia_tu : ''; ?>" placeholder="0đ">
                    </label>
                    <label>
                        <span>Giá đến</span>
                        <input type="number" name="gia_den" min="0" step="1000" value="<?= $gia_den !== false ? (int) $gia_den : ''; ?>" placeholder="Không giới hạn">
                    </label>
                    <label>
                        <span>Sắp xếp</span>
                        <select name="sap_xep">
                            <option value="mac_dinh" <?= $sap_xep === 'mac_dinh' ? 'selected' : ''; ?>>Mặc định</option>
                            <option value="gia_tang" <?= $sap_xep === 'gia_tang' ? 'selected' : ''; ?>>Giá thấp đến cao</option>
                            <option value="gia_giam" <?= $sap_xep === 'gia_giam' ? 'selected' : ''; ?>>Giá cao đến thấp</option>
                            <option value="ten_a_z" <?= $sap_xep === 'ten_a_z' ? 'selected' : ''; ?>>Tên A-Z</option>
                            <option value="ten_z_a" <?= $sap_xep === 'ten_z_a' ? 'selected' : ''; ?>>Tên Z-A</option>
                        </select>
                    </label>
                    <label class="market-filter-checkbox">
                        <input type="checkbox" name="chi_con_hang" value="1" <?= $chi_con_hang ? 'checked' : ''; ?>>
                        <span>Chỉ xem còn hàng</span>
                    </label>
                    <button class="btn market-btn-primary" type="submit">Áp dụng bộ lọc</button>
                    <a class="btn btn-light" href="dashboard.php<?= $id_dm_chon !== '' ? '?danhmuc=' . urlencode($id_dm_chon) : ''; ?>">Xóa bộ lọc</a>
                </form>

                <?php if (!empty($danhSachSanPhamTrang)): ?>
                    <div class="row row-cols-2 row-cols-md-3 g-3" id="san-pham-list">
                        <?php foreach ($danhSachSanPhamTrang as $san_pham): ?>
                            <?php
                            $ma_danh_muc_goc = substr((string) $san_pham['id_danhmuc'], 0, 4);
                            $bieu_tuong_san_pham = $bieu_tuong_danh_muc[$ma_danh_muc_goc] ?? '🛍️';
                            $so_luong_ton = (int) $san_pham['so_luong_ton'];
                            $anh_san_pham = getProductImageUrl($san_pham['image'] ?? '');
                            ?>
                            <div class="col">
                                <article class="card market-product-card">
                                    <div class="market-product-art">
                                        <?php if ($anh_san_pham !== ''): ?>
                                            <a href="dashboard.php?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>">
                                                <img src="<?= htmlspecialchars($anh_san_pham, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($san_pham['tensp'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                            </a>
                                        <?php else: ?>
                                            <a href="dashboard.php?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>"><span aria-hidden="true"><?= $bieu_tuong_san_pham; ?></span></a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body d-flex flex-column p-3">
                                        <span class="small market-muted mb-2"><?= htmlspecialchars($san_pham['tendanhmuc'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <h3 class="market-product-name"><a href="dashboard.php?action=chi_tiet&amp;id=<?= urlencode((string) $san_pham['id']); ?>"><?= htmlspecialchars($san_pham['tensp'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                                        <p class="small market-muted mb-2"><?= htmlspecialchars($san_pham['mota'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="market-product-price mb-1"><?= number_format((float) $san_pham['giasp'], 0, ',', '.'); ?>đ <span class="small fw-normal">/ <?= htmlspecialchars($san_pham['donvi'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                                        <div class="small <?= $so_luong_ton > 0 ? 'text-success' : 'text-secondary'; ?> mb-3"><?= $so_luong_ton > 0 ? 'Còn hàng' : 'Tạm hết hàng'; ?></div>
                                        <?php if ($so_luong_ton > 0): ?>
                                            <form action="/quanlysieuthi/controller/customer/CartController.php?action=add" method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $san_pham['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <button class="btn market-btn-primary w-100 mt-auto" type="submit">+ Thêm vào giỏ</button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-light w-100 mt-auto" type="button" disabled>Tạm hết hàng</button>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($tongTrang > 1): ?>
                        <?php
                        $thamSoPhanTrang = $_GET;
                        unset($thamSoPhanTrang['trang']);
                        ?>
                        <nav class="market-pagination mt-4" aria-label="Phân trang sản phẩm">
                            <?php if ($trangHienTai > 1): ?>
                                <?php $thamSoPhanTrang['trang'] = $trangHienTai - 1; ?>
                                <a href="dashboard.php?<?= htmlspecialchars(http_build_query($thamSoPhanTrang), ENT_QUOTES, 'UTF-8'); ?>">&larr; Trang trước</a>
                            <?php endif; ?>
                            <span>Trang <?= $trangHienTai ?> / <?= $tongTrang ?> · <?= $tongSanPham ?> sản phẩm</span>
                            <?php if ($trangHienTai < $tongTrang): ?>
                                <?php $thamSoPhanTrang['trang'] = $trangHienTai + 1; ?>
                                <a href="dashboard.php?<?= htmlspecialchars(http_build_query($thamSoPhanTrang), ENT_QUOTES, 'UTF-8'); ?>">Trang tiếp &rarr;</a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="market-empty" id="san-pham-list">
                        <div class="fs-1 mb-2" aria-hidden="true">🛍️</div>
                        <h3 class="h5 fw-bold">Chưa tìm thấy sản phẩm</h3>
                        <p class="market-muted mb-3">Thử từ khóa khác hoặc xem tất cả sản phẩm nhé.</p>
                        <a class="btn market-btn-primary rounded-pill px-4" href="dashboard.php">Xem tất cả</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
        <footer class="text-center small market-muted py-5">© <?= date('Y'); ?> VQC Market · Luôn tươi ngon cho gia đình bạn</footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            document.querySelectorAll('[data-category-toggle]').forEach((nut) => {
                const bang_danh_muc = document.getElementById(nut.getAttribute('aria-controls'));
                if (!bang_danh_muc) {
                    return;
                }

                nut.addEventListener('click', () => {
                    const dang_mo_rong = nut.getAttribute('aria-expanded') === 'true';
                    nut.setAttribute('aria-expanded', String(!dang_mo_rong));
                    nut.setAttribute(
                        'aria-label',
                        `${dang_mo_rong ? 'Mở' : 'Thu gọn'} danh mục ${nut.querySelector('.market-category-label-text').textContent.trim()}`
                    );
                    bang_danh_muc.hidden = dang_mo_rong;
                });
            });
        })();

        (() => {
            const o_nhap_tu_khoa = document.getElementById('product-search');
            const danh_sach_goi_y = document.getElementById('product-suggestions');
            let bo_dem_thoi_gian;
            let bo_dieu_khien_yeu_cau;

            const dongDanhSachGoiY = () => {
                danh_sach_goi_y.hidden = true;
                danh_sach_goi_y.replaceChildren();
                o_nhap_tu_khoa.setAttribute('aria-expanded', 'false');
            };

            const themThongBao = (noi_dung) => {
                const muc = document.createElement('li');
                muc.className = 'market-suggestion-message';
                muc.setAttribute('role', 'option');
                muc.textContent = noi_dung;
                danh_sach_goi_y.append(muc);
                danh_sach_goi_y.hidden = false;
                o_nhap_tu_khoa.setAttribute('aria-expanded', 'true');
            };

            const hienThiDanhSachGoiY = (danh_sach_san_pham) => {
                danh_sach_goi_y.replaceChildren();
                if (danh_sach_san_pham.length === 0) {
                    themThongBao('Không tìm thấy sản phẩm phù hợp.');
                    return;
                }

                danh_sach_san_pham.forEach((san_pham, chi_so) => {
                    const muc = document.createElement('li');
                    muc.setAttribute('role', 'option');
                    muc.id = `product-suggestion-${chi_so}`;
                    const lien_ket = document.createElement('a');
                    lien_ket.className = 'market-suggestion';
                    lien_ket.href = `dashboard.php?keyword=${encodeURIComponent(san_pham.name)}`;

                    if (san_pham.image) {
                        const anh = document.createElement('img');
                        anh.src = san_pham.image;
                        anh.alt = '';
                        anh.loading = 'lazy';
                        lien_ket.append(anh);
                    }

                    const chi_tiet = document.createElement('span');
                    chi_tiet.className = 'market-suggestion-details';
                    const ten_san_pham = document.createElement('span');
                    ten_san_pham.className = 'market-suggestion-name';
                    ten_san_pham.textContent = san_pham.name;
                    const thong_tin_gia = document.createElement('span');
                    thong_tin_gia.className = 'market-suggestion-meta';
                    thong_tin_gia.textContent = `${san_pham.price} / ${san_pham.unit}`;
                    chi_tiet.append(ten_san_pham, thong_tin_gia);

                    const mui_ten = document.createElement('span');
                    mui_ten.className = 'market-suggestion-arrow';
                    mui_ten.setAttribute('aria-hidden', 'true');
                    mui_ten.textContent = '›';
                    lien_ket.append(chi_tiet, mui_ten);
                    muc.append(lien_ket);
                    danh_sach_goi_y.append(muc);
                });

                danh_sach_goi_y.hidden = false;
                o_nhap_tu_khoa.setAttribute('aria-expanded', 'true');
            };

            o_nhap_tu_khoa.addEventListener('input', () => {
                clearTimeout(bo_dem_thoi_gian);
                if (bo_dieu_khien_yeu_cau) {
                    bo_dieu_khien_yeu_cau.abort();
                }

                const tu_khoa = o_nhap_tu_khoa.value.trim();
                if (tu_khoa.length < 2) {
                    dongDanhSachGoiY();
                    return;
                }

                bo_dem_thoi_gian = setTimeout(async () => {
                    bo_dieu_khien_yeu_cau = new AbortController();
                    themThongBao('Đang tìm sản phẩm...');

                    try {
                        const dia_chi = new URL('dashboard.php', window.location.href);
                        dia_chi.searchParams.set('ajax', 'product_suggestions');
                        dia_chi.searchParams.set('keyword', tu_khoa);
                        const phan_hoi = await fetch(dia_chi, {
                            headers: { Accept: 'application/json' },
                            signal: bo_dieu_khien_yeu_cau.signal
                        });
                        if (!phan_hoi.ok) {
                            throw new Error(`Suggestion request failed: ${phan_hoi.status}`);
                        }
                        hienThiDanhSachGoiY(await phan_hoi.json());
                    } catch (loi) {
                        if (loi.name !== 'AbortError') {
                            dongDanhSachGoiY();
                            console.error('Unable to load product suggestions.', loi);
                        }
                    }
                }, 180);
            });

            o_nhap_tu_khoa.addEventListener('keydown', (su_kien) => {
                if (su_kien.key === 'ArrowDown' && !danh_sach_goi_y.hidden) {
                    su_kien.preventDefault();
                    danh_sach_goi_y.querySelector('a')?.focus();
                } else if (su_kien.key === 'Escape') {
                    dongDanhSachGoiY();
                }
            });

            danh_sach_goi_y.addEventListener('keydown', (su_kien) => {
                const cac_lien_ket = Array.from(danh_sach_goi_y.querySelectorAll('a'));
                const vi_tri_hien_tai = cac_lien_ket.indexOf(document.activeElement);
                if (su_kien.key === 'ArrowDown' && vi_tri_hien_tai < cac_lien_ket.length - 1) {
                    su_kien.preventDefault();
                    cac_lien_ket[vi_tri_hien_tai + 1].focus();
                } else if (su_kien.key === 'ArrowUp') {
                    su_kien.preventDefault();
                    if (vi_tri_hien_tai <= 0) {
                        o_nhap_tu_khoa.focus();
                    } else {
                        cac_lien_ket[vi_tri_hien_tai - 1].focus();
                    }
                } else if (su_kien.key === 'Escape') {
                    dongDanhSachGoiY();
                    o_nhap_tu_khoa.focus();
                }
            });

            document.addEventListener('click', (su_kien) => {
                if (!su_kien.target.closest('.market-search-wrap')) {
                    dongDanhSachGoiY();
                }
            });
        })();
    </script>
</body>
</html>