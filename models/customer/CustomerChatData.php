<?php

require_once __DIR__ . '/ThanhToanModel.php';
require_once __DIR__ . '/KhachHangModel.php';
require_once __DIR__ . '/../KhuyenMaiThanhToanModel.php';

final class CustomerChatData
{
    public function __construct(private mysqli $db, private ProductModel $sanPham)
    {
    }

    public function traCuu(string $cauHoi, array $phien): ?string
    {
        $text = trim(preg_replace('/[^a-z0-9]+/', ' ', normalizeProductSearchToken($cauHoi)));
        $hoiDon = preg_match('/\b(?:don hang|don cua (?:toi|minh|em)|don (?:nay|moi nhat|gan nhat|dang giao)|trang thai thanh toan|da chuyen khoan|dh[a-z0-9]{2,})\b/', $text);
        $hoiThanhVien = preg_match('/\b(?:tich diem|hang thanh vien|diem thanh vien|diem tich luy|bao nhieu diem|hang (?:cua (?:toi|minh|em|ban)|(?:toi|minh|em) (?:dang|la)|(?:gi|nao)))\b/', $text);
        $hoiUuDai = $hoiThanhVien || preg_match('/\b(?:khuyen mai|giam gia|voucher|uu dai|ma giam)\b/', $text);
        $hoiGio = preg_match('/\b(?:gio hang|tam tinh|tong tien gio)\b/', $text);
        if (!$hoiDon && !$hoiUuDai && !$hoiGio) {
            return null;
        }

        $donHang = new ThanhToanModel($this->db);
        $id = ($phien['user_role'] ?? '') === 'customer' && !empty($phien['user_id'])
            ? ($donHang->getKhachHangIdTheoTaiKhoan($phien['user_id'])['id'] ?? '')
            : '';
        if ($hoiDon && !$hoiUuDai && !$hoiGio) {
            if ($id === '') {
                return 'Bạn đăng nhập tài khoản khách hàng để kiểm tra đơn của mình nhé.';
            }
            preg_match('/\bDH[A-Z0-9]{2,}\b/i', $cauHoi, $maDon);
            $don = $maDon
                ? $donHang->getDonHangCuaKhachHang(strtoupper($maDon[0]), $id)
                : $donHang->getDonHangTheoKhachHang($id)->fetch_assoc();
            if (!$don) {
                return 'Mình chưa tìm thấy đơn phù hợp trong tài khoản của bạn.';
            }
            $trangThai = ['choxacnhan' => 'Chờ xác nhận', 'daxacnhan' => 'Đã xác nhận',
                'danggiao' => 'Đang giao', 'dagiao' => 'Đã giao', 'dahuy' => 'Đã hủy'];
            $thanhToan = ['chuathanhtoan' => 'Chưa thanh toán', 'dathanhtoan' => 'Đã thanh toán', 'dahuy' => 'Đã hủy'];
            return 'Đơn ' . $don['id'] . ': ' . ($trangThai[$don['trangthai_donhang']] ?? 'Chưa xác định')
                . '. Thanh toán: ' . ($thanhToan[$don['trangthai_thanhtoan']] ?? 'Chưa xác định') . '.';
        }

        $tongTien = 0;
        $gioHang = $phien['cart'] ?? [];
        $gioHopLe = (bool) $gioHang;
        if ($hoiGio || $hoiUuDai) {
            foreach ($gioHang as $ma => $dong) {
                $sp = $this->sanPham->getChiTietSanPham($ma);
                $soLuong = (int) ($dong['soluong'] ?? 0);
                if (!$sp || $soLuong <= 0 || $soLuong > (int) $sp['so_luong_ton']) {
                    $gioHopLe = false;
                } else {
                    $tongTien += (float) $sp['giasp'] * $soLuong;
                }
            }
        }

        if (!$hoiUuDai) {
            return match (true) {
                !$gioHang => 'Giỏ hàng hiện đang trống.',
                !$gioHopLe => 'Một số sản phẩm trong giỏ đã hết hàng, ngừng bán hoặc còn ít hơn số lượng bạn chọn. Bạn kiểm tra lại giỏ nhé.',
                default => 'Giá trị giỏ theo giá sản phẩm hiện tại là ' . self::tien($tongTien) . ' trước ưu đãi. Bạn xem số tiền phải trả ở trang thanh toán.',
            };
        }
        if ($id === '') {
            return 'Bạn đăng nhập để kiểm tra ưu đãi, mã giảm giá và điểm thành viên theo tài khoản nhé.';
        }

        $khuyenMai = new KhuyenMaiThanhToanModel($this->db);
        if ($hoiThanhVien) {
            $khach = (new KhachHangModel($this->db))->getThongTinKhachHang($id);
            $hang = ['Dong' => 'Đồng', 'Bac' => 'Bạc', 'Vang' => 'Vàng', 'KimCuong' => 'Kim Cương'];
            $giam = $khuyenMai->layGiamGiaThanhVien($id);
            return 'Bạn hiện có ' . (int) ($khach['diemtichluy'] ?? 0) . ' điểm, hạng '
                . ($hang[$khach['hangthanhvien'] ?? ''] ?? 'chưa xác định') . ', mức giảm thành viên '
                . (float) ($giam['phan_tram_giam'] ?? 0) . '%.';
        }

        if (preg_match('/(?:mã giảm giá|ma giam gia|voucher|mã|ma)\s*[:=]?\s+([A-Za-z][A-Za-z0-9_-]{2,29})\b/iu', $cauHoi, $maPhieu)
            && !in_array(strtolower($maPhieu[1]), ['giam', 'nao', 'dung', 'khong', 'con', 'the', 'hien', 'cho', 'cua'], true)) {
            if (!$gioHopLe) {
                return 'Bạn kiểm tra giỏ và số lượng trước để mình đối chiếu điều kiện áp dụng mã.';
            }
            $kiemTra = $khuyenMai->kiemTraPhieuHopLe(strtoupper($maPhieu[1]), $id, $tongTien);
            return $kiemTra['hop_le']
                ? 'Mã có thể dùng với giỏ hiện tại. Hãy nhập mã ở trang thanh toán để áp dụng.'
                : $kiemTra['thong_bao'];
        }

        $dong = [];
        foreach (array_slice($khuyenMai->layTatCaChuongTrinhKhuyenMai($id), 0, 4) as $km) {
            $dong[] = 'Chương trình giảm ' . (float) $km['phan_tram_giam'] . '% từ ' . self::tien($km['dontoithieu']) . '.';
        }
        foreach (array_slice($khuyenMai->layDanhSachPhieuKhaDung($id), 0, 4) as $phieu) {
            $dong[] = 'Mã ' . $phieu['ma'] . ': giảm ' . (float) $phieu['phan_tram_giam'] . '% từ ' . self::tien($phieu['dontoithieu']) . '.';
        }
        return $dong ? implode("\n", $dong) : 'Hiện chưa tìm thấy chương trình hoặc mã giảm giá đang có hiệu lực cho tài khoản của bạn.';
    }

    private static function tien($soTien): string
    {
        return number_format((float) $soTien, 0, ',', '.') . 'đ';
    }
}
