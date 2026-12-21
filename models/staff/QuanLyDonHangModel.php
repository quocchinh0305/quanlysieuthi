<?php
class QuanLyDonHangModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getDonChoXacNhan($tuKhoa = '', $trangThai = 'tat_ca') {
        $dieuKien = "";
        $thamSo = [];
        $kieu = "";

        if ($tuKhoa !== '') {
            $dieuKien .= " AND (id LIKE ? OR ten_nguoinhan LIKE ? OR sdt_nguoinhan LIKE ?)";
            $tuKhoaTim = '%' . $tuKhoa . '%';
            $thamSo[] = $tuKhoaTim;
            $thamSo[] = $tuKhoaTim;
            $thamSo[] = $tuKhoaTim;
            $kieu .= 'sss';
        }
        $cacTrangThai = ['choxacnhan', 'daxacnhan', 'danggiao', 'dagiao', 'dahuy'];
        if (in_array($trangThai, $cacTrangThai, true)) {
            $dieuKien .= " AND trangthai_donhang = ?";
            $thamSo[] = $trangThai;
            $kieu .= 's';
        }

        $sql = "
            SELECT * FROM donhang
            WHERE loai_don = 'online'
              AND trangthai_donhang IN ('choxacnhan', 'daxacnhan', 'danggiao', 'dagiao', 'dahuy')
              AND created_at >= CURDATE()
              AND created_at < CURDATE() + INTERVAL 1 DAY
              $dieuKien
            ORDER BY created_at DESC
        ";
        if ($thamSo === []) {
            return $this->conn->query($sql);
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($kieu, ...$thamSo);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getSanPhamCacDonDangHienThi() {
        return $this->conn->query("
            SELECT i.id_donhang, i.id_sp, i.soluong, i.gia, s.tensp, s.donvi
            FROM donhang d
            INNER JOIN items_donhang i ON i.id_donhang = d.id
            LEFT JOIN sanpham s ON s.id = i.id_sp
            WHERE d.loai_don = 'online'
              AND d.trangthai_donhang IN ('choxacnhan', 'daxacnhan', 'danggiao', 'dagiao', 'dahuy')
              AND d.created_at >= CURDATE()
              AND d.created_at < CURDATE() + INTERVAL 1 DAY
            ORDER BY d.created_at DESC, s.tensp ASC
        ");
    }

    public function getDonChoDuyetForUpdate($id) {
        $stmt = $this->conn->prepare("
            SELECT id FROM donhang
            WHERE id = ? AND loai_don = 'online' AND trangthai_donhang = 'choxacnhan'
            FOR UPDATE
        ");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function timThuNganDuyetDon($idTaiKhoan = null) {
        $stmt = $this->conn->prepare("
            SELECT nv.id
            FROM nhanvien nv
            INNER JOIN nguoidung nd ON nd.id = nv.id_taikhoan
            WHERE nd.role = 'staff' AND nd.trangthai = 'hoatdong'
              AND nv.trangthai = 'danglam' AND (? IS NULL OR nd.id = ?)
            ORDER BY nv.id
            LIMIT 1
        ");
        $stmt->bind_param("ss", $idTaiKhoan, $idTaiKhoan);
        $stmt->execute();
        $thuNgan = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $thuNgan;
    }

    public function getSanPhamTrongDonHang($idDonHang) {
        $stmt = $this->conn->prepare("SELECT id_sp, soluong FROM items_donhang WHERE id_donhang = ?");
        $stmt->bind_param("s", $idDonHang);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function truTonKho($soLuong, $idSanPham) {
        $stmt = $this->conn->prepare("
            SELECT id, sl_kho
            FROM kho_hang
            WHERE id_sp = ? AND sl_kho > 0
            ORDER BY hsd ASC, id ASC
            FOR UPDATE
        ");
        $stmt->bind_param("s", $idSanPham);
        $stmt->execute();
        $result = $stmt->get_result();
        $loHang = [];
        while ($row = $result->fetch_assoc()) {
            $loHang[] = $row;
        }
        $stmt->close();

        $conThieu = (int) $soLuong;
        foreach ($loHang as $lo) {
            if ($conThieu <= 0) {
                break;
            }

            $soLuongTru = min($conThieu, (int) $lo['sl_kho']);
            $idLo = (int) $lo['id'];
            $stmt = $this->conn->prepare("
                UPDATE kho_hang
                SET sl_kho = sl_kho - ?
                WHERE id = ? AND sl_kho >= ?
            ");
            $stmt->bind_param("iii", $soLuongTru, $idLo, $soLuongTru);
            $stmt->execute();
            if ($stmt->affected_rows !== 1) {
                $stmt->close();
                throw new Exception("Không thể cập nhật tồn kho cho sản phẩm $idSanPham.");
            }
            $stmt->close();
            $conThieu -= $soLuongTru;
        }

        if ($conThieu > 0) {
            throw new Exception("Số lượng trong kho không đủ cho sản phẩm $idSanPham.");
        }
    }

    public function xacNhanDonHang($idNhanVien, $idDonHang) {
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = 'daxacnhan', id_nhanvien = ?, thoigian_xacnhan = NOW()
            WHERE id = ? AND loai_don = 'online' AND trangthai_donhang = 'choxacnhan'
        ");
        $stmt->bind_param("ss", $idNhanVien, $idDonHang);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function capNhatTrangThaiDonHang($idDonHang, $trangThai) {
        $cacBuoc = [
            'danggiao' => 'daxacnhan',
            'dagiao' => 'danggiao'
        ];
        if (!isset($cacBuoc[$trangThai])) {
            return false;
        }

        $trangThaiTruoc = $cacBuoc[$trangThai];
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = ?
            WHERE id = ? AND loai_don = 'online' AND trangthai_donhang = ?
        ");
        $stmt->bind_param("sss", $trangThai, $idDonHang, $trangThaiTruoc);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function huyDonHang($id, $reason) {
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = 'dahuy',
                trangthai_thanhtoan = 'dahuy',
                lydo_huy = ?
            WHERE id = ? AND loai_don = 'online' AND trangthai_donhang = 'choxacnhan'
        ");
        $stmt->bind_param("ss", $reason, $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function layTrangThaiDonDeHuy($idDonHang) {
        $stmt = $this->conn->prepare("
            SELECT id, trangthai_donhang
            FROM donhang
            WHERE id = ? AND loai_don = 'online'
            FOR UPDATE
        ");
        $stmt->bind_param("s", $idDonHang);
        $stmt->execute();
        $donHang = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $donHang;
    }

    public function hoanTonKhoKhiHuyDon($idDonHang) {
        $stmt = $this->conn->prepare("
            SELECT id_sp, soluong
            FROM items_donhang
            WHERE id_donhang = ?
        ");
        $stmt->bind_param("s", $idDonHang);
        $stmt->execute();
        $danhSachSanPham = $stmt->get_result();
        $stmt->close();

        while ($matHang = $danhSachSanPham->fetch_assoc()) {
            $maSanPham = $matHang['id_sp'];
            $soLuongHoan = (int) $matHang['soluong'];

            $stmt = $this->conn->prepare("
                SELECT id
                FROM kho_hang
                WHERE id_sp = ?
                ORDER BY hsd ASC, id ASC
                LIMIT 1
                FOR UPDATE
            ");
            $stmt->bind_param("s", $maSanPham);
            $stmt->execute();
            $loHang = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$loHang) {
                throw new Exception("Không tìm thấy lô hàng để hoàn tồn cho sản phẩm $maSanPham.");
            }

            $idLo = (int) $loHang['id'];
            $stmt = $this->conn->prepare("
                UPDATE kho_hang
                SET sl_kho = sl_kho + ?
                WHERE id = ?
            ");
            $stmt->bind_param("ii", $soLuongHoan, $idLo);
            $stmt->execute();
            $stmt->close();
        }
    }

    public function huyDonDaDuocDuyet($idDonHang, $reason) {
        $stmt = $this->conn->prepare("
            UPDATE donhang
            SET trangthai_donhang = 'dahuy',
                trangthai_thanhtoan = 'dahuy',
                lydo_huy = ?
            WHERE id = ? AND loai_don = 'online'
              AND trangthai_donhang IN ('daxacnhan', 'danggiao')
        ");
        $stmt->bind_param("ss", $reason, $idDonHang);
        $stmt->execute();
        $daHuy = $stmt->affected_rows === 1;
        $stmt->close();
        return $daHuy;
    }

    public function ghiNhatKy($maNguoiDung, $hanhDong, $doiTuong, $maDoiTuong, $noiDung = '') {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO nhatky_thao_tac
                    (id_nguoidung, hanh_dong, doi_tuong, ma_doi_tuong, noi_dung)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssss", $maNguoiDung, $hanhDong, $doiTuong, $maDoiTuong, $noiDung);
            return $stmt->execute();
        } catch (Throwable $loi) {
            error_log('Không thể ghi nhật ký thao tác: ' . $loi->getMessage());
            return false;
        }
    }

    public function capNhatTrangThaiThanhToan($idDonHang, $trangThaiThanhToan) {
        $stmt = $this->conn->prepare("
            UPDATE donhang SET trangthai_thanhtoan = ?
            WHERE id = ? AND loai_don = 'online'
              AND trangthai_donhang != 'dahuy' AND trangthai_thanhtoan <> ?
        ");
        $stmt->bind_param("sss", $trangThaiThanhToan, $idDonHang, $trangThaiThanhToan);
        $stmt->execute();
        $daThayDoi = $stmt->affected_rows === 1;
        $stmt->close();
        return $daThayDoi;
    }

    public function xacNhanHoanTien($idDonHang) {
        $stmt = $this->conn->prepare("UPDATE donhang SET hoan_tien_trang_thai = 'da_hoan' WHERE id = ? AND trangthai_donhang = 'dahuy' AND hoan_tien_trang_thai = 'cho_xu_ly'");
        $stmt->bind_param("s", $idDonHang);
        $stmt->execute();
        $daCapNhat = $stmt->affected_rows === 1;
        $stmt->close();
        return $daCapNhat;
    }
}
?>
