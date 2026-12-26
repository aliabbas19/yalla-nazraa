<?php
/* إنشاء حساب جديد */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('signup.php');
remember_input();

$name     = input('full_name', 100);
$email    = input('email', 150);
$phone    = western_digits(input('phone', 20));
$city     = input('city', 50);
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

if (mb_strlen($name) < 3) {
    fail('اكتب اسمك الكامل.', 'signup.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fail('البريد الإلكتروني غير صحيح.', 'signup.php');
}
if (!isset(cities()[$city])) {
    fail('اختر مدينتك من القائمة.', 'signup.php');
}
if ($phone !== '' && !preg_match('/^[0-9+ ()-]{7,20}$/', $phone)) {
    fail('رقم الهاتف غير صحيح.', 'signup.php');
}
if (mb_strlen($password) < 8) {
    fail('كلمة المرور قصيرة. اكتب 8 أحرف أو أكثر.', 'signup.php');
}
if ($password !== ($_POST['password_confirm'] ?? '')) {
    fail('كلمتا المرور غير متطابقتين.', 'signup.php');
}
if (value('SELECT COUNT(*) FROM users WHERE email = ?', [$email])) {
    fail('هذا البريد مسجّل من قبل. جرّب تسجيل الدخول.', 'signup.php');
}

$avatar = null;
if (has_upload('avatar')) {
    try {
        $avatar = save_upload('avatar', 'avatars', 400, true);
    } catch (UploadProblem $problem) {
        fail($problem->getMessage(), 'signup.php');
    }
}

query(
    'INSERT INTO users (full_name, email, password, phone, city, avatar_path) VALUES (?, ?, ?, ?, ?, ?)',
    [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone ?: null, $city, $avatar]
);
$id = (int) db()->lastInsertId();

unset($_SESSION['old']);
log_in($id);
flash('تم إنشاء حسابك. أهلاً بك، ' . $name . '!');
redirect(safe_page(input('next', 300)));
