<?php
/* تعديل بيانات الحساب */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('profile.php');
$user = require_login('profile.php');

$name  = input('full_name', 100);
$phone = western_digits(input('phone', 20));
$city  = input('city', 50);
$new_password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

if (mb_strlen($name) < 3) {
    fail('اكتب اسمك الكامل.', 'profile.php#edit');
}
if (!isset(cities()[$city])) {
    fail('اختر مدينتك من القائمة.', 'profile.php#edit');
}
if ($phone !== '' && !preg_match('/^[0-9+ ()-]{7,20}$/', $phone)) {
    fail('رقم الهاتف غير صحيح.', 'profile.php#edit');
}
if ($new_password !== '') {
    $current = $_POST['current_password'] ?? '';
    if (!is_string($current) || !password_verify($current, $user['password'])) {
        fail('كلمة المرور الحالية غير صحيحة.', 'profile.php#edit');
    }
    if (mb_strlen($new_password) < 8) {
        fail('كلمة المرور الجديدة قصيرة. اكتب 8 أحرف أو أكثر.', 'profile.php#edit');
    }
}

$avatar = $user['avatar_path'];
if (has_upload('avatar')) {
    try {
        $avatar = save_upload('avatar', 'avatars', 400, true);
    } catch (UploadProblem $problem) {
        fail($problem->getMessage(), 'profile.php#edit');
    }
}

query(
    'UPDATE users SET full_name = ?, phone = ?, city = ?, avatar_path = ?, password = ? WHERE id = ?',
    [
        $name, $phone ?: null, $city, $avatar,
        $new_password !== '' ? password_hash($new_password, PASSWORD_DEFAULT) : $user['password'],
        $user['id'],
    ]
);
if ($avatar !== $user['avatar_path']) {
    delete_upload($user['avatar_path']);
}

flash('تم حفظ التعديلات.');
redirect('profile.php');
