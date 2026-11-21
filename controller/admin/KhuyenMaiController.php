<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/KhuyenMaiModel.php';

kiemTraQuyenQuanTri();

$model = new KhuyenMaiModel($conn);
$csrf = layMaCSRFQuanTri();
$thongBao = '';
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    xacThucMaCSRFQuanTri();
    $hanhDong = $_POST['hanh_dong'] ?? '';

    try {
        if ($hanhDong === 'luu_cau_hinh') {
            $hangHopLe = ['Dong', 'Bac', 'Vang', 'KimCuong'];
            foreach ($hangHopLe as $hang) {
                $diem = filter_var($_POST['diem_' . $hang] ?? '', FILTER_VALIDATE_INT);
                $giam = filter_var($_POST['giam_' . $hang] ?? '', FILTER_VALIDATE_FLOAT);
                if ($diem === false || $diem < 0 || $giam === false || $giam < 0 || $giam > 100) {
                    throw new InvalidArgumentException('Thông tin hạng thành viên không hợp lệ.');
                }
                $model->capNhatCauHinhThanhVien($hang, (int) $diem, (float) $giam);
            }
            $thongBao = 'Đã cập nhật ngưỡng hạng và ưu đãi giảm giá.';
        } elseif ($hanhDong === 'luu_khuyen_mai') {
            $ten = trim($_POST['tenchuongtrinh'] ?? '');
            $hang = $_POST['hangthanhvien'] ?? '';
            $giam = filter_var($_POST['phan_tram_giam'] ?? '', FILTER_VALIDATE_FLOAT);
            $toiThieu = filter_var($_POST['dontoithieu'] ?? '', FILTER_VALIDATE_FLOAT);
            $batDau = trim($_POST['batdau'] ?? '');
            $ketThuc = trim($_POST['ketthuc'] ?? '');
            $hangHopLe = ['TatCa', 'Dong', 'Bac', 'Vang', 'KimCuong'];
            if ($ten === '' || !in_array($hang, $hangHopLe, true) || $giam === false || $giam <= 0 || $giam > 100 || $toiThieu === false || $toiThieu < 0 || $batDau === '' || $ketThuc === '' || $batDau >= $ketThuc) {
                throw new InvalidArgumentException('Thông tin khuyến mãi không hợp lệ.');
            }
            $model->luuKhuyenMai([
                'tenchuongtrinh' => $ten,
                'hangthanhvien' => $hang,
                'phan_tram_giam' => (float) $giam,
                'dontoithieu' => (float) $toiThieu,
                'batdau' => str_replace('T', ' ', $batDau) . ':00',
                'ketthuc' => str_replace('T', ' ', $ketThuc) . ':00',
                'trangthai' => 'hoatdong'
            ]);
            $thongBao = 'Đã tạo chương trình khuyến mãi.';
        } elseif ($hanhDong === 'luu_phieu') {
            $ma = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim($_POST['ma'] ?? '')));
            $hang = $_POST['hangthanhvien'] ?? '';
            $giam = filter_var($_POST['phan_tram_giam'] ?? '', FILTER_VALIDATE_FLOAT);
            $toiThieu = filter_var($_POST['dontoithieu'] ?? '', FILTER_VALIDATE_FLOAT);
            $batDau = trim($_POST['batdau'] ?? '');
            $ketThuc = trim($_POST['ketthuc'] ?? '');
            $soLuong = filter_var($_POST['soluong'] ?? '', FILTER_VALIDATE_INT);
            $hangHopLe = ['TatCa', 'Dong', 'Bac', 'Vang', 'KimCuong'];
            if (strlen($ma) < 4 || !in_array($hang, $hangHopLe, true) || $giam === false || $giam <= 0 || $giam > 100 || $toiThieu === false || $toiThieu < 0 || $batDau === '' || $ketThuc === '' || $batDau >= $ketThuc || $soLuong === false || $soLuong < 1) {
                throw new InvalidArgumentException('Thông tin phiếu giảm giá không hợp lệ.');
            }
            if ($model->maPhieuTonTai($ma)) {
                throw new InvalidArgumentException('Mã phiếu giảm giá đã tồn tại.');
            }
            $model->luuPhieu([
                'ma' => $ma,
                'hangthanhvien' => $hang,
                'phan_tram_giam' => (float) $giam,
                'dontoithieu' => (float) $toiThieu,
                'batdau' => str_replace('T', ' ', $batDau) . ':00',
                'ketthuc' => str_replace('T', ' ', $ketThuc) . ':00',
                'soluong' => (int) $soLuong,
                'trangthai' => 'hoatdong'
            ]);
            $thongBao = 'Đã tạo phiếu giảm giá.';
        } elseif ($hanhDong === 'doi_khuyen_mai') {
            $model->doiTrangThaiKhuyenMai((int) $_POST['id']);
            $thongBao = 'Đã cập nhật trạng thái khuyến mãi.';
        } elseif ($hanhDong === 'doi_phieu') {
            $model->doiTrangThaiPhieu((int) $_POST['id']);
            $thongBao = 'Đã cập nhật trạng thái phiếu giảm giá.';
        } else {
            http_response_code(400);
            exit('Thao tác khuyến mãi không hợp lệ.');
        }
    } catch (Throwable $loi) {
        $loi = $loi->getMessage();
    }
}

$cauHinhThanhVien = $model->layCauHinhThanhVien();
$danhSachKhuyenMai = $model->layDanhSachKhuyenMai();
$danhSachPhieu = $model->layDanhSachPhieu();
require_once __DIR__ . '/../../views/admin/khuyen_mai.php';
