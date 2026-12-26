<?php
/* تسجيل الدخول */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('login.php');

$next = safe_page(input('next', 300));
$password = $_POST['password'] ?? '';
$user = row('SELECT id, full_name, password FROM users WHERE email = ?', [input('email', 150)]);

if (!$user || !is_string($password) || !password_verify($password, $user['password'])) {
    remember_input();
    fail('البريد الإلكتروني أو كلمة المرور غير صحيحة.', 'login.php?next=' . urlencode($next));
}

log_in((int) $user['id']);
flash('أهلاً بعودتك، ' . $user['full_name'] . '.');
redirect($next);
