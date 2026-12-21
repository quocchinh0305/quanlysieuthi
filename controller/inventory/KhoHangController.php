<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/inventory/KhoHangModel.php";

class KhoHangController {
    private $conn;
    private $khoHangModel;

    public function __construct($db) {
        $this->conn = $db;
        $this->khoHangModel = new KhoHangModel($db);
        $this->kiemTraQuyenKho();
    }

    private function kiemTraQuyenKho() {
        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
        $role = $_SESSION['user_role'] ?? '';
        
        $nv = $this->khoHangModel->getChucVuNhanVien($current_user_id);

        if ($role !== 'admin' && $role !== 'storekeeper' && (!$nv || strpos($nv['chucvu'], 'thủ kho') === false)) {
            echo "<script>alert('Bạn không có quyền truy cập phân hệ kho!'); window.location='/quanlysieuthi/controller/DiemDanhController.php';</script>";
            exit();
        }
    }

    public function xuLyYeuCau() {
        $hanh_dong = isset($_GET['hanh_dong']) ? $_GET['hanh_dong'] : 'danh_sach';

        switch ($hanh_dong) {
            case 'form_nhap':
                $this->hienThiFormNhapKho();
                break;
            case 'xu_ly_nhap':
                $this->xuLyThemPhieuNhap();
                break;
            case 'form_xuat':
                $this->hienThiFormXuatKho();
                break;
            case 'lich_su':
                $this->lichSuKho();
                break;
            case 'xu_ly_xuat':
                $this->xuLyThemPhieuXuat();
                break;
            default:
                $this->danhSachKho();
                break;
        }
    }

    public function danhSachKho() {
        $tu_khoa_kho = trim($_GET['tu_khoa'] ?? '');
        $bo_loc_kho = in_array($_GET['bo_loc'] ?? '', ['sap_het_han', 'het_han', 'can_nhap', 'het_quay'], true)
            ? $_GET['bo_loc']
            : 'tat_ca';
        $danh_sach_kho = $this->khoHangModel->getDanhSachKho($tu_khoa_kho, $bo_loc_kho);
        $tong_quan_canh_bao = $this->khoHangModel->layTongQuanCanhBaoKho();

        require_once __DIR__ . "/../../views/inventory/quan_ly_kho.php";
    }

    public function lichSuKho() {
        $lich_su_nhap = $this->khoHangModel->getLichSuNhapKho();
        $lich_su_xuat = $this->khoHangModel->getLichSuXuatKho();

        require_once __DIR__ . "/../../views/inventory/lich_su_kho.php";
    }

    public function hienThiFormNhapKho() {
        $ds_ncc = $this->khoHangModel->getDanhSachNhaCungCap();
        $ds_sp = $this->khoHangModel->getDanhSachSanPham();
        require_once __DIR__ . "/../../views/inventory/lap_phieu_nhap.php";
    }

   public function xuLyThemPhieuNhap() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_nhacungcap = trim($_POST['id_nhacungcap'] ?? '');
        $danh_sach_sp = $_POST['id_sp'] ?? [];
        $danh_sach_sl = $_POST['soluongnhap'] ?? [];
        $danh_sach_gia = $_POST['gianhap'] ?? [];
        $danh_sach_hsd = $_POST['hsd'] ?? [];

        if ($id_nhacungcap === '' || !is_array($danh_sach_sp) || !is_array($danh_sach_sl)
            || !is_array($danh_sach_gia) || !is_array($danh_sach_hsd)
            || count($danh_sach_sp) === 0 || count($danh_sach_sp) !== count($danh_sach_sl)
            || count($danh_sach_sp) !== count($danh_sach_gia) || count($danh_sach_sp) !== count($danh_sach_hsd)) {
            http_response_code(400);
            exit('Thông tin phiếu nhập không hợp lệ.');
        }

        foreach ($danh_sach_sp as $id_sp) {
            if (!$this->khoHangModel->sanPhamThuocNhaCungCap((string) $id_sp, $id_nhacungcap)) {
                http_response_code(400);
                exit('Sản phẩm được chọn không thuộc nhà cung cấp đã chọn.');
            }
        }
        
        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
        $nhanVien = $this->khoHangModel->getNhanVienIdTheoTaiKhoan($current_user_id);
        $id_nhanvien = $nhanVien ? $nhanVien['id'] : 'NV01';

        $tongtien = 0;
        for ($i = 0; $i < count($danh_sach_sp); $i++) {
            $tongtien += floatval($danh_sach_sl[$i]) * floatval($danh_sach_gia[$i]);
        }
        $ghichu = "Nhập kho nhiều sản phẩm";

        $this->conn->begin_transaction();
        try {
            
            $id_phieu_nhap = $this->khoHangModel->taoPhieuNhap($id_nhacungcap, $id_nhanvien, $tongtien, $ghichu);

            
            for ($i = 0; $i < count($danh_sach_sp); $i++) {
                $id_sp = $danh_sach_sp[$i];
                $soluongnhap = intval($danh_sach_sl[$i]);
                $gianhap = floatval($danh_sach_gia[$i]);
                $hsd = $danh_sach_hsd[$i];

                if ($soluongnhap <= 0) continue;

                
                $this->khoHangModel->themChiTietPhieuNhap($id_phieu_nhap, $id_sp, $soluongnhap, $gianhap, $hsd);

                $ma_lo = 'LO' . date('Ymd') . rand(100, 999);
                $this->khoHangModel->themLoHang($ma_lo, $id_sp, $id_phieu_nhap, $gianhap, $hsd, $soluongnhap);
            }

            $this->conn->commit();
            header("Location: KhoHangController.php?msg=nhap_nhieu_thanh_cong");
            exit();
        } catch (Exception $e) {
            $this->conn->rollback();
            echo "<script>alert('Lỗi nhập kho: " . $e->getMessage() . "'); window.history.back();</script>";
            exit();
        }
    }
}

    public function hienThiFormXuatKho() {
        $ds_ncc = $this->khoHangModel->getDanhSachNhaCungCap();
        $ds_len_quay = $this->khoHangModel->getDanhSachLoTheoLoaiXuat('len_quay_ke');
        $ds_huy_hang = $this->khoHangModel->getDanhSachLoTheoLoaiXuat('xuat_huy_hsd');
        $ds_tra_ncc = $this->khoHangModel->getDanhSachLoTheoLoaiXuat('tra_nha_cung_cap');
        require_once __DIR__ . "/../../views/inventory/lap_phieu_xuat.php";
    }

   public function xuLyThemPhieuXuat() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $danh_sach_lo = $_POST['id_lo'] ?? [];
            $danh_sach_sl = $_POST['soluongxuat'] ?? [];
            $danh_sach_vi_tri = $_POST['vi_tri_xuat'] ?? [];
            $loai_xuat = $_POST['loai_xuat'] ?? '';
            $id_nhacungcap = trim($_POST['id_nhacungcap'] ?? '');
            $lydo = trim($_POST['lydo'] ?? '');
            $cacLoaiXuatHopLe = ['len_quay_ke', 'xuat_huy_hsd', 'tra_nha_cung_cap'];
            if (!is_array($danh_sach_lo) || !is_array($danh_sach_sl) || !is_array($danh_sach_vi_tri) || count($danh_sach_lo) === 0
                || count($danh_sach_lo) !== count($danh_sach_sl)
                || count($danh_sach_lo) !== count($danh_sach_vi_tri)
                || !in_array($loai_xuat, $cacLoaiXuatHopLe, true)) {
                http_response_code(400);
                exit('Loại xuất kho không hợp lệ.');
            }

            $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
            $nhanVien = $this->khoHangModel->getNhanVienIdTheoTaiKhoan($current_user_id);
            $id_nhanvien = $nhanVien ? $nhanVien['id'] : 'NV01';

            if ($loai_xuat === 'tra_nha_cung_cap' && $id_nhacungcap === '') {
                http_response_code(400);
                exit('Vui lòng chọn nhà cung cấp nhận hàng trả.');
            }

            $this->conn->begin_transaction();
            try {
               
                $id_phieu_xuat = $this->khoHangModel->taoPhieuXuat(
                    $id_nhanvien,
                    $loai_xuat,
                    $lydo,
                    $loai_xuat === 'tra_nha_cung_cap' ? $id_nhacungcap : null
                );

                for ($i = 0; $i < count($danh_sach_lo); $i++) {
                    $id_lo = intval($danh_sach_lo[$i]);
                    $soluongxuat = intval($danh_sach_sl[$i]);
                    $vi_tri_xuat = in_array($loai_xuat, ['xuat_huy_hsd', 'tra_nha_cung_cap'], true)
                        ? ($danh_sach_vi_tri[$i] ?? '')
                        : 'kho';

                    if ($soluongxuat <= 0) continue;

                    if (!in_array($vi_tri_xuat, ['kho', 'quay'], true)) {
                        throw new Exception('Vị trí xuất hàng không hợp lệ.');
                    }

                    $lo_hang = $this->khoHangModel->getSoLuongTonLo($id_lo);

                    $soLuongCoTheXuat = !$lo_hang ? 0 : (int) $lo_hang['sl_kho'];
                    if ($lo_hang && in_array($loai_xuat, ['xuat_huy_hsd', 'tra_nha_cung_cap'], true) && $vi_tri_xuat === 'quay') {
                        $soLuongCoTheXuat = (int) $lo_hang['sl_quay'];
                    }
                    if (!$lo_hang || $soLuongCoTheXuat < $soluongxuat) {
                        throw new Exception("Lô hàng ID $id_lo không đủ số lượng tại vị trí đã chọn để xuất!");
                    }

                    if ($loai_xuat === 'tra_nha_cung_cap' && $lo_hang['id_nhacungcap'] !== $id_nhacungcap) {
                        throw new Exception("Lô hàng ID $id_lo không thuộc nhà cung cấp đã chọn để trả.");
                    }

                    if ($loai_xuat === 'xuat_huy_hsd') {
                        $ngayHsd = DateTimeImmutable::createFromFormat('!Y-m-d', $lo_hang['hsd']);
                        $gioiHanHuy = new DateTimeImmutable('+7 days');
                        if (!$ngayHsd || $ngayHsd > $gioiHanHuy) {
                            throw new Exception("Lô hàng ID $id_lo không thuộc danh mục hỏng/hết hạn hoặc sắp hết hạn.");
                        }
                    }

                   
                    $this->khoHangModel->themChiTietPhieuXuat($id_phieu_xuat, $id_lo, $soluongxuat, $lydo, $vi_tri_xuat);
                    $this->khoHangModel->capNhatTonLo($soluongxuat, $id_lo, $loai_xuat === 'len_quay_ke', $vi_tri_xuat);
                }

                $this->conn->commit();
                header("Location: KhoHangController.php?msg=xuat_nhieu_thanh_cong");
                exit();
            } catch (Exception $e) {
                $this->conn->rollback();
                echo "<script>alert('Lỗi xuất kho hàng loạt: " . $e->getMessage() . "'); window.history.back();</script>";
                exit();
            }
        }
    }
}

$controller = new KhoHangController($conn);
$controller->xuLyYeuCau();
?>
