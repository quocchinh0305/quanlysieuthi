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

    public function getDanhSachNhanVienBanHang() {
        return $this->conn->query("
            SELECT nv.id, nv.hoten
            FROM nhanvien nv
            INNER JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nv.trangthai = 'danglam'
                AND nd.role = 'staff'
                AND nd.trangthai = 'hoatdong'
            ORDER BY nv.hoten
        ");
    }

    public function ganDonChoNhanVien($idDonHang, $idNhanVien) {
        $stmt = $this->conn->prepare("
            UPDATE donhang d
            INNER JOIN nhanvien nv ON nv.id = ?
            INNER JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            SET d.id_nhanvien = nv.id
            WHERE d.id = ?
                AND d.do_admin_tao = 1
                AND d.loai_don IN ('tai_quay', 'online')
                AND d.trangthai_donhang <> 'dahuy'
                AND d.trangthai_thanhtoan = 'dathanhtoan'
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
                AND nv.trangthai = 'danglam'
                AND nd.role = 'staff'
                AND nd.trangthai = 'hoatdong'
        ");
        $stmt->bind_param("ss", $idNhanVien, $idDonHang);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            return true;
        }

        $stmt = $this->conn->prepare("
            SELECT d.id
            FROM donhang d
            INNER JOIN nhanvien nv ON nv.id = d.id_nhanvien
            INNER JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE d.id = ?
                AND d.id_nhanvien = ?
                AND d.do_admin_tao = 1
                AND d.loai_don IN ('tai_quay', 'online')
                AND d.trangthai_donhang <> 'dahuy'
                AND d.trangthai_thanhtoan = 'dathanhtoan'
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
                AND nv.trangthai = 'danglam'
                AND nd.role = 'staff'
                AND nd.trangthai = 'hoatdong'
        ");
        $stmt->bind_param("ss", $idDonHang, $idNhanVien);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function getThongKeBanHangHomNay($idNhanVien = null, $ngay = null) {
        if ($idNhanVien === null) {
            if ($ngay !== null) {
                $stmt = $this->conn->prepare("
                    SELECT
                        COUNT(*) AS so_don,
                        COALESCE(SUM(thucthu), 0) AS tong_doanh_thu,
                        COUNT(DISTINCT id_khachhang) AS so_khach_hang
                    FROM donhang
                    WHERE loai_don IN ('tai_quay', 'online')
                        AND trangthai_donhang != 'dahuy'
                        AND trangthai_thanhtoan = 'dathanhtoan'
                        AND COALESCE(thoigian_xacnhan, created_at) >= ?
                        AND COALESCE(thoigian_xacnhan, created_at) < DATE_ADD(?, INTERVAL 1 DAY)
                ");
                $stmt->bind_param("ss", $ngay, $ngay);
                $stmt->execute();
                return $stmt->get_result()->fetch_assoc();
            }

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

    public function getLichSuBanHang($idNhanVien = null, $ngay = null) {
        if ($idNhanVien === null) {
            if ($ngay !== null) {
                $stmt = $this->conn->prepare("
                    SELECT d.id, d.id_nhanvien, nv.hoten AS ten_nhanvien, d.do_admin_tao,
                        d.loai_don, COALESCE(d.thoigian_xacnhan, d.created_at) AS thoigian_ban,
                        d.ten_nguoinhan, d.sdt_nguoinhan, d.tongtien, d.thucthu,
                        d.phuongthuc_thanhtoan, d.trangthai_thanhtoan, d.trangthai_donhang
                    FROM donhang d
                    LEFT JOIN nhanvien nv ON nv.id = d.id_nhanvien
                    WHERE d.loai_don IN ('tai_quay', 'online')
                        AND COALESCE(d.thoigian_xacnhan, d.created_at) >= ?
                        AND COALESCE(d.thoigian_xacnhan, d.created_at) < DATE_ADD(?, INTERVAL 1 DAY)
                    ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC
                ");
                $stmt->bind_param("ss", $ngay, $ngay);
                $stmt->execute();
                return $stmt->get_result();
            }

            return $this->conn->query("
                SELECT d.id, d.id_nhanvien, nv.hoten AS ten_nhanvien, d.do_admin_tao,
                    d.loai_don, COALESCE(d.thoigian_xacnhan, d.created_at) AS thoigian_ban,
                    d.ten_nguoinhan, d.sdt_nguoinhan, d.tongtien, d.thucthu,
                    d.phuongthuc_thanhtoan, d.trangthai_thanhtoan, d.trangthai_donhang
                FROM donhang d
                LEFT JOIN nhanvien nv ON nv.id = d.id_nhanvien
                WHERE d.loai_don IN ('tai_quay', 'online')
                    AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
                ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC
            ");
        }

        $stmt = $this->conn->prepare("
            SELECT d.id, d.id_nhanvien, nv.hoten AS ten_nhanvien, d.do_admin_tao,
                d.loai_don, COALESCE(d.thoigian_xacnhan, d.created_at) AS thoigian_ban,
                d.ten_nguoinhan, d.sdt_nguoinhan, d.tongtien, d.thucthu,
                d.phuongthuc_thanhtoan, d.trangthai_thanhtoan, d.trangthai_donhang
            FROM donhang d
            LEFT JOIN nhanvien nv ON nv.id = d.id_nhanvien
            WHERE d.id_nhanvien = ? AND d.loai_don IN ('tai_quay', 'online')
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
            ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC
        ");
        $stmt->bind_param("s", $idNhanVien);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getChiTietLichSuBanHang($idNhanVien = null, $ngay = null) {
        if ($idNhanVien === null) {
            if ($ngay !== null) {
                $stmt = $this->conn->prepare("
                    SELECT i.id_donhang, i.soluong, i.gia, s.tensp, s.donvi
                    FROM donhang d
                    INNER JOIN items_donhang i ON i.id_donhang = d.id
                    LEFT JOIN sanpham s ON s.id = i.id_sp
                    WHERE d.loai_don IN ('tai_quay', 'online')
                        AND COALESCE(d.thoigian_xacnhan, d.created_at) >= ?
                        AND COALESCE(d.thoigian_xacnhan, d.created_at) < DATE_ADD(?, INTERVAL 1 DAY)
                    ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC, s.tensp ASC
                ");
                $stmt->bind_param("ss", $ngay, $ngay);
                $stmt->execute();
                return $stmt->get_result();
            }

            return $this->conn->query("
                SELECT i.id_donhang, i.soluong, i.gia, s.tensp, s.donvi
                FROM donhang d
                INNER JOIN items_donhang i ON i.id_donhang = d.id
                LEFT JOIN sanpham s ON s.id = i.id_sp
                WHERE d.loai_don IN ('tai_quay', 'online')
                    AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
                ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC, s.tensp ASC
            ");
        }

        $stmt = $this->conn->prepare("
            SELECT i.id_donhang, i.soluong, i.gia, s.tensp, s.donvi
            FROM donhang d
            INNER JOIN items_donhang i ON i.id_donhang = d.id
            LEFT JOIN sanpham s ON s.id = i.id_sp
            WHERE d.id_nhanvien = ?
                AND d.loai_don IN ('tai_quay', 'online')
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = CURDATE()
            ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC, s.tensp ASC
        ");
        $stmt->bind_param("s", $idNhanVien);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getHoaDonBanHang($idDonHang, $idNhanVien = null) {
        $dieuKienNhanVien = $idNhanVien === null ? '' : 'AND d.id_nhanvien = ?';
        $stmt = $this->conn->prepare("
            SELECT d.id, d.id_nhanvien, nv.hoten AS ten_nhanvien, d.loai_don,
                COALESCE(d.thoigian_xacnhan, d.created_at) AS thoigian_ban,
                d.ten_nguoinhan, d.sdt_nguoinhan, d.diachi, d.tongtien, d.thucthu,
                d.phuongthuc_thanhtoan, d.trangthai_thanhtoan, d.trangthai_donhang
            FROM donhang d
            LEFT JOIN nhanvien nv ON nv.id = d.id_nhanvien
            WHERE d.id = ? AND d.loai_don IN ('tai_quay', 'online')
                $dieuKienNhanVien
        ");
        if ($idNhanVien === null) {
            $stmt->bind_param("s", $idDonHang);
        } else {
            $stmt->bind_param("ss", $idDonHang, $idNhanVien);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getChiTietHoaDonBanHang($idDonHang) {
        $stmt = $this->conn->prepare("
            SELECT i.soluong, i.gia, s.tensp, s.donvi
            FROM items_donhang i
            LEFT JOIN sanpham s ON s.id = i.id_sp
            WHERE i.id_donhang = ?
            ORDER BY s.tensp ASC
        ");
        $stmt->bind_param("s", $idDonHang);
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

    public function taoDonHang($idDonHang, $idKhachHang, $idNhanVien, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $phuongThuc, $trangThaiThanhToan, $doAdminTao = false) {
        $stmt = $this->conn->prepare("INSERT INTO donhang (id, id_khachhang, id_nhanvien, do_admin_tao, loai_don, trangthai_donhang, ten_nguoinhan, sdt_nguoinhan, diachi, tongtien, thucthu, phuongthuc_thanhtoan, trangthai_thanhtoan, thoigian_xacnhan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Tại siêu thị', ?, ?, ?, ?, NOW())");
        $dauDonAdmin = $doAdminTao ? 1 : 0;
        $stmt->bind_param("sssissssddss", $idDonHang, $idKhachHang, $idNhanVien, $dauDonAdmin, $loaiDon, $trangThaiDon, $tenKhach, $soDienThoai, $tongTien, $tongTien, $phuongThuc, $trangThaiThanhToan);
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
