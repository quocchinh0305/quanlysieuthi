<?php
class ThanhToanModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getKhachHangIdTheoSoDienThoai($soDienThoai) {
        $stmt = $this->conn->prepare("SELECT id FROM khachhang WHERE sodienthoai = ?");
        $stmt->bind_param("s", $soDienThoai);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getKhachHangIdTheoTaiKhoan($idTaiKhoan) {
        $stmt = $this->conn->prepare("SELECT id FROM khachhang WHERE id_taikhoan = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function themKhachHang($id, $hoTen, $soDienThoai, $diaChi) {
        $stmt = $this->conn->prepare("INSERT INTO khachhang (id, hoten, sodienthoai, diachi) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $id, $hoTen, $soDienThoai, $diaChi);
        $stmt->execute();
    }

    public function taoDonHang($id, $idKhachHang, $loaiDon, $trangThaiDonHang, $tenNguoiNhan, $soDienThoai, $diaChi, $tongTien, $phuongThuc, $trangThaiThanhToan) {
        $stmt = $this->conn->prepare("INSERT INTO donhang (id, id_khachhang, loai_don, trangthai_donhang, ten_nguoinhan, sdt_nguoinhan, diachi, tongtien, thucthu, phuongthuc_thanhtoan, trangthai_thanhtoan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $id, $idKhachHang, $loaiDon, $trangThaiDonHang, $tenNguoiNhan, $soDienThoai, $diaChi, $tongTien, $tongTien, $phuongThuc, $trangThaiThanhToan);
        $stmt->execute();
    }

    public function taoDonHangCoGiam($id, $idKhachHang, $loaiDon, $trangThaiDonHang, $tenNguoiNhan, $soDienThoai, $diaChi, $tongTien, $tienGiam, $thucThu, $phuongThuc, $trangThaiThanhToan) {
        $stmt = $this->conn->prepare("INSERT INTO donhang (id, id_khachhang, loai_don, trangthai_donhang, ten_nguoinhan, sdt_nguoinhan, diachi, tongtien, tiengiam, thucthu, phuongthuc_thanhtoan, trangthai_thanhtoan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssdddss", $id, $idKhachHang, $loaiDon, $trangThaiDonHang, $tenNguoiNhan, $soDienThoai, $diaChi, $tongTien, $tienGiam, $thucThu, $phuongThuc, $trangThaiThanhToan);
        $stmt->execute();
    }

    public function themSanPhamDonHang($idDonHang, $idSanPham, $soLuong, $gia) {
        $stmt = $this->conn->prepare("INSERT INTO items_donhang (id_donhang, id_sp, soluong, gia) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssid", $idDonHang, $idSanPham, $soLuong, $gia);
        $stmt->execute();
    }

    public function kiemTraSanPhamDangBan($idSanPham) {
        $stmt = $this->conn->prepare("SELECT id FROM sanpham WHERE id = ? AND trangthai = 'dangban' FOR UPDATE");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function kiemTraMaDonHangTonTai($idDonHang) {
        $stmt = $this->conn->prepare("SELECT id FROM donhang WHERE id = ?");
        $stmt->bind_param("s", $idDonHang);
        $stmt->execute();
        $tonTai = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $tonTai;
    }

    public function laySoLuongTon($idSanPham) {
        $stmt = $this->conn->prepare("
            SELECT GREATEST(sl_quay, 0) AS ton_quay,
                   GREATEST(sl_kho, 0) AS ton_kho
            FROM kho_hang
            WHERE id_sp = ?
            FOR UPDATE
        ");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        $ketQua = $stmt->get_result();
        $tongTon = 0;
        while ($dong = $ketQua->fetch_assoc()) {
            $tongTon += (int) $dong['ton_quay'] + (int) $dong['ton_kho'];
        }
        $stmt->close();
        return $tongTon;
    }

    public function getDonHang($id) {
        $stmt = $this->conn->prepare("SELECT * FROM donhang WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDonHangCuaKhachHang($id, $idKhachHang) {
        $stmt = $this->conn->prepare("SELECT * FROM donhang WHERE id = ? AND id_khachhang = ?");
        $stmt->bind_param("ss", $id, $idKhachHang);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getSanPhamDonHang($id) {
        $stmt = $this->conn->prepare("SELECT i.*, s.tensp, s.donvi, s.image FROM items_donhang i LEFT JOIN sanpham s ON i.id_sp = s.id WHERE i.id_donhang = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getDonHangTheoKhachHang($idKhachHang) {
        $stmt = $this->conn->prepare("SELECT * FROM donhang WHERE id_khachhang = ? ORDER BY created_at DESC");
        $stmt->bind_param("s", $idKhachHang);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTrangThaiDonHang($id, $idKhachHang) {
        $stmt = $this->conn->prepare("SELECT trangthai_donhang FROM donhang WHERE id = ? AND id_khachhang = ?");
        $stmt->bind_param("ss", $id, $idKhachHang);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function huyDonHang($id, $idKhachHang, $reason) {
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = 'dahuy',
                trangthai_thanhtoan = 'dahuy',
                lydo_huy = ?
            WHERE id = ? AND id_khachhang = ?
              AND loai_don = 'online' AND trangthai_donhang = 'choxacnhan'
        ");
        $stmt->bind_param("sss", $reason, $id, $idKhachHang);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function getChiTietDonHangDeMuaLai($id, $idKhachHang) {
        $stmt = $this->conn->prepare("
            SELECT i.id_sp, i.soluong, i.gia, s.tensp, s.donvi
            FROM donhang d
            INNER JOIN items_donhang i ON i.id_donhang = d.id
            LEFT JOIN sanpham s ON s.id = i.id_sp
            WHERE d.id = ? AND d.id_khachhang = ?
        ");
        $stmt->bind_param("ss", $id, $idKhachHang);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function layPhieuGiamGia($maPhieu) {
        $stmt = $this->conn->prepare("
            SELECT * FROM phieu_giam_gia
            WHERE ma = ?
              AND trangthai = 'hoatdong'
              AND NOW() BETWEEN batdau AND ketthuc
              AND soluongdadung < soluong
            LIMIT 1
        ");
        $stmt->bind_param("s", $maPhieu);
        $stmt->execute();
        $ketQua = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $ketQua;
    }

    public function kiemTraPhieuHopLe($maPhieu, $idKhachHang, $tongTien) {
        $phieu = $this->layPhieuGiamGia($maPhieu);
        if (!$phieu) {
            return ['hop_le' => false, 'thong_bao' => 'Mã giảm giá không tồn tại hoặc đã hết hạn.'];
        }

        // Kiểm tra hạng thành viên
        if ($phieu['hangthanhvien'] !== 'TatCa') {
            $stmt = $this->conn->prepare("SELECT hangthanhvien FROM khachhang WHERE id = ?");
            $stmt->bind_param("s", $idKhachHang);
            $stmt->execute();
            $khachHang = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$khachHang || $khachHang['hangthanhvien'] !== $phieu['hangthanhvien']) {
                $tenHang = [
                    'Dong' => 'Đồng', 'Bac' => 'Bạc',
                    'Vang' => 'Vàng', 'KimCuong' => 'Kim Cương'
                ];
                $tenHangYeuCau = $tenHang[$phieu['hangthanhvien']] ?? $phieu['hangthanhvien'];
                return ['hop_le' => false, 'thong_bao' => 'Mã này chỉ dành cho thành viên hạng ' . $tenHangYeuCau . '.'];
            }
        }

        // Kiểm tra đơn tối thiểu
        if ((float)$tongTien < (float)$phieu['dontoithieu']) {
            return [
                'hop_le' => false,
                'thong_bao' => 'Đơn hàng chưa đạt giá trị tối thiểu ' . number_format((float)$phieu['dontoithieu'], 0, ',', '.') . 'đ để sử dụng mã này.'
            ];
        }

        // Kiểm tra đã sử dụng chưa
        $stmt = $this->conn->prepare("
            SELECT id FROM phieu_giam_gia_sudung
            WHERE id_phieu = ? AND id_khachhang = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $phieu['id'], $idKhachHang);
        $stmt->execute();
        $daSuDung = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if ($daSuDung) {
            return ['hop_le' => false, 'thong_bao' => 'Bạn đã sử dụng mã giảm giá này rồi.'];
        }

        $soTienGiam = round((float)$tongTien * (float)$phieu['phan_tram_giam'] / 100, 0);

        return [
            'hop_le' => true,
            'thong_bao' => 'Áp dụng thành công! Giảm ' . number_format((float)$phieu['phan_tram_giam'], 0, ',', '.') . '% (-' . number_format($soTienGiam, 0, ',', '.') . 'đ).',
            'phieu' => $phieu,
            'tien_giam' => $soTienGiam
        ];
    }

    public function apDungPhieuGiamGia($idPhieu, $idKhachHang, $idDonHang, $soTienGiam) {
        $stmt = $this->conn->prepare("
            INSERT INTO phieu_giam_gia_sudung (id_phieu, id_khachhang, id_donhang, sotiengiam)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("issd", $idPhieu, $idKhachHang, $idDonHang, $soTienGiam);
        $stmt->execute();
        $stmt->close();

        $stmt = $this->conn->prepare("
            UPDATE phieu_giam_gia SET soluongdadung = soluongdadung + 1 WHERE id = ?
        ");
        $stmt->bind_param("i", $idPhieu);
        $stmt->execute();
        $stmt->close();
    }

    public function layGiamGiaThanhVien($idKhachHang) {
        $stmt = $this->conn->prepare("
            SELECT kh.hangthanhvien, ch.phan_tram_giam, ch.diem_nang_hang
            FROM khachhang kh
            INNER JOIN cau_hinh_thanh_vien ch ON ch.hangthanhvien = kh.hangthanhvien
            WHERE kh.id = ?
        ");
        $stmt->bind_param("s", $idKhachHang);
        $stmt->execute();
        $ketQua = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $ketQua;
    }

    public function layChuongTrinhKhuyenMaiTotNhat($idKhachHang, $tongTien) {
        $stmt = $this->conn->prepare("
            SELECT km.* FROM khuyen_mai km
            INNER JOIN khachhang kh ON kh.id = ?
            WHERE km.trangthai = 'hoatdong'
              AND NOW() BETWEEN km.batdau AND km.ketthuc
              AND km.dontoithieu <= ?
              AND (km.hangthanhvien = 'TatCa' OR km.hangthanhvien = kh.hangthanhvien)
            ORDER BY km.phan_tram_giam DESC
            LIMIT 1
        ");
        $stmt->bind_param("sd", $idKhachHang, $tongTien);
        $stmt->execute();
        $ketQua = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $ketQua;
    }

    public function layTatCaChuongTrinhKhuyenMai($idKhachHang) {
        $stmt = $this->conn->prepare("
            SELECT km.* FROM khuyen_mai km
            INNER JOIN khachhang kh ON kh.id = ?
            WHERE km.trangthai = 'hoatdong'
              AND NOW() BETWEEN km.batdau AND km.ketthuc
              AND (km.hangthanhvien = 'TatCa' OR km.hangthanhvien = kh.hangthanhvien)
            ORDER BY km.phan_tram_giam DESC
        ");
        $stmt->bind_param("s", $idKhachHang);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function layDanhSachPhieuKhaDung($idKhachHang) {
        $stmt = $this->conn->prepare("
            SELECT p.* FROM phieu_giam_gia p
            INNER JOIN khachhang kh ON kh.id = ?
            WHERE p.trangthai = 'hoatdong'
              AND NOW() BETWEEN p.batdau AND p.ketthuc
              AND p.soluongdadung < p.soluong
              AND (p.hangthanhvien = 'TatCa' OR p.hangthanhvien = kh.hangthanhvien)
              AND NOT EXISTS (
                  SELECT 1 FROM phieu_giam_gia_sudung sd
                  WHERE sd.id_phieu = p.id AND sd.id_khachhang = ?
              )
            ORDER BY p.phan_tram_giam DESC
        ");
        $stmt->bind_param("ss", $idKhachHang, $idKhachHang);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
