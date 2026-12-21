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

    public function huyDonHang($id, $idKhachHang, $reason, $bankName = '', $accountNumber = '', $accountHolder = '') {
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = 'dahuy',
                trangthai_thanhtoan = IF(trangthai_thanhtoan = 'dathanhtoan', 'dathanhtoan', 'dahuy'),
                lydo_huy = ?,
                hoan_tien_ngan_hang = ?,
                hoan_tien_so_tai_khoan = ?,
                hoan_tien_chu_tai_khoan = ?,
                hoan_tien_trang_thai = IF(trangthai_thanhtoan = 'dathanhtoan' AND phuongthuc_thanhtoan = 'chuyenkhoan', 'cho_xu_ly', NULL)
            WHERE id = ? AND id_khachhang = ?
              AND loai_don = 'online' AND trangthai_donhang = 'choxacnhan'
              AND (trangthai_thanhtoan <> 'dathanhtoan' OR (phuongthuc_thanhtoan = 'chuyenkhoan' AND ? <> '' AND ? <> '' AND ? <> ''))
        ");
        $stmt->bind_param("sssssssss", $reason, $bankName, $accountNumber, $accountHolder, $id, $idKhachHang, $bankName, $accountNumber, $accountHolder);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function guiYeuCauHoanTien($id, $idKhachHang, $bankName, $accountNumber, $accountHolder) {
        $stmt = $this->conn->prepare("UPDATE donhang
            SET hoan_tien_ngan_hang = ?, hoan_tien_so_tai_khoan = ?, hoan_tien_chu_tai_khoan = ?, hoan_tien_trang_thai = 'cho_xu_ly'
            WHERE id = ? AND id_khachhang = ? AND loai_don = 'online'
              AND trangthai_donhang = 'dahuy' AND phuongthuc_thanhtoan = 'chuyenkhoan'
              AND hoan_tien_trang_thai IS NULL");
        $stmt->bind_param("sssss", $bankName, $accountNumber, $accountHolder, $id, $idKhachHang);
        $stmt->execute();
        $daGui = $stmt->affected_rows === 1;
        $stmt->close();
        return $daGui;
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


}
?>
