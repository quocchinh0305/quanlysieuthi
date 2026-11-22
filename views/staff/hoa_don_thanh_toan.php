<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hóa Đơn Thanh Toán - Siêu Thị</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="invoice-page">
    <main class="invoice-card">
    <h2>SIÊU THỊ MINI</h2>
    <p class="invoice-title">Hóa đơn bán lẻ tại quầy</p>
    <div class="invoice-details">
        <p><b>Mã đơn:</b> <?= $id_don_hang; ?></p>
        <p><b>Khách hàng:</b> <?= htmlspecialchars($ten_khach); ?> (<?= htmlspecialchars($sdt_khach); ?>)</p>
        <p><b>Thu ngân:</b> <?= $id_nhanvien; ?></p>
        <p><b>Thời gian:</b> <?= date('d/m/Y H:i:s'); ?></p>
    </div>
    
    <table class="invoice-table">
        <tr>
            <th>Sản phẩm</th>
            <th>SL</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
        <?php foreach ($gio_hang_pos as $item): 
            $thanh_tien_sp = $item['gia_sp'] * $item['so_luong'];
        ?>
            <tr>
                <td><?= htmlspecialchars($item['ten_sp']); ?></td>
                <td><?= $item['so_luong']; ?></td>
                <td><?= number_format($item['gia_sp'], 0, ',', '.'); ?></td>
                <td><?= number_format($thanh_tien_sp, 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="invoice-total">
        <?php if ($tienGiam > 0): ?>
            <p><b>Tạm tính:</b> <?= number_format($tong_tien, 0, ',', '.'); ?>đ</p>
        <?php endif; ?>
        <?php foreach ($giamTuDong as $tenKhoanGiam => $soTienGiam): ?>
            <p><b><?= htmlspecialchars($tenKhoanGiam); ?>:</b> −<?= number_format($soTienGiam, 0, ',', '.'); ?>đ</p>
        <?php endforeach; ?>
        <?php if ($tienGiamPhieu > 0): ?>
            <p><b>Giảm giá (<?= htmlspecialchars($maGiamGia); ?>):</b> −<?= number_format($tienGiamPhieu, 0, ',', '.'); ?>đ</p>
        <?php endif; ?>
        <p><b>Tổng tiền:</b> <strong><?= number_format($thucThu, 0, ',', '.'); ?>đ</strong></p>
        <?php if ($diemDaCong > 0): ?>
            <p><b>Điểm tích lũy:</b> +<?= $diemDaCong; ?> điểm</p>
        <?php endif; ?>
        <p><b>Hình thức:</b> <?= strtoupper($phuong_thuc); ?></p>
        <?php if ($phuong_thuc === 'tienmat'): ?>
            <p><b>Khách đưa:</b> <?= number_format((float) $tienKhachTra, 0, ',', '.'); ?>đ</p>
            <p><b>Tiền thừa:</b> <?= number_format($tienThua, 0, ',', '.'); ?>đ</p>
        <?php endif; ?>
    </div>
    <p class="invoice-thanks">Cảm ơn quý khách và hẹn gặp lại!</p>

    <div class="invoice-actions">
        <button onclick="window.print()">In hóa đơn</button>
        <a href="BanHangController.php">&larr; Quay lại bán hàng</a>
    </div>
    </main>
</body>
</html>
