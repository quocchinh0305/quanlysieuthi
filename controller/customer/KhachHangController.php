<?php
require_once __DIR__ . "/../../models/customer/KhachHangModel.php";

class KhachHangController {
    private $khachHangModel;

    public function __construct($dbConnection) {
        $this->khachHangModel = new KhachHangModel($dbConnection);
    }

    public function taiKhoan() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $id_khachhang = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : '';
        if (empty($id_khachhang)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        $khachhang = $this->khachHangModel->getThongTinKhachHang($id_khachhang);

        require_once __DIR__ . "/../../views/customer/tai_khoan.php";
    }

    public function updateTaiKhoan() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id_khachhang = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : '';
        if (empty($id_khachhang)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->xacThucCsrf();
            $hoten = trim($_POST['hoten'] ?? '');
            $sodienthoai = trim($_POST['sodienthoai'] ?? '');
            $diachi = trim($_POST['diachi'] ?? '');

            if ($hoten === '') {
                $_SESSION['error_msg'] = "Họ và tên không được để trống.";
            } elseif ($this->khachHangModel->capNhatThongTin($hoten, $sodienthoai, $diachi, $id_khachhang)) {
                $_SESSION['success_msg'] = "Cập nhật thông tin tài khoản thành công!";
            } else {
                $_SESSION['error_msg'] = "Cập nhật thất bại, vui lòng thử lại!";
            }

            header("Location: /quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan");
            exit();
        }

        header("Location: /quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan");
        exit();
    }

    public function doiMatKhau() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id_khachhang = $_SESSION['customer_id'] ?? '';
        $id_taikhoan = $_SESSION['user_id'] ?? '';
        if (empty($id_khachhang) || empty($id_taikhoan)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan");
            exit();
        }
        $this->xacThucCsrf();

        $matkhau_hien_tai = is_string($_POST['matkhau_hien_tai'] ?? null) ? $_POST['matkhau_hien_tai'] : '';
        $matkhau_moi = is_string($_POST['matkhau_moi'] ?? null) ? $_POST['matkhau_moi'] : '';
        $xac_nhan_matkhau = is_string($_POST['xac_nhan_matkhau'] ?? null) ? $_POST['xac_nhan_matkhau'] : '';

        if ($matkhau_hien_tai === '' || $matkhau_moi === '' || $xac_nhan_matkhau === '') {
            $_SESSION['error_msg'] = "Vui lòng nhập đầy đủ các trường mật khẩu.";
        } elseif (strlen($matkhau_moi) < 8) {
            $_SESSION['error_msg'] = "Mật khẩu mới phải có ít nhất 8 ký tự.";
        } elseif ($matkhau_moi !== $xac_nhan_matkhau) {
            $_SESSION['error_msg'] = "Mật khẩu xác nhận không khớp.";
        } elseif (!$this->khachHangModel->doiMatKhau(
            $id_khachhang,
            $id_taikhoan,
            $matkhau_hien_tai,
            $matkhau_moi
        )) {
            $_SESSION['error_msg'] = "Mật khẩu hiện tại không chính xác hoặc không thể cập nhật tài khoản.";
        } else {
            $_SESSION['success_msg'] = "Đổi mật khẩu thành công.";
        }

        header("Location: /quanlysieuthi/controller/customer/KhachHangController.php?action=taiKhoan");
        exit();
    }

    public function deleteTaiKhoan() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id_khachhang = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : '';
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

        if (empty($id_khachhang) || empty($user_id)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->xacThucCsrf();
        $this->khachHangModel->xoaTaiKhoanKhachHang($id_khachhang, $user_id);

        session_unset();
        session_destroy();
        header("Location: /quanlysieuthi/views/auth/login.php");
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

require_once __DIR__ . "/../../config/database.php"; 

$controller = new KhachHangController($conn);
$action = isset($_GET['action']) ? $_GET['action'] : 'taiKhoan';

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    $controller->taiKhoan();
}