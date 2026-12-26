<?php
/* نموذج إنشاء حملة */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

$title = 'إنشاء حملة';
$page = 'campaigns';
$scripts = ['vendor/leaflet/leaflet.js', 'js/map.js'];
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= asset('vendor/leaflet/leaflet.css') ?>">

<section class="wrap section narrow">
    <h1>إنشاء حملة</h1>
    <p class="soft">تظهر حملتك مباشرة بعد النشر في صفحة الحملات وعلى الخريطة.</p>

    <form class="card form" action="actions/campaign-create.php" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <label class="field">
            <span>عنوان الحملة</span>
            <input name="title" required minlength="4" maxlength="120" value="<?= e(old('title')) ?>">
        </label>

        <label class="field">
            <span>وصف الحملة</span>
            <textarea name="description" required minlength="15" maxlength="2000" rows="5"
                      placeholder="ماذا ستزرعون؟ أين تتجمعون ومتى؟ ماذا يحضر المتطوع معه؟"><?= e(old('description')) ?></textarea>
        </label>

        <div class="field-row">
            <label class="field">
                <span>المدينة</span>
                <select name="city" id="city" required>
                    <option value="">اختر المدينة</option>
                    <?php options(array_keys(cities()), old('city', $user['city'])); ?>
                </select>
            </label>
            <label class="field">
                <span>المنطقة</span>
                <input name="area" required minlength="2" maxlength="100" placeholder="مثال: حي الحسين" value="<?= e(old('area')) ?>">
            </label>
        </div>

        <label class="field">
            <span>تاريخ الحملة</span>
            <input type="date" name="starts_on" required min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+2 years')) ?>" value="<?= e(old('starts_on')) ?>">
        </label>

        <div class="field">
            <span id="map-label">مكان التجمّع <small>(اختياري) اضغط على الخريطة لتحديده بدقة</small></span>
            <div class="map map-small" data-map="pick" data-cities="<?= e(json_encode(cities(), JSON_UNESCAPED_UNICODE)) ?>" aria-labelledby="map-label"></div>
            <input type="hidden" name="lat" id="lat" value="<?= e(old('lat')) ?>">
            <input type="hidden" name="lng" id="lng" value="<?= e(old('lng')) ?>">
        </div>

        <div class="field">
            <span>صورة الحملة <small>(اختياري)</small></span>
            <?php photo_picker('image'); ?>
        </div>

        <button class="btn btn-primary btn-big">نشر الحملة</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
