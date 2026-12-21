
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/customer/ProductModel.php";
require_once __DIR__ . "/../../models/customer/ThanhToanModel.php";
require_once __DIR__ . "/../../models/KhuyenMaiThanhToanModel.php";
require_once __DIR__ . "/../../config/product_images.php";

class CartController {
    private $db;
    private $productModel;

    public function __construct($db) {
        $this->db = $db;
        $this->productModel = new ProductModel($db);
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'add':
                $this->add();
                break;

            case 'update':
                $this->update();
                break;

            case 'change_quantity':
                $this->changeQuantity();
                break;

            case 'delete':
                $this->delete();
                break;

            default:
                $this->index();
                break;
        }
    }

    public function index() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $cart = $_SESSION['cart'] ?? [];
        foreach ($cart as $id => $item) {
            $product = $this->productModel->getProductById($id);
            if ($product) {
                $_SESSION['cart'][$id]['image'] = getProductImageUrl($product['image'] ?? '');
            } else {
                unset($_SESSION['cart'][$id]);
                $_SESSION['error'] = 'Một sản phẩm trong giỏ đã ngừng bán hoặc không còn tồn tại. Sản phẩm đó đã được xóa khỏi giỏ.';
            }
        }
        $cart = $_SESSION['cart'] ?? [];
        $tong_tien = 0;

        foreach ($cart as $item) {
            $tong_tien += $item['giasp'] * $item['soluong'];
        }

        $giamHangGio = 0;
        $giamChuongTrinhGio = 0;
        $tienGiamPhieuGio = 0;
        $maPhieuGio = '';
        $tenHangGio = '';
        $phanTramHangGio = 0;
        $tenChuongTrinhGio = '';
        $phanTramChuongTrinhGio = 0;
        $maKhachHangGio = $_SESSION['customer_id'] ?? '';
        if (($_SESSION['user_role'] ?? '') === 'customer' && !empty($_SESSION['user_id'])) {
            if ($maKhachHangGio === '') {
                $thanhToanModelGio = new ThanhToanModel($this->db);
                $thongTinKhachHangGio = $thanhToanModelGio->getKhachHangIdTheoTaiKhoan($_SESSION['user_id']);
                $maKhachHangGio = $thongTinKhachHangGio['id'] ?? '';
            }
            if ($maKhachHangGio !== '') {
                $khuyenMaiGio = new KhuyenMaiThanhToanModel($this->db);
                $giamTuDongGio = $khuyenMaiGio->tinhGiamTuDong($maKhachHangGio, $tong_tien);
                $tenHangGio = (string) ($giamTuDongGio['hang']['hangthanhvien'] ?? '');
                $phanTramHangGio = (float) $giamTuDongGio['phan_tram_hang'];
                $tenChuongTrinhGio = (string) ($giamTuDongGio['chuong_trinh']['tenchuongtrinh'] ?? '');
                $phanTramChuongTrinhGio = (float) $giamTuDongGio['phan_tram_chuong_trinh'];
                $giamHangGio = min($tong_tien, (float) $giamTuDongGio['giam_hang']);
                $giamChuongTrinhGio = min(max(0, $tong_tien - $giamHangGio), (float) $giamTuDongGio['giam_chuong_trinh']);
                $maPhieuGio = strtoupper(trim((string) ($_SESSION['ma_giam_gia_ap_dung'] ?? '')));
                if ($maPhieuGio !== '') {
                    $ketQuaPhieuGio = $khuyenMaiGio->kiemTraPhieuHopLe($maPhieuGio, $maKhachHangGio, $tong_tien);
                    if (!empty($ketQuaPhieuGio['hop_le'])) {
                        $tienGiamPhieuGio = min(
                            max(0, $tong_tien - $giamHangGio - $giamChuongTrinhGio),
                            (float) $ketQuaPhieuGio['tien_giam']
                        );
                    } else {
                        $maPhieuGio = '';
                    }
                }
            }
        }
        $tongGiamGio = min($tong_tien, $giamHangGio + $giamChuongTrinhGio + $tienGiamPhieuGio);
        $thucThuGio = $tong_tien - $tongGiamGio;

        require_once __DIR__ . "/../../views/customer/cart.php";
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->xacThucCsrf();
        $id = trim($_POST['id'] ?? '');

        if ($id === '') {
            header("Location: /quanlysieuthi/views/customer/dashboard.php");
            exit();
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $product = $this->productModel->getProductById($id);

        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại hoặc đã ngừng bán!";
            header("Location: /quanlysieuthi/views/customer/dashboard.php");
            exit();
        }

        $so_luong_ton = $this->productModel->getSoLuongTon($id);

        $so_luong_hien_tai = $_SESSION['cart'][$id]['soluong'] ?? 0;
        $so_luong_moi = $so_luong_hien_tai + 1;

        if ($so_luong_ton <= 0) {
            $_SESSION['error'] = "Sản phẩm đã hết hàng!";
        } elseif ($so_luong_moi > $so_luong_ton) {
            $_SESSION['error'] = "Không đủ hàng! Hiện chỉ còn "
                . $so_luong_ton . " sản phẩm trong kho và quầy.";
        } else {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['soluong']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'id' => $product['id'],
                    'tensp' => $product['tensp'],
                    'giasp' => $product['giasp'],
                    'donvi' => $product['donvi'],
                    'image' => getProductImageUrl($product['image'] ?? ''),
                    'soluong' => 1
                ];
            }

            $_SESSION['success'] = "Thêm sản phẩm vào giỏ hàng thành công!";
        }

        header("Location: /quanlysieuthi/views/customer/dashboard.php");
        exit();
    }

    public function update() {
        if (isset($_POST['soluong']) && is_array($_POST['soluong'])) {
            foreach ($_POST['soluong'] as $id => $sl) {
                $id = trim((string)$id);
                $sl = filter_var($sl, FILTER_VALIDATE_INT);

                if (!isset($_SESSION['cart'][$id])) {
                    continue;
                }

                if (!$this->productModel->getProductById($id)) {
                    unset($_SESSION['cart'][$id]);
                    $_SESSION['error'] = 'Một sản phẩm trong giỏ đã ngừng bán hoặc không còn tồn tại; sản phẩm đó đã được xóa.';
                    continue;
                }

                if ($sl === false || $sl < 1) {
                    $_SESSION['error'] = "Số lượng sản phẩm không hợp lệ!";
                    continue;
                }

                $so_luong_ton = $this->productModel->getSoLuongTon($id);

                if ($sl > $so_luong_ton) {
                    $_SESSION['error'] = "Sản phẩm "
                        . $_SESSION['cart'][$id]['tensp']
                        . " chỉ còn " . $so_luong_ton
                        . " sản phẩm trong kho và quầy.";

                    continue;
                }

                $_SESSION['cart'][$id]['soluong'] = $sl;
            }

            if (!isset($_SESSION['error'])) {
                $_SESSION['success'] = "Cập nhật giỏ hàng thành công!";
            }
        }

        header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
        exit();
    }

    public function changeQuantity() {
        $this->xacThucCsrf();
        $id = $_POST['id'] ?? null;
        $delta = $_POST['delta'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($id) || $id === '' || !in_array($delta, ['1', '-1'], true)) {
            http_response_code(400);
            exit('Thông tin thay đổi số lượng không hợp lệ.');
        }

        if (!isset($_SESSION['cart'][$id])) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm trong giỏ hàng.');
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            unset($_SESSION['cart'][$id]);
            $_SESSION['error'] = 'Sản phẩm không còn kinh doanh và đã được xóa khỏi giỏ hàng.';
            header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
            exit();
        }

        $soLuongHienTai = (int) $_SESSION['cart'][$id]['soluong'];
        if ($delta === '1') {
            $soLuongTon = $this->productModel->getSoLuongTon($id);
            if ($soLuongTon <= 0 || $soLuongHienTai >= $soLuongTon) {
                $_SESSION['error'] = 'Sản phẩm '
                    . $_SESSION['cart'][$id]['tensp']
                    . ' chỉ còn ' . $soLuongTon
                    . ' sản phẩm trong kho và quầy.';
            } else {
                $_SESSION['cart'][$id]['soluong'] = $soLuongHienTai + 1;
            }
        } elseif ($soLuongHienTai > 1) {
            $_SESSION['cart'][$id]['soluong'] = $soLuongHienTai - 1;
        }

        header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
        exit();
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->xacThucCsrf();
        $id = trim($_POST['id'] ?? '');

        if ($id !== '' && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $_SESSION['success'] = "Đã xóa sản phẩm khỏi giỏ hàng!";
        }

        header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
        exit();
    }

    private function xacThucCsrf() {
        $maPhien = $_SESSION['csrf_token'] ?? '';
        $maGuiLen = $_POST['csrf_token'] ?? '';
        if ($maPhien === '' || !hash_equals($maPhien, $maGuiLen)) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }
    }
}

$cartController = new CartController($conn);
$cartController->handleRequest();
?>
