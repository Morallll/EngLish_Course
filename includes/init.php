<?php
session_start();
require_once __DIR__ . '/../database.php';

$root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: ''), '/');
define('BASE_URL', $doc !== '' && strpos(strtolower($root), strtolower($doc . '/')) === 0
    ? substr($root, strlen($doc)) : '');

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function money($value) {
    return number_format((float)$value, 0, ',', '.') . ' ₫';
}
function redirect($path) {
    header('Location: ' . url($path));
    exit;
}
function currentUser() {
    return $_SESSION['user'] ?? null;
}
function requireLogin() {
    if (!currentUser()) {
        flash('Bạn cần đăng nhập để tiếp tục.');
        redirect('login.php');
    }
}
function requireAdmin() {
    requireLogin();
    if (currentUser()['role'] !== 'admin') {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang quản trị.');
    }
}
function refreshUser($pdo) {
    if (!currentUser()) return;
    $st = $pdo->prepare('SELECT id,name,email,role FROM users WHERE id=?');
    $st->execute([currentUser()['id']]);
    $user = $st->fetch();
    if ($user) $_SESSION['user'] = $user;
    else unset($_SESSION['user']);
}
refreshUser($pdo);
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function token() {
    return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}
function checkPost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !is_string($_POST['csrf'] ?? null)
        || !hash_equals(csrf(), $_POST['csrf'])) {
        http_response_code(400);
        exit('Yêu cầu không hợp lệ.');
    }
}
function flash($message = null) {
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return;
    }
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}
function getId() {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(404);
        exit('Không tìm thấy dữ liệu.');
    }
    return $id;
}
function findRow($pdo, $table, $id) {
    // Tên bảng chỉ được lấy từ danh sách cố định.
    if (!in_array($table, ['categories','courses','users','orders'], true)) exit;
    $st = $pdo->prepare("SELECT * FROM $table WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Không tìm thấy dữ liệu.');
    }
    return $row;
}
function statusText($status) {
    return ['active'=>'Đang mở','inactive'=>'Đã ẩn','pending'=>'Chờ xác nhận',
        'paid'=>'Đã xác nhận','cancelled'=>'Đã hủy'][$status] ?? $status;
}
function cartIds() {
    return array_values(array_unique(array_filter(array_map('intval', $_SESSION['cart'] ?? []), fn($id) => $id > 0)));
}
function cartCourses($pdo) {
    $ids = cartIds();
    if (!$ids) return [];
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT * FROM courses WHERE status='active' AND id IN ($marks) ORDER BY id");
    $st->execute($ids);
    return $st->fetchAll();
}
function hasCourse($pdo, $uid, $cid) {
    $st = $pdo->prepare("SELECT 1 FROM order_details d JOIN orders o ON o.id=d.order_id
        WHERE o.user_id=? AND d.course_id=? AND o.status IN ('pending','paid') LIMIT 1");
    $st->execute([$uid,$cid]);
    return (bool)$st->fetchColumn();
}
