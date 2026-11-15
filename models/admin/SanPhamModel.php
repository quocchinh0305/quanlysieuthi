<?php
class SanPhamModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDanhMuc() {
        return $this->conn->query("SELECT id, tendanhmuc FROM danhmucsanpham ORDER BY tendanhmuc");
    }

    public function getNhaCungCap() {
        return $this->conn->query("SELECT id, tennhacungcap FROM nhacungcap ORDER BY tennhacungcap");
    }

    public function getDanhSachSanPham($keyword = '') {
        $sql = "
            SELECT sp.*, dm.tendanhmuc, ncc.tennhacungcap
            FROM sanpham sp
            LEFT JOIN danhmucsanpham dm ON dm.id = sp.id_danhmuc
            LEFT JOIN nhacungcap ncc ON ncc.id = sp.id_nhacungcap
            WHERE (? = '' OR sp.id LIKE ? OR sp.tensp LIKE ? OR sp.mavach LIKE ?)
            ORDER BY sp.tensp
        ";
        $stmt = $this->conn->prepare($sql);
        $term = '%' . $keyword . '%';
        $stmt->bind_param('ssss', $keyword, $term, $term, $term);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getSanPham($id) {
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE id = ?");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function maVachDaTonTai($maVach, $exceptId = '') {
        $stmt = $this->conn->prepare("SELECT id FROM sanpham WHERE mavach = ? AND id != ? LIMIT 1");
        $stmt->bind_param('ss', $maVach, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function themSanPham(array $sanPham) {
        $result = $this->conn->query("
            SELECT id FROM sanpham
            WHERE id REGEXP '^SP[0-9]+$'
            ORDER BY CAST(SUBSTRING(id, 3) AS UNSIGNED) DESC
            LIMIT 1
        ");
        $row = $result->fetch_assoc();
        $number = $row ? (int) substr($row['id'], 2) + 1 : 1;
        $id = 'SP' . $number;

        $stmt = $this->conn->prepare("
            INSERT INTO sanpham
                (id, id_danhmuc, id_nhacungcap, mavach, tensp, giasp, donvi, image, mota)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'sssssdsss',
            $id,
            $sanPham['id_danhmuc'],
            $sanPham['id_nhacungcap'],
            $sanPham['mavach'],
            $sanPham['tensp'],
            $sanPham['giasp'],
            $sanPham['donvi'],
            $sanPham['image'],
            $sanPham['mota']
        );
        $stmt->execute();
        return $id;
    }

    public function capNhatSanPham($id, array $sanPham) {
        $stmt = $this->conn->prepare("
            UPDATE sanpham
            SET id_danhmuc = ?, id_nhacungcap = ?, mavach = ?, tensp = ?,
                giasp = ?, donvi = ?, image = ?, mota = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            'ssssdssss',
            $sanPham['id_danhmuc'],
            $sanPham['id_nhacungcap'],
            $sanPham['mavach'],
            $sanPham['tensp'],
            $sanPham['giasp'],
            $sanPham['donvi'],
            $sanPham['image'],
            $sanPham['mota'],
            $id
        );
        $stmt->execute();
        return $stmt->affected_rows > 0 || $this->getSanPham($id) !== null;
    }

}
