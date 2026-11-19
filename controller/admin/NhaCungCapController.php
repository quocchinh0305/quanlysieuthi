<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/NhaCungCapModel.php';

kiemTraQuyenQuanTri();

class NhaCungCapController {
    private $moHinh;
    private $maCSRF;
    private $maNhaCungCap = '';
    private $nhaCungCap;
    private $thongBao = '';
    private $loi = '';

    public function __construct($ketNoi) {
        $this->moHinh = new NhaCungCapModel($ketNoi);
        $this->maCSRF = layMaCSRFQuanTri();
        $this->nhaCungCap = [
            'id' => '',
            'tennhacungcap' => '',
            'sodienthoai' => '',
            'diachi' => ''
        ];
    }

    public function xuLyYeuCau() {
        $this->thongBao = [
            'da_them' => 'Đã thêm nhà cung cấp.',
            'da_cap_nhat' => 'Đã cập nhật nhà cung cấp.'
        ][$_GET['msg'] ?? ''] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            xacThucMaCSRFQuanTri();
            $this->luu();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->maNhaCungCap = trim($_GET['id'] ?? '');
        }
        $dangChinhSua = $this->maNhaCungCap !== '';
        if ($dangChinhSua && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $nhaCungCapHienTai = $this->moHinh->layNhaCungCap($this->maNhaCungCap);
            if (!$nhaCungCapHienTai) {
                http_response_code(404);
                exit('Không tìm thấy nhà cung cấp.');
            }
            $this->nhaCungCap = array_merge($this->nhaCungCap, $nhaCungCapHienTai);
        }

        $this->hienThi($dangChinhSua);
    }

    private function luu() {
        $this->maNhaCungCap = trim($_POST['id'] ?? '');
        $this->nhaCungCap = [
            'id' => $this->maNhaCungCap,
            'tennhacungcap' => trim($_POST['tennhacungcap'] ?? ''),
            'sodienthoai' => trim($_POST['sodienthoai'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? '')
        ];

        if (
            $this->nhaCungCap['tennhacungcap'] === ''
            || strlen($this->nhaCungCap['tennhacungcap']) > 150
            || ($this->nhaCungCap['sodienthoai'] !== '' && !preg_match('/^\+?[0-9]{9,15}$/', $this->nhaCungCap['sodienthoai']))
            || strlen($this->nhaCungCap['diachi']) > 60000
        ) {
            $this->loi = 'Vui lòng nhập tên nhà cung cấp hợp lệ và số điện thoại gồm 9–15 chữ số.';
            return;
        }

        if ($this->moHinh->tenDaTonTai($this->nhaCungCap['tennhacungcap'], $this->maNhaCungCap)) {
            $this->loi = 'Tên nhà cung cấp này đã tồn tại.';
            return;
        }

        try {
            if ($this->maNhaCungCap !== '') {
                if (!$this->moHinh->layNhaCungCap($this->maNhaCungCap)) {
                    http_response_code(404);
                    exit('Không tìm thấy nhà cung cấp cần cập nhật.');
                }
                $this->moHinh->capNhat($this->maNhaCungCap, $this->nhaCungCap);
                header('Location: NhaCungCapController.php?msg=da_cap_nhat');
            } else {
                $this->moHinh->tao($this->nhaCungCap);
                header('Location: NhaCungCapController.php?msg=da_them');
            }
            exit();
        } catch (Throwable $ngoaiLe) {
            error_log('Lỗi quản lý nhà cung cấp: ' . $ngoaiLe->getMessage());
            $this->loi = 'Không thể lưu nhà cung cấp. Vui lòng thử lại.';
        }
    }

    private function hienThi($dangChinhSua) {
        $maCSRF = $this->maCSRF;
        $maNhaCungCap = $this->maNhaCungCap;
        $nhaCungCap = $this->nhaCungCap;
        $thongBao = $this->thongBao;
        $loi = $this->loi;
        $tuKhoa = trim($_GET['q'] ?? '');
        $danhSachNhaCungCap = $this->moHinh->layDanhSach($tuKhoa);

        require_once __DIR__ . '/../../views/admin/nha_cung_cap.php';
    }
}

$controller = new NhaCungCapController($conn);
$controller->xuLyYeuCau();
