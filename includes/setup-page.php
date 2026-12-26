<?php
/* تظهر عندما لا يستطيع الموقع الوصول إلى قاعدة البيانات، وتشرح الحل خطوة بخطوة */

$help = [
    'offline' => ['قاعدة البيانات غير شغّالة', [
        'افتح برنامج <b dir="ltr">XAMPP Control Panel</b>.',
        'اضغط <b dir="ltr">Start</b> بجانب <b dir="ltr">MySQL</b> وانتظر حتى يصبح لونه أخضر.',
        'ارجع إلى هنا واضغط «أعد المحاولة».',
    ]],
    'password' => ['قاعدة البيانات رفضت كلمة المرور', [
        'افتح ملف <b dir="ltr">config.php</b> الموجود في مجلد الموقع.',
        'اكتب اسم مستخدم MySQL وكلمة مروره عندك في <b dir="ltr">db_user</b> و <b dir="ltr">db_pass</b>.',
        'احفظ الملف واضغط «أعد المحاولة».',
    ]],
    'permission' => ['لا توجد صلاحية لإنشاء قاعدة البيانات', [
        'أنشئ قاعدة بيانات فارغة من لوحة تحكم الاستضافة.',
        'اكتب اسمها في <b dir="ltr">db_name</b> داخل ملف <b dir="ltr">config.php</b>، ومعه اسم المستخدم وكلمة المرور.',
        'اضغط «أعد المحاولة»، وسينشئ الموقع الجداول بنفسه.',
    ]],
    'extension' => ['إضافة PHP ناقصة: ' . e($details), [
        'افتح ملف <b dir="ltr">php.ini</b> (في XAMPP: زر Config بجانب Apache).',
        'ابحث عن السطر <b dir="ltr">;extension=' . e($details) . '</b> واحذف الفاصلة المنقوطة من أوله.',
        'أعد تشغيل Apache ثم اضغط «أعد المحاولة».',
    ]],
    'other' => ['تعذّر الاتصال بقاعدة البيانات', [
        'تأكد أن MySQL يعمل من <b dir="ltr">XAMPP Control Panel</b>.',
        'راجع إعدادات قاعدة البيانات في ملف <b dir="ltr">config.php</b>.',
        'اضغط «أعد المحاولة».',
    ]],
][$problem];

// تفاصيل الخطأ تظهر لصاحب الجهاز فقط، وليس لزوار الموقع بعد نشره
$is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $help[0] ?></title>
    <link rel="stylesheet" href="<?= root_link() . asset('css/style.css') ?>">
</head>
<body class="message-page">
    <main class="message-box">
        <h1><?= $help[0] ?></h1>
        <?php if ($is_local || config('debug')): ?>
            <ol>
                <?php foreach ($help[1] as $step): ?>
                    <li><?= $step ?></li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p>الموقع متوقف مؤقتاً. حاول بعد قليل.</p>
        <?php endif; ?>
        <p><a class="btn btn-primary" href="">أعد المحاولة</a></p>
        <?php if (($is_local || config('debug')) && $details !== '' && $problem !== 'extension'): ?>
            <details>
                <summary>تفاصيل الخطأ</summary>
                <pre dir="ltr"><?= e($details) ?></pre>
            </details>
        <?php endif; ?>
    </main>
</body>
</html>
