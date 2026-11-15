<?php
class CaLamModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDanhSachCa() {
        return $this->conn->query('SELECT id, tenca, giobatdau, gioketthuc, mota FROM calamviec ORDER BY giobatdau');
    }

    public function getCa($id) {
        $stmt = $this->conn->prepare('SELECT id, tenca, giobatdau, gioketthuc, mota FROM calamviec WHERE id = ?');
        $stmt->bind_param('s', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getNhanVienDangLam() {
        return $this->conn->query("
            SELECT nv.id, nv.hoten, nv.chucvu
            FROM nhanvien nv
            JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nv.trangthai = 'danglam' AND nd.trangthai = 'hoatdong'
              AND nd.role IN ('staff', 'storekeeper')
            ORDER BY nv.hoten
        ");
    }

    public function getLichLam($ngayBatDau, $ngayKetThuc) {
        $stmt = $this->conn->prepare("
            SELECT ll.id, ll.id_nhanvien, ll.id_ca, ll.ngaylam,
                   ll.trangthai_diemdanh, ll.thoigian_diemdanh, ll.ghichu,
                   nv.hoten, nv.chucvu, ca.tenca, ca.giobatdau, ca.gioketthuc
            FROM lichlamviec ll
            JOIN nhanvien nv ON nv.id = ll.id_nhanvien
            JOIN calamviec ca ON ca.id = ll.id_ca
            WHERE ll.ngaylam BETWEEN ? AND ?
            ORDER BY ll.ngaylam, ca.giobatdau, nv.hoten
        ");
        $stmt->bind_param('ss', $ngayBatDau, $ngayKetThuc);
        $stmt->execute();
        return $stmt->get_result();
    }

    private function taoMaCaMoi() {
        $result = $this->conn->query("
            SELECT id FROM calamviec
            WHERE id REGEXP '^CA[0-9]+$'
            ORDER BY CAST(SUBSTRING(id, 3) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $row = $result->fetch_assoc();
        $number = $row ? (int) substr($row['id'], 2) + 1 : 1;
        return 'CA' . str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    }

    public function taoCa(array $data) {
        $id = $this->taoMaCaMoi();
        $stmt = $this->conn->prepare('INSERT INTO calamviec (id, tenca, giobatdau, gioketthuc, mota) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $id, $data['tenca'], $data['giobatdau'], $data['gioketthuc'], $data['mota']);
        $stmt->execute();
        return $id;
    }

    public function capNhatCa($id, array $data) {
        $stmt = $this->conn->prepare('UPDATE calamviec SET tenca = ?, giobatdau = ?, gioketthuc = ?, mota = ? WHERE id = ?');
        $stmt->bind_param('sssss', $data['tenca'], $data['giobatdau'], $data['gioketthuc'], $data['mota'], $id);
        $stmt->execute();
        return $stmt->affected_rows > 0 || $this->getCa($id) !== null;
    }

    public function xoaCa($id) {
        $stmt = $this->conn->prepare('SELECT COUNT(*) AS so_lich FROM lichlamviec WHERE id_ca = ?');
        $stmt->bind_param('s', $id);
        $stmt->execute();
        if ((int) $stmt->get_result()->fetch_assoc()['so_lich'] > 0) {
            return false;
        }

        $delete = $this->conn->prepare('DELETE FROM calamviec WHERE id = ?');
        $delete->bind_param('s', $id);
        $delete->execute();
        return $delete->affected_rows > 0;
    }

    public function taoLichLam($idNhanVien, $idCa, $ngayLam) {
        $staff = $this->conn->prepare("
            SELECT id FROM nhanvien
            WHERE id = ? AND trangthai = 'danglam'
        ");
        $staff->bind_param('s', $idNhanVien);
        $staff->execute();
        if (!$staff->get_result()->fetch_assoc()) {
            return 'employee_unavailable';
        }

        $shift = $this->getCa($idCa);
        if (!$shift) {
            return 'shift_missing';
        }

        $overlap = $this->conn->prepare("
            SELECT ll.id
            FROM lichlamviec ll
            JOIN calamviec ca ON ca.id = ll.id_ca
            WHERE ll.id_nhanvien = ? AND ll.ngaylam = ?
              AND ? < ca.gioketthuc AND ? > ca.giobatdau
            LIMIT 1
        ");
        $overlap->bind_param('ssss', $idNhanVien, $ngayLam, $shift['giobatdau'], $shift['gioketthuc']);
        $overlap->execute();
        if ($overlap->get_result()->fetch_assoc()) {
            return 'schedule_overlap';
        }

        $insert = $this->conn->prepare("INSERT INTO lichlamviec (id_nhanvien, id_ca, ngaylam, trangthai_diemdanh) VALUES (?, ?, ?, 'chuadiemdanh')");
        $insert->bind_param('sss', $idNhanVien, $idCa, $ngayLam);
        $insert->execute();
        return 'created';
    }

    public function xoaLichLam($id) {
        $stmt = $this->conn->prepare("
            DELETE FROM lichlamviec
            WHERE id = ? AND ngaylam >= CURDATE()
              AND (trangthai_diemdanh IS NULL OR trangthai_diemdanh = 'chuadiemdanh')
        ");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}