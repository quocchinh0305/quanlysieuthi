<?php
$thoatDuLieuHoaDon = static function ($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
};
$phuongThucThanhToan = [
    'tienmat' => 'Tiền mặt',
    'chuyenkhoan' => 'Chuyển khoản',
    'the' => 'Thẻ ngân hàng'
];
$trangThaiThanhToan = [
    'chuathanhtoan' => 'Chưa thanh toán',
    'dathanhtoan' => 'Đã thanh toán',
    'dahuy' => 'Đã hủy'
][$hoaDon['trangthai_thanhtoan']] ?? 'Không xác định';
$trangThaiDonHang = [
    'choxacnhan' => 'Chờ xác nhận',
    'daxacnhan' => 'Đã xác nhận',
    'danggiao' => 'Đang giao',
    'dagiao' => 'Đã giao',
    'dahuy' => 'Đã hủy'
][$hoaDon['trangthai_donhang']] ?? 'Không xác định';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hóa đơn <?= $thoatDuLieuHoaDon($hoaDon['id']); ?> | VQC Market</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="invoice-page">
    <main class="invoice-card">
        <h2>VQC MARKET</h2>
        <p class="invoice-title">Hóa đơn bán hàng<?= $hoaDon['loai_don'] === 'online' ? ' trực tuyến' : ' tại quầy'; ?></p>
        <?php if ($hoaDon['trangthai_donhang'] === 'dahuy'): ?>
            <p class="invoice-title"><strong>ĐƠN HÀNG ĐÃ HỦY</strong></p>
        <?php endif; ?>

        <div class="invoice-details">
            <p><b>Mã đơn:</b><span><?= $thoatDuLieuHoaDon($hoaDon['id']); ?></span></p>
            <p><b>Thời gian:</b><span><?= $thoatDuLieuHoaDon(date('d/m/Y H:i:s', strtotime($hoaDon['thoigian_ban']))); ?></span></p>
            <p><b>Khách hàng:</b><span><?= $thoatDuLieuHoaDon($hoaDon['ten_nguoinhan']); ?></span></p>
            <p><b>Số điện thoại:</b><span><?= $thoatDuLieuHoaDon($hoaDon['sdt_nguoinhan']); ?></span></p>
            <p><b>Địa chỉ:</b><span><?= $thoatDuLieuHoaDon($hoaDon['diachi']); ?></span></p>
            <p><b>Nhân viên:</b><span><?= $thoatDuLieuHoaDon($hoaDon['ten_nhanvien'] ?: $hoaDon['id_nhanvien']); ?></span></p>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($chiTietHoaDon->num_rows > 0): ?>
                    <?php while ($sanPham = $chiTietHoaDon->fetch_assoc()): ?>
                        <tr>
                            <td><?= $thoatDuLieuHoaDon($sanPham['tensp'] ?? 'Sản phẩm không còn trong danh mục'); ?></td>
                            <td><?= number_format((int) $sanPham['soluong'], 0, ',', '.'); ?> <?= $thoatDuLieuHoaDon($sanPham['donvi'] ?? ''); ?></td>
                            <td><?= number_format((float) $sanPham['gia'], 0, ',', '.'); ?>đ</td>
                            <td><?= number_format((float) $sanPham['gia'] * (int) $sanPham['soluong'], 0, ',', '.'); ?>đ</td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">Đơn hàng chưa có chi tiết sản phẩm.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="invoice-total">
            <p><b>Tổng tiền:</b><strong><?= number_format((float) $hoaDon['tongtien'], 0, ',', '.'); ?>đ</strong></p>
            <?php if ((float) $hoaDon['thucthu'] !== (float) $hoaDon['tongtien']): ?>
                <p><b>Thực thu:</b><strong><?= number_format((float) $hoaDon['thucthu'], 0, ',', '.'); ?>đ</strong></p>
            <?php endif; ?>
            <p><b>Thanh toán:</b><span><?= $thoatDuLieuHoaDon($phuongThucThanhToan[$hoaDon['phuongthuc_thanhtoan']] ?? $hoaDon['phuongthuc_thanhtoan']); ?> · <?= $thoatDuLieuHoaDon($trangThaiThanhToan); ?></span></p>
            <p><b>Trạng thái đơn:</b><span><?= $thoatDuLieuHoaDon($trangThaiDonHang); ?></span></p>
        </div>

        <p class="invoice-thanks">Cảm ơn quý khách và hẹn gặp lại!</p>
        <div class="invoice-actions">
            <button type="button" onclick="window.print()">In hóa đơn</button>
            <a href="/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=lich_su<?= $laAdmin ? '&amp;ngay=' . urlencode($ngayLichSu) : ''; ?>">Quay lại lịch sử bán hàng</a>
        </div>
    </main>
</body>
</html>
