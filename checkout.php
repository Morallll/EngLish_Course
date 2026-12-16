<?php
require 'includes/init.php';
requireLogin();
if (currentUser()['role']!=='student') redirect('admin/');
$title = 'Xác nhận đơn hàng';
$courses = cartCourses($pdo);
if (!$courses) { flash('Giỏ hàng đang trống.'); redirect('cart.php'); }
$total = array_sum(array_column($courses,'price'));
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkPost();
    try {
        $pdo->beginTransaction();
        // Khóa dòng học viên để tránh tạo trùng đơn khi gửi nhiều lần.
        $st = $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');
        $st->execute([currentUser()['id']]);
        $ids = cartIds();
        $marks = implode(',', array_fill(0,count($ids),'?'));
        $st = $pdo->prepare("SELECT * FROM courses WHERE id IN ($marks) AND status='active' FOR UPDATE");
        $st->execute($ids);
        $items = $st->fetchAll();
        if (count($items)!==count($ids)) throw new RuntimeException('Một khóa học không còn mở đăng ký. Vui lòng kiểm tra giỏ hàng.');
        foreach ($items as $course) {
            if (hasCourse($pdo,currentUser()['id'],$course['id'])) throw new RuntimeException('Bạn đã đăng ký một khóa học trong giỏ. Vui lòng xóa khóa học đó trước khi tiếp tục.');
        }
        $total = array_sum(array_column($items,'price'));
        $st = $pdo->prepare("INSERT INTO orders(user_id,total,status) VALUES(?,?,'pending')");
        $st->execute([currentUser()['id'],$total]);
        $orderId = $pdo->lastInsertId();
        $st = $pdo->prepare('INSERT INTO order_details(order_id,course_id,course_name,price) VALUES(?,?,?,?)');
        foreach ($items as $course) $st->execute([$orderId,$course['id'],$course['name'],$course['price']]);
        $pdo->commit();
        unset($_SESSION['cart']);
        flash('Đăng ký thành công! Đơn hàng đang chờ quản trị viên xác nhận.');
        redirect('my_orders.php');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $e instanceof PDOException ? 'Không thể tạo đơn. Vui lòng thử lại.' : $e->getMessage();
    }
}
require 'includes/header.php';
?>
<a class="back" href="<?=url('cart.php')?>">← Giỏ hàng</a>
<div class="auth-card panel checkout-card"><h1>Xác nhận đăng ký</h1>
    <?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
    <p><strong><?=e(currentUser()['name'])?></strong> · <?=e(currentUser()['email'])?></p>
    <?php foreach($courses as $course): ?><div class="line-item"><span><?=e($course['name'])?></span><strong><?=money($course['price'])?></strong></div><?php endforeach; ?>
    <div class="line-item total"><strong>Tổng cộng</strong><strong><?=money($total)?></strong></div>
    <p class="muted">Đơn đăng ký sẽ được ghi nhận và chờ quản trị viên xác nhận. Website demo không thực hiện thanh toán trực tuyến.</p>
    <form method="post"><?=token()?><button class="btn btn-wide">Xác nhận đơn hàng</button></form>
</div>
<?php require 'includes/footer.php'; ?>
