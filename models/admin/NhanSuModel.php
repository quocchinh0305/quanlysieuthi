<?php
class NhanSuModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDanhSachNhanVien($keyword = '') {
        $sql = "
            SELECT nv.id, nv.id_taikhoan, nv.hoten, nv.sodienthoai, nv.cccd,
                   nv.diachi, nv.ngaysinh, nv.gioitinh, nv.chucvu,
                   nv.luong_coban, nv.ngayvaolam, nv.trangthai,
                   nd.email, nd.role, nd.trangthai AS trangthai_taikhoan
            FROM nhanvien nv
            JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nd.role IN ('staff', 'storekeeper')
              AND (? = '' OR nv.id LIKE ? OR nv.hoten LIKE ? OR nd.email LIKE ? OR nv.sodienthoai LIKE ?)
            ORDER BY nv.trangthai, nv.hoten
        ";
        $stmt = $this->conn->prepare($sql);
        $term = '%' . $keyword . '%';
        $stmt->bind_param('sssss', $keyword, $term, $term, $term, $term);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getNhanVien($id) {
        $stmt = $this->conn->prepare("
            SELECT nv.id, nv.id_taikhoan, nv.hoten, nv.sodienthoai, nv.cccd,
                   nv.diachi, nv.ngaysinh, nv.gioitinh, nv.chucvu,
                   nv.luong_coban, nv.ngayvaolam, nv.trangthai,
                   nd.email, nd.role, nd.trangthai AS trangthai_taikhoan
            FROM nhanvien nv
            JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nv.id = ? AND nd.role IN ('staff', 'storekeeper')
        ");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function emailDaTonTai($email, $idTaiKhoan = '') {
        $stmt = $this->conn->prepare('SELECT id FROM nguoidung WHERE email = ? AND id != ? LIMIT 1');
        $stmt->bind_param('ss', $email, $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function cccdDaTonTai($cccd, $idNhanVien = '') {
        $stmt = $this->conn->prepare('SELECT id FROM nhanvien WHERE cccd = ? AND id != ? LIMIT 1');
        $stmt->bind_param('ss', $cccd, $idNhanVien);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    private function taoMaMoi($table, $prefix) {
        if (!in_array($table, ['nguoidung', 'nhanvien'], true)) {
            throw new InvalidArgumentException('Bảng tạo mã không hợp lệ.');
        }

        $sql = "SELECT id FROM `$table` WHERE id LIKE CONCAT(?, '%') ORDER BY CAST(SUBSTRING(id, ?) AS UNSIGNED) DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $offset = strlen($prefix) + 1;
        $stmt->bind_param('si', $prefix, $offset);
        $stmt->execute();
        $lastId = $stmt->get_result()->fetch_assoc();
        $number = $lastId ? (int) substr($lastId['id'], strlen($prefix)) + 1 : 1;

        return $prefix . str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    }

    public function themNhanVien(array $data) {
        $this->conn->begin_transaction();
        try {
            $idTaiKhoan = $this->taoMaMoi('nguoidung', 'TK');
            $idNhanVien = $this->taoMaMoi('nhanvien', 'NV');
            $hash = password_hash($data['matkhau'], PASSWORD_DEFAULT);
            $accountStatus = $data['trangthai'] === 'danglam' ? 'hoatdong' : 'bikhoa';

            $account = $this->conn->prepare("INSERT INTO nguoidung (id, email, matkhau, role, trangthai) VALUES (?, ?, ?, ?, ?)");
            $account->bind_param('sssss', $idTaiKhoan, $data['email'], $hash, $data['role'], $accountStatus);
            $account->execute();

            $employee = $this->conn->prepare("
                INSERT INTO nhanvien
                    (id, id_taikhoan, hoten, sodienthoai, cccd, diachi, ngaysinh, gioitinh, chucvu, luong_coban, ngayvaolam, trangthai)
                VALUES (?, ?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?, ?)
            ");
            $employee->bind_param(
                'sssssssssdss',
                $idNhanVien,
                $idTaiKhoan,
                $data['hoten'],
                $data['sodienthoai'],
                $data['cccd'],
                $data['diachi'],
                $data['ngaysinh'],
                $data['gioitinh'],
                $data['chucvu'],
                $data['luong_coban'],
                $data['ngayvaolam'],
                $data['trangthai']
            );
            $employee->execute();
            $this->conn->commit();
            return $idNhanVien;
        } catch (Throwable $error) {
            $this->conn->rollback();
            throw $error;
        }
    }

    public function capNhatNhanVien($id, array $data) {
        $nhanVien = $this->getNhanVien($id);
        if (!$nhanVien) {
            return false;
        }

        $this->conn->begin_transaction();
        try {
            $accountStatus = $data['trangthai'] === 'danglam' ? 'hoatdong' : 'bikhoa';
            $account = $this->conn->prepare('UPDATE nguoidung SET email = ?, role = ?, trangthai = ? WHERE id = ?');
            $account->bind_param('ssss', $data['email'], $data['role'], $accountStatus, $nhanVien['id_taikhoan']);
            $account->execute();

            if ($data['matkhau'] !== '') {
                $hash = password_hash($data['matkhau'], PASSWORD_DEFAULT);
                $password = $this->conn->prepare('UPDATE nguoidung SET matkhau = ? WHERE id = ?');
                $password->bind_param('ss', $hash, $nhanVien['id_taikhoan']);
                $password->execute();
            }

            $employee = $this->conn->prepare("
                UPDATE nhanvien
                SET hoten = ?, sodienthoai = ?, cccd = ?, diachi = ?,
                    ngaysinh = NULLIF(?, ''), gioitinh = ?, chucvu = ?,
                    luong_coban = ?, ngayvaolam = ?, trangthai = ?
                WHERE id = ?
            ");
            $employee->bind_param(
                'sssssssdsss',
                $data['hoten'],
                $data['sodienthoai'],
                $data['cccd'],
                $data['diachi'],
                $data['ngaysinh'],
                $data['gioitinh'],
                $data['chucvu'],
                $data['luong_coban'],
                $data['ngayvaolam'],
                $data['trangthai'],
                $id
            );
            $employee->execute();
            $this->conn->commit();
            return true;
        } catch (Throwable $error) {
            $this->conn->rollback();
            throw $error;
        }
    }

    public function ngungTaiKhoanNhanVien($id) {
        $nhanVien = $this->getNhanVien($id);
        if (!$nhanVien) {
            return false;
        }

        $this->conn->begin_transaction();
        try {
            $employee = $this->conn->prepare("UPDATE nhanvien SET trangthai = 'danghiviec' WHERE id = ?");
            $employee->bind_param('s', $id);
            $employee->execute();
            $account = $this->conn->prepare("UPDATE nguoidung SET trangthai = 'bikhoa' WHERE id = ?");
            $account->bind_param('s', $nhanVien['id_taikhoan']);
            $account->execute();
            $this->conn->commit();
            return true;
        } catch (Throwable $error) {
            $this->conn->rollback();
            throw $error;
        }
    }
}