<?php
class KhachHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getThongTinKhachHang($id) {
        $stmt = $this->conn->prepare("SELECT k.*, n.email FROM khachhang k LEFT JOIN nguoidung n ON k.id_taikhoan = n.id WHERE k.id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function capNhatThongTin($hoTen, $soDienThoai, $diaChi, $id) {
        $stmt = $this->conn->prepare("UPDATE khachhang SET hoten = ?, sodienthoai = ?, diachi = ? WHERE id = ?");
        $stmt->bind_param("ssss", $hoTen, $soDienThoai, $diaChi, $id);
        return $stmt->execute();
    }

    public function doiMatKhau($idKhachHang, $idTaiKhoan, $matKhauHienTai, $matKhauMoi) {
        $stmt = $this->conn->prepare("
            SELECT nd.matkhau
            FROM nguoidung nd
            INNER JOIN khachhang kh ON kh.id_taikhoan = nd.id
            WHERE kh.id = ? AND nd.id = ? AND nd.role = 'customer'
            LIMIT 1
        ");
        $stmt->bind_param("ss", $idKhachHang, $idTaiKhoan);
        $stmt->execute();
        $taiKhoan = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$taiKhoan) {
            return false;
        }

        $thongTinHash = password_get_info($taiKhoan['matkhau']);
        $matKhauDaMaHoa = isset($thongTinHash['algoName']) && $thongTinHash['algoName'] !== 'unknown';
        $matKhauHopLe = $matKhauDaMaHoa
            ? password_verify($matKhauHienTai, $taiKhoan['matkhau'])
            : hash_equals($taiKhoan['matkhau'], $matKhauHienTai);

        if (!$matKhauHopLe) {
            return false;
        }

        $matKhauMaHoa = password_hash($matKhauMoi, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("
            UPDATE nguoidung
            SET matkhau = ?
            WHERE id = ? AND role = 'customer'
                AND EXISTS (
                    SELECT 1 FROM khachhang
                    WHERE khachhang.id = ? AND khachhang.id_taikhoan = nguoidung.id
                )
        ");
        $stmt->bind_param("sss", $matKhauMaHoa, $idTaiKhoan, $idKhachHang);
        $thanhCong = $stmt->execute() && $stmt->affected_rows === 1;
        $stmt->close();

        return $thanhCong;
    }

    public function xoaTaiKhoanKhachHang($idKhachHang, $idTaiKhoan) {
        $stmt = $this->conn->prepare("DELETE FROM khachhang WHERE id = ?");
        $stmt->bind_param("s", $idKhachHang);
        $stmt->execute();

        $stmt = $this->conn->prepare("DELETE FROM nguoidung WHERE id = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
    }
}
?>
