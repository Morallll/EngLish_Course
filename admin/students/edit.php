<?php
require '../../includes/init.php';
requireAdmin();
$section = 'students';
$title = 'Sửa học viên';
$error = '';
$id = getId();
$row = findRow($pdo,'users',$id);
if ($row['role']!=='student') { http_response_code(403); exit('Không được sửa tài khoản quản trị.'); }
$name = $row['name'];
$email = $row['email'];
$phone = $row['phone'] ?? '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || strlen($name)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190
        || strlen($phone)>20 || ($password!=='' && (strlen($password)<8 || strlen($password)>72))) {
        $error = 'Thông tin không hợp lệ. Mật khẩu mới cần từ 8 đến 72 ký tự.';
    } else {
        try {
            if ($password!=='') {
                $st = $pdo->prepare("UPDATE users SET name=?,email=?,phone=?,password=? WHERE id=? AND role='student'");
                $st->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$id]);
            } else {
                $st = $pdo->prepare("UPDATE users SET name=?,email=?,phone=? WHERE id=? AND role='student'");
                $st->execute([$name,$email,$phone,$id]);
            }
            flash('Đã lưu học viên.');
            redirect('admin/students/');
        } catch(PDOException $e) { $error='Không thể lưu. Email có thể đã tồn tại.'; }
    }
}
?>
<?php require '../../includes/admin_header.php'; ?>
<div class="page-heading"><h1><?=e($title)?></h1><a class="btn btn-outline" href="index.php">Quay lại</a></div>
<div class="panel form-panel">
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form">
        <?=token()?>
        <label>Họ tên<input name="name" value="<?=e($name)?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?=e($email)?>" maxlength="190" required></label>
        <label>Số điện thoại<input type="tel" name="phone" value="<?=e($phone)?>" maxlength="20"></label>
        <label>Mật khẩu mới (bỏ trống nếu không đổi)<input type="password" name="password" minlength="8" maxlength="72" ></label>
        <div class="actions"><button class="btn">Lưu</button><a class="btn btn-outline" href="index.php">Hủy</a></div>
    </form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
