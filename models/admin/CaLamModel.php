<?php
class CaLamModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layDanhSachCaLam() {
        return $this->ketNoiCSDL->query('SELECT id, tenca, giobatdau, gioketthuc, mota FROM calamviec ORDER BY giobatdau');
    }

    public function layCaLam($maCaLam) {
        $cauLenh = $this->ketNoiCSDL->prepare('SELECT id, tenca, giobatdau, gioketthuc, mota FROM calamviec WHERE id = ?');
        $cauLenh->bind_param('s', $maCaLam);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function layNhanVienDangLamViec() {
        return $this->ketNoiCSDL->query("
            SELECT nv.id, nv.hoten, nv.chucvu
            FROM nhanvien nv
            JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nv.trangthai = 'danglam' AND nd.trangthai = 'hoatdong'
              AND nd.role IN ('staff', 'storekeeper')
            ORDER BY nv.hoten
        ");
    }

    public function layDanhSachLichLam($ngayBatDau, $ngayKetThuc) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT ll.id, ll.id_nhanvien, ll.id_ca, ll.ngaylam,
                   ll.trangthai_diemdanh, ll.thoigian_diemdanh, ll.ghichu,
                   nv.hoten, nv.chucvu, ca.tenca, ca.giobatdau, ca.gioketthuc
            FROM lichlamviec ll
            JOIN nhanvien nv ON nv.id = ll.id_nhanvien
            JOIN calamviec ca ON ca.id = ll.id_ca
            WHERE ll.ngaylam BETWEEN ? AND ?
            ORDER BY ll.ngaylam, ca.giobatdau, nv.hoten
        ");
        $cauLenh->bind_param('ss', $ngayBatDau, $ngayKetThuc);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    private function taoMaCaLam() {
        $ketQua = $this->ketNoiCSDL->query("
            SELECT id FROM calamviec
            WHERE id REGEXP '^CA[0-9]+$'
            ORDER BY CAST(SUBSTRING(id, 3) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $dong = $ketQua->fetch_assoc();
        $soTiepTheo = $dong ? (int) substr($dong['id'], 2) + 1 : 1;
        return 'CA' . str_pad((string) $soTiepTheo, 2, '0', STR_PAD_LEFT);
    }

    public function taoCaLam(array $duLieuCaLam) {
        $maCaLam = $this->taoMaCaLam();
        $cauLenh = $this->ketNoiCSDL->prepare('INSERT INTO calamviec (id, tenca, giobatdau, gioketthuc, mota) VALUES (?, ?, ?, ?, ?)');
        $cauLenh->bind_param('sssss', $maCaLam, $duLieuCaLam['tenca'], $duLieuCaLam['giobatdau'], $duLieuCaLam['gioketthuc'], $duLieuCaLam['mota']);
        $cauLenh->execute();
        return $maCaLam;
    }

    public function capNhatCaLam($maCaLam, array $duLieuCaLam) {
        $cauLenh = $this->ketNoiCSDL->prepare('UPDATE calamviec SET tenca = ?, giobatdau = ?, gioketthuc = ?, mota = ? WHERE id = ?');
        $cauLenh->bind_param('sssss', $duLieuCaLam['tenca'], $duLieuCaLam['giobatdau'], $duLieuCaLam['gioketthuc'], $duLieuCaLam['mota'], $maCaLam);
        $cauLenh->execute();
        return $cauLenh->affected_rows > 0 || $this->layCaLam($maCaLam) !== null;
    }

    public function xoaCaLam($maCaLam) {
        $cauLenh = $this->ketNoiCSDL->prepare('SELECT COUNT(*) AS schedule_count FROM lichlamviec WHERE id_ca = ?');
        $cauLenh->bind_param('s', $maCaLam);
        $cauLenh->execute();
        if ((int) $cauLenh->get_result()->fetch_assoc()['schedule_count'] > 0) {
            return false;
        }

        $cauLenhXoa = $this->ketNoiCSDL->prepare('DELETE FROM calamviec WHERE id = ?');
        $cauLenhXoa->bind_param('s', $maCaLam);
        $cauLenhXoa->execute();
        return $cauLenhXoa->affected_rows > 0;
    }

    public function taoLichLam($maNhanVien, $maCaLam, $ngayLam) {
        $cauLenhNhanVien = $this->ketNoiCSDL->prepare("
            SELECT id FROM nhanvien
            WHERE id = ? AND trangthai = 'danglam'
        ");
        $cauLenhNhanVien->bind_param('s', $maNhanVien);
        $cauLenhNhanVien->execute();
        if (!$cauLenhNhanVien->get_result()->fetch_assoc()) {
            return 'nhan_vien_khong_kha_dung';
        }

        $caLam = $this->layCaLam($maCaLam);
        if (!$caLam) {
            return 'khong_tim_thay_ca';
        }

        $cauLenhKiemTraTrung = $this->ketNoiCSDL->prepare("
            SELECT ll.id
            FROM lichlamviec ll
            JOIN calamviec ca ON ca.id = ll.id_ca
            WHERE ll.id_nhanvien = ? AND ll.ngaylam = ?
              AND ? < ca.gioketthuc AND ? > ca.giobatdau
            LIMIT 1
        ");
        $cauLenhKiemTraTrung->bind_param('ssss', $maNhanVien, $ngayLam, $caLam['giobatdau'], $caLam['gioketthuc']);
        $cauLenhKiemTraTrung->execute();
        if ($cauLenhKiemTraTrung->get_result()->fetch_assoc()) {
            return 'lich_bi_trung';
        }

        $cauLenhChen = $this->ketNoiCSDL->prepare("INSERT INTO lichlamviec (id_nhanvien, id_ca, ngaylam, trangthai_diemdanh) VALUES (?, ?, ?, 'chuadiemdanh')");
        $cauLenhChen->bind_param('sss', $maNhanVien, $maCaLam, $ngayLam);
        $cauLenhChen->execute();
        return 'da_tao';
    }

    public function xoaLichLam($maLichLam) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            DELETE FROM lichlamviec
            WHERE id = ? AND ngaylam >= CURDATE()
              AND (trangthai_diemdanh IS NULL OR trangthai_diemdanh = 'chuadiemdanh')
        ");
        $cauLenh->bind_param('i', $maLichLam);
        $cauLenh->execute();
        return $cauLenh->affected_rows > 0;
    }
}