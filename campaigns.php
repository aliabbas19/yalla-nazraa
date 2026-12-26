<?php
/* كل الحملات، مع البحث */
require __DIR__ . '/includes/bootstrap.php';

// نوحّد الحروف المتشابهة في نص الحملة وفي كلمات البحث، فتجد «اشجار» كلمة «أشجار» وتجد «البصره» كلمة «البصرة»
$similar = ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ة' => 'ه', 'ى' => 'ي', 'ّ' => ''];
$text = "CONCAT_WS(' ', c.title, c.description, c.city, c.area)";
foreach ($similar as $letter => $simple) {
    $text = "REPLACE($text, '$letter', '$simple')";
}

// كل كلمة في البحث يجب أن تظهر في الحملة، بأي ترتيب
$search = input('q', 60);
$where = '1';
$values = [];
foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) as $word) {
    $where .= " AND $text LIKE ?";
    $values[] = '%' . addcslashes(strtr($word, $similar), '%_\\') . '%';
}
$campaigns = find_campaigns($where, $values);

$title = 'حملات التشجير';
$page = 'campaigns';
require __DIR__ . '/includes/header.php';
page_head('حملات التشجير', 'اختر حملة وسجّل بها، أو ابدأ حملة جديدة في منطقتك.', 'campaigns.jpg');
?>

<section class="wrap section">
    <div class="toolbar">
        <h2>
            <?php if ($search !== ''): ?>
                نتائج البحث عن «<?= e($search) ?>»
            <?php else: ?>
                الحملات الحالية
            <?php endif; ?>
        </h2>
        <div class="actions">
            <a class="btn btn-quiet" href="map.php"><?= icon('map') ?> عرض الخريطة</a>
            <a class="btn btn-primary" href="campaign-new.php"><?= icon('plus') ?> إنشاء حملة</a>
        </div>
    </div>

    <?php if ($campaigns): ?>
        <div class="grid">
            <?php foreach ($campaigns as $campaign) campaign_card($campaign); ?>
        </div>
    <?php elseif ($search !== ''): ?>
        <?php empty_state('search', 'لم نجد حملة بهذه الكلمات. جرّب اسم المدينة أو كلمة أقصر.', 'campaigns.php', 'كل الحملات'); ?>
    <?php else: ?>
        <?php empty_state('sprout', 'لا توجد حملات حالياً. ابدأ أنت الحملة الأولى.', 'campaign-new.php', 'إنشاء حملة'); ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
