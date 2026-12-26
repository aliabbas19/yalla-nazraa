<?php
/* إضافة تعليق على منشور */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'community.php');
require_post($back);
$user = require_login($back);

$post_id = input_number('post_id');
$comment = input('comment', 500);

if ($comment === '') {
    fail('اكتب تعليقك أولاً.', $back);
}
if (!value('SELECT COUNT(*) FROM posts WHERE id = ?', [$post_id])) {
    fail('هذا المنشور لم يعد موجوداً.', 'community.php');
}

query('INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)', [$post_id, $user['id'], $comment]);
redirect($back);
