<?php
class NhaCungCapModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layDanhSach($tuKhoa = '') {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT id, tennhacungcap, sodienthoai, diachi
            FROM nhacungcap
            WHERE (? = '' OR id LIKE ? OR tennhacungcap LIKE ? OR sodienthoai LIKE ?)
            ORDER BY tennhacungcap
        ");
        $tuKhoaTimKiem = '%' . $tuKhoa . '%';
        $cauLenh->bind_param('ssss', $tuKhoa, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function layNhaCungCap($maNhaCungCap) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT id, tennhacungcap, sodienthoai, diachi
            FROM nhacungcap
            WHERE id = ?
        ");
        $cauLenh->bind_param('s', $maNhaCungCap);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function tenDaTonTai($tenNhaCungCap, $ngoaiTruMa = '') {
        $cauLenh = $this->ketNoiCSDL->prepare("
            SELECT id FROM nhacungcap
            WHERE tennhacungcap = ? AND id != ?
            LIMIT 1
        ");
        $cauLenh->bind_param('ss', $tenNhaCungCap, $ngoaiTruMa);
        $cauLenh->execute();
        return $cauLenh->get_result()->num_rows > 0;
    }

    private function taoMaNhaCungCap() {
        $ketQua = $this->ketNoiCSDL->query("
            SELECT id FROM nhacungcap
            WHERE id REGEXP '^NCC[0-9]+$'
            ORDER BY CAST(SUBSTRING(id, 4) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $dong = $ketQua->fetch_assoc();
        $soTiepTheo = $dong ? (int) substr($dong['id'], 3) + 1 : 1;
        return 'NCC' . str_pad((string) $soTiepTheo, 2, '0', STR_PAD_LEFT);
    }

    public function tao(array $duLieu) {
        $ma = $this->taoMaNhaCungCap();
        $cauLenh = $this->ketNoiCSDL->prepare("
            INSERT INTO nhacungcap (id, tennhacungcap, sodienthoai, diachi)
            VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''))
        ");
        $cauLenh->bind_param(
            'ssss',
            $ma,
            $duLieu['tennhacungcap'],
            $duLieu['sodienthoai'],
            $duLieu['diachi']
        );
        $cauLenh->execute();
        return $ma;
    }

    public function capNhat($ma, array $duLieu) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            UPDATE nhacungcap
            SET tennhacungcap = ?, sodienthoai = NULLIF(?, ''), diachi = NULLIF(?, '')
            WHERE id = ?
        ");
        $cauLenh->bind_param(
            'ssss',
            $duLieu['tennhacungcap'],
            $duLieu['sodienthoai'],
            $duLieu['diachi'],
            $ma
        );
        $cauLenh->execute();
        return $cauLenh->affected_rows > 0 || $this->layNhaCungCap($ma) !== null;
    }
}
