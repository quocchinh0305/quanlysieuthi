<?php

final class GeminiProductChat
{
    public function __construct(private ProductModel $sanPhamModel, private string $khoaApiGemini)
    {
    }

    public function soSanhNganSachGoiY(string $cauHoi, array $maTruoc): ?array
    {
        $cauHoi = normalizeProductSearchToken($cauHoi);
        $cauHoi = trim(preg_replace('/\s+/u', ' ', $cauHoi));
        $monDaGoiY = preg_match('/\b(?:mon|san pham|mat hang|combo|loai|thu) (?:nay|do|tren|vua goi y)\b|\b(?:ca bo|ca ba|ca 3)\b/', $cauHoi);
        $soTien = '(\d{1,3}(?:[., ]\d{3})+|\d+)\s*(nghin|ngan|k|vnd|dong|d|₫)?(?![\p{L}\p{N}]|[.,]\d)';
        $cumNganSach = 'chi co|chi con|chi du|chi duoc chi|chi muon chi|(?:toi|minh|em) (?:dang )?(?:co|con)|ngan sach(?: cua (?:toi|minh|em))?(?: la)?|tam|khoang|trong tam|trong|voi';
        $yeuCauGoiYLai = preg_match('/\b(?:' . $cumNganSach . ')\s+' . $soTien . '/u', $cauHoi, $muc) === 1
            && (!empty($muc[2]) || strlen(preg_replace('/\D/', '', $muc[1])) >= 4);
        if (!$yeuCauGoiYLai && !$monDaGoiY) {
            $yeuCauGoiYLai = preg_match('/\b(?:duoi|toi da|khong qua)\s+' . $soTien . '/u', $cauHoi, $muc) === 1
                && (!empty($muc[2]) || strlen(preg_replace('/\D/', '', $muc[1])) >= 4);
        }
        $hoiNauAn = preg_match('/\b(?:nau|lam|che bien|an) (?:duoc )?mon (?:gi|nao)\b/', $cauHoi) === 1;
        if (!$yeuCauGoiYLai && !$monDaGoiY && preg_match('/\b(?:mua|goi y|nau|lam|che bien|an)\b/', $cauHoi)) {
            $yeuCauGoiYLai = preg_match('/(?<![\p{L}\p{N}.,])' . $soTien . '/u', $cauHoi, $muc) === 1 && !empty($muc[2]);
        }
        if (!$yeuCauGoiYLai && (!$monDaGoiY
            || !preg_match('/\b(?:hon|vuot(?: qua)?|qua|duoi|toi da|khong qua)\s+' . $soTien . '/u', $cauHoi, $muc))) {
            return null;
        }

        $nganSach = (int) preg_replace('/\D/', '', $muc[1]);
        if (in_array($muc[2] ?? '', ['nghin', 'ngan', 'k'], true)) {
            $nganSach *= 1000;
        }
        if ($nganSach <= 0 || $nganSach > 1000000000) {
            return null;
        }
        if ($yeuCauGoiYLai && (!$maTruoc || $hoiNauAn || $this->goiYTheoTenMon($cauHoi) !== null
            || preg_match('/\b(?:goi y|mua gi|nau gi)\b/', $cauHoi))) {
            return $this->goiYTheoNganSach($cauHoi, $nganSach);
        }
        if (!$maTruoc) {
            return ['reply' => 'Mình chưa có danh sách món trước đó để tính. Bạn gửi tên hoặc mã các món cần tính nhé.', 'products' => []];
        }

        $maTruoc = array_unique($maTruoc);
        $sanPham = $this->locConHang($this->layDanhSachSanPham($maTruoc));
        if ($yeuCauGoiYLai) {
            $tong = 0;
            $goiY = [];
            foreach ($sanPham as $sp) {
                $gia = (int) preg_replace('/\\D/', '', $sp['price']);
                if ($tong + $gia <= $nganSach) {
                    $tong += $gia;
                    $goiY[] = $sp;
                }
            }

            if (!$goiY) {
                return $this->goiYTheoNganSach($cauHoi, $nganSach);
            }

            $dinhDang = static fn(int $tien): string => number_format($tien, 0, ',', '.') . 'đ';
            $reply = 'Với ' . $dinhDang($nganSach) . ', bạn có thể chọn các món này trong danh sách vừa gợi ý. Mua mỗi món một đơn vị hết ' . $dinhDang($tong) . ', còn ' . $dinhDang($nganSach - $tong) . '.';
            return ['reply' => $reply, 'products' => $goiY];
        }

        if (count($sanPham) !== count($maTruoc)) {
            return ['reply' => 'Một số sản phẩm trong gợi ý trước đã hết hàng hoặc ngừng bán. Bạn muốn mình gợi ý lại theo ngân sách này không?', 'products' => []];
        }

        $gia = array_map(static fn(array $sp): int => (int) preg_replace('/\D/', '', $sp['price']), $sanPham);
        $tong = array_sum($gia);
        $dinhDang = static fn($soTien): string => number_format($soTien, 0, ',', '.') . 'đ';
        $chiTiet = implode(' + ', array_map($dinhDang, $gia));
        $mucTien = $dinhDang($nganSach);
        $chenhLech = match (true) {
            $tong > $nganSach => 'Vượt mức ' . $mucTien . ' là ' . $dinhDang($tong - $nganSach) . '. Bạn muốn mình gợi ý lại theo mức này không?',
            $tong < $nganSach => 'Còn dư ' . $dinhDang($nganSach - $tong) . ' so với mức ' . $mucTien . '.',
            default => 'Vừa đúng mức ' . $mucTien . '.',
        };

        return [
            'reply' => 'Nếu mua mỗi món một đơn vị: ' . $chiTiet . ' = ' . $dinhDang($tong) . '. ' . $chenhLech,
            'products' => [],
        ];
    }

    private function goiYTheoNganSach(string $cauHoi, int $nganSach): array
    {
        $mon = $this->goiYTheoTenMon($cauHoi);
        $dinhDang = static fn(int $tien): string => number_format($tien, 0, ',', '.') . 'đ';

        if ($mon !== null) {
            $sanPham = $mon['products'];
            $tong = array_sum(array_map(static fn(array $sp): int => (int) preg_replace('/\D/', '', $sp['price']), $sanPham));
            if ($sanPham && $tong <= $nganSach && count($sanPham) === count($mon['du_lieu_gia_ton'])) {
                return [
                    'reply' => 'Gợi ý cho món ' . $mon['chu_de'] . '. Mua mỗi sản phẩm một đơn vị hết ' . $dinhDang($tong)
                        . ', còn ' . $dinhDang($nganSach - $tong) . '.',
                    'products' => $sanPham,
                ];
            }
            return ['reply' => 'Mình chưa tìm được đủ nguyên liệu cho ' . $mon['chu_de'] . ' trong mức ' . $dinhDang($nganSach) . '. Bạn muốn thử món khác không?', 'products' => []];
        }

        $danhMuc = $this->sanPhamModel->getDanhSachSanPhamPhanTrang([
            'chi_con_hang' => '1', 'gia_den' => $nganSach, 'sap_xep' => 'gia_tang',
        ], 500)['items'];
        if (!$danhMuc) {
            return ['reply' => 'Hiện chưa có sản phẩm còn hàng trong mức ' . $dinhDang($nganSach) . '.', 'products' => []];
        }

        $gia = static fn(array $sp): int => (int) ceil((float) $sp['giasp']);
        $monDam = array_filter($danhMuc, static fn(array $sp): bool => str_starts_with($sp['id_danhmuc'], 'DM01'));
        $rauCu = array_filter($danhMuc, static fn(array $sp): bool => in_array($sp['id_danhmuc'], ['DM02_1', 'DM02_2', 'DM02_3'], true));
        $goiY = [];
        $tong = 0;
        foreach ($monDam as $dam) {
            foreach ($rauCu as $rau) {
                $giaCap = $gia($dam) + $gia($rau);
                if ($giaCap > $nganSach) {
                    break;
                }
                if ($giaCap > $tong) {
                    $goiY = [$dam, $rau];
                    $tong = $giaCap;
                }
            }
        }

        if (!$goiY) {
            $goiY = [reset($rauCu) ?: reset($monDam) ?: $danhMuc[0]];
            $tong = $gia($goiY[0]);
        }

        $sanPham = $this->locConHang($this->layDanhSachSanPham(array_column($goiY, 'id')));
        $tongHienTai = array_sum(array_map(static fn(array $sp): int => (int) preg_replace('/\D/', '', $sp['price']), $sanPham));
        if (count($sanPham) !== count($goiY) || $tongHienTai > $nganSach) {
            return ['reply' => 'Giá hoặc tồn vừa thay đổi. Bạn gửi lại ngân sách để mình kiểm tra lại nhé.', 'products' => []];
        }

        $goiYNauAn = '';
        if (count($sanPham) === 2) {
            $nguyenLieu = self::chuanHoa($sanPham[0]['name'] . ' ' . $sanPham[1]['name']);
            $goiYNauAn = match (true) {
                str_contains($nguyenLieu, 'tom') && str_contains($nguyenLieu, 'ca chua') => ' Bạn có thể làm tôm sốt cà chua.',
                str_contains($nguyenLieu, 'trung') => ' Bạn có thể làm trứng chiên và rau củ luộc.',
                default => ' Bạn có thể xào hai nguyên liệu với nhau, hoặc chế biến riêng và dùng cùng nhau.',
            };
        }

        return [
            'reply' => 'Với ' . $dinhDang($nganSach) . ', bạn có thể mua ' . implode(' và ', array_column($sanPham, 'name'))
                . '. Mua mỗi loại một đơn vị hết ' . $dinhDang($tongHienTai) . ', còn ' . $dinhDang($nganSach - $tongHienTai) . '.' . $goiYNauAn,
            'products' => $sanPham,
        ];
    }

    public function laCauHoiGiaTon(string $cauHoi): bool
    {
        return preg_match('/\b(?:gia (?:bao nhieu|hien tai)|bao nhieu tien|gia ca|bao gia|con (?:hang|bao nhieu|may)|het hang|ton kho|dang ban|ngung ban)\b|^(?:gia|con) .+|\bcon .* khong\b/', self::chuanHoa($cauHoi)) === 1;
    }

    public function traCuuGiaTon(string $cauHoi, array $maTruoc = []): array
    {
        preg_match_all('/\bSP\d+\b/i', $cauHoi, $ma);
        $tuKhoa = self::chuanHoa($cauHoi);
        $tuKhoa = preg_replace('/\b(?:gia bao nhieu|bao nhieu tien|gia hien tai|bao gia|gia ca|bao nhieu|ton kho|so luong|san pham|cho minh hoi|cho toi hoi|cho minh|cho toi|con hang|het hang|dang ban|ngung ban|hien tai|gia|con|khong|may|a|nhe|vay|thi sao|tien|sieu thi)\b/', ' ', $tuKhoa);
        $tuKhoa = trim(preg_replace('/\s+/', ' ', $tuKhoa));
        if (preg_match('/^(?:khay|goi|hop|chai|tui|loc|thung|qua|kg|ky|cai)$/', $tuKhoa)) {
            $tuKhoa = '';
        }
        if ($ma[0]) {
            $sanPham = $this->layDanhSachSanPham(array_slice(array_unique(array_map('strtoupper', $ma[0])), 0, 8));
            return $this->traLoiTheoGiaTon($sanPham);
        }
        $goiYMon = $this->goiYTheoTenMon($cauHoi);
        if ($goiYMon !== null) {
            $traLoi = $this->traLoiTheoGiaTon($goiYMon['du_lieu_gia_ton']);
            $traLoi['chu_de'] = $goiYMon['chu_de'];
            return $traLoi;
        }

        $sanPham = $tuKhoa === ''
            ? $this->layDanhSachSanPham($maTruoc)
            : $this->sanPhamModel->getGoiYSanPham($tuKhoa);
        return $this->traLoiTheoGiaTon($sanPham);
    }

    private static function chuanHoa(string $text): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', normalizeProductSearchToken($text)));
    }

    private function traLoiTheoGiaTon(array $sanPham): array
    {
        $dong = [];
        foreach ($sanPham as $sp) {
            $ton = $sp['stock'] > 0
                ? 'tổng tồn hiện tại ' . $sp['stock'] . ' ' . $sp['unit']
                : 'hiện hết hàng';
            $dong[] = $sp['name'] . ' – ' . $sp['price'] . ' / ' . $sp['unit'] . ', ' . trim($ton) . '.';
        }
        return [
            'reply' => $dong ? implode("\n", $dong) : 'Mình chưa tìm thấy sản phẩm đang bán phù hợp. Bạn thử nhập tên hoặc mã sản phẩm nhé.',
            'products' => $sanPham,
        ];
    }

    private function locConHang(array $sanPham): array
    {
        return array_values(array_filter($sanPham, static fn(array $sp): bool => $sp['stock'] > 0));
    }

    public function goiYTheoTenMon(string $cauHoi): ?array
    {
        $duongDan = __DIR__ . '/../../vqc-dify-goi-y-mon-an.md';
        $dongGoiY = is_readable($duongDan) ? file($duongDan, FILE_IGNORE_NEW_LINES) : false;
        if ($dongGoiY === false) {
            return null;
        }

        $cauHoi = ' ' . self::chuanHoa($cauHoi) . ' ';
        $doDaiKhop = 0;
        $goiY = null;

        foreach ($dongGoiY as $dong) {
            if (!str_starts_with($dong, '|')) {
                continue;
            }
            $cot = array_map('trim', explode('|', trim($dong, '|')));
            if (count($cot) !== 3) {
                continue;
            }
            [$tuKhoa, $cauTraLoi, $maSanPham] = $cot;
            if (!preg_match_all('/\bSP\d+\b/', $maSanPham, $cacMa)) {
                continue;
            }
            foreach (explode(';', $tuKhoa) as $cumTu) {
                $cumTu = self::chuanHoa($cumTu);
                $doDai = strlen($cumTu);
                if ($doDai > $doDaiKhop && str_contains($cauHoi, ' ' . $cumTu . ' ')) {
                    $doDaiKhop = $doDai;
                    $goiY = [$cauTraLoi, $cacMa[0], trim(explode(';', $tuKhoa, 2)[0])];
                }
            }
        }

        if ($goiY === null) {
            return null;
        }

        $sanPham = $this->layDanhSachSanPham($goiY[1]);
        $conHang = $this->locConHang($sanPham);
        $reply = match (true) {
            !$conHang => 'Hiện chưa có nguyên liệu còn hàng trong danh sách gợi ý cho ' . $goiY[2] . '.',
            count($conHang) < count(array_unique($goiY[1])) => 'Đây là những nguyên liệu hiện còn hàng trong danh sách gợi ý cho ' . $goiY[2] . '.',
            default => $goiY[0],
        };
        return ['reply' => $reply, 'products' => $conHang, 'chu_de' => $goiY[2], 'du_lieu_gia_ton' => $sanPham];
    }
#TRALOI
    public function traLoi(string $cauHoi, array $maNguyenLieu = []): array
    {
        if ($maNguyenLieu) {
            $nguyenLieu = $this->layDanhSachSanPham(array_slice(array_unique($maNguyenLieu), 0, 8));
            if (!$nguyenLieu) {
                return ['reply' => 'Mình không tìm thấy nguyên liệu của gợi ý trước. Bạn gửi lại tên nguyên liệu nhé.', 'products' => []];
            }
            $huongDan = 'Bạn là trợ lý nấu ăn VQC Market. Dựa trên nguyên liệu chính vừa gợi ý, nêu một món phù hợp và cách làm ngắn bằng tiếng Việt. Chỉ thêm gia vị cơ bản nếu cần và ghi rõ đó là gia vị có sẵn. Không thêm mặt hàng phải mua, mã sản phẩm, giá hoặc tồn kho.';
            $duLieuHoi = ['cau_hoi' => $cauHoi, 'nguyen_lieu_vua_goi_y' => array_column($nguyenLieu, 'name')];
        } else {
            $danhMuc = $this->sanPhamModel->getDanhSachSanPhamPhanTrang(['chi_con_hang' => '1'], 500);
            $matHang = array_column($danhMuc['items'], 'tensp', 'id');
            $huongDan = 'Bạn là trợ lý mua sắm VQC Market. Trả lời ngắn gọn bằng tiếng Việt. '
                . 'Chỉ gợi ý mặt hàng và mã SP có trong danh mục được cung cấp. '
                . 'Không tự đưa giá, số lượng tồn hoặc liên kết. Khi gợi ý, thêm một dòng MA_SAN_PHAM: theo sau là tối đa 8 mã SP.';
            $duLieuHoi = ['cau_hoi' => $cauHoi, 'danh_muc_san_pham' => (object) $matHang];
        }

        $cauTraLoi = $this->guiGemini($huongDan, $duLieuHoi);

        if ($maNguyenLieu) {
            $cauTraLoi = trim(preg_replace('/^\h*MA_SAN_PHAM:\h*[^\r\n]*\R?/miu', '', $cauTraLoi));
            return ['reply' => $cauTraLoi, 'products' => []];
        }

        preg_match_all('/\bSP\d+\b/i', $cauTraLoi, $ketQuaKhopMa);
        $cacMaSanPham = array_unique(array_map('strtoupper', $ketQuaKhopMa[0]));
        $cauTraLoi = trim(preg_replace('/^\h*MA_SAN_PHAM:\h*[^\r\n]*\R?/miu', '', $cauTraLoi));
        $maGoiY = array_slice($cacMaSanPham, 0, 8);
        $maTrongDanhMuc = array_values(array_intersect($maGoiY, array_keys($matHang)));
        $sanPham = $this->locConHang($this->layDanhSachSanPham($maTrongDanhMuc));
        if ($maGoiY && (count($sanPham) !== count($maGoiY) || $cauTraLoi === '')) {
            $cauTraLoi = $sanPham
                ? 'Đây là các sản phẩm còn hàng trong danh sách gợi ý.'
                : 'Mình chưa tìm thấy sản phẩm còn hàng phù hợp.';
        } elseif (preg_match('/(?:\d\s*(?:đ|₫|vnd|k\b|đồng)|\b(?:còn hàng|hết hàng|tồn kho)\b)/iu', $cauTraLoi)) {
            $cauTraLoi = $this->traLoiTheoGiaTon($sanPham)['reply'];
        }

        return ['reply' => $cauTraLoi, 'products' => $sanPham];
    }

    public function laYeuCauNauAnCoDieuKien(string $cauHoi): bool
    {
        $cauHoi = self::chuanHoa($cauHoi);
        return $this->yeuCauMonKhoVaCanh($cauHoi) || preg_match('/\b(?:nau|an|mon|nguyen lieu|bua com|bua an|mua)\b/', $cauHoi)
            && preg_match('/\b(?:cho \d+ nguoi|khong (?:an|dung|mua|lay|co)|tranh|kieng|di ung|da co|co san)\b/', $cauHoi);
    }

    private function yeuCauMonKhoVaCanh(string $cauHoi): bool
    {
        return preg_match('/\b(?:mon kho|mon man|mon xao|mon chien)\b/', $cauHoi)
            && preg_match('/\b(?:mon canh|mon nuoc|(?:1|mot) canh)\b/', $cauHoi);
    }

    public function traLoiHoiThoai(string $cauHoi, array $lichSu): array
    {
        $items = $this->sanPhamModel->getDanhSachSanPhamPhanTrang([], 500)['items'];
        $danhMuc = [];
        foreach ($items as $sp) {
            $danhMuc[$sp['id']] = [
                'ten' => $sp['tensp'],
                'danh_muc' => $sp['tendanhmuc'],
                'gia_mot_don_vi' => (int) ceil((float) $sp['giasp']),
                'don_vi' => $sp['donvi'],
                'ton' => (int) $sp['so_luong_ton'],
            ];
        }

        $huongDan = <<<'PROMPT'
Bạn là trợ lý mua sắm VQC Market. Dựa vào câu hỏi hiện tại và lịch sử để tự hiểu ý khách.
Khi khách hỏi tiếp hoặc muốn đổi món, giữ ngân sách, số món, khẩu phần và nguyên liệu cần tránh từ yêu cầu liên quan gần nhất, trừ điều kiện khách vừa đổi. Gợi ý thực đơn khác nếu khách muốn đổi.
Trả JSON gồm reply (chuỗi tiếng Việt), ngan_sach (số nguyên VND hoặc null), so_nguoi (số nguyên hoặc null), can_tranh và da_co (mảng chuỗi), ten_mon (chuỗi hoặc null), cau_hoi_lai (chuỗi hoặc null), tra_cuu (mảng mã sản phẩm, tối đa 8) và can_mua (mảng tối đa 8 đối tượng {ma, so_luong}, số lượng nguyên theo đơn vị bán).
Dùng tra_cuu khi khách cần giá hoặc tồn kho. Dùng can_mua khi đề xuất mua hàng. Hai danh sách dùng duy nhất mã trong danh mục. Với hội thoại hoặc hướng dẫn không cần mua hàng, để cả hai danh sách rỗng.
Khi đề xuất món, reply nêu từng món, nguyên liệu cần dùng và cách chế biến nếu khách yêu cầu. Với một món khô và một món nước, nêu cả hai món riêng. Dùng gia vị có sẵn nếu phù hợp và ghi rõ.
Mua đủ nguyên liệu cho cả thực đơn theo một ngân sách, không mua lại đồ khách có, không chọn mặt hàng hết tồn. Nếu chưa tìm được thực đơn phù hợp, hỏi lại. Để hệ thống hiển thị giá, tồn kho và tổng tiền. Không tự ghi các con số đó vào reply.
PROMPT;
        $json = $this->guiGemini($huongDan, [
            'cau_hoi' => $cauHoi, 'lich_su' => $lichSu, 'danh_muc' => (object) $danhMuc,
        ], true);
        $keHoach = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
        $khongPhuHop = [
            'reply' => 'Mình chưa tìm được nhóm sản phẩm đáp ứng đủ các điều kiện bạn nêu. Bạn muốn đổi món hoặc điều chỉnh ngân sách không?',
            'products' => [],
        ];

        $muc = $keHoach['ngan_sach'] ?? null;
        $canTranh = $keHoach['can_tranh'] ?? null;
        $daCo = $keHoach['da_co'] ?? null;
        $canMua = $keHoach['can_mua'] ?? null;
        if (($muc !== null && (!is_int($muc) || $muc <= 0)) || !is_array($canTranh)
            || !is_array($daCo) || !is_array($canMua) || count($canMua) > 8) {
            return $khongPhuHop;
        }
        $cauHoiSoTien = normalizeProductSearchToken($cauHoi);
        if (preg_match('/(?<![\p{L}\p{N}.,])(\d{1,3}(?:[., ]\d{3})+|\d+)\s*(nghin|ngan|k|vnd|dong|d|\x{20AB})(?![\p{L}\p{N}])/u', $cauHoiSoTien, $tien)) {
            $mucKhachNhap = (int) preg_replace('/\D/', '', $tien[1]);
            if (in_array($tien[2], ['nghin', 'ngan', 'k'], true)) {
                $mucKhachNhap *= 1000;
            }
            $muc = $muc === null ? $mucKhachNhap : min($muc, $mucKhachNhap);
        }
        $noiDung = $keHoach['reply'] ?? null;
        if (!$canMua) {
            $maTraCuu = $keHoach['tra_cuu'] ?? [];
            if (is_array($maTraCuu) && $maTraCuu) {
                $maHopLe = array_intersect(array_filter($maTraCuu, 'is_string'), array_keys($danhMuc));
                return $this->traLoiTheoGiaTon($this->layDanhSachSanPham(array_slice(array_unique($maHopLe), 0, 8)));
            }
            $hoiLai = $keHoach['cau_hoi_lai'] ?? $noiDung;
            return is_string($hoiLai) && trim($hoiLai) !== ''
                ? ['reply' => mb_substr(trim($hoiLai), 0, 2400), 'products' => []]
                : $khongPhuHop;
        }

        $tong = 0;
        $sanPham = [];
        $dong = [];
        $dinhDang = static fn(int $tien): string => number_format($tien, 0, ',', '.') . 'đ';
        foreach ($canMua as $mua) {
            $ma = $mua['ma'] ?? '';
            $soLuong = $mua['so_luong'] ?? null;
            if (!is_string($ma) || !isset($danhMuc[$ma]) || isset($sanPham[$ma])
                || !is_int($soLuong) || $soLuong < 1 || $soLuong > 100) {
                return $khongPhuHop;
            }
            $sp = $this->sanPhamModel->getChiTietSanPham($ma);
            if (!$sp || $sp['so_luong_ton'] < $soLuong) {
                return $khongPhuHop;
            }
            $tenSp = ' ' . self::chuanHoa($sp['tensp']) . ' ';
            $danhMucSp = ' ' . self::chuanHoa($danhMuc[$ma]['danh_muc']) . ' ';
            foreach (array_merge($canTranh, $daCo) as $mucLoai) {
                if (!is_string($mucLoai) || self::chuanHoa($mucLoai) === '') {
                    return $khongPhuHop;
                }
                $cum = ' ' . self::chuanHoa($mucLoai) . ' ';
                if (str_contains($tenSp, $cum) || str_contains($danhMucSp, $cum)) {
                    return $khongPhuHop;
                }
            }

            $gia = (int) ceil((float) $sp['giasp']);
            $tong += $gia * $soLuong;
            $sanPham[$ma] = [
                'id' => $ma, 'name' => $sp['tensp'], 'price' => $dinhDang($gia), 'unit' => $sp['donvi'],
                'stock' => (int) $sp['so_luong_ton'], 'image' => getProductImageUrl($sp['image'] ?? ''),
            ];
            $dong[] = $sp['tensp'] . ' × ' . $soLuong . ' ' . $sp['donvi'];
        }
        if ($muc !== null && $tong > $muc) {
            return $khongPhuHop;
        }

        $reply = is_string($noiDung) && trim($noiDung) !== '' ? mb_substr(trim($noiDung), 0, 2400) . "\n" : '';
        $reply .= implode("\n", $dong) . "\nTổng tiền: " . $dinhDang($tong) . '.';
        if ($muc !== null) {
            $reply .= ' Còn ' . $dinhDang($muc - $tong) . '.';
        }
        if (!empty($keHoach['so_nguoi'])) {
            $reply .= ' Khẩu phần chưa được xác nhận theo công thức định lượng.';
        }
        return ['reply' => $reply, 'products' => array_values($sanPham)];
    }
#GuiGEMINI
    private function guiGemini(string $huongDan, array $duLieuHoi, bool $json = false): string
    {
        $yeuCau = [
            'system_instruction' => ['parts' => [['text' => $huongDan]]],
            'contents' => [['parts' => [['text' => json_encode($duLieuHoi, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]]]],
        ];
        if ($json) {
            $yeuCau['generationConfig'] = ['responseMimeType' => 'application/json'];
        }
        $noiDungYeuCau = json_encode($yeuCau, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $model = trim((string) getenv('GEMINI_MODEL')) ?: 'gemini-3.5-flash-lite';
        $ketNoiCurl = curl_init('https://generativelanguage.googleapis.com/v1beta/models/'
            . rawurlencode($model) . ':generateContent');
        curl_setopt_array($ketNoiCurl, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_HTTPHEADER => [
                'x-goog-api-key: ' . $this->khoaApiGemini,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS => $noiDungYeuCau,
        ]);
        try {
            $phanHoi = curl_exec($ketNoiCurl);
            $maTrangThaiHttp = curl_getinfo($ketNoiCurl, CURLINFO_HTTP_CODE);
        } finally {
            curl_close($ketNoiCurl);
        }

        if ($phanHoi === false || $maTrangThaiHttp !== 200) {
            throw new RuntimeException('Gemini HTTP ' . $maTrangThaiHttp);
        }

        $duLieu = json_decode($phanHoi, true, 32, JSON_THROW_ON_ERROR);
        $cacPhan = $duLieu['candidates'][0]['content']['parts'] ?? [];
        $noiDung = [];
        foreach ($cacPhan as $phan) {
            if (empty($phan['thought']) && is_string($phan['text'] ?? null)) {
                $noiDung[] = $phan['text'];
            }
        }
        $cauTraLoi = trim(implode("\n", $noiDung));
        if ($cauTraLoi === '') {
            throw new RuntimeException('Phản hồi Gemini thiếu câu trả lời.');
        }

        return $cauTraLoi;
    }

    private function layDanhSachSanPham(array $cacMaSanPham): array
    {
        $danhSachSanPham = [];
        foreach ($cacMaSanPham as $maSanPham) {
            $sanPham = $this->sanPhamModel->getChiTietSanPham($maSanPham);
            if ($sanPham) {
                $danhSachSanPham[] = [
                    'id' => $sanPham['id'],
                    'name' => $sanPham['tensp'],
                    'price' => number_format((float) $sanPham['giasp'], 0, ',', '.') . 'đ',
                    'unit' => $sanPham['donvi'],
                    'stock' => (int) $sanPham['so_luong_ton'],
                    'image' => getProductImageUrl($sanPham['image'] ?? ''),
                ];
            }
        }
        return $danhSachSanPham;
    }
}