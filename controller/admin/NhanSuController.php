<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/NhanSuModel.php';

requireAdminRole();
$model = new NhanSuModel($conn);
$csrfToken = getAdminCsrfToken();
$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';
$employeeId = trim($_GET['id'] ?? '');
$employee = [
    'id' => '',
    'hoten' => '',
    'sodienthoai' => '',
    'cccd' => '',
    'diachi' => '',
    'ngaysinh' => '',
    'gioitinh' => 'nam',
    'chucvu' => '',
    'luong_coban' => '0',
    'ngayvaolam' => date('Y-m-d'),
    'trangthai' => 'danglam',
    'email' => '',
    'role' => 'staff',
    'matkhau' => ''
];
$isEdit = $action === 'edit' || ($action === 'save' && $employeeId !== '');

if (in_array($action, ['save', 'terminate'], true) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    validateAdminCsrfToken();

    if ($action === 'terminate') {
        $id = trim($_POST['id'] ?? '');
        try {
            if ($model->ngungTaiKhoanNhanVien($id)) {
                header('Location: NhanSuController.php?msg=terminated');
                exit();
            }
            $error = 'Không tìm thấy nhân viên để ngừng tài khoản.';
        } catch (Throwable $exception) {
            error_log('Không thể ngừng tài khoản nhân viên: ' . $exception->getMessage());
            $error = 'Không thể cập nhật trạng thái nhân viên.';
        }
    } else {
        $employeeId = trim($_POST['id'] ?? '');
        $isEdit = $employeeId !== '';
        $employee = [
            'id' => $employeeId,
            'hoten' => trim($_POST['hoten'] ?? ''),
            'sodienthoai' => trim($_POST['sodienthoai'] ?? ''),
            'cccd' => trim($_POST['cccd'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? ''),
            'ngaysinh' => trim($_POST['ngaysinh'] ?? ''),
            'gioitinh' => $_POST['gioitinh'] ?? '',
            'chucvu' => trim($_POST['chucvu'] ?? ''),
            'luong_coban' => trim($_POST['luong_coban'] ?? ''),
            'ngayvaolam' => trim($_POST['ngayvaolam'] ?? ''),
            'trangthai' => $_POST['trangthai'] ?? '',
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? '',
            'matkhau' => $_POST['matkhau'] ?? ''
        ];

        $validDate = static function ($value, $allowEmpty = false) {
            if ($allowEmpty && $value === '') {
                return true;
            }
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            return $date && $date->format('Y-m-d') === $value;
        };
        $validRole = in_array($employee['role'], ['staff', 'storekeeper'], true);
        $validStatus = in_array($employee['trangthai'], ['danglam', 'tamnghi', 'danghiviec'], true);
        $validGender = in_array($employee['gioitinh'], ['nam', 'nu', 'khac'], true);

        if (
            $employee['hoten'] === '' || !filter_var($employee['email'], FILTER_VALIDATE_EMAIL)
            || !preg_match('/^\+?[0-9]{9,15}$/', $employee['sodienthoai'])
            || !preg_match('/^[0-9]{9,12}$/', $employee['cccd'])
            || !$validRole || !$validStatus || !$validGender
            || $employee['chucvu'] === '' || strlen($employee['chucvu']) > 100
            || !is_numeric($employee['luong_coban']) || (float) $employee['luong_coban'] < 0
            || !$validDate($employee['ngaysinh'], true)
            || !$validDate($employee['ngayvaolam'])
            || ($employee['ngaysinh'] !== '' && $employee['ngaysinh'] > date('Y-m-d'))
            || $employee['ngayvaolam'] > date('Y-m-d')
            || (!$isEdit && strlen($employee['matkhau']) < 8)
            || ($employee['matkhau'] !== '' && strlen($employee['matkhau']) < 8)
        ) {
            $error = 'Vui lòng kiểm tra các trường bắt buộc, định dạng email/điện thoại/CCCD, ngày tháng và mật khẩu (ít nhất 8 ký tự).';
        } elseif ($model->emailDaTonTai($employee['email'], $isEdit ? ($model->getNhanVien($employeeId)['id_taikhoan'] ?? '') : '')) {
            $error = 'Email này đã được tài khoản khác sử dụng.';
        } elseif ($model->cccdDaTonTai($employee['cccd'], $employeeId)) {
            $error = 'Số CCCD này đã được sử dụng.';
        } elseif ($isEdit && !$model->getNhanVien($employeeId)) {
            $error = 'Không tìm thấy nhân viên cần cập nhật.';
        } else {
            try {
                $employee['luong_coban'] = (float) $employee['luong_coban'];
                if ($isEdit) {
                    $model->capNhatNhanVien($employeeId, $employee);
                    header('Location: NhanSuController.php?msg=updated');
                } else {
                    $model->themNhanVien($employee);
                    header('Location: NhanSuController.php?msg=created');
                }
                exit();
            } catch (mysqli_sql_exception $exception) {
                error_log('Không thể lưu thông tin nhân viên: ' . $exception->getMessage());
                $error = 'Không thể lưu thông tin. Email hoặc CCCD có thể đã được sử dụng.';
            } catch (Throwable $exception) {
                error_log('Lỗi lưu nhân viên: ' . $exception->getMessage());
                $error = 'Đã xảy ra lỗi khi lưu thông tin nhân viên.';
            }
        }
    }
} elseif ($isEdit) {
    $existingEmployee = $model->getNhanVien($employeeId);
    if (!$existingEmployee) {
        http_response_code(404);
        exit('Không tìm thấy nhân viên.');
    }
    $employee = array_merge($employee, $existingEmployee);
}

$messages = [
    'created' => 'Đã tạo tài khoản và hồ sơ nhân viên.',
    'updated' => 'Đã cập nhật thông tin nhân viên.',
    'terminated' => 'Đã ngừng tài khoản nhân viên và lưu giữ lịch sử.'
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';
$staffList = $model->getDanhSachNhanVien(trim($_GET['q'] ?? ''));
require_once __DIR__ . '/../../views/admin/nhan_su.php';