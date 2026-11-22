<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/KhachHangModel.php';
require_once __DIR__ . '/../../models/admin/KhuyenMaiModel.php';

kiemTraQuyenQuanTri();

class KhachHangController {
    private $moHinh;
    private $cauHinhThanhVien;
    private $maCSRF;
    private $hanhDong;
    private $maKhachHang;
    private $khachHang;
    private $thongBao = '';
    private $loi = '';

    public function __construct($ketNoi) {
        $this->moHinh = new KhachHangModel($ketNoi);
        $this->cauHinhThanhVien = (new KhuyenMaiModel($ketNoi))->layCauHinhThanhVien()->fetch_all(MYSQLI_ASSOC);
        $this->maCSRF = layMaCSRFQuanTri();
        $this->hanhDong = $_GET['hanh_dong'] ?? 'danh_sach';
        $this->maKhachHang = trim($_GET['id'] ?? '');
        $this->khachHang = [
            'id' => '', 'id_taikhoan' => '', 'hoten' => '', 'email' => '',
            'sodienthoai' => '', 'diachi' => '', 'ngaysinh' => '',
            'gioitinh' => 'khac', 'diemtichluy' => '0',
            'hangthanhvien' => 'Dong', 'trangthai_taikhoan' => 'hoatdong',
            'matkhau' => ''
        ];
    }

    public function xuLyYeuCau() {
        $this->thongBao = [
            'da_tao' => 'Đã thêm khách hàng.',
            'da_cap_nhat' => 'Đã cập nhật khách hàng.',
            'da_khoa' => 'Đã khóa tài khoản khách hàng.',
            'da_mo_khoa' => 'Đã mở khóa tài khoản khách hàng.'
        ][$_GET['msg'] ?? ''] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            xacThucMaCSRFQuanTri();
            $this->maKhachHang = trim($_POST['id'] ?? $this->maKhachHang);
            try {
                switch ($this->hanhDong) {
                    case 'luu':
                        $this->luu();
                        break;
                    case 'doi_trang_thai':
                        $this->doiTrangThai();
                        break;
                    default:
                        http_response_code(400);
                        exit('Thao tác khách hàng không hợp lệ.');
                }
            } catch (mysqli_sql_exception $ngoaiLe) {
                error_log('Lỗi cơ sở dữ liệu khi quản lý khách hàng: ' . $ngoaiLe->getMessage());
                $this->loi = 'Không thể lưu khách hàng. Email có thể đã được tài khoản khác sử dụng.';
            } catch (Throwable $ngoaiLe) {
                error_log('Lỗi quản lý khách hàng: ' . $ngoaiLe->getMessage());
                $this->loi = 'Đã xảy ra lỗi khi xử lý khách hàng.';
            }
        }

        $dangChinhSua = $this->hanhDong === 'sua'
            || ($this->hanhDong === 'luu' && $this->maKhachHang !== '');
        if ($dangChinhSua && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $khachHangHienTai = $this->moHinh->layKhachHang($this->maKhachHang);
            if (!$khachHangHienTai) {
                http_response_code(404);
                exit('Không tìm thấy khách hàng.');
            }
            $this->khachHang = array_merge($this->khachHang, $khachHangHienTai);
        }

        $this->hienThi($dangChinhSua);
    }

    private function luu() {
        $this->khachHang = [
            'id' => $this->maKhachHang,
            'hoten' => trim($_POST['hoten'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'sodienthoai' => trim($_POST['sodienthoai'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? ''),
            'ngaysinh' => trim($_POST['ngaysinh'] ?? ''),
            'gioitinh' => $_POST['gioitinh'] ?? '',
            'diemtichluy' => trim($_POST['diemtichluy'] ?? ''),
            'hangthanhvien' => $_POST['hangthanhvien'] ?? '',
            'matkhau' => $_POST['matkhau'] ?? ''
        ];
        $dangChinhSua = $this->maKhachHang !== '';
        $gioiTinhHopLe = in_array($this->khachHang['gioitinh'], ['nam', 'nu', 'khac'], true);
        $hangHopLe = in_array($this->khachHang['hangthanhvien'], ['Dong', 'Bac', 'Vang', 'KimCuong'], true);

        if (
            $this->khachHang['hoten'] === ''
            || !filter_var($this->khachHang['email'], FILTER_VALIDATE_EMAIL)
            || !preg_match('/^\+?[0-9]{9,15}$/', $this->khachHang['sodienthoai'])
            || !$gioiTinhHopLe || !$hangHopLe
            || !preg_match('/^\d+$/', $this->khachHang['diemtichluy'])
            || (int) $this->khachHang['diemtichluy'] > 2147483647
            || ($this->khachHang['ngaysinh'] !== '' && !$this->ngayHopLe($this->khachHang['ngaysinh']))
            || (!$dangChinhSua && strlen($this->khachHang['matkhau']) < 8)
            || ($this->khachHang['matkhau'] !== '' && strlen($this->khachHang['matkhau']) < 8)
        ) {
            $this->loi = 'Vui lòng nhập họ tên, email hợp lệ, số điện thoại 9–15 chữ số, hạng thành viên và mật khẩu tối thiểu 8 ký tự.';
            return;
        }

        $khachHangHienTai = $dangChinhSua ? $this->moHinh->layKhachHang($this->maKhachHang) : null;
        if ($dangChinhSua && !$khachHangHienTai) {
            $this->loi = 'Không tìm thấy khách hàng cần cập nhật.';
            return;
        }
        if ($this->moHinh->emailTonTai($this->khachHang['email'], $khachHangHienTai['id_taikhoan'] ?? '')) {
            $this->loi = 'Email này đã được tài khoản khác sử dụng.';
            return;
        }

        $this->dongBoDiemVaHang($_POST['cap_nhat_theo'] ?? '', $khachHangHienTai);
        if ($dangChinhSua) {
            $this->moHinh->capNhat($this->maKhachHang, $this->khachHang);
            header('Location: KhachHangController.php?msg=da_cap_nhat');
        } else {
            $this->moHinh->tao($this->khachHang);
            header('Location: KhachHangController.php?msg=da_tao');
        }
        exit();
    }

    private function dongBoDiemVaHang($capNhatTheo, $khachHangHienTai) {
        $diem = (int) $this->khachHang['diemtichluy'];
        $hang = $this->khachHang['hangthanhvien'];
        $diemCu = (int) ($khachHangHienTai['diemtichluy'] ?? 0);
        $hangCu = $khachHangHienTai['hangthanhvien'] ?? 'Dong';
        $nguongTheoHang = array_column($this->cauHinhThanhVien, 'diem_nang_hang', 'hangthanhvien');

        // Nếu không có JavaScript, ưu tiên điểm khi cả hai trường cùng đổi.
        $chonHang = $capNhatTheo === 'hang'
            || ($capNhatTheo !== 'diem' && $hang !== $hangCu && $diem === $diemCu);
        if ($chonHang && isset($nguongTheoHang[$hang])) {
            $diem = (int) $nguongTheoHang[$hang];
        } elseif ($capNhatTheo === 'diem' || $diem !== $diemCu || $hang !== $hangCu) {
            $hang = 'Dong';
            foreach ($nguongTheoHang as $hangDuDieuKien => $nguong) {
                if ($diem >= (int) $nguong) {
                    $hang = $hangDuDieuKien;
                }
            }
        }

        $this->khachHang['diemtichluy'] = $diem;
        $this->khachHang['hangthanhvien'] = $hang;
    }

    private function ngayHopLe($ngay) {
        $ngayDaChuyenDoi = DateTimeImmutable::createFromFormat('!Y-m-d', $ngay);
        return $ngayDaChuyenDoi && $ngayDaChuyenDoi->format('Y-m-d') === $ngay && $ngay <= date('Y-m-d');
    }

    private function doiTrangThai() {
        $trangThaiMoi = $this->moHinh->doiTrangThaiTaiKhoan($this->maKhachHang);
        if ($trangThaiMoi === false) {
            $this->loi = 'Khách hàng này chưa có tài khoản để khóa hoặc mở khóa.';
            return;
        }
        header('Location: KhachHangController.php?msg=' . ($trangThaiMoi === 'bikhoa' ? 'da_khoa' : 'da_mo_khoa'));
        exit();
    }

    private function hienThi($dangChinhSua) {
        $maCSRF = $this->maCSRF;
        $maKhachHang = $this->maKhachHang;
        $khachHang = $this->khachHang;
        $nguongTheoHang = array_column($this->cauHinhThanhVien, 'diem_nang_hang', 'hangthanhvien');
        $thongBao = $this->thongBao;
        $loi = $this->loi;
        $tuKhoa = trim($_GET['q'] ?? '');
        $danhSachKhachHang = $this->moHinh->layDanhSach($tuKhoa);
        require_once __DIR__ . '/../../views/admin/khach_hang.php';
    }
}

$controller = new KhachHangController($conn);
$controller->xuLyYeuCau();
