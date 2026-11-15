<?php
function giaTriNhanSu($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý nhân sự</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261113" rel="stylesheet">
</head>
<body class="market-page backoffice-page">
<main class="backoffice-main">
    <h1>Quản lý nhân sự</h1>
    <nav class="backoffice-nav" aria-label="Điều hướng quản trị">
        <a href="ThongKeController.php">Dashboard</a>
        <a href="CaLamController.php">Quản lý ca làm</a>
        <a href="SanPhamController.php?action=list">Quản lý sản phẩm</a>
    </nav>

    <?php if ($message !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= giaTriNhanSu($message); ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= giaTriNhanSu($error); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $isEdit ? 'Cập nhật nhân viên ' . giaTriNhanSu($employeeId) : 'Thêm nhân viên mới'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="NhanSuController.php?action=save<?= $isEdit ? '&amp;id=' . urlencode($employeeId) : ''; ?>">
            <input type="hidden" name="csrf_token" value="<?= giaTriNhanSu($csrfToken); ?>">
            <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= giaTriNhanSu($employeeId); ?>"><?php endif; ?>
            <div class="admin-form-grid">
                <p><label for="hoten">Họ tên</label><input id="hoten" name="hoten" maxlength="100" required value="<?= giaTriNhanSu($employee['hoten']); ?>"></p>
                <p><label for="email">Email đăng nhập</label><input id="email" name="email" type="email" maxlength="100" required value="<?= giaTriNhanSu($employee['email']); ?>"></p>
                <p><label for="sodienthoai">Số điện thoại</label><input id="sodienthoai" name="sodienthoai" maxlength="15" required value="<?= giaTriNhanSu($employee['sodienthoai']); ?>"></p>
                <p><label for="cccd">CCCD</label><input id="cccd" name="cccd" maxlength="12" required value="<?= giaTriNhanSu($employee['cccd']); ?>"></p>
                <p>
                    <label for="role">Phân hệ</label>
                    <select id="role" name="role" required>
                        <option value="staff" <?= $employee['role'] === 'staff' ? 'selected' : ''; ?>>Nhân viên bán hàng</option>
                        <option value="storekeeper" <?= $employee['role'] === 'storekeeper' ? 'selected' : ''; ?>>Thủ kho</option>
                    </select>
                </p>
                <p><label for="chucvu">Chức vụ</label><input id="chucvu" name="chucvu" maxlength="100" required value="<?= giaTriNhanSu($employee['chucvu']); ?>" placeholder="Ví dụ: Nhân viên thu ngân"></p>
                <p><label for="ngaysinh">Ngày sinh</label><input id="ngaysinh" name="ngaysinh" type="date" value="<?= giaTriNhanSu($employee['ngaysinh']); ?>"></p>
                <p>
                    <label for="gioitinh">Giới tính</label>
                    <select id="gioitinh" name="gioitinh" required>
                        <option value="nam" <?= $employee['gioitinh'] === 'nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="nu" <?= $employee['gioitinh'] === 'nu' ? 'selected' : ''; ?>>Nữ</option>
                        <option value="khac" <?= $employee['gioitinh'] === 'khac' ? 'selected' : ''; ?>>Khác</option>
                    </select>
                </p>
                <p><label for="luong_coban">Lương cơ bản</label><input id="luong_coban" name="luong_coban" type="number" min="0" step="1000" required value="<?= giaTriNhanSu($employee['luong_coban']); ?>"></p>
                <p><label for="ngayvaolam">Ngày vào làm</label><input id="ngayvaolam" name="ngayvaolam" type="date" required value="<?= giaTriNhanSu($employee['ngayvaolam']); ?>"></p>
                <p>
                    <label for="trangthai">Trạng thái</label>
                    <select id="trangthai" name="trangthai" required>
                        <option value="danglam" <?= $employee['trangthai'] === 'danglam' ? 'selected' : ''; ?>>Đang làm</option>
                        <option value="tamnghi" <?= $employee['trangthai'] === 'tamnghi' ? 'selected' : ''; ?>>Tạm nghỉ</option>
                        <option value="danghiviec" <?= $employee['trangthai'] === 'danghiviec' ? 'selected' : ''; ?>>Đã nghỉ việc</option>
                    </select>
                </p>
                <p><label for="diachi">Địa chỉ</label><input id="diachi" name="diachi" value="<?= giaTriNhanSu($employee['diachi']); ?>"></p>
                <?php if (!$isEdit): ?>
                    <p><label for="matkhau">Mật khẩu khởi tạo (ít nhất 8 ký tự)</label><input id="matkhau" name="matkhau" type="password" minlength="8" required autocomplete="new-password"></p>
                <?php else: ?>
                    <p><label for="matkhau">Đặt mật khẩu mới (để trống nếu giữ nguyên)</label><input id="matkhau" name="matkhau" type="password" minlength="8" autocomplete="new-password"></p>
                <?php endif; ?>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo nhân viên'; ?></button>
                <?php if ($isEdit): ?><a href="NhanSuController.php">Hủy</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách nhân viên</h2>
            <form class="admin-search-form" method="GET" action="NhanSuController.php">
                <input type="search" name="q" value="<?= giaTriNhanSu($_GET['q'] ?? ''); ?>" placeholder="Tìm tên, mã, email...">
                <button class="backoffice-button" type="submit">Tìm</button>
            </form>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã</th><th>Nhân viên</th><th>Liên hệ</th><th>Chức vụ</th><th>Vai trò</th><th>Ngày vào làm</th><th>Lương cơ bản</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($staffList->num_rows > 0): ?>
                    <?php while ($staff = $staffList->fetch_assoc()): ?>
                        <tr>
                            <td><?= giaTriNhanSu($staff['id']); ?></td>
                            <td><strong><?= giaTriNhanSu($staff['hoten']); ?></strong><br><span class="market-muted"><?= giaTriNhanSu($staff['email']); ?></span></td>
                            <td><?= giaTriNhanSu($staff['sodienthoai']); ?><br><span class="market-muted">CCCD <?= giaTriNhanSu($staff['cccd']); ?></span></td>
                            <td><?= giaTriNhanSu($staff['chucvu']); ?></td>
                            <td><?= $staff['role'] === 'storekeeper' ? 'Thủ kho' : 'Bán hàng'; ?></td>
                            <td><?= giaTriNhanSu($staff['ngayvaolam']); ?></td>
                            <td class="backoffice-price"><?= number_format((float) $staff['luong_coban'], 0, ',', '.'); ?>đ</td>
                            <td><span class="admin-status admin-status-<?= giaTriNhanSu($staff['trangthai']); ?>"><?= ['danglam' => 'Đang làm', 'tamnghi' => 'Tạm nghỉ', 'danghiviec' => 'Đã nghỉ việc'][$staff['trangthai']] ?? giaTriNhanSu($staff['trangthai']); ?></span></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="NhanSuController.php?action=edit&amp;id=<?= urlencode($staff['id']); ?>">Sửa</a>
                                <?php if ($staff['trangthai'] !== 'danghiviec'): ?>
                                    <form method="POST" action="NhanSuController.php?action=terminate" onsubmit="return confirm('Ngừng tài khoản nhân viên này? Hồ sơ và lịch sử sẽ được giữ lại.');">
                                        <input type="hidden" name="csrf_token" value="<?= giaTriNhanSu($csrfToken); ?>">
                                        <input type="hidden" name="id" value="<?= giaTriNhanSu($staff['id']); ?>">
                                        <button class="backoffice-button admin-button-danger" type="submit">Ngừng tài khoản</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="9">Chưa có nhân viên phù hợp.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
