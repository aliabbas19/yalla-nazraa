<?php
/*
 * يُحمَّل هذا الملف في أول سطر من كل صفحة.
 * يجهّز الإعدادات والدوال والجلسة وقاعدة البيانات.
 */

define('ROOT', dirname(__DIR__));

require ROOT . '/includes/functions.php';
require ROOT . '/includes/db.php';
require ROOT . '/includes/auth.php';
require ROOT . '/includes/upload.php';
require ROOT . '/includes/lists.php';
require ROOT . '/includes/queries.php';
require ROOT . '/includes/components.php';

date_default_timezone_set(config('timezone'));

// أي خطأ غير متوقع: نسجّله في سجل PHP ونعرض للزائر صفحة مفهومة
set_exception_handler('show_error_page');

// إضافات PHP التي لا يعمل الموقع بدونها (مفعّلة أصلاً في XAMPP)
foreach (['pdo_mysql', 'mbstring'] as $extension) {
    if (!extension_loaded($extension)) {
        show_setup_page('extension', $extension);
    }
}
mb_internal_encoding('UTF-8');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

start_session();
db();
