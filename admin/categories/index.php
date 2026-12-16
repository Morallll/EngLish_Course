<?php
require '../../includes/init.php';
requireAdmin();
$title = 'Danh mục';
$section = 'categories';
$rows = $pdo->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Quản lý danh mục</h1><a class="btn" href="create.php">+ Thêm danh mục</a></div>
<div class="panel table-wrap"><table><thead><tr><th>ID</th><th>Tên danh mục</th><th>Mô tả</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($rows as $row): ?>
<tr><td><?=$row['id']?></td><td><strong><?=e($row['name'])?></strong></td><td><?=e($row['description'])?></td><td class="actions"><a class="btn btn-outline btn-small" href="edit.php?id=<?=$row['id']?>">Sửa</a><a class="btn btn-danger btn-small" href="delete.php?id=<?=$row['id']?>">Xóa</a></td></tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4">Chưa có danh mục.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require '../../includes/admin_footer.php'; ?>
