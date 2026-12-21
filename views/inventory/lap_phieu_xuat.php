<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lập Phiếu Xuất Kho</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
    <style>
        .backoffice-form [hidden] { display: none !important; }
    </style>
</head>
<body class="market-page backoffice-page">

    <main class="backoffice-main">
    <h2>Lập Phiếu Xuất Kho / Chuyển Quầy (Nhiều Sản Phẩm)</h2>
    <p class="backoffice-nav">
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php">&larr; Quay lại danh sách kho</a>
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            | <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay về trang quản trị</a>
        <?php endif; ?>
    </p>
    <hr>

    <form class="backoffice-form backoffice-panel" action="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=xu_ly_xuat" method="POST">
        <p>
            <label><b>Loại xuất kho chung cho phiếu:</b></label><br>
            <select id="loai-xuat" name="loai_xuat" required style="padding: 5px; width: 350px;">
                <option value="len_quay_ke">Xuất chuyển lên quầy kệ bán hàng</option>
                <option value="xuat_huy_hsd">Xuất hủy hàng hỏng / hết hạn</option>
                <option value="tra_nha_cung_cap">Xuất trả lại nhà cung cấp</option>
            </select>
            <small id="ghi-chu-loai-xuat" style="display: block; margin-top: 8px;"></small>
        </p>

        <p id="chon-nha-cung-cap-tra" hidden>
            <label for="id-nhacungcap"><b>Nhà cung cấp nhận hàng trả:</b></label><br>
            <select id="id-nhacungcap" name="id_nhacungcap" style="padding: 5px; width: 350px;">
                <option value="">-- Chọn nhà cung cấp --</option>
                <?php while ($ncc = $ds_ncc->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($ncc['id'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($ncc['tennhacungcap']); ?></option>
                <?php endwhile; ?>
            </select>
        </p>

        <p>
            <label><b>Lý do xuất / Ghi chú chung:</b></label><br>
            <textarea name="lydo" rows="2" style="width: 400px; padding: 5px;" placeholder="Nhập lý do xuất kho..."></textarea>
        </p>

        <h3>Danh sách các lô cần xuất</h3>
        <div class="backoffice-table-wrap">
        <table class="backoffice-table">
            <thead>
                <tr>
                    <th>Chọn lô hàng trong kho</th>
                    <th id="cot-vi-tri-huy" hidden>Vị trí xuất</th>
                    <th>Số lượng xuất</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="ds-xuat-kho">
                <tr>
                    <td>
                        <select name="id_lo[]" class="chon-lo-xuat" required style="padding: 4px; width: 450px;">
                            <option value="">-- Chọn lô hàng --</option>
                        </select>
                    </td>
                    <td class="o-vi-tri-huy" hidden>
                        <select name="vi_tri_xuat[]" class="chon-vi-tri" style="padding: 4px;">
                            <option value="quay">Quầy</option>
                            <option value="kho">Kho</option>
                        </select>
                    </td>
                    <td><input type="number" name="soluongxuat[]" min="1" value="1" required style="width: 100px; padding: 4px;"></td>
                    <td><button type="button" onclick="xoaDong(this)">Xóa</button></td>
                </tr>
            </tbody>
        </table>
        </div>

        <p>
            <button class="backoffice-button backoffice-button-secondary" type="button" onclick="themDong()">+ Thêm lô xuất</button>
        </p>
        <hr>
        <p>
            <button class="backoffice-button" type="submit">Xác Nhận Xuất Kho Hàng Loạt</button>
        </p>
    </form>

    <script>
        function layDanhSachLo(loaiXuat) {
            const danhSach = [];

            if (loaiXuat === 'len_quay_ke') {
                <?php
                $danhSachLenQuay = [];
                if ($ds_len_quay) {
                    while ($lo = $ds_len_quay->fetch_assoc()) {
                        $danhSachLenQuay[] = [
                            'id' => (int) $lo['id'],
                            'ma_lo' => $lo['ma_lo'],
                            'tensp' => $lo['tensp'],
                            'sl_kho' => (int) $lo['sl_kho'],
                            'sl_quay' => (int) $lo['sl_quay'],
                            'hsd' => $lo['hsd'],
                            'trang_thai_hsd' => $lo['tinh_trang_hsd']
                        ];
                    }
                }
                ?>
                danhSach.push(...<?= json_encode($danhSachLenQuay, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>);
            } else if (loaiXuat === 'xuat_huy_hsd') {
                <?php
                $danhSachHuyHang = [];
                if ($ds_huy_hang) {
                    while ($lo = $ds_huy_hang->fetch_assoc()) {
                        $danhSachHuyHang[] = [
                            'id' => (int) $lo['id'],
                            'ma_lo' => $lo['ma_lo'],
                            'tensp' => $lo['tensp'],
                            'sl_kho' => (int) $lo['sl_kho'],
                            'sl_quay' => (int) $lo['sl_quay'],
                            'hsd' => $lo['hsd'],
                            'trang_thai_hsd' => $lo['tinh_trang_hsd']
                        ];
                    }
                }
                ?>
                danhSach.push(...<?= json_encode($danhSachHuyHang, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>);
            } else {
                <?php
                $danhSachTraNcc = [];
                if ($ds_tra_ncc) {
                    while ($lo = $ds_tra_ncc->fetch_assoc()) {
                        $danhSachTraNcc[] = [
                            'id' => (int) $lo['id'],
                            'ma_lo' => $lo['ma_lo'],
                            'tensp' => $lo['tensp'],
                            'id_nhacungcap' => $lo['id_nhacungcap'],
                            'sl_kho' => (int) $lo['sl_kho'],
                            'sl_quay' => (int) $lo['sl_quay'],
                            'hsd' => $lo['hsd'],
                            'trang_thai_hsd' => $lo['tinh_trang_hsd']
                        ];
                    }
                }
                ?>
                danhSach.push(...<?= json_encode($danhSachTraNcc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>);
            }
            return danhSach;
        }

        function capNhatDanhSachLo() {
            const loaiXuat = document.getElementById('loai-xuat').value;
            const ghiChu = document.getElementById('ghi-chu-loai-xuat');
            const traNcc = loaiXuat === 'tra_nha_cung_cap';
            const canChonViTri = loaiXuat === 'xuat_huy_hsd' || traNcc;
            const chonNcc = document.getElementById('id-nhacungcap');
            document.getElementById('chon-nha-cung-cap-tra').hidden = !traNcc;
            chonNcc.required = traNcc;
            const danhSachLo = layDanhSachLo(loaiXuat).filter(lo => !traNcc || (chonNcc.value && lo.id_nhacungcap === chonNcc.value));

            if (loaiXuat === 'len_quay_ke') {
                ghiChu.textContent = 'Chỉ hiển thị lô còn hàng trong kho để chuyển lên quầy.';
            } else if (loaiXuat === 'xuat_huy_hsd') {
                ghiChu.textContent = 'Chỉ hiển thị lô đã hết hạn hoặc sắp hết hạn trong 7 ngày.';
            } else {
                ghiChu.textContent = 'Chọn nhà cung cấp và vị trí hàng (kho/quầy); chỉ hiện lô còn tồn có nguồn nhập từ nhà cung cấp đó.';
            }

            document.querySelectorAll('.chon-lo-xuat').forEach((select) => {
                select.replaceChildren();
                const luaChonMacDinh = document.createElement('option');
                luaChonMacDinh.value = '';
                luaChonMacDinh.textContent = danhSachLo.length
                    ? '-- Chọn lô hàng phù hợp --'
                    : '-- Không có lô hàng phù hợp --';
                select.append(luaChonMacDinh);

                danhSachLo.forEach((lo) => {
                    const option = document.createElement('option');
                    option.value = lo.id;
                    option.textContent = `Mã lô: ${lo.ma_lo} | SP: ${lo.tensp} | Tồn kho: ${lo.sl_kho} | Tồn quầy: ${lo.sl_quay ?? 0} | HSD: ${lo.hsd} | ${lo.trang_thai_hsd}`;
                    select.append(option);
                });
                select.disabled = danhSachLo.length === 0;
            });
            document.getElementById('cot-vi-tri-huy').hidden = !canChonViTri;
            document.querySelectorAll('.o-vi-tri-huy').forEach(cell => cell.hidden = !canChonViTri);
            capNhatLimitiSoLuong(danhSachLo, canChonViTri);
        }

        function capNhatLimitiSoLuong(danhSachLo, laHuy) {
            document.querySelectorAll('#ds-xuat-kho tr').forEach(row => {
                const chonLo = row.querySelector('.chon-lo-xuat');
                const chonViTri = row.querySelector('.chon-vi-tri');
                const oSoLuong = row.querySelector('input[name="soluongxuat[]"]');
                chonViTri.required = laHuy;
                const lo = danhSachLo.find(item => String(item.id) === chonLo.value);
                if (!lo) {
                    chonViTri.querySelectorAll('option').forEach(option => option.disabled = false);
                    oSoLuong.removeAttribute('max');
                    return;
                }
                chonViTri.querySelector('option[value="quay"]').disabled = (lo.sl_quay ?? 0) <= 0;
                chonViTri.querySelector('option[value="kho"]').disabled = lo.sl_kho <= 0;
                if (chonViTri.selectedOptions[0]?.disabled) {
                    chonViTri.value = (lo.sl_quay ?? 0) > 0 ? 'quay' : 'kho';
                }
                const tonTaiViTri = laHuy && chonViTri.value === 'quay' ? (lo.sl_quay ?? 0) : lo.sl_kho;
                oSoLuong.max = String(tonTaiViTri);
                if (Number(oSoLuong.value) > tonTaiViTri) oSoLuong.value = String(tonTaiViTri || 1);
            });
        }

        function themDong() {
            const tbody = document.getElementById('ds-xuat-kho');
            const rowFirst = tbody.querySelector('tr');
            const newRow = rowFirst.cloneNode(true);
            
            newRow.querySelector('input[type="number"]').value = 1;
            newRow.querySelector('select').selectedIndex = 0;
            
            tbody.appendChild(newRow);
            capNhatDanhSachLo();
        }

        function xoaDong(btn) {
            const tbody = document.getElementById('ds-xuat-kho');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Phiếu xuất phải có ít nhất một sản phẩm!');
            }
        }

        document.getElementById('loai-xuat').addEventListener('change', capNhatDanhSachLo);
        document.getElementById('id-nhacungcap').addEventListener('change', capNhatDanhSachLo);
        document.getElementById('ds-xuat-kho').addEventListener('change', event => {
            if (event.target.matches('.chon-lo-xuat, .chon-vi-tri')) {
                const loaiXuat = document.getElementById('loai-xuat').value;
                const chonNcc = document.getElementById('id-nhacungcap').value;
                const danhSachLo = layDanhSachLo(loaiXuat).filter(lo => loaiXuat !== 'tra_nha_cung_cap' || (chonNcc && lo.id_nhacungcap === chonNcc));
                capNhatLimitiSoLuong(danhSachLo, loaiXuat === 'xuat_huy_hsd' || loaiXuat === 'tra_nha_cung_cap');
            }
        });
        capNhatDanhSachLo();
    </script>

    </main>
</body>
</html>
