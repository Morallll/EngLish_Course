<?php $user = currentUser(); $notice = flash(); ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title ?? 'English Hub')?> | English Hub</title>
<link rel="stylesheet" href="<?=url('assets/style.css')?>">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="<?=url()?>"><span class="brand-icon">E</span> English<span>Hub</span></a>
        <nav class="nav-links">
            <a href="<?=url()?>">Trang chủ</a>
            <a href="<?=url('index.php#courses')?>">Khóa học</a>
            <?php if ($user && $user['role']==='student'): ?>
            <a href="<?=url('my_orders.php')?>">Đơn của tôi</a>
            <?php endif; ?>
            <a href="<?=url('labthuchanh/index.php')?>">
                   Lab thực hành
            </a>    
        </nav>
        <div class="nav-actions">
            <?php if ($user && $user['role']==='admin'): ?>
            <a class="btn btn-outline btn-small" href="<?=url('admin/')?>">Quản trị</a>
            <?php else: ?>
            <a class="cart-link" href="<?=url('cart.php')?>">Giỏ hàng <span><?=count(cartIds())?></span></a>
            <?php endif; ?>
            <?php if ($user): ?>
                <form method="post" action="<?=url('logout.php')?>"><?=token()?><button class="btn btn-outline btn-small">Đăng xuất</button></form>
            <?php else: ?>
                <a class="btn btn-outline btn-small" href="<?=url('login.php')?>">Đăng nhập</a>
                <a class="btn btn-small" href="<?=url('register.php')?>">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="container main">
<?php if ($notice): ?><div class="notice"><?=e($notice)?></div><?php endif; ?>
