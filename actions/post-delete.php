<?php
/* حذف منشور، لصاحبه فقط */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('community.php');
$user = require_login('community.php');

$post = row('SELECT id, image_path FROM posts WHERE id = ? AND user_id = ?', [input_number('post_id'), $user['id']]);
if (!$post) {
    fail('لا يمكنك حذف هذا المنشور.', 'community.php');
}

query('DELETE FROM posts WHERE id = ?', [$post['id']]);
delete_upload($post['image_path']);

flash('تم حذف المنشور.');
redirect('community.php');
