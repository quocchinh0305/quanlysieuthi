<?php
class BanHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDanhSachSanPham() {
        return $this->conn->query("SELECT * FROM sanpham WHERE trangthai = 'dangban'");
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

    public function getNhanVienIdTheoTaiKhoan($idTaiKhoan) {
        $stmt = $this->conn->prepare("SELECT id FROM nhanvien WHERE id_taikhoan = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getThongKeBanHangHomNay($idNhanVien = null) {
        if ($idNhanVien === null) {
            return $this->conn->query("
                SELECT
                    COUNT(*) AS so_don,
                    COALESCE(SUM(thucthu), 0) AS tong_doanh_thu,
                    COUNT(DISTINCT id_khachhang) AS so_khach_hang
                FROM donhang
                WHERE loai_don IN ('tai_quay', 'online')
                    AND trangthai_donhang != 'dahuy'
                    AND trangthai_thanhtoan = 'dathanhtoan'
                    AND DATE(COALESCE(thoigian_xacnhan, created_at)) = CURDATE()
            ")->fetch_assoc();
        }

        $stmt = $this->conn->prepare("
            SELECT
                COUNT(*) AS so_don,
                COALESCE(SUM(thucthu), 0) AS tong_doanh_thu,
                COUNT(DISTINCT id_khachhang) AS so_khach_hang
            FROM donhang
            WHERE id_nhanvien = ?
                AND loai_don IN ('tai_quay', 'online')
                AND trangthai_donhang != 'dahuy'
                AND trangthai_thanhtoan = 'dathanhtoan'
                AND DATE(COALESCE(thoigian_xacnhan, created_at)) = CURDATE()
        ");
        $stmt->bind_param("s", $idNhanVien);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getLichSuBanHang($idNhanVien = null) {
        if ($idNhanVien === null) {
            return $this->conn->query("
                SELECT id, loai_don, COALESCE(thoigian_xacnhan, created_at) AS thoigian_ban,
                    ten_nguoinhan, sdt_nguoinhan, tongtien, thucthu,
                    phuongthuc_thanhtoan, trangthai_thanhtoan, trangthai_donhang
                FROM donhang
                WHERE loai_don IN ('tai_quay', 'online')
                    AND DATE(COALESCE(thoigian_xacnhan, created_at)) = CURDATE()
                ORDER BY COALESCE(thoigian_xacnhan, created_at) DESC
            ");
        }

        $stmt = $this->conn->prepare("
            SELECT id, loai_don, COALESCE(thoigian_xacnhan, created_at) AS thoigian_ban,
                ten_nguoinhan, sdt_nguoinhan, tongtien, thucthu,
                phuongthuc_thanhtoan, trangthai_thanhtoan, trangthai_donhang
            FROM donhang
            WHERE id_nhanvien = ? AND loai_don IN ('tai_quay', 'online')
            AND DATE(COALESCE(thoigian_xacnhan, created_at)) = CURDATE()
            ORDER BY COALESCE(thoigian_xacnhan, created_at) DESC
        ");
        $stmt->bind_param("s", $idNhanVien);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getKhachHangIdTheoSoDienThoai($soDienThoai) {
        $stmt = $this->conn->prepare("SELECT id FROM khachhang WHERE sodienthoai = ?");
        $stmt->bind_param("s", $soDienThoai);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function themKhachHang($id, $ten, $soDienThoai) {
        $stmt = $this->conn->prepare("INSERT INTO khachhang (id, hoten, sodienthoai, diachi) VALUES (?, ?, ?, 'Mua trực tiếp tại siêu thị')");
        $stmt->bind_param("sss", $id, $ten, $soDienThoai);
        $stmt->execute();
    }

    public function taoDonHang($idDonHang, $idKhachHang, $idNhanVien, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $phuongThuc, $trangThaiThanhToan) {
        $stmt = $this->conn->prepare("INSERT INTO donhang (id, id_khachhang, id_nhanvien, loai_don, trangthai_donhang, ten_nguoinhan, sdt_nguoinhan, diachi, tongtien, thucthu, phuongthuc_thanhtoan, trangthai_thanhtoan, thoigian_xacnhan) VALUES (?, ?, ?, ?, ?, ?, ?, 'Tại siêu thị', ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssssssss", $idDonHang, $idKhachHang, $idNhanVien, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $tongTien, $phuongThuc, $trangThaiThanhToan);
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
