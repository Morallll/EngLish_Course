<?php
require '../../includes/init.php';
requireAdmin();
$section = 'orders';
$title = 'Chi tiết đơn hàng';
$id = getId();
$order = findRow($pdo,'orders',$id);
$student = findRow($pdo,'users',$order['user_id']);
$st = $pdo->prepare('SELECT * FROM order_details WHERE order_id=?');
$st->execute([$id]);
$items = $st->fetchAll();
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Đơn hàng #<?=$id?></h1><a class="btn btn-outline" href="index.php">Quay lại</a></div>
<div class="panel">
    <div class="page-heading"><div><h2><?=e($student['name'])?></h2><p class="muted"><?=e($student['email'])?> · <?=e($order['created_at'])?></p></div><span class="status <?=e($order['status'])?>"><?=statusText($order['status'])?></span></div>
    <?php foreach($items as $item): ?><div class="line-item"><span><?=e($item['course_name'])?></span><strong><?=money($item['price'])?></strong></div><?php endforeach; ?>
    <div class="line-item total"><strong>Tổng tiền</strong><strong><?=money($order['total'])?></strong></div>
    <?php if ($order['status']==='pending'): ?><a class="btn" href="edit.php?id=<?=$id?>">Cập nhật trạng thái</a><?php endif; ?>
</div>
<?php require '../../includes/admin_footer.php'; ?>
