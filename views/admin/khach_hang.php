<?php
function thoatGiaTriKhachHang($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}
$tieuDeTrangQuanTri = 'Quản lý khách hàng';
$moTaTrangQuanTri = 'Thêm, cập nhật, khóa tài khoản và thay đổi hạng thành viên.';
$mucDieuHuongDangChon = 'customers';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriKhachHang($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriKhachHang($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2><?= $dangChinhSua ? 'Cập nhật khách hàng ' . thoatGiaTriKhachHang($maKhachHang) : 'Thêm khách hàng mới'; ?></h2>
        <form class="backoffice-form admin-wide-form" method="POST" action="KhachHangController.php?hanh_dong=luu<?= $dangChinhSua ? '&amp;id=' . urlencode($maKhachHang) : ''; ?>">
            <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhachHang($maCSRF); ?>">
            <?php if ($dangChinhSua): ?><input type="hidden" name="id" value="<?= thoatGiaTriKhachHang($maKhachHang); ?>"><?php endif; ?>
            <div class="admin-form-grid">
                <p><label for="hoten">Họ tên</label><input id="hoten" name="hoten" maxlength="100" required value="<?= thoatGiaTriKhachHang($khachHang['hoten']); ?>"></p>
                <p><label for="email">Email đăng nhập</label><input id="email" name="email" type="email" maxlength="100" required value="<?= thoatGiaTriKhachHang($khachHang['email']); ?>"></p>
                <p><label for="sodienthoai">Số điện thoại</label><input id="sodienthoai" name="sodienthoai" maxlength="15" required value="<?= thoatGiaTriKhachHang($khachHang['sodienthoai']); ?>"></p>
                <p><label for="ngaysinh">Ngày sinh</label><input id="ngaysinh" name="ngaysinh" type="date" value="<?= thoatGiaTriKhachHang($khachHang['ngaysinh']); ?>"></p>
                <p>
                    <label for="gioitinh">Giới tính</label>
                    <select id="gioitinh" name="gioitinh" required>
                        <option value="nam" <?= $khachHang['gioitinh'] === 'nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="nu" <?= $khachHang['gioitinh'] === 'nu' ? 'selected' : ''; ?>>Nữ</option>
                        <option value="khac" <?= $khachHang['gioitinh'] === 'khac' ? 'selected' : ''; ?>>Khác</option>
                    </select>
                </p>
                <p><label for="diemtichluy">Điểm tích lũy</label><input id="diemtichluy" name="diemtichluy" type="number" min="0" max="2147483647" step="1" required value="<?= thoatGiaTriKhachHang($khachHang['diemtichluy']); ?>"></p>
                <p>
                    <label for="hangthanhvien">Hạng thành viên</label>
                    <input id="cap_nhat_theo" name="cap_nhat_theo" type="hidden" value="">
                    <select id="hangthanhvien" name="hangthanhvien" required>
                        <option value="Dong" data-nguong="<?= isset($nguongTheoHang['Dong']) ? (int) $nguongTheoHang['Dong'] : ''; ?>" <?= $khachHang['hangthanhvien'] === 'Dong' ? 'selected' : ''; ?>>Đồng</option>
                        <option value="Bac" data-nguong="<?= isset($nguongTheoHang['Bac']) ? (int) $nguongTheoHang['Bac'] : ''; ?>" <?= $khachHang['hangthanhvien'] === 'Bac' ? 'selected' : ''; ?>>Bạc</option>
                        <option value="Vang" data-nguong="<?= isset($nguongTheoHang['Vang']) ? (int) $nguongTheoHang['Vang'] : ''; ?>" <?= $khachHang['hangthanhvien'] === 'Vang' ? 'selected' : ''; ?>>Vàng</option>
                        <option value="KimCuong" data-nguong="<?= isset($nguongTheoHang['KimCuong']) ? (int) $nguongTheoHang['KimCuong'] : ''; ?>" <?= $khachHang['hangthanhvien'] === 'KimCuong' ? 'selected' : ''; ?>>Kim cương</option>
                    </select>
                </p>
                <p><label for="diachi">Địa chỉ</label><input id="diachi" name="diachi" value="<?= thoatGiaTriKhachHang($khachHang['diachi']); ?>"></p>
                <?php if (!$dangChinhSua): ?>
                    <p><label for="matkhau">Mật khẩu khởi tạo</label><input id="matkhau" name="matkhau" type="password" minlength="8" required autocomplete="new-password"></p>
                <?php else: ?>
                    <p><label for="matkhau">Mật khẩu mới (để trống nếu giữ nguyên)</label><input id="matkhau" name="matkhau" type="password" minlength="8" autocomplete="new-password"></p>
                <?php endif; ?>
            </div>
            <div class="admin-form-actions">
                <button class="backoffice-button" type="submit"><?= $dangChinhSua ? 'Lưu thay đổi' : 'Thêm khách hàng'; ?></button>
                <?php if ($dangChinhSua): ?><a href="KhachHangController.php">Hủy</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="backoffice-panel">
        <div class="admin-section-heading">
            <h2>Danh sách khách hàng</h2>
            <form class="admin-search-form" method="GET" action="KhachHangController.php">
                <input type="search" name="q" value="<?= thoatGiaTriKhachHang($_GET['q'] ?? ''); ?>" placeholder="Tìm mã, tên, email, số điện thoại...">
                <button class="backoffice-button" type="submit">Tìm</button>
            </form>
        </div>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã</th><th>Khách hàng</th><th>Liên hệ</th><th>Điểm tích lũy</th><th>Hạng thành viên</th><th>Tài khoản</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachKhachHang->num_rows > 0): ?>
                    <?php while ($dong = $danhSachKhachHang->fetch_assoc()):
                        $tenHang = ['Dong' => 'Đồng', 'Bac' => 'Bạc', 'Vang' => 'Vàng', 'KimCuong' => 'Kim cương'][$dong['hangthanhvien']] ?? $dong['hangthanhvien'];
                        $daBiKhoa = $dong['trangthai_taikhoan'] === 'bikhoa';
                    ?>
                        <tr>
                            <td><?= thoatGiaTriKhachHang($dong['id']); ?></td>
                            <td><strong><?= thoatGiaTriKhachHang($dong['hoten']); ?></strong></td>
                            <td><?= thoatGiaTriKhachHang($dong['sodienthoai']); ?><br><span class="market-muted"><?= thoatGiaTriKhachHang($dong['email']); ?></span></td>
                            <td><?= number_format((int) $dong['diemtichluy'], 0, ',', '.'); ?> điểm</td>
                            <td><strong><?= thoatGiaTriKhachHang($tenHang); ?></strong></td>
                            <td>
                                <?php if (empty($dong['id_taikhoan'])): ?>
                                    <span class="admin-status admin-status-tamnghi">Chưa có tài khoản</span>
                                <?php else: ?>
                                    <span class="admin-status <?= $daBiKhoa ? 'admin-status-danghiviec' : 'admin-status-danglam'; ?>"><?= $daBiKhoa ? 'Đã khóa' : 'Hoạt động'; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-actions">
                                <a class="backoffice-button admin-button-link" href="KhachHangController.php?hanh_dong=sua&amp;id=<?= urlencode($dong['id']); ?>">Sửa</a>
                                <?php if (!empty($dong['id_taikhoan'])): ?>
                                    <form method="POST" action="KhachHangController.php?hanh_dong=doi_trang_thai" onsubmit="return confirm('<?= $daBiKhoa ? 'Mở khóa' : 'Khóa'; ?> tài khoản khách hàng này?');">
                                        <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhachHang($maCSRF); ?>">
                                        <input type="hidden" name="id" value="<?= thoatGiaTriKhachHang($dong['id']); ?>">
                                        <button class="backoffice-button <?= $daBiKhoa ? 'backoffice-button-secondary' : 'admin-button-danger'; ?>" type="submit"><?= $daBiKhoa ? 'Mở khóa' : 'Khóa tài khoản'; ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td class="pos-empty" colspan="7">Chưa có khách hàng phù hợp.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
    const diemTichLuy = document.getElementById('diemtichluy');
    const hangThanhVien = document.getElementById('hangthanhvien');
    const capNhatTheo = document.getElementById('cap_nhat_theo');

    diemTichLuy.addEventListener('input', () => {
        capNhatTheo.value = 'diem';
        if (diemTichLuy.value === '' || !diemTichLuy.validity.valid) {
            return;
        }

        let hangDuDieuKien = 'Dong';
        for (const hang of hangThanhVien.options) {
            if (hang.dataset.nguong !== '' && diemTichLuy.valueAsNumber >= Number(hang.dataset.nguong)) {
                hangDuDieuKien = hang.value;
            }
        }
        hangThanhVien.value = hangDuDieuKien;
    });

    hangThanhVien.addEventListener('change', () => {
        const nguong = hangThanhVien.selectedOptions[0].dataset.nguong;
        if (nguong !== '') {
            capNhatTheo.value = 'hang';
            diemTichLuy.value = nguong;
        }
    });
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
