<section class="market-form-section mb-4">
    <h2 class="h5 fw-bold mb-3">Thông tin người nhận hàng</h2>

    <div class="mb-3">
        <label class="form-label fw-semibold" for="ten_nguoinhan">Tên người nhận:</label>
        <input class="form-control" type="text" id="ten_nguoinhan" name="ten_nguoinhan" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold" for="sdt_nguoinhan">Số điện thoại:</label>
        <input class="form-control" type="text" id="sdt_nguoinhan" name="sdt_nguoinhan" value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>

    <div>
        <label class="form-label fw-semibold" for="diachi">Địa chỉ nhận hàng:</label>
        <textarea class="form-control" id="diachi" name="diachi" rows="3" required><?= htmlspecialchars($_SESSION['user_address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>
</section>

<section class="market-form-section mb-4">
    <h2 class="h5 fw-bold mb-3">Phương thức thanh toán</h2>
    <div class="market-payment-option mb-2">
        <label class="form-check-label d-flex align-items-center gap-2">
            <input class="form-check-input mt-0" type="radio" name="phuongthuc_thanhtoan" value="tienmat" checked> Tiền mặt khi nhận hàng (COD)
        </label>
    </div>
    <div class="market-payment-option">
        <label class="form-check-label d-flex align-items-center gap-2">
            <input class="form-check-input mt-0" type="radio" name="phuongthuc_thanhtoan" value="chuyenkhoan"> Chuyển khoản ngân hàng
        </label>
    </div>
</section>
