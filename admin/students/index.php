<?php
require '../../includes/init.php';
requireAdmin();
$title = 'Học viên';
$section = 'students';
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT * FROM users WHERE role='student' AND (name LIKE ? OR email LIKE ?) ORDER BY id DESC");
$st->execute(["%$q%","%$q%"]);
$rows = $st->fetchAll();
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Quản lý học viên</h1><a class="btn" href="create.php">+ Thêm học viên</a></div>
<form class="filter" method="get"><input name="q" placeholder="Tìm tên hoặc email" value="<?=e($q)?>"><button class="btn">Tìm</button><a class="btn btn-outline" href="index.php">Tất cả</a></form>
<div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Ngày đăng ký</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($rows as $row): ?>
<tr><td><?=$row['id']?></td><td><strong><?=e($row['name'])?></strong></td><td><?=e($row['email'])?></td><td><?=e($row['phone'])?></td><td><?=e($row['created_at'])?></td><td class="actions"><a class="btn btn-outline btn-small" href="edit.php?id=<?=$row['id']?>">Sửa</a><a class="btn btn-danger btn-small" href="delete.php?id=<?=$row['id']?>">Xóa</a></td></tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6">Không tìm thấy học viên.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require '../../includes/admin_footer.php'; ?>
