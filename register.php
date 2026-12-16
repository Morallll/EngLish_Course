<?php
require 'includes/init.php';
if (currentUser()) redirect('');
$title = 'Đăng ký';
$error = '';
$name = $email = $phone = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || strlen($name)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190 || strlen($phone)>20 || strlen($password)<8 || strlen($password)>72) {
        $error = 'Thông tin không hợp lệ. Mật khẩu cần từ 8 đến 72 ký tự.';
    } else {
        try {
            $st = $pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,'student')");
            $st->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
            flash('Đăng ký thành công. Bạn có thể đăng nhập.');
            redirect('login.php');
        } catch (PDOException $e) {
            $error = 'Không thể đăng ký. Email có thể đã được sử dụng.';
        }
    }
}
require 'includes/header.php';
?>
<div class="auth-card panel">
    <h1>Tạo tài khoản</h1><p class="muted">Bắt đầu hành trình học tiếng Anh.</p>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form">
        <?=token()?>
        <label>Họ tên<input name="name" value="<?=e($name)?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?=e($email)?>" required></label>
        <label>Số điện thoại<input type="tel" name="phone" value="<?=e($phone)?>" maxlength="20"></label>
        <label>Mật khẩu<input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"></label>
        <button class="btn btn-wide">Đăng ký</button>
    </form>
    <p>Đã có tài khoản? <a class="text-link" href="<?=url('login.php')?>">Đăng nhập</a></p>
</div>
<?php require 'includes/footer.php'; ?>
