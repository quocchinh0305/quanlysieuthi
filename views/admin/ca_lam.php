<?php
function giaTriCaLam($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý ca làm</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261116" rel="stylesheet">
</head>
<body class="market-page backoffice-page">
<main class="backoffice-main">
    <h1>Quản lý ca làm</h1>
    <nav class="backoffice-nav" aria-label="Điều hướng quản trị">
        <a href="ThongKeController.php">Dashboard</a>
        <a href="NhanSuController.php">Quản lý nhân sự</a>
        <a href="SanPhamController.php?action=list">Quản lý sản phẩm</a>
    </nav>

    <?php if ($message !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= giaTriCaLam($message); ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= giaTriCaLam($error); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $shift ? 'Sửa ca ' . giaTriCaLam($shift['id']) : 'Thêm ca làm'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="CaLamController.php">
            <input type="hidden" name="csrf_token" value="<?= giaTriCaLam($csrfToken); ?>">
            <input type="hidden" name="action" value="save_shift">
            <?php if (!empty($shift['id'])): ?><input type="hidden" name="id" value="<?= giaTriCaLam($shift['id']); ?>"><?php endif; ?>
            <div class="admin-form-grid admin-shift-form">
                <p><label for="tenca">Tên ca</label><input id="tenca" name="tenca" maxlength="100" required value="<?= giaTriCaLam($shift['tenca'] ?? ''); ?>" placeholder="Ví dụ: Ca sáng"></p>
                <p><label for="giobatdau">Bắt đầu</label><input id="giobatdau" name="giobatdau" type="time" required value="<?= giaTriCaLam(isset($shift['giobatdau']) ? substr($shift['giobatdau'], 0, 5) : ''); ?>"></p>
                <p><label for="gioketthuc">Kết thúc</label><input id="gioketthuc" name="gioketthuc" type="time" required value="<?= giaTriCaLam(isset($shift['gioketthuc']) ? substr($shift['gioketthuc'], 0, 5) : ''); ?>"></p>
                <p><label for="mota">Mô tả</label><input id="mota" name="mota" value="<?= giaTriCaLam($shift['mota'] ?? ''); ?>"></p>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $shift ? 'Lưu ca làm' : 'Thêm ca'; ?></button>
                <?php if ($shift): ?><a href="CaLamController.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <h2>Danh sách ca</h2>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã ca</th><th>Tên ca</th><th>Giờ làm</th><th>Mô tả</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($shiftList->num_rows > 0): ?>
                    <?php while ($row = $shiftList->fetch_assoc()): ?>
                        <tr>
                            <td><?= giaTriCaLam($row['id']); ?></td>
                            <td><strong><?= giaTriCaLam($row['tenca']); ?></strong></td>
                            <td><?= giaTriCaLam(substr($row['giobatdau'], 0, 5)); ?>–<?= giaTriCaLam(substr($row['gioketthuc'], 0, 5)); ?></td>
                            <td><?= giaTriCaLam($row['mota']); ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="CaLamController.php?edit_shift=<?= urlencode($row['id']); ?>">Sửa</a>
                                <form method="POST" action="CaLamController.php" onsubmit="return confirm('Xóa ca làm này? Ca đã được phân lịch sẽ không thể xóa.');">
                                    <input type="hidden" name="csrf_token" value="<?= giaTriCaLam($csrfToken); ?>">
                                    <input type="hidden" name="action" value="delete_shift">
                                    <input type="hidden" name="id" value="<?= giaTriCaLam($row['id']); ?>">
                                    <button class="backoffice-button admin-button-danger" type="submit">Xóa ca</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="5">Chưa có ca làm.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="backoffice-panel">
        <h2>Phân lịch nhân viên</h2>
        <?php if ($employeeList->num_rows > 0 && $shiftList->num_rows > 0): ?>
            <form class="backoffice-form admin-wide-form" method="POST" action="CaLamController.php">
                <input type="hidden" name="csrf_token" value="<?= giaTriCaLam($csrfToken); ?>">
                <input type="hidden" name="action" value="assign_schedule">
                <div class="admin-form-grid">
                    <p>
                        <label for="id_nhanvien">Nhân viên</label>
                        <select id="id_nhanvien" name="id_nhanvien" required>
                            <option value="">-- Chọn nhân viên --</option>
                            <?php while ($employee = $employeeList->fetch_assoc()): ?>
                                <option value="<?= giaTriCaLam($employee['id']); ?>"><?= giaTriCaLam($employee['hoten']); ?> — <?= giaTriCaLam($employee['chucvu']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </p>
                    <p>
                        <label for="id_ca">Ca làm</label>
                        <select id="id_ca" name="id_ca" required>
                            <option value="">-- Chọn ca --</option>
                            <?php $shiftList->data_seek(0); while ($optionShift = $shiftList->fetch_assoc()): ?>
                                <option value="<?= giaTriCaLam($optionShift['id']); ?>"><?= giaTriCaLam($optionShift['tenca']); ?> (<?= giaTriCaLam(substr($optionShift['giobatdau'], 0, 5)); ?>–<?= giaTriCaLam(substr($optionShift['gioketthuc'], 0, 5)); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </p>
                    <p><label for="ngaylam">Ngày làm</label><input id="ngaylam" name="ngaylam" type="date" min="<?= date('Y-m-d'); ?>" value="<?= giaTriCaLam(max(date('Y-m-d'), $weekStart->format('Y-m-d'))); ?>" required></p>
                </div>
                <button class="backoffice-button" type="submit">Phân lịch</button>
            </form>
        <?php else: ?>
            <p class="market-muted">Cần có ít nhất một nhân viên đang làm và một ca trước khi phân lịch.</p>
        <?php endif; ?>
    </section>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <div>
                <h2>Lịch tuần</h2>
                <p class="market-muted"><?= $weekStart->format('d/m/Y'); ?> – <?= $weekEnd->format('d/m/Y'); ?></p>
            </div>
            <div class="admin-week-links">
                <a class="backoffice-button admin-button-link" href="CaLamController.php?week=<?= $previousWeek->format('Y-m-d'); ?>">&larr; Tuần trước</a>
                <a class="backoffice-button admin-button-link" href="CaLamController.php?week=<?= $nextWeek->format('Y-m-d'); ?>">Tuần sau &rarr;</a>
            </div>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Ngày</th><th>Nhân viên</th><th>Chức vụ</th><th>Ca</th><th>Điểm danh</th><th>Lý do đi muộn</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($scheduleList->num_rows > 0): ?>
                    <?php while ($schedule = $scheduleList->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($schedule['ngaylam'])); ?></td>
                            <td><?= giaTriCaLam($schedule['hoten']); ?></td>
                            <td><?= giaTriCaLam($schedule['chucvu']); ?></td>
                            <td><?= giaTriCaLam($schedule['tenca']); ?> <span class="market-muted"><?= giaTriCaLam(substr($schedule['giobatdau'], 0, 5)); ?>–<?= giaTriCaLam(substr($schedule['gioketthuc'], 0, 5)); ?></span></td>
                            <td><?= ['chuadiemdanh' => 'Chưa điểm danh', 'dunggio' => 'Đúng giờ', 'dimuon' => 'Đi muộn', 'vangmat' => 'Vắng mặt'][$schedule['trangthai_diemdanh']] ?? 'Chưa điểm danh'; ?></td>
                            <td>
                                <?php if ($schedule['trangthai_diemdanh'] === 'dimuon'): ?>
                                    <?= giaTriCaLam(trim($schedule['ghichu'] ?? '') !== '' ? $schedule['ghichu'] : 'Chưa ghi nhận lý do'); ?>
                                <?php else: ?>
                                    <span class="market-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($schedule['ngaylam'] >= date('Y-m-d') && in_array($schedule['trangthai_diemdanh'], ['', 'chuadiemdanh'], true)): ?>
                                    <form method="POST" action="CaLamController.php" onsubmit="return confirm('Xóa lịch làm này?');">
                                        <input type="hidden" name="csrf_token" value="<?= giaTriCaLam($csrfToken); ?>">
                                        <input type="hidden" name="action" value="delete_schedule">
                                        <input type="hidden" name="id" value="<?= (int) $schedule['id']; ?>">
                                        <input type="hidden" name="week" value="<?= $weekStart->format('Y-m-d'); ?>">
                                        <button class="backoffice-button admin-button-danger" type="submit">Xóa lịch</button>
                                    </form>
                                <?php else: ?>
                                    <span class="market-muted">Lịch đã ghi nhận</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="7">Tuần này chưa có lịch làm.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
