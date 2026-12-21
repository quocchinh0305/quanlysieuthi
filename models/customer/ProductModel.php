<?php
class ProductModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    private function getInventoryJoinSql(): string {
        return "
            LEFT JOIN (
                SELECT id_sp,
                       SUM(GREATEST(sl_quay, 0) + GREATEST(sl_kho, 0)) AS so_luong_ton
                FROM kho_hang
                GROUP BY id_sp
            ) ton ON ton.id_sp = sp.id
        ";
    }

    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE id = ? AND trangthai = 'dangban'");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result;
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
        $sql = "
            SELECT sp.*, dm.tendanhmuc,
                   ncc.tennhacungcap,
                   COALESCE(ton.so_luong_ton, 0) AS so_luong_ton
            FROM sanpham sp
            LEFT JOIN danhmucsanpham dm ON dm.id = sp.id_danhmuc
            LEFT JOIN nhacungcap ncc ON ncc.id = sp.id_nhacungcap
            {$this->getInventoryJoinSql()}
            WHERE sp.id = ? AND sp.trangthai = 'dangban'
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $sanPham = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $sanPham;
    }

    public function getDanhMucAll(): array {
        $result = $this->conn->query("SELECT * FROM danhmucsanpham");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getGoiYSanPham(string $keyword, int $limit = 8, string $danhMuc = '', bool $chiConHang = false): array {
        if ($danhMuc === '' && mb_strlen($keyword, 'UTF-8') < 2) {
            return [];
        }

        if ($danhMuc !== '') {
            $filtered = $this->getDanhSachSanPhamPhanTrang([
                'danhmuc' => $danhMuc, 'chi_con_hang' => $chiConHang ? '1' : '',
            ], $limit)['items'];
        } else {
            $join = $this->getInventoryJoinSql();
            $dieuKienTon = $chiConHang ? 'AND COALESCE(ton.so_luong_ton, 0) > 0' : '';
            $result = $this->conn->query("
                SELECT sp.id, sp.tensp, sp.giasp, sp.donvi, sp.image,
                       COALESCE(ton.so_luong_ton, 0) AS so_luong_ton
                FROM sanpham sp $join
                WHERE sp.trangthai = 'dangban' $dieuKienTon
                ORDER BY sp.tensp
            ");
            $filtered = filterProductsBySearch($result ? $result->fetch_all(MYSQLI_ASSOC) : [], $keyword);
        }

        $suggestions = [];
        foreach (array_slice($filtered, 0, $limit) as $sp) {
            $suggestions[] = [
                'id'    => $sp['id'],
                'name'  => $sp['tensp'],
                'price' => number_format((float) $sp['giasp'], 0, ',', '.') . 'đ',
                'unit'  => $sp['donvi'],
                'image' => getProductImageUrl($sp['image'] ?? ''),
                'stock' => (int) $sp['so_luong_ton']
            ];
        }

        return $suggestions;
    }

    public function getDanhSachSanPhamPhanTrang(array $params, int $perPage = 12): array {
        $danhMuc = trim($params['danhmuc'] ?? '');
        $keyword = trim($params['keyword'] ?? '');
        $joinTonKho = $this->getInventoryJoinSql();

        $baseSql = "
            SELECT sp.*, dm.tendanhmuc,
                   COALESCE(ton.so_luong_ton, 0) AS so_luong_ton
            FROM sanpham sp
            JOIN danhmucsanpham dm ON sp.id_danhmuc = dm.id
            $joinTonKho
            WHERE sp.trangthai = 'dangban'
        ";

        if ($danhMuc !== '') {
            if (in_array($danhMuc, ['DM01', 'DM02', 'DM03', 'DM04', 'DM05'], true)) {
                $stmt = $this->conn->prepare("$baseSql AND sp.id_danhmuc LIKE ?");
                $pattern = $danhMuc . "%";
                $stmt->bind_param("s", $pattern);
            } else {
                $stmt = $this->conn->prepare("$baseSql AND sp.id_danhmuc = ?");
                $stmt->bind_param("s", $danhMuc);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            $stmt->close();
        } else {
            $result = $this->conn->query($baseSql);
            $products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        }

        $products = filterProductsBySearch($products, $keyword);

        $giaTu = filter_var($params['gia_tu'] ?? '', FILTER_VALIDATE_FLOAT);
        $giaDen = filter_var($params['gia_den'] ?? '', FILTER_VALIDATE_FLOAT);
        $chiConHang = ($params['chi_con_hang'] ?? '') === '1';

        if ($giaTu !== false) {
            $giaTu = max(0, (float) $giaTu);
            $products = array_values(array_filter($products, static fn($sp) => (float) $sp['giasp'] >= $giaTu));
        }
        if ($giaDen !== false) {
            $giaDen = max(0, (float) $giaDen);
            $products = array_values(array_filter($products, static fn($sp) => (float) $sp['giasp'] <= $giaDen));
        }
        if ($chiConHang) {
            $products = array_values(array_filter($products, static fn($sp) => (int) $sp['so_luong_ton'] > 0));
        }

        $sapXep = in_array($params['sap_xep'] ?? '', ['gia_tang', 'gia_giam', 'ten_a_z', 'ten_z_a'], true)
            ? $params['sap_xep']
            : 'mac_dinh';

        usort($products, static function ($a, $b) use ($sapXep) {
            return match ($sapXep) {
                'gia_tang' => (float) $a['giasp'] <=> (float) $b['giasp'],
                'gia_giam' => (float) $b['giasp'] <=> (float) $a['giasp'],
                'ten_a_z'  => mb_strtolower($a['tensp'], 'UTF-8') <=> mb_strtolower($b['tensp'], 'UTF-8'),
                'ten_z_a'  => mb_strtolower($b['tensp'], 'UTF-8') <=> mb_strtolower($a['tensp'], 'UTF-8'),
                default    => strcmp((string) $a['id'], (string) $b['id']),
            };
        });

        $tongSanPham = count($products);
        $tongTrang = max(1, (int) ceil($tongSanPham / $perPage));
        $trangHienTai = filter_var($params['trang'] ?? 1, FILTER_VALIDATE_INT);
        $trangHienTai = $trangHienTai === false ? 1 : max(1, min($tongTrang, $trangHienTai));

        return [
            'items'        => array_slice($products, ($trangHienTai - 1) * $perPage, $perPage),
            'tongSanPham'  => $tongSanPham,
            'tongTrang'    => $tongTrang,
            'trangHienTai' => $trangHienTai,
            'giaTu'        => $giaTu,
            'giaDen'       => $giaDen,
            'chiConHang'   => $chiConHang,
            'sapXep'       => $sapXep,
        ];
    }
}
?>
