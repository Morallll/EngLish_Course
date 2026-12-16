<?php
require 'includes/init.php';
$id = getId();
$st = $pdo->prepare("SELECT c.*,ct.name AS category_name FROM courses c JOIN categories ct ON ct.id=c.category_id WHERE c.id=? AND c.status='active'");
$st->execute([$id]);
$course = $st->fetch();
if (!$course) { http_response_code(404); exit('Không tìm thấy khóa học.'); }
$title = $course['name'];
$user = currentUser();
$owned = $user && hasCourse($pdo, $user['id'], $id);
require 'includes/header.php';
?>
<a class="back" href="<?=url('index.php#courses')?>">← Tất cả khóa học</a>
<div class="detail-grid">
    <div class="course-cover detail-cover cover-<?=($course['category_id']%4)?>"><span><?=e($course['category_name'])?></span><strong><?=e($course['name'])?></strong><small><?=e($course['level'])?></small></div>
    <section class="panel detail-info">
        <p class="eyebrow dark"><?=e($course['category_name'])?></p>
        <h1><?=e($course['name'])?></h1>
        <div class="course-meta"><span>Trình độ: <?=e($course['level'])?></span><span>Thời lượng: <?=$course['duration']?> tuần</span></div>
        <h2>Giới thiệu khóa học</h2><p><?=nl2br(e($course['description']))?></p>
        <div class="price"><?=money($course['price'])?></div>
        <?php if ($owned): ?><div class="notice">Bạn đã đăng ký khóa học này.</div>
        <?php elseif (!$user || $user['role']==='student'): ?>
        <form method="post" action="<?=url('cart.php')?>"><?=token()?><input type="hidden" name="id" value="<?=$id?>"><button class="btn btn-wide" name="action" value="add">Thêm vào giỏ hàng</button></form>
        <?php endif; ?>
    </section>
</div>
<?php require 'includes/footer.php'; ?>
