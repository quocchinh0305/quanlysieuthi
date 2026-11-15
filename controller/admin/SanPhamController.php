<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/SanPhamModel.php';

requireAdminRole();
$model = new SanPhamModel($conn);
$csrfToken = getAdminCsrfToken();
$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';
$productId = trim($_GET['id'] ?? '');
$product = [
    'id_danhmuc' => '',
    'id_nhacungcap' => '',
    'mavach' => '',
    'tensp' => '',
    'giasp' => '',
    'donvi' => 'Hộp',
    'image' => '',
    'mota' => ''
];
$isEdit = $action === 'edit' || ($action === 'save' && $productId !== '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateAdminCsrfToken();
    $action = $_POST['action'] ?? '';
    $productId = trim($_POST['id'] ?? '');
    $isEdit = $productId !== '';

    try {
        if ($action === 'save') {
            $product = [
                'id_danhmuc' => trim($_POST['id_danhmuc'] ?? ''),
                'id_nhacungcap' => trim($_POST['id_nhacungcap'] ?? ''),
                'mavach' => trim($_POST['mavach'] ?? ''),
                'tensp' => trim($_POST['tensp'] ?? ''),
                'giasp' => trim($_POST['giasp'] ?? ''),
                'donvi' => trim($_POST['donvi'] ?? ''),
                'image' => trim($_POST['image'] ?? ''),
                'mota' => trim($_POST['mota'] ?? '')
            ];
            $isEdit = $productId !== '';

            if (
                $product['id_danhmuc'] === '' || $product['id_nhacungcap'] === ''
                || $product['mavach'] === '' || $product['tensp'] === ''
                || strlen($product['tensp']) > 200 || strlen($product['mavach']) > 50
                || $product['donvi'] === '' || strlen($product['donvi']) > 30
                || !is_numeric($product['giasp']) || (float) $product['giasp'] < 0
                || strlen($product['image']) > 255
            ) {
                $error = 'Vui lòng nhập thông tin hợp lệ; giá bán phải là số không âm.';
            } elseif ($model->maVachDaTonTai($product['mavach'], $productId)) {
                $error = 'Mã vạch này đã được sử dụng cho sản phẩm khác.';
            } elseif ($isEdit && !$model->getSanPham($productId)) {
                http_response_code(404);
                exit('Không tìm thấy sản phẩm cần cập nhật.');
            } else {
                $product['giasp'] = (float) $product['giasp'];
                if ($isEdit) {
                    $model->capNhatSanPham($productId, $product);
                    header('Location: SanPhamController.php?action=list&msg=updated');
                } else {
                    $model->themSanPham($product);
                    header('Location: SanPhamController.php?action=list&msg=created');
                }
                exit();
            }
        } else {
            http_response_code(400);
            exit('Thao tác sản phẩm không hợp lệ.');
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Không thể lưu sản phẩm: ' . $exception->getMessage());
        $error = 'Không thể lưu sản phẩm. Vui lòng kiểm tra mã vạch, danh mục và nhà cung cấp.';
    } catch (Throwable $exception) {
        error_log('Lỗi quản lý sản phẩm: ' . $exception->getMessage());
        $error = 'Đã xảy ra lỗi khi cập nhật sản phẩm.';
    }
}

if ($isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $existingProduct = $model->getSanPham($productId);
    if (!$existingProduct) {
        http_response_code(404);
        exit('Không tìm thấy sản phẩm.');
    }
    $product = array_merge($product, $existingProduct);
}

$messages = [
    'created' => 'Đã thêm sản phẩm.',
    'updated' => 'Đã cập nhật sản phẩm.'
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';

if ($action === 'add' || $action === 'edit' || ($action === 'save' && ($error !== '' || $isEdit))) {
    $danhMuc = $model->getDanhMuc();
    $nhaCungCap = $model->getNhaCungCap();
    require_once __DIR__ . '/../../views/admin/them_san_pham.php';
    exit();
}

$keyword = trim($_GET['q'] ?? '');
$productList = $model->getDanhSachSanPham($keyword);
require_once __DIR__ . '/../../views/admin/quan_ly_san_pham.php';
