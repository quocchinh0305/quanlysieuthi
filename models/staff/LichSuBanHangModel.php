<?php

class LichSuBanHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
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
                AND DATE(COALESCE(thoigian_xacnhan, created_at)) = COALESCE(?, CURDATE())
        ");
        $stmt->bind_param("ss", $idNhanVien, $ngay);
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
                        AND d.trangthai_donhang <> 'dahuy'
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
                    AND d.trangthai_donhang <> 'dahuy'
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
                AND d.trangthai_donhang <> 'dahuy'
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = COALESCE(?, CURDATE())
            ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC
        ");
        $stmt->bind_param("ss", $idNhanVien, $ngay);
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
                        AND d.trangthai_donhang <> 'dahuy'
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
                    AND d.trangthai_donhang <> 'dahuy'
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
                AND d.trangthai_donhang <> 'dahuy'
                AND DATE(COALESCE(d.thoigian_xacnhan, d.created_at)) = COALESCE(?, CURDATE())
            ORDER BY COALESCE(d.thoigian_xacnhan, d.created_at) DESC, s.tensp ASC
        ");
        $stmt->bind_param("ss", $idNhanVien, $ngay);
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
}
