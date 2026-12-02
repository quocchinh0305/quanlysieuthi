<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/SanPhamModel.php';

kiemTraQuyenQuanTri();

class SanPhamController {
    private $moHinhSanPham;
    private $maCSRF;
    private $hanhDong;
    private $maSanPham;
    private $sanPham;
    private $thongBao = '';
    private $loi = '';

    public function __construct($ketNoi) {
        $this->moHinhSanPham = new SanPhamModel($ketNoi);
        $this->maCSRF = layMaCSRFQuanTri();
        $this->hanhDong = $_GET['hanh_dong'] ?? 'danh_sach';
        $this->maSanPham = trim($_GET['id'] ?? '');
        $this->sanPham = [
            'id_danhmuc' => '',
            'id_nhacungcap' => '',
            'mavach' => '',
            'tensp' => '',
            'giasp' => '',
            'donvi' => 'Hộp',
            'image' => '',
            'mota' => ''
        ];
    }

    public function xuLyYeuCau() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            xacThucMaCSRFQuanTri();
            $this->hanhDong = $_POST['hanh_dong'] ?? '';
            $this->maSanPham = trim($_POST['id'] ?? '');

            try {
                if ($this->hanhDong === 'xoa') {
                    $this->xoaSanPham();
                    $this->hienThiDanhSach();
                    return;
                }

                if (in_array($this->hanhDong, ['ngung_kinh_doanh', 'tiep_tuc_kinh_doanh'], true)) {
                    $this->capNhatTrangThaiKinhDoanh();
                    $this->hienThiDanhSach();
                    return;
                }

                if ($this->hanhDong !== 'luu') {
                    http_response_code(400);
                    exit('Thao tác sản phẩm không hợp lệ.');
                }

                $this->luuSanPham();
            } catch (mysqli_sql_exception $ngoaiLe) {
                error_log('Không thể lưu sản phẩm: ' . $ngoaiLe->getMessage());
                $this->loi = 'Không thể lưu sản phẩm. Vui lòng kiểm tra mã vạch, danh mục và nhà cung cấp.';
            } catch (Throwable $ngoaiLe) {
                error_log('Lỗi quản lý sản phẩm: ' . $ngoaiLe->getMessage());
                $this->loi = 'Đã xảy ra lỗi khi cập nhật sản phẩm.';
            }
        }

        $danhSachThongBao = [
            'da_them' => 'Đã thêm sản phẩm.',
            'da_cap_nhat' => 'Đã cập nhật sản phẩm.',
            'da_xoa' => 'Đã xóa sản phẩm.',
            'da_ngung_kinh_doanh' => 'Đã ngừng kinh doanh sản phẩm.',
            'da_tiep_tuc_kinh_doanh' => 'Đã mở bán lại sản phẩm.'
        ];
        $this->thongBao = $danhSachThongBao[$_GET['msg'] ?? ''] ?? '';

        $dangChinhSua = $this->hanhDong === 'sua'
            || ($this->hanhDong === 'luu' && $this->maSanPham !== '');
        if ($dangChinhSua && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $sanPhamHienTai = $this->moHinhSanPham->laySanPham($this->maSanPham);
            if (!$sanPhamHienTai) {
                http_response_code(404);
                exit('Không tìm thấy sản phẩm.');
            }
            $this->sanPham = array_merge($this->sanPham, $sanPhamHienTai);
        }

        if (
            $this->hanhDong === 'them'
            || $this->hanhDong === 'sua'
            || ($this->hanhDong === 'luu' && ($this->loi !== '' || $dangChinhSua))
        ) {
            $this->hienThiForm($dangChinhSua);
            return;
        }

        $this->hienThiDanhSach();
    }

    private function capNhatTrangThaiKinhDoanh() {
        $dangMoBanLai = $this->hanhDong === 'tiep_tuc_kinh_doanh';
        $trangThai = $dangMoBanLai ? 'dangban' : 'ngungban';
        if ($this->maSanPham === '') {
            $this->loi = 'Thiếu mã sản phẩm cần cập nhật.';
            return;
        }

        try {
            if (!$this->moHinhSanPham->capNhatTrangThaiKinhDoanh($this->maSanPham, $trangThai)) {
                $this->loi = 'Không tìm thấy sản phẩm cần cập nhật.';
                return;
            }
        } catch (mysqli_sql_exception $ngoaiLe) {
            error_log('Không thể cập nhật trạng thái kinh doanh: ' . $ngoaiLe->getMessage());
            $this->loi = 'Không thể cập nhật trạng thái kinh doanh. Vui lòng thử lại.';
            return;
        }

        $thongBao = $dangMoBanLai ? 'da_tiep_tuc_kinh_doanh' : 'da_ngung_kinh_doanh';
        header('Location: SanPhamController.php?hanh_dong=danh_sach&msg=' . $thongBao, true, 303);
        exit();
    }

    private function xoaSanPham() {
        if ($this->maSanPham === '') {
            $this->loi = 'Thiếu mã sản phẩm cần xóa.';
            return;
        }

        try {
            if (!$this->moHinhSanPham->xoaSanPham($this->maSanPham)) {
                $this->loi = 'Sản phẩm đã bị xóa hoặc đang có dữ liệu kho, phiếu nhập hay đơn hàng.';
                return;
            }
        } catch (mysqli_sql_exception $ngoaiLe) {
            error_log('Không thể xóa sản phẩm: ' . $ngoaiLe->getMessage());
            $this->loi = 'Không thể xóa sản phẩm. Vui lòng thử lại.';
            return;
        }

        header('Location: SanPhamController.php?hanh_dong=danh_sach&msg=da_xoa', true, 303);
        exit();
    }

    private function luuSanPham() {
        $this->sanPham = [
            'id_danhmuc' => trim($_POST['id_danhmuc'] ?? ''),
            'id_nhacungcap' => trim($_POST['id_nhacungcap'] ?? ''),
            'mavach' => trim($_POST['mavach'] ?? ''),
            'tensp' => trim($_POST['tensp'] ?? ''),
            'giasp' => trim($_POST['giasp'] ?? ''),
            'donvi' => trim($_POST['donvi'] ?? ''),
            'image' => trim($_POST['image'] ?? ''),
            'mota' => trim($_POST['mota'] ?? '')
        ];
        $dangChinhSua = $this->maSanPham !== '';

        if (
            $this->sanPham['id_danhmuc'] === '' || $this->sanPham['id_nhacungcap'] === ''
            || $this->sanPham['mavach'] === '' || $this->sanPham['tensp'] === ''
            || strlen($this->sanPham['tensp']) > 200 || strlen($this->sanPham['mavach']) > 50
            || $this->sanPham['donvi'] === '' || strlen($this->sanPham['donvi']) > 30
            || !is_numeric($this->sanPham['giasp']) || (float) $this->sanPham['giasp'] < 0
            || strlen($this->sanPham['image']) > 255
        ) {
            $this->loi = 'Vui lòng nhập thông tin hợp lệ; giá bán phải là số không âm.';
            return;
        }

        if ($this->moHinhSanPham->maVachTonTai($this->sanPham['mavach'], $this->maSanPham)) {
            $this->loi = 'Mã vạch này đã được sử dụng cho sản phẩm khác.';
            return;
        }

        if ($dangChinhSua && !$this->moHinhSanPham->laySanPham($this->maSanPham)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm cần cập nhật.');
        }

        $this->sanPham['giasp'] = (float) $this->sanPham['giasp'];
        if ($dangChinhSua) {
            $this->moHinhSanPham->capNhatSanPham($this->maSanPham, $this->sanPham);
            header('Location: SanPhamController.php?hanh_dong=danh_sach&msg=da_cap_nhat');
        } else {
            $this->moHinhSanPham->taoSanPham($this->sanPham);
            header('Location: SanPhamController.php?hanh_dong=danh_sach&msg=da_them');
        }
        exit();
    }

    private function hienThiForm($dangChinhSua) {
        $maCSRF = $this->maCSRF;
        $maSanPham = $this->maSanPham;
        $sanPham = $this->sanPham;
        $loi = $this->loi;
        $thongBao = $this->thongBao;
        $danhSachDanhMuc = $this->moHinhSanPham->layDanhSachDanhMuc();
        $danhSachNhaCungCap = $this->moHinhSanPham->layDanhSachNhaCungCap();

        require_once __DIR__ . '/../../views/admin/them_san_pham.php';
    }

    private function hienThiDanhSach() {
        $maCSRF = $this->maCSRF;
        $tuKhoa = trim($_GET['q'] ?? '');
        $danhSachSanPham = $this->moHinhSanPham->layDanhSachSanPham($tuKhoa);
        $thongBao = $this->thongBao;
        $loi = $this->loi;

        require_once __DIR__ . '/../../views/admin/quan_ly_san_pham.php';
    }
}

$controller = new SanPhamController($conn);
$controller->xuLyYeuCau();
