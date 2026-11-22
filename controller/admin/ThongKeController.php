<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/ThongKeModel.php';

kiemTraQuyenQuanTri();

class ThongKeController {
    private $moHinhThongKe;
    private $tuNgay;
    private $denNgay;

    public function __construct($ketNoi) {
        $this->moHinhThongKe = new ThongKeModel($ketNoi);
        $this->tuNgay = trim($_GET['from'] ?? date('Y-m-d', strtotime('-6 days')));
        $this->denNgay = trim($_GET['to'] ?? date('Y-m-d'));
    }

    public function xuLyYeuCau() {
        if (($_GET['hanh_dong'] ?? '') === 'nhat_ky') {
            $this->hienThiNhatKy();
            return;
        }
        if (
            !$this->ngayHopLe($this->tuNgay)
            || !$this->ngayHopLe($this->denNgay)
            || $this->tuNgay > $this->denNgay
        ) {
            http_response_code(400);
            exit('Khoảng ngày thống kê không hợp lệ.');
        }

        $this->hienThi();
    }

    private function ngayHopLe($giaTriNgay) {
        $ngayDaChuyenDoi = DateTimeImmutable::createFromFormat('!Y-m-d', $giaTriNgay);
        return $ngayDaChuyenDoi && $ngayDaChuyenDoi->format('Y-m-d') === $giaTriNgay;
    }

    private function hienThi() {
        $tuNgay = $this->tuNgay;
        $denNgay = $this->denNgay;
        $tongQuanDoanhThu = $this->moHinhThongKe->layTongQuanDoanhThu($tuNgay, $denNgay);
        $chiSoVanHanh = $this->moHinhThongKe->layChiSoVanHanh();
        $doanhThuHangNgay = $this->moHinhThongKe->layDoanhThuHangNgay($tuNgay, $denNgay);
        $doanhThuTheoLoaiDon = $this->moHinhThongKe->layDoanhThuTheoLoaiDon($tuNgay, $denNgay);
        $doanhThuTheoThang = $this->moHinhThongKe->layDoanhThuTheoThang(12);

        require_once __DIR__ . '/../../views/admin/thong_ke.php';
    }

    private function hienThiNhatKy() {
        $danhSachNhatKy = $this->moHinhThongKe->layNhatKyThaoTac();
        $tuNgay = $this->tuNgay;
        $denNgay = $this->denNgay;
        require_once __DIR__ . '/../../views/admin/nhat_ky.php';
    }
}

$controller = new ThongKeController($conn);
$controller->xuLyYeuCau();
