<?php
class BanHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDanhSachSanPham($tuKhoa = '') {
        $tuKhoa = trim($tuKhoa);
        if ($tuKhoa === '') {
            return $this->conn->query("SELECT * FROM sanpham WHERE trangthai = 'dangban' ORDER BY tensp");
        }

        $tuKhoaTim = '%' . $tuKhoa . '%';
        $stmt = $this->conn->prepare("
            SELECT * FROM sanpham
            WHERE trangthai = 'dangban'
              AND (id LIKE ? OR mavach LIKE ? OR tensp LIKE ?)
            ORDER BY tensp
        ");
        $stmt->bind_param("sss", $tuKhoaTim, $tuKhoaTim, $tuKhoaTim);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getSanPhamTheoMaVach($maVach) {
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE (mavach = ? OR id = ?) AND trangthai = 'dangban'");
        $stmt->bind_param("ss", $maVach, $maVach);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function kiemTraSanPhamDangBan($idSanPham) {
        $stmt = $this->conn->prepare("SELECT id FROM sanpham WHERE id = ? AND trangthai = 'dangban' FOR UPDATE");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function getSoLuongTonQuay($idSanPham) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(GREATEST(sl_quay, 0)), 0) AS so_luong
            FROM kho_hang
            WHERE id_sp = ?
        ");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        $dong = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int) ($dong['so_luong'] ?? 0);
    }

    public function getNhanVienIdTheoTaiKhoan($idTaiKhoan) {
        $stmt = $this->conn->prepare("SELECT id FROM nhanvien WHERE id_taikhoan = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getKhachHangIdTheoSoDienThoai($soDienThoai) {
        $stmt = $this->conn->prepare("SELECT id, hoten, hangthanhvien, diemtichluy FROM khachhang WHERE sodienthoai = ?");
        $stmt->bind_param("s", $soDienThoai);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function themKhachHang($id, $ten, $soDienThoai) {
        $stmt = $this->conn->prepare("INSERT INTO khachhang (id, hoten, sodienthoai, diachi) VALUES (?, ?, ?, 'Mua trực tiếp tại siêu thị')");
        $stmt->bind_param("sss", $id, $ten, $soDienThoai);
        $stmt->execute();
    }

    public function taoDonHang($idDonHang, $idKhachHang, $idNhanVien, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $phuongThuc, $trangThaiThanhToan, $doAdminTao = false, $tienGiam = 0) {
        $stmt = $this->conn->prepare("INSERT INTO donhang (id, id_khachhang, id_nhanvien, do_admin_tao, loai_don, trangthai_donhang, ten_nguoinhan, sdt_nguoinhan, diachi, tongtien, tiengiam, thucthu, phuongthuc_thanhtoan, trangthai_thanhtoan, thoigian_xacnhan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Tại siêu thị', ?, ?, ?, ?, ?, NOW())");
        $dauDonAdmin = $doAdminTao ? 1 : 0;
        $thucThu = $tongTien - $tienGiam;
        $stmt->bind_param("sssissssdddss", $idDonHang, $idKhachHang, $idNhanVien, $dauDonAdmin, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $tienGiam, $thucThu, $phuongThuc, $trangThaiThanhToan);
        $stmt->execute();
    }

    public function themSanPhamDonHang($idDonHang, $idSanPham, $soLuong, $gia) {
        $stmt = $this->conn->prepare("INSERT INTO items_donhang (id_donhang, id_sp, soluong, gia) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssid", $idDonHang, $idSanPham, $soLuong, $gia);
        $stmt->execute();
    }

    public function truTonQuay($soLuong, $idSanPham) {
        $stmt = $this->conn->prepare("
            SELECT id, sl_quay
            FROM kho_hang
            WHERE id_sp = ? AND sl_quay > 0
            ORDER BY hsd ASC, id ASC
            FOR UPDATE
        ");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        $result = $stmt->get_result();
        $loHang = [];
        while ($row = $result->fetch_assoc()) {
            $loHang[] = $row;
        }
        $stmt->close();

        $conThieu = (int) $soLuong;
        foreach ($loHang as $lo) {
            if ($conThieu <= 0) {
                break;
            }

            $soLuongTru = min($conThieu, (int) $lo['sl_quay']);
            $idLo = (int) $lo['id'];
            $stmt = $this->conn->prepare("
                UPDATE kho_hang
                SET sl_quay = sl_quay - ?
                WHERE id = ? AND sl_quay >= ?
            ");
            $stmt->bind_param("iii", $soLuongTru, $idLo, $soLuongTru);
            $stmt->execute();
            if ($stmt->affected_rows !== 1) {
                $stmt->close();
                throw new Exception("Không thể cập nhật tồn quầy cho sản phẩm $idSanPham.");
            }
            $stmt->close();
            $conThieu -= $soLuongTru;
        }

        if ($conThieu > 0) {
            throw new Exception("Số lượng trên quầy không đủ cho sản phẩm $idSanPham.");
        }
    }
}
?>
