<?php
/* حساب المستخدم: أرقامه، حملاته، تبرعاته، وتعديل بياناته */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

$stats = row(
    'SELECT (SELECT COALESCE(SUM(quantity), 0) FROM donations WHERE user_id = ?) AS trees,
            (SELECT COUNT(*) FROM volunteers WHERE user_id = ?) AS campaigns,
            (SELECT COUNT(*) FROM posts WHERE user_id = ?) AS posts',
    [$user['id'], $user['id'], $user['id']]
);
$campaigns = find_campaigns('c.id IN (SELECT campaign_id FROM volunteers WHERE user_id = ?) OR c.user_id = ?', [$user['id'], $user['id']]);
$donations = rows(
    'SELECT d.*, n.name, n.city FROM donations d
     JOIN nurseries n ON n.id = d.nursery_id
     WHERE d.user_id = ? ORDER BY d.donated_at DESC, d.id DESC',
    [$user['id']]
);

$title = 'حسابي';
$page = 'profile';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head profile-head" style="background-image: url('<?= asset('img/bg/profile.jpg') ?>')">
    <div class="wrap">
        <?= avatar($user, 'big') ?>
        <h1><?= e($user['full_name']) ?></h1>
        <p><?= e($user['city']) ?></p>
        <ul class="my-stats">
            <li><b><?= (int) $stats['trees'] ?></b> عدد الأشجار</li>
            <li><b><?= (int) $stats['campaigns'] ?></b> الحملات</li>
            <li><b><?= (int) $stats['posts'] ?></b> الصور</li>
            <li><b><?= (int) $user['water_drops'] ?></b> قطرات الماء</li>
        </ul>
        <a class="btn btn-primary" href="#edit"><?= icon('edit') ?> تحديث الملف الشخصي</a>
    </div>
</section>

<section class="wrap section">
    <h2>حملاتي</h2>
    <?php if ($campaigns): ?>
        <div class="grid">
            <?php foreach ($campaigns as $campaign) campaign_card($campaign); ?>
        </div>
    <?php else: ?>
        <?php empty_state('sprout', 'لم تسجّل في أي حملة بعد.', 'volunteer.php', 'ابحث عن حملة'); ?>
    <?php endif; ?>
</section>

<section class="wrap section two">
    <div>
        <h2>تبرعاتي</h2>
        <?php if ($donations): ?>
            <ul class="card ledger">
                <?php foreach ($donations as $donation): ?>
                    <li>
                        <b><?= trees_label((int) $donation['quantity']) ?>، <?= e($donation['tree_type']) ?></b>
                        <span><?= e($donation['name']) ?></span>
                        <time><?= format_date($donation['donated_at']) ?></time>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php empty_state('tree', 'لم تتبرع بأشجار بعد.', 'donate.php', 'تبرّع بشجرة'); ?>
        <?php endif; ?>
    </div>

    <div id="edit">
        <h2>تعديل البيانات</h2>
        <form class="card form" action="actions/profile-update.php" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label class="field">
                <span>الاسم الكامل</span>
                <input name="full_name" required minlength="3" maxlength="100" autocomplete="name" value="<?= e($user['full_name']) ?>">
            </label>
            <div class="field-row">
                <label class="field">
                    <span>المدينة</span>
                    <select name="city" required><?php options(array_keys(cities()), $user['city']); ?></select>
                </label>
                <label class="field">
                    <span>رقم الهاتف <small>(اختياري)</small></span>
                    <input type="tel" name="phone" maxlength="20" autocomplete="tel" dir="ltr" value="<?= e($user['phone']) ?>">
                </label>
            </div>
            <div class="field">
                <span>الصورة الشخصية</span>
                <?php photo_picker('avatar', false, 'اختر صورة جديدة'); ?>
            </div>
            <details>
                <summary>تغيير كلمة المرور</summary>
                <label class="field">
                    <span>كلمة المرور الحالية</span>
                    <input type="password" name="current_password" autocomplete="current-password">
                </label>
                <label class="field">
                    <span>كلمة المرور الجديدة <small>(8 أحرف أو أكثر)</small></span>
                    <input type="password" name="password" minlength="8" autocomplete="new-password">
                </label>
            </details>
            <button class="btn btn-primary">حفظ التعديلات</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
