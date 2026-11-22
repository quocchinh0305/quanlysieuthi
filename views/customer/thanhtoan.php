<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page">
<header class="market-header">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <a class="market-brand" href="/quanlysieuthi/views/customer/dashboard.php"><span class="market-brand-mark">V</span>VQC Market</a>
        <a class="market-link" href="/quanlysieuthi/controller/customer/CartController.php?action=index">&larr; Quay lại giỏ hàng</a>
    </div>
</header>
<main class="container py-4 py-lg-5">
    <div class="market-eyebrow mb-2">Hoàn tất đơn hàng</div>
    <h1 class="market-section-title mb-4">Thanh toán đơn hàng</h1>

    <form class="market-panel p-3 p-md-4" action="/quanlysieuthi/controller/customer/ThanhToanController.php?action=xu_ly" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <?php require __DIR__ . '/partials/thanhtoan/thong_tin_giao_hang.php'; ?>

        <?php require __DIR__ . '/partials/thanhtoan/khuyen_mai.php'; ?>

        <?php require __DIR__ . '/partials/thanhtoan/tom_tat_don_hang.php'; ?>

        <div class="text-end">
            <button class="btn market-btn-primary px-4 py-2" type="submit">Xác nhận đặt hàng</button>
        </div>
    </form>
</main>
<?php require __DIR__ . '/partials/thanhtoan/tuong_tac.php'; ?>
</body>
</html>