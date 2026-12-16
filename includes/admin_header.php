<?php
requireAdmin();
$notice = flash();
$section = $section ?? '';
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title ?? 'Quản trị')?> | English Hub</title>
<link rel="stylesheet" href="<?=url('assets/style.css')?>"></head>
<body class="admin-body">
<aside class="sidebar">
    <a class="brand" href="<?=url('admin/')?>"><span class="brand-icon">E</span> English<span>Hub</span></a>
    <div class="side-label">QUẢN TRỊ</div>
    <?php foreach ([''=>'Tổng quan','categories'=>'Danh mục','courses'=>'Khóa học','students'=>'Học viên','orders'=>'Đơn hàng'] as $key=>$name): ?>
        <a class="side-link <?=$section===$key?'selected':''?>" href="<?=url('admin/' . ($key?$key.'/':''))?>"><?=e($name)?></a>
    <?php endforeach; ?>
    <div class="side-bottom"><a class="side-link" href="<?=url()?>">Về cửa hàng</a>
    <form method="post" action="<?=url('logout.php')?>"><?=token()?><button class="side-link logout">Đăng xuất</button></form></div>
</aside>
<div class="admin-main">
    <header class="admin-top"><span>Trang quản trị / <?=e($title ?? 'Tổng quan')?></span><strong><?=e(currentUser()['name'])?></strong></header>
    <main class="admin-content">
        <?php if ($notice): ?><div class="notice"><?=e($notice)?></div><?php endif; ?>
