<?php
class KhuyenMaiModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function layCauHinhThanhVien() {
        return $this->conn->query("
            SELECT hangthanhvien, diem_nang_hang, phan_tram_giam
            FROM cau_hinh_thanh_vien
            ORDER BY CASE hangthanhvien
                WHEN 'Dong' THEN 1
                WHEN 'Bac' THEN 2
                WHEN 'Vang' THEN 3
                WHEN 'KimCuong' THEN 4
            END
        ");
    }

    public function capNhatCauHinhThanhVien($hang, $diem, $phanTram) {
        $stmt = $this->conn->prepare("
            UPDATE cau_hinh_thanh_vien
            SET diem_nang_hang = ?, phan_tram_giam = ?
            WHERE hangthanhvien = ?
        ");
        $stmt->bind_param("ids", $diem, $phanTram, $hang);
        return $stmt->execute();
    }

    public function layDanhSachKhuyenMai() {
        return $this->conn->query("SELECT * FROM khuyen_mai ORDER BY batdau DESC, id DESC");
    }

    public function layDanhSachPhieu() {
        return $this->conn->query("SELECT * FROM phieu_giam_gia ORDER BY batdau DESC, id DESC");
    }

    public function luuKhuyenMai($duLieu) {
        $stmt = $this->conn->prepare("
            INSERT INTO khuyen_mai
                (tenchuongtrinh, hangthanhvien, phan_tram_giam, dontoithieu, batdau, ketthuc, trangthai)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssddsss",
            $duLieu['tenchuongtrinh'],
            $duLieu['hangthanhvien'],
            $duLieu['phan_tram_giam'],
            $duLieu['dontoithieu'],
            $duLieu['batdau'],
            $duLieu['ketthuc'],
            $duLieu['trangthai']
        );
        return $stmt->execute();
    }

    public function luuPhieu($duLieu) {
        $stmt = $this->conn->prepare("
            INSERT INTO phieu_giam_gia
                (ma, hangthanhvien, phan_tram_giam, dontoithieu, batdau, ketthuc, soluong, trangthai)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssddssis",
            $duLieu['ma'],
            $duLieu['hangthanhvien'],
            $duLieu['phan_tram_giam'],
            $duLieu['dontoithieu'],
            $duLieu['batdau'],
            $duLieu['ketthuc'],
            $duLieu['soluong'],
            $duLieu['trangthai']
        );
        return $stmt->execute();
    }

    public function doiTrangThaiKhuyenMai($id) {
        $stmt = $this->conn->prepare("
            UPDATE khuyen_mai
            SET trangthai = IF(trangthai = 'hoatdong', 'tamdung', 'hoatdong')
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function doiTrangThaiPhieu($id) {
        $stmt = $this->conn->prepare("
            UPDATE phieu_giam_gia
            SET trangthai = IF(trangthai = 'hoatdong', 'tamdung', 'hoatdong')
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function maPhieuTonTai($ma) {
        $stmt = $this->conn->prepare("SELECT id FROM phieu_giam_gia WHERE ma = ?");
        $stmt->bind_param("s", $ma);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
