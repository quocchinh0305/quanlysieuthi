(() => {
    const DASHBOARD_URL = '/quanlysieuthi/controller/customer/DashboardController.php';

    document.querySelectorAll('[data-category-toggle]').forEach((nut) => {
        const bang_danh_muc = document.getElementById(nut.getAttribute('aria-controls'));
        if (!bang_danh_muc) {
            return;
        }

        nut.addEventListener('click', () => {
            const dang_mo_rong = nut.getAttribute('aria-expanded') === 'true';
            nut.setAttribute('aria-expanded', String(!dang_mo_rong));
            nut.setAttribute(
                'aria-label',
                `${dang_mo_rong ? 'Mở' : 'Thu gọn'} danh mục ${nut.querySelector('.market-category-label-text').textContent.trim()}`
            );
            bang_danh_muc.hidden = dang_mo_rong;
        });
    });

    const o_nhap_tu_khoa = document.getElementById('product-search');
    const danh_sach_goi_y = document.getElementById('product-suggestions');
    if (!o_nhap_tu_khoa || !danh_sach_goi_y) {
        return;
    }

    let bo_dem_thoi_gian;
    let bo_dieu_khien_yeu_cau;

    const dongDanhSachGoiY = () => {
        danh_sach_goi_y.hidden = true;
        danh_sach_goi_y.replaceChildren();
        o_nhap_tu_khoa.setAttribute('aria-expanded', 'false');
    };

    const themThongBao = (noi_dung) => {
        const muc = document.createElement('li');
        muc.className = 'market-suggestion-message';
        muc.setAttribute('role', 'option');
        muc.textContent = noi_dung;
        danh_sach_goi_y.append(muc);
        danh_sach_goi_y.hidden = false;
        o_nhap_tu_khoa.setAttribute('aria-expanded', 'true');
    };

    const hienThiDanhSachGoiY = (danh_sach_san_pham) => {
        danh_sach_goi_y.replaceChildren();
        if (danh_sach_san_pham.length === 0) {
            themThongBao('Không tìm thấy sản phẩm phù hợp.');
            return;
        }

        danh_sach_san_pham.forEach((san_pham, chi_so) => {
            const muc = document.createElement('li');
            muc.setAttribute('role', 'option');
            muc.id = `product-suggestion-${chi_so}`;
            const lien_ket = document.createElement('a');
            lien_ket.className = 'market-suggestion';
            lien_ket.href = `${DASHBOARD_URL}?keyword=${encodeURIComponent(san_pham.name)}`;

            if (san_pham.image) {
                const anh = document.createElement('img');
                anh.src = san_pham.image;
                anh.alt = '';
                anh.loading = 'lazy';
                lien_ket.append(anh);
            }

            const chi_tiet = document.createElement('span');
            chi_tiet.className = 'market-suggestion-details';
            const ten_san_pham = document.createElement('span');
            ten_san_pham.className = 'market-suggestion-name';
            ten_san_pham.textContent = san_pham.name;
            const thong_tin_gia = document.createElement('span');
            thong_tin_gia.className = 'market-suggestion-meta';
            thong_tin_gia.textContent = `${san_pham.price} / ${san_pham.unit}`;
            chi_tiet.append(ten_san_pham, thong_tin_gia);

            const mui_ten = document.createElement('span');
            mui_ten.className = 'market-suggestion-arrow';
            mui_ten.setAttribute('aria-hidden', 'true');
            mui_ten.textContent = '›';
            lien_ket.append(chi_tiet, mui_ten);
            muc.append(lien_ket);
            danh_sach_goi_y.append(muc);
        });

        danh_sach_goi_y.hidden = false;
        o_nhap_tu_khoa.setAttribute('aria-expanded', 'true');
    };

    o_nhap_tu_khoa.addEventListener('input', () => {
        clearTimeout(bo_dem_thoi_gian);
        if (bo_dieu_khien_yeu_cau) {
            bo_dieu_khien_yeu_cau.abort();
        }

        const tu_khoa = o_nhap_tu_khoa.value.trim();
        if (tu_khoa.length < 2) {
            dongDanhSachGoiY();
            return;
        }

        bo_dem_thoi_gian = setTimeout(async () => {
            bo_dieu_khien_yeu_cau = new AbortController();
            themThongBao('Đang tìm sản phẩm...');

            try {
                const dia_chi = new URL(DASHBOARD_URL, window.location.origin);
                dia_chi.searchParams.set('ajax', 'product_suggestions');
                dia_chi.searchParams.set('keyword', tu_khoa);
                const phan_hoi = await fetch(dia_chi, {
                    headers: { Accept: 'application/json' },
                    signal: bo_dieu_khien_yeu_cau.signal
                });
                if (!phan_hoi.ok) {
                    throw new Error(`Suggestion request failed: ${phan_hoi.status}`);
                }
                hienThiDanhSachGoiY(await phan_hoi.json());
            } catch (loi) {
                if (loi.name !== 'AbortError') {
                    dongDanhSachGoiY();
                    console.error('Unable to load product suggestions.', loi);
                }
            }
        }, 180);
    });

    o_nhap_tu_khoa.addEventListener('keydown', (su_kien) => {
        if (su_kien.key === 'ArrowDown' && !danh_sach_goi_y.hidden) {
            su_kien.preventDefault();
            danh_sach_goi_y.querySelector('a')?.focus();
        } else if (su_kien.key === 'Escape') {
            dongDanhSachGoiY();
        }
    });

    danh_sach_goi_y.addEventListener('keydown', (su_kien) => {
        const cac_lien_ket = Array.from(danh_sach_goi_y.querySelectorAll('a'));
        const vi_tri_hien_tai = cac_lien_ket.indexOf(document.activeElement);
        if (su_kien.key === 'ArrowDown' && vi_tri_hien_tai < cac_lien_ket.length - 1) {
            su_kien.preventDefault();
            cac_lien_ket[vi_tri_hien_tai + 1].focus();
        } else if (su_kien.key === 'ArrowUp') {
            su_kien.preventDefault();
            if (vi_tri_hien_tai <= 0) {
                o_nhap_tu_khoa.focus();
            } else {
                cac_lien_ket[vi_tri_hien_tai - 1].focus();
            }
        } else if (su_kien.key === 'Escape') {
            dongDanhSachGoiY();
            o_nhap_tu_khoa.focus();
        }
    });

    document.addEventListener('click', (su_kien) => {
        if (!su_kien.target.closest('.market-search-wrap')) {
            dongDanhSachGoiY();
        }
    });
})();