<?php
/* الإعجاب بمنشور: ينقل قطرات ماء من المعجب إلى صاحب المنشور */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'community.php');
require_post($back);
$user = require_login($back);

$post = row('SELECT id, user_id FROM posts WHERE id = ?', [input_number('post_id')]);
if (!$post) {
    fail('هذا المنشور لم يعد موجوداً.', 'community.php');
}
if ((int) $post['user_id'] === (int) $user['id']) {
    fail('لا يمكنك إعطاء القطرات لمنشورك.', $back);
}

// الخطوات الثلاث تتم معاً أو لا تتم أبداً
db()->beginTransaction();

// نحجز الحسابين بنفس الترتيب دائماً، حتى لا يتعطل إعجابان متبادلان في نفس اللحظة
rows('SELECT id FROM users WHERE id IN (?, ?) ORDER BY id FOR UPDATE', [$user['id'], $post['user_id']]);

$is_new = query('INSERT IGNORE INTO likes (post_id, user_id) VALUES (?, ?)', [$post['id'], $user['id']])->rowCount();
if (!$is_new) {
    db()->rollBack();
    fail('أعطيت هذا المنشور قطراتك من قبل.', $back);
}

$has_paid = query(
    'UPDATE users SET water_drops = water_drops - ? WHERE id = ? AND water_drops >= ?',
    [DROPS_PER_LIKE, $user['id'], DROPS_PER_LIKE]
)->rowCount();
if (!$has_paid) {
    db()->rollBack();
    fail('لا تملك قطرات كافية. تحصل على ' . DROPS_PER_DAY . ' قطرات جديدة كل يوم.', $back);
}

query('UPDATE users SET water_drops = water_drops + ? WHERE id = ?', [DROPS_PER_LIKE, $post['user_id']]);
db()->commit();

if (wants_json()) {
    send_json([
        'ok'         => true,
        'post_drops' => DROPS_PER_LIKE * (int) value('SELECT COUNT(*) FROM likes WHERE post_id = ?', [$post['id']]),
        'my_drops'   => (int) $user['water_drops'] - DROPS_PER_LIKE,
    ]);
}
redirect($back);
