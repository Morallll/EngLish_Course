<?php
require '../../includes/init.php';
requireAdmin();
$title = 'Đơn hàng';
$section = 'orders';
$status = $_GET['status'] ?? '';
$sql = 'SELECT o.*,u.name,u.email FROM orders o JOIN users u ON u.id=o.user_id';
$params = [];
if (in_array($status,['pending','paid','cancelled'],true)) { $sql .= ' WHERE o.status=?'; $params[] = $status; }
$st = $pdo->prepare($sql.' ORDER BY o.id DESC');
$st->execute($params);
$rows = $st->fetchAll();
require '../../includes/admin_header.php';
?>
<div class="page-heading"><h1>Quản lý đơn hàng</h1></div>
<form class="filter" method="get"><select name="status"><option value="">Tất cả trạng thái</option><?php foreach(['pending','paid','cancelled'] as $s): ?><option value="<?=$s?>" <?=$status===$s?'selected':''?>><?=statusText($s)?></option><?php endforeach; ?></select><button class="btn">Lọc</button></form>
<div class="panel table-wrap"><table><thead><tr><th>Mã đơn</th><th>Học viên</th><th>Email</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($rows as $row): ?>
<tr><td>#<?=$row['id']?></td><td><?=e($row['name'])?></td><td><?=e($row['email'])?></td><td><?=money($row['total'])?></td><td><span class="status <?=e($row['status'])?>"><?=statusText($row['status'])?></span></td><td><?=e($row['created_at'])?></td><td class="actions"><a class="btn btn-outline btn-small" href="detail.php?id=<?=$row['id']?>">Chi tiết</a><?php if ($row['status']==='pending'): ?><a class="btn btn-small" href="edit.php?id=<?=$row['id']?>">Sửa</a><?php elseif($row['status']==='cancelled'): ?><a class="btn btn-danger btn-small" href="delete.php?id=<?=$row['id']?>">Xóa</a><?php endif; ?></td></tr>
<?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">Chưa có đơn hàng.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require '../../includes/admin_footer.php'; ?>
