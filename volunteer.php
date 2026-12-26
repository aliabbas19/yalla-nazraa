<?php
/* التطوّع: اختيار المدينة ثم التسجيل في إحدى حملاتها */
require __DIR__ . '/includes/bootstrap.php';

$city = input('city', 50);
if (!isset(cities()[$city])) {
    $city = '';
}
$campaigns = $city !== '' ? find_campaigns('c.starts_on >= CURDATE() AND c.city = ?', [$city]) : [];

// المدن التي فيها حملات قادمة، كاختصارات
$busy_cities = rows(
    'SELECT city, COUNT(*) AS total FROM campaigns
     WHERE starts_on >= CURDATE() GROUP BY city ORDER BY total DESC, city'
);

$user = current_user();
$mine = $user ? find_campaigns(
    'c.starts_on >= CURDATE() AND c.id IN (SELECT campaign_id FROM volunteers WHERE user_id = ?)',
    [$user['id']]
) : [];

$title = 'التطوّع';
$page = 'volunteer';
require __DIR__ . '/includes/header.php';
?>

<section class="photo-form" style="background-image: url('<?= asset('img/bg/volunteer.jpg') ?>')">
    <form class="glass form" action="volunteer.php#results">
        <h1>تطوّع في مدينتك</h1>
        <p>اختر المدينة، ثم سجّل في الحملة التي تناسبك.</p>
        <label class="field">
            <span>المدينة</span>
            <select name="city" required>
                <option value="">اختر المدينة</option>
                <?php options(array_keys(cities()), $city ?: ($user['city'] ?? '')); ?>
            </select>
        </label>
        <button class="btn btn-primary btn-big">عرض الحملات</button>
        <?php if ($busy_cities): ?>
            <p class="chips">
                <?php foreach ($busy_cities as $busy): ?>
                    <a href="volunteer.php?city=<?= urlencode($busy['city']) ?>#results"<?= $busy['city'] === $city ? ' aria-current="true"' : '' ?>>
                        <?= e($busy['city']) ?> <b><?= (int) $busy['total'] ?></b>
                    </a>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
    </form>
</section>

<?php if ($city !== ''): ?>
<section class="wrap section" id="results">
    <h2>الحملات القادمة في <?= e($city) ?></h2>
    <?php if ($campaigns): ?>
        <div class="grid">
            <?php foreach ($campaigns as $campaign) campaign_card($campaign); ?>
        </div>
    <?php else: ?>
        <?php empty_state('sprout', 'لا توجد حملات قادمة في ' . $city . ' الآن. يمكنك أن تبدأ واحدة.', 'campaign-new.php', 'إنشاء حملة'); ?>
    <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($mine): ?>
<section class="wrap section">
    <h2>حملات سجّلت فيها</h2>
    <div class="grid">
        <?php foreach ($mine as $campaign) campaign_card($campaign); ?>
    </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
