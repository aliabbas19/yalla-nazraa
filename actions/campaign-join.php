<?php
/* تسجيل المستخدم متطوعاً في حملة */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'campaigns.php');
require_post($back);
$user = require_login($back);

$campaign = row('SELECT id, title, starts_on FROM campaigns WHERE id = ?', [input_number('campaign_id')]);
if (!$campaign) {
    fail('هذه الحملة لم تعد موجودة.', 'campaigns.php');
}
if ($campaign['starts_on'] < date('Y-m-d')) {
    fail('انتهت هذه الحملة. اختر حملة قادمة.', $back);
}

query('INSERT IGNORE INTO volunteers (campaign_id, user_id) VALUES (?, ?)', [$campaign['id'], $user['id']]);

flash('تم تسجيلك في «' . $campaign['title'] . '». الموعد: ' . format_date($campaign['starts_on']) . '.');
redirect($back);
