<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản Lý Tồn Kho & Kiểm Kê</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page backoffice-page">

    <main class="backoffice-main">
    <h2>Quản Lý Tồn Kho & Cảnh Báo Hạn Sử Dụng</h2>

    <?php if (isset($_GET['msg']) && in_array($_GET['msg'], ['nhap_thanh_cong', 'nhap_nhieu_thanh_cong'], true)): ?>
        <p class="backoffice-notice backoffice-notice-success"><b>Thêm phiếu nhập kho thành công!</b></p>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && in_array($_GET['msg'], ['xuat_thanh_cong', 'xuat_nhieu_thanh_cong'], true)): ?>
        <p class="backoffice-notice backoffice-notice-success"><b>Lập phiếu xuất kho thành công!</b></p>
    <?php endif; ?>

    <p class="backoffice-nav">
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            <a href="/quanlysieuthi/controller/admin/ThongKeController.php">&larr; Quay về trang quản trị</a> |
        <?php endif; ?>
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=form_nhap">+ Lập Phiếu Nhập Kho</a> | 
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=form_xuat">+ Lập Phiếu Xuất Kho</a> | 
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=lich_su">Lịch sử nhập xuất kho</a> |
        <a href="/quanlysieuthi/controller/DiemDanhController.php">Điểm Danh</a> |
        <a href="/quanlysieuthi/controller/XacThucController.php?action=logout" style="color: red;">Đăng xuất</a>
    </p>
    <hr>

    <h3>Danh Sách Lô Hàng Trong Kho</h3>
    <section class="backoffice-panel mb-3">
        <div class="row g-3 p-3">
            <div class="col-6 col-lg-3"><strong><?= number_format((int) ($tong_quan_canh_bao['tong_lo'] ?? 0), 0, ',', '.'); ?></strong><br>Tổng lô đang có hàng</div>
            <div class="col-6 col-lg-3"><strong><?= number_format((int) ($tong_quan_canh_bao['lo_sap_het'] ?? 0), 0, ',', '.'); ?></strong><br>Lô tồn kho ≤ 10</div>
            <div class="col-6 col-lg-3"><strong><?= number_format((int) ($tong_quan_canh_bao['lo_sap_het_han'] ?? 0), 0, ',', '.'); ?></strong><br>Lô sắp hết hạn 7 ngày</div>
            <div class="col-6 col-lg-3"><strong><?= number_format((int) ($tong_quan_canh_bao['lo_da_het_han'] ?? 0), 0, ',', '.'); ?></strong><br>Lô đã hết hạn</div>
        </div>
    </section>
    <form class="backoffice-panel mb-3 p-3 d-flex flex-wrap gap-2 align-items-end" action="/quanlysieuthi/controller/inventory/KhoHangController.php" method="GET">
        <label class="d-grid gap-1">
            <span>Tìm mã lô hoặc tên sản phẩm</span>
            <input type="search" name="tu_khoa" value="<?= htmlspecialchars($tu_khoa_kho ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nhập từ khóa">
        </label>
        <label class="d-grid gap-1">
            <span>Bộ lọc cảnh báo</span>
            <select name="bo_loc">
                <option value="tat_ca" <?= ($bo_loc_kho ?? '') === 'tat_ca' ? 'selected' : ''; ?>>Tất cả lô hàng</option>
                <option value="can_nhap" <?= ($bo_loc_kho ?? '') === 'can_nhap' ? 'selected' : ''; ?>>Tồn kho thấp</option>
                <option value="sap_het_han" <?= ($bo_loc_kho ?? '') === 'sap_het_han' ? 'selected' : ''; ?>>Sắp hết hạn</option>
                <option value="het_han" <?= ($bo_loc_kho ?? '') === 'het_han' ? 'selected' : ''; ?>>Đã hết hạn</option>
                <option value="het_quay" <?= ($bo_loc_kho ?? '') === 'het_quay' ? 'selected' : ''; ?>>Hết hàng trên quầy</option>
            </select>
        </label>
        <button class="backoffice-button" type="submit">Áp dụng</button>
        <a class="backoffice-button backoffice-button-link" href="/quanlysieuthi/controller/inventory/KhoHangController.php">Xóa lọc</a>
    </form>
    <section class="backoffice-panel backoffice-table-wrap">
    <table class="backoffice-table">
        <tr>
            <th>Mã Lô</th>
            <th>Tên sản phẩm</th>
            <th>Nhà cung cấp</th>
            <th>Giá nhập</th>
            <th>Hạn sử dụng (HSD)</th>
            <th>Số lượng nhập</th>
            <th>Tồn kho</th>
            <th>Tồn quầy</th>
            <th>Trạng thái</th>
        </tr>
        <?php if (isset($danh_sach_kho) && $danh_sach_kho->num_rows > 0): ?>
            <?php while ($row = $danh_sach_kho->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['ma_lo']; ?></td>
                    <td><?= htmlspecialchars($row['tensp']); ?> (<?= $row['donvi']; ?>)</td>
                    <td><?= htmlspecialchars($row['tennhacungcap']); ?></td>
                    <td><?= number_format($row['gianhap'], 0, ',', '.'); ?>đ</td>
                    <td>
                        <?php 
                            $hsd = $row['hsd'];
                            $ngay_hien_tai = date('Y-m-d');
                            $can_date = date('Y-m-d', strtotime('+7 days'));
                            if ($hsd < $ngay_hien_tai) {
                                echo '<b>Đã hết hạn (' . $hsd . ')</b>';
                            } elseif ($hsd <= $can_date) {
                                echo '<b>Sắp hết hạn (' . $hsd . ')</b>';
                            } else {
                                echo $hsd;
                            }
                        ?>
                    </td>
                    <td><?= isset($row['soluongnhap']) ? number_format((int) $row['soluongnhap'], 0, ',', '.') : '—'; ?></td>
                    <td><?= $row['sl_kho']; ?></td>
                    <td><?= $row['sl_quay']; ?></td>
                    <td>
                        <?php if ((int) $row['sl_kho'] < 0 || (int) $row['sl_quay'] < 0): ?>
                            <b>Lỗi tồn kho (số lượng âm, cần kiểm kê)</b>
                        <?php elseif ((int) $row['sl_quay'] === 0 && (int) $row['sl_kho'] > 0): ?>
                            Hết hàng trên quầy - cần xuất lên
                        <?php elseif ((int) $row['sl_quay'] > 0): ?>
                            Còn hàng trên quầy
                        <?php else: ?>
                            Hết hàng
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" align="center">Không có lô hàng nào trong kho!</td>
            </tr>
        <?php endif; ?>
    </table>
    </section>
    </main>

</body>
</html>