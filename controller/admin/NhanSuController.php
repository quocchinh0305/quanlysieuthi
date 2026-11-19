<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/NhanSuModel.php';

kiemTraQuyenQuanTri();

class NhanSuController {
    private $moHinhNhanSu;
    private $maCSRF;
    private $hanhDong;
    private $maNhanVien;
    private $nhanVien;
    private $thongBao = '';
    private $loi = '';

    public function __construct($ketNoi) {
        $this->moHinhNhanSu = new NhanSuModel($ketNoi);
        $this->maCSRF = layMaCSRFQuanTri();
        $this->hanhDong = $_GET['hanh_dong'] ?? 'danh_sach';
        $this->maNhanVien = trim($_GET['id'] ?? '');
        $this->nhanVien = [
            'id' => '',
            'hoten' => '',
            'sodienthoai' => '',
            'cccd' => '',
            'diachi' => '',
            'ngaysinh' => '',
            'gioitinh' => 'nam',
            'chucvu' => '',
            'luong_coban' => '0',
            'ngayvaolam' => date('Y-m-d'),
            'trangthai' => 'danglam',
            'email' => '',
            'role' => 'staff',
            'matkhau' => ''
        ];
    }

    public function xuLyYeuCau() {
        $danhSachThongBao = [
            'da_tao' => 'Đã tạo tài khoản và hồ sơ nhân viên.',
            'da_cap_nhat' => 'Đã cập nhật thông tin nhân viên.',
            'da_ngung_cong_tac' => 'Đã ngừng tài khoản nhân viên và lưu giữ lịch sử.'
        ];
        $this->thongBao = $danhSachThongBao[$_GET['msg'] ?? ''] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            xacThucMaCSRFQuanTri();
            $this->maNhanVien = trim($_POST['id'] ?? $this->maNhanVien);

            try {
                switch ($this->hanhDong) {
                    case 'luu':
                        $this->luuNhanVien();
                        break;

                    case 'ngung_cong_tac':
                        $this->ngungCongTac();
                        break;

                    default:
                        http_response_code(400);
                        exit('Thao tác nhân sự không hợp lệ.');
                }
            } catch (mysqli_sql_exception $ngoaiLe) {
                error_log('Lỗi cơ sở dữ liệu khi quản lý nhân viên: ' . $ngoaiLe->getMessage());
                $this->loi = $this->hanhDong === 'luu'
                    ? 'Không thể lưu thông tin. Email hoặc CCCD có thể đã được sử dụng.'
                    : 'Không thể cập nhật trạng thái nhân viên.';
            } catch (Throwable $ngoaiLe) {
                error_log('Lỗi quản lý nhân viên: ' . $ngoaiLe->getMessage());
                $this->loi = $this->hanhDong === 'luu'
                    ? 'Đã xảy ra lỗi khi lưu thông tin nhân viên.'
                    : 'Không thể cập nhật trạng thái nhân viên.';
            }
        }

        $dangChinhSua = $this->hanhDong === 'sua'
            || ($this->hanhDong === 'luu' && $this->maNhanVien !== '');
        if ($dangChinhSua && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $nhanVienHienTai = $this->moHinhNhanSu->layNhanVien($this->maNhanVien);
            if (!$nhanVienHienTai) {
                http_response_code(404);
                exit('Không tìm thấy nhân viên.');
            }
            $this->nhanVien = array_merge($this->nhanVien, $nhanVienHienTai);
        }

        $this->hienThi($dangChinhSua);
    }

    private function luuNhanVien() {
        $this->nhanVien = [
            'id' => $this->maNhanVien,
            'hoten' => trim($_POST['hoten'] ?? ''),
            'sodienthoai' => trim($_POST['sodienthoai'] ?? ''),
            'cccd' => trim($_POST['cccd'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? ''),
            'ngaysinh' => trim($_POST['ngaysinh'] ?? ''),
            'gioitinh' => $_POST['gioitinh'] ?? '',
            'chucvu' => trim($_POST['chucvu'] ?? ''),
            'luong_coban' => trim($_POST['luong_coban'] ?? ''),
            'ngayvaolam' => trim($_POST['ngayvaolam'] ?? ''),
            'trangthai' => $_POST['trangthai'] ?? '',
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? '',
            'matkhau' => $_POST['matkhau'] ?? ''
        ];
        $dangChinhSua = $this->maNhanVien !== '';
        $vaiTroHopLe = in_array($this->nhanVien['role'], ['staff', 'storekeeper'], true);
        $trangThaiHopLe = in_array($this->nhanVien['trangthai'], ['danglam', 'tamnghi', 'danghiviec'], true);
        $gioiTinhHopLe = in_array($this->nhanVien['gioitinh'], ['nam', 'nu', 'khac'], true);

        if (
            $this->nhanVien['hoten'] === '' || !filter_var($this->nhanVien['email'], FILTER_VALIDATE_EMAIL)
            || !preg_match('/^\+?[0-9]{9,15}$/', $this->nhanVien['sodienthoai'])
            || !preg_match('/^[0-9]{9,12}$/', $this->nhanVien['cccd'])
            || !$vaiTroHopLe || !$trangThaiHopLe || !$gioiTinhHopLe
            || $this->nhanVien['chucvu'] === '' || strlen($this->nhanVien['chucvu']) > 100
            || !is_numeric($this->nhanVien['luong_coban']) || (float) $this->nhanVien['luong_coban'] < 0
            || !$this->ngayHopLe($this->nhanVien['ngaysinh'], true)
            || !$this->ngayHopLe($this->nhanVien['ngayvaolam'])
            || ($this->nhanVien['ngaysinh'] !== '' && $this->nhanVien['ngaysinh'] > date('Y-m-d'))
            || $this->nhanVien['ngayvaolam'] > date('Y-m-d')
            || (!$dangChinhSua && strlen($this->nhanVien['matkhau']) < 8)
            || ($this->nhanVien['matkhau'] !== '' && strlen($this->nhanVien['matkhau']) < 8)
        ) {
            $this->loi = 'Vui lòng kiểm tra các trường bắt buộc, định dạng email/điện thoại/CCCD, ngày tháng và mật khẩu (ít nhất 8 ký tự).';
            return;
        }

        $nhanVienHienTai = $dangChinhSua ? $this->moHinhNhanSu->layNhanVien($this->maNhanVien) : null;
        if ($dangChinhSua && !$nhanVienHienTai) {
            $this->loi = 'Không tìm thấy nhân viên cần cập nhật.';
            return;
        }

        $maTaiKhoanNgoaiTru = $nhanVienHienTai['id_taikhoan'] ?? '';
        if ($this->moHinhNhanSu->emailTonTai($this->nhanVien['email'], $maTaiKhoanNgoaiTru)) {
            $this->loi = 'Email này đã được tài khoản khác sử dụng.';
            return;
        }
        if ($this->moHinhNhanSu->soCCCDTonTai($this->nhanVien['cccd'], $this->maNhanVien)) {
            $this->loi = 'Số CCCD này đã được sử dụng.';
            return;
        }

        $this->nhanVien['luong_coban'] = (float) $this->nhanVien['luong_coban'];
        if ($dangChinhSua) {
            if (!$this->moHinhNhanSu->capNhatNhanVien($this->maNhanVien, $this->nhanVien)) {
                $this->loi = 'Không tìm thấy nhân viên cần cập nhật.';
                return;
            }
            header('Location: NhanSuController.php?msg=da_cap_nhat');
        } else {
            $this->moHinhNhanSu->taoNhanVien($this->nhanVien);
            header('Location: NhanSuController.php?msg=da_tao');
        }
        exit();
    }

    private function ngayHopLe($giaTriNgay, $choPhepTrong = false) {
        if ($choPhepTrong && $giaTriNgay === '') {
            return true;
        }
        $ngayDaChuyenDoi = DateTimeImmutable::createFromFormat('!Y-m-d', $giaTriNgay);
        return $ngayDaChuyenDoi && $ngayDaChuyenDoi->format('Y-m-d') === $giaTriNgay;
    }

    private function ngungCongTac() {
        if ($this->moHinhNhanSu->ketThucCongTacNhanVien($this->maNhanVien)) {
            header('Location: NhanSuController.php?msg=da_ngung_cong_tac');
            exit();
        }
        $this->loi = 'Không tìm thấy nhân viên để ngừng tài khoản.';
    }

    private function hienThi($dangChinhSua) {
        $maCSRF = $this->maCSRF;
        $maNhanVien = $this->maNhanVien;
        $nhanVien = $this->nhanVien;
        $thongBao = $this->thongBao;
        $loi = $this->loi;
        $tuKhoa = trim($_GET['q'] ?? '');
        $danhSachNhanVien = $this->moHinhNhanSu->layDanhSachNhanVien($tuKhoa);

        require_once __DIR__ . '/../../views/admin/nhan_su.php';
    }
}

$controller = new NhanSuController($conn);
$controller->xuLyYeuCau();
