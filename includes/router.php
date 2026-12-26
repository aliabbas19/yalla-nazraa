<?php
/*
 * يستخدمه launch.php فقط: يمنع فتح الملفات الداخلية من المتصفح.
 * عند تشغيل الموقع على Apache تقوم ملفات .htaccess بنفس العمل.
 */
$path = str_replace('\\', '/', rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));

$is_private = preg_match('~/(includes|database|config\.php|start\.\w+|\.)~i', $path);
$is_strange_upload = preg_match('~/uploads/~i', $path) && !preg_match('~/[a-f0-9]{24}\.(jpg|png|webp|gif)$~', $path);

if ($is_private || $is_strange_upload) {
    http_response_code(403);
    exit;
}
return false; // الملف مسموح: يتابع السيرفر عمله المعتاد
