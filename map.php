<?php
/* خريطة الحملات القادمة */
require __DIR__ . '/includes/bootstrap.php';

$campaigns = find_campaigns('c.starts_on >= CURDATE()');
$points = array_map(function (array $c): array {
    return [
        'id'    => (int) $c['id'],
        'lat'   => (float) $c['lat'],
        'lng'   => (float) $c['lng'],
        'title' => $c['title'],
        'place' => $c['city'] . '، ' . $c['area'],
        'date'  => format_date($c['starts_on']),
        'count' => volunteers_label((int) $c['volunteers']),
    ];
}, $campaigns);

$title = 'خريطة الحملات';
$page = 'map';
$scripts = ['vendor/leaflet/leaflet.js', 'js/map.js'];
require __DIR__ . '/includes/header.php';
page_head('خريطة الحملات', 'اضغط على أي علامة لترى تفاصيل الحملة وتسجّل فيها.', 'map.jpg');
?>
<link rel="stylesheet" href="<?= asset('vendor/leaflet/leaflet.css') ?>">

<section class="wrap section map-layout">
    <div class="map map-big" data-map="all" data-points="<?= e(json_encode($points, JSON_UNESCAPED_UNICODE)) ?>" aria-label="خريطة العراق وعليها مواقع الحملات"></div>

    <div class="map-list">
        <?php if ($campaigns): ?>
            <h2 class="small-title">الحملات القادمة</h2>
            <ul>
                <?php foreach ($campaigns as $campaign): ?>
                    <li>
                        <a href="campaign.php?id=<?= (int) $campaign['id'] ?>" data-point="<?= (int) $campaign['id'] ?>">
                            <b><?= e($campaign['title']) ?></b>
                            <span><?= e($campaign['city'] . '، ' . $campaign['area']) ?></span>
                            <span><?= format_date($campaign['starts_on']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php empty_state('map', 'لا توجد حملات قادمة على الخريطة.', 'campaign-new.php', 'إنشاء حملة'); ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
