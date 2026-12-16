<?php
require 'includes/init.php';
$title = 'Giỏ hàng';
if (currentUser() && currentUser()['role']==='admin') redirect('admin/');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    $id = (int)($_POST['id'] ?? 0);
    $ids = cartIds();
    if (($_POST['action'] ?? '')==='add') {
        $st = $pdo->prepare("SELECT id FROM courses WHERE id=? AND status='active'");
        $st->execute([$id]);
        if (!$st->fetch()) flash('Khóa học không còn mở đăng ký.');
        elseif (currentUser() && hasCourse($pdo,currentUser()['id'],$id)) flash('Bạn đã đăng ký khóa học này.');
        else {
            $ids[] = $id;
            flash('Đã thêm khóa học vào giỏ.');
        }
    } elseif (($_POST['action'] ?? '')==='remove') {
        $ids = array_diff($ids,[$id]);
        flash('Đã xóa khóa học khỏi giỏ.');
    }
    $_SESSION['cart'] = array_values(array_unique($ids));
    redirect('cart.php');
}
$courses = cartCourses($pdo);
$_SESSION['cart'] = array_map('intval', array_column($courses,'id'));
$total = array_sum(array_column($courses,'price'));
require 'includes/header.php';
?>
<div class="page-heading"><h1>Giỏ hàng</h1><a class="text-link" href="<?=url('index.php#courses')?>">Tiếp tục chọn khóa học →</a></div>
<?php if (!$courses): ?><div class="empty"><h2>Giỏ hàng đang trống</h2><a class="btn" href="<?=url('index.php#courses')?>">Khám phá khóa học</a></div>
<?php else: ?>
<div class="checkout-grid">
    <div class="panel">
        <?php foreach ($courses as $course): ?>
            <div class="cart-row">
                <div class="cart-thumb cover-<?=($course['category_id']%4)?>">EN</div>
                <div class="cart-name"><strong><?=e($course['name'])?></strong><span class="muted"><?=e($course['level'])?> · <?=$course['duration']?> tuần</span></div>
                <strong><?=money($course['price'])?></strong>
                <form method="post"><?=token()?><input type="hidden" name="id" value="<?=$course['id']?>"><button name="action" value="remove" class="btn btn-danger btn-small">Xóa</button></form>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="panel summary"><h2>Tổng đơn hàng</h2><p><?=count($courses)?> khóa học</p><div class="price"><?=money($total)?></div><a class="btn btn-wide" href="<?=url('checkout.php')?>">Đăng ký khóa học</a></div>
</div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
