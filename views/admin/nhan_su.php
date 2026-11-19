<?php
function thoatGiaTriNhanVien($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = 'Quản lý nhân sự';
$moTaTrangQuanTri = 'Quản lý tài khoản, hồ sơ và trạng thái nhân viên.';
$mucDieuHuongDangChon = 'staff';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriNhanVien($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriNhanVien($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $dangChinhSua ? 'Cập nhật nhân viên ' . thoatGiaTriNhanVien($maNhanVien) : 'Thêm nhân viên mới'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="NhanSuController.php?hanh_dong=luu<?= $dangChinhSua ? '&amp;id=' . urlencode($maNhanVien) : ''; ?>">
            <input type="hidden" name="csrf_token" value="<?= thoatGiaTriNhanVien($maCSRF); ?>">
            <?php if ($dangChinhSua): ?><input type="hidden" name="id" value="<?= thoatGiaTriNhanVien($maNhanVien); ?>"><?php endif; ?>
            <div class="admin-form-grid">
                <p><label for="hoten">Họ tên</label><input id="hoten" name="hoten" maxlength="100" required value="<?= thoatGiaTriNhanVien($nhanVien['hoten']); ?>"></p>
                <p><label for="email">Email đăng nhập</label><input id="email" name="email" type="email" maxlength="100" required value="<?= thoatGiaTriNhanVien($nhanVien['email']); ?>"></p>
                <p><label for="sodienthoai">Số điện thoại</label><input id="sodienthoai" name="sodienthoai" maxlength="15" required value="<?= thoatGiaTriNhanVien($nhanVien['sodienthoai']); ?>"></p>
                <p><label for="cccd">CCCD</label><input id="cccd" name="cccd" maxlength="12" required value="<?= thoatGiaTriNhanVien($nhanVien['cccd']); ?>"></p>
                <p>
                    <label for="role">Phân hệ</label>
                    <select id="role" name="role" required>
                        <option value="staff" <?= $nhanVien['role'] === 'staff' ? 'selected' : ''; ?>>Nhân viên bán hàng</option>
                        <option value="storekeeper" <?= $nhanVien['role'] === 'storekeeper' ? 'selected' : ''; ?>>Thủ kho</option>
                    </select>
                </p>
                <p><label for="chucvu">Chức vụ</label><input id="chucvu" name="chucvu" maxlength="100" required value="<?= thoatGiaTriNhanVien($nhanVien['chucvu']); ?>" placeholder="Ví dụ: Nhân viên thu ngân"></p>
                <p><label for="ngaysinh">Ngày sinh</label><input id="ngaysinh" name="ngaysinh" type="date" value="<?= thoatGiaTriNhanVien($nhanVien['ngaysinh']); ?>"></p>
                <p>
                    <label for="gioitinh">Giới tính</label>
                    <select id="gioitinh" name="gioitinh" required>
                        <option value="nam" <?= $nhanVien['gioitinh'] === 'nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="nu" <?= $nhanVien['gioitinh'] === 'nu' ? 'selected' : ''; ?>>Nữ</option>
                        <option value="khac" <?= $nhanVien['gioitinh'] === 'khac' ? 'selected' : ''; ?>>Khác</option>
                    </select>
                </p>
                <p><label for="luong_coban">Lương cơ bản</label><input id="luong_coban" name="luong_coban" type="number" min="0" step="1000" required value="<?= thoatGiaTriNhanVien($nhanVien['luong_coban']); ?>"></p>
                <p><label for="ngayvaolam">Ngày vào làm</label><input id="ngayvaolam" name="ngayvaolam" type="date" required value="<?= thoatGiaTriNhanVien($nhanVien['ngayvaolam']); ?>"></p>
                <p>
                    <label for="trangthai">Trạng thái</label>
                    <select id="trangthai" name="trangthai" required>
                        <option value="danglam" <?= $nhanVien['trangthai'] === 'danglam' ? 'selected' : ''; ?>>Đang làm</option>
                        <option value="tamnghi" <?= $nhanVien['trangthai'] === 'tamnghi' ? 'selected' : ''; ?>>Tạm nghỉ</option>
                        <option value="danghiviec" <?= $nhanVien['trangthai'] === 'danghiviec' ? 'selected' : ''; ?>>Đã nghỉ việc</option>
                    </select>
                </p>
                <p><label for="diachi">Địa chỉ</label><input id="diachi" name="diachi" value="<?= thoatGiaTriNhanVien($nhanVien['diachi']); ?>"></p>
                <?php if (!$dangChinhSua): ?>
                    <p><label for="matkhau">Mật khẩu khởi tạo (ít nhất 8 ký tự)</label><input id="matkhau" name="matkhau" type="password" minlength="8" required autocomplete="new-password"></p>
                <?php else: ?>
                    <p><label for="matkhau">Đặt mật khẩu mới (để trống nếu giữ nguyên)</label><input id="matkhau" name="matkhau" type="password" minlength="8" autocomplete="new-password"></p>
                <?php endif; ?>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $dangChinhSua ? 'Lưu thay đổi' : 'Tạo nhân viên'; ?></button>
                <?php if ($dangChinhSua): ?><a href="NhanSuController.php">Hủy</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách nhân viên</h2>
            <form class="admin-search-form" method="GET" action="NhanSuController.php">
                <input type="search" name="q" value="<?= thoatGiaTriNhanVien($_GET['q'] ?? ''); ?>" placeholder="Tìm tên, mã, email...">
                <button class="backoffice-button" type="submit">Tìm</button>
            </form>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã</th><th>Nhân viên</th><th>Liên hệ</th><th>Chức vụ</th><th>Vai trò</th><th>Ngày vào làm</th><th>Lương cơ bản</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachNhanVien->num_rows > 0): ?>
                    <?php while ($nhanVien = $danhSachNhanVien->fetch_assoc()): ?>
                        <tr>
                            <td><?= thoatGiaTriNhanVien($nhanVien['id']); ?></td>
                            <td><strong><?= thoatGiaTriNhanVien($nhanVien['hoten']); ?></strong><br><span class="market-muted"><?= thoatGiaTriNhanVien($nhanVien['email']); ?></span></td>
                            <td><?= thoatGiaTriNhanVien($nhanVien['sodienthoai']); ?><br><span class="market-muted">CCCD <?= thoatGiaTriNhanVien($nhanVien['cccd']); ?></span></td>
                            <td><?= thoatGiaTriNhanVien($nhanVien['chucvu']); ?></td>
                            <td><?= $nhanVien['role'] === 'storekeeper' ? 'Thủ kho' : 'Bán hàng'; ?></td>
                            <td><?= thoatGiaTriNhanVien($nhanVien['ngayvaolam']); ?></td>
                            <td class="backoffice-price"><?= number_format((float) $nhanVien['luong_coban'], 0, ',', '.'); ?>đ</td>
                            <td><span class="admin-status admin-status-<?= thoatGiaTriNhanVien($nhanVien['trangthai']); ?>"><?= ['danglam' => 'Đang làm', 'tamnghi' => 'Tạm nghỉ', 'danghiviec' => 'Đã nghỉ việc'][$nhanVien['trangthai']] ?? thoatGiaTriNhanVien($nhanVien['trangthai']); ?></span></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="NhanSuController.php?hanh_dong=sua&amp;id=<?= urlencode($nhanVien['id']); ?>">Sửa</a>
                                <?php if ($nhanVien['trangthai'] !== 'danghiviec'): ?>
                                    <form method="POST" action="NhanSuController.php?hanh_dong=ngung_cong_tac" onsubmit="return confirm('Ngừng tài khoản nhân viên này? Hồ sơ và lịch sử sẽ được giữ lại.');">
                                        <input type="hidden" name="csrf_token" value="<?= thoatGiaTriNhanVien($maCSRF); ?>">
                                        <input type="hidden" name="id" value="<?= thoatGiaTriNhanVien($nhanVien['id']); ?>">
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
<?php require __DIR__ . '/partials/footer.php'; ?>
