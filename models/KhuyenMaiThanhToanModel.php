<?php

class KhuyenMaiThanhToanModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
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
            UPDATE phieu_giam_gia
            SET soluongdadung = soluongdadung + 1
            WHERE id = ? AND soluongdadung < soluong
              AND trangthai = 'hoatdong' AND NOW() BETWEEN batdau AND ketthuc
        ");
        $stmt->bind_param("i", $idPhieu);
        $stmt->execute();
        $daGiuLuot = $stmt->affected_rows === 1;
        $stmt->close();
        if (!$daGiuLuot) {
            throw new DomainException('Mã giảm giá đã hết hạn hoặc hết lượt sử dụng.');
        }

        $stmt = $this->conn->prepare("
            SELECT id FROM phieu_giam_gia_sudung
            WHERE id_phieu = ? AND id_khachhang = ?
            LIMIT 1 FOR UPDATE
        ");
        $stmt->bind_param("is", $idPhieu, $idKhachHang);
        $stmt->execute();
        $daSuDung = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if ($daSuDung) {
            throw new DomainException('Khách hàng đã sử dụng mã giảm giá này rồi.');
        }

        $stmt = $this->conn->prepare("
            INSERT INTO phieu_giam_gia_sudung (id_phieu, id_khachhang, id_donhang, sotiengiam)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("issd", $idPhieu, $idKhachHang, $idDonHang, $soTienGiam);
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

    public function layChuongTrinhCongKhaiDangHoatDong() {
        $stmt = $this->conn->prepare("\n            SELECT * FROM khuyen_mai\n            WHERE trangthai = 'hoatdong' AND hangthanhvien = 'TatCa'\n              AND NOW() BETWEEN batdau AND ketthuc\n            ORDER BY ketthuc ASC, phan_tram_giam DESC\n        ");
        $stmt->execute();
        $danhSach = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $danhSach;
    }

    public function layMaGiamGiaCongKhaiDangHoatDong() {
        $stmt = $this->conn->prepare("\n            SELECT * FROM phieu_giam_gia\n            WHERE trangthai = 'hoatdong' AND hangthanhvien = 'TatCa'\n              AND NOW() BETWEEN batdau AND ketthuc\n              AND soluongdadung < soluong\n            ORDER BY ketthuc ASC, phan_tram_giam DESC\n        ");
        $stmt->execute();
        $danhSach = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $danhSach;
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

    public function tinhGiamTuDong($idKhachHang, $tamTinh) {
        $hang = $this->layGiamGiaThanhVien($idKhachHang);
        $chuongTrinh = $this->layChuongTrinhKhuyenMaiTotNhat($idKhachHang, $tamTinh);
        $phanTramHang = max(0, (float) ($hang['phan_tram_giam'] ?? 0));
        $phanTramChuongTrinh = (float) ($chuongTrinh['phan_tram_giam'] ?? 0);

        return [
            'hang' => $hang,
            'chuong_trinh' => $chuongTrinh,
            'phan_tram_hang' => $phanTramHang,
            'phan_tram_chuong_trinh' => $phanTramChuongTrinh,
            'giam_hang' => round($tamTinh * $phanTramHang / 100),
            'giam_chuong_trinh' => round($tamTinh * $phanTramChuongTrinh / 100)
        ];
    }
}
