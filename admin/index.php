<?php
require '../includes/init.php';
requireAdmin();
$title = 'Tổng quan';
$section = '';
$stats = [
    'Khóa học'=>$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
    'Học viên'=>$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
    'Đơn hàng'=>$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'Doanh thu đã xác nhận'=>money($pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='paid'")->fetchColumn())
];
$orders = $pdo->query("SELECT o.*,u.name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.id DESC LIMIT 5")->fetchAll();
require '../includes/admin_header.php';
?>
<div class="page-heading"><div><p class="eyebrow dark">ENGLISH HUB</p><h1>Tổng quan</h1></div><a class="btn" href="<?=url('admin/courses/create.php')?>">+ Thêm khóa học</a></div>
<div class="stat-grid"><?php foreach($stats as $label=>$value): ?><div class="panel stat"><span class="muted"><?=e($label)?></span><strong><?=e($value)?></strong></div><?php endforeach; ?></div>
<div class="panel">
<div class="page-heading"><h2>Đơn hàng gần đây</h2><a class="text-link" href="<?=url('admin/orders/')?>">Xem tất cả →</a></div>
<div class="table-wrap"><table><thead><tr><th>Mã đơn</th><th>Học viên</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày tạo</th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr><td><a href="<?=url('admin/orders/detail.php?id='.$o['id'])?>">#<?=$o['id']?></a></td><td><?=e($o['name'])?></td><td><?=money($o['total'])?></td><td><span class="status <?=e($o['status'])?>"><?=statusText($o['status'])?></span></td><td><?=e($o['created_at'])?></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="5" class="muted">Chưa có đơn hàng.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/admin_footer.php'; ?>
