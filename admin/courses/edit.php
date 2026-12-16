<?php
require '../../includes/init.php';
requireAdmin();
$section = 'courses';
$title = 'Sửa khóa học';
$error = '';
$id = getId();
$row = findRow($pdo,'courses',$id);
$name = $row['name'];
$category_id = $row['category_id'];
$level = $row['level'];
$duration = $row['duration'];
$price = $row['price'];
$description = $row['description'];
$status = $row['status'];
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $name = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $level = trim($_POST['level'] ?? '');
    $duration = filter_var($_POST['duration'] ?? '', FILTER_VALIDATE_INT);
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_INT);
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';
    if (!$name || strlen($name)>200 || !$level || strlen($level)>50 || !$description
        || !in_array($category_id,array_map('intval',array_column($categories,'id')),true)
        || $duration===false || $duration<1 || $duration>520
        || $price===false || $price<0 || $price>999999999999 || !in_array($status,['active','inactive'],true)) {
        $error = 'Vui lòng nhập đầy đủ thông tin khóa học hợp lệ.';
    } else {
        try {
            $st = $pdo->prepare('UPDATE courses SET category_id=?,name=?,level=?,duration=?,price=?,description=?,status=? WHERE id=?');
            $st->execute([$category_id,$name,$level,$duration,$price,$description,$status,$id]);
            flash('Đã lưu khóa học.');
            redirect('admin/courses/');
        } catch(PDOException $e) { $error='Không thể lưu khóa học.'; }
    }
}
?>
<?php require '../../includes/admin_header.php'; ?>
<div class="page-heading"><h1><?=e($title)?></h1><a class="btn btn-outline" href="index.php">Quay lại</a></div>
<div class="panel form-panel">
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <form method="post" class="form">
        <?=token()?>
        <label>Tên khóa học<input name="name" value="<?=e($name)?>" maxlength="200" required></label>
        <label>Danh mục<select name="category_id" required>
            <option value="">Chọn danh mục</option>
            <?php foreach($categories as $cat): ?><option value="<?=$cat['id']?>" <?=$category_id==$cat['id']?'selected':''?>><?=e($cat['name'])?></option><?php endforeach; ?>
        </select></label>
        <div class="form-grid">
            <label>Trình độ<input name="level" value="<?=e($level)?>" maxlength="50" required></label>
            <label>Thời lượng (tuần)<input type="number" name="duration" min="1" max="520" value="<?=e($duration)?>" required></label>
            <label>Học phí (VNĐ)<input type="number" name="price" min="0" max="999999999999" step="1" value="<?=e($price)?>" required></label>
            <label>Trạng thái<select name="status"><option value="active" <?=$status==='active'?'selected':''?>>Đang mở</option><option value="inactive" <?=$status==='inactive'?'selected':''?>>Đã ẩn</option></select></label>
        </div>
        <label>Mô tả<textarea name="description" rows="6" required><?=e($description)?></textarea></label>
        <div class="actions"><button class="btn">Lưu</button><a class="btn btn-outline" href="index.php">Hủy</a></div>
    </form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
