<?php
function thoatGiaTriCaLam($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = 'Quản lý ca làm';
$moTaTrangQuanTri = 'Thiết lập ca và sắp xếp lịch làm việc của nhân viên.';
$mucDieuHuongDangChon = 'shifts';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriCaLam($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriCaLam($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $caLam ? 'Sửa ca ' . thoatGiaTriCaLam($caLam['id']) : 'Thêm ca làm'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="CaLamController.php">
            <input type="hidden" name="csrf_token" value="<?= thoatGiaTriCaLam($maCSRF); ?>">
            <input type="hidden" name="hanh_dong" value="luu_ca">
            <?php if (!empty($caLam['id'])): ?><input type="hidden" name="id" value="<?= thoatGiaTriCaLam($caLam['id']); ?>"><?php endif; ?>
            <div class="admin-form-grid admin-shift-form">
                <p><label for="tenca">Tên ca</label><input id="tenca" name="tenca" maxlength="100" required value="<?= thoatGiaTriCaLam($caLam['tenca'] ?? ''); ?>" placeholder="Ví dụ: Ca sáng"></p>
                <p><label for="giobatdau">Bắt đầu</label><input id="giobatdau" name="giobatdau" type="time" required value="<?= thoatGiaTriCaLam(isset($caLam['giobatdau']) ? substr($caLam['giobatdau'], 0, 5) : ''); ?>"></p>
                <p><label for="gioketthuc">Kết thúc</label><input id="gioketthuc" name="gioketthuc" type="time" required value="<?= thoatGiaTriCaLam(isset($caLam['gioketthuc']) ? substr($caLam['gioketthuc'], 0, 5) : ''); ?>"></p>
                <p><label for="mota">Mô tả</label><input id="mota" name="mota" value="<?= thoatGiaTriCaLam($caLam['mota'] ?? ''); ?>"></p>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $caLam ? 'Lưu ca làm' : 'Thêm ca'; ?></button>
                <?php if ($caLam): ?><a href="CaLamController.php">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <h2>Danh sách ca</h2>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã ca</th><th>Tên ca</th><th>Giờ làm</th><th>Mô tả</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachCaLam->num_rows > 0): ?>
                    <?php while ($dong = $danhSachCaLam->fetch_assoc()): ?>
                        <tr>
                            <td><?= thoatGiaTriCaLam($dong['id']); ?></td>
                            <td><strong><?= thoatGiaTriCaLam($dong['tenca']); ?></strong></td>
                            <td><?= thoatGiaTriCaLam(substr($dong['giobatdau'], 0, 5)); ?>–<?= thoatGiaTriCaLam(substr($dong['gioketthuc'], 0, 5)); ?></td>
                            <td><?= thoatGiaTriCaLam($dong['mota']); ?></td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="CaLamController.php?edit_shift=<?= urlencode($dong['id']); ?>">Sửa</a>
                                <form method="POST" action="CaLamController.php" onsubmit="return confirm('Xóa ca làm này? Ca đã được phân lịch sẽ không thể xóa.');">
                                    <input type="hidden" name="csrf_token" value="<?= thoatGiaTriCaLam($maCSRF); ?>">
                                    <input type="hidden" name="hanh_dong" value="xoa_ca">
                                    <input type="hidden" name="id" value="<?= thoatGiaTriCaLam($dong['id']); ?>">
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
        <?php if ($danhSachNhanVien->num_rows > 0 && $danhSachCaLam->num_rows > 0): ?>
            <form class="backoffice-form admin-wide-form" method="POST" action="CaLamController.php">
                <input type="hidden" name="csrf_token" value="<?= thoatGiaTriCaLam($maCSRF); ?>">
                <input type="hidden" name="hanh_dong" value="phan_lich">
                <div class="admin-form-grid">
                    <p>
                        <label for="id_nhanvien">Nhân viên</label>
                        <select id="id_nhanvien" name="id_nhanvien" required>
                            <option value="">-- Chọn nhân viên --</option>
                            <?php while ($nhanVien = $danhSachNhanVien->fetch_assoc()): ?>
                                <option value="<?= thoatGiaTriCaLam($nhanVien['id']); ?>"><?= thoatGiaTriCaLam($nhanVien['hoten']); ?> — <?= thoatGiaTriCaLam($nhanVien['chucvu']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </p>
                    <p>
                        <label for="id_ca">Ca làm</label>
                        <select id="id_ca" name="id_ca" required>
                            <option value="">-- Chọn ca --</option>
                            <?php $danhSachCaLam->data_seek(0); while ($caLamDuocChon = $danhSachCaLam->fetch_assoc()): ?>
                                <option value="<?= thoatGiaTriCaLam($caLamDuocChon['id']); ?>"><?= thoatGiaTriCaLam($caLamDuocChon['tenca']); ?> (<?= thoatGiaTriCaLam(substr($caLamDuocChon['giobatdau'], 0, 5)); ?>–<?= thoatGiaTriCaLam(substr($caLamDuocChon['gioketthuc'], 0, 5)); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </p>
                    <p><label for="ngaylam">Ngày làm</label><input id="ngaylam" name="ngaylam" type="date" min="<?= date('Y-m-d'); ?>" value="<?= thoatGiaTriCaLam(max(date('Y-m-d'), $batDauTuan->format('Y-m-d'))); ?>" required></p>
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
                <p class="market-muted"><?= $batDauTuan->format('d/m/Y'); ?> – <?= $ketThucTuan->format('d/m/Y'); ?></p>
            </div>
            <div class="admin-week-links">
                <a class="backoffice-button admin-button-link" href="CaLamController.php?week=<?= $tuanTruoc->format('Y-m-d'); ?>">&larr; Tuần trước</a>
                <a class="backoffice-button admin-button-link" href="CaLamController.php?week=<?= $tuanTiepTheo->format('Y-m-d'); ?>">Tuần sau &rarr;</a>
            </div>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Ngày</th><th>Nhân viên</th><th>Chức vụ</th><th>Ca</th><th>Điểm danh</th><th>Lý do đi muộn</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachLichLam->num_rows > 0): ?>
                    <?php while ($lichLam = $danhSachLichLam->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($lichLam['ngaylam'])); ?></td>
                            <td><?= thoatGiaTriCaLam($lichLam['hoten']); ?></td>
                            <td><?= thoatGiaTriCaLam($lichLam['chucvu']); ?></td>
                            <td><?= thoatGiaTriCaLam($lichLam['tenca']); ?> <span class="market-muted"><?= thoatGiaTriCaLam(substr($lichLam['giobatdau'], 0, 5)); ?>–<?= thoatGiaTriCaLam(substr($lichLam['gioketthuc'], 0, 5)); ?></span></td>
                            <td><?= ['chuadiemdanh' => 'Chưa điểm danh', 'dunggio' => 'Đúng giờ', 'dimuon' => 'Đi muộn', 'vangmat' => 'Vắng mặt'][$lichLam['trangthai_diemdanh']] ?? 'Chưa điểm danh'; ?></td>
                            <td>
                                <?php if ($lichLam['trangthai_diemdanh'] === 'dimuon'): ?>
                                    <?= thoatGiaTriCaLam(trim($lichLam['ghichu'] ?? '') !== '' ? $lichLam['ghichu'] : 'Chưa ghi nhận lý do'); ?>
                                <?php else: ?>
                                    <span class="market-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($lichLam['ngaylam'] >= date('Y-m-d') && in_array($lichLam['trangthai_diemdanh'], ['', 'chuadiemdanh'], true)): ?>
                                    <form method="POST" action="CaLamController.php" onsubmit="return confirm('Xóa lịch làm này?');">
                                        <input type="hidden" name="csrf_token" value="<?= thoatGiaTriCaLam($maCSRF); ?>">
                                        <input type="hidden" name="hanh_dong" value="xoa_lich">
                                        <input type="hidden" name="id" value="<?= (int) $lichLam['id']; ?>">
                                        <input type="hidden" name="week" value="<?= $batDauTuan->format('Y-m-d'); ?>">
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
<?php require __DIR__ . '/partials/footer.php'; ?>
