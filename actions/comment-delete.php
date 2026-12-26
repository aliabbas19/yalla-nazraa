<?php
/* حذف تعليق: لكاتبه، أو لصاحب المنشور */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'community.php');
require_post($back);
$user = require_login($back);

$deleted = query(
    'DELETE c FROM comments c JOIN posts p ON p.id = c.post_id
     WHERE c.id = ? AND (c.user_id = ? OR p.user_id = ?)',
    [input_number('comment_id'), $user['id'], $user['id']]
)->rowCount();

$deleted ? flash('تم حذف التعليق.') : flash('لا يمكنك حذف هذا التعليق.', 'error');
redirect($back);
