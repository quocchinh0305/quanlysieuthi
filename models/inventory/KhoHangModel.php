<?php
class KhoHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getChucVuNhanVien($idTaiKhoan) {
        $stmt = $this->conn->prepare("SELECT chucvu FROM nhanvien WHERE id_taikhoan = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDanhSachKho($tuKhoa = '', $boLoc = 'tat_ca') {
        $dieuKien = '';
        $thamSo = [];
        $kieu = '';

        if ($tuKhoa !== '') {
            $dieuKien .= " AND (sp.tensp LIKE ? OR k.ma_lo LIKE ?)";
            $tuKhoaTim = '%' . $tuKhoa . '%';
            $thamSo[] = $tuKhoaTim;
            $thamSo[] = $tuKhoaTim;
            $kieu .= 'ss';
        }

        if ($boLoc === 'sap_het_han') {
            $dieuKien .= " AND k.hsd >= CURDATE() AND k.hsd <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
        } elseif ($boLoc === 'het_han') {
            $dieuKien .= " AND k.hsd < CURDATE()";
        } elseif ($boLoc === 'can_nhap') {
            $dieuKien .= " AND k.sl_kho <= 10";
        } elseif ($boLoc === 'het_quay') {
            $dieuKien .= " AND k.sl_quay <= 0";
        }

        $sql = "
            SELECT k.*, sp.tensp, sp.donvi, ncc.tennhacungcap,
                   ctpn.soluongnhap
            FROM kho_hang k 
            JOIN sanpham sp ON k.id_sp = sp.id 
            LEFT JOIN nhacungcap ncc ON sp.id_nhacungcap = ncc.id 
            LEFT JOIN (
                SELECT id_phieu, id_sp, SUM(soluongnhap) AS soluongnhap
                FROM chitietphieunhap
                GROUP BY id_phieu, id_sp
            ) ctpn ON ctpn.id_phieu = k.id_phieunhap AND ctpn.id_sp = k.id_sp
            WHERE (k.sl_kho > 0 OR k.sl_quay > 0)
            $dieuKien
            ORDER BY k.hsd ASC
        ";

        if ($thamSo === []) {
            return $this->conn->query($sql);
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($kieu, ...$thamSo);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function layTongQuanCanhBaoKho() {
        return $this->conn->query("
            SELECT
                COUNT(*) AS tong_lo,
                SUM(CASE WHEN sl_kho <= 10 THEN 1 ELSE 0 END) AS lo_sap_het,
                SUM(CASE WHEN hsd >= CURDATE() AND hsd <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS lo_sap_het_han,
                SUM(CASE WHEN hsd < CURDATE() THEN 1 ELSE 0 END) AS lo_da_het_han,
                SUM(CASE WHEN sl_quay <= 0 AND sl_kho > 0 THEN 1 ELSE 0 END) AS lo_hay_ban
            FROM kho_hang
            WHERE sl_kho > 0 OR sl_quay > 0
        ")->fetch_assoc();
    }

    public function getDanhSachNhaCungCap() {
        return $this->conn->query("SELECT * FROM nhacungcap");
    }

    public function getDanhSachSanPham() {
        return $this->conn->query("SELECT * FROM sanpham");
    }

    public function sanPhamThuocNhaCungCap($idSanPham, $idNhaCungCap) {
        $stmt = $this->conn->prepare("SELECT 1 FROM sanpham WHERE id = ? AND id_nhacungcap = ? LIMIT 1");
        $stmt->bind_param("ss", $idSanPham, $idNhaCungCap);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    public function getDanhSachLoCoTheXuat() {
        return $this->conn->query("SELECT k.*, sp.tensp FROM kho_hang k JOIN sanpham sp ON k.id_sp = sp.id WHERE k.sl_kho > 0 ORDER BY k.hsd ASC");
    }

    public function getDanhSachLoTheoLoaiXuat($loaiXuat) {
        if ($loaiXuat === 'xuat_huy_hsd') {
            $sql = "
                SELECT k.*, sp.tensp,
                       CASE
                           WHEN k.hsd < CURDATE() THEN 'Đã hết hạn'
                           WHEN k.hsd <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 'Sắp hết hạn'
                           ELSE 'Còn hạn'
                       END AS tinh_trang_hsd
                FROM kho_hang k
                JOIN sanpham sp ON sp.id = k.id_sp
                WHERE (k.sl_kho > 0 OR k.sl_quay > 0)
                  AND k.hsd <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                ORDER BY k.hsd ASC
            ";
            return $this->conn->query($sql);
        }

        if ($loaiXuat === 'tra_nha_cung_cap') {
            return $this->conn->query("
                SELECT k.*, sp.tensp,
                       pn.id_nhacungcap,
                       'Còn tồn kho' AS tinh_trang_hsd
                FROM kho_hang k
                JOIN sanpham sp ON sp.id = k.id_sp
                JOIN phieunhap pn ON pn.id = k.id_phieunhap
                WHERE (k.sl_kho > 0 OR k.sl_quay > 0)
                ORDER BY k.hsd ASC
            ");
        }

        return $this->conn->query("
            SELECT k.*, sp.tensp,
                   CASE
                       WHEN k.hsd < CURDATE() THEN 'Đã hết hạn'
                       WHEN k.hsd <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 'Sắp hết hạn'
                       ELSE 'Còn hạn'
                   END AS tinh_trang_hsd
            FROM kho_hang k
            JOIN sanpham sp ON sp.id = k.id_sp
            WHERE k.sl_kho > 0
              AND k.hsd > DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            ORDER BY k.hsd ASC
        ");
    }

    public function getLichSuNhapKho() {
        return $this->conn->query("
            SELECT pn.id AS id_phieu, pn.ngaynhap, pn.tongtien, pn.ghichu,
                   ncc.tennhacungcap, nv.hoten AS ten_nhanvien,
                   ctpn.soluongnhap, ctpn.gianhap, ctpn.hsd,
                   sp.tensp, sp.donvi
            FROM phieunhap pn
            LEFT JOIN nhacungcap ncc ON pn.id_nhacungcap = ncc.id
            LEFT JOIN nhanvien nv ON pn.id_nhanvien = nv.id
            LEFT JOIN chitietphieunhap ctpn ON ctpn.id_phieu = pn.id
            LEFT JOIN sanpham sp ON sp.id = ctpn.id_sp
            ORDER BY pn.ngaynhap DESC, pn.id DESC, sp.tensp ASC
        ");
    }

    public function getLichSuXuatKho() {
        return $this->conn->query("
            SELECT px.id AS id_phieu, px.ngayxuat, px.loai_xuat, px.ghichu, ncc.tennhacungcap,
                   nv.hoten AS ten_nhanvien, ctpx.soluongxuat, ctpx.lydo,
                    kh.ma_lo, sp.tensp, sp.donvi, ctpx.vi_tri_xuat
            FROM phieuxuat px
            LEFT JOIN nhacungcap ncc ON ncc.id = px.id_nhacungcap
            LEFT JOIN nhanvien nv ON px.id_nhanvien = nv.id
            LEFT JOIN chitietphieuxuat ctpx ON ctpx.id_phieu = px.id
            LEFT JOIN kho_hang kh ON kh.id = ctpx.id_lo
            LEFT JOIN sanpham sp ON sp.id = kh.id_sp
            ORDER BY px.ngayxuat DESC, px.id DESC, sp.tensp ASC
        ");
    }

    public function getNhanVienIdTheoTaiKhoan($idTaiKhoan) {
        $stmt = $this->conn->prepare("SELECT id FROM nhanvien WHERE id_taikhoan = ?");
        $stmt->bind_param("s", $idTaiKhoan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function taoPhieuNhap($idNhaCungCap, $idNhanVien, $tongTien, $ghiChu) {
        $stmt = $this->conn->prepare("INSERT INTO phieunhap (id_nhacungcap, id_nhanvien, ngaynhap, tongtien, ghichu) VALUES (?, ?, NOW(), ?, ?)");
        $stmt->bind_param("ssds", $idNhaCungCap, $idNhanVien, $tongTien, $ghiChu);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function themChiTietPhieuNhap($idPhieu, $idSanPham, $soLuong, $giaNhap, $hsd) {
        $stmt = $this->conn->prepare("INSERT INTO chitietphieunhap (id_phieu, id_sp, soluongnhap, gianhap, hsd) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isids", $idPhieu, $idSanPham, $soLuong, $giaNhap, $hsd);
        $stmt->execute();
    }

    public function themLoHang($maLo, $idSanPham, $idPhieu, $giaNhap, $hsd, $soLuong) {
        $stmt = $this->conn->prepare("INSERT INTO kho_hang (ma_lo, id_sp, id_phieunhap, gianhap, hsd, sl_kho, sl_quay, trangthai) VALUES (?, ?, ?, ?, ?, ?, 0, 'con_hang')");
        $stmt->bind_param("ssidsi", $maLo, $idSanPham, $idPhieu, $giaNhap, $hsd, $soLuong);
        $stmt->execute();
    }

    public function taoPhieuXuat($idNhanVien, $loaiXuat, $ghiChu, $idNhaCungCap = null) {
        $stmt = $this->conn->prepare("INSERT INTO phieuxuat (id_nhanvien, ngayxuat, loai_xuat, ghichu, id_nhacungcap) VALUES (?, NOW(), ?, ?, ?)");
        $stmt->bind_param("ssss", $idNhanVien, $loaiXuat, $ghiChu, $idNhaCungCap);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function getSoLuongTonLo($idLo) {
        $stmt = $this->conn->prepare("SELECT k.sl_kho, k.sl_quay, k.hsd, pn.id_nhacungcap FROM kho_hang k LEFT JOIN phieunhap pn ON pn.id = k.id_phieunhap WHERE k.id = ? FOR UPDATE");
        $stmt->bind_param("i", $idLo);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function themChiTietPhieuXuat($idPhieu, $idLo, $soLuong, $lyDo, $viTriXuat = 'kho') {
        $stmt = $this->conn->prepare("INSERT INTO chitietphieuxuat (id_phieu, id_lo, soluongxuat, lydo, vi_tri_xuat) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiss", $idPhieu, $idLo, $soLuong, $lyDo, $viTriXuat);
        $stmt->execute();
    }

    public function capNhatTonLo($soLuong, $idLo, $chuyenLenQuay, $viTriXuat = 'kho') {
        if ((int) $soLuong <= 0) {
            throw new InvalidArgumentException('Số lượng xuất phải lớn hơn 0.');
        }

        if ($chuyenLenQuay) {
            $stmt = $this->conn->prepare("UPDATE kho_hang SET sl_kho = sl_kho - ?, sl_quay = sl_quay + ? WHERE id = ? AND sl_kho >= ?");
            $stmt->bind_param("iiii", $soLuong, $soLuong, $idLo, $soLuong);
        } elseif ($viTriXuat === 'quay') {
            $stmt = $this->conn->prepare("UPDATE kho_hang SET sl_quay = sl_quay - ?, trangthai = IF(sl_kho = 0 AND sl_quay - ? = 0, 'da_huy', trangthai) WHERE id = ? AND sl_quay >= ?");
            $stmt->bind_param("iiii", $soLuong, $soLuong, $idLo, $soLuong);
        } else {
            $stmt = $this->conn->prepare("UPDATE kho_hang SET sl_kho = sl_kho - ?, trangthai = IF(sl_kho - ? = 0 AND sl_quay = 0, 'da_huy', trangthai) WHERE id = ? AND sl_kho >= ?");
            $stmt->bind_param("iiii", $soLuong, $soLuong, $idLo, $soLuong);
        }
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            $stmt->close();
            throw new RuntimeException('Tồn tại vị trí đã thay đổi hoặc không đủ số lượng; phiếu xuất đã bị hủy.');
        }
        $stmt->close();
    }
}
?>
