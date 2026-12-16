<?php
require '../../includes/init.php';
requireAdmin();
$section = 'orders';
$title = 'Xóa đơn hàng';
$id = getId();
$order = findRow($pdo,'orders',$id);
if ($order['status']!=='cancelled') { flash('Chỉ xóa được đơn đã hủy.'); redirect('admin/orders/'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $st = $pdo->prepare("DELETE FROM orders WHERE id=? AND status='cancelled'");
    $st->execute([$id]);
    flash('Đã xóa đơn hàng.');
    redirect('admin/orders/');
}
require '../../includes/admin_header.php';
?>
<div class="panel form-panel"><h1>Xóa đơn #<?=$id?></h1><p>Bạn có chắc muốn xóa đơn hàng đã hủy này?</p>
<form method="post" class="actions"><?=token()?><button class="btn btn-danger">Xác nhận xóa</button><a class="btn btn-outline" href="index.php">Hủy</a></form></div>
<?php require '../../includes/admin_footer.php'; ?>
