<?php

class DiemTichLuyModel {
    private const TIEN_MOI_DIEM = 10000;

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Gọi trong cùng giao dịch với thao tác hoàn tất đơn hàng.
    public function congDiemChoDonHoanTat($idDonHang) {
        $tienMoiDiem = self::TIEN_MOI_DIEM;
        $stmt = $this->conn->prepare("
            SELECT id_khachhang, FLOOR(GREATEST(thucthu, 0) / ?) AS diem
            FROM donhang
            WHERE id = ? AND trangthai_donhang = 'dagiao'
              AND trangthai_thanhtoan = 'dathanhtoan' AND diem_da_cong IS NULL
            FOR UPDATE
        ");
        $stmt->bind_param("is", $tienMoiDiem, $idDonHang);
        $stmt->execute();
        $donHang = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$donHang) {
            return 0;
        }

        $diem = (int) $donHang['diem'];
        $idKhachHang = $donHang['id_khachhang'];
        if ($diem > 0) {
            $stmt = $this->conn->prepare("
                UPDATE khachhang SET diemtichluy = diemtichluy + ?
                WHERE id = ?
            ");
            $stmt->bind_param("is", $diem, $idKhachHang);
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conn->prepare("
                UPDATE khachhang kh
                SET hangthanhvien = COALESCE((
                    SELECT ch.hangthanhvien
                    FROM cau_hinh_thanh_vien ch
                    WHERE ch.diem_nang_hang <= kh.diemtichluy
                      AND FIELD(ch.hangthanhvien, 'Dong', 'Bac', 'Vang', 'KimCuong')
                          > FIELD(kh.hangthanhvien, 'Dong', 'Bac', 'Vang', 'KimCuong')
                    ORDER BY ch.hangthanhvien DESC
                    LIMIT 1
                ), kh.hangthanhvien)
                WHERE kh.id = ?
            ");
            $stmt->bind_param("s", $idKhachHang);
            $stmt->execute();
            $stmt->close();
        }

        $stmt = $this->conn->prepare("UPDATE donhang SET diem_da_cong = ? WHERE id = ?");
        $stmt->bind_param("is", $diem, $idDonHang);
        $stmt->execute();
        $stmt->close();
        return $diem;
    }
}
