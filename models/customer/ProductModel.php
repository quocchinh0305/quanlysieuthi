<?php
class ProductModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE id = ? AND trangthai = 'dangban'");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getSoLuongTon($id) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(GREATEST(sl_quay, 0) + GREATEST(sl_kho, 0)), 0) AS so_luong_ton
            FROM kho_hang
            WHERE id_sp = ?
        ");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int) $data['so_luong_ton'];
    }

    public function getChiTietSanPham($id) {
        $stmt = $this->conn->prepare("
            SELECT sp.*, dm.tendanhmuc,
                   ncc.tennhacungcap,
                   COALESCE(ton.so_luong_ton, 0) AS so_luong_ton
            FROM sanpham sp
            LEFT JOIN danhmucsanpham dm ON dm.id = sp.id_danhmuc
            LEFT JOIN nhacungcap ncc ON ncc.id = sp.id_nhacungcap
            LEFT JOIN (
                SELECT id_sp,
                       SUM(GREATEST(sl_quay, 0) + GREATEST(sl_kho, 0)) AS so_luong_ton
                FROM kho_hang
                GROUP BY id_sp
            ) ton ON ton.id_sp = sp.id
            WHERE sp.id = ? AND sp.trangthai = 'dangban'
        ");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $sanPham = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $sanPham;
    }
}
?>