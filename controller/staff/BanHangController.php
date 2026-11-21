<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/admin_auth.php";
require_once __DIR__ . "/../../models/staff/BanHangModel.php";
require_once __DIR__ . "/../../config/product_images.php";

class BanHangController {
    private $conn;
    private $banHangModel;

    public function __construct($db) {
        $this->conn = $db;
        $this->banHangModel = new BanHangModel($db);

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

    public function trangChu() {
        $tu_khoa_pos = trim($_GET['tu_khoa'] ?? '');
        $ket_qua = $this->banHangModel->getDanhSachSanPham($tu_khoa_pos);
        $gio_hang_pos = isset($_SESSION['gio_hang_pos']) ? $_SESSION['gio_hang_pos'] : [];
        
        require_once __DIR__ . "/../../views/staff/ban_hang.php";
    }

    public function lichSuBanHang() {
        $laAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
        $ngayBaoCao = date('Y-m-d');
        if ($laAdmin && isset($_GET['ngay'])) {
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
        $thong_ke = $this->banHangModel->getThongKeBanHangHomNay($idNhanVien, $laAdmin ? $ngayBaoCao : null);
        $lich_su_ban_hang = $this->banHangModel->getLichSuBanHang($idNhanVien, $laAdmin ? $ngayBaoCao : null);
        $chiTietLichSu = $this->banHangModel->getChiTietLichSuBanHang($idNhanVien, $laAdmin ? $ngayBaoCao : null);
        $chi_tiet_theo_don = [];
        while ($chiTiet = $chiTietLichSu->fetch_assoc()) {
            $chi_tiet_theo_don[$chiTiet['id_donhang']][] = $chiTiet;
        }
        $danhSachNhanVien = [];
        if ($laAdmin) {
            $ketQuaNhanVien = $this->banHangModel->getDanhSachNhanVienBanHang();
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

        $hoaDon = $this->banHangModel->getHoaDonBanHang($idDonHang, $nhanVien['id'] ?? null);
        if (!$hoaDon) {
            http_response_code(404);
            exit('Không tìm thấy hóa đơn hoặc bạn không có quyền xem hóa đơn này.');
        }

        $chiTietHoaDon = $this->banHangModel->getChiTietHoaDonBanHang($idDonHang);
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
            && $this->banHangModel->ganDonChoNhanVien($idDonHang, $idNhanVien);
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

   public function thanhToan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sdt_khach = trim($_POST['sdt_khach']);
            $ten_khach = trim($_POST['ten_khach']);
            $phuong_thuc = $_POST['phuong_thuc_thanh_toan'];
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

            $tong_tien = 0;
            foreach ($gio_hang_pos as $item) {
                $tong_tien += $item['gia_sp'] * $item['so_luong'];
            }
            if ($phuong_thuc === 'tienmat') {
                if ($tienKhachTra === false || $tienKhachTra < $tong_tien) {
                    $_SESSION['error'] = 'Tiền khách đưa không đủ để thanh toán.';
                    header("Location: BanHangController.php");
                    exit();
                }
            }
            $tienThua = $phuong_thuc === 'tienmat'
                ? max(0, (float) $tienKhachTra - $tong_tien)
                : 0;

            $this->conn->begin_transaction();

            try {
                foreach ($gio_hang_pos as $id_sp => $item) {
                    if (!$this->banHangModel->kiemTraSanPhamDangBan($id_sp)) {
                        throw new RuntimeException('Một sản phẩm trong giỏ đã ngừng bán. Vui lòng xóa sản phẩm đó rồi thử lại.');
                    }
                }

                $row_kh = $this->banHangModel->getKhachHangIdTheoSoDienThoai($sdt_khach);
                if ($row_kh) {
                    $id_khach_hang = $row_kh['id'];
                } else {
                    $id_khach_hang = 'KH' . rand(100, 999);
                    $this->banHangModel->themKhachHang($id_khach_hang, $ten_khach, $sdt_khach);
                }

                $id_don_hang = 'DH' . rand(1000, 9999);
                $loai_don = 'tai_quay';
                $trang_thai_don = 'dagiao';
                $trang_thai_tt = 'dathanhtoan';

                $do_admin_tao = ($_SESSION['user_role'] ?? '') === 'admin';
                $this->banHangModel->taoDonHang($id_don_hang, $id_khach_hang, $id_nhanvien, $loai_don, $trang_thai_don, $ten_khach, $sdt_khach, $tong_tien, $phuong_thuc, $trang_thai_tt, $do_admin_tao);

                foreach ($gio_hang_pos as $id_sp => $item) {
                    $so_luong = $item['so_luong'];
                    $gia = $item['gia_sp'];

                    $this->banHangModel->themSanPhamDonHang($id_don_hang, $id_sp, $so_luong, $gia);
                    $this->banHangModel->truTonQuay($so_luong, $id_sp);
                }

                $this->conn->commit();
                unset($_SESSION['gio_hang_pos']);
                ?>
                <!DOCTYPE html>
                <html lang="vi">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <title>Hóa Đơn Thanh Toán - Siêu Thị</title>
                    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
                </head>
                <body class="invoice-page">
                    <main class="invoice-card">
                    <h2>SIÊU THỊ MINI</h2>
                    <p class="invoice-title">Hóa đơn bán lẻ tại quầy</p>
                    <div class="invoice-details">
                        <p><b>Mã đơn:</b> <?= $id_don_hang; ?></p>
                        <p><b>Khách hàng:</b> <?= htmlspecialchars($ten_khach); ?> (<?= $sdt_khach; ?>)</p>
                        <p><b>Thu ngân:</b> <?= $id_nhanvien; ?></p>
                        <p><b>Thời gian:</b> <?= date('d/m/Y H:i:s'); ?></p>
                    </div>
                    
                    <table class="invoice-table">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>SL</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                        <?php foreach ($gio_hang_pos as $item): 
                            $thanh_tien_sp = $item['gia_sp'] * $item['so_luong'];
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($item['ten_sp']); ?></td>
                                <td><?= $item['so_luong']; ?></td>
                                <td><?= number_format($item['gia_sp'], 0, ',', '.'); ?></td>
                                <td><?= number_format($thanh_tien_sp, 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <div class="invoice-total">
                        <p><b>Tổng tiền:</b> <strong><?= number_format($tong_tien, 0, ',', '.'); ?>đ</strong></p>
                        <p><b>Hình thức:</b> <?= strtoupper($phuong_thuc); ?></p>
                        <?php if ($phuong_thuc === 'tienmat'): ?>
                            <p><b>Khách đưa:</b> <?= number_format((float) $tienKhachTra, 0, ',', '.'); ?>đ</p>
                            <p><b>Tiền thừa:</b> <?= number_format($tienThua, 0, ',', '.'); ?>đ</p>
                        <?php endif; ?>
                    </div>
                    <p class="invoice-thanks">Cảm ơn quý khách và hẹn gặp lại!</p>

                    <div class="invoice-actions">
                        <button onclick="window.print()">In hóa đơn</button>
                        <a href="BanHangController.php">&larr; Quay lại bán hàng</a>
                    </div>
                    </main>
                </body>
                </html>
                <?php
                exit();

            } catch (Exception $e) {
                $this->conn->rollback();
                echo "Lỗi thanh toán: " . $e->getMessage();
            }
        }
    }
}

$controller = new BanHangController($conn);
$controller->xuLyYeuCau();
?>