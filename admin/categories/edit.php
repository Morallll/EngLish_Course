<?php
require '../../includes/init.php';
requireAdmin();
$section = 'categories';
$title = 'Sửa danh mục';
$error = '';
$id = getId();
$row = findRow($pdo,'categories',$id);
$name = $row['name'];
$description = $row['description'] ?? '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (!$name || strlen($name)>100 || strlen($description)>255) $error='Thông tin không hợp lệ.';
    else {
        try {
            $st = $pdo->prepare('UPDATE categories SET name=?,description=? WHERE id=?');
            $st->execute([$name,$description,$id]);
            flash('Đã lưu danh mục.');
            redirect('admin/categories/');
        } catch(PDOException $e) { $error='Không thể lưu. Tên danh mục có thể đã tồn tại.'; }
    }
}
?>
<?php require '../../includes/admin_header.php'; ?>
<div class="page-heading"><h1><?=e($title)?></h1><a class="btn btn-outline" href="index.php">Quay lại</a></div>
<div class="panel form-panel">
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form">
        <?=token()?>
        <label>Tên danh mục<input name="name" value="<?=e($name)?>" maxlength="100" required></label>
        <label>Mô tả<textarea name="description" maxlength="255" rows="4"><?=e($description)?></textarea></label>
        <div class="actions"><button class="btn">Lưu</button><a class="btn btn-outline" href="index.php">Hủy</a></div>
    </form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
