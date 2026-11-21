<?php
$tieuDeTrangQuanTri = 'Nhật ký thao tác';
$moTaTrangQuanTri = 'Theo dõi các thao tác duyệt đơn, hủy đơn và thay đổi quan trọng.';
$mucDieuHuongDangChon = 'audit';
$coDungBootstrap = true;
require __DIR__ . '/partials/header.php';
?>
<main class="admin-content container-fluid">
    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-1">Nhật ký gần đây</h2>
            <p class="text-secondary mb-0">Danh sách tối đa 200 thao tác mới nhất.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 backoffice-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Tài khoản</th>
                        <th>Hành động</th>
                        <th>Đối tượng</th>
                        <th>Mã đối tượng</th>
                        <th>Nội dung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($danhSachNhatKy && $danhSachNhatKy->num_rows > 0): ?>
                        <?php while ($dong = $danhSachNhatKy->fetch_assoc()):
                            $hanhDong = [
                                'duyet_don' => 'Duyệt đơn',
                                'huy_don' => 'Hủy đơn'
                            ][$dong['hanh_dong']] ?? htmlspecialchars($dong['hanh_dong'], ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($dong['created_at'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($dong['email'] ?? $dong['id_nguoidung'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= $hanhDong; ?></td>
                                <td><?= htmlspecialchars($dong['doi_tuong'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><strong><?= htmlspecialchars($dong['ma_doi_tuong'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?= htmlspecialchars($dong['noi_dung'] ?: '—', ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-secondary py-4">Chưa có nhật ký thao tác.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
