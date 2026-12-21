<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lập Phiếu Nhập Kho</title>
    <link href="/quanlysieuthi/assets/css/supermarket.css?v=20261117" rel="stylesheet">
</head>
<body class="market-page backoffice-page">

    <main class="backoffice-main">
    <h2>Lập Phiếu Nhập Kho (Nhiều Sản Phẩm)</h2>
    <p class="backoffice-nav">
        <a href="/quanlysieuthi/controller/inventory/KhoHangController.php">&larr; Quay lại danh sách kho</a>
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            | <a href="/quanlysieuthi/controller/admin/ThongKeController.php">Quay về trang quản trị</a>
        <?php endif; ?>
    </p>
    <hr>

    <form class="backoffice-form backoffice-panel" action="/quanlysieuthi/controller/inventory/KhoHangController.php?hanh_dong=xu_ly_nhap" method="POST">
        <p>
            <label><b>Nhà cung cấp:</b></label><br>
            <select id="id-nhacungcap" name="id_nhacungcap" required style="padding: 5px; width: 300px;">
                <option value="">-- Chọn nhà cung cấp --</option>
                <?php while ($ncc = $ds_ncc->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($ncc['id'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($ncc['tennhacungcap']); ?></option>
                <?php endwhile; ?>
            </select>
        </p>

        <h3>Danh sách sản phẩm nhập</h3>
        <div class="backoffice-table-wrap">
        <table class="backoffice-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng nhập</th>
                    <th>Giá nhập (đ)</th>
                    <th>Hạn sử dụng (HSD)</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="ds-san-pham">
                <tr>
                    <td>
                        <select name="id_sp[]" required style="padding: 4px;">
                            <option value="">-- Chọn sản phẩm --</option>
                            <?php 
                            if ($ds_sp->num_rows > 0) {
                                $ds_sp->data_seek(0);
                                while ($sp = $ds_sp->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($sp['id'], ENT_QUOTES, 'UTF-8') . '" data-ncc="' . htmlspecialchars($sp['id_nhacungcap'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($sp['tensp']) . ' (' . htmlspecialchars($sp['donvi']) . ')</option>';
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td><input type="number" name="soluongnhap[]" min="1" value="1" required style="width: 90px; padding: 4px;"></td>
                    <td><input type="number" name="gianhap[]" min="0" step="1000" value="0" required style="width: 110px; padding: 4px;"></td>
                    <td><input type="date" name="hsd[]" required style="padding: 4px;"></td>
                    <td><button type="button" onclick="xoaDong(this)">Xóa</button></td>
                </tr>
            </tbody>
        </table>
        </div>

        <p>
            <button class="backoffice-button backoffice-button-secondary" type="button" onclick="themDong()">+ Thêm sản phẩm</button>
        </p>
        <hr>
        <p>
            <button class="backoffice-button" type="submit">Hoàn Tất Lập Phiếu Nhập</button>
        </p>
    </form>

    <script>
        const luaChonSanPhamGoc = Array.from(document.querySelector('#ds-san-pham select').options)
            .slice(1)
            .map(option => ({ value: option.value, text: option.textContent, ncc: option.dataset.ncc }));

        function capNhatSanPhamTheoNhaCungCap() {
            const idNcc = document.getElementById('id-nhacungcap').value;
            document.querySelectorAll('#ds-san-pham select').forEach(select => {
                const idDangChon = select.value;
                const sanPhamHopLe = idNcc
                    ? luaChonSanPhamGoc.filter(sp => sp.ncc === idNcc)
                    : luaChonSanPhamGoc;

                select.replaceChildren(new Option('-- Chọn sản phẩm --', ''));
                sanPhamHopLe.forEach(sp => select.add(new Option(sp.text, sp.value)));
                if (sanPhamHopLe.some(sp => sp.value === idDangChon)) {
                    select.value = idDangChon;
                }
            });
        }

        function themDong() {
            const tbody = document.getElementById('ds-san-pham');
            const rowFirst = tbody.querySelector('tr');
            const newRow = rowFirst.cloneNode(true);
            
            // Reset giá trị các trường input trong dòng mới sao chép
            newRow.querySelectorAll('input').forEach(input => {
                if (input.type === 'number') {
                    input.value = input.name.includes('soluong') ? 1 : 0;
                } else {
                    input.value = '';
                }
            });
            newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
            
            tbody.appendChild(newRow);
            capNhatSanPhamTheoNhaCungCap();
        }

        function xoaDong(btn) {
            const tbody = document.getElementById('ds-san-pham');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Phiếu nhập phải có ít nhất một sản phẩm!');
            }
        }

        document.getElementById('id-nhacungcap').addEventListener('change', capNhatSanPhamTheoNhaCungCap);
        capNhatSanPhamTheoNhaCungCap();
    </script>

    </main>
</body>
</html>
