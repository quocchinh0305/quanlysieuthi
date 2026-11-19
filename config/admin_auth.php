<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function kiemTraQuyenQuanTri() {
    if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Chỉ quản trị viên mới có quyền truy cập chức năng này.');
    }
}

function layMaCSRFQuanTri() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function xacThucMaCSRFQuanTri() {
    $maPhienCSRF = $_SESSION['csrf_token'] ?? '';
    $maCSRFGuiLen = $_POST['csrf_token'] ?? '';

    if ($maPhienCSRF === '' || !hash_equals($maPhienCSRF, $maCSRFGuiLen)) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}
