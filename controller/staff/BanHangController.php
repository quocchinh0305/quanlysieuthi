<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/admin_auth.php";
require_once __DIR__ . "/../../models/staff/BanHangModel.php";
require_once __DIR__ . "/../../models/DiemTichLuyModel.php";
require_once __DIR__ . "/../../models/KhuyenMaiThanhToanModel.php";
require_once __DIR__ . "/../../models/staff/LichSuBanHangModel.php";
require_once __DIR__ . "/../../config/product_images.php";

class BanHangController {
    private const SO_KHACH_VANG_LAI = '0933999888';

    private $conn;
    private $banHangModel;
    private $khuyenMaiModel;
    private $lichSuBanHangModel;

    public function __construct($db) {
        $this->conn = $db;
        $this->banHangModel = new BanHangModel($db);
        $this->khuyenMaiModel = new KhuyenMaiThanhToanModel($db);
        $this->lichSuBanHangModel = new LichSuBanHangModel($db);

        if (empty($_SESSION['user_id']) || !in_array($_SESSION['user_role'] ?? '', ['admin', 'staff'], true)) {
            http_response_code(403);
            exit('Bạn không có quyền truy cập phân hệ bán hàng.');
        }
    }

    public function xuLyYeuCau() {
        $hanh_dong = isset($_GET['hanh_dong']) ? $_GET['hanh_dong'] : 'trang_chu';

        switch ($hanh_dong) {
            case 'them':
                $this->themSanPham();
                break;
            case 'thay_doi_so_luong':
                $this->thayDoiSoLuong();
                break;
            case 'xoa_san_pham_gio_hang':
                $this->xoaSanPhamKhoiGioHang();
                break;
            case 'kiem_tra_khach':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit();
                }
                $this->trangChu(true);
                break;
            case 'thanhtoan':
                $this->thanhToan();
                break;
            case 'lich_su':
                $this->lichSuBanHang();
                break;
            case 'in_hoa_don':
                $this->inHoaDon();
                break;
            case 'chuyen_don':
                $this->chuyenDonChoNhanVien();
                break;
            case 'xoagio':
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    exit('Phương thức yêu cầu không được hỗ trợ.');
                }
                unset($_SESSION['gio_hang_pos']);
                header("Location: /quanlysieuthi/controller/staff/BanHangController.php");
                exit();
            default:
                $this->trangChu();
                break;
        }
    }

    public function trangChu($traCuuKhach = false, $loiThanhToan = '') {
        $tu_khoa_pos = trim($_GET['tu_khoa'] ?? '');
        $ket_qua = $this->banHangModel->getDanhSachSanPham($tu_khoa_pos);
        $gio_hang_pos = isset($_SESSION['gio_hang_pos']) ? $_SESSION['gio_hang_pos'] : [];
        
        $soDienThoai = $this->docTruongThanhToan('sdt_khach', self::SO_KHACH_VANG_LAI);
        $tenKhach = $this->docTruongThanhToan('ten_khach', 'Khách vãng lai');
        $maGiamGia = strtoupper($this->docTruongThanhToan('ma_giam_gia'));
        $tienDaNhap = $this->docTruongThanhToan('tien_khach_tra', '0');
        $phuongThuc = $this->docTruongThanhToan('phuong_thuc_thanh_toan', 'tienmat');
        $khachHang = null;
        $phieuKhaDung = [];
        $giamTuDong = [];
        if ($traCuuKhach && $soDienThoai !== '' && $soDienThoai !== self::SO_KHACH_VANG_LAI) {
            $khachHang = $this->banHangModel->getKhachHangIdTheoSoDienThoai($soDienThoai);
            if ($khachHang) {
                $tenKhach = $khachHang['hoten'];
                $tamTinh = $this->tinhTamTinh($gio_hang_pos);
                $giamTuDong = $this->tinhGiamTuDong($khachHang['id'], $tamTinh);
                foreach ($this->khuyenMaiModel->layDanhSachPhieuKhaDung($khachHang['id']) as $phieu) {
                    if ($gio_hang_pos && $tamTinh >= (float) $phieu['dontoithieu']) {
                        $phieuKhaDung[] = $phieu;
                    }
                }
            }
        }

        require_once __DIR__ . "/../../views/staff/ban_hang.php";
    }

    public function lichSuBanHang() {
        $laAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
        $ngayBaoCao = date('Y-m-d');
        if (isset($_GET['ngay'])) {
            if (!is_string($_GET['ngay'])) {
                http_response_code(400);
                exit('Ngày lịch sử bán hàng không hợp lệ.');
            }
            $ngayDuocChon = trim($_GET['ngay']);
            $ngayDaChuyenDoi = DateTimeImmutable::createFromFormat('!Y-m-d', $ngayDuocChon);
            if (!$ngayDaChuyenDoi || $ngayDaChuyenDoi->format('Y-m-d') !== $ngayDuocChon) {
                http_response_code(400);
                exit('Ngày lịch sử bán hàng không hợp lệ.');
            }
            $ngayBaoCao = $ngayDuocChon;
        }
        $thongBao = ($_GET['msg'] ?? '') === 'da_chuyen'
            ? 'Đã giao đơn cho nhân viên. Doanh số hôm nay của nhân viên đã được cập nhật.'
            : '';
        $loi = ($_GET['msg'] ?? '') === 'khong_the_chuyen'
            ? 'Không thể giao đơn này. Đơn có thể không phải do admin tạo, không thuộc hôm nay, hoặc nhân viên không còn hoạt động.'
            : '';
        $nhanVien = $laAdmin ? null : $this->banHangModel->getNhanVienIdTheoTaiKhoan($_SESSION['user_id']);
        if (!$laAdmin && !$nhanVien) {
            http_response_code(403);
            exit('Không tìm thấy thông tin nhân viên cho tài khoản này.');
        }

        $idNhanVien = $nhanVien['id'] ?? null;
        $thong_ke = $this->lichSuBanHangModel->getThongKeBanHangHomNay($idNhanVien, $ngayBaoCao);
        $lich_su_ban_hang = $this->lichSuBanHangModel->getLichSuBanHang($idNhanVien, $ngayBaoCao);
        $chiTietLichSu = $this->lichSuBanHangModel->getChiTietLichSuBanHang($idNhanVien, $ngayBaoCao);
        $chi_tiet_theo_don = [];
        while ($chiTiet = $chiTietLichSu->fetch_assoc()) {
            $chi_tiet_theo_don[$chiTiet['id_donhang']][] = $chiTiet;
        }
        $danhSachNhanVien = [];
        if ($laAdmin) {
            $ketQuaNhanVien = $this->lichSuBanHangModel->getDanhSachNhanVienBanHang();
            while ($nhanVien = $ketQuaNhanVien->fetch_assoc()) {
                $danhSachNhanVien[] = $nhanVien;
            }
        }
        $maCSRF = $laAdmin ? layMaCSRFQuanTri() : '';
        require_once __DIR__ . "/../../views/staff/lich_su_ban_hang.php";
    }

    private function inHoaDon() {
        if (!isset($_GET['id']) || !is_string($_GET['id'])) {
            http_response_code(400);
            exit('Mã đơn hàng không hợp lệ.');
        }

        $idDonHang = trim($_GET['id']);
        if ($idDonHang === '') {
            http_response_code(400);
            exit('Mã đơn hàng không hợp lệ.');
        }

        $laAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
        $nhanVien = $laAdmin ? null : $this->banHangModel->getNhanVienIdTheoTaiKhoan($_SESSION['user_id']);
        if (!$laAdmin && !$nhanVien) {
            http_response_code(403);
            exit('Không tìm thấy thông tin nhân viên cho tài khoản này.');
        }

        $hoaDon = $this->lichSuBanHangModel->getHoaDonBanHang($idDonHang, $nhanVien['id'] ?? null);
        if (!$hoaDon) {
            http_response_code(404);
            exit('Không tìm thấy hóa đơn hoặc bạn không có quyền xem hóa đơn này.');
        }

        $chiTietHoaDon = $this->lichSuBanHangModel->getChiTietHoaDonBanHang($idDonHang);
        $ngayLichSu = date('Y-m-d', strtotime($hoaDon['thoigian_ban']));
        require_once __DIR__ . "/../../views/staff/hoa_don_ban_hang.php";
    }

    private function chuyenDonChoNhanVien() {
        kiemTraQuyenQuanTri();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }
        xacThucMaCSRFQuanTri();

        $idDonHang = trim($_POST['id_don_hang'] ?? '');
        $idNhanVien = trim($_POST['id_nhanvien'] ?? '');
        $daChuyen = $idDonHang !== '' && $idNhanVien !== ''
            && $this->lichSuBanHangModel->ganDonChoNhanVien($idDonHang, $idNhanVien);
        header('Location: BanHangController.php?hanh_dong=lich_su&msg=' . ($daChuyen ? 'da_chuyen' : 'khong_the_chuyen'));
        exit();
    }

    public function themSanPham() {
        $ma_vach = isset($_POST['ma_vach']) ? trim($_POST['ma_vach']) : '';
        
        if (!empty($ma_vach)) {
            $san_pham = $this->banHangModel->getSanPhamTheoMaVach($ma_vach);

            if ($san_pham) {
                $id_sp = $san_pham['id'];
                if (!isset($_SESSION['gio_hang_pos'])) {
                    $_SESSION['gio_hang_pos'] = [];
                }

                if (isset($_SESSION['gio_hang_pos'][$id_sp])) {
                    $_SESSION['gio_hang_pos'][$id_sp]['so_luong'] += 1;
                } else {
                    $_SESSION['gio_hang_pos'][$id_sp] = [
                        'id' => $san_pham['id'],
                        'ten_sp' => $san_pham['tensp'],
                        'gia_sp' => $san_pham['giasp'],
                        'don_vi' => $san_pham['donvi'],
                        'image' => getProductImageUrl($san_pham['image'] ?? ''),
                        'so_luong' => 1
                    ];
                }
            }
        }
        header("Location: BanHangController.php");
        exit();
    }

    private function thayDoiSoLuong() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }

        $idSanPham = $_POST['id_sp'] ?? null;
        $thayDoi = $_POST['thay_doi'] ?? null;

        if (!is_string($idSanPham) || $idSanPham === '' || !in_array($thayDoi, ['1', '-1'], true)) {
            http_response_code(400);
            exit('Thông tin thay đổi số lượng không hợp lệ.');
        }

        if (!isset($_SESSION['gio_hang_pos'][$idSanPham])) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm trong hóa đơn hiện tại.');
        }

        $soLuong = (int) $_SESSION['gio_hang_pos'][$idSanPham]['so_luong'];
        if ($thayDoi === '1') {
            if ($soLuong === PHP_INT_MAX) {
                http_response_code(400);
                exit('Số lượng sản phẩm đã vượt giới hạn.');
            }
            $soLuongTonQuay = $this->banHangModel->getSoLuongTonQuay($idSanPham);
            if ($soLuong >= $soLuongTonQuay) {
                http_response_code(400);
                exit('Số lượng đã đạt giới hạn tồn quầy.');
            }
            $_SESSION['gio_hang_pos'][$idSanPham]['so_luong'] = $soLuong + 1;
        } elseif ($soLuong > 1) {
            $_SESSION['gio_hang_pos'][$idSanPham]['so_luong'] = $soLuong - 1;
        }

        header('Location: BanHangController.php');
        exit();
    }

    private function xoaSanPhamKhoiGioHang() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }

        $idSanPham = $_POST['id_sp'] ?? null;
        if (!is_string($idSanPham) || $idSanPham === '') {
            http_response_code(400);
            exit('Mã sản phẩm không hợp lệ.');
        }

        if (!isset($_SESSION['gio_hang_pos'][$idSanPham])) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm trong hóa đơn hiện tại.');
        }

        unset($_SESSION['gio_hang_pos'][$idSanPham]);
        header('Location: BanHangController.php');
        exit();
    }

    private function docTruongThanhToan($ten, $macDinh = '') {
        $giaTri = $_POST[$ten] ?? $macDinh;
        return is_string($giaTri) ? trim($giaTri) : $macDinh;
    }

    private function tinhTamTinh($gioHang) {
        $tamTinh = 0;
        foreach ($gioHang as $item) {
            $tamTinh += $item['gia_sp'] * $item['so_luong'];
        }
        return $tamTinh;
    }

    private function tinhGiamTuDong($idKhachHang, $tamTinh) {
        if ($tamTinh <= 0) {
            return [];
        }

        $uuDai = $this->khuyenMaiModel->tinhGiamTuDong($idKhachHang, $tamTinh);
        $chuongTrinh = $uuDai['chuong_trinh'];
        $giam = [];
        $giamHang = min($tamTinh, $uuDai['giam_hang']);
        if ($giamHang > 0) {
            $giam['Giảm theo hạng thành viên'] = $giamHang;
        }
        $giamChuongTrinh = min($tamTinh - $giamHang, $uuDai['giam_chuong_trinh']);
        if ($giamChuongTrinh > 0) {
            $giam['Chương trình ' . $chuongTrinh['tenchuongtrinh']] = $giamChuongTrinh;
        }
        return $giam;
    }

    private function kiemTraGioHangDangBan($gioHang) {
        foreach (array_keys($gioHang) as $id_sp) {
            if (!$this->banHangModel->kiemTraSanPhamDangBan($id_sp)) {
                throw new DomainException('Một sản phẩm trong giỏ đã ngừng bán. Vui lòng xóa sản phẩm đó rồi thử lại.');
            }
        }
    }

    private function tinhGiamTheoPhieu($maGiamGia, $idKhachHang, $tamTinh, $tongGiamTuDong) {
        if ($maGiamGia === '') {
            return [null, 0];
        }

        if ($idKhachHang === null) {
            throw new DomainException('Cần nhập đúng số điện thoại khách hàng đã đăng ký để dùng mã giảm giá.');
        }
        $ketQuaPhieu = $this->khuyenMaiModel->kiemTraPhieuHopLe($maGiamGia, $idKhachHang, $tamTinh);
        if (!$ketQuaPhieu['hop_le']) {
            throw new DomainException($ketQuaPhieu['thong_bao']);
        }
        return [$ketQuaPhieu['phieu'], min($tamTinh - $tongGiamTuDong, $ketQuaPhieu['tien_giam'])];
    }

    private function luuSanPhamVaTruTonQuay($idDonHang, $gioHang) {
        foreach ($gioHang as $id_sp => $item) {
            $so_luong = $item['so_luong'];
            $gia = $item['gia_sp'];

            $this->banHangModel->themSanPhamDonHang($idDonHang, $id_sp, $so_luong, $gia);
            $this->banHangModel->truTonQuay($so_luong, $id_sp);
        }
    }

    public function thanhToan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $sdt_khach = $this->docTruongThanhToan('sdt_khach');
        $ten_khach = $this->docTruongThanhToan('ten_khach');
        $phuong_thuc = $this->docTruongThanhToan('phuong_thuc_thanh_toan');
        $maGiamGia = strtoupper($this->docTruongThanhToan('ma_giam_gia'));
        if ($sdt_khach === '' || $ten_khach === '' || !in_array($phuong_thuc, ['tienmat', 'chuyenkhoan', 'the'], true)) {
            $this->trangChu(true, 'Vui lòng nhập đủ thông tin thanh toán.');
            return;
        }
        $tienKhachTra = filter_var($_POST['tien_khach_tra'] ?? '', FILTER_VALIDATE_FLOAT);

        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
        $row_nv = $this->banHangModel->getNhanVienIdTheoTaiKhoan($current_user_id);
        if ($row_nv) {
            $id_nhanvien = $row_nv['id'];
        } else {
            $id_nhanvien = 'NV01'; 
        }

        $gio_hang_pos = isset($_SESSION['gio_hang_pos']) ? $_SESSION['gio_hang_pos'] : [];
        if (empty($gio_hang_pos)) {
            header("Location: BanHangController.php");
            exit();
        }

        $tong_tien = $this->tinhTamTinh($gio_hang_pos);
        $giamTuDong = [];

        $this->conn->begin_transaction();

        try {
            $this->kiemTraGioHangDangBan($gio_hang_pos);

            $row_kh = $this->banHangModel->getKhachHangIdTheoSoDienThoai($sdt_khach);
            $khachDuocGiam = $row_kh && $sdt_khach !== self::SO_KHACH_VANG_LAI;
            if ($khachDuocGiam) {
                $giamTuDong = $this->tinhGiamTuDong($row_kh['id'], $tong_tien);
            }
            $tongGiamTuDong = array_sum($giamTuDong);
            $idKhachDungPhieu = $khachDuocGiam ? $row_kh['id'] : null;
            [$phieuApDung, $tienGiamPhieu] = $this->tinhGiamTheoPhieu(
                $maGiamGia, $idKhachDungPhieu, $tong_tien, $tongGiamTuDong
            );

            $tienGiam = $tongGiamTuDong + $tienGiamPhieu;
            $thucThu = $tong_tien - $tienGiam;
            if ($phuong_thuc === 'tienmat' && ($tienKhachTra === false || $tienKhachTra < $thucThu)) {
                throw new DomainException('Tiền khách đưa không đủ để thanh toán.');
            }
            $tienThua = $phuong_thuc === 'tienmat' ? (float) $tienKhachTra - $thucThu : 0;

            if ($row_kh) {
                $id_khach_hang = $row_kh['id'];
                if ($sdt_khach !== self::SO_KHACH_VANG_LAI) {
                    $ten_khach = $row_kh['hoten'];
                }
            } else {
                $id_khach_hang = 'KH' . rand(100, 999);
                $this->banHangModel->themKhachHang($id_khach_hang, $ten_khach, $sdt_khach);
            }

            $id_don_hang = 'DH' . rand(1000, 9999);
            $loai_don = 'tai_quay';
            $trang_thai_don = 'dagiao';
            $trang_thai_tt = 'dathanhtoan';

            $do_admin_tao = ($_SESSION['user_role'] ?? '') === 'admin';
            $this->banHangModel->taoDonHang($id_don_hang, $id_khach_hang, $id_nhanvien, $loai_don, $trang_thai_don, $ten_khach, $sdt_khach, $tong_tien, $phuong_thuc, $trang_thai_tt, $do_admin_tao, $tienGiam);
            if ($phieuApDung && $tienGiamPhieu > 0) {
                $this->khuyenMaiModel->apDungPhieuGiamGia($phieuApDung['id'], $id_khach_hang, $id_don_hang, $tienGiamPhieu);
            }

            $this->luuSanPhamVaTruTonQuay($id_don_hang, $gio_hang_pos);

            $diemDaCong = $khachDuocGiam
                ? (new DiemTichLuyModel($this->conn))->congDiemChoDonHoanTat($id_don_hang)
                : 0;
            $this->conn->commit();
            unset($_SESSION['gio_hang_pos']);
            require __DIR__ . "/../../views/staff/hoa_don_thanh_toan.php";
            exit();

        } catch (DomainException $e) {
            $this->conn->rollback();
            $this->trangChu(true, $e->getMessage());
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log($e->getMessage());
            $this->trangChu(true, 'Không thể hoàn tất thanh toán. Vui lòng thử lại.');
        }
    }
}

$controller = new BanHangController($conn);
$controller->xuLyYeuCau();
?>