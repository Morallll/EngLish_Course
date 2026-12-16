<?php
require '../../includes/init.php';
requireAdmin();
$section = 'categories';
$title = 'Xóa danh mục';
$error = '';
$id = getId();
$row = findRow($pdo,'categories',$id);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    try {
        $st = $pdo->prepare("DELETE FROM categories WHERE id=?");
        $st->execute([$id]);
        flash('Đã xóa danh mục.');
        redirect('admin/categories/');
    } catch(PDOException $e) { $error='Danh mục đang có khóa học. Hãy chuyển hoặc xóa khóa học trước.'; }
}
require '../../includes/admin_header.php';
?>
<div class="panel form-panel">
    <h1>Xóa danh mục</h1>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <p>Bạn có chắc muốn xóa <strong><?=e($row['name'])?></strong>?</p>
    <form method="post" class="actions"><?=token()?><button class="btn btn-danger">Xác nhận xóa</button><a class="btn btn-outline" href="index.php">Hủy</a></form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
