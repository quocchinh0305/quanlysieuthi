<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function() {
    // === Dữ liệu từ PHP ===
    const duLieuNgay = {
        nhan: <?= json_encode($duLieuNgay_nhan, JSON_UNESCAPED_UNICODE); ?>,
        ngayGoc: <?= json_encode($duLieuNgay_ngayGoc); ?>,
        doanhthu: <?= json_encode($duLieuNgay_doanhthu); ?>,
        sodon: <?= json_encode($duLieuNgay_sodon); ?>
    };

    const duLieuThang = {
        nhan: <?= json_encode($duLieuThang_nhan, JSON_UNESCAPED_UNICODE); ?>,
        thangGoc: <?= json_encode($duLieuThang_thangGoc); ?>,
        doanhthu: <?= json_encode($duLieuThang_doanhthu); ?>,
        sodon: <?= json_encode($duLieuThang_sodon); ?>
    };

    // === Hàm format tiền VND ===
    function formatVND(giaTri) {
        return new Intl.NumberFormat('vi-VN').format(giaTri) + 'đ';
    }

    // === Màu sắc biểu đồ ===
    const mauDoanhThu = {
        bg: 'rgba(24, 134, 75, 0.7)',
        border: 'rgba(24, 134, 75, 1)',
        hoverBg: 'rgba(24, 134, 75, 0.9)'
    };
    const mauSoDon = {
        bg: 'rgba(54, 162, 235, 0.7)',
        border: 'rgba(54, 162, 235, 1)',
        hoverBg: 'rgba(54, 162, 235, 0.9)'
    };

    // === Tạo biểu đồ ===
    let bieuDoNgay = null;
    let bieuDoThang = null;

    function taoCauHinh(nhan, duLieu, tieuDe, laDoanhthu, mau) {
        return {
            type: 'bar',
            data: {
                labels: nhan,
                datasets: [{
                    label: tieuDe,
                    data: duLieu,
                    backgroundColor: mau.bg,
                    borderColor: mau.border,
                    hoverBackgroundColor: mau.hoverBg,
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 60
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(29, 43, 34, 0.92)',
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 13 },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                if (laDoanhthu) {
                                    return ' Doanh thu: ' + formatVND(context.parsed.y);
                                }
                                return ' Số đơn: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y);
                            },
                            afterBody: function() {
                                return '👆 Bấm để xem chi tiết';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 12, weight: '500' },
                            color: '#748078'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(232, 238, 233, 0.8)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#748078',
                            callback: function(value) {
                                if (laDoanhthu) {
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'tr';
                                    if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                                    return value;
                                }
                                return value;
                            }
                        }
                    }
                },
                animation: {
                    duration: 800,
                    easing: 'easeOutQuart'
                },
                onHover: function(event, elements) {
                    event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                }
            }
        };
    }

    // === Xử lý click vào cột biểu đồ ===
    function xuLyClickNgay(event, elements) {
        if (elements.length > 0) {
            const idx = elements[0].index;
            const ngay = duLieuNgay.ngayGoc[idx];
            if (ngay) {
                window.location.href = '/quanlysieuthi/controller/staff/BanHangController.php?hanh_dong=lich_su&ngay=' + encodeURIComponent(ngay);
            }
        }
    }

    function xuLyClickThang(event, elements) {
        if (elements.length > 0) {
            const idx = elements[0].index;
            const thang = duLieuThang.thangGoc[idx]; // Y-m
            if (thang) {
                // Lấy ngày đầu và cuối tháng
                const ngayDau = thang + '-01';
                const parts = thang.split('-');
                const nam = parseInt(parts[0]);
                const th = parseInt(parts[1]);
                const ngayCuoi = new Date(nam, th, 0); // ngày cuối tháng
                const ngayCuoiStr = nam + '-' + String(th).padStart(2, '0') + '-' + String(ngayCuoi.getDate()).padStart(2, '0');
                window.location.href = '/quanlysieuthi/controller/admin/ThongKeController.php?from=' + encodeURIComponent(ngayDau) + '&to=' + encodeURIComponent(ngayCuoiStr);
            }
        }
    }

    // Khởi tạo biểu đồ theo ngày
    if (duLieuNgay.nhan.length > 0) {
        const ctxNgay = document.getElementById('bieuDoNgay').getContext('2d');
        const cauHinhNgay = taoCauHinh(
            duLieuNgay.nhan, duLieuNgay.doanhthu, 'Doanh thu (đ)', true, mauDoanhThu
        );
        cauHinhNgay.options.onClick = xuLyClickNgay;
        bieuDoNgay = new Chart(ctxNgay, cauHinhNgay);
    }

    // Khởi tạo biểu đồ theo tháng
    if (duLieuThang.nhan.length > 0) {
        const ctxThang = document.getElementById('bieuDoThang').getContext('2d');
        const cauHinhThang = taoCauHinh(
            duLieuThang.nhan, duLieuThang.doanhthu, 'Doanh thu (đ)', true, mauDoanhThu
        );
        cauHinhThang.options.onClick = xuLyClickThang;
        bieuDoThang = new Chart(ctxThang, cauHinhThang);
    }

    // === Chuyển chế độ xem (Doanh thu / Số đơn) ===
    window.chuyenCheDo = function(loai, cheDo) {
        const laDoanhthu = (cheDo === 'doanhthu');
        const mau = laDoanhthu ? mauDoanhThu : mauSoDon;

        if (loai === 'ngay' && bieuDoNgay) {
            const dl = laDoanhthu ? duLieuNgay.doanhthu : duLieuNgay.sodon;
            const tieuDe = laDoanhthu ? 'Doanh thu (đ)' : 'Số đơn hàng';
            bieuDoNgay.data.datasets[0].data = dl;
            bieuDoNgay.data.datasets[0].label = tieuDe;
            bieuDoNgay.data.datasets[0].backgroundColor = mau.bg;
            bieuDoNgay.data.datasets[0].borderColor = mau.border;
            bieuDoNgay.data.datasets[0].hoverBackgroundColor = mau.hoverBg;
            bieuDoNgay.options.scales.y.ticks.callback = function(value) {
                if (laDoanhthu) {
                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'tr';
                    if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                }
                return value;
            };
            bieuDoNgay.options.plugins.tooltip.callbacks.label = function(context) {
                if (laDoanhthu) return ' Doanh thu: ' + formatVND(context.parsed.y);
                return ' Số đơn: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y);
            };
            bieuDoNgay.update('active');

            document.getElementById('btnNgay_doanhthu').classList.toggle('active', laDoanhthu);
            document.getElementById('btnNgay_sodon').classList.toggle('active', !laDoanhthu);
        }

        if (loai === 'thang' && bieuDoThang) {
            const dl = laDoanhthu ? duLieuThang.doanhthu : duLieuThang.sodon;
            const tieuDe = laDoanhthu ? 'Doanh thu (đ)' : 'Số đơn hàng';
            bieuDoThang.data.datasets[0].data = dl;
            bieuDoThang.data.datasets[0].label = tieuDe;
            bieuDoThang.data.datasets[0].backgroundColor = mau.bg;
            bieuDoThang.data.datasets[0].borderColor = mau.border;
            bieuDoThang.data.datasets[0].hoverBackgroundColor = mau.hoverBg;
            bieuDoThang.options.scales.y.ticks.callback = function(value) {
                if (laDoanhthu) {
                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'tr';
                    if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                }
                return value;
            };
            bieuDoThang.options.plugins.tooltip.callbacks.label = function(context) {
                if (laDoanhthu) return ' Doanh thu: ' + formatVND(context.parsed.y);
                return ' Số đơn: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y);
            };
            bieuDoThang.update('active');

            document.getElementById('btnThang_doanhthu').classList.toggle('active', laDoanhthu);
            document.getElementById('btnThang_sodon').classList.toggle('active', !laDoanhthu);
        }
    };
})();
</script>
