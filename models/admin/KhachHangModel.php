<?php
class KhachHangModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layDanhSach($tuKhoa = '') {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT kh.id, kh.id_taikhoan, kh.hoten, kh.sodienthoai, kh.diachi,
                   kh.ngaysinh, kh.gioitinh, kh.diemtichluy, kh.hangthanhvien,
                   nd.email, nd.trangthai AS trangthai_taikhoan
            FROM khachhang kh
            LEFT JOIN nguoidung nd ON nd.id = kh.id_taikhoan
            WHERE (? = '' OR kh.id LIKE ? OR kh.hoten LIKE ? OR kh.sodienthoai LIKE ? OR nd.email LIKE ?)
            ORDER BY kh.hoten
        ");
        $tuKhoaTimKiem = '%' . $tuKhoa . '%';
        $cauLenh->bind_param('sssss', $tuKhoa, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layKhachHang($maKhachHang) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT kh.id, kh.id_taikhoan, kh.hoten, kh.sodienthoai, kh.diachi,
                   kh.ngaysinh, kh.gioitinh, kh.diemtichluy, kh.hangthanhvien,
                   nd.email, nd.trangthai AS trangthai_taikhoan
            FROM khachhang kh
            LEFT JOIN nguoidung nd ON nd.id = kh.id_taikhoan
            WHERE kh.id = ?
        ");
        $cauLenh->bind_param('s', $maKhachHang);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function emailTonTai($email, $ngoaiTruMaTaiKhoan = '') {
        $cauLenh = $this->ketNoiCSDL->prepare('SELECT id FROM nguoidung WHERE email = ? AND id != ? LIMIT 1');
        $cauLenh->bind_param('ss', $email, $ngoaiTruMaTaiKhoan);
        $cauLenh->execute();
        return $cauLenh->get_result()->num_rows > 0;
    }

    private function taoMaTheoBang($tenBang, $tienTo) {
        if (!in_array($tenBang, ['nguoidung', 'khachhang'], true)) {
            throw new InvalidArgumentException('Bảng tạo mã không hợp lệ.');
        }
        $cauLenh = $this->ketNoiCSDL->prepare("SELECT id FROM `$tenBang` WHERE id LIKE CONCAT(?, '%') ORDER BY CAST(SUBSTRING(id, ?) AS UNSIGNED) DESC LIMIT 1");
        $viTri = strlen($tienTo) + 1;
        $cauLenh->bind_param('si', $tienTo, $viTri);
        $cauLenh->execute();
        $dong = $cauLenh->get_result()->fetch_assoc();
        $soTiepTheo = $dong ? (int) substr($dong['id'], strlen($tienTo)) + 1 : 1;
        return $tienTo . str_pad((string) $soTiepTheo, 2, '0', STR_PAD_LEFT);
    }

    public function tao(array $duLieu) {
        $this->ketNoiCSDL->begin_transaction();
        try {
            $maTaiKhoan = $this->taoMaTheoBang('nguoidung', 'TK');
            $maKhachHang = $this->taoMaTheoBang('khachhang', 'KH');
            $matKhauDaBam = password_hash($duLieu['matkhau'], PASSWORD_DEFAULT);
            $cauLenhTaiKhoan = $this->ketNoiCSDL->prepare("INSERT INTO nguoidung (id, email, matkhau, role, trangthai) VALUES (?, ?, ?, 'customer', 'hoatdong')");
            $cauLenhTaiKhoan->bind_param('sss', $maTaiKhoan, $duLieu['email'], $matKhauDaBam);
            $cauLenhTaiKhoan->execute();

            $cauLenhKhachHang = $this->ketNoiCSDL->prepare("
                INSERT INTO khachhang
                    (id, id_taikhoan, hoten, sodienthoai, diachi, ngaysinh, gioitinh, diemtichluy, hangthanhvien)
                VALUES (?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?)
            ");
            $cauLenhKhachHang->bind_param(
                'sssssssis',
                $maKhachHang,
                $maTaiKhoan,
                $duLieu['hoten'],
                $duLieu['sodienthoai'],
                $duLieu['diachi'],
                $duLieu['ngaysinh'],
                $duLieu['gioitinh'],
                $duLieu['diemtichluy'],
                $duLieu['hangthanhvien']
            );
            $cauLenhKhachHang->execute();
            $this->ketNoiCSDL->commit();
            return $maKhachHang;
        } catch (Throwable $loi) {
            $this->ketNoiCSDL->rollback();
            throw $loi;
        }
    }

    public function capNhat($maKhachHang, array $duLieu) {
        $khachHang = $this->layKhachHang($maKhachHang);
        if (!$khachHang) {
            return false;
        }
        $this->ketNoiCSDL->begin_transaction();
        try {
            if (!empty($khachHang['id_taikhoan'])) {
                $cauLenhTaiKhoan = $this->ketNoiCSDL->prepare('UPDATE nguoidung SET email = ? WHERE id = ?');
                $cauLenhTaiKhoan->bind_param('ss', $duLieu['email'], $khachHang['id_taikhoan']);
                $cauLenhTaiKhoan->execute();
                if ($duLieu['matkhau'] !== '') {
                    $matKhauDaBam = password_hash($duLieu['matkhau'], PASSWORD_DEFAULT);
                    $cauLenhMatKhau = $this->ketNoiCSDL->prepare('UPDATE nguoidung SET matkhau = ? WHERE id = ?');
                    $cauLenhMatKhau->bind_param('ss', $matKhauDaBam, $khachHang['id_taikhoan']);
                    $cauLenhMatKhau->execute();
                }
            }

            $cauLenhKhachHang = $this->ketNoiCSDL->prepare("
                UPDATE khachhang
                SET hoten = ?, sodienthoai = ?, diachi = ?, ngaysinh = NULLIF(?, ''),
                    gioitinh = ?, diemtichluy = ?, hangthanhvien = ?
                WHERE id = ?
            ");
            $cauLenhKhachHang->bind_param(
                'sssssiss',
                $duLieu['hoten'],
                $duLieu['sodienthoai'],
                $duLieu['diachi'],
                $duLieu['ngaysinh'],
                $duLieu['gioitinh'],
                $duLieu['diemtichluy'],
                $duLieu['hangthanhvien'],
                $maKhachHang
            );
            $cauLenhKhachHang->execute();
            $this->ketNoiCSDL->commit();
            return true;
        } catch (Throwable $loi) {
            $this->ketNoiCSDL->rollback();
            throw $loi;
        }
    }

    public function doiTrangThaiTaiKhoan($maKhachHang) {
        $khachHang = $this->layKhachHang($maKhachHang);
        if (!$khachHang || empty($khachHang['id_taikhoan'])) {
            return false;
        }
        $trangThaiMoi = $khachHang['trangthai_taikhoan'] === 'hoatdong' ? 'bikhoa' : 'hoatdong';
        $cauLenh = $this->ketNoiCSDL->prepare("UPDATE nguoidung SET trangthai = ? WHERE id = ? AND role = 'customer'");
        $cauLenh->bind_param('ss', $trangThaiMoi, $khachHang['id_taikhoan']);
        $cauLenh->execute();
        return $trangThaiMoi;
    }
}
