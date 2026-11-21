<?php
function thoatGiaTriKhuyenMai($giaTri) {
    return htmlspecialchars((string) ($giaTri ?? ''), ENT_QUOTES, 'UTF-8');
}

$tenHang = [
    'TatCa' => 'Tất cả hạng',
    'Dong' => 'Đồng',
    'Bac' => 'Bạc',
    'Vang' => 'Vàng',
    'KimCuong' => 'Kim cương'
];
$tieuDeTrangQuanTri = 'Khuyến mãi và thành viên';
$moTaTrangQuanTri = 'Thiết lập ưu đãi theo hạng, chương trình khuyến mãi và phiếu giảm giá.';
$mucDieuHuongDangChon = 'promotions';
require __DIR__ . '/partials/header.php';
?>
<main class="backoffice-main">
    <?php if ($thongBao !== ''): ?>
        <p class="backoffice-notice backoffice-notice-success" role="status"><?= thoatGiaTriKhuyenMai($thongBao); ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p class="backoffice-notice backoffice-notice-error" role="alert"><?= thoatGiaTriKhuyenMai($loi); ?></p>
    <?php endif; ?>

    <section class="backoffice-panel">
        <h2>Cấu hình hạng thành viên</h2>
        <p class="market-muted">Điểm tích lũy được cộng 10.000đ = 1 điểm sau khi đơn hàng đã giao thành công.</p>
        <form class="backoffice-form" method="POST" action="KhuyenMaiController.php">
            <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhuyenMai($csrf); ?>">
            <input type="hidden" name="hanh_dong" value="luu_cau_hinh">
            <div class="admin-form-grid">
                <?php if ($cauHinhThanhVien): ?>
                    <?php while ($dong = $cauHinhThanhVien->fetch_assoc()):
                        $hang = $dong['hangthanhvien'];
                    ?>
                        <div>
                            <h3><?= thoatGiaTriKhuyenMai($tenHang[$hang] ?? $hang); ?></h3>
                            <p><label>Điểm nâng hạng</label><input type="number" name="diem_<?= thoatGiaTriKhuyenMai($hang); ?>" min="0" value="<?= (int) $dong['diem_nang_hang']; ?>" <?= $hang === 'Dong' ? 'readonly' : ''; ?>></p>
                            <p><label>Giảm mặc định (%)</label><input type="number" name="giam_<?= thoatGiaTriKhuyenMai($hang); ?>" min="0" max="100" step="0.01" value="<?= (float) $dong['phan_tram_giam']; ?>"></p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="admin-form-actions"><button class="backoffice-button" type="submit">Lưu cấu hình thành viên</button></div>
        </form>
    </section>

    <div class="row g-3">
        <section class="backoffice-panel col-12 col-lg-6">
            <h2>Tạo chương trình khuyến mãi</h2>
            <form class="backoffice-form" method="POST" action="KhuyenMaiController.php">
                <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhuyenMai($csrf); ?>">
                <input type="hidden" name="hanh_dong" value="luu_khuyen_mai">
                <p><label>Tên chương trình</label><input type="text" name="tenchuongtrinh" maxlength="150" required></p>
                <p><label>Áp dụng hạng</label><select name="hangthanhvien">
                    <?php foreach ($tenHang as $ma => $ten): ?><option value="<?= thoatGiaTriKhuyenMai($ma); ?>"><?= thoatGiaTriKhuyenMai($ten); ?></option><?php endforeach; ?>
                </select></p>
                <p><label>Giảm theo phần trăm</label><input type="number" name="phan_tram_giam" min="0.01" max="100" step="0.01" required></p>
                <p><label>Giá trị đơn tối thiểu</label><input type="number" name="dontoithieu" min="0" step="1000" value="0" required></p>
                <p><label>Bắt đầu</label><input type="datetime-local" name="batdau" required></p>
                <p><label>Kết thúc</label><input type="datetime-local" name="ketthuc" required></p>
                <button class="backoffice-button" type="submit">Tạo khuyến mãi</button>
            </form>
        </section>

        <section class="backoffice-panel col-12 col-lg-6">
            <h2>Tạo phiếu giảm giá</h2>
            <form class="backoffice-form" method="POST" action="KhuyenMaiController.php">
                <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhuyenMai($csrf); ?>">
                <input type="hidden" name="hanh_dong" value="luu_phieu">
                <p><label>Mã phiếu</label><input type="text" name="ma" minlength="4" maxlength="30" required placeholder="Ví dụ: VANGSALE10"></p>
                <p><label>Dành cho hạng</label><select name="hangthanhvien">
                    <?php foreach ($tenHang as $ma => $ten): ?><option value="<?= thoatGiaTriKhuyenMai($ma); ?>"><?= thoatGiaTriKhuyenMai($ten); ?></option><?php endforeach; ?>
                </select></p>
                <p><label>Giảm theo phần trăm</label><input type="number" name="phan_tram_giam" min="0.01" max="100" step="0.01" required></p>
                <p><label>Giá trị đơn tối thiểu</label><input type="number" name="dontoithieu" min="0" step="1000" value="0" required></p>
                <p><label>Bắt đầu</label><input type="datetime-local" name="batdau" required></p>
                <p><label>Kết thúc</label><input type="datetime-local" name="ketthuc" required></p>
                <p><label>Số lượt sử dụng</label><input type="number" name="soluong" min="1" value="100" required></p>
                <button class="backoffice-button" type="submit">Tạo phiếu giảm giá</button>
            </form>
        </section>
    </div>

    <section class="backoffice-panel">
        <h2>Chương trình đang quản lý</h2>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Tên chương trình</th><th>Hạng</th><th>Giảm</th><th>Thời gian</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachKhuyenMai && $danhSachKhuyenMai->num_rows > 0): ?>
                    <?php while ($dong = $danhSachKhuyenMai->fetch_assoc()):
                        $dangHoatDong = $dong['trangthai'] === 'hoatdong';
                    ?>
                        <tr>
                            <td><strong><?= thoatGiaTriKhuyenMai($dong['tenchuongtrinh']); ?></strong></td>
                            <td><?= thoatGiaTriKhuyenMai($tenHang[$dong['hangthanhvien']] ?? $dong['hangthanhvien']); ?></td>
                            <td><?= number_format((float) $dong['phan_tram_giam'], 2, ',', '.'); ?>%</td>
                            <td><?= date('d/m/Y H:i', strtotime($dong['batdau'])); ?> – <?= date('d/m/Y H:i', strtotime($dong['ketthuc'])); ?></td>
                            <td><?= $dangHoatDong ? 'Đang hoạt động' : 'Tạm dừng'; ?></td>
                            <td>
                                <form method="POST" action="KhuyenMaiController.php">
                                    <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhuyenMai($csrf); ?>">
                                    <input type="hidden" name="hanh_dong" value="doi_khuyen_mai">
                                    <input type="hidden" name="id" value="<?= (int) $dong['id']; ?>">
                                    <button class="backoffice-button" type="submit"><?= $dangHoatDong ? 'Tạm dừng' : 'Kích hoạt'; ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Chưa có chương trình khuyến mãi.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="backoffice-panel">
        <h2>Danh sách phiếu giảm giá</h2>
        <div class="backoffice-table-wrap">
            <table class="backoffice-table">
                <thead><tr><th>Mã phiếu</th><th>Hạng</th><th>Giảm</th><th>Đơn tối thiểu</th><th>Thời gian</th><th>Lượt dùng</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
                <tbody>
                <?php if ($danhSachPhieu && $danhSachPhieu->num_rows > 0): ?>
                    <?php while ($dong = $danhSachPhieu->fetch_assoc()):
                        $dangHoatDong = $dong['trangthai'] === 'hoatdong';
                    ?>
                        <tr>
                            <td><strong><?= thoatGiaTriKhuyenMai($dong['ma']); ?></strong></td>
                            <td><?= thoatGiaTriKhuyenMai($tenHang[$dong['hangthanhvien']] ?? $dong['hangthanhvien']); ?></td>
                            <td><?= number_format((float) $dong['phan_tram_giam'], 2, ',', '.'); ?>%</td>
                            <td><?= number_format((float) $dong['dontoithieu'], 0, ',', '.'); ?>đ</td>
                            <td><?= date('d/m/Y H:i', strtotime($dong['batdau'])); ?> – <?= date('d/m/Y H:i', strtotime($dong['ketthuc'])); ?></td>
                            <td><?= (int) $dong['soluongdadung']; ?>/<?= (int) $dong['soluong']; ?></td>
                            <td><?= $dangHoatDong ? 'Đang hoạt động' : 'Tạm dừng'; ?></td>
                            <td>
                                <form method="POST" action="KhuyenMaiController.php">
                                    <input type="hidden" name="csrf_token" value="<?= thoatGiaTriKhuyenMai($csrf); ?>">
                                    <input type="hidden" name="hanh_dong" value="doi_phieu">
                                    <input type="hidden" name="id" value="<?= (int) $dong['id']; ?>">
                                    <button class="backoffice-button" type="submit"><?= $dangHoatDong ? 'Tạm dừng' : 'Kích hoạt'; ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">Chưa có phiếu giảm giá.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
