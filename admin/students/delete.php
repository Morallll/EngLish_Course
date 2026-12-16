<?php
require '../../includes/init.php';
requireAdmin();
$section = 'students';
$title = 'Xóa học viên';
$error = '';
$id = getId();
$row = findRow($pdo,'users',$id);
if ($row['role']!=='student') { http_response_code(403); exit('Không được xóa tài khoản quản trị.'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    try {
        $st = $pdo->prepare("DELETE FROM users WHERE id=? AND role='student'");
        $st->execute([$id]);
        flash('Đã xóa học viên.');
        redirect('admin/students/');
    } catch(PDOException $e) { $error='Học viên đang có đơn hàng nên không thể xóa.'; }
}
require '../../includes/admin_header.php';
?>
<div class="panel form-panel">
    <h1>Xóa học viên</h1>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <p>Bạn có chắc muốn xóa <strong><?=e($row['name'])?></strong>?</p>
    <form method="post" class="actions"><?=token()?><button class="btn btn-danger">Xác nhận xóa</button><a class="btn btn-outline" href="index.php">Hủy</a></form>
</div>
<?php require '../../includes/admin_footer.php'; ?>
