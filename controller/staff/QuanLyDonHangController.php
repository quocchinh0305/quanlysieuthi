<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/staff/QuanLyDonHangModel.php";

if (empty($_SESSION['user_id']) || !in_array($_SESSION['user_role'] ?? '', ['admin', 'staff'], true)) {
    http_response_code(403);
    exit('Bạn không có quyền quản lý đơn hàng.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/../../models/DiemTichLuyModel.php";

class QuanLyDonHangController {
    private $conn;
    private $donHangModel;

    public function __construct($db) {
        $this->conn = $db;
        $this->donHangModel = new QuanLyDonHangModel($db);
    }

    public function xuLyYeuCau() {
        $hanh_dong = isset($_GET['hanh_dong']) ? $_GET['hanh_dong'] : 'danh_sach';
        $id = trim($_POST['id'] ?? $_GET['id'] ?? '');

        switch ($hanh_dong) {
            case 'duyet':
                $this->duyetDon($id);
                break;
            case 'huy':
                $this->huyDon($id);
                break;
            case 'cap_nhat_thanh_toan':
                $this->capNhatThanhToan();
                break;
            case 'xac_nhan_hoan_tien':
                $this->xacNhanHoanTien();
                break;
            case 'cap_nhat_trang_thai':
                $this->capNhatTrangThaiDonHang();
                break;
            default:
                $this->danhSach();
                break;
        }
    }

    public function danhSach() {
        $tu_khoa_don = trim($_GET['tu_khoa'] ?? '');
        $trang_thai_loc = trim($_GET['trang_thai'] ?? '');
        $danh_sach_don = $this->donHangModel->getDonChoXacNhan($tu_khoa_don, $trang_thai_loc);
        $danh_sach_chi_tiet_don = [];
        $ket_qua_chi_tiet = $this->donHangModel->getSanPhamCacDonDangHienThi();
        while ($chi_tiet = $ket_qua_chi_tiet->fetch_assoc()) {
            $danh_sach_chi_tiet_don[$chi_tiet['id_donhang']][] = $chi_tiet;
        }
        $csrfToken = $_SESSION['csrf_token'];
        $notice = $_SESSION['order_notice'] ?? '';
        $error = $_SESSION['order_error'] ?? '';
        unset($_SESSION['order_notice'], $_SESSION['order_error']);
        require_once __DIR__ . "/../../views/staff/quan_ly_don_hang.php";
    }

    public function duyetDon($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->validateCsrfToken();

        $taiKhoanThuNgan = $_SESSION['user_role'] === 'admin' ? null : $_SESSION['user_id'];
        $thuNgan = $this->donHangModel->timThuNganDuyetDon($taiKhoanThuNgan);
        if (!$thuNgan) {
            $_SESSION['order_error'] = 'Không tìm thấy thu ngân đang hoạt động để phụ trách đơn.';
            header("Location: QuanLyDonHangController.php");
            exit();
        }
        $id_nhan_vien = $thuNgan['id'];

        $this->conn->begin_transaction();

        try {
            if (!$this->donHangModel->getDonChoDuyetForUpdate($id)) {
                throw new RuntimeException('Đơn hàng không còn ở trạng thái chờ xác nhận.');
            }

            $result_items = $this->donHangModel->getSanPhamTrongDonHang($id);

            while ($row_item = $result_items->fetch_assoc()) {
                $id_sp = $row_item['id_sp'];
                $sl_mua = $row_item['soluong'];

                $this->donHangModel->truTonKho($sl_mua, $id_sp);
            }

            if (!$this->donHangModel->xacNhanDonHang($id_nhan_vien, $id)) {
                throw new RuntimeException('Không thể cập nhật trạng thái đơn hàng.');
            }

            $this->donHangModel->ghiNhatKy(
                $_SESSION['user_id'] ?? '',
                'duyet_don',
                'donhang',
                $id,
                'Nhân viên duyệt đơn và trừ tồn kho.'
            );
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            $_SESSION['order_error'] = 'Không thể duyệt đơn hàng: ' . $e->getMessage();
            header("Location: QuanLyDonHangController.php");
            exit();
        }

        $_SESSION['order_notice'] = 'Đã duyệt đơn hàng.';
        header("Location: QuanLyDonHangController.php");
        exit();
    }

    public function huyDon($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }

        $this->validateCsrfToken();

        $reason = trim($_POST['lydo_huy'] ?? '');
        if ($reason === '' || mb_strlen($reason, 'UTF-8') > 500) {
            $_SESSION['order_error'] = 'Vui lòng nhập lý do hủy đơn (tối đa 500 ký tự).';
            header("Location: QuanLyDonHangController.php");
            exit();
        }

        $this->conn->begin_transaction();
        try {
            $donHang = $this->donHangModel->layTrangThaiDonDeHuy($id);
            if (!$donHang) {
                throw new RuntimeException('Không tìm thấy đơn hàng.');
            }

            if ($donHang['trangthai_donhang'] === 'choxacnhan') {
                if (!$this->donHangModel->huyDonHang($id, $reason)) {
                    throw new RuntimeException('Không thể hủy đơn này. Đơn có thể đã được xử lý trước đó.');
                }
            } elseif (in_array($donHang['trangthai_donhang'], ['daxacnhan', 'danggiao'], true)) {
                $this->donHangModel->hoanTonKhoKhiHuyDon($id);
                if (!$this->donHangModel->huyDonDaDuocDuyet($id, $reason)) {
                    throw new RuntimeException('Không thể hủy đơn này. Đơn có thể đã được xử lý trước đó.');
                }
            } else {
                throw new RuntimeException('Chỉ có thể hủy đơn đang chờ xác nhận, đã xác nhận hoặc đang giao.');
            }

            $this->donHangModel->ghiNhatKy(
                $_SESSION['user_id'] ?? '',
                'huy_don',
                'donhang',
                $id,
                $reason
            );
            $this->conn->commit();
            $_SESSION['order_notice'] = 'Đã hủy đơn và hoàn kho; lý do đã được lưu.';
        } catch (Exception $loi) {
            $this->conn->rollback();
            $_SESSION['order_error'] = 'Không thể hủy đơn: ' . $loi->getMessage();
        }

        header("Location: QuanLyDonHangController.php");
        exit();
    }

    public function capNhatThanhToan() {
        if (!in_array($_SESSION['user_role'] ?? '', ['admin', 'staff'], true)) {
            http_response_code(403);
            exit('Bạn không có quyền cập nhật thanh toán.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }

        $this->validateCsrfToken();

        $id = trim($_POST['id'] ?? '');
        $trangThai = $_POST['trangthai_thanhtoan'] ?? '';
        if ($id === '' || !in_array($trangThai, ['dathanhtoan', 'chuathanhtoan'], true)) {
            http_response_code(400);
            exit('Thông tin trạng thái thanh toán không hợp lệ.');
        }

        $this->conn->begin_transaction();
        try {
            $daThayDoi = $this->donHangModel->capNhatTrangThaiThanhToan($id, $trangThai);
            if ($daThayDoi && $trangThai === 'dathanhtoan') {
                (new DiemTichLuyModel($this->conn))->congDiemChoDonHoanTat($id);
            }
            $this->conn->commit();
        } catch (Throwable $loi) {
            $this->conn->rollback();
            error_log($loi->getMessage());
            $_SESSION['order_error'] = 'Không thể cập nhật trạng thái thanh toán. Vui lòng thử lại.';
        }
        header("Location: QuanLyDonHangController.php");
        exit();
    }

    public function xacNhanHoanTien() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->validateCsrfToken();
        $id = trim($_POST['id'] ?? '');
        if ($id === '' || !$this->donHangModel->xacNhanHoanTien($id)) {
            $_SESSION['order_error'] = 'Không thể cập nhật trạng thái hoàn tiền.';
        } else {
            $_SESSION['order_notice'] = 'Đã ghi nhận đơn này đã được hoàn tiền.';
        }
        header("Location: QuanLyDonHangController.php");
        exit();
    }

    public function capNhatTrangThaiDonHang() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        $this->validateCsrfToken();

        $id = trim($_POST['id'] ?? '');
        $trangThai = $_POST['trangthai_donhang'] ?? '';
        $labels = [
            'danggiao' => 'đang giao',
            'dagiao' => 'đã giao và hoàn thành'
        ];
        if ($id === '' || !isset($labels[$trangThai])) {
            http_response_code(400);
            exit('Thông tin trạng thái đơn hàng không hợp lệ.');
        }

        $this->conn->begin_transaction();
        try {
            $daThayDoi = $this->donHangModel->capNhatTrangThaiDonHang($id, $trangThai);
            if ($daThayDoi && $trangThai === 'dagiao') {
                (new DiemTichLuyModel($this->conn))->congDiemChoDonHoanTat($id);
            }
            $this->conn->commit();

            if ($daThayDoi) {
                $_SESSION['order_notice'] = 'Đã cập nhật đơn hàng sang trạng thái ' . $labels[$trangThai] . '.';
            } else {
                $_SESSION['order_error'] = 'Không thể cập nhật đơn hàng. Vui lòng tải lại trang để kiểm tra trạng thái hiện tại.';
            }
        } catch (Throwable $loi) {
            $this->conn->rollback();
            error_log($loi->getMessage());
            $_SESSION['order_error'] = 'Không thể cập nhật đơn hàng. Vui lòng thử lại.';
        }
        header("Location: QuanLyDonHangController.php");
        exit();
    }

    private function validateCsrfToken() {
        $submittedToken = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }
    }
}

$quan_ly = new QuanLyDonHangController($conn);
$quan_ly->xuLyYeuCau();
?>
