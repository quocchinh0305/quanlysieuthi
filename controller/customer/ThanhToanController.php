<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/customer/ThanhToanModel.php";
require_once __DIR__ . "/../../models/KhuyenMaiThanhToanModel.php";

class ThanhToanController {
    private $ketNoiCSDL;
    private $thanhToanModel;
    private $khuyenMaiModel;

    public function __construct($ketNoiCSDL) {
        $this->ketNoiCSDL = $ketNoiCSDL;
        $this->thanhToanModel = new ThanhToanModel($ketNoiCSDL);
        $this->khuyenMaiModel = new KhuyenMaiThanhToanModel($ketNoiCSDL);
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
            case 'yeu_cau_hoan_tien':
                $this->guiYeuCauHoanTien();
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

        $giamTuDong = $this->khuyenMaiModel->tinhGiamTuDong($maKhachHang, $tongTien);
        $maHang = $giamTuDong['hang']['hangthanhvien'] ?? 'Dong';
        $tenHangHienTai = $tenHangMap[$maHang] ?? $maHang;
        $phanTramGiamHang = $giamTuDong['phan_tram_hang'];
        $tienGiamHang = $giamTuDong['giam_hang'];
        $chuongTrinhKM = $giamTuDong['chuong_trinh'];
        $tenChuongTrinh = $chuongTrinhKM['tenchuongtrinh'] ?? '';
        $phanTramGiamKM = $giamTuDong['phan_tram_chuong_trinh'];
        $tienGiamKM = $giamTuDong['giam_chuong_trinh'];

        $danhSachChuongTrinhKM = $this->khuyenMaiModel->layTatCaChuongTrinhKhuyenMai($maKhachHang);

        // === 3. Mã giảm giá (phiếu giảm giá) ===
        $maGiamGiaDaChon = '';
        $thongBaoPhieu = '';
        $phieuHopLe = false;
        $tienGiamPhieu = 0;

        $maGiamGia = isset($_GET['ma_giam_gia']) ? strtoupper(trim($_GET['ma_giam_gia'])) : '';
        if ($maGiamGia !== '') {
            $maGiamGiaDaChon = $maGiamGia;
            $ketQuaKiemTra = $this->khuyenMaiModel->kiemTraPhieuHopLe($maGiamGia, $maKhachHang, $tongTien);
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
            $ketQuaKiemTra = $this->khuyenMaiModel->kiemTraPhieuHopLe($maGiamGiaDaChon, $maKhachHang, $tongTien);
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

        [$tongGiam, $thucThu] = $this->tinhTongThanhToan($tongTien, $giamTuDong, $tienGiamPhieu);

        $danhSachPhieuKhaDung = $this->khuyenMaiModel->layDanhSachPhieuKhaDung($maKhachHang);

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

            $giamTuDong = $this->khuyenMaiModel->tinhGiamTuDong($maKhachHang, $tongTien);
            $maGiamGia = strtoupper(trim($_POST['ma_giam_gia'] ?? ''));
            if ($maGiamGia === '' && !empty($_SESSION['id_phieu_giam_gia']) && !empty($_SESSION['ma_giam_gia_ap_dung'])) {
                $maGiamGia = $_SESSION['ma_giam_gia_ap_dung'];
            }

            $tienGiamPhieu = 0;
            $idPhieuApDung = null;
            if ($maGiamGia !== '') {
                $ketQuaPhieu = $this->khuyenMaiModel->kiemTraPhieuHopLe($maGiamGia, $maKhachHang, $tongTien);
                if ($ketQuaPhieu['hop_le']) {
                    $tienGiamPhieu = $ketQuaPhieu['tien_giam'];
                    $idPhieuApDung = $ketQuaPhieu['phieu']['id'];
                }
            }

            [$tongGiam, $thucThu] = $this->tinhTongThanhToan($tongTien, $giamTuDong, $tienGiamPhieu);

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
                    $this->khuyenMaiModel->apDungPhieuGiamGia($idPhieuApDung, $maKhachHang, $maDonHang, $tienGiamPhieu);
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

    private function tinhTongThanhToan($tongTien, $giamTuDong, $tienGiamPhieu) {
        $tongGiam = min($tongTien, $giamTuDong['giam_hang'] + $giamTuDong['giam_chuong_trinh'] + $tienGiamPhieu);
        return [$tongGiam, $tongTien - $tongGiam];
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

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['csrf_token'];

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
            $donHang = $this->thanhToanModel->getDonHangCuaKhachHang($maDonHang, $maKhachHang);
            $nganHang = trim($_POST['hoan_tien_ngan_hang'] ?? '');
            $soTaiKhoan = trim($_POST['hoan_tien_so_tai_khoan'] ?? '');
            $chuTaiKhoan = trim($_POST['hoan_tien_chu_tai_khoan'] ?? '');
            $canNhapTaiKhoan = $donHang
                && $donHang['phuongthuc_thanhtoan'] === 'chuyenkhoan'
                && $donHang['trangthai_thanhtoan'] === 'dathanhtoan';
            if ($canNhapTaiKhoan && ($nganHang === '' || !preg_match('/^[0-9]{6,30}$/', $soTaiKhoan) || $chuTaiKhoan === '' || mb_strlen($nganHang, 'UTF-8') > 100 || mb_strlen($chuTaiKhoan, 'UTF-8') > 150)) {
                http_response_code(400);
                exit('Vui lòng nhập ngân hàng, số tài khoản hợp lệ và tên chủ tài khoản.');
            }
            $daHuy = $this->thanhToanModel->huyDonHang(
                $maDonHang,
                $maKhachHang,
                'Khách hàng chủ động hủy đơn hàng.',
                $canNhapTaiKhoan ? $nganHang : '',
                $canNhapTaiKhoan ? $soTaiKhoan : '',
                $canNhapTaiKhoan ? $chuTaiKhoan : ''
            );
            if (!$daHuy) {
                $_SESSION['order_error'] = 'Không thể hủy đơn. Vui lòng kiểm tra trạng thái đơn và thông tin tài khoản hoàn tiền.';
            } elseif ($canNhapTaiKhoan) {
                $_SESSION['order_notice'] = 'Đã hủy đơn và ghi nhận yêu cầu hoàn tiền. Nhân viên sẽ chuyển khoản vào tài khoản bạn đã cung cấp.';
            }
        }
        
        header("Location: /quanlysieuthi/controller/customer/ThanhToanController.php?action=lich_su");
        exit();
    }

    public function guiYeuCauHoanTien() {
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
        $id = trim($_POST['id'] ?? '');
        $bankName = trim($_POST['hoan_tien_ngan_hang'] ?? '');
        $accountNumber = trim($_POST['hoan_tien_so_tai_khoan'] ?? '');
        $accountHolder = trim($_POST['hoan_tien_chu_tai_khoan'] ?? '');
        if ($id === '' || $bankName === '' || mb_strlen($bankName, 'UTF-8') > 100
            || !preg_match('/^[0-9]{6,30}$/', $accountNumber)
            || $accountHolder === '' || mb_strlen($accountHolder, 'UTF-8') > 150) {
            $_SESSION['order_error'] = 'Vui lòng nhập ngân hàng, số tài khoản hợp lệ và tên chủ tài khoản.';
        } elseif (!$this->thanhToanModel->guiYeuCauHoanTien($id, $maKhachHang, $bankName, $accountNumber, $accountHolder)) {
            $_SESSION['order_error'] = 'Không thể gửi yêu cầu. Đơn có thể không đủ điều kiện hoặc đã có yêu cầu hoàn tiền.';
        } else {
            $_SESSION['order_notice'] = 'Đã gửi thông tin nhận hoàn. Nhân viên sẽ kiểm tra giao dịch chuyển khoản trước khi xử lý.';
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
