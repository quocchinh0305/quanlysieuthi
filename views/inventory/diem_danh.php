<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Điểm Danh Thủ Kho</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page backoffice-page">

    <main class="backoffice-main">
    <h2>Điểm Danh & Lịch Làm Việc Thủ Kho</h2>
    <p class="backoffice-nav">
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php">Quản Lý Kho Hàng</a>
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            | <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay về trang quản trị</a>
        <?php endif; ?>
    </p>
    <hr>

    <p>
        <a href="DiemDanhController.php?week=<?= urlencode($tuan_truoc); ?>">&larr; Tuần trước</a> |
        <strong>Tuần <?= htmlspecialchars($week_start->format('d/m/Y')); ?> - <?= htmlspecialchars($week_end->format('d/m/Y')); ?></strong> |
        <a href="DiemDanhController.php?week=<?= urlencode($tuan_sau); ?>">Tuần sau &rarr;</a>
        <?php if ($ngay_bat_dau !== $tuan_hien_tai): ?>
            | <a href="DiemDanhController.php?week=<?= urlencode($tuan_hien_tai); ?>">Tuần hiện tại</a>
        <?php endif; ?>
    </p>

    <?php if (isset($nhan_vien) && $nhan_vien): ?>
        <p><b>Thủ kho:</b> <?= htmlspecialchars($nhan_vien['hoten']); ?> (<?= htmlspecialchars($nhan_vien['chucvu']); ?>)</p>
    <?php endif; ?>

    <section class="backoffice-panel backoffice-table-wrap">
    <table class="backoffice-table">
        <tr>
            <th>Ngày làm</th>
            <th>Mã ca</th>
            <th>Tên ca</th>
            <th>Thời gian</th>
            <th>Ghi chú công việc</th>
            <th>Trạng thái điểm danh</th>
            <th>Thao tác</th>
        </tr>
        <?php if (isset($danh_sach_lich) && $danh_sach_lich->num_rows > 0): ?>
            <?php while ($lich = $danh_sach_lich->fetch_assoc()): ?>
                <tr>
                    <td><?= $lich['ngaylam']; ?></td>
                    <td><?= $lich['id_ca']; ?></td>
                    <td><?= htmlspecialchars($lich['tenca']); ?></td>
                    <td><?= $lich['giobatdau']; ?> - <?= $lich['gioketthuc']; ?></td>
                    <td><?= htmlspecialchars($lich['ghichu']); ?></td>
                    <td>
                        <?php 
                            $tt = $lich['trangthai_diemdanh'];
                            if ($tt == 'chuadiemdanh') echo 'Chưa điểm danh';
                            elseif ($tt == 'dunggio') echo 'Đã điểm danh (Đúng giờ)';
                            elseif ($tt == 'dimuon') echo 'Đã điểm danh (Đi muộn)';
                            elseif ($tt == 'vangmat') echo 'Vắng mặt';
                            else echo htmlspecialchars((string) $tt, ENT_QUOTES, 'UTF-8');
                        ?>
                    </td>
                    <td>
                        <?php
                            $da_diem_danh = in_array($tt, ['dunggio', 'dimuon', 'vangmat'], true);
                            $ngay_hom_nay = date('Y-m-d');
                        ?>
                        <?php if ($da_diem_danh): ?>
                            <i>Đã hoàn tất</i>
                        <?php elseif ($lich['ngaylam'] === $ngay_hom_nay && date('H:i:s') < date('H:i:s', strtotime($lich['giobatdau'] . ' -30 minutes'))): ?>
                            <i>Chưa đến giờ điểm danh</i>
                        <?php elseif ($lich['ngaylam'] === $ngay_hom_nay): ?>
                            <form action="DiemDanhController.php?hanh_dong=kiemtra&amp;id=<?= (int) $lich['id']; ?>" method="POST" style="margin:0;">
                                <button class="backoffice-button" type="submit">Check-in ngay</button>
                            </form>
                        <?php else: ?>
                            <i><?= $lich['ngaylam'] > $ngay_hom_nay ? 'Chưa đến ngày làm việc' : 'Đã quá ngày làm việc'; ?></i>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Không có lịch làm việc trong tuần này!</td>
            </tr>
        <?php endif; ?>
    </table>
    </section>
    </main>

</body>
</html>