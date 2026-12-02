<?php
class SanPhamModel {
    private $ketNoiCSDL;

    public function __construct($ketNoi) {
        $this->ketNoiCSDL = $ketNoi;
    }

    public function layDanhSachDanhMuc() {
        return $this->ketNoiCSDL->query("SELECT id, tendanhmuc FROM danhmucsanpham ORDER BY tendanhmuc");
    }

    public function layDanhSachNhaCungCap() {
        return $this->ketNoiCSDL->query("SELECT id, tennhacungcap FROM nhacungcap ORDER BY tennhacungcap");
    }

    public function layDanhSachSanPham($tuKhoa = '') {
        $cauTruyVan = "
            SELECT sp.*, dm.tendanhmuc, ncc.tennhacungcap
            FROM sanpham sp
            LEFT JOIN danhmucsanpham dm ON dm.id = sp.id_danhmuc
            LEFT JOIN nhacungcap ncc ON ncc.id = sp.id_nhacungcap
            WHERE (? = '' OR sp.id LIKE ? OR sp.tensp LIKE ? OR sp.mavach LIKE ?)
            ORDER BY sp.tensp
        ";
        $cauLenh = $this->ketNoiCSDL->prepare($cauTruyVan);
        $tuKhoaTimKiem = '%' . $tuKhoa . '%';
        $cauLenh->bind_param('ssss', $tuKhoa, $tuKhoaTimKiem, $tuKhoaTimKiem, $tuKhoaTimKiem);
        $cauLenh->execute();
        return $cauLenh->get_result();
    }

    public function laySanPham($maSanPham) {
        $cauLenh = $this->ketNoiCSDL->prepare("SELECT * FROM sanpham WHERE id = ?");
        $cauLenh->bind_param('s', $maSanPham);
        $cauLenh->execute();
        return $cauLenh->get_result()->fetch_assoc();
    }

    public function maVachTonTai($maVach, $ngoaiTruMaSanPham = '') {
        $cauLenh = $this->ketNoiCSDL->prepare("SELECT id FROM sanpham WHERE mavach = ? AND id != ? LIMIT 1");
        $cauLenh->bind_param('ss', $maVach, $ngoaiTruMaSanPham);
        $cauLenh->execute();
        return $cauLenh->get_result()->num_rows > 0;
    }

    private function taoMaSanPham() {
        $ketQua = $this->ketNoiCSDL->query("
            SELECT id FROM sanpham
            WHERE id REGEXP '^SP[0-9]+$'
            ORDER BY CAST(SUBSTRING(id, 3) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $dong = $ketQua->fetch_assoc();
        $soTiepTheo = $dong ? (int) substr($dong['id'], 2) + 1 : 1;
        return 'SP' . $soTiepTheo;
    }

    public function taoSanPham(array $duLieuSanPham) {
        $maSanPham = $this->taoMaSanPham();

        $cauLenh = $this->ketNoiCSDL->prepare("
            INSERT INTO sanpham
                (id, id_danhmuc, id_nhacungcap, mavach, tensp, giasp, donvi, image, mota)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $cauLenh->bind_param(
            'sssssdsss',
            $maSanPham,
            $duLieuSanPham['id_danhmuc'],
            $duLieuSanPham['id_nhacungcap'],
            $duLieuSanPham['mavach'],
            $duLieuSanPham['tensp'],
            $duLieuSanPham['giasp'],
            $duLieuSanPham['donvi'],
            $duLieuSanPham['image'],
            $duLieuSanPham['mota']
        );
        $cauLenh->execute();
        return $maSanPham;
    }

    public function capNhatTrangThaiKinhDoanh($maSanPham, $trangThai) {
        $cauLenh = $this->ketNoiCSDL->prepare("UPDATE sanpham SET trangthai = ? WHERE id = ?");
        $cauLenh->bind_param('ss', $trangThai, $maSanPham);
        $cauLenh->execute();
        return $cauLenh->affected_rows > 0 || $this->laySanPham($maSanPham) !== null;
    }

    public function xoaSanPham($maSanPham) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            DELETE FROM sanpham
            WHERE id = ?
              AND NOT EXISTS (SELECT 1 FROM kho_hang WHERE id_sp = sanpham.id)
              AND NOT EXISTS (SELECT 1 FROM chitietphieunhap WHERE id_sp = sanpham.id)
              AND NOT EXISTS (SELECT 1 FROM items_donhang WHERE id_sp = sanpham.id)
        ");
        $cauLenh->bind_param('s', $maSanPham);
        $cauLenh->execute();
        return $cauLenh->affected_rows === 1;
    }

    public function capNhatSanPham($maSanPham, array $duLieuSanPham) {
        $cauLenh = $this->ketNoiCSDL->prepare("
            UPDATE sanpham
            SET id_danhmuc = ?, id_nhacungcap = ?, mavach = ?, tensp = ?,
                giasp = ?, donvi = ?, image = ?, mota = ?
            WHERE id = ?
        ");
        $cauLenh->bind_param(
            'ssssdssss',
            $duLieuSanPham['id_danhmuc'],
            $duLieuSanPham['id_nhacungcap'],
            $duLieuSanPham['mavach'],
            $duLieuSanPham['tensp'],
            $duLieuSanPham['giasp'],
            $duLieuSanPham['donvi'],
            $duLieuSanPham['image'],
            $duLieuSanPham['mota'],
            $maSanPham
        );
        $cauLenh->execute();
        return $cauLenh->affected_rows > 0 || $this->laySanPham($maSanPham) !== null;
    }

}
