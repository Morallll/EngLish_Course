<?php
require '../../includes/init.php';
requireAdmin();
$title = 'Khóa học';
$section = 'courses';
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT c.*,ct.name AS category_name FROM courses c JOIN categories ct ON ct.id=c.category_id WHERE c.name LIKE ? ORDER BY c.id DESC");
$st->execute(["%$q%"]);
$rows = $st->fetchAll();
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Quản lý khóa học</h1><a class="btn" href="create.php">+ Thêm khóa học</a></div>
<form class="filter" method="get"><input name="q" placeholder="Tìm khóa học" value="<?=e($q)?>"><button class="btn">Tìm</button><a href="index.php" class="btn btn-outline">Tất cả</a></form>
<div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Tên khóa học</th><th>Danh mục</th><th>Trình độ</th><th>Tuần</th><th>Học phí</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($rows as $row): ?>
<tr><td><?=$row['id']?></td><td><strong><?=e($row['name'])?></strong></td><td><?=e($row['category_name'])?></td><td><?=e($row['level'])?></td><td><?=$row['duration']?></td><td><?=money($row['price'])?></td><td><span class="status <?=e($row['status'])?>"><?=statusText($row['status'])?></span></td><td class="actions"><a class="btn btn-outline btn-small" href="edit.php?id=<?=$row['id']?>">Sửa</a><a class="btn btn-danger btn-small" href="delete.php?id=<?=$row['id']?>">Xóa</a></td></tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="8">Không có khóa học phù hợp.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require '../../includes/admin_footer.php'; ?>
