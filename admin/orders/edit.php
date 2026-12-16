<?php
require '../../includes/init.php';
requireAdmin();
$section = 'orders';
$title = 'Sửa đơn hàng';
$id = getId();
$order = findRow($pdo,'orders',$id);
if ($order['status']!=='pending') { flash('Chỉ được sửa đơn đang chờ xác nhận.'); redirect('admin/orders/'); }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $status = $_POST['status'] ?? '';
    if (!in_array($status,['pending','paid','cancelled'],true)) $error='Trạng thái không hợp lệ.';
    else {
        $st = $pdo->prepare("UPDATE orders SET status=? WHERE id=? AND status='pending'");
        $st->execute([$status,$id]);
        flash('Đã xử lý yêu cầu cập nhật đơn hàng.');
        redirect('admin/orders/');
    }
}
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Cập nhật đơn #<?=$id?></h1><a class="btn btn-outline" href="index.php">Quay lại</a></div>
<div class="panel form-panel">
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form"><?=token()?>
        <label>Trạng thái<select name="status"><?php foreach(['pending','paid','cancelled'] as $s): ?><option value="<?=$s?>"><?=statusText($s)?></option><?php endforeach; ?></select></label>
        <p class="muted">Xác nhận khi đơn đăng ký đã được kiểm tra. Đơn đã xác nhận hoặc đã hủy sẽ không được đổi lại.</p>
        <button class="btn">Lưu thay đổi</button>
    </form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
