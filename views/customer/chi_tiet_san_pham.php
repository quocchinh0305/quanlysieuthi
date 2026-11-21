<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $sanPham ? htmlspecialchars($sanPham['tensp'], ENT_QUOTES, 'UTF-8') : 'Không tìm thấy sản phẩm'; ?> - VQC Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261121" rel="stylesheet">
</head>
<body class="market-page">
<header class="market-header">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
        <a class="market-link" href="/quanlysieuthi/views/customer/dashboard.php">&larr; Quay lại mua sắm</a>
    </div>
</header>
<main class="container py-4 py-lg-5">
    <?php if (!$sanPham): ?>
        <div class="market-empty">
            <div class="fs-1 mb-3" aria-hidden="true">🛍️</div>
            <h1 class="h4 fw-bold">Không tìm thấy sản phẩm</h1>
            <p class="market-muted mb-4">Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.</p>
            <a class="btn market-btn-primary rounded-pill px-4" href="/quanlysieuthi/views/customer/dashboard.php">Xem tất cả sản phẩm</a>
        </div>
    <?php else: ?>
        <?php
        $duongDanAnh = getProductImageUrl($sanPham['image'] ?? '');
        $soLuongTon = (int) $sanPham['so_luong_ton'];
        ?>
        <article class="market-detail-panel row g-0">
            <div class="col-lg-5 market-detail-image">
                <?php if ($duongDanAnh !== ''): ?>
                    <img src="<?= htmlspecialchars($duongDanAnh, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($sanPham['tensp'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php else: ?>
                    <span aria-hidden="true">🛍️</span>
                <?php endif; ?>
            </div>
            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column">
                <div class="market-eyebrow mb-2"><?= htmlspecialchars($sanPham['tendanhmuc'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                <h1 class="market-detail-title"><?= htmlspecialchars($sanPham['tensp'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <div class="market-detail-price mb-3">
                    <?= number_format((float) $sanPham['giasp'], 0, ',', '.'); ?>đ
                    <span>/ <?= htmlspecialchars($sanPham['donvi'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="small <?= $soLuongTon > 0 ? 'text-success' : 'text-secondary'; ?> mb-4">
                    <?= $soLuongTon > 0 ? 'Còn hàng · ' . number_format($soLuongTon, 0, ',', '.') . ' ' . htmlspecialchars($sanPham['donvi'], ENT_QUOTES, 'UTF-8') : 'Tạm hết hàng'; ?>
                </div>
                <div class="market-detail-description mb-4">
                    <h2 class="h6 fw-bold">Mô tả sản phẩm</h2>
                    <p><?= nl2br(htmlspecialchars($sanPham['mota'] ?: 'Đang cập nhật mô tả sản phẩm.', ENT_QUOTES, 'UTF-8')); ?></p>
                </div>
                <dl class="market-detail-meta mb-4">
                    <div><dt>Mã sản phẩm</dt><dd><?= htmlspecialchars($sanPham['id'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
                    <div><dt>Mã vạch</dt><dd><?= htmlspecialchars($sanPham['mavach'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
                    <div><dt>Nhà cung cấp</dt><dd><?= htmlspecialchars($sanPham['tennhacungcap'] ?: 'Đang cập nhật', ENT_QUOTES, 'UTF-8'); ?></dd></div>
                </dl>
                <?php if ($soLuongTon > 0): ?>
                    <form class="mt-auto" action="/quanlysieuthi/controller/customer/CartController.php?action=add" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($sanPham['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button class="btn market-btn-primary px-5 py-2" type="submit">+ Thêm vào giỏ hàng</button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-light px-5 py-2 mt-auto" type="button" disabled>Tạm hết hàng</button>
                <?php endif; ?>
            </div>
        </article>
    <?php endif; ?>
</main>
</body>
</html>
