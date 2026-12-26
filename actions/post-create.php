<?php
/* نشر صورة في المجتمع */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('community.php');
$user = require_login('community.php');
remember_input();

$description = input('description', 500);
if (mb_strlen($description) < 3) {
    fail('اكتب وصفاً للصورة.', 'community.php');
}

try {
    $image = save_upload('image', 'posts');
} catch (UploadProblem $problem) {
    fail($problem->getMessage(), 'community.php');
}

query('INSERT INTO posts (user_id, image_path, description) VALUES (?, ?, ?)', [$user['id'], $image, $description]);
$id = (int) db()->lastInsertId();

unset($_SESSION['old']);
flash('تم نشر صورتك.');
redirect('community.php#post-' . $id);
