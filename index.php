<?php
require 'includes/init.php';
$title = 'Trang chủ';
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$q = trim($_GET['q'] ?? '');
$category = max(0, (int)($_GET['category'] ?? 0));
$sql = "SELECT c.*, ct.name AS category_name FROM courses c JOIN categories ct ON ct.id=c.category_id WHERE c.status='active'";
$params = [];
if ($q !== '') {
    $sql .= ' AND (c.name LIKE ? OR c.description LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($category) {
    $sql .= ' AND c.category_id=?';
    $params[] = $category;
}
$sql .= ' ORDER BY c.id';
$st = $pdo->prepare($sql);
$st->execute($params);
$courses = $st->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">HỌC TIẾNG ANH THEO LỘ TRÌNH</p>
        <h1>Tiếng Anh mở lối<br><em>tương lai của bạn.</em></h1>
        <p>Từ giao tiếp hằng ngày đến IELTS, TOEIC và công việc. Chọn khóa học phù hợp với mục tiêu của bạn.</p>
        <a href="#courses" class="btn">Khám phá khóa học →</a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="art-card art-one"><span>01</span><strong>Listen.</strong><small>Luyện nghe</small></div>
        <div class="art-card art-two"><span>02</span><strong>Speak.</strong><small>Tự tin giao tiếp</small></div>
        <div class="art-card art-three"><span>03</span><strong>Grow.</strong><small>Tiến bộ mỗi ngày</small></div>
    </div>
</section>
<section id="courses" class="course-section">
    <div class="page-heading"><div><p class="eyebrow dark">DANH MỤC KHÓA HỌC</p><h2>Tìm khóa học của bạn</h2></div><span class="muted"><?=count($courses)?> khóa học</span></div>
    <form class="filter" method="get" action="<?=url('index.php')?>#courses">
        <input name="q" placeholder="Tìm tên khóa học..." value="<?=e($q)?>">
        <select name="category"><option value="0">Tất cả danh mục</option><?php foreach($categories as $cat): ?><option value="<?=$cat['id']?>" <?=$category==$cat['id']?'selected':''?>><?=e($cat['name'])?></option><?php endforeach; ?></select>
        <button class="btn">Tìm kiếm</button>
        <?php if ($q || $category): ?><a class="btn btn-outline" href="<?=url('index.php#courses')?>">Xóa lọc</a><?php endif; ?>
    </form>
    <div class="course-grid">
    <?php foreach($courses as $course): ?>
        <article class="course-card">
            <a class="course-cover cover-<?=($course['category_id'] % 4)?>" href="<?=url('course.php?id='.$course['id'])?>">
                <span><?=e($course['category_name'])?></span><strong><?=e($course['name'])?></strong><small><?=e($course['level'])?></small>
            </a>
            <div class="course-content">
                <div class="course-meta"><span><?=e($course['level'])?></span><span>•</span><span><?=$course['duration']?> tuần</span></div>
                <h3><a href="<?=url('course.php?id='.$course['id'])?>"><?=e($course['name'])?></a></h3>
                <p><?=e($course['description'])?></p>
                <div class="course-bottom"><strong><?=money($course['price'])?></strong><a class="btn btn-outline btn-small" href="<?=url('course.php?id='.$course['id'])?>">Xem chi tiết</a></div>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
    <?php if (!$courses): ?><div class="empty">Không tìm thấy khóa học phù hợp.</div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
