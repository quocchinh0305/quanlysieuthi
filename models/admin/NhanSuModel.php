<?php
class NhanSuModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layDanhSachNhanVien($tuKhoa = '') {
        $cauTruyVan = "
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
        $cauLenh = $this->ketNoiCSDL->prepare($cauTruyVan);
        $tuKhoaTimKiem = '%' . $tuKhoa . '%';
        $cauLenh->bind_param('sssss', $tuKhoa, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layNhanVien($maNhanVien) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT nv.id, nv.id_taikhoan, nv.hoten, nv.sodienthoai, nv.cccd,
                   nv.diachi, nv.ngaysinh, nv.gioitinh, nv.chucvu,
                   nv.luong_coban, nv.ngayvaolam, nv.trangthai,
                   nd.email, nd.role, nd.trangthai AS trangthai_taikhoan
            FROM nhanvien nv
            JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nv.id = ? AND nd.role IN ('staff', 'storekeeper')
        ");
        $cauLenh->bind_param('s', $maNhanVien);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function emailTonTai($diaChiEmail, $ngoaiTruMaTaiKhoan = '') {
        $cauLenh = $this->ketNoiCSDL->prepare('SELECT id FROM nguoidung WHERE email = ? AND id != ? LIMIT 1');
        $cauLenh->bind_param('ss', $diaChiEmail, $ngoaiTruMaTaiKhoan);
        $cauLenh->execute();
        return $cauLenh->get_result()->num_rows > 0;
    }

    public function soCCCDTonTai($soCCCD, $ngoaiTruMaNhanVien = '') {
        $cauLenh = $this->ketNoiCSDL->prepare('SELECT id FROM nhanvien WHERE cccd = ? AND id != ? LIMIT 1');
        $cauLenh->bind_param('ss', $soCCCD, $ngoaiTruMaNhanVien);
        $cauLenh->execute();
        return $cauLenh->get_result()->num_rows > 0;
    }

    private function taoMaTheoBang($tenBang, $tienTo) {
        if (!in_array($tenBang, ['nguoidung', 'nhanvien'], true)) {
            throw new InvalidArgumentException('Bảng tạo mã không hợp lệ.');
        }

        $cauTruyVan = "SELECT id FROM `$tenBang` WHERE id LIKE CONCAT(?, '%') ORDER BY CAST(SUBSTRING(id, ?) AS UNSIGNED) DESC LIMIT 1";
        $cauLenh = $this->ketNoiCSDL->prepare($cauTruyVan);
        $viTri = strlen($tienTo) + 1;
        $cauLenh->bind_param('si', $tienTo, $viTri);
        $cauLenh->execute();
        $maGanNhat = $cauLenh->get_result()->fetch_assoc();
        $soTiepTheo = $maGanNhat ? (int) substr($maGanNhat['id'], strlen($tienTo)) + 1 : 1;

        return $tienTo . str_pad((string) $soTiepTheo, 2, '0', STR_PAD_LEFT);
    }

    public function taoNhanVien(array $duLieuNhanVien) {
        $this->ketNoiCSDL->begin_transaction();
        try {
            $maTaiKhoan = $this->taoMaTheoBang('nguoidung', 'TK');
            $maNhanVien = $this->taoMaTheoBang('nhanvien', 'NV');
            $matKhauDaBam = password_hash($duLieuNhanVien['matkhau'], PASSWORD_DEFAULT);
            $trangThaiTaiKhoan = $duLieuNhanVien['trangthai'] === 'danglam' ? 'hoatdong' : 'bikhoa';

            $cauLenhTaiKhoan = $this->ketNoiCSDL->prepare("INSERT INTO nguoidung (id, email, matkhau, role, trangthai) VALUES (?, ?, ?, ?, ?)");
            $cauLenhTaiKhoan->bind_param('sssss', $maTaiKhoan, $duLieuNhanVien['email'], $matKhauDaBam, $duLieuNhanVien['role'], $trangThaiTaiKhoan);
            $cauLenhTaiKhoan->execute();

            $cauLenhNhanVien = $this->ketNoiCSDL->prepare("
                INSERT INTO nhanvien
                    (id, id_taikhoan, hoten, sodienthoai, cccd, diachi, ngaysinh, gioitinh, chucvu, luong_coban, ngayvaolam, trangthai)
                VALUES (?, ?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?, ?)
            ");
            $cauLenhNhanVien->bind_param(
                'sssssssssdss',
                $maNhanVien,
                $maTaiKhoan,
                $duLieuNhanVien['hoten'],
                $duLieuNhanVien['sodienthoai'],
                $duLieuNhanVien['cccd'],
                $duLieuNhanVien['diachi'],
                $duLieuNhanVien['ngaysinh'],
                $duLieuNhanVien['gioitinh'],
                $duLieuNhanVien['chucvu'],
                $duLieuNhanVien['luong_coban'],
                $duLieuNhanVien['ngayvaolam'],
                $duLieuNhanVien['trangthai']
            );
            $cauLenhNhanVien->execute();
            $this->ketNoiCSDL->commit();
            return $maNhanVien;
        } catch (Throwable $loi) {
            $this->ketNoiCSDL->rollback();
            throw $loi;
        }
    }

    public function capNhatNhanVien($maNhanVien, array $duLieuNhanVien) {
        $banGhiNhanVien = $this->layNhanVien($maNhanVien);
        if (!$banGhiNhanVien) {
            return false;
        }

        $this->ketNoiCSDL->begin_transaction();
        try {
            $trangThaiTaiKhoan = $duLieuNhanVien['trangthai'] === 'danglam' ? 'hoatdong' : 'bikhoa';
            $cauLenhTaiKhoan = $this->ketNoiCSDL->prepare('UPDATE nguoidung SET email = ?, role = ?, trangthai = ? WHERE id = ?');
            $cauLenhTaiKhoan->bind_param('ssss', $duLieuNhanVien['email'], $duLieuNhanVien['role'], $trangThaiTaiKhoan, $banGhiNhanVien['id_taikhoan']);
            $cauLenhTaiKhoan->execute();

            if ($duLieuNhanVien['matkhau'] !== '') {
                $matKhauDaBam = password_hash($duLieuNhanVien['matkhau'], PASSWORD_DEFAULT);
                $cauLenhMatKhau = $this->ketNoiCSDL->prepare('UPDATE nguoidung SET matkhau = ? WHERE id = ?');
                $cauLenhMatKhau->bind_param('ss', $matKhauDaBam, $banGhiNhanVien['id_taikhoan']);
                $cauLenhMatKhau->execute();
            }

            $cauLenhNhanVien = $this->ketNoiCSDL->prepare("
                UPDATE nhanvien
                SET hoten = ?, sodienthoai = ?, cccd = ?, diachi = ?,
                    ngaysinh = NULLIF(?, ''), gioitinh = ?, chucvu = ?,
                    luong_coban = ?, ngayvaolam = ?, trangthai = ?
                WHERE id = ?
            ");
            $cauLenhNhanVien->bind_param(
                'sssssssdsss',
                $duLieuNhanVien['hoten'],
                $duLieuNhanVien['sodienthoai'],
                $duLieuNhanVien['cccd'],
                $duLieuNhanVien['diachi'],
                $duLieuNhanVien['ngaysinh'],
                $duLieuNhanVien['gioitinh'],
                $duLieuNhanVien['chucvu'],
                $duLieuNhanVien['luong_coban'],
                $duLieuNhanVien['ngayvaolam'],
                $duLieuNhanVien['trangthai'],
                $maNhanVien
            );
            $cauLenhNhanVien->execute();
            $this->ketNoiCSDL->commit();
            return true;
        } catch (Throwable $loi) {
            $this->ketNoiCSDL->rollback();
            throw $loi;
        }
    }

    public function ketThucCongTacNhanVien($maNhanVien) {
        $banGhiNhanVien = $this->layNhanVien($maNhanVien);
        if (!$banGhiNhanVien) {
            return false;
        }

        $this->ketNoiCSDL->begin_transaction();
        try {
            $cauLenhNhanVien = $this->ketNoiCSDL->prepare("UPDATE nhanvien SET trangthai = 'danghiviec' WHERE id = ?");
            $cauLenhNhanVien->bind_param('s', $maNhanVien);
            $cauLenhNhanVien->execute();
            $cauLenhTaiKhoan = $this->ketNoiCSDL->prepare("UPDATE nguoidung SET trangthai = 'bikhoa' WHERE id = ?");
            $cauLenhTaiKhoan->bind_param('s', $banGhiNhanVien['id_taikhoan']);
            $cauLenhTaiKhoan->execute();
            $this->ketNoiCSDL->commit();
            return true;
        } catch (Throwable $loi) {
            $this->ketNoiCSDL->rollback();
            throw $loi;
        }
    }
}