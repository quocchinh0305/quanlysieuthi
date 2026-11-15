<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/admin_auth.php';
require_once __DIR__ . '/../../models/admin/CaLamModel.php';

requireAdminRole();
$model = new CaLamModel($conn);
$csrfToken = getAdminCsrfToken();
$message = '';
$error = '';
$shiftId = trim($_GET['edit_shift'] ?? '');
$shift = $shiftId !== '' ? ($model->getCa($shiftId) ?: null) : null;

if ($shiftId !== '' && !$shift) {
    http_response_code(404);
    exit('Không tìm thấy ca làm.');
}

$messages = [
    'shift_created' => 'Đã thêm ca làm.',
    'shift_updated' => 'Đã cập nhật ca làm.',
    'shift_deleted' => 'Đã xóa ca làm.',
    'schedule_created' => 'Đã phân lịch cho nhân viên.',
    'schedule_deleted' => 'Đã xóa lịch làm chưa điểm danh.'
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateAdminCsrfToken();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'save_shift') {
            $shiftId = trim($_POST['id'] ?? '');
            $shiftName = trim($_POST['tenca'] ?? '');
            $startTime = trim($_POST['giobatdau'] ?? '');
            $endTime = trim($_POST['gioketthuc'] ?? '');
            $description = trim($_POST['mota'] ?? '');
            $timePattern = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

            if (
                $shiftName === '' || strlen($shiftName) > 100
                || !preg_match($timePattern, $startTime)
                || !preg_match($timePattern, $endTime)
                || $endTime <= $startTime
                || strlen($description) > 60000
            ) {
                $error = 'Tên ca hoặc giờ làm không hợp lệ. Ca phải kết thúc sau giờ bắt đầu trong cùng ngày.';
                $shift = ['id' => $shiftId, 'tenca' => $shiftName, 'giobatdau' => $startTime, 'gioketthuc' => $endTime, 'mota' => $description];
            } else {
                $data = ['tenca' => $shiftName, 'giobatdau' => $startTime, 'gioketthuc' => $endTime, 'mota' => $description];
                if ($shiftId !== '') {
                    if ($model->capNhatCa($shiftId, $data)) {
                        header('Location: CaLamController.php?msg=shift_updated');
                        exit();
                    }
                    $error = 'Không tìm thấy ca cần cập nhật.';
                    $shift = array_merge(['id' => $shiftId], $data);
                } else {
                    $model->taoCa($data);
                    header('Location: CaLamController.php?msg=shift_created');
                    exit();
                }
            }
        } elseif ($action === 'delete_shift') {
            $id = trim($_POST['id'] ?? '');
            if ($model->xoaCa($id)) {
                header('Location: CaLamController.php?msg=shift_deleted');
                exit();
            }
            $error = 'Không thể xóa ca đã được dùng trong lịch làm. Hãy giữ ca để bảo toàn lịch sử.';
        } elseif ($action === 'assign_schedule') {
            $employeeId = trim($_POST['id_nhanvien'] ?? '');
            $scheduleShiftId = trim($_POST['id_ca'] ?? '');
            $workDate = trim($_POST['ngaylam'] ?? '');
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $workDate);
            if (!$date || $date->format('Y-m-d') !== $workDate || $workDate < date('Y-m-d')) {
                $error = 'Chỉ có thể phân lịch vào ngày hôm nay hoặc ngày trong tương lai.';
            } else {
                $result = $model->taoLichLam($employeeId, $scheduleShiftId, $workDate);
                if ($result === 'created') {
                    header('Location: CaLamController.php?week=' . urlencode($workDate) . '&msg=schedule_created');
                    exit();
                }
                $error = [
                    'employee_unavailable' => 'Nhân viên không tồn tại hoặc không còn trạng thái đang làm.',
                    'shift_missing' => 'Ca làm được chọn không tồn tại.',
                    'schedule_overlap' => 'Lịch bị trùng giờ với một ca khác của nhân viên trong ngày đó.'
                ][$result] ?? 'Không thể phân lịch làm việc.';
            }
        } elseif ($action === 'delete_schedule') {
            $scheduleId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
            if ($scheduleId && $model->xoaLichLam($scheduleId)) {
                header('Location: CaLamController.php?week=' . urlencode($_POST['week'] ?? '') . '&msg=schedule_deleted');
                exit();
            }
            $error = 'Chỉ xóa được lịch từ hôm nay trở đi và chưa có kết quả điểm danh.';
        }
    } catch (Throwable $exception) {
        error_log('Lỗi quản lý ca làm: ' . $exception->getMessage());
        $error = 'Không thể hoàn tất thao tác ca làm. Vui lòng kiểm tra dữ liệu và thử lại.';
    }
}

$requestedWeek = trim($_GET['week'] ?? date('Y-m-d'));
$weekDate = DateTimeImmutable::createFromFormat('!Y-m-d', $requestedWeek);
if (!$weekDate || $weekDate->format('Y-m-d') !== $requestedWeek) {
    $weekDate = new DateTimeImmutable('today');
}
$weekStart = $weekDate->modify('monday this week');
$weekEnd = $weekStart->modify('+6 days');
$previousWeek = $weekStart->modify('-7 days');
$nextWeek = $weekStart->modify('+7 days');
$shiftList = $model->getDanhSachCa();
$employeeList = $model->getNhanVienDangLam();
$scheduleList = $model->getLichLam($weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));
require_once __DIR__ . '/../../views/admin/ca_lam.php';