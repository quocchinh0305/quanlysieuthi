<!-- Biểu đồ cột doanh thu -->
<div class="row g-3 g-xl-4 mt-1">
    <!-- Biểu đồ theo ngày -->
    <div class="col-12 col-xl-7">
        <section class="card admin-dashboard-panel h-100" aria-labelledby="daily-chart-title">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 id="daily-chart-title" class="h5 mb-1">📊 Doanh thu theo ngày</h2>
                    <p class="text-secondary small mb-0">So sánh doanh thu từng ngày trong kỳ. <em>Bấm vào cột để xem lịch sử đơn hàng.</em></p>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Chế độ xem biểu đồ ngày">
                    <button class="btn btn-outline-success active" type="button" id="btnNgay_doanhthu" onclick="chuyenCheDo('ngay', 'doanhthu')">Doanh thu</button>
                    <button class="btn btn-outline-success" type="button" id="btnNgay_sodon" onclick="chuyenCheDo('ngay', 'sodon')">Số đơn</button>
                </div>
            </div>
            <div class="card-body">
                <?php if (count($duLieuNgay_nhan) > 0): ?>
                    <div style="position: relative; width: 100%; min-height: 350px;">
                        <canvas id="bieuDoNgay"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center text-secondary py-5">
                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📭</div>
                        Chưa có doanh thu trong khoảng ngày này.
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Biểu đồ theo tháng -->
    <div class="col-12 col-xl-5">
        <section class="card admin-dashboard-panel h-100" aria-labelledby="monthly-chart-title">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 id="monthly-chart-title" class="h5 mb-1">📈 Doanh thu theo tháng</h2>
                    <p class="text-secondary small mb-0">So sánh 12 tháng gần nhất. <em>Bấm vào cột để xem chi tiết tháng đó.</em></p>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Chế độ xem biểu đồ tháng">
                    <button class="btn btn-outline-success active" type="button" id="btnThang_doanhthu" onclick="chuyenCheDo('thang', 'doanhthu')">Doanh thu</button>
                    <button class="btn btn-outline-success" type="button" id="btnThang_sodon" onclick="chuyenCheDo('thang', 'sodon')">Số đơn</button>
                </div>
            </div>
            <div class="card-body">
                <?php if (count($duLieuThang_nhan) > 0): ?>
                    <div style="position: relative; width: 100%; min-height: 350px;">
                        <canvas id="bieuDoThang"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center text-secondary py-5">
                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📭</div>
                        Chưa có dữ liệu doanh thu theo tháng.
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<!-- Bảng chi tiết doanh thu theo kênh -->
<div class="row g-3 g-xl-4 mt-1">
    <div class="col-12">
        <section class="card admin-dashboard-panel h-100" aria-labelledby="channel-revenue-title">
            <div class="card-header">
                <div>
                    <h2 id="channel-revenue-title" class="h5 mb-1">Hiệu quả theo kênh</h2>
                    <p class="text-secondary small mb-0">So sánh bán tại quầy và trực tuyến.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 backoffice-table">
                    <thead><tr><th>Kênh bán</th><th>Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
                    <tbody>
                    <?php if ($doanhThuTheoLoaiDon->num_rows > 0): ?>
                        <?php while ($dong = $doanhThuTheoLoaiDon->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-semibold"><?= $dong['loai_don'] === 'tai_quay' ? 'Tại quầy' : 'Trực tuyến'; ?></td>
                                <td><?= number_format((int) $dong['sodon'], 0, ',', '.'); ?></td>
                                <td class="text-end backoffice-price"><?= number_format((float) $dong['doanhthu'], 0, ',', '.'); ?>đ</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td class="text-center text-secondary py-4" colspan="3">Chưa có dữ liệu trong kỳ.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
