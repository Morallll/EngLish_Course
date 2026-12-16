<?php
require 'includes/init.php';
if (currentUser()) redirect(currentUser()['role']==='admin'?'admin/':'');
$title = 'Đăng nhập';
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $st->execute([$email]);
    $user = $st->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        redirect($user['role']==='admin'?'admin/':(cartIds()?'cart.php':''));
    }
    $error = 'Email hoặc mật khẩu không đúng.';
}
require 'includes/header.php';
?>
<div class="auth-card panel">
    <h1>Đăng nhập</h1><p class="muted">Chào mừng bạn trở lại English Hub.</p>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form">
        <?=token()?>
        <label>Email<input type="email" name="email" value="<?=e($email)?>" required autocomplete="email"></label>
        <label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-wide">Đăng nhập</button>
    </form>
    <p>Chưa có tài khoản? <a class="text-link" href="<?=url('register.php')?>">Đăng ký</a></p>
</div>
<div style="margin-top: 20px; text-align: left;">
    <h3>Tài khoản</h3>

    <b>Admin:</b><br>
    Email: admin@english.vn<br>
    Mật khẩu: Admin@123

    <hr>

    <b>Học viên:</b><br>
    Email: student@english.vn<br>
    Mật khẩu: Hocvien@123
</div>
<?php require 'includes/footer.php'; ?>
