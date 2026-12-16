<?php
require 'includes/init.php';
requireLogin();
if (currentUser()['role']==='admin') redirect('admin/');
$title = 'Đơn hàng của tôi';
$st = $pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
$st->execute([currentUser()['id']]);
$orders = $st->fetchAll();
$details = $pdo->prepare('SELECT * FROM order_details WHERE order_id=?');
require 'includes/header.php';
?>
<div class="page-heading"><h1>Đơn hàng của tôi</h1><a class="btn btn-outline" href="<?=url('index.php#courses')?>">Xem khóa học</a></div>
<?php if (!$orders): ?><div class="empty">Bạn chưa đăng ký khóa học nào.</div><?php endif; ?>
<?php foreach($orders as $order): $details->execute([$order['id']]); ?>
<section class="panel order-panel">
    <div class="page-heading"><div><h2>Đơn #<?=$order['id']?></h2><span class="muted"><?=e($order['created_at'])?></span></div><span class="status <?=e($order['status'])?>"><?=statusText($order['status'])?></span></div>
    <?php foreach($details->fetchAll() as $item): ?><div class="line-item"><span><?=e($item['course_name'])?></span><strong><?=money($item['price'])?></strong></div><?php endforeach; ?>
    <div class="line-item total"><strong>Tổng cộng</strong><strong><?=money($order['total'])?></strong></div>
</section>
<?php endforeach; ?>
<?php require 'includes/footer.php'; ?>
