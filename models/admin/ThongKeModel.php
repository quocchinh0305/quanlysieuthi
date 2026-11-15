<?php
class ThongKeModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getTongQuanDoanhThu($from, $to) {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(thucthu), 0) AS tong_doanhthu, COUNT(id) AS tong_donhang
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
        ");
        $stmt->bind_param('ss', $from, $to);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDoanhThuTheoNgay($from, $to) {
        $stmt = $this->db->prepare("
            SELECT DATE(created_at) AS ngay, SUM(thucthu) AS doanhthu, COUNT(id) AS sodon
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY DATE(created_at)
            ORDER BY ngay DESC
        ");
        $stmt->bind_param('ss', $from, $to);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getDoanhThuTheoLoaiDon($from, $to) {
        $stmt = $this->db->prepare("
            SELECT loai_don, SUM(thucthu) AS doanhthu, COUNT(id) AS sodon
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY loai_don
            ORDER BY loai_don
        ");
        $stmt->bind_param('ss', $from, $to);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getChiSoVanHanh() {
        return $this->db->query("
            SELECT
                (SELECT COUNT(*) FROM nhanvien WHERE trangthai = 'danglam') AS nhanvien_danglam,
                (SELECT COUNT(*) FROM sanpham WHERE trangthai = 'dangban') AS sanpham_dangban,
                (SELECT COUNT(*) FROM donhang WHERE trangthai_donhang = 'choxacnhan') AS don_cho_xacnhan
        ")->fetch_assoc();
    }
}
