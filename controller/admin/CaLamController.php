<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/CaLamModel.php';

kiemTraQuyenQuanTri();

class CaLamController {
    private $moHinhCaLam;
    private $maCSRF;
    private $thongBao = '';
    private $loi = '';
    private $maCaLam = '';
    private $caLam;

    public function __construct($ketNoi) {
        $this->moHinhCaLam = new CaLamModel($ketNoi);
        $this->maCSRF = layMaCSRFQuanTri();
    }

    public function xuLyYeuCau() {
        $this->maCaLam = trim($_GET['edit_shift'] ?? '');
        $this->caLam = $this->maCaLam !== '' ? ($this->moHinhCaLam->layCaLam($this->maCaLam) ?: null) : null;

        if ($this->maCaLam !== '' && !$this->caLam) {
            http_response_code(404);
            exit('Không tìm thấy ca làm.');
        }

        $danhSachThongBao = [
            'ca_da_them' => 'Đã thêm ca làm.',
            'ca_da_cap_nhat' => 'Đã cập nhật ca làm.',
            'ca_da_xoa' => 'Đã xóa ca làm.',
            'lich_da_phan' => 'Đã phân lịch cho nhân viên.',
            'lich_da_xoa' => 'Đã xóa lịch làm chưa điểm danh.'
        ];
        $this->thongBao = $danhSachThongBao[$_GET['msg'] ?? ''] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            xacThucMaCSRFQuanTri();
            $hanhDong = $_POST['hanh_dong'] ?? '';

            try {
                switch ($hanhDong) {
                    case 'luu_ca':
                        $this->luuCa();
                        break;

                    case 'xoa_ca':
                        $this->xoaCa();
                        break;

                    case 'phan_lich':
                        $this->phanLich();
                        break;

                    case 'xoa_lich':
                        $this->xoaLich();
                        break;

                    default:
                        break;
                }
            } catch (Throwable $ngoaiLe) {
                error_log('Lỗi quản lý ca làm: ' . $ngoaiLe->getMessage());
                $this->loi = 'Không thể hoàn tất thao tác ca làm. Vui lòng kiểm tra dữ liệu và thử lại.';
            }
        }

        $this->hienThi();
    }

    private function luuCa() {
        $this->maCaLam = trim($_POST['id'] ?? '');
        $tenCaLam = trim($_POST['tenca'] ?? '');
        $gioBatDau = trim($_POST['giobatdau'] ?? '');
        $gioKetThuc = trim($_POST['gioketthuc'] ?? '');
        $moTa = trim($_POST['mota'] ?? '');
        $bieuThucGio = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

        if (
            $tenCaLam === '' || strlen($tenCaLam) > 100
            || !preg_match($bieuThucGio, $gioBatDau)
            || !preg_match($bieuThucGio, $gioKetThuc)
            || $gioKetThuc <= $gioBatDau
            || strlen($moTa) > 60000
        ) {
            $this->loi = 'Tên ca hoặc giờ làm không hợp lệ. Ca phải kết thúc sau giờ bắt đầu trong cùng ngày.';
            $this->caLam = ['id' => $this->maCaLam, 'tenca' => $tenCaLam, 'giobatdau' => $gioBatDau, 'gioketthuc' => $gioKetThuc, 'mota' => $moTa];
            return;
        }

        $duLieuCaLam = ['tenca' => $tenCaLam, 'giobatdau' => $gioBatDau, 'gioketthuc' => $gioKetThuc, 'mota' => $moTa];
        if ($this->maCaLam !== '') {
            if ($this->moHinhCaLam->capNhatCaLam($this->maCaLam, $duLieuCaLam)) {
                header('Location: CaLamController.php?msg=ca_da_cap_nhat');
                exit();
            }
            $this->loi = 'Không tìm thấy ca cần cập nhật.';
            $this->caLam = array_merge(['id' => $this->maCaLam], $duLieuCaLam);
            return;
        }

        $this->moHinhCaLam->taoCaLam($duLieuCaLam);
        header('Location: CaLamController.php?msg=ca_da_them');
        exit();
    }

    private function xoaCa() {
        $maCaLam = trim($_POST['id'] ?? '');
        if ($this->moHinhCaLam->xoaCaLam($maCaLam)) {
            header('Location: CaLamController.php?msg=ca_da_xoa');
            exit();
        }

        $this->loi = 'Không thể xóa ca đã được dùng trong lịch làm. Hãy giữ ca để bảo toàn lịch sử.';
    }

    private function phanLich() {
        $maNhanVien = trim($_POST['id_nhanvien'] ?? '');
        $maCaLamDangPhan = trim($_POST['id_ca'] ?? '');
        $ngayLamViec = trim($_POST['ngaylam'] ?? '');
        $ngayDaChuyenDoi = DateTimeImmutable::createFromFormat('!Y-m-d', $ngayLamViec);

        if (!$ngayDaChuyenDoi || $ngayDaChuyenDoi->format('Y-m-d') !== $ngayLamViec || $ngayLamViec < date('Y-m-d')) {
            $this->loi = 'Chỉ có thể phân lịch vào ngày hôm nay hoặc ngày trong tương lai.';
            return;
        }

        $ketQuaPhanLich = $this->moHinhCaLam->taoLichLam($maNhanVien, $maCaLamDangPhan, $ngayLamViec);
        if ($ketQuaPhanLich === 'da_tao') {
            header('Location: CaLamController.php?week=' . urlencode($ngayLamViec) . '&msg=lich_da_phan');
            exit();
        }

        $this->loi = [
            'nhan_vien_khong_kha_dung' => 'Nhân viên không tồn tại hoặc không còn trạng thái đang làm.',
            'khong_tim_thay_ca' => 'Ca làm được chọn không tồn tại.',
            'lich_bi_trung' => 'Lịch bị trùng giờ với một ca khác của nhân viên trong ngày đó.'
        ][$ketQuaPhanLich] ?? 'Không thể phân lịch làm việc.';
    }

    private function xoaLich() {
        $maLichLam = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        if ($maLichLam && $this->moHinhCaLam->xoaLichLam($maLichLam)) {
            header('Location: CaLamController.php?week=' . urlencode($_POST['week'] ?? '') . '&msg=lich_da_xoa');
            exit();
        }

        $this->loi = 'Chỉ xóa được lịch từ hôm nay trở đi và chưa có kết quả điểm danh.';
    }

    private function hienThi() {
        $tuanDuocYeuCau = trim($_GET['week'] ?? date('Y-m-d'));
        $ngayTrongTuan = DateTimeImmutable::createFromFormat('!Y-m-d', $tuanDuocYeuCau);
        if (!$ngayTrongTuan || $ngayTrongTuan->format('Y-m-d') !== $tuanDuocYeuCau) {
            $ngayTrongTuan = new DateTimeImmutable('today');
        }

        $batDauTuan = $ngayTrongTuan->modify('monday this week');
        $ketThucTuan = $batDauTuan->modify('+6 days');
        $tuanTruoc = $batDauTuan->modify('-7 days');
        $tuanTiepTheo = $batDauTuan->modify('+7 days');
        $moHinhCaLam = $this->moHinhCaLam;
        $maCSRF = $this->maCSRF;
        $thongBao = $this->thongBao;
        $loi = $this->loi;
        $caLam = $this->caLam;
        $danhSachCaLam = $moHinhCaLam->layDanhSachCaLam();
        $danhSachNhanVien = $moHinhCaLam->layNhanVienDangLamViec();
        $danhSachLichLam = $moHinhCaLam->layDanhSachLichLam($batDauTuan->format('Y-m-d'), $ketThucTuan->format('Y-m-d'));

        require_once __DIR__ . '/../../views/admin/ca_lam.php';
    }
}

$controller = new CaLamController($conn);
$controller->xuLyYeuCau();
