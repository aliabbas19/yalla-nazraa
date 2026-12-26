<?php
/* التبرع بالأشجار: المدينة ونوع الشجرة، ثم المشتل */
require __DIR__ . '/includes/bootstrap.php';

$nursery_cities = array_column(rows('SELECT DISTINCT city FROM nurseries ORDER BY city'), 'city');
$city = input('city', 50);
$tree = input('tree', 50);
$searched = in_array($city, $nursery_cities, true) && in_array($tree, tree_types(), true);

$nurseries = $searched ? rows(
    'SELECT n.* FROM nurseries n
     JOIN nursery_trees t ON t.nursery_id = n.id
     WHERE n.city = ? AND t.tree_type = ? ORDER BY n.id',
    [$city, $tree]
) : [];

// إذا لم تتوفر الشجرة في المدينة نعرض المتوفر فيها بدلاً عنها
$alternatives = $searched && !$nurseries ? array_column(rows(
    'SELECT DISTINCT t.tree_type FROM nursery_trees t
     JOIN nurseries n ON n.id = t.nursery_id WHERE n.city = ?',
    [$city]
), 'tree_type') : [];

$user = current_user();
$title = 'التبرع بالأشجار';
$page = 'donate';
require __DIR__ . '/includes/header.php';
?>

<section class="photo-form" style="background-image: url('<?= asset('img/bg/donate.jpg') ?>')">
    <?php if (!$nursery_cities): ?>
    <div class="glass form">
        <h1>تبرّع بشجرة</h1>
        <p>لا توجد مشاتل مضافة حتى الآن. ستظهر هنا عند إضافتها.</p>
    </div>
    <?php else: ?>
    <form class="glass form" action="donate.php#results">
        <h1>تبرّع بشجرة</h1>
        <p>اختر المدينة ونوع الشجرة لتظهر لك المشاتل التي توفّرها.</p>
        <label class="field">
            <span>المدينة</span>
            <select name="city" required>
                <option value="">اختر المدينة</option>
                <?php options($nursery_cities, $city ?: ($user['city'] ?? '')); ?>
            </select>
        </label>
        <label class="field">
            <span>نوع الشجرة</span>
            <select name="tree" required>
                <option value="">اختر نوع الشجرة</option>
                <?php options(tree_types(), $tree); ?>
            </select>
        </label>
        <button class="btn btn-primary btn-big">عرض المشاتل</button>
    </form>
    <?php endif; ?>
</section>

<?php if ($searched): ?>
<section class="wrap section" id="results">
    <h2><?= e($tree) ?> في <?= e($city) ?></h2>
    <?php if ($nurseries): ?>
        <div class="grid">
            <?php foreach ($nurseries as $nursery): ?>
                <article class="card nursery">
                    <img src="<?= e($nursery['image_path'] ?: 'assets/img/gallery/2.jpg') ?>" alt="" loading="lazy">
                    <div class="card-body">
                        <h3><?= e($nursery['name']) ?></h3>
                        <ul class="facts"><li><?= icon('pin') ?> <?= e($nursery['city']) ?></li></ul>
                        <form class="give" action="actions/donate.php" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nursery_id" value="<?= (int) $nursery['id'] ?>">
                            <input type="hidden" name="tree" value="<?= e($tree) ?>">
                            <input type="hidden" name="back" value="<?= e(current_page()) ?>">
                            <label>عدد الأشجار <input type="number" name="quantity" value="1" min="1" max="100" required></label>
                            <button class="btn btn-primary"><?= icon('donate') ?> تبرّع</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="soft">يسجّل الموقع تبرعك فقط، ولا يستلم أي مبلغ.</p>
    <?php else: ?>
        <div class="empty">
            <?= icon('tree') ?>
            <p>لا يتوفر <?= e($tree) ?> في مشاتل <?= e($city) ?> حالياً. المتوفر فيها:</p>
            <p class="chips">
                <?php foreach ($alternatives as $other): ?>
                    <a href="donate.php?city=<?= urlencode($city) ?>&amp;tree=<?= urlencode($other) ?>#results"><?= e($other) ?></a>
                <?php endforeach; ?>
            </p>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
