<?php
require '../../includes/init.php';
requireAdmin();
$section = 'courses';
$title = 'Xóa khóa học';
$error = '';
$id = getId();
$row = findRow($pdo,'courses',$id);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    try {
        $st = $pdo->prepare("DELETE FROM courses WHERE id=?");
        $st->execute([$id]);
        flash('Đã xóa khóa học.');
        redirect('admin/courses/');
    } catch(PDOException $e) { $error='Khóa học đã có đơn hàng nên không thể xóa. Hãy chuyển trạng thái sang Đã ẩn.'; }
}
require '../../includes/admin_header.php';
?>
<div class="panel form-panel">
    <h1>Xóa khóa học</h1>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <p>Bạn có chắc muốn xóa <strong><?=e($row['name'])?></strong>?</p>
    <form method="post" class="actions"><?=token()?><button class="btn btn-danger">Xác nhận xóa</button><a class="btn btn-outline" href="index.php">Hủy</a></form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
