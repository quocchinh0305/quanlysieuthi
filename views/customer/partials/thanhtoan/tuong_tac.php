<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.coupon-tag').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('ma_giam_gia').value = this.dataset.ma;
            document.querySelectorAll('.coupon-tag').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
        });
    });

    var btnApDung = document.getElementById('btn-ap-dung-ma');
    if (btnApDung) {
        btnApDung.addEventListener('click', function() {
            var maInput = document.getElementById('ma_giam_gia');
            var ma = maInput.value.trim().toUpperCase();
            if (ma === '') {
                alert('Vui lòng nhập mã giảm giá.');
                maInput.focus();
                return;
            }
            window.location.href = '/quanlysieuthi/controller/customer/ThanhToanController.php?action=form_thanh_toan&ma_giam_gia=' + encodeURIComponent(ma);
        });
    }

    var maInput = document.getElementById('ma_giam_gia');
    if (maInput) {
        maInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnApDung.click();
            }
        });
    }
});
</script>
