<?php
/* إنشاء حملة تشجير */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('campaign-new.php');
$user = require_login('campaign-new.php');
remember_input();

$title       = input('title', 120);
$description = input('description', 2000);
$city        = input('city', 50);
$area        = input('area', 100);
$starts_on   = input('starts_on', 10);

if (mb_strlen($title) < 4) {
    fail('اكتب عنواناً للحملة.', 'campaign-new.php');
}
if (mb_strlen($description) < 15) {
    fail('اكتب وصفاً يشرح للمتطوعين ماذا ستزرعون وماذا يحضرون معهم.', 'campaign-new.php');
}
if (!isset(cities()[$city])) {
    fail('اختر المدينة من القائمة.', 'campaign-new.php');
}
if (mb_strlen($area) < 2) {
    fail('اكتب اسم المنطقة أو الحي.', 'campaign-new.php');
}
$date = DateTime::createFromFormat('!Y-m-d', $starts_on);
if (!$date || $date->format('Y-m-d') !== $starts_on) {
    fail('اختر تاريخ الحملة.', 'campaign-new.php');
}
if ($starts_on < date('Y-m-d') || $starts_on > date('Y-m-d', strtotime('+2 years'))) {
    fail('اختر تاريخاً من اليوم فصاعداً، خلال سنتين.', 'campaign-new.php');
}

// النقطة التي اختارها على الخريطة، وإلا فمركز المدينة
[$lat, $lng] = cities()[$city];
if (is_numeric(input('lat')) && is_numeric(input('lng'))) {
    $picked = [(float) input('lat'), (float) input('lng')];
    if ($picked[0] > 29 && $picked[0] < 37.5 && $picked[1] > 38.7 && $picked[1] < 48.8) { // حدود العراق
        [$lat, $lng] = $picked;
    }
}

$image = null;
if (has_upload('image')) {
    try {
        $image = save_upload('image', 'campaigns');
    } catch (UploadProblem $problem) {
        fail($problem->getMessage(), 'campaign-new.php');
    }
}

query(
    'INSERT INTO campaigns (user_id, title, description, city, area, starts_on, lat, lng, image_path)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [$user['id'], $title, $description, $city, $area, $starts_on, round($lat, 6), round($lng, 6), $image]
);
$id = (int) db()->lastInsertId();

// منظّم الحملة أول المشاركين فيها
query('INSERT INTO volunteers (campaign_id, user_id) VALUES (?, ?)', [$id, $user['id']]);

unset($_SESSION['old']);
flash('تم نشر حملتك. شارك رابط هذه الصفحة مع أصدقائك.');
redirect('campaign.php?id=' . $id);
