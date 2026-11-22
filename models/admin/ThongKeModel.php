<?php
class ThongKeModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layTongQuanDoanhThu($ngayBatDau, $ngayKetThuc) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT COALESCE(SUM(thucthu), 0) AS tong_doanhthu, COUNT(id) AS tong_donhang
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND COALESCE(thoigian_xacnhan, created_at) >= ?
              AND COALESCE(thoigian_xacnhan, created_at) < DATE_ADD(?, INTERVAL 1 DAY)
        ");
        $cauLenh->bind_param('ss', $ngayBatDau, $ngayKetThuc);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function layDoanhThuHangNgay($ngayBatDau, $ngayKetThuc) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT DATE(COALESCE(thoigian_xacnhan, created_at)) AS ngay, SUM(thucthu) AS doanhthu, COUNT(id) AS sodon
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND COALESCE(thoigian_xacnhan, created_at) >= ?
              AND COALESCE(thoigian_xacnhan, created_at) < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY DATE(COALESCE(thoigian_xacnhan, created_at))
            ORDER BY ngay DESC
        ");
        $cauLenh->bind_param('ss', $ngayBatDau, $ngayKetThuc);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layDoanhThuTheoLoaiDon($ngayBatDau, $ngayKetThuc) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT loai_don, SUM(thucthu) AS doanhthu, COUNT(id) AS sodon
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND COALESCE(thoigian_xacnhan, created_at) >= ?
              AND COALESCE(thoigian_xacnhan, created_at) < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY loai_don
            ORDER BY loai_don
        ");
        $cauLenh->bind_param('ss', $ngayBatDau, $ngayKetThuc);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layChiSoVanHanh() {
        return $this->ketNoiCSDL->query("
            SELECT
                (SELECT COUNT(*) FROM nhanvien WHERE trangthai = 'danglam') AS nhanvien_danglam,
                (SELECT COUNT(*) FROM sanpham WHERE trangthai = 'dangban') AS sanpham_dangban,
                (SELECT COUNT(*) FROM donhang WHERE trangthai_donhang = 'choxacnhan') AS don_cho_xacnhan
        ")->fetch_assoc();
    }

    public function layDoanhThuTheoThang($soThang = 12) {
        $soThang = max(1, min(24, (int) $soThang));
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT DATE_FORMAT(COALESCE(thoigian_xacnhan, created_at), '%Y-%m') AS thang,
                   SUM(thucthu) AS doanhthu,
                   COUNT(id) AS sodon
            FROM donhang
            WHERE trangthai_thanhtoan = 'dathanhtoan'
              AND trangthai_donhang <> 'dahuy'
              AND COALESCE(thoigian_xacnhan, created_at) >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL ? MONTH), '%Y-%m-01')
            GROUP BY DATE_FORMAT(COALESCE(thoigian_xacnhan, created_at), '%Y-%m')
            ORDER BY thang ASC
        ");
        $cauLenh->bind_param('i', $soThang);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layNhatKyThaoTac($gioiHan = 200) {
        $gioiHan = max(1, min(500, (int) $gioiHan));
        $ketQua = $this->ketNoiCSDL->query("
            SELECT nk.*, nd.email
            FROM nhatky_thao_tac nk
            LEFT JOIN nguoidung nd ON nd.id = nk.id_nguoidung
            ORDER BY nk.created_at DESC
            LIMIT $gioiHan
        ");
        return $ketQua;
    }
}
