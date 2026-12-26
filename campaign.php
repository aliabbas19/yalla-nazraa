<?php
/* صفحة حملة واحدة */
require __DIR__ . '/includes/bootstrap.php';

$campaign = find_campaigns('c.id = ?', [input_number('id')])[0] ?? null;
if (!$campaign) {
    flash('هذه الحملة لم تعد موجودة.', 'error');
    redirect('campaigns.php');
}
$volunteers = rows(
    'SELECT u.full_name, u.avatar_path FROM volunteers v
     JOIN users u ON u.id = v.user_id
     WHERE v.campaign_id = ? ORDER BY v.joined_at',
    [$campaign['id']]
);

$title = $campaign['title'];
$page = 'campaigns';
$scripts = ['vendor/leaflet/leaflet.js', 'js/map.js'];
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= asset('vendor/leaflet/leaflet.css') ?>">

<article class="wrap section detail">
    <div class="detail-main">
        <img class="detail-photo" src="<?= campaign_image($campaign) ?>" alt="صورة الحملة">
        <h1><?= e($campaign['title']) ?></h1>
        <p class="detail-text"><?= nl2br(e($campaign['description'])) ?></p>

        <h2 class="small-title">المتطوعون</h2>
        <?php if ($volunteers): ?>
            <ul class="people">
                <?php foreach ($volunteers as $volunteer): ?>
                    <li><?= avatar($volunteer) ?> <?= e($volunteer['full_name']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="soft">لم يسجّل أحد بعد. كن أول المتطوعين.</p>
        <?php endif; ?>
    </div>

    <aside class="card detail-side">
        <ul class="facts facts-big">
            <li><?= icon('calendar') ?> <?= format_date($campaign['starts_on']) ?></li>
            <li><?= icon('pin') ?> <?= e($campaign['city'] . '، ' . $campaign['area']) ?></li>
            <li><?= icon('users') ?> <?= volunteers_label((int) $campaign['volunteers']) ?></li>
            <?php if ($campaign['owner_name']): ?>
                <li><?= icon('user') ?> تنظيم: <?= e($campaign['owner_name']) ?></li>
            <?php endif; ?>
        </ul>
        <?php join_button($campaign); ?>
        <div class="map map-small" data-map="point"
             data-lat="<?= (float) $campaign['lat'] ?>" data-lng="<?= (float) $campaign['lng'] ?>"
             role="img" aria-label="موقع الحملة على الخريطة"></div>

        <?php if ($user && (int) $campaign['user_id'] === (int) $user['id']): ?>
            <form action="actions/campaign-delete.php" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="campaign_id" value="<?= (int) $campaign['id'] ?>">
                <button class="link-danger" data-confirm="سيتم حذف الحملة وتسجيلات المتطوعين فيها نهائياً. هل أنت متأكد؟"><?= icon('trash') ?> حذف الحملة</button>
            </form>
        <?php endif; ?>
    </aside>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
