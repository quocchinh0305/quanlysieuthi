<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/customer/ThanhToanModel.php";

class ThanhToanController {
    private $ketNoiCSDL;
    private $thanhToanModel;

    public function __construct($ketNoiCSDL) {
        $this->ketNoiCSDL = $ketNoiCSDL;
        $this->thanhToanModel = new ThanhToanModel($ketNoiCSDL);
    }

    public function handleRequest() {
        $hanhDong = isset($_GET['action']) ? $_GET['action'] : 'form_thanh_toan';

        switch ($hanhDong) {
            case 'xu_ly':
                $this->xuLyThanhToan();
                break;
            case 'hoan_tat':
                $this->hienThiHoaDon();
                break;
            case 'lich_su':
                $this->lichSuDonHang();
                break;
            case 'chi_tiet':
                $this->chiTietDonHang();
                break;
            case 'huy_don':
                $this->huyDonHang();
                break;
            case 'mua_lai':
                $this->muaLaiDonHang();
                break;
            default:
                $this->formThanhToan();
                break;
        }
    }

    private function getMaKhachHangDangNhap() {
        if (($_SESSION['user_role'] ?? '') !== 'customer' || empty($_SESSION['user_id'])) {
            return '';
        }

        $thongTinKhachHang = $this->thanhToanModel->getKhachHangIdTheoTaiKhoan($_SESSION['user_id']);
        if (!$thongTinKhachHang) {
            return '';
        }

        $_SESSION['customer_id'] = $thongTinKhachHang['id'];
        return $thongTinKhachHang['id'];
    }

    public function formThanhToan() {
        $maKhachHang = $this->getMaKhachHangDangNhap();
        if (empty($maKhachHang)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        $gioHang = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (empty($gioHang)) {
            header("Location: /quanlysieuthi/views/customer/dashboard.php");
            exit();
        }
        
        $tongTien = 0;
        foreach ($gioHang as $sanPhamTrongGio) {
            $tongTien += $sanPhamTrongGio['giasp'] * $sanPhamTrongGio['soluong'];
        }

        $tenHangMap = [
            'Dong' => 'Đồng', 'Bac' => 'Bạc',
            'Vang' => 'Vàng', 'KimCuong' => 'Kim Cương'
        ];

        // === 1. Giảm giá theo hạng thành viên ===
        $giamThanhVien = $this->thanhToanModel->layGiamGiaThanhVien($maKhachHang);
        $phanTramGiamHang = 0;
        $tienGiamHang = 0;
        $tenHangHienTai = 'Đồng';
        if ($giamThanhVien && (float)$giamThanhVien['phan_tram_giam'] > 0) {
            $phanTramGiamHang = (float)$giamThanhVien['phan_tram_giam'];
            $tienGiamHang = round($tongTien * $phanTramGiamHang / 100, 0);
            $tenHangHienTai = $tenHangMap[$giamThanhVien['hangthanhvien']] ?? $giamThanhVien['hangthanhvien'];
        } elseif ($giamThanhVien) {
            $tenHangHienTai = $tenHangMap[$giamThanhVien['hangthanhvien']] ?? $giamThanhVien['hangthanhvien'];
        }

        // === 2. Chương trình khuyến mãi tự động ===
        $chuongTrinhKM = $this->thanhToanModel->layChuongTrinhKhuyenMaiTotNhat($maKhachHang, $tongTien);
        $tienGiamKM = 0;
        $tenChuongTrinh = '';
        $phanTramGiamKM = 0;
        if ($chuongTrinhKM) {
            $phanTramGiamKM = (float)$chuongTrinhKM['phan_tram_giam'];
            $tienGiamKM = round($tongTien * $phanTramGiamKM / 100, 0);
            $tenChuongTrinh = $chuongTrinhKM['tenchuongtrinh'];
        }

        // Danh sách tất cả chương trình áp dụng được
        $danhSachChuongTrinhKM = $this->thanhToanModel->layTatCaChuongTrinhKhuyenMai($maKhachHang);

        // === 3. Mã giảm giá (phiếu giảm giá) ===
        $maGiamGiaDaChon = '';
        $thongBaoPhieu = '';
        $phieuHopLe = false;
        $tienGiamPhieu = 0;

        $maGiamGia = isset($_GET['ma_giam_gia']) ? strtoupper(trim($_GET['ma_giam_gia'])) : '';
        if ($maGiamGia !== '') {
            $maGiamGiaDaChon = $maGiamGia;
            $ketQuaKiemTra = $this->thanhToanModel->kiemTraPhieuHopLe($maGiamGia, $maKhachHang, $tongTien);
            $thongBaoPhieu = $ketQuaKiemTra['thong_bao'];
            $phieuHopLe = $ketQuaKiemTra['hop_le'];
            if ($phieuHopLe) {
                $tienGiamPhieu = $ketQuaKiemTra['tien_giam'];
                $_SESSION['ma_giam_gia_ap_dung'] = $maGiamGia;
                $_SESSION['tien_giam_phieu'] = $tienGiamPhieu;
                $_SESSION['id_phieu_giam_gia'] = $ketQuaKiemTra['phieu']['id'];
            } else {
                unset($_SESSION['ma_giam_gia_ap_dung'], $_SESSION['tien_giam_phieu'], $_SESSION['id_phieu_giam_gia']);
            }
        } elseif (isset($_SESSION['ma_giam_gia_ap_dung'])) {
            $maGiamGiaDaChon = $_SESSION['ma_giam_gia_ap_dung'];
            $ketQuaKiemTra = $this->thanhToanModel->kiemTraPhieuHopLe($maGiamGiaDaChon, $maKhachHang, $tongTien);
            if ($ketQuaKiemTra['hop_le']) {
                $phieuHopLe = true;
                $tienGiamPhieu = $ketQuaKiemTra['tien_giam'];
                $thongBaoPhieu = $ketQuaKiemTra['thong_bao'];
                $_SESSION['tien_giam_phieu'] = $tienGiamPhieu;
                $_SESSION['id_phieu_giam_gia'] = $ketQuaKiemTra['phieu']['id'];
            } else {
                unset($_SESSION['ma_giam_gia_ap_dung'], $_SESSION['tien_giam_phieu'], $_SESSION['id_phieu_giam_gia']);
                $maGiamGiaDaChon = '';
            }
        }

        // === Tổng hợp giảm giá ===
        $tongGiam = $tienGiamHang + $tienGiamKM + $tienGiamPhieu;
        if ($tongGiam > $tongTien) {
            $tongGiam = $tongTien;
        }
        $thucThu = $tongTien - $tongGiam;

        // Lấy danh sách phiếu khả dụng
        $danhSachPhieuKhaDung = $this->thanhToanModel->layDanhSachPhieuKhaDung($maKhachHang);

        require_once __DIR__ . "/../../views/customer/thanhtoan.php";
    }

    public function xuLyThanhToan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maPhien = $_SESSION['csrf_token'] ?? '';
            $maGuiLen = $_POST['csrf_token'] ?? '';
            if ($maPhien === '' || !hash_equals($maPhien, $maGuiLen)) {
                http_response_code(403);
                exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
            }
            $maKhachHang = $this->getMaKhachHangDangNhap();
            if (empty($maKhachHang)) {
                header("Location: /quanlysieuthi/views/auth/login.php");
                exit();
            }

            $tenNguoiNhan = trim($_POST['ten_nguoinhan'] ?? '');
            $soDienThoaiNguoiNhan = trim($_POST['sdt_nguoinhan'] ?? '');
            $diaChi = trim($_POST['diachi'] ?? '');
            $phuongThucThanhToan = $_POST['phuongthuc_thanhtoan'] ?? '';

            if ($tenNguoiNhan === '' || $soDienThoaiNguoiNhan === '' || $diaChi === '') {
                http_response_code(400);
                exit('Vui lòng nhập đầy đủ thông tin người nhận.');
            }

            if (!in_array($phuongThucThanhToan, ['tienmat', 'chuyenkhoan'], true)) {
                http_response_code(400);
                exit('Phương thức thanh toán không hợp lệ.');
            }

            $gioHang = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
            if (empty($gioHang)) {
                header("Location: /quanlysieuthi/views/customer/dashboard.php");
                exit();
            }

            $tongTien = 0;
            foreach ($gioHang as $sanPhamTrongGio) {
                $tongTien += $sanPhamTrongGio['giasp'] * $sanPhamTrongGio['soluong'];
            }

            // === 1. Giảm giá theo hạng thành viên ===
            $giamThanhVien = $this->thanhToanModel->layGiamGiaThanhVien($maKhachHang);
            $tienGiamHang = 0;
            if ($giamThanhVien && (float)$giamThanhVien['phan_tram_giam'] > 0) {
                $tienGiamHang = round($tongTien * (float)$giamThanhVien['phan_tram_giam'] / 100, 0);
            }

            // === 2. Chương trình khuyến mãi tự động ===
            $chuongTrinhKM = $this->thanhToanModel->layChuongTrinhKhuyenMaiTotNhat($maKhachHang, $tongTien);
            $tienGiamKM = 0;
            if ($chuongTrinhKM) {
                $tienGiamKM = round($tongTien * (float)$chuongTrinhKM['phan_tram_giam'] / 100, 0);
            }

            // === 3. Mã giảm giá (phiếu giảm giá) ===
            $maGiamGiaSubmit = strtoupper(trim($_POST['ma_giam_gia'] ?? ''));
            $tienGiamPhieu = 0;
            $idPhieuApDung = null;

            if ($maGiamGiaSubmit !== '') {
                $ketQuaPhieu = $this->thanhToanModel->kiemTraPhieuHopLe($maGiamGiaSubmit, $maKhachHang, $tongTien);
                if ($ketQuaPhieu['hop_le']) {
                    $tienGiamPhieu = $ketQuaPhieu['tien_giam'];
                    $idPhieuApDung = $ketQuaPhieu['phieu']['id'];
                }
            } elseif (!empty($_SESSION['id_phieu_giam_gia']) && !empty($_SESSION['ma_giam_gia_ap_dung'])) {
                $ketQuaPhieu = $this->thanhToanModel->kiemTraPhieuHopLe($_SESSION['ma_giam_gia_ap_dung'], $maKhachHang, $tongTien);
                if ($ketQuaPhieu['hop_le']) {
                    $tienGiamPhieu = $ketQuaPhieu['tien_giam'];
                    $idPhieuApDung = $ketQuaPhieu['phieu']['id'];
                }
            }

            // === Tổng giảm ===
            $tongGiam = $tienGiamHang + $tienGiamKM + $tienGiamPhieu;
            if ($tongGiam > $tongTien) {
                $tongGiam = $tongTien;
            }
            $thucThu = $tongTien - $tongGiam;

            $this->ketNoiCSDL->begin_transaction();

            try {
                foreach ($gioHang as $maSanPham => $sanPhamTrongGio) {
                    if (!$this->thanhToanModel->kiemTraSanPhamDangBan($maSanPham)) {
                        throw new RuntimeException('Một sản phẩm trong giỏ đã ngừng bán. Vui lòng cập nhật lại giỏ hàng.');
                    }
                    $soLuongTon = $this->thanhToanModel->laySoLuongTon($maSanPham);
                    if ((int) $sanPhamTrongGio['soluong'] > $soLuongTon) {
                        throw new RuntimeException('Sản phẩm "' . $sanPhamTrongGio['tensp'] . '" chỉ còn ' . $soLuongTon . ' sản phẩm.');
                    }
                }

                $maDonHang = '';
                for ($lanThu = 0; $lanThu < 10; $lanThu++) {
                    $maUngCu = 'DH' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
                    if (!$this->thanhToanModel->kiemTraMaDonHangTonTai($maUngCu)) {
                        $maDonHang = $maUngCu;
                        break;
                    }
                }
                if ($maDonHang === '') {
                    throw new RuntimeException('Không thể tạo mã đơn hàng duy nhất. Vui lòng thử lại.');
                }
                $loaiDonHang = 'online';
                $trangThaiDonHang = 'choxacnhan';
                $trangThaiThanhToan = 'chuathanhtoan';

                $this->thanhToanModel->taoDonHangCoGiam($maDonHang, $maKhachHang, $loaiDonHang, $trangThaiDonHang, $tenNguoiNhan, $soDienThoaiNguoiNhan, $diaChi, $tongTien, $tongGiam, $thucThu, $phuongThucThanhToan, $trangThaiThanhToan);

                foreach ($gioHang as $maSanPham => $sanPhamTrongGio) {
                    $soLuong = $sanPhamTrongGio['soluong'];
                    $donGia = $sanPhamTrongGio['giasp'];

                    $this->thanhToanModel->themSanPhamDonHang($maDonHang, $maSanPham, $soLuong, $donGia);
                }

                // Ghi nhận sử dụng mã giảm giá
                if ($idPhieuApDung !== null && $tienGiamPhieu > 0) {
                    $this->thanhToanModel->apDungPhieuGiamGia($idPhieuApDung, $maKhachHang, $maDonHang, $tienGiamPhieu);
                }

                $this->ketNoiCSDL->commit();

                $_SESSION['last_order_id'] = $maDonHang;
                unset($_SESSION['cart'], $_SESSION['ma_giam_gia_ap_dung'], $_SESSION['tien_giam_phieu'], $_SESSION['id_phieu_giam_gia']);

                header("Location: /quanlysieuthi/controller/customer/ThanhToanController.php?action=hoan_tat");
                exit();

            } catch (Exception $loi) {
                $this->ketNoiCSDL->rollback();
                $_SESSION['error'] = $loi->getMessage();
                header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
                exit();
            }
        }
    }

    public function hienThiHoaDon() {
        $maDonHang = isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : '';
        if (empty($maDonHang)) {
            header("Location: /quanlysieuthi/views/customer/dashboard.php");
            exit();
        }

        $order = $this->thanhToanModel->getDonHang($maDonHang);
        $order_items = $this->thanhToanModel->getSanPhamDonHang($maDonHang);

        require_once __DIR__ . "/../../views/customer/dat_hang_thanh_cong.php";
    }

    public function lichSuDonHang() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $maKhachHang = $this->getMaKhachHangDangNhap();
        if (empty($maKhachHang)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['csrf_token'];
        $cacDonHang = $this->thanhToanModel->getDonHangTheoKhachHang($maKhachHang);

        require_once __DIR__ . "/../../views/customer/lich_su_don_hang.php";
    }

    public function chiTietDonHang() {
        $maKhachHang = $this->getMaKhachHangDangNhap();
        if (empty($maKhachHang)) {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        $maDonHang = $_GET['id'] ?? '';
        $maDonHang = is_string($maDonHang) ? trim($maDonHang) : '';
        $order = $maDonHang === ''
            ? null
            : $this->thanhToanModel->getDonHangCuaKhachHang($maDonHang, $maKhachHang);

        if (!$order) {
            http_response_code(404);
            $orderItems = null;
        } else {
            $orderItems = $this->thanhToanModel->getSanPhamDonHang($maDonHang);
        }

        require_once __DIR__ . "/../../views/customer/chi_tiet_don_hang.php";
    }

    public function huyDonHang() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức yêu cầu không được hỗ trợ.');
        }

        $maKhachHang = $this->getMaKhachHangDangNhap();
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';
        if ($maKhachHang === '' || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }

        $maDonHang = trim($_POST['id'] ?? '');
        if ($maDonHang !== '') {
            $this->thanhToanModel->huyDonHang(
                $maDonHang,
                $maKhachHang,
                'Khách hàng chủ động hủy đơn hàng.'
            );
        }
        
        header("Location: /quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su");
        exit();
    }

    public function muaLaiDonHang() {
        $maDonHang = isset($_GET['id']) ? $_GET['id'] : '';
        $maKhachHang = $this->getMaKhachHangDangNhap();
        if ($maKhachHang === '') {
            header("Location: /quanlysieuthi/views/auth/login.php");
            exit();
        }

        if (!empty($maDonHang)) {
            $ketQuaTruyVan = $this->thanhToanModel->getChiTietDonHangDeMuaLai($maDonHang, $maKhachHang);

            if ($ketQuaTruyVan->num_rows > 0) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                while ($chiTietSanPham = $ketQuaTruyVan->fetch_assoc()) {
                    $maSanPham = $chiTietSanPham['id_sp'];
                    $soLuong = $chiTietSanPham['soluong'];
                    $donGia = $chiTietSanPham['gia'];

                    $tenSanPham = $chiTietSanPham['tensp'] ? $chiTietSanPham['tensp'] : 'Sản phẩm';
                    $donVi = $chiTietSanPham['donvi'] ? $chiTietSanPham['donvi'] : '';

                    if (isset($_SESSION['cart'][$maSanPham])) {
                        $_SESSION['cart'][$maSanPham]['soluong'] += $soLuong;
                    } else {
                        $_SESSION['cart'][$maSanPham] = [
                            'tensp' => $tenSanPham,
                            'soluong' => $soLuong,
                            'giasp' => $donGia,
                            'donvi' => $donVi
                        ];
                    }
                }
            }
        }
        session_write_close();
        
        header("Location: /quanlysieuthi/controller/customer/CartController.php?action=index");
        exit();
    }
}

$thanhToanController = new ThanhToanController($conn);
$thanhToanController->handleRequest();