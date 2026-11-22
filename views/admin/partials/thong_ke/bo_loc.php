<section class="admin-dashboard-filter card border-0 shadow-sm" aria-labelledby="report-filter-title">
    <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h2 id="report-filter-title" class="h5 mb-1">Báo cáo doanh thu</h2>
                <p class="text-secondary mb-0">Chọn khoảng thời gian muốn xem.</p>
            </div>
            <form class="row g-2 align-items-end" method="GET" action="ThongKeController.php">
                <div class="col-12 col-sm-auto">
                    <label class="form-label small fw-semibold mb-1" for="date-from">Từ ngày</label>
                    <input class="form-control" id="date-from" type="date" name="from" value="<?= $thoatDuLieuThongKe($tuNgay); ?>" required>
                </div>
                <div class="col-12 col-sm-auto">
                    <label class="form-label small fw-semibold mb-1" for="date-to">Đến ngày</label>
                    <input class="form-control" id="date-to" type="date" name="to" value="<?= $thoatDuLieuThongKe($denNgay); ?>" required>
                </div>
                <div class="col-12 col-sm-auto">
                    <button class="btn btn-success w-100" type="submit">Xem báo cáo</button>
                </div>
            </form>
        </div>
    </div>
</section>

<div class="admin-dashboard-period">
    Kỳ báo cáo:
    <strong><?= date('d/m/Y', strtotime($tuNgay)); ?> – <?= date('d/m/Y', strtotime($denNgay)); ?></strong>
</div>
