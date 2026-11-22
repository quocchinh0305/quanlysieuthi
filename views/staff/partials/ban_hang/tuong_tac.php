<script>
    const nhomTienMat = document.getElementById('pos-tien-mat');
    const tienKhachTra = document.getElementById('tien_khach_tra');
    const hinhThucThanhToan = document.querySelector('.pos-payment-methods');

    function capNhatONhapTienMat() {
        const traTienMat = hinhThucThanhToan.querySelector('input:checked')?.value === 'tienmat';
        nhomTienMat.hidden = !traTienMat;
        tienKhachTra.disabled = !traTienMat;
    }

    hinhThucThanhToan.addEventListener('change', capNhatONhapTienMat);
    window.addEventListener('pageshow', capNhatONhapTienMat);
    capNhatONhapTienMat();

    <?php if ($phieuKhaDung || $giamTuDong): ?>
        const soDienThoai = document.getElementById('sdt_khach');
        const soDaTraCuu = soDienThoai.value.trim();
        const maGiamGia = document.getElementById('ma_giam_gia');
        const giamTuDong = document.getElementById('pos-giam-tu-dong');
        const thucThu = document.getElementById('pos-thuc-thu');
        const tamTinh = Number(thucThu.dataset.tamTinh);
        const dinhDangTien = new Intl.NumberFormat('vi-VN', { maximumFractionDigits: 0 });

        function capNhatThucThu() {
            const giamCoDinh = giamTuDong && !giamTuDong.hidden ? Number(giamTuDong.dataset.soTien) : 0;
            const phanTram = Number(maGiamGia?.selectedOptions[0]?.dataset.giam ?? 0);
            const tienGiam = giamCoDinh + Math.round(tamTinh * phanTram / 100);
            thucThu.textContent = dinhDangTien.format(Math.max(0, tamTinh - tienGiam)) + 'đ';
        }

        soDienThoai.addEventListener('input', () => {
            const daDoiSo = soDienThoai.value.trim() !== soDaTraCuu;
            if (giamTuDong) {
                giamTuDong.hidden = daDoiSo;
            }
            if (maGiamGia) {
                maGiamGia.disabled = daDoiSo;
                if (daDoiSo) {
                    maGiamGia.value = '';
                }
            }
            capNhatThucThu();
        });
        maGiamGia?.addEventListener('change', capNhatThucThu);
        capNhatThucThu();
    <?php endif; ?>
</script>
